<?php

function createMpesaPayment($merchantRequestID, $checkoutRequestID, $resultCode, $resultDesc, $amount, $mpesaReceipt, $phoneNumber){
    global $pdo;

    try {
        $stmt = $pdo->prepare("INSERT INTO mpesa_payments 
            (merchant_request_id, checkout_request_id, result_code, result_desc, amount, mpesa_receipt, phone_number, created_at) 
            VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");

        $stmt->execute([
            $merchantRequestID,
            $checkoutRequestID,
            $resultCode,
            $resultDesc,
            $amount,
            $mpesaReceipt,
            $phoneNumber
        ]);
        return true;
    } catch (\Throwable $th) {
        return false;
    }
}


function createMpesaFailures($merchantRequestID, $checkoutRequestID, $resultCode, $resultDesc){
    global $pdo;

    try {
        $stmt = $pdo->prepare("INSERT INTO mpesa_payments_failures 
            (merchant_request_id, checkout_request_id, result_code, result_desc, created_at) 
            VALUES (?, ?, ?, ?, NOW())");

        $stmt->execute([
            $merchantRequestID,
            $checkoutRequestID,
            $resultCode,
            $resultDesc
        ]);
        return true;
    } catch (\Throwable $th) {
        return false;
    }
}