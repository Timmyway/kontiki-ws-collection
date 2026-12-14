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
    /**
     * Duplicate the classic informations of a lead
     * @param array $classic_info
     * @param object $connexion
     * @return int ID of the new lead
     */
    public static function duplicate_classic_lead(array $classic_info, $connexion): int
    {
        $query = AdditionalProcessRequests::duplicate_classic_lead();
        $stmt = $connexion->prepare($query);

        $values = array_map(
            fn (string $column) => $classic_info[$column],
            AdditionalProcessRequests::CLASSIC_COLUMNS
        );

        $stmt->bind_param(str_repeat('s', count($values)), ...$values);
        $stmt->execute();

        return $connexion->insert_id;
    }
    /**
     * Duplicate the specific informations of a lead
     * @param array $specific_info
     * @param int $new_element_id
     * @param string $partenaire
     * @param object $connexion
     * @return int ID of the new lead
     */
    public static function duplicate_specific_lead($specific_info, $new_element_id, $partenaire, $connexion): int
    {
        $query = AdditionalProcessRequests::duplicate_specific_lead($partenaire);
        $stmt = $connexion->prepare($query);

        $specific_info['leads_id'] = $new_element_id; // ID of the cloned lead

        $values = array_map(
            fn (string $column) => $specific_info[$column],
            AdditionalProcessRequests::get_specific_columns($partenaire)
        );

        $stmt->bind_param(
            str_repeat(
                's', 
                count($values)
            ),
            ...$values
        );
        $stmt->execute();

        return $connexion->insert_id;
    }
}