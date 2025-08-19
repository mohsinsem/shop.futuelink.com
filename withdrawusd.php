<?
require('include/php/startsession.php');
include 'header_includes.php';
include('include/php/checkshopexpiry.php');
include 'shop-header.php';
include($BACKEND_FOLDER."include/php/crypt.php");

error_reporting(0);

$id = isset($_REQUEST['id']) ? $purifier->purify(check_input($_REQUEST['id'], $objDBCD14->dbh)) : '0';
$amounEdit = $disableFeature = $pID = $fee = $pID = $html = '';

if($id){
	
	$rowInv = $objDBCD14->queryUniqueObject("SELECT OrderPaymentId, OrderPrice, CustomerId, Amount, B.PaymentMethod AS PaymentMode, Amount, PaymentStatus, PayerEmail, TransactionId, A.IsWithDraw, PayMethodTypeId, IsPckgPurchase, Comments, DATE(PaymentDtTm) AS InvoiceDate,  Currency, ByAdmin,  PaymentMethodId FROM tbl_gf_order_payments A LEFT JOIN  
			tbl_gf_payment_methods B ON (A.PaymentMethod = B.PaymentMethodId) WHERE OrderPaymentId = '$id' AND CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."'");
	
	if($rowInv){
		
		$amounEdit = $rowInv->OrderPrice;
		$pID = $rowInv->PaymentMethodId;
		$disableFeature = 1;
		
		$html = '';
		$html .='<div class="row">';
		if(isset($id))
		{
			$rsFields = $objDBCD14->query("SELECT * FROM tbl_gf_invoice_withdraw_details WHERE InvId = '$id'");
			$count = $objDBCD14->numRows($rsFields);
			if($count != 0)
			{
				while($row1 = $objDBCD14->fetchNextObject($rsFields))
				{
					$html .='<div class="form-group col-md-12"> <label class="form-label">'.$row1->MetaKey.':*</label> <input type="text" class="form-control" placeholder=""  name="Custom_'.$row1->MetaKey.'" value="'.$row1->MetaValue.'" required /> </div>';
				}
			}
		}
		$html .='</div>';

	}	
	
}
$comments = $message = $strBlockedPIds = $myCredits = $messageError = '';

