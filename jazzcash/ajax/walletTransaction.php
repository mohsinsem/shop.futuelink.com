
<?php

include "../gateway/config.php";

//============================Get Form Values=========================================================
$packagePrice = 100;
//============================Get EForm Values=========================================================


//=============================JazzCash API Configurations=============================================
$pp_Amount = $packagePrice * 100;

// echo "<pre>";
// print_r($_REQUEST);
// exit;


$MerchantID = JAZZCASH_MERCHANT_ID; //Your Merchant from transaction Credentials
$Password = JAZZCASH_PASSWORD; //Your Password from transaction Credentials
$HashKey = JAZZCASH_INTEGERITY_SALT; //Your HashKey/integrity salt from transaction Credentials
$ReturnURL = JAZZCASH_RETURN_URL; //Your Return URL, It must be static


date_default_timezone_set("Asia/karachi");

$Amount = $pp_Amount; //Last two digits will be considered as Decimal thats the reason we are multiplying amount with 100 in line number 11
$BillReference = "billRef"; //use AlphaNumeric only
$Description = "Product test description"; //use AlphaNumeric only
$IsRegisteredCustomer = "No"; // do not change it
$Language = JAZZCASH_LANGUAGE; // do not change it
$TxnCurrency = JAZZCASH_CURRENCY_CODE; // do not change it
$TxnDateTime = date('YmdHis');
$TxnExpiryDateTime = date('YmdHis', strtotime('+1 Days'));
$TxnRefNumber = 'EHB'.date('YmdHis') . mt_rand(10, 100);
$TxnType = ""; // Leave it empty
$Version = JAZZCASH_API_VERSION_2;
$SubMerchantID = ""; // Leave it empty
$BankID = ""; // Leave it empty
$ProductID = ""; // Leave it empty
$ppmpf_1 = ""; // use to store extra details (use AlphaNumeric only)
$ppmpf_2 = ""; // use to store extra details (use AlphaNumeric only)
$ppmpf_3 = ""; // use to store extra details (use AlphaNumeric only)
$ppmpf_4 = ""; // use to store extra details (use AlphaNumeric only)
$ppmpf_5 = ""; // use to store extra details (use AlphaNumeric only)


// JazzCash API endpoint (Replace with the actual endpoint from JazzCash)
$url = "https://sandbox.jazzcash.com.pk/ApplicationAPI/API/2.0/Purchase/DoMWalletTransaction";


if(isset($_POST['amount'])){
    // Your API credentials and transaction details
    $data = [
        'pp_Amount'           => $_POST['amount'] * 1000, // Amount in paisa (1000 means 10 PKR)
        'pp_BillReference'    => 'billRef1234', // Amount in paisa (1000 means 10 PKR)
        'pp_CNIC'             => isset($_POST['cnic']) ? $_POST['cnic'] : '345678', // CNIC number of the wallet holder
        'pp_Description'      => 'Payment for order', // Description for the transaction
        'pp_Language'         => 'EN', // Language (EN for English)
        'pp_MerchantID'       => $MerchantID, // Your JazzCash Merchant ID
        'pp_MobileNumber'     => isset($_POST['mobile']) ? $_POST['mobile'] : '03123456789', // Customer's mobile number (in format 923XXXXXXXXX)
        'pp_Password'         => $Password, // Your JazzCash API password
        'pp_TxnCurrency'      => "PKR", 
        'pp_TxnDateTime'      => $TxnDateTime, 
        'pp_TxnExpiryDateTime'  => $TxnExpiryDateTime, 
        'pp_TxnRefNo'         => RAND(100000,9999999), // Unique Transaction Reference Number
        //'pp_Version'          => '2.0', // API version
        //'pp_TxnType'          => 'MWALLET', // Mobile wallet transaction type
    ];

        

    // JazzCash requires you to calculate the secure hash using HMAC-SHA256 and your secret key
    $secretKey = $HashKey; // Provided by JazzCash
    $hashString = $secretKey.'';
    foreach ($data as $key => $value) {
        $hashString .= '&' . $value;
    
    }

    $secureHash = hash_hmac('sha256', ltrim($hashString, '&'), $secretKey);
    $data['pp_SecureHash'] = $secureHash; // Add secure hash to the data array



    // echo "<pre>";
    // print_r($data);
    // exit;

    // Initialize cURL session
    $ch = curl_init();

    // Set cURL options
    curl_setopt($ch, CURLOPT_URL, $url); // API endpoint
    curl_setopt($ch, CURLOPT_POST, true); // Sending POST request
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); // Return the response as a string
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data)); // Send data as form-urlencoded

    // Execute cURL request and capture the response
    $response = curl_exec($ch);

    $json_response = json_decode($response);

    $data = array();
   

    // Check for errors
    if (curl_errno($ch)) {
        
        $data['msg'] = 'Error:' . curl_error($ch);
        $data['code'] = 1;

    } else {
        $data['msg'] = $json_response->pp_ResponseMessage;
        $data['code'] = $json_response->pp_ResponseCode;
    }

    // Close cURL session
    curl_close($ch);

    
    echo json_encode($data);
    exit;

}



?>
