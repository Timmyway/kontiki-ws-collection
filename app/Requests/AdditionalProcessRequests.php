<?php
namespace App\Requests;

class AdditionalProcessRequests
{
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
}