$rwBalance = $objDBCD14->queryUniqueObject("SELECT OhHoldPaymentsDate,Balance,AddFunds,AllowWithDrawUsd,ProofIdentFile,ProofAddFile,IsManualFiles,MerchantAccount FROM tbl_gf_customers WHERE CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."'");

$withdraw_start_date = $rwBalance->OhHoldPaymentsDate;
$checkWithDraw = $rwBalance->AllowWithDrawUsd;
$isMerchant = $rwBalance->MerchantAccount;
$ARR_KEYS = getDataEncKeys($objDBCD14);

if (isset($rwBalance->Balance) && $rwBalance->Balance != '')
{
	$myCredits = decryptFormData($rwBalance->Balance, $ARR_KEYS[0], $ARR_KEYS[1]);
}

$rwSetting = $objDBCD14->queryUniqueObject("SELECT UsdPaymentOnHoldDays FROM tbl_gf_email_settings WHERE Id = 1");
$days = $rwSetting->UsdPaymentOnHoldDays;

$verified = 0;
//Check if files submited
if($rwBalance->ProofIdentFile == '' || $rwBalance->ProofAddFile == ''){
	// check if admin Manually allow
	if($rwBalance->IsManualFiles == 1){
		$verified = 1;
	}
}
else if($rwBalance->ProofIdentFile != '' || $rwBalance->ProofAddFile != ''){
	$verified = 2;
	// check if admin Manually allow
	if($rwBalance->IsManualFiles == 1){
		$verified = 1;
	}
}

$rwBPMs = $objDBCD14->queryUniqueObject("SELECT BlockedPMethodIds FROM tbl_gf_customers A, tbl_gf_countries B WHERE A.CountryId = B.CountryId AND CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."'");
if (isset($rwBPMs->BlockedPMethodIds) && $rwBPMs->BlockedPMethodIds != '')
{
	$strBlockedPIds = " AND PaymentMethodId NOT IN ($rwBPMs->BlockedPMethodIds)";	
}

$rsPMethods = $objDBCD14->query("SELECT PaymentMethodId, PaymentMethod, Fee, Vat,Flat, Description, PayMethodTypeId, PayImage,MinCredits,MaxCredits FROM tbl_gf_payment_methods 
				WHERE DisablePaymentMethod = 0 AND ForWholeSale = '1' AND PaymentMethodId IN (SELECT PaymentMethodId FROM tbl_gf_customer_payment_methods 
				WHERE IsWithDraw = 1 )  ORDER BY OrderBy");


$rsPMethods2 = $objDBCD14->query("SELECT PaymentMethodId, PaymentMethod, Fee, Vat,Flat, Description, PayMethodTypeId, PayImage,MinCredits,MaxCredits FROM tbl_gf_payment_methods 
				WHERE DisablePaymentMethod = 0 AND ForWholeSale = '1' AND PaymentMethodId IN (SELECT PaymentMethodId FROM tbl_gf_customer_payment_methods 
				WHERE IsWithDraw = 1) ORDER BY OrderBy");

$rsPMethodsFirst = $objDBCD14->queryUniqueObject("SELECT PaymentMethodId, PaymentMethod, Fee, Vat,Flat, Description, PayMethodTypeId, PayImage,MinCredits,MaxCredits,Flat FROM tbl_gf_payment_methods 
				WHERE DisablePaymentMethod = 0 AND ForWholeSale = '1' AND PaymentMethodId IN (SELECT PaymentMethodId FROM tbl_gf_customer_payment_methods 
				WHERE IsWithDraw = 1) $strBlockedPIds ORDER BY OrderBy ");


$maxCredits = isset($rsPMethodsFirst->MaxCredits) ? $rsPMethodsFirst->MaxCredits : '';
$flat = isset($rsPMethodsFirst->Flat) ? $rsPMethodsFirst->Flat : '';

$totalUsdBalance = 0;

$userTotalUsdBalance = $objDBCD14->queryUniqueObject("SELECT SUM(OrderPrice) as 'totalUsdBalance' FROM `tbl_gf_order_payments` WHERE `CustomerId` = '".$_SESSION['GSM_FUS_ECustomerId']."' AND PaymentMethod = 41 AND PaymentStatus = 2 AND DATE(PaymentDtTm) >= '".$withdraw_start_date."' ORDER BY `OrderPaymentId` DESC ");
$totalUsdBalance = isset($userTotalUsdBalance->totalUsdBalance) ? $userTotalUsdBalance->totalUsdBalance : 0;


$userTotalUsdBalancewithdraw = $objDBCD14->queryUniqueObject("SELECT SUM(OrderPrice) as 'totalUsdBalance' FROM `tbl_gf_order_payments` WHERE `CustomerId` = '".$_SESSION['GSM_FUS_ECustomerId']."' AND PaymentMethod = 41 AND PaymentStatus = 2 AND DATE(PaymentDtTm) >= '".$withdraw_start_date."' AND DATE(PaymentDtTm) < DATE_SUB(CURDATE(), INTERVAL 7 DAY) ORDER BY `OrderPaymentId` DESC ");
$totalUsdBalanceWithDraw = isset($userTotalUsdBalancewithdraw->totalUsdBalance) ? $userTotalUsdBalancewithdraw->totalUsdBalance : 0;

$userTotalUsdBalanceHold = $objDBCD14->queryUniqueObject("SELECT SUM(OrderPrice) as 'totalUsdBalance' FROM `tbl_gf_order_payments` WHERE `CustomerId` = '".$_SESSION['GSM_FUS_ECustomerId']."' AND PaymentMethod = 41 AND PaymentStatus = 2 AND DATE(PaymentDtTm) >= '".$withdraw_start_date."' AND DATE(PaymentDtTm) > now() - interval $days DAY ORDER BY `OrderPaymentId` DESC ");
$totalUsdBalanceHold = isset($userTotalUsdBalanceHold->totalUsdBalance) ? $userTotalUsdBalanceHold->totalUsdBalance : 0;


// If limit is 0 then make it 100000
if($maxCredits == 0){
	$maxCredits = 1000000;
}


if(isset($_REQUEST['btnWithDraw']))
{
	$payMethId 			 = $_REQUEST['pMethod'];
	$withDrawAmount 	 = $_REQUEST['txtCredits'];
	$vat 				 = $_REQUEST['hdVat'.$payMethId];
	$flat 				 = $_REQUEST['hdFlat'.$payMethId];
	$withDrawAmountTotal = $_REQUEST['grdTotal'] + $flat + $vat;
	
	//$withDrawAmountTotal = $withDrawAmountTotal - $flat;
	
	
	// Check submitted amount and amount in user account
	if($_REQUEST['txtCredits'] <= 0)
	{
		$messageError .= ' Invalid amount '.$_REQUEST['txtCredits'];
	}
	else if($myCredits < $withDrawAmountTotal)
	{
		$messageError .= ' You dnt have enough balance, your balance is '.$myCredits;
	}
	else if($withDrawAmount > $maxCredits)
	{
		$messageError .= ' Amount can not be greater than '.$maxCredits;
	}
	else{
		
		$rowUser = $objDBCD14->queryUniqueObject("SELECT A.* FROM tbl_gf_customers A WHERE CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."'");
		
		$customerId = $rowUser->CustomerId;
		$fName = $rowUser->FirstName;
		$lName = $rowUser->LastName;
		$shpFname = $rowUser->FirstName . ' ' . $rowUser->LastName;
		$shpEmail = $userEmail = $rowUser->UserName;
		$shpAddress = $rowUser->Address;
		$shpState = $rowUser->State;
		$shpCity = $rowUser->City;
		$shpZip = $rowUser->Zip;
		$shpCountry = $rowUser->CountryId;
		$shpIp = getRealUserIp();
		$currDtTm = date('Y-m-d H:i:s');
		$percentage = $_REQUEST['grdTotal'] - $_REQUEST['txtCredits'];
		
		$customFields = array();
		$postedValues = $_REQUEST;
		foreach($postedValues as $key=>$value){
			if(strpos($key, 'Custom_') !== false){
				$customFields['keys'][] = str_replace('Custom_','',$key);
				$customFields['values'][] = $value;
			}
			
		}
		//With draw amount from account
		$objDBCD14->execute("INSERT INTO tbl_gf_order_payments (OrderPrice, Amount, FirstName, LastName, Email, PaymentMethod, PaymentDtTm, Currency, PaymentStatus, CustomerId,TransactionId,PayerEmail,Fee,ShippingFName,ShippingEmail,ShippingAddress,ShippingState,ShippingCity,ShippingZip,ShippingCountry,ShippingIp,IsWithDraw,Flat,Vat) VALUES ('$withDrawAmount', '$withDrawAmountTotal', '$fName', '$lName', '$userEmail', '$payMethId', '$currDtTm', 'USD', '5', '$customerId', '','$shpEmail','$percentage','$shpFname','$shpEmail','$shpAddress','$shpState','$shpCity','$shpZip','$shpCountry','$shpIp',1,'$flat','$vat')");
				
		$invId = $objDBCD14->lastInsertedId();
		
		$objDBCD14->execute("INSERT INTO withdraw_usd_payments (InvoiceId, Amount,CustomerId) VALUES ('$invId', '$withDrawAmount','$customerId')");
		$z=0;
		foreach($customFields['keys'] as $singleRecord){
			
			$value = $customFields['values'][$z];
			$objDBCD14->execute("INSERT INTO tbl_gf_invoice_withdraw_details (InvId, MetaKey, MetaValue) VALUES ('$invId', '$singleRecord', '$value')");
			$z++;
		}
							
		$message = '$'.$withDrawAmount . " Withdraw Payment request has been made successfully! Please wait for admin approval!";
		$comments = ' Withdraw amount ' . $withDrawAmount;	
		updateCustomerBalance($invId, $customerId, 'withdraw', $objDBCD14,$withDrawAmountTotal,$comments,$percentage,'3');
		
		// Send Bot Message
		sendBotMessage($customerId,$message,$objDBCD14);
		
		$arr = getEmailDetails($objDBCD14);
		withdrawEmail($invId,$arr,$objDBCD14);
	}
	$message .= '</p>';
}


$CONVERSION_RATE = 1;
$MIN_CREDITS = '';
$MAX_CREDITS = '';
$minCr = $MIN_CREDITS;
$maxCr = $MAX_CREDITS;
if(is_numeric($MIN_CREDITS))
	$minCr = $MIN_CREDITS * $CONVERSION_RATE;
if(is_numeric($MAX_CREDITS))
	$maxCr = $MAX_CREDITS * $CONVERSION_RATE;

$rowUserUsdWithDraws = $objDBCD14->queryUniqueObject("SELECT SUM(Amount) as 'Amount' FROM withdraw_usd_payments WHERE CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."'");
$rowUserUsdWithDrawsLastWeek = $objDBCD14->queryUniqueObject("SELECT SUM(Amount) as 'Amount' FROM withdraw_usd_payments WHERE  DATE(CreatedAt) > now() - interval 1 week  AND CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."'");

$amountUsdWirhtdrawLastWeek = isset($rowUserUsdWithDrawsLastWeek->Amount) ? $rowUserUsdWithDrawsLastWeek->Amount : 0;

$amountUsdWirhtdraw = isset($rowUserUsdWithDraws->Amount) ? $rowUserUsdWithDraws->Amount : 0;
$totalUsdBalance = $totalUsdBalance - $amountUsdWirhtdraw;
$totalUsdBalanceWithDraw = $totalUsdBalanceWithDraw - $amountUsdWirhtdraw;
$totalUsdBalanceHold = $totalUsdBalanceHold - $amountUsdWirhtdrawLastWeek;

$CPANELTHEME = 1;
if($CPANELTHEME == '0')
{
	include "template$THEME/addcredits_gf.php"; ?>
	<script language="javascript" src="include/js/modules/addcredits.js?v=<? echo rand_string(5);?>"></script>
<?
}
else if($CPANELTHEME == '1')
{
	include "template$THEME/withdrawusd.php";  ?>
	<? if($disableFeature == 0){ ?>
		<script language="javascript" src="include/js/modules/withdraw.js?v=<? echo rand_string(5);?>"></script>
	<? } ?>
<?
}
include 'clientfooter.php'
?>