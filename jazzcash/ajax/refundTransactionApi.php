
<?php

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

include "../gateway/config.php";
include "../jazzcash-master/jazzcash.php";

$MerchantID = JAZZCASH_MERCHANT_ID; //Your Merchant from transaction Credentials
$Password = JAZZCASH_PASSWORD; //Your Password from transaction Credentials
$HashKey = JAZZCASH_INTEGERITY_SALT; //Your HashKey/integrity salt from transaction Credentials
$ReturnURL = JAZZCASH_RETURN_URL; //Your Return URL, It must be static

// Merchant ID
define('JC_MERCHANT_ID', $MerchantID);
// Password (auto generated)
define('JC_PASS', $Password);
// Integrity Salt (auto generated)
define('JC_SALT', $HashKey);
// Change only if URLs are different
define('JC_LIVE_URL', 'https://production.jazzcash.com.pk');
define('JC_SANDBOX_URL', 'https://sandbox.jazzcash.com.pk');

date_default_timezone_set("Asia/karachi");

// Initialize refund parameters
$txnRefNo = $_POST['refNo']; // Original transaction reference number
$amount = $_POST['amount']; // Amount to refund in paisas (i.e., 1000 = 10 PKR)
$merchantId = $MerchantID; // Your merchant ID
$password = $Password; // Merchant password
$integritySalt = $HashKey; // Provided by JazzCash

// Inquire payment.


// Prepare refund request payload
$requestData1 = [
    'pp_MerchantID' => $merchantId,
    'pp_Password' => $password,
    'pp_TxnRefNo' => $txnRefNo,
    
];

$secretKey = $HashKey; // Provided by JazzCash
$hashString = $secretKey.'';
ksort($requestData1);

foreach ($requestData1 as $key => $value) {
    $hashString .= '&' . $value;
}

// echo $hashString;
// exit;

$secureHash = hash_hmac('sha256', ltrim($hashString, '&'), $secretKey);
$requestData1['pp_SecureHash'] = $secureHash; // Add secure hash to the data array


// Initialize cURL
$curl1 = curl_init();

curl_setopt_array($curl1, array(
    CURLOPT_URL => "https://sandbox.jazzcash.com.pk/ApplicationAPI/API/PaymentInquiry/Inquire",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => http_build_query($requestData1),
));

// Execute cURL request
$response1 = curl_exec($curl1);
$json = json_decode($response1);


if($json->pp_ResponseCode == '000'){

        // Prepare refund request payload
    $requestData = [
        'pp_Amount' => $amount,
        'pp_MerchantID' => $merchantId,
        'pp_Password' => $password,
        'pp_TxnCurrency' => 'PKR',
        'pp_TxnRefNo' => $txnRefNo,
        
    ];

    $secretKey = $HashKey; // Provided by JazzCash
    $hashString = $secretKey.'';
    ksort($requestData);

    foreach ($requestData as $key => $value) {
        $hashString .= '&' . $value;
    }

    // echo $hashString;
    // exit;

    $secureHash = hash_hmac('sha256', ltrim($hashString, '&'), $secretKey);
    $requestData['pp_SecureHash'] = $secureHash; // Add secure hash to the data array


    // Initialize cURL
    $curl = curl_init();

    curl_setopt_array($curl, array(
        CURLOPT_URL => "https://sandbox.jazzcash.com.pk/ApplicationAPI/API/authorize/Refund",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => http_build_query($requestData),
    ));

    // Execute cURL request
    $response = curl_exec($curl);

    // Check for errors
    if ($response === false) {
        $error = curl_error($curl);
        $msg =  "cURL Error: $error";

            
        $dataResponse['msg']    = $msg;
        $dataResponse['status'] = 0;

        echo json_encode($dataResponse);
        exit;
        
    } else {
        // Process the response
        $responseData = json_decode($response, true);
        
        $dataResponse['msg']    = $responseData['responseMessage'];
        $dataResponse['status'] = 0;
    
        echo json_encode($dataResponse);
        exit;

    }

    curl_close($curl);

}
else{

    
    $dataResponse['msg']    = $json->responseMessage;
    $dataResponse['status'] = 0;

    echo json_encode($dataResponse);
    exit;
    
}

?>
