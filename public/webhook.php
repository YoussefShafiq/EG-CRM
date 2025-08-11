<?php
error_reporting(0);
ini_set('display_errors', '0');

require_once '../config/db.php';
require_once '../config/pusher.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    send_response(405, 'error', 'Method Not Allowed');
}

function send_response($code, $status, $message) {
    http_response_code($code);
    echo json_encode(['code' => $code, 'status' => $status, 'message' => $message]);
    log_error($message);
    exit;
}

function log_error($message) {
    $log_file = '../logs/log.txt';
    $timestamp = date('Y-m-d H:i:s');
    file_put_contents($log_file, "[$timestamp] $message\n", FILE_APPEND);
}

try {
    $input = file_get_contents("php://input");

    if (empty($input)) {
        send_response(400, 'error', 'No data received');
    }

    $data = json_decode($input, true);

    if (json_last_error() !== JSON_ERROR_NONE) {
        send_response(400, 'error', 'Invalid JSON data');
    }

    foreach ($data as $lead) {
        if (!isset($lead['api_key']) || !isset($lead['api_password'])) {
            send_response(400, 'error', 'Authentication credentials missing');
        }

        $authUser = $lead['api_key'];
        $authPass = $lead['api_password'];

        if (!authenticate($authUser, $authPass)) {
            send_response(403, 'error', 'Authentication Failed');
        }

        unset($lead['api_key'], $lead['api_password']);

        if (!validate_lead($lead)) {
            send_response(400, 'error', 'Invalid lead data');
        }

        $stmt = $mysqli->prepare("INSERT INTO leads (type, Item_Type_Id, Item_Type, Create_Date, ABD_Id, Encrypted_Quote_id, Custom_Id, Status_Id, Status, Child_Status_Id, Child_Status, Referrer, Referrer_Id, GCLID, `Shipper_First_Name`, `Shipper_Last_Name`, 
        `Shipper_Company_Name`, `Shipper_Email`, `Shipper_Phone_1`, `Shipper_Phone_2`, `Shipper_Phone_Mobile`, 
        `Shipper_Phone_Fax`, `Shipper_Address_1`, `Shipper_Address_2`, `Shipper_Address_City`, `Shipper_Address_State`, 
        `Shipper_Address_Zipcode`, `Shipper_Note`, `Transport_Carrier`, `Transport_Price`, `Transport_Deposit`, 
        `Transport_Carrier_Pay`, `Transport_International_Enabled`, `Transport_Origin_Contact_Name`, 
        `Transport_Origin_Company_Name`, `Transport_Origin_Address_1`, `Transport_Origin_Address_2`, 
        `Transport_Origin_Phone_1`, `Transport_Origin_Phone_2`, `Transport_Origin_Phone_Mobile`, 
        `Transport_Origin_Contact_Email`, `Transport_Origin_City`, `Transport_Origin_State`, 
        `Transport_Origin_Zipcode`, `Transport_Destination_Contact_Name`, `Transport_Destination_Company_Name`, 
        `Transport_Destination_Address_1`, `Transport_Destination_Address_2`, `Transport_Destination_Phone_1`, 
        `Transport_Destination_Phone_2`, `Transport_Destination_Phone_Mobile`, `Transport_Destination_Contact_Email`, 
        `Transport_Destination_City`, `Transport_Destination_State`, `Transport_Destination_Zipcode`, 
        `Transport_Vehicles_v_year`, `Transport_Vehicles_v_make`, `Transport_Vehicles_v_model`, 
        `Transport_Vehicles_veh_op`, `Transport_Available_Date`, `Transport_Available_Date_type`, 
        `Transport_Delivery_Date`, `Transport_Delivery_Date_Type`, `Mileage`, `UserId`, `UserName`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        if ($stmt === false) {
            throw new Exception('Database prepare error');
        }

        $stmt->bind_param(
            "ssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssss",
            $lead['type'],
            $lead['Item_Type_Id'],
            $lead['Item_Type'],
            $lead['Create_Date'],
            $lead['ABD_Id'],
            $lead['Encrypted_Quote_id'],
            $lead['Custom_Id'],
            $lead['Status_Id'],
            $lead['Status'],
            $lead['Child_Status_Id'],
            $lead['Child_Status'],
            $lead['Referrer'],
            $lead['Referrer_Id'],
            $lead['GCLID'],

            $lead['Shipper']['First_Name'],       
            $lead['Shipper']['Last_Name'],        
            $lead['Shipper']['Company_Name'],     
            $lead['Shipper']['Email'],            
            $lead['Shipper']['Phone_1'],          
            $lead['Shipper']['Phone_2'],          
            $lead['Shipper']['Phone_Mobile'],     
            $lead['Shipper']['Phone_Fax'],        
            $lead['Shipper']['Address_1'],        
            $lead['Shipper']['Address_2'],        
            $lead['Shipper']['Address_City'],     
            $lead['Shipper']['Address_State'],    
            $lead['Shipper']['Address_Zipcode'],  
            $lead['Shipper']['Note'],

            $lead['Transport']['Carrier'],
            $lead['Transport']['Price'],
            $lead['Transport']['Deposit'],
            $lead['Transport']['Carrier_Pay'],
            $lead['Transport']['International_Enabled'],
            $lead['Transport']['Origin_Contact_Name'],
            $lead['Transport']['Origin_Company_Name'],
            $lead['Transport']['Origin_Address_1'],
            $lead['Transport']['Origin_Address_2'],
            $lead['Transport']['Origin_Phone_1'],
            $lead['Transport']['Origin_Phone_2'],
            $lead['Transport']['Origin_Phone_Mobile'],
            $lead['Transport']['Origin_Contact_Email'],
            $lead['Transport']['Origin_City'],
            $lead['Transport']['Origin_State'],
            $lead['Transport']['Origin_Zipcode'],
            $lead['Transport']['Destination_Contact_Name'],
            $lead['Transport']['Destination_Company_Name'],
            $lead['Transport']['Destination_Address_1'],
            $lead['Transport']['Destination_Address_2'],
            $lead['Transport']['Destination_Phone_1'],
            $lead['Transport']['Destination_Phone_2'],
            $lead['Transport']['Destination_Phone_Mobile'],
            $lead['Transport']['Destination_Contact_Email'],
            $lead['Transport']['Destination_City'],
            $lead['Transport']['Destination_State'],
            $lead['Transport']['Destination_Zipcode'],
            $lead['Transport']['Vehicles'][0]['v_year'],
            $lead['Transport']['Vehicles'][0]['v_make'],
            $lead['Transport']['Vehicles'][0]['v_model'],
            $lead['Transport']['Vehicles'][0]['veh_op'],
            $lead['Transport']['Available_Date'],
            $lead['Transport']['Available_Date_type'],
            $lead['Transport']['Delivery_Date'],
            $lead['Transport']['Delivery_Date_Type'],
            $lead['Mileage'],
            $lead['UserId'],
            $lead['UserName']
        );

        if ($stmt->execute() === false) {
            throw new Exception('Database execute error');
        }

        $newLeadId = $stmt->insert_id;

        $result = $mysqli->query("SELECT * FROM leads WHERE id = $newLeadId");
        $newLead = $result->fetch_assoc();

        // Notify Pusher about the new lead
        $pusher->trigger('leads', 'new-lead', ['lead' => $newLead]);

        $stmt->close();
    }

    send_response(200, 'success', 'Leads processed successfully');
} catch (Exception $e) {
    send_response(500, 'error', 'An unexpected error occurred');
}

$mysqli->close();
