<?php
function generateSignature($timestamp, $nonce, $body, $secretKey) {
 $payload = "$timestamp\n$nonce\n$body\n";
 $signature = hash_hmac('sha512', $payload, $secretKey, true);
 return bin2hex($signature);
}
$currentTimeSeconds = microtime(true);
$timestamp = round($currentTimeSeconds * 1000); // use milliseconds as timestamp
$nonce = "abcd1234"; // random string, whatever you want, no more than 32 characters
$secretKey = 'x6iz3S2Vy6IW3hYM8nm1J0Bsf-g7jJz1sb0dyvwXyRQ=';
$clientIdV2 = 'McnGvKvozOogWVRT';

// create order as example
// URL to which the POST request will be sent
$url = 'https://openplatform.gateapi.io/v1/pay/checkout/order';
// Data to be sent in the request body
$data = array(
    'merchantTradeNo' => "futue-test-".time(),
    'env' => array(
        'terminalType' => 'APP'
    ),
    'currency' => 'BTC',
    'orderAmount' => '118.75',
    'merchantUserId' => time() * 1000,
    'goods' => array(
        'goodsType' => '02',
        'goodsName' => 'Futue Testing',
        'goodsDetail' => ' Gate IO Payment for Futue Payment#' . time()
    ),
    'chain' => 'BSC',
    'fullCurrType' => 'BTC_BSC',
    'returnUrl' => 'https://shop.futuelink.com/gate-io-callback.php',
    'cancelUrl' => 'https://shop.futuelink.com'
);
// Convert the data to JSON format
$jsonData = json_encode($data);
//echo "jsonData: $jsonData\n";

$signature = generateSignature($timestamp, $nonce, $jsonData, $secretKey);
//echo "Signature: " . $signature . "\n";
// Set the HTTP headers for the request
$headers = array(
    'Content-Type: application/json', // Set content type to JSON
    'Content-Length: ' . strlen($jsonData), // Set content length
    'X-GatePay-Certificate-ClientId: ' . $clientIdV2,
    'X-GatePay-Timestamp: '. $timestamp,
    'x-GatePay-Nonce: '. $nonce,
    'x-GatePay-Signature: '. $signature,
);
// Initialize cURL session
$ch = curl_init($url);
// Set cURL options
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST'); // Use POST method
curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData); // Set the data in the request body
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers); // Set the headers
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); // Return the response instead of outputting it
// Execute the cURL session and get the response
$response = curl_exec($ch);

$ed = json_decode($response, true);


echo "<pre>";
print_r($ed);
exit;


if(isset($ed['status']) && $ed['status'] == "SUCCESS"){
    
    $prepayId           = $ed['data']['prepayId'];
    $locationRedirect   = $ed['data']['location'];

    $redirectFile = $locationRedirect;
    echo "<script>window.location = '".$redirectFile."'</script>";		
    exit;

}


// Check for cURL errors
if (curl_errno($ch)) {
     echo 'Error: ' . curl_error($ch);
}
// Close cURL session
curl_close($ch);
// Output the response
echo $response;