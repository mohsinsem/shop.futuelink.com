<?

//include 'clientheader.php';

session_start();
$urlMain = "https://$_SERVER[HTTP_HOST]/";
$siteUrl = "https://$_SERVER[HTTP_HOST]/paytabs_payments/";

include('include/php/config.php');
$BACKEND_FOLDER_URL = $urlMain.$BACKEND_FOLDER;

include($BACKEND_FOLDER.'include/php/config.php');
include($BACKEND_FOLDER."include/php/crypt.php");



include($BACKEND_FOLDER.'include/php/functions.php');

include($BACKEND_FOLDER."include/php/db_c_n_f_g.php");
include($BACKEND_FOLDER."include/php/cd14db.class.php");


$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
$connection = new mysqli($DB_SERVER, $DB_USER, $DB_PASS, $DB_BASE);

require_once 'include/php/htmlpurifier/library/HTMLPurifier.auto.php';
$BASE_URL = getBaseUrl();
$purifier = new	HTMLPurifier();

		
$rstrctdCurrId = isset($_POST['rstrctdCurrId']) ? $purifier->purify(check_input($_POST['rstrctdCurrId'], $objDBCD14->dbh)) : '';
$cRate = '';
$cCurr = 1;
if(isset($_POST['invId']) && isset($_POST['pMId']))
{
	$invId = isset($_POST['invId']) ? $purifier->purify(check_input($_POST['invId'], $objDBCD14->dbh)) : '0';
	$amount = isset($_POST['amount']) ? $purifier->purify(check_input($_POST['amount'], $objDBCD14->dbh)) : '0';
	$srvcTitle = isset($_POST['service']) ? $purifier->purify(check_input($_POST['service'], $objDBCD14->dbh)) : '';
	$pMId = isset($_POST['pMId']) ? $purifier->purify(check_input($_POST['pMId'], $objDBCD14->dbh)) : '0';
	$currency = isset($_POST['currency']) ? $purifier->purify(check_input($_POST['currency'], $objDBCD14->dbh)) : '';
	$address = isset($_POST['address']) ? $purifier->purify(check_input($_POST['address'], $objDBCD14->dbh)) : '';
	$city = isset($_POST['city']) ? $purifier->purify(check_input($_POST['city'], $objDBCD14->dbh)) : '';
	
	if($invId == '0')
	{
		echo 'Can not process';
		exit;
	}
}

if($rstrctdCurrId > 0)
{
	$rwCurr = $objDBCD14->queryUniqueObject("SELECT CurrencyAbb, ConversionRate FROM tbl_gf_currency WHERE CurrencyId = '$rstrctdCurrId'");
	if (isset($rwCurr->CurrencyAbb) && $rwCurr->CurrencyAbb != '')
	{
		$cCurr = $rwCurr->CurrencyAbb;
		$cRate = $rwCurr->ConversionRate;
	}
}

	
//  && isset($_POST['txtLName']) && isset($_POST['btnPPPro']) Removing this from below if
if(isset($_POST['invId']))
{
	$invId = isset($_POST['invId']) ? $purifier->purify(check_input($_POST['invId'], $objDBCD14->dbh)) : '0';

	$rs = $objDBCD14->queryUniqueObject("SELECT A.*, DATE(PaymentDtTm) AS PaymentDtTm, A.PaymentMethod AS PaymentMethodId, B.PaymentMethod FROM tbl_gf_order_payments A, tbl_gf_payment_methods B WHERE A.PaymentMethod = B.PaymentMethodId AND OrderPaymentId = '$invId' AND PaymentStatus = 1");
			
	if (isset($rs->OrderPaymentId) && $rs->OrderPaymentId != '')
	{
		
		$id = $rs->CustomerId;
		//include($BACKEND_FOLDER."include/php/crypt.php");
		$userId = $id;
		$INV_AMOUNT = $amount = $rs->Amount;
		
		$INV_CURRENCY = stripslashes($rs->Currency);
		$PAYMENT_METHOD = stripslashes($rs->PaymentMethod);
		$PAYMENT_METHOD_ID = $rs->PaymentMethodId;
		$customerId = $rs->CustomerId;
		$INV_DT = $rs->PaymentDtTm;
		$foreignAm = $INV_AMOUNT;
		$foreignCurr = $INV_CURRENCY;
		$UNLOCKING_INV_ID = $rs->UnlockInvoiceId;;

		if($rstrctdCurrId > 0)
		{
			$INV_CURRENCY = '$';
			$INV_AMOUNT = roundMe_2Digits($INV_AMOUNT * $cRate);
			//$amount = $INV_AMOUNT;
		}
		
		$rowUser = $objDBCD14->queryUniqueObject("SELECT A.* , B.Country  FROM tbl_gf_customers A LEFT JOIN tbl_gf_countries B ON A.CountryId = B.CountryId WHERE CustomerId = '".$customerId."'");
		
		$fName 	   = 	$rowUser->FirstName;
		$lName 	   = 	$rowUser->LastName;
		$userEmail = 	$rowUser->UserName;

		$UserName 	= $userEmail;
		$FirstName 	= $fName;
		$LastName 	= $lName;
		$customerId = $rowUser->CustomerId;
		$Phone 		= $rowUser->Phone;
		$address 	= $rowUser->Address;
		$city 		= $rowUser->City;
		$state 		= $rowUser->State;
		$Zip 		= $rowUser->Zip;
		$country 	= $rowUser->Country;

			
		
		$row = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_payment_methods WHERE PaymentMethodId = '$PAYMENT_METHOD_ID'");

		$BASE_URL = getBaseUrl();

		if (isset($row->APIUsername) && $row->APIUsername != '')
		{
			$API_USERNAME = stripslashes($row->APIUsername);
			$API_PASSWORD = stripslashes($row->APIPassword);
			$API_KEY 	  = stripslashes($row->SecretAPIKey);
			$CallBackURL  = stripslashes(str_replace('http://','https://',$row->PaymentURL));
			$outlet_id    = stripslashes($row->Username);
		}

		$rstrctdCurrId = 2;
		if($rstrctdCurrId > 0)
		{
			$rwCurr = $objDBCD14->queryUniqueObject("SELECT CurrencyAbb, ConversionRate FROM tbl_gf_currency WHERE CurrencyId = '$rstrctdCurrId'");
			if (isset($rwCurr->CurrencyAbb) && $rwCurr->CurrencyAbb != '')
			{
				$cCurr = $rwCurr->CurrencyAbb;
				$cRate = $rwCurr->ConversionRate;
			}
			//$INV_AMOUNT = 1;
			$INV_AMOUNT = $finalAmount = roundMe_2Digits($INV_AMOUNT * $cRate);
				
		}
		//$INV_AMOUNT = 10; 

			// Implementing Tokenization
			$apikey = $API_KEY;

			$ch1 = curl_init();
			curl_setopt_array($ch1, [
				CURLOPT_URL => 'https://api-gateway.sandbox.ngenius-payments.com/identity/auth/access-token',
				CURLOPT_POST => 1,
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_SSL_VERIFYPEER => false,
				CURLOPT_SSL_VERIFYHOST => false,
				CURLOPT_POSTFIELDS => "{\"NetworkInternational\":\"ni\"}",
				CURLOPT_USERAGENT => $_SERVER['HTTP_USER_AGENT'],
				CURLOPT_HTTPHEADER => array(
					"accept: application/vnd.ni-identity.v1+json",
					"authorization: Basic ".$apikey,
					"content-type: application/vnd.ni-identity.v1+json"
				)
			]);
			$e = curl_exec($ch1);
			if(curl_error($ch1)) {
				exit(curl_error($ch1));
			}
			$ed = json_decode($e, true);
				
			$access_token = $ed['access_token'];
			
			curl_close ($ch1);
			// Creating Order
			$postData = new StdClass(); 
			$postData->action = "SALE"; 
			$postData->amount = new StdClass();
			$postData->amount->currencyCode = "AED"; 
			//$postData->amount->value = round($INV_AMOUNT) * 100; 
			/* $INV_AMOUNT = str_replace(',','',$INV_AMOUNT);
			$INV_AMOUNT = number_format($INV_AMOUNT, 2);
			$INV_AMOUNT = str_replace(',','',$INV_AMOUNT);
			$finalAmount = $INV_AMOUNT * 100; 


			*/

			$callback = $BASE_URL.'callback_otherwebs.php';
			
			$INV_AMOUNT = str_replace(',','',$INV_AMOUNT);
			$INV_AMOUNT = number_format($INV_AMOUNT, 2);
			$INV_AMOUNT = str_replace(',','',$INV_AMOUNT);
			$finalAmount = $INV_AMOUNT * 100; 
			$postData->amount->value = intval(round($finalAmount));
			
			$postData->language = "en"; 
			$postData->emailAddress = $userEmail; 
			$postData->merchantAttributes = new StdClass();
			$postData->merchantAttributes->redirectUrl = $callback; 
			$postData->merchantAttributes->skipConfirmationPage = true; 
			$random_id = $invId;
			$invoiceConcat = 'Invoice-' . $invId;
			$postData->billingAddress = new StdClass();
			$postData->billingAddress->firstName = $fName; 
			$postData->billingAddress->lastName = $lName; 
			$postData->billingAddress->address1 = $address; 
			$postData->billingAddress->city = $city; 
			$postData->billingAddress->state = $state; 
			$postData->billingAddress->countryCode = $country; 
			$postData->merchantOrderReference = $invoiceConcat;
			$outlet = $outlet_id;
			$token  =  $access_token;
	
			$json = json_encode($postData);
			$ch = curl_init(); 
			curl_setopt($ch, CURLOPT_URL, "https://api-gateway.sandbox.ngenius-payments.com/transactions/outlets/".$outlet."/orders"); 
			curl_setopt($ch, CURLOPT_HTTPHEADER, array(
				"Authorization: Bearer ".$token, 
				"Content-Type: application/vnd.ni-payment.v2+json", 
				"x-dhru-callback: 912ec803b2ce49e4a541068d495ab570", 
				"Accept: application/vnd.ni-payment.v2+json")); 
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);   
			curl_setopt($ch, CURLOPT_POST, 1); 
			curl_setopt($ch, CURLOPT_POSTFIELDS, $json); 
			
			$output = json_decode(curl_exec($ch)); 


			$order_reference = $output->reference; 
			$order_paypage_url = $output->_links->payment->href; 
			$cardpay_url = $output->_embedded->payment[0]->_links->self->href;
			$_SESSION['cardpay_url'] 		= $cardpay_url;
			$_SESSION['order_reference'] 	= $order_reference;

			$_SESSION['redirect_invoice'] 	= 1;

			//$abc = $output->_links->payment->href;
			//header("Location:".$abc.'&slim=true');
			curl_close ($ch);	
			$parameters = '&invId='.$invId.'&token='.$token.'&order_reference='.$order_reference;
			$url_network = $order_paypage_url;
			if($cardpay_url){
				//header("Location: " . $order_paypage_url.'?ref='.$order_reference);
				echo "<script>window.location.href = '".$url_network."'</script>";
			}

	}
	
}
include 'bitmap_php_other.php';
include 'clientfooter.php'
?>