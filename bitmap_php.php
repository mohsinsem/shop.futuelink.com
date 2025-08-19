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
		echo "<script>window.location.href='buycredits.php';</script>";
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
		
		$id = $_SESSION['GSM_FUS_ECustomerId'];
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
		if($address != ''){
			$Address 	= $address;
		}
		else{
			$Address 	= $rowUser->Address;
		}
		if($city != ''){
			$City 	= $city;
		}
		else{
			$City 		= $rowUser->City;
		}
		$State 		= $rowUser->State;
		$Zip 		= $rowUser->Zip;
		$Country 	= $rowUser->Country;

			
		include 'process_bitmap.php';
		//include '../process_bitmap_new.php';
	}
	
}
include 'bitmap_php_other.php';
include 'clientfooter.php'
?>