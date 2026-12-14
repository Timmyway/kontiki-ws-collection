<?php
namespace App\Services;
use App\Requests\AdditionalProcessRequests;

class AdditionalProcess
{
    /**
     * Provide the classic informations about a lead by its ID
     * @param string $id
     * @param object $connexion
     * @return array
     */
    public static function get_all_classic_info($id, $connexion): array | null
    {
        $query = AdditionalProcessRequests::get_all_classic_info($id);
        $result = $connexion->query($query);
        return $result->fetch_assoc();
    }
    /**
     * Provide the specific informations about a lead by its ID
     * @param string $id
     * @param string $partenaire
     * @param object $connexion
     * @return array
     */
    public static function get_all_specific_info($id, $partenaire, $connexion): array | null
    {
        $query = AdditionalProcessRequests::get_all_specific_info($id, $partenaire);
        $result = $connexion->query($query);
        return $result->fetch_assoc();
    }
}