<?
require('include/php/startsession.php');
include 'header_includes.php';
include('include/php/checkshopexpiry.php');
include 'shop-header.php';
$INV_LOGO = '';
$validTransaction = false;
$amountPaid = 0;
$invGenerate = '';
$id = isset($_REQUEST['id']) ? $purifier->purify(check_input($_REQUEST['id'], $objDBCD14->dbh)) : '0';
$csrfTkn = isset($_POST['csrfToken']) ? check_input($_POST['csrfToken'], $objDBCD14->dbh) : '';

$rowSettings = $objDBCD14->queryUniqueObject("SELECT Company, ToEmail,ContactUsEmail FROM tbl_gf_email_settings");

$withDrawInvoice = 0;			
if($id > 0)
{
	$row = $objDBCD14->queryUniqueObject("SELECT RecieverId,QRCode,CreatedAt,ShippingPhoneNo, ShippingFname, ShippingEmail, ShippingState, ShippingCity, ShippingZip, ShippingCountry, ShippingAddress, ProductName, FirstName, LastName, OrderPaymentId, OrderPrice, CustomerId, A.Amount, SOP.Amount as 'StoreOrderAount', B.PaymentMethod AS PaymentMode,  PaymentStatus, PayerEmail, A.Vat, A.Flat,A.Fee as 'FeeInv',A.ShippingAmount, A.RadarFee as 'RadarFeeInv', A.Discount, A.DiscountReason, A.CreatedAt, TransactionId, A.IsWithDraw, PayMethodTypeId, IsPckgPurchase, Comments, DATE(PaymentDtTm) AS InvoiceDate, Currency, ByAdmin, PaymentMethodId, InvGenerate , IsStore, B.Signature FROM tbl_gf_order_payments A LEFT JOIN tbl_gf_payment_methods B ON (A.PaymentMethod = B.PaymentMethodId) LEFT JOIN tbl_gf_store_order_payments SOP ON (A.OrderPaymentId = SOP.PaymentId) AND (SOP.StoreId = '".$_SESSION['GSM_FUS_ECustomerId']."') WHERE OrderPaymentId = '$id' AND (CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."' OR RecieverId = '".$_SESSION['GSM_FUS_ECustomerId']."' OR StoreId = '".$_SESSION['GSM_FUS_ECustomerId']."')");
	
	if(!isset($row->OrderPaymentId)){
		echo "<script>window.location = 'shop/orders'</script>";
	}
	if($row->PayMethodTypeId == 29){
		$withDrawInvoice = 1;
	}
	
	if (isset($row->OrderPaymentId) && $row->OrderPaymentId != '')
	{
		$pngAbsoluteFilePath = $row->QRCode;
		$INV_PAY_TO = '';
		$name = $row->FirstName . ' ' . $row->LastName;
		$createdAt = $row->CreatedAt;
		$invCredits = ($row->StoreOrderAount > 0 ? $row->StoreOrderAount : $row->OrderPrice);
		$invAmount = $invCredits + $row->FeeInv + $row->Vat + $row->Flat;
		if($invAmount == '')
			$invAmount = '0';
		$payerEmail = $row->PayerEmail == '' ? '-' : $row->PayerEmail;
		$pMethod = $row->PaymentMode;
		$pStatusId = $paymentStatus = $row->PaymentStatus;
		$transactionId = $row->TransactionId;
		$comments = stripslashes($row->Comments);
		$invDate = date('Y-m-d');
		$currency = $row->Currency;
		$paidDtTm = '';
		$byAdmin = $row->ByAdmin;
		$balance = $row->Amount == '' ? 0 : $row->Amount;
		$validTransaction = true;
		$pMethodId = $row->PaymentMethodId;
		$pMethodTypeId = $row->PayMethodTypeId;
		$isPackage = $row->IsPckgPurchase;
		$isWithDraw = $row->IsWithDraw;
		$invGenerate = $row->InvGenerate;
		$isStore = $row->IsStore;
		$feeInv = $row->FeeInv;
		$radarFee = $row->RadarFeeInv;
		$vat = $row->Vat;
		$flat = $row->Flat;
		$discount = $row->Discount;
		$discountReason = $row->DiscountReason;
		$productName = $row->ProductName;
		$signature = $row->Signature;
		$shpAmount = $row->ShippingAmount;
		
		if($row->StoreOrderAount > 0){
			$feeInv = 0;
			$flat = 0;
			$invAmount = $invCredits;
		}
		
		$firstNameShp = stripslashes($row->ShippingFname);
		$emailShp = stripslashes($row->ShippingEmail);
		$addressShp = stripslashes($row->ShippingAddress);
		$phoneShp = stripslashes($row->ShippingPhoneNo);
		$countryShp = stripslashes($row->ShippingCountry);	
		$cityShp = stripslashes($row->ShippingCity);	
		$zipShp = stripslashes($row->ShippingZip);	
	}
	
	if($isStore == 1){
		
		//Check if order is of customer then show all items else based on store.
		if($row->CustomerId == $_SESSION['GSM_FUS_ECustomerId']){
			$rsProducts = $objDBCD14->query("SELECT oi.* ,ss.ServiceTitle, ss.Pic, o.UniqueOrderId FROM tbl_gf_store_order_items oi LEFT JOIN tbl_gf_store_services ss on oi.ServiceId = ss.Id LEFT JOIN tbl_gf_store_orders o on o.Id = oi.OrderId WHERE o.InvoiceId ='".$row->OrderPaymentId."'");
		}
		else{
			$rsProducts = $objDBCD14->query("SELECT oi.* ,ss.ServiceTitle, ss.Pic, o.UniqueOrderId FROM tbl_gf_store_order_items oi LEFT JOIN tbl_gf_store_services ss on oi.ServiceId = ss.Id LEFT JOIN tbl_gf_store_orders o on o.Id = oi.OrderId WHERE o.InvoiceId ='".$row->OrderPaymentId."' AND o.StoreId = '".$_SESSION['GSM_FUS_ECustomerId']."'");
		}
		
	}
	else{
		$rsProducts = $objDBCD14->query("SELECT * FROM tbl_gf_order_payments_products WHERE OrderPaymentId = " . $row->OrderPaymentId);
	}	
	
	$totalRecords = $objDBCD14->numRows($rsProducts);

	//include 'masspayment.php';	
	$rowPackg = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_plans_packages_prices WHERE Id = '".$isPackage."'");
	
	$row = $objDBCD14->queryUniqueObject("SELECT A.* , B.Country, B.ISO FROM tbl_gf_customers A LEFT JOIN tbl_gf_countries B ON A.CountryId = B.CountryId WHERE CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."'");
	
	if (isset($row->CustomerId) && $row->CustomerId != '')
	{
		$email = $row->UserName;
		$firstName = stripslashes($row->FirstName);
		$lastName = stripslashes($row->LastName);
		$address = stripslashes($row->Address);
		$phone = stripslashes($row->Phone);
		$country = stripslashes($row->Country);
		$countryIOS = stripslashes($row->ISO);
		
		$city = stripslashes($row->City);
		$state = stripslashes($row->State);
		$zip = stripslashes($row->Zip);
		$balance = 0;
		if($row->Balance != '')
		{
			$ARR_KEYS = getDataEncKeys($objDBCD14);
			$balanceUser = roundMe(decryptFormData($row->Balance, $ARR_KEYS[0], $ARR_KEYS[1]));
		//	echo '<li><a href="JavaScript:void(0);">'.$balance.'</a></li>';
		}

	}
	
	// If admin Invoice Generated then override payer info
	if($invGenerate == 1){
		/* $firstName = $firstNameShp;
		$lastName = '';
		$email = $emailShp;
		$address = $addressShp;
		$city = $cityShp;
		$zip = $zipShp;
		$phone = $phoneShp;
		$country = $countryShp;	 */
	}
	
	$rsInvLogo = $objDBCD14->queryUniqueObject('SELECT LogoPath FROM tbl_gf_logo WHERE DisableLogo = 0 AND LogoId = 4');
	if (isset($rsInvLogo->LogoPath) && $rsInvLogo->LogoPath != '')
		$INV_LOGO = "uplds"."/".$rsInvLogo->LogoPath;
	$rsPP = $objDBCD14->queryUniqueObject("SELECT SUM(InvAmount) AS AmountPaid FROM tbl_gf_payment_details WHERE InvoiceId = '$id' GROUP BY InvoiceId");
	if(isset($rsPP->AmountPaid) && $rsPP->AmountPaid != '')
		$amountPaid = $rsPP->AmountPaid;
	$rsPayments = $objDBCD14->query("SELECT InvAmount, InvTransactionId, DATE(InvDtTm) AS InvDtTm, InvComments, PaymentMethod
			FROM tbl_gf_payment_details A, tbl_gf_payment_methods B WHERE A.InvPaymentMethodId = B.PaymentMethodId AND InvoiceId = '$id' ORDER BY InvDtlId");
	$countPmnts = $objDBCD14->numRows($rsPayments);
	
	$concatQuery = '';
	if($isPackage != 0){
		$concatQuery = ' AND IsPackagePurchase = 1 ';
	}
	else{
		$concatQuery = ' AND IsAddFunds = 1 ';
	}
	//$rsPMethods = $objDBCD14->query("SELECT PaymentMethodId, PaymentMethod, Fee, Vat, Description, PayMethodTypeId, PayImage FROM tbl_gf_payment_methods WHERE DisablePaymentMethod = 0 AND ForWholeSale = '1' AND PaymentMethodId IN (SELECT PaymentMethodId FROM tbl_gf_customer_payment_methods WHERE IsWithDraw = 0 AND CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."') $concatQuery ORDER BY OrderBy");
	
	$strBlockedPIds = '';

	$rwBPMs = $objDBCD14->queryUniqueObject("SELECT BlockedPMethodIds FROM tbl_gf_customers A, tbl_gf_countries B WHERE A.CountryId = B.CountryId AND CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."'");
	if (isset($rwBPMs->BlockedPMethodIds) && $rwBPMs->BlockedPMethodIds != '')
	{
		$strBlockedPIds = " AND PaymentMethodId NOT IN ($rwBPMs->BlockedPMethodIds)";	
	}
						
	$rsPMethods = $objDBCD14->query("SELECT PaymentMethodId, PaymentMethod, Fee, RadarFee, Vat, Flat,FeeReal,FlatReal,FeeTax, Description, PayMethodTypeId, PayImage,MinCredits,MaxCredits FROM tbl_gf_payment_methods 
					WHERE DisablePaymentMethod = 0 AND ForWholeSale = '1' AND IsAddFunds = '1' AND PaymentMethodId IN (SELECT PaymentMethodId FROM tbl_gf_customer_payment_methods 
					WHERE PayMethodTypeId != 30 AND CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."') $strBlockedPIds ORDER BY OrderBy");



	$rsPMethods2 = $objDBCD14->query("SELECT PaymentMethodId, PaymentMethod, Fee, Vat, Description, PayMethodTypeId, PayImage FROM tbl_gf_payment_methods WHERE DisablePaymentMethod = 0 AND ForWholeSale = '1' AND PaymentMethodId IN (SELECT PaymentMethodId FROM tbl_gf_customer_payment_methods WHERE IsWithDraw = 0 AND CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."') $concatQuery ORDER BY OrderBy");
}

 $rsFields = $objDBCD14->query("SELECT * FROM tbl_gf_invoice_withdraw_details WHERE InvId = '$id'");
 
$myCurrency = $myCurrSymbol = '$';
$CONVERSION_RATE = 1;
$MIN_CREDITS = '';
$MAX_CREDITS = '';
$minCr = $MIN_CREDITS;
$maxCr = $MAX_CREDITS;
if(is_numeric($MIN_CREDITS))
	$minCr = $MIN_CREDITS * $CONVERSION_RATE;
if(is_numeric($MAX_CREDITS))
	$maxCr = $MAX_CREDITS * $CONVERSION_RATE;

$message = '';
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

$rsPPRcvrs = $objDBCD14->query("SELECT ReceiverId, Username FROM tbl_gf_pp_receivers WHERE DisablePP = 0 ORDER BY Username");
$totalPP = $objDBCD14->numRows($rsPPRcvrs);
if($CPANELTHEME == '0')
	include 'inv_gf.php';
else if($CPANELTHEME == '1')
	include 'inv_other.php';
include 'clientfooter.php';
?>
<script>
function massPayFile(id)
{
	window.location.href = 'masspayfile.php?id='+id;
}
</script>