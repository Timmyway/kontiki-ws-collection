<?php
namespace App\Requests;

class AdditionalProcessRequests
{
    public const CLASSIC_COLUMNS = [
        'receive_date', 'call_up_moment', 'email', 'email_verify', 'firstname', 'lastname',
        'civility', 'birthdate', 'zipcode', 'city', 'address', 'phone', 'phone_verify', 'mode',
        'call_status', 'unreachable_number', 'affiliateID', 'ip', 'userAgent', 'referer',
        'fournisseurs_id', 'fournisseurs_tags_id', 'description_call', 'lead_status',
        'user_sender', 'accept_cgu', 'accept_cgu_partner', 'optin_email', 'optin_sms',
        'optin_tracker', 'optin_tmk', 'optout_postal',
    ];
    /**
     * Provide SQL query for getting the classic informations about a lead by its ID
     * @param string $id
     * @return string
     */
    public static function get_all_classic_info($id): string
    {
        return 'SELECT * FROM leads WHERE id = ' . $id;
    }
    /**
     * Provide SQL query for getting the specific informations about a lead by its ID
     * @param string $id
     * @param string $partenaire
     * @return string
     */
    public static function get_all_specific_info($id, $partenaire): string
    {
        global $partners;
        if (in_array($partenaire, $partners["travaux"])) {
            /* --- for tag = TRAVAUX --- */
            return 'SELECT * FROM travaux WHERE leads_id = ' . $id;
        } elseif (in_array($partenaire, $partners["defisc"])) {
            /* --- for tag = DEFISCALISATION --- */
            return 'SELECT * FROM defiscalisation WHERE leads_id = ' . $id;
        } elseif (in_array($partenaire, $partners["insurances"])) {
            /* --- for tag = INSURANCES --- */
            return 'SELECT * FROM assurances WHERE leads_id = ' . $id;
        } elseif (in_array($partenaire, $partners["formations"])) {
            /* --- for tag = FORMATIONS --- */
            return 'SELECT * FROM formations WHERE leads_id = ' . $id;
        } elseif (in_array($partenaire, $partners["securities"])) {
            /* --- for tag = SECURITIES --- */
            return 'SELECT * FROM securities WHERE leads_id = ' . $id;
        } elseif (in_array($partenaire, $partners["finances"])) {
            /* --- for tag = RACHAT_DE_CREDITS --- */
            return 'SELECT * FROM rachat_de_credits WHERE leads_id = ' . $id; 
        } elseif (in_array($partenaire, $partners["assurance_auto"])) {
            /* --- for tag = ASSURANCE_AUTO --- */
            return 'SELECT * FROM assurance_auto WHERE leads_id = ' . $id;
        } elseif (in_array($partenaire, $partners["assurance"])) {
            /* --- for tag = ASSURANCE(Mutuelle senior) --- */
            return 'SELECT * FROM assurance WHERE leads_id = ' . $id;
        } elseif (in_array($partenaire, $partners["jeconduis"])) {
            /* --- for tag = JECONDUIS --- */
            return 'SELECT * FROM jeconduis WHERE leads_id = ' . $id;
        } elseif (in_array($partenaire, $partners["boussole_retraite"])) {
            /* --- for tag = BOUSOLE RETRAITE --- */
            return 'SELECT * FROM boussole_retraite WHERE leads_id = ' . $id;
        // } elseif (in_array($partenaire, $partners["energies_comparaison"])) {
        //     /* --- for tag = COMPARATEUR D'ENEREGIE --- */
        //     return 'SELECT * FROM energies WHERE leads_id = ' . $id;
        } elseif (in_array($partenaire, $partners["bas_de_laine_assurance_emprunteur"])) {
            /* --- for tag = BAS_DE_LAINE_ASSURANCE_EMPRUNTEUR --- */
            return 'SELECT * FROM bas_de_laine_assurance_emprunteur WHERE leads_id = ' . $id;
        } else {
            return '';
        }
    }
    /**
     * Provide SQL query for getting the classic informations about a lead by its ID
     * @return string
     */
    public static function duplicate_classic_lead(): string
    {
        $columns = implode(', ', array_map(fn($column) => "`$column`", self::CLASSIC_COLUMNS));
        $placeholders = implode(', ', array_fill(0, count(self::CLASSIC_COLUMNS), '?'));

        return "INSERT INTO leads ($columns) VALUES ($placeholders)";
    }
    /**
     * Returns the list of specific columns for the leads table depends on the campaign(partner)
     * @param string $partenaire
     * @return array
     */
    public static function get_specific_columns($partenaire): array
    {
        global $partners;
        if (in_array($partenaire, $partners["travaux"])) {
            /* --- for tag = TRAVAUX --- */
            return [
                'lp_version', 'baseid', 'affiliateID', 'date_start', 'budget', 'description', 'situation_immo', 'call_status', 'call_description', 'unreachable_number', 'type_chauffage', 'type_logement', 'nb_fenetre', 'partToInsulate', 'leads_fournisseurs_tags_id', 'leads_fournisseurs_id', 'travaux_kontiki_id', 'type_emetteur', 'type_client', 'surface_logement', 'preferred_contact_time', 'custom_field_1', 'custom_field_2', 'custom_field_3', 'custom_field_4', 'custom_field_5', 'leads_id'
            ];
        } elseif (in_array($partenaire, $partners["defisc"])) {
            /* --- for tag = DEFISCALISATION --- */
            return [
                'imposition', 'matrimonialSituation', 'status_leads', 'age', 'affiliateid', 'acceptCGU', 'call_status', 'call_description', 'unreachable_number', 'user-agent', 'referer', 'ip', 'prelevement_impot', 'status_logement', 'birthdate_year', 'economie_a_placer', 'impotsAnnuels', 'leads_fournisseurs_id', 'leads_fournisseurs_tags_id', 'leads_id'
            ];
        } elseif (in_array($partenaire, $partners["insurances"])) {
            /* --- for tag = INSURANCES --- */
            return [
                'bank', 'property_assurance', 'objectif_assurance', 'montant_pret', 'quote_type', 'taux_pret', 'duree_pret', 'professionnal_situation', 'custom_field_1', 'custom_field_2', 'custom_field_3', 'custom_field_4', 'custom_field_5', 'custom_field_6', 'custom_field_7', 'custom_field_8', 'leads_fournisseurs_id', 'leads_fournisseurs_tags_id', 'leads_id'
            ];
        } elseif (in_array($partenaire, $partners["formations"])) {
            /* --- for tag = FORMATIONS --- */
            return [
                'situationPro', 'langue', 'leads_fournisseurs_id', 'leads_fournisseurs_tags_id', 'custom_field_1', 'custom_field_2', 'custom_field_3', 'custom_field_4', 'custom_field_5', 'leads_id'
            ];
        } elseif (in_array($partenaire, $partners["securities"])) {
            /* --- for tag = SECURITIES --- */
            return [
                'canal', 'leads_fournisseurs_id', 'leads_fournisseurs_tags_id', 'custom_field_1', 'custom_field_2', 'leads_id'
            ];
        } elseif (in_array($partenaire, $partners["finances"])) {
            /* --- for tag = RACHAT_DE_CREDITS --- */
            return [
                'status_logement', 'fichage', 'contract', 'nb_credit_conso', 'mensualites_conso', 'restant_du_conso', 'type_credit_conso', 'nb_credit_immo', 'mensualites_immo', 'restant_du_immo', 'revenu_mensuel', 'leads_fournisseurs_id', 'leads_fournisseurs_tags_id', 'leads_id'
            ]; 
        } elseif (in_array($partenaire, $partners["assurance_auto"])) {
            /* --- for tag = ASSURANCE_AUTO --- */
            return [
                'registration', 'brand', 'custom_field_1', 'date_insured', 'leads_fournisseurs_id', 'leads_fournisseurs_tags_id', 'leads_id'
            ];
        } elseif (in_array($partenaire, $partners["assurance"])) {
            /* --- for tag = ASSURANCE(Mutuelle senior) --- */
            return [
                'besoin', 'regime_social', 'profession', 'profession_compl', 'situation_famille', 'nombre_enfant', 'assurer_conjoint', 'cid', 'leads_fournisseurs_id', 'leads_fournisseurs_tags_id', 'leads_id'
            ];
        } elseif (in_array($partenaire, $partners["jeconduis"])) {
            /* --- for tag = JECONDUIS --- */
            return [
                'country', 'origine', 'datecollecte', 'urlcollecte', 'delai', 'type_achat', 'financement', 'budget', 'nb_personnes', 'usage', 'kilometrage', 'motorisation', 'borne_recharge', 'boite', 'priorite', 'carrosserie', 'marques_modeles', 'duree_conservation', 'note_libre', 'recommendation_source', 'leads_id'
            ];
        } elseif (in_array($partenaire, $partners["boussole_retraite"])) {
            /* --- for tag = BOUSOLE RETRAITE --- */
            return [
                'tranche_age', 'preoccupation', 'preparation', 'connaissances', 'risque', 'statut_logement', 'revenu', 'capacite_epargne', 'profile_id', 'profile_name', 'lead_temperature', 'tags', 'leads_id'
            ];
        // } elseif (in_array($partenaire, $partners["energies_comparaison"])) {
        //     /* --- for tag = COMPARATEUR D'ENEREGIE --- */
        //     return [
        //         'type_energie', 'montant_approximatif_facture', 'type_fournisseur_actuel', 'statut_logement', 'type_logement', 'surface_approximative_logement', 'nombre_personne_foyer', 'list_projet', 'leads_id'
        //     ];
        } elseif (in_array($partenaire, $partners["bas_de_laine_assurance_emprunteur"])) {
            /* --- for tag = BAS_DE_LAINE_ASSURANCE_EMPRUNTEUR --- */
            return [
                'capital_restant', 'taux_assurance', 'duree_restante', 'emprunteurs', 'utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term', 'gclid', 'fbclid', 'leads_id'
            ];
        } else {
            return [];
        }
    }
    /**
     * Provide SQL query for getting the specific informations about a lead by its ID
     * @param string $partenaire
     * @return string
     */
    public static function duplicate_specific_lead($partenaire): string
    {
        $SPECIFIC_COLUMNS = self::get_specific_columns($partenaire);
        $columns = implode(', ', array_map(fn($column) => "`$column`", $SPECIFIC_COLUMNS));
        $placeholders = implode(', ', array_fill(0, count($SPECIFIC_COLUMNS), '?'));

        global $partners;
        if (in_array($partenaire, $partners["travaux"])) {
            /* --- for tag = TRAVAUX --- */
            return "INSERT INTO travaux ($columns) VALUES ($placeholders)";
        } elseif (in_array($partenaire, $partners["defisc"])) {
            /* --- for tag = DEFISCALISATION --- */
            return "INSERT INTO defiscalisation ($columns) VALUES ($placeholders)";
        } elseif (in_array($partenaire, $partners["insurances"])) {
            /* --- for tag = INSURANCES --- */
            return "INSERT INTO assurances ($columns) VALUES ($placeholders)";
        } elseif (in_array($partenaire, $partners["formations"])) {
            /* --- for tag = FORMATIONS --- */
            return "INSERT INTO formations ($columns) VALUES ($placeholders)";
        } elseif (in_array($partenaire, $partners["securities"])) {
            /* --- for tag = SECURITIES --- */
            return "INSERT INTO securities ($columns) VALUES ($placeholders)";
        } elseif (in_array($partenaire, $partners["finances"])) {
            /* --- for tag = RACHAT_DE_CREDITS --- */
            return "INSERT INTO rachat_de_credits ($columns) VALUES ($placeholders)";
        } elseif (in_array($partenaire, $partners["assurance_auto"])) {
            /* --- for tag = ASSURANCE_AUTO --- */
            return "INSERT INTO assurance_auto ($columns) VALUES ($placeholders)";
        } elseif (in_array($partenaire, $partners["assurance"])) {
            /* --- for tag = ASSURANCE(Mutuelle senior) --- */
            return "INSERT INTO assurance ($columns) VALUES ($placeholders)";
        } elseif (in_array($partenaire, $partners["jeconduis"])) {
            /* --- for tag = JECONDUIS --- */
            return "INSERT INTO jeconduis ($columns) VALUES ($placeholders)";
        } elseif (in_array($partenaire, $partners["boussole_retraite"])) {
            /* --- for tag = BOUSOLE RETRAITE --- */
            return "INSERT INTO boussole_retraite ($columns) VALUES ($placeholders)";
        // } elseif (in_array($partenaire, $partners["energies_comparaison"])) {
        //     /* --- for tag = COMPARATEUR D'ENEREGIE --- */
        //     return "INSERT INTO energies ($columns) VALUES ($placeholders)";
        } elseif (in_array($partenaire, $partners["bas_de_laine_assurance_emprunteur"])) {
            /* --- for tag = BAS_DE_LAINE_ASSURANCE_EMPRUNTEUR --- */
            return "INSERT INTO bas_de_laine_assurance_emprunteur ($columns) VALUES ($placeholders)";
        } else {
            return '';
        }
    }
}