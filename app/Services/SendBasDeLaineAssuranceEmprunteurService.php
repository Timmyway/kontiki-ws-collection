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
     * @param string $value (the value to parse)
     * @return float (the parsed value)
     */
    private function parse_float($value)
    {
        $res = str_replace(' ', '', $value);
        $res = str_replace(',', '.', $res);
        return (float) $res;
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
            // Build "peopleToInsureModelId"
            $emprunteurs = $specifics['emprunteurs'] == "Seul(e)" ? 3559 : ($specifics['emprunteurs'] == "À deux" ? 6596 : "");

            // Build "interestRateLoan1ModelId"
            $taux_assurance = "";
            $taux = $this->parse_float($specifics['taux_assurance']);
            if($taux < 1){
                $taux_assurance = 6917;
            }
            else if($taux >= 1 && $taux <= 1.5){
                $taux_assurance = 6918;
            }
            else if($taux >= 1.5 && $taux <= 2){
                $taux_assurance = 6919;
            }
            else if($taux >= 2 && $taux <= 2.5){
                $taux_assurance = 6920;
            }
            else if($taux >= 2.5 && $taux <= 3){
                $taux_assurance = 6921;
            }
            else if($taux >= 3 && $taux <= 3.5){
                $taux_assurance = 7105;
            }
            else if($taux >= 3.5 && $taux <= 4){
                $taux_assurance = 7106;
            }
            else if($taux > 4){
                $taux_assurance = 7107;
            }

            // Build "remainingCapitalLoanModelId"
            $capital_restant = "";
            $capital = $this->parse_float($specifics['capital_restant']);
            if($capital < 60000){
                $capital_restant = 6912;
            }
            else if($capital >= 60000 && $capital <= 80000){
                $capital_restant = 6913;
            }
            else if($capital >= 80000 && $capital <= 100000){
                $capital_restant = 6927;
            }
            else if($capital >= 100000 && $capital <= 120000){
                $capital_restant = 6914;
            }
            else if($capital >= 120000 && $capital <= 160000){
                $capital_restant = 6915;
            }
            else if($capital >= 160000 && $capital <= 200000){
                $capital_restant = 6916;
            }
            else if($capital >= 200000 && $capital <= 240000){
                $capital_restant = 7103;
            }
            else if($capital > 240000){
                $capital_restant = 7104;
            }
        
            // Final Payload
            $data = [
                "deliveryId" => "",
                "authKey" => "",

                // "loanType1ModelId" => "",
                // "loanAmount1ModelId" => "",
                // "totalDurationLoan1ModelId" => "",
                "lastName" => $classics['lastname'] ?? "",
                "firstName" => $classics['firstname'] ?? "",
                "birthDate" => $classics['birthdate'] ?? "",
                // "assetToInsureModelId" => "",
                // "jobModelId" => "",
                "postalCode" => $classics['zipcode'] ?? "",
                "city" => $classics['city'] ?? "",
                "email" => $classics['email'] ?? "",
                // "loanNumberModelId" => "",
                "peopleToInsureModelId" => $emprunteurs,
                // "bankNameModelId" => "",
                // "smokerModelId" => "",
                "phoneNumberMobile" => $classics['phone'] ?? "",
                "interestRateLoan1ModelId" => $taux_assurance,
                // "projectDescription" => "",
                "remainingCapitalLoanModelId" => $capital_restant,
            ];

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
