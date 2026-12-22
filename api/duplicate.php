<?php
require_once('../bootstrap/app.php');
use App\Controllers\LoginController;
use App\Services\AdditionalProcess;

if($_SERVER["REQUEST_METHOD"] == "POST"){
    global $conn;
    // JSON input data
    if (empty($_POST)) {
        $input_data = json_decode(file_get_contents('php://input'), true);
    } else {
        $input_data = $_POST;
    }
    try{
        $login_data = LoginController::makeLoginData($input_data);
        $classic_info = AdditionalProcess::get_all_classic_info($input_data['id'], $conn);
        $specific_info = AdditionalProcess::get_all_specific_info($input_data['id'], $login_data['partname'], $conn);
        if(!$classic_info || !$specific_info){
            http_response_code(404);
            echo json_encode(array("error" => "Lead not found"));
            exit();
        }
        $new_element_id = AdditionalProcess::duplicate_classic_lead($classic_info, $conn, $input_data["category"]);
        AdditionalProcess::duplicate_specific_lead($specific_info, $new_element_id, $login_data['partname'], $conn);
        http_response_code(201);
        echo json_encode([
            "status" => "success",
            "success" => "Lead duplicated successfully",
            "new_element_id" => $new_element_id
        ]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(array("error" => "Internal Server Error", "message" => $e->getMessage()));
        exit();
    }
}
else if($_SERVER["REQUEST_METHOD"] == "OPTIONS"){
    http_response_code(200);
    echo json_encode(array("success" => "The desired method is POST"));
}
else{
    http_response_code(405);
    echo json_encode(array("error" => "Method Not Allowed"));
}