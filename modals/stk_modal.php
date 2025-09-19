<?php


function IntaSendStkPush($phoneNumber, $amount) {
    // 🔑 Replace with your IntaSend API keys
    $secretKey    = "ISSecretKey_test_c4acf736-9c35-4dd1-af01-c3652518dcb0";
    $publicKey = "ISPubKey_test_b571d4b2-2c86-47c5-ae9b-591c42618406";
    $url       = "https://payment.intasend.com/api/v1";

    $payload = [
        "phone_number" => $phoneNumber,
        "amount"       => (int)$amount,
        "narrative"    => "Order Payment",
        "currency"     => "KES"
    ];

    $headers = [
        "Content-Type: application/json",
        "Authorization: Bearer $secretKey",
        "X-API-KEY: $publicKey"
    ];

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

    $result = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $err = curl_error($ch);
    curl_close($ch);

    if ($err) {
        return [
            "status"  => "error",
            "message" => "cURL error: " . $err
        ];
    }

    $response = json_decode($result, true);

    if ($httpCode === 200 && isset($response["invoice"])) {
        return [
            "status"   => "success",
            "message"  => "STK push sent successfully.",
            "invoice"  => $response["invoice"],
            "checkout" => $response
        ];
    } else {
        return [
            "status"  => $httpCode,
            "message" => $response["detail"] ?? "Unknown error occurred"
        ];
    }
}



function darajaStkPush($phone, $amount) {
    // --- Safaricom Daraja credentials ---
    $consumerKey = MPESA_CONSUMER_KEY;
    $consumerSecret = MPESA_CONSUMER_SECRET;
    $BusinessShortCode = MPESA_SHORT_CODE;
    $Passkey = MPESA_PASSKEY;

    $AccountReference = 'Shoppers Online';
    $TransactionDesc = 'Order Payment';
    $Timestamp = date('YmdHis');
    $Password = base64_encode($BusinessShortCode . $Passkey . $Timestamp);

    // --- Step 1: Get Access Token ---
    $tokenUrl = 'https://sandbox.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials';
    $credentials = base64_encode("$consumerKey:$consumerSecret");

    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, $tokenUrl);
    curl_setopt($curl, CURLOPT_HTTPHEADER, ['Authorization: Basic ' . $credentials]);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    $token_response = curl_exec($curl);

    if (curl_errno($curl)) {
        return ['status' => 'error', 'message' => 'Token request error: ' . curl_error($curl)];
    }
    curl_close($curl);

    $token_data = json_decode($token_response, true);
    if (!isset($token_data['access_token'])) {
        return ['status' => 'error', 'message' => 'Failed to get access token', 'raw' => $token_response];
    }
    $access_token = $token_data['access_token'];

    // --- Step 2: Initiate STK Push ---
    $stkUrl = 'https://sandbox.safaricom.co.ke/mpesa/stkpush/v1/processrequest';
    $stk_push_data = [
        'BusinessShortCode' => $BusinessShortCode,
        'Password'          => $Password,
        'Timestamp'         => $Timestamp,
        'TransactionType'   => 'CustomerPayBillOnline',
        'Amount'            => $amount,
        'PartyA'            => $phone,
        'PartyB'            => $BusinessShortCode,
        'PhoneNumber'       => $phone,
        'CallBackURL'       => MPESA_CALLBACK_URL,
        'AccountReference'  => $AccountReference,
        'TransactionDesc'   => $TransactionDesc
    ];

    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, $stkUrl);
    curl_setopt($curl, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $access_token
    ]);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_POST, true);
    curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($stk_push_data));

    $response = curl_exec($curl);

    if (curl_errno($curl)) {
        $error = curl_error($curl);
        curl_close($curl);
        return ['status' => 'error', 'message' => 'cURL Error: ' . $error];
    }

    curl_close($curl);
    $responseData = json_decode($response, true);

    if (isset($responseData['ResponseCode']) && $responseData['ResponseCode'] == "0") {
        return ['status' => 'success', 'data' => $responseData];
    } else {
        return ['status' => 'error', 'message' => $responseData['errorMessage'] ?? 'Unknown error', 'raw' => $responseData];
    }
}

?>
