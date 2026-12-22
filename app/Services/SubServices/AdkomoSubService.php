<?php

namespace App\Services\SubServices;

class AdkomoSubServices
{
    /**
     * Mapping champ Adkomo => clé dans $specifics.
     * TODO: aligner avec les vrais custom_field_X du formulaire emprunteur
     * (voir FiliassurSubServices::make_assurance_pret_datas).
     */
    const SPECIFICS_KEYS = [
        'loanType'         => 'custom_field_1',
        'loanAmount'       => 'custom_field_2',
        'loanDuration'     => 'custom_field_3',
        'interestRate'     => 'custom_field_4',
        'remainingCapital' => 'custom_field_5',
        'asset'            => 'custom_field_6',
        'loanNumber'       => 'custom_field_7',
        'people'           => 'custom_field_8',
        'bank'             => 'custom_field_9',
        'smoker'           => 'custom_field_10',
        'job'              => 'profession',
    ];

    /**
     * TODO: IDs de civilityModelId non fournis dans la doc Adkomo (pourtant obligatoire).
     * Renseigner ['mr' => ID, 'mme' => ID] dès réception.
     */
    const CIVILITY_IDS = [];

    const LOAN_TYPE = [
        'amortissable'  => 2302,
        'palier'        => 2307,
        'relais'        => 2301,
        'in_fine'       => 2304,
        'taux_zero'     => 2305,
        'taux_variable' => 2303,
        'autre'         => 2306,
    ];

    const ASSET = [
        'nouveau'  => 3554, // Assurer un nouveau prêt immobilier
        'en_cours' => 3555, // Changer l'assurance d'un prêt en cours
    ];

    const JOB = [
        'Artisan'             => 1915,
        'Chef entreprise'     => 1916,
        'Commercant'          => 1913,
        'Employe'             => 1897,
        'Cadre'               => 1897,
        'ouvrier'             => 1902,
        'profession-liberale' => 2974,
        'Retraite'            => 1906,
        'autre'               => 1909,
    ];

    const LOAN_NUMBER = [1 => 2313, 2 => 2314, 3 => 2315, 4 => 2316, 5 => 2317];

    const PEOPLE = [
        'seul'   => 3559,
        'couple' => 6596,
    ];

    const SMOKER = [
        'oui' => 3565,
        'non' => 3566,
    ];

    const BANK_OTHERS = 3581;
    const BANKS = [
        'caisse d\'epargne' => 3621,
        'banque populaire'  => 3568,
        'bnp paribas'       => 3569,
        'boursorama'        => 3570,
        'banque palatine'   => 3571,
        'credit agricole'   => 3572,
        'lcl'               => 3573,
        'credit du nord'    => 3574,
        'credit foncier'    => 3575,
        'credit mutuel'     => 3576,
        'fortuneo'          => 3577,
        'hello bank'        => 3578,
        'ing'               => 3579,
        'societe generale'  => 3580,
        'axa'               => 3567,
        'cic'               => 3619,
        'la banque postale' => 3620,
    ];

    /**
     * Construit le payload Adkomo (assurance emprunteur).
     */
    public static function make_adkomo_emprunteur_datas($classics, $specifics)
    {
        $k = self::SPECIFICS_KEYS;

        $data = [
            'deliveryId'        => self::env('ADKOMO_DELIVERY_ID'),
            'authKey'           => self::env('ADKOMO_AUTH_KEY'),
            'firstName'         => $classics['firstname'] ?? '',
            'lastName'          => $classics['lastname'] ?? '',
            'email'             => $classics['email'] ?? '',
            'phoneNumberMobile' => self::format_phone($classics['phone'] ?? ''),
            'birthDate'         => self::format_birthdate($classics['birthdate'] ?? null),
            'postalCode'        => $classics['zipcode'] ?? '',
            'city'              => $classics['city'] ?? '',

            'assetToInsureModelId'  => self::ASSET[self::norm($specifics[$k['asset']] ?? '')] ?? self::ASSET['nouveau'],
            'loanType1ModelId'      => self::LOAN_TYPE[self::norm($specifics[$k['loanType']] ?? '')] ?? self::LOAN_TYPE['autre'],
            // Montant / durée / taux : valeurs brutes, Adkomo convertit en ID (séparateur décimal ".")
            'loanAmount1ModelId'        => self::to_number($specifics[$k['loanAmount']] ?? null),
            'totalDurationLoan1ModelId' => self::to_number($specifics[$k['loanDuration']] ?? null),
            'interestRateLoan1ModelId'  => self::to_number($specifics[$k['interestRate']] ?? null),
            'remainingCapitalLoanModelId' => self::to_number($specifics[$k['remainingCapital']] ?? null),

            'loanNumberModelId'     => self::LOAN_NUMBER[min(5, max(1, (int) ($specifics[$k['loanNumber']] ?? 1)))],
            'peopleToInsureModelId' => self::PEOPLE[self::norm($specifics[$k['people']] ?? '')] ?? self::PEOPLE['seul'],
            'bankNameModelId'       => self::bank_id($specifics[$k['bank']] ?? ''),
            'jobModelId'            => self::JOB[$specifics[$k['job']] ?? ''] ?? self::JOB['autre'],
            'smokerModelId'         => self::SMOKER[self::norm($specifics[$k['smoker']] ?? '')] ?? self::SMOKER['non'],
            'projectDescription'    => $specifics['project_description'] ?? '',
        ];

        if (! empty(self::CIVILITY_IDS)) {
            $data['civilityModelId'] = self::CIVILITY_IDS[$classics['civility'] ?? ''] ?? null;
        }

        // Retire les champs vides pour laisser Adkomo valider uniquement ce qui est fourni
        return array_filter($data, function ($v) {
            return $v !== null && $v !== '';
        });
    }

    /**
     * Normalise la réponse Adkomo au format standard des WS.
     * status 1 = accepté (leadId) / status 3 = rejeté (reason)
     */
    public static function make_adkomo_emprunteur_responses($json_response, $output)
    {
        if (($json_response['status'] ?? null) === 1) {
            return [
                "status"       => "success",
                "api_response" => $output,
                "id_part"      => $json_response['leadId'] ?? '',
                "ws_statut"    => "ok",
                "description"  => "lead has been sent successfully to ADKOMO EMPRUNTEUR",
            ];
        }

        return [
            "status"       => "error",
            "api_response" => $output,
            "id_part"      => "",
            "ws_statut"    => "error",
            "description"  => $json_response['reason'] ?? "error sending lead to ADKOMO EMPRUNTEUR",
        ];
    }

    // helpers

    public static function is_mobile($phone)
    {
        return (bool) preg_match('/^0[67]\d{8}$/', $phone);
    }

    public static function format_phone($phone)
    {
        return preg_replace('/^(?:\+?33|0)/', '0', preg_replace('/[^\d+]/', '', (string) $phone));
    }

    private static function format_birthdate($birthdate)
    {
        if (empty($birthdate)) {
            return null;
        }
        try {
            return (new \DateTime($birthdate))->format('Y-m-d');
        } catch (\Exception $e) {
            return null;
        }
    }

    private static function to_number($value)
    {
        if ($value === null || $value === '') {
            return null;
        }
        $clean = str_replace([' ', ','], ['', '.'], (string) $value);
        return is_numeric($clean) ? $clean + 0 : null;
    }

    private static function bank_id($name)
    {
        $name = self::plain($name);
        foreach (self::BANKS as $label => $id) {
            if ($name === $label || strpos($name, $label) !== false) {
                return $id;
            }
        }
        return self::BANK_OTHERS;
    }

    // minuscules, sans accents, espaces conservés (pour les banques)
    private static function plain($value)
    {
        $value = mb_strtolower(trim((string) $value), 'UTF-8');
        return strtr($value, ['é' => 'e', 'è' => 'e', 'ê' => 'e', 'à' => 'a', 'ç' => 'c', 'ô' => 'o', '’' => "'"]);
    }

    // idem + espaces/tirets => underscore (pour les enums: "in fine" => "in_fine")
    private static function norm($value)
    {
        return str_replace([' ', '-'], '_', self::plain($value));
    }

    private static function env($key)
    {
        $v = $_ENV[$key] ?? getenv($key);
        return $v === false ? '' : $v;
    }
}