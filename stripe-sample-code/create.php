<?php

//include('header.php');
require 'vendor/autoload.php';

$urlMain = "https://$_SERVER[HTTP_HOST]/";
$siteUrl = "https://$_SERVER[HTTP_HOST]/paytabs_payments/";

include('../include/php/config.php');

$BACKEND_FOLDER_URL = $urlMain.$BACKEND_FOLDER;
include('../'.$BACKEND_FOLDER.'include/php/config.php');
include('../'.$BACKEND_FOLDER.'include/php/crypt.php');

include('../'.$BACKEND_FOLDER.'include/php/functions.php');
include('../'.$BACKEND_FOLDER.'include/php/db_c_n_f_g.php');
include('../'.$BACKEND_FOLDER.'include/php/cd14db.class.php');

$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
$connection = new mysqli($DB_SERVER, $DB_USER, $DB_PASS, $DB_BASE);

require_once '../include/php/htmlpurifier/library/HTMLPurifier.auto.php';

$BASE_URL = getBaseUrl();
$purifier = new	HTMLPurifier();

$row = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_payment_methods WHERE PaymentMethodId = '38'");
    

if (isset($row->IsLiveMode) && $row->IsLiveMode == '1'){

    if (isset($row->APIUsername) && $row->APIUsername != '')
    {
        $API_USERNAME = stripslashes($row->APIUsername); // This is secret key
        $API_PASSWORD = stripslashes($row->APIPassword); // This is Publich key
        
        $paymentMethodId    = stripslashes($row->PaymentMethodId);
        $paymentMethodName    = stripslashes($row->PaymentMethod);
    }
}
else{
    if (isset($row->APIUsernameDev) && $row->APIUsernameDev != '')
    {
        $API_USERNAME = stripslashes($row->APIUsernameDev); // This is secret key
        $API_PASSWORD = stripslashes($row->APIPasswordDev); // This is Publich key
        
        $paymentMethodId    = stripslashes($row->PaymentMethodId);
        $paymentMethodName    = stripslashes($row->PaymentMethod);
    }
}

// This is a public sample test API key.
// Don’t submit any personally identifiable information in requests made with this key.
// Sign in to see your own test API key embedded in code samples.
\Stripe\Stripe::setApiKey($API_USERNAME);
// \Stripe\Stripe::setApiKey('sk_live_KvaM3exPtsM7xCFviGyCSuVZ');

function calculateOrderAmount(array $items): int {
    // Replace this constant with a calculation of the order's amount
    // Calculate the order total on the server to prevent
    // people from directly manipulating the amount on the client
    return 100;
}

header('Content-Type: application/json');

try {
    
    // retrieve JSON from POST body
    $jsonStr = file_get_contents('php://input');
    $jsonObj = json_decode($jsonStr);
    $paymentId = $jsonObj->items[0]->paymentId;
	
    // Create a PaymentIntent with amount and currency
    $paymentIntent = \Stripe\PaymentIntent::create([
        'amount' => $jsonObj->items[0]->amount * 100,
        'currency' => 'AED',
        'description' => 'Invoice # ' . $paymentId,
		'statement_descriptor' => 'Futue Link Trading FZE',
        'automatic_payment_methods' => [
            'enabled' => true,
        ],
    ]);

    $output = [
        'clientSecret' => $paymentIntent->client_secret,
    ];
	
	if($paymentId != '' && isset($paymentIntent->id)){
		$paymentIntent = $paymentIntent->id;
		
		$objDBCD14->execute("UPDATE tbl_gf_order_payments SET PaymentIntent = '$paymentIntent' WHERE OrderPaymentId = '$paymentId'");
	}
	
	
    echo json_encode($output);
} catch (Error $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}