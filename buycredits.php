<?
require('include/php/startsession.php');
include 'header_includes.php';
include('include/php/checkshopexpiry.php');
include 'shop-header.php';
include($BACKEND_FOLDER."/include/php/crypt.php");

$comments = $message = $strBlockedPIds = $myCredits = '';

$rwBalance = $objDBCD14->queryUniqueObject("SELECT Balance,AddFunds,ProofIdentFile,ProofAddFile,IsManualFiles,MerchantAccount FROM tbl_gf_customers WHERE CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."'");

$checkAddFunds = $rwBalance->AddFunds; 
$isMerchant = $rwBalance->MerchantAccount; 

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

if($rwBalance->Balance != '')
{
	$ARR_KEYS = getDataEncKeys($objDBCD14);
	$myCredits = decryptFormData($rwBalance->Balance, $ARR_KEYS[0], $ARR_KEYS[1]);
//	echo '<li><a href="JavaScript:void(0);">'.$balance.'</a></li>';
}

$rwBPMs = $objDBCD14->queryUniqueObject("SELECT BlockedPMethodIds FROM tbl_gf_customers A, tbl_gf_countries B WHERE A.CountryId = B.CountryId AND CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."'");
if (isset($rwBPMs->BlockedPMethodIds) && $rwBPMs->BlockedPMethodIds != '')
{
	$strBlockedPIds = " AND PaymentMethodId NOT IN ($rwBPMs->BlockedPMethodIds)";	
}
					
$rsPMethods = $objDBCD14->query("SELECT PaymentMethodId, PaymentMethod, Fee, RadarFee, Vat, Flat,FeeReal,FlatReal,FeeTax, Description, PayMethodTypeId, PayImage,MinCredits,MaxCredits FROM tbl_gf_payment_methods 
				WHERE DisablePaymentMethod = 0 AND ForWholeSale = '1' AND IsAddFunds = '1' AND PaymentMethodId IN (SELECT PaymentMethodId FROM tbl_gf_customer_payment_methods 
				WHERE PayMethodTypeId != 30 AND CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."') $strBlockedPIds ORDER BY OrderBy");


$rsPMethodsFirst = $objDBCD14->queryUniqueObject("SELECT PaymentMethodId, PaymentMethod, Fee, Vat, Flat, Description, PayMethodTypeId, PayImage,MinCredits,MaxCredits FROM tbl_gf_payment_methods 
				WHERE DisablePaymentMethod = 0 AND ForWholeSale = '1' AND IsAddFunds = '1' AND PaymentMethodId IN (SELECT PaymentMethodId FROM tbl_gf_customer_payment_methods 
				WHERE IsWithDraw = 0 AND PayMethodTypeId != 30 AND CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."') $strBlockedPIds ORDER BY OrderBy ");

				
if(isset($_REQUEST['pId']))
{
	$pId = $purifier->purify(check_input($_REQUEST['pId'], $objDBCD14->dbh));
	$description = '';
	$row = $objDBCD14->queryUniqueObject("SELECT Description FROM tbl_gf_payment_methods WHERE PaymentMethodId = '$pId'");
	if (isset($row->Description) && $row->Description != '')
		$message = '<p>'.stripslashes($row->Description).'</p>';
}
if(isset($_REQUEST['mc']))
{
	$message = '<p>Invalid value for credits!';
	if(isset($_REQUEST['mic']) && $_REQUEST['mic'] != '')
	{
		$message .= ' Credits can not be lesser than '.$_REQUEST['mic'];
	}
	if(isset($_REQUEST['mxc']) && $_REQUEST['mxc'] != '')
	{
		$message .= ' Credits can not be greater than '.$_REQUEST['mxc'];
	}
	$message .= '</p>';
}



$CONVERSION_RATE = 1;
$MIN_CREDITS = isset($rsPMethodsFirst->MinCredits) ? $rsPMethodsFirst->MinCredits : '';
$MAX_CREDITS = isset($rsPMethodsFirst->MaxCredits) ? $rsPMethodsFirst->MaxCredits : '';
$minCr = $MIN_CREDITS;
$maxCr = $MAX_CREDITS;
if(is_numeric($MIN_CREDITS))
	$minCr = $MIN_CREDITS * $CONVERSION_RATE;
if(is_numeric($MAX_CREDITS))
	$maxCr = $MAX_CREDITS * $CONVERSION_RATE;

$CPANELTHEME = 1;
if($CPANELTHEME == '0')
{
	include "template$THEME/addcredits_gf.php"; ?>
   	<script language="javascript" src="include/js/modules/addcredits.js?v=<? echo rand_string(5);?>"></script>
<?
}
else if($CPANELTHEME == '1')
{
	include "template$THEME/addcredits_other.php";  ?>
	<script language="javascript" src="include/js/modules/buy_credits.js?v=<? echo rand_string(5);?>"></script>
<?
}

include 'clientfooter.php'
?>

<script>
	/* if($('select[name=pMethod]').length) {
		var checkedValue = $('select[name=pMethod]').val();
		//alert(checkedValue);
	}else{
		var myRadio = $('input[name=pMethod]');
		var checkedValue = myRadio.filter(':checked').val();
	}
	alert(checkedValue); */
</script>