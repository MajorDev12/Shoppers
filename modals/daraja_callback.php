<?php
// daraja_callback.php

// Capture raw input from Safaricom
$callbackJSON = file_get_contents('php://input');
$callbackData = json_decode($callbackJSON, true);

file_put_contents(__DIR__ . "/callback_test.log", "Pinged: " . date('Y-m-d H:i:s') . PHP_EOL, FILE_APPEND);


// Default response to Safaricom
$response = [
    "ResultCode" => 0,
    "ResultDesc" => "Callback received successfully"
];

// Check if the response is valid
if (isset($callbackData['Body']['stkCallback'])) {
    $stkCallback = $callbackData['Body']['stkCallback'];

    $merchantRequestID = $stkCallback['MerchantRequestID'];
    $checkoutRequestID = $stkCallback['CheckoutRequestID'];
    $resultCode        = $stkCallback['ResultCode'];
    $resultDesc        = $stkCallback['ResultDesc'];

    if ($resultCode == 0) {
        // ✅ Payment successful
        $amount     = $stkCallback['CallbackMetadata']['Item'][0]['Value'] ?? 0;
        $mpesaReceipt = $stkCallback['CallbackMetadata']['Item'][1]['Value'] ?? '';
        $phoneNumber  = $stkCallback['CallbackMetadata']['Item'][4]['Value'] ?? '';

        createMpesaPayment($merchantRequestID, $checkoutRequestID, $resultCode, $resultDesc, $amount, $mpesaReceipt, $phoneNumber);
    } else {
        // ❌ Payment failed or cancelled
        createMpesaFailures($merchantRequestID, $checkoutRequestID, $resultCode, $resultDesc);
    }
}

// Send response back to Safaricom
header('Content-Type: application/json');
echo json_encode($response);
