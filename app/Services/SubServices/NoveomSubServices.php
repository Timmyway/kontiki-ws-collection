<?php // app/Services/SubServices/NoveomSubServices.php

namespace App\Services\SubServices;

use App\Services\ApiService;

class NoveomSubServices
{
    private const URL = 'https://compiexe.irsh.fr/ws/lead/add';
    
    private const API_KEY   = 'KONTIKI';
    private const CODEMEDIA = 'KONTIKI';
    
    private const TEST_MODE = false;


    private const PRODUCTS = [
        'douche' => 'D',
    ];
    
    private const LOG_PREFIXES = [
        'moveom' => 'travaux/douches_',
    ];

    public static function make_data($classics, $specifics, $tag)
    {
        $phone = preg_replace('/\D/', '', $classics['phone']);
        $phone = preg_replace('/^(?:33|0)/', '0', $phone);

        $homeType = [
            'Maison'      => 1,
            'Appartement' => 2,
        ];
        $relationType = [
            'Proprietaire' => 1,
            'Locataire'    => 0,
        ];

        $data = [
            'API_KEY'         => self::API_KEY,
            'CI_CODEMEDIA'    => self::CODEMEDIA,
            'CI_PRODUIT'      => self::PRODUCTS[$tag] ?? null,
            'CI_CIVILITE'     => self::civility($classics['civility'] ?? ''),
            'CI_PRENOM'       => $classics['firstname'],
            'CI_NOM'          => $classics['lastname'],
            'CI_EMAIL'        => $classics['email'],
            'CI_TEL1'         => $phone,
            'CI_ADRESSE1'     => $classics['address'] ?? '',
            'CI_POSTAL'       => $classics['zipcode'] ?? '',
            'CI_VILLE'        => $classics['city'] ?? '',
            'CI_HABITATION'   => $homeType[$specifics['type_logement'] ?? ''] ?? '',
            'CI_PROPRIETAIRE' => $relationType[$classics['situation'] ?? ''] ?? '',
            'CI_OPTIN'        => (int) $classics['cgu_optin'],
            'CI_OPTINPART'    => (int) $classics['cgu_partener'],
        ];

        if (!empty($classics['birthdate'])) {
            $data['CI_DATENAISSANCE'] = (new \DateTime($classics['birthdate']))->format('Y-m-d');
        }

        if (self::TEST_MODE) {
            $data['CI_TEST'] = 1;
        }

        return $data;
    }

    private static function civility($value)
    {
        $value = strtolower(trim($value));

        if (in_array($value, ['mme', 'madame', 'mlle', 'mademoiselle'], true)) {
            return 'Mme';
        }
        if (in_array($value, ['mr', 'm', 'm.', 'monsieur'], true)) {
            return 'Mr';
        }

        return '';
    }

    public static function response($output)
    {
        $decoded = json_decode($output, true);
        $code    = is_array($decoded) ? ($decoded['RESPONSE'] ?? null) : null;
        $log     = is_array($decoded) ? ($decoded['LOG'] ?? '') : '';
        $id      = is_array($decoded) ? ($decoded['ID'] ?? '') : '';

        if ($code === 'OK') {
            return [
                'status'       => 'success',
                'api_response' => $output,
                'id_part'      => $id,
                'ws_statut'    => 'ok',
                'description'  => 'lead has been send successfully to Noveom',
            ];
        }

        if ($code === 'DUPLICATE') {
            return [
                'status'       => 'error',
                'api_response' => $output,
                'id_part'      => $id,
                'ws_statut'    => 'error',
                'description'  => 'duplicate lead',
            ];
        }
     
        return [
            'status'       => 'error',
            'api_response' => $output,
            'id_part'      => '',
            'ws_statut'    => 'error',
            'description'  => $code === 'FAILED'
                ? 'api key rejected'
                : 'error sending leads' . ($log ? ': ' . $log : ''),
        ];
    }

    public static function logger($file, $new_data)
    {
        $data = [];

        if (file_exists($file)) {
            $data = json_decode(file_get_contents($file), true) ?: [];
        }

        $data[] = $new_data;

        file_put_contents($file, json_encode($data), LOCK_EX);
    }

    public static function send($model, $campagne)
    {
        $classics  = $model->getClassics();
        $specifics = $model->getSpecifics();

        if (!isset(self::PRODUCTS[$campagne])) {
            return ApiService::common_internal_server_error();
        }

        $data    = self::make_data($classics, $specifics, $campagne);
        $logfile = self::LOG_PREFIXES[$campagne];
        $logDir  = dirname(__DIR__, 3) . '/logs/' . $logfile;

        try {
            $loggedData = $data;
            unset($loggedData['API_KEY']);
            self::logger($logDir . 'moveom_before.json', $loggedData);

            $curl = curl_init(self::URL);
            curl_setopt_array($curl, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST           => true,
                CURLOPT_POSTFIELDS     => http_build_query($data),
                CURLOPT_TIMEOUT        => 30,
            ]);
            $output = curl_exec($curl);

            if ($output === false) {
                $error = curl_error($curl);
                curl_close($curl);
                self::logger($logDir . 'moveom_after.json', ['curl_error' => $error]);

                return ApiService::common_internal_server_error();
            }
            curl_close($curl);

            $logdata = json_decode($output, true) ?? $output;
            self::logger($logDir . 'moveom_after.json', $logdata);

            return self::response($output);
        } catch (\Exception $e) {
            return ApiService::common_internal_server_error();
        }
    }
}