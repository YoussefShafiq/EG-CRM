<?php
function validate_lead($lead) {
    $required_fields = [
        'Type', 'Item_Type', 'Create_Date', 'ABD_Id', 'Encrypted_Quote_id', 'Status',
        'Referrer', 'Shipper', 'Transport', 'Mileage', 'UserId', 'UserName'
    ];

    foreach ($required_fields as $field) {
        if (!isset($lead[$field]) || empty($lead[$field])) {
            return false;
        }
    }

    $required_shipper_fields = ['First_Name', 'Email', 'Phone_1'];
    foreach ($required_shipper_fields as $field) {
        if (!isset($lead['Shipper'][$field]) || empty($lead['Shipper'][$field]) ) {
            return false;
        }
    }

    $required_transport_fields = ['Available_Date', 'Delivery_Date', 'Vehicles'];
    foreach ($required_transport_fields as $field) {
        if (!isset($lead['Transport'][$field]) || empty($lead['Transport'][$field]) ) {
            return false;
        }
    }

    if (empty($lead['Transport']['Vehicles']) || !isset($lead['Transport']['Vehicles'][0])) {
        return false;
    }

    $required_vehicle_fields = ['v_year', 'v_make', 'v_model'];
    foreach ($required_vehicle_fields as $field) {
        if (!isset($lead['Transport']['Vehicles'][0][$field]) || empty($lead['Transport']['Vehicles'][0][$field]) ) {
            return false;
        }
    }

    return true;
}
