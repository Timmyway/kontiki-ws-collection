<?php

namespace App\Controllers;

class BasDeLaineAssuranceEmprunteurController
{
    /**
     * Method that provide assurance emprunteur data on the right format.
     * @param mixed $input_data
     * @return array
     */
    public static function MakeBasDeLaineAssuranceEmprunteurData($input_data)
    {
        
        /**
        * create lead assurance emprunteur DATA payload
        */
        $assurance_emprunteur_data = array(
            "capital_restant"  => $input_data['capital_restant'] ?? '',
            "taux_assurance"   => $input_data['taux_assurance'] ?? '',
            "duree_restante"   => $input_data['duree_restante'] ?? '',
            "emprunteurs"      => $input_data['emprunteurs'] ?? '',
            "utm_source"       => $input_data['utm_source'] ?? '',
            "utm_medium"       => $input_data['utm_medium'] ?? '',
            "utm_campaign"     => $input_data['utm_campaign'] ?? '',
            "utm_content"      => $input_data['utm_content'] ?? '',
            "utm_term"         => $input_data['utm_term'] ?? '',
            "gclid"            => $input_data['gclid'] ?? '',
            "fbclid"           => $input_data['fbclid'] ?? '',
        );

        return $assurance_emprunteur_data;
    }

    /**
     * Method for saving assurance emprenteur data inner bas_de_laine_assurance_emprunteur table on the DB.
     * @param mixed $conn
     * @param mixed $lead
     * @param mixed $bas_de_laine_assurance_emprunteur_data
     * @return void
     */
    public static function save($conn, $lead, $bas_de_laine_assurance_emprunteur_data)
    {
        try {
            $sql = 'INSERT INTO bas_de_laine_assurance_emprunteur (capital_restant, taux_assurance, duree_restante, emprunteurs, utm_source, utm_medium, utm_campaign, utm_content, utm_term, gclid, fbclid, leads_id)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)';
            $stmt = mysqli_prepare($conn, $sql);

            self::bind($stmt, 'sssssssssssi', $bas_de_laine_assurance_emprunteur_data, $lead);

            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        } catch (\Throwable $th) {
            var_dump($th);
            file_put_contents('save_bas_de_laine_assurance_emprunteur_error.txt', $th);
            return false;
        }
    }

    /**
     * Method to update the assurance emprunteur data on the DB.
     * @param mixed $conn
     * @param mixed $lead
     * @param mixed $bas_de_laine_assurance_emprunteur_data
     * @return bool
     */
    public static function update($conn, $lead, $bas_de_laine_assurance_emprunteur_data)
    {
        try {
            $stmt = mysqli_prepare($conn, "UPDATE bas_de_laine_assurance_emprunteur SET capital_restant=?, taux_assurance=?, duree_restante=?, emprunteurs=?, utm_source=?, utm_medium=?, utm_campaign=?, utm_content=?, utm_term=?, gclid=?, fbclid=? WHERE leads_id=?");

            self::bind($stmt, 'sssssssssssi', $bas_de_laine_assurance_emprunteur_data, $lead);

            $ok = mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            return $ok;
        } catch (\Throwable $th) {
            var_dump($th);
            file_put_contents('update_bas_de_laine_assurance_emprunteur_error.txt', $th);
            return false;
        }
    }

    /**
     * Method to update the assurance emprunteur data on the DB.
     * @param mixed $stmt
     * @param mixed $field_count
     * @param mixed $bas_de_laine_assurance_emprunteur_data
     * @param mixed $lead
     * @return void
     */
    private static function bind($stmt, $field_count, $bas_de_laine_assurance_emprunteur_data, $lead) {
        $capital_restant = $bas_de_laine_assurance_emprunteur_data['capital_restant'] ?? '';
        $taux_assurance = $bas_de_laine_assurance_emprunteur_data['taux_assurance'] ?? '';
        $duree_restante = $bas_de_laine_assurance_emprunteur_data['duree_restante'] ?? '';
        $emprunteurs = $bas_de_laine_assurance_emprunteur_data['emprunteurs'] ?? '';
        $utm_source = $bas_de_laine_assurance_emprunteur_data['utm_source'] ?? '';
        $utm_medium = $bas_de_laine_assurance_emprunteur_data['utm_medium'] ?? '';
        $utm_campaign = $bas_de_laine_assurance_emprunteur_data['utm_campaign'] ?? '';
        $utm_content = $bas_de_laine_assurance_emprunteur_data['utm_content'] ?? '';
        $utm_term = $bas_de_laine_assurance_emprunteur_data['utm_term'] ?? '';
        $gclid = $bas_de_laine_assurance_emprunteur_data['gclid'] ?? '';
        $fbclid = $bas_de_laine_assurance_emprunteur_data['fbclid'] ?? '';
        $leads_id = (int) $lead['lead_id'];

        mysqli_stmt_bind_param($stmt, $field_count,
            $capital_restant,
            $taux_assurance,
            $duree_restante,
            $emprunteurs,
            $utm_source,
            $utm_medium,
            $utm_campaign,
            $utm_content,
            $utm_term,
            $gclid,
            $fbclid,
            $leads_id
        );
    }
}