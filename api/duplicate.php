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
    $login_data = LoginController::makeLoginData($input_data);
    $classic_info = AdditionalProcess::get_all_classic_info($input_data['id'], $conn);
    $specific_info = AdditionalProcess::get_all_specific_info($input_data['id'], $login_data['partname'], $conn);
    if(!$classic_info || !$specific_info){
        http_response_code(404);
        echo json_encode(array("error" => "Lead not found"));
        exit();
    }
    var_dump("-------------------------------------------");
    var_dump($classic_info);
    var_dump("-------------------------------------------");
    var_dump($specific_info);
    var_dump("-------------------------------------------");
}
else if($_SERVER["REQUEST_METHOD"] == "OPTIONS"){
    http_response_code(200);
    echo json_encode(array("success" => "The desired method is POST"));
}
else{
    http_response_code(405);
    echo json_encode(array("error" => "Method Not Allowed"));
}