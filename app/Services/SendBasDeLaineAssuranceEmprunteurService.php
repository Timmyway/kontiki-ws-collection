<?php
namespace App\Services;

use App\Providers\CurlProvider;
use App\Models\ApiModel as AssuranceEmprunteurModel;

class SendBasDeLaineAssuranceEmprunteurService extends \App\Services\ApiService
{

    # leads specifics information
    private $assurance_emprunteur_model;

    /**
     * Assurance Api Class Constructor
     * @param mixed $lead
     * @param mixed $assurance_data
     * @param mixed $client_id
     * @param mixed $date_of_insert
     */
    public function __construct($lead = null, $assurance_data = null, $client_id = null, $date_of_insert = null)
    {
        $this->assurance_emprunteur_model = new AssuranceEmprunteurModel($lead, $assurance_data, $client_id, $date_of_insert);
    }

    /**
     * Factorized sending method.
     * @return array
     */
    public function send()
    {
        $id = $this->assurance_emprunteur_model->getClientID();

        switch ($id) {
            case 'bas_de_laine_assurance_emprunteur#1':
                return $this->sendForAdkomo($this->assurance_emprunteur_model);
            default:           
                return [
                    "status"       => "error",
                    "api_response" => "null",
                    "id_part"      => "",
                    "ws_statut"    => "",
                    "description"  => "error sending leads, UNKNOWN CLIENTS",
                    "Clustomer ID"  => $id,
                ];
        }
    }

    /**
     * For Adkomo client.
     * @return array
     */
    private function sendForAdkomo($assurance_emprunteur_model)
    {
        $classics  = $assurance_emprunteur_model->getClassics();
        $specifics = $assurance_emprunteur_model->getSpecifics();

        $url     = "https://lead.adkomo.com/import";
        $logfile = "adkomo";

        try {
            $data = [];

            parent::logger('../logs/bas_de_laine/assurance_emprunteur/' . $logfile . '_before.json', $data);

            $curl_response = CurlProvider::post_requests($url, [], $data);
            $responses     = json_decode($curl_response[0], true);

            parent::logger('../logs/bas_de_laine/assurance_emprunteur/' . $logfile . '_after.json', $responses);

            // if (($responses['code'] ?? null) == 1) {
            if (true) {
                return [
                    "status"       => "success",
                    "api_response" => $curl_response,
                    "id_part"      => $responses['leadId'] ?? '',
                    "ws_statut"    => "ok",
                    "description"  => "lead has been sent successfully to adkomo",
                ];
            } else {
                return [
                    "status"       => "error",
                    "api_response" => $curl_response,
                    "id_part"      => "",
                    "ws_statut"    => "error",
                    "description"  => $responses['response'] ?? "error sending lead to adkomo",
                ];
            }
        } catch (\Exception $e) {
            return parent::common_internal_server_error();
        }
    }
}
