<?php
require('include/php/startsession.php');
include 'header_includes.php';
/*
if(isset($_SESSION['GSM_FUS_ECustomerId']) && $_SESSION['GSM_FUS_ECustomerId'] != '')
{
	changePricesAsPerCustomer($_SESSION['CurrencyID'], $TODAY_DT_TM, $objDBCD14);
}*/
$message = '';
$paymentMsg = '';
$errorMsg = '';
if(isset($_POST['txtFName']) && isset($_POST['txtLName']) && isset($_SESSION['GSM_FUS_ECustomerId']) && $_SESSION['GSM_FUS_ECustomerId'] != '')
{
	if(isset($_SESSION["CART_PRODUCTS"]) && count($_SESSION["CART_PRODUCTS"]) > 0)
	{		
		$notes = isset($_POST['txtNotes']) ? $purifier->purify(check_input($_POST['txtNotes'], $objDBCD14->dbh)) : '';
		$shippingMethodId = isset($_POST['shippingMethod']) ? $purifier->purify(check_input($_POST['shippingMethod'], $objDBCD14->dbh)) : '0';
		$newShipping = isset($_POST['rdAddNewShipping']) ? $purifier->purify(check_input($_POST['rdAddNewShipping'], $objDBCD14->dbh)) : '0';
		$sAddrAlreadyExists = isset($_POST['ifShippingAddrs']) ? $purifier->purify(check_input($_POST['ifShippingAddrs'], $objDBCD14->dbh)) : '0';
		$addNewShippingAddress = 0;
		$defaultAddress = 0;
		$shippingAddressID = 0;
		if($newShipping == '0')
		{
			// NEW SHIPPING
			$fName = isset($_POST['txtFName']) ? $purifier->purify(check_input($_POST['txtFName'], $objDBCD14->dbh)) : '';
			$lName = isset($_POST['txtLName']) ? $purifier->purify(check_input($_POST['txtLName'], $objDBCD14->dbh)) : '';
			$mobile = isset($_POST['txtMobile']) ? $purifier->purify(check_input($_POST['txtMobile'], $objDBCD14->dbh)) : '';
			$address = isset($_POST['txtAddress']) ? $purifier->purify(check_input($_POST['txtAddress'], $objDBCD14->dbh)) : '';
			$city = isset($_POST['txtCity']) ? $purifier->purify(check_input($_POST['txtCity'], $objDBCD14->dbh)) : '';
			$state = isset($_POST['txtState']) ? $purifier->purify(check_input($_POST['txtState'], $objDBCD14->dbh)) : '';
			$zip = isset($_POST['txtZip']) ? $purifier->purify(check_input($_POST['txtZip'], $objDBCD14->dbh)) : '';
			$countryId = isset($_POST['countryId']) ? $purifier->purify(check_input($_POST['countryId'], $objDBCD14->dbh)) : '0';
			$addNewShippingAddress = 1;
			if($sAddrAlreadyExists == 0)
				$defaultAddress = 1;
			else
				$defaultAddress = isset($_POST['chkDefaultAddress']) ? '1' : '0';// check if user wanted to make it default.
		}
		else
		{
			// Fetch Address from saved Shipping Addresses	
			$rwSAddrs = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_shipping_addresses WHERE CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."' 
						AND ShipAddressId = '$newShipping'");
			if (isset($rwSAddrs->ShipAddressId) && $rwSAddrs->ShipAddressId != '')
			{
				$fName = stripslashes($rwSAddrs->FirstName);
				$lName = stripslashes($rwSAddrs->LastName);
				$mobile = stripslashes($rwSAddrs->Mobile);
				$address = stripslashes($rwSAddrs->Address);
				$city = stripslashes($rwSAddrs->City);
				$state = stripslashes($rwSAddrs->State);
				$zip = stripslashes($rwSAddrs->Zip);
				$countryId = $rwSAddrs->CountryId;
			}
			$defaultAddress = isset($_POST['chkDefaultAddress']) ? '1' : '0';
			$shippingAddressID = $newShipping;
		}
	
		$paymentMethodDt = isset($_POST['pMethod']) ? $purifier->purify(check_input($_POST["pMethod"], $objDBCD14->dbh)) : '1|1';
		$arrPM = explode('|', $paymentMethodDt);
		$pMethodType = $arrPM[0];
		$paymentMethod = $arrPM[1];
		
		include($BACKEND_FOLDER."include/php/validation.class.php");
		$objForm = new validation();
		
		$bFName = '';
		$bLName = '';
		$bMobile = '';
		$bAddress = '';
		$bCity = '';
		$bState = '';
		$bZip = '';
		$bCountryId = '';
		if($pMethodType == '14')
		{
			// BILLING DETAILS
			$bFName = isset($_POST['txtBFName']) ? $purifier->purify(check_input($_POST['txtBFName'], $objDBCD14->dbh)) : '';
			$bLName = isset($_POST['txtBLName']) ? $purifier->purify(check_input($_POST['txtBLName'], $objDBCD14->dbh)) : '';
			$bMobile = isset($_POST['txtBMobile']) ? $purifier->purify(check_input($_POST['txtBMobile'], $objDBCD14->dbh)) : '';
			$bAddress = isset($_POST['txtBAddress']) ? $purifier->purify(check_input($_POST['txtBAddress'], $objDBCD14->dbh)) : '';
			$bCity = isset($_POST['txtBCity']) ? $purifier->purify(check_input($_POST['txtBCity'], $objDBCD14->dbh)) : '';
			$bState = isset($_POST['txtBState']) ? $purifier->purify(check_input($_POST['txtBState'], $objDBCD14->dbh)) : '';
			$bZip = isset($_POST['txtBZip']) ? $purifier->purify(check_input($_POST['txtBZip'], $objDBCD14->dbh)) : '';
			$bCountryId = isset($_POST['bCountryId']) ? $purifier->purify(check_input($_POST['bCountryId'], $objDBCD14->dbh)) : '';
			if(trim($bFName == ''))
				$errorMsg .= 'Please Enter Billing First Name';
			if(trim($bLName == ''))
				$errorMsg .= 'Please Enter Billing Last Name';
			if(trim($bCountryId == ''))
				$errorMsg .= 'Please Select Billing Country';
			if(trim($bMobile == ''))
				$errorMsg .= 'Please Enter Billing Mobile';
			if(trim($bAddress == ''))
				$errorMsg .= 'Please Enter Billing Address';
			if(trim($bState == ''))
				$errorMsg .= 'Please Enter Billing State';
			if(trim($bCity == ''))
				$errorMsg .= 'Please Enter Billing City';
			if(trim($bZip == ''))
				$errorMsg .= 'Please Enter Billing Zip/Postal Code';
		}
		
		$errorMsg .= $objForm->name_validation($fName, 'First Name', '3', '30');
		$errorMsg .= $objForm->name_validation($lName, 'Last Name', '3', '30');
		if(trim($mobile == ''))
			$errorMsg .= 'Please Enter Mobile No.';
		if(trim($mobile == ''))
			$errorMsg .= 'Please Enter Street Address';
		if(trim($state == ''))
			$errorMsg .= 'Please Enter State';
		if(trim($city == ''))
			$errorMsg .= 'Please Enter City';
		if(trim($zip == ''))
			$errorMsg .= 'Please Enter Zip/Postal Code';
		if(trim($countryId == '0'))
			$errorMsg .= 'Please Select Country';
		if($errorMsg == '')
		{
			$fee = 0;
			$currDtTm = setDtTmWRTYourCountry($objDBCD14);
			$srvcTitle = '';
			$price = isset($_POST['hdAmnt']) ? $purifier->purify(check_input($_POST['hdAmnt'], $objDBCD14->dbh)) : '0';
			$IP = $_SERVER['REMOTE_ADDR'];
	
			$fee = '';
			$accountId = '';
			$myURL = '';
			$apiPwd = '';
			$rstrctdCurrId = 0;
			$rstrctdCurr = '';
			
			$row = $objDBCD14->queryUniqueObject("SELECT PaymentMethodId, Username, ShopFee, APIPassword, Description, PaymentMethod, CurrencyAbb, RestrictedCurrency 
					FROM tbl_gf_payment_methods A LEFT JOIN tbl_gf_currency B ON (A.RestrictedCurrency = B.CurrencyId) WHERE PaymentMethodId = '$paymentMethod'");
			if (isset($row->PaymentMethodId) && $row->PaymentMethodId > 0)
			{
				$accountId = $row->Username;
				$fee = $row->ShopFee;
				$apiPwd = $row->APIPassword;
				$paymentMsg = stripslashes($row->Description);
				$PAYMENT_METHOD = stripslashes($row->PaymentMethod);
				if($row->RestrictedCurrency > 0)
				{
					$rstrctdCurrId = $row->RestrictedCurrency;
					$rstrctdCurr = $row->CurrencyAbb;
				}
			}
			$row = $objDBCD14->queryUniqueObject('SELECT SiteURL FROM tbl_gf_email_settings');
			if (isset($row->SiteURL) && $row->SiteURL != '')
				$myURL = $row->SiteURL;
	
			//============================================== CHECK FOR SHIPPING AMOUNT =====================================//
			$shippingAmount = 0;
			if($shippingMethodId > 0 && $countryId > 0)
				$shippingAmount = calculateShipping($shippingMethodId, $countryId, $_SESSION['CurrencyID'], $price, $objDBCD14);

			//$price = $price + $shippingAmount;
			//============================================== CHECK FOR SHIPPING AMOUNT =====================================//
			
			//============================================== PAYMENT FEE =====================================//
			$percentAmnt = 0;
			if($fee > 0)
				$percentAmnt = (($price + $shippingAmount)* $fee)/100;

			$amount = $price + $shippingAmount + $percentAmnt;
			//============================================== PAYMENT FEE =====================================//

			$customerId = isset($_SESSION['GSM_FUS_ECustomerId']) && $_SESSION['GSM_FUS_ECustomerId'] != '' ? $_SESSION['GSM_FUS_ECustomerId'] : '0';
			
			$objDBCD14->execute("INSERT INTO tbl_gf_order_payments (OrderPrice, Amount, FirstName, LastName, Email, PaymentMethod, PaymentDtTm, Currency, PaymentStatus, 
			CustomerId, CustPhone, ShippingAmount, Fee, BillingFName, BillingLName, BillingPhone, BillingAddress, BillingState, BillingCity, BillingZip,
			BillingCountry) VALUES ('$price', '$amount', '$fName', '$lName', '".$_SESSION['EUserName']."', '$paymentMethod', '$currDtTm', 
			'".$_SESSION['CurrencyAbb']."', '1', '$customerId', '$mobile', '".roundMe($shippingAmount)."', '".roundMe($percentAmnt)."', '$bFName', '$bLName', '$bMobile',
			'$bAddress', '$bCity', '$bState', '$bZip', '$bCountryId')");
			
			$invId = $objDBCD14->lastInsertedId();
			
			$objDBCD14->execute("INSERT INTO tbl_gf_orders SET OrderStatusId = '1', OrderAmount = '$amount', CartAmount = '$price', RequestedAt = '$currDtTm', 
			FirstName = '$fName', Email = '".$_SESSION['EUserName']."', LastName = '$lName', Currency = '".$_SESSION['CurrencyAbb']."', PaymentId = '$invId', Notes = '$notes', 
			IP = '$IP', CustomerId = '$customerId', Mobile = '$mobile', Address = '$address', City = '$city', State = '$state', Zip = '$zip', CountryId = '$countryId', 
			ShippingAmount = '".roundMe($shippingAmount)."', ShippingMethodId = '$shippingMethodId', PaymentFee = '".roundMe($percentAmnt)."'");
			$orderId = $objDBCD14->lastInsertedId();

			if($addNewShippingAddress == '1')
			{
				$objDBCD14->execute("INSERT INTO tbl_gf_shipping_addresses SET CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."', FirstName = '$fName', LastName = '$lName', 
					Mobile = '$mobile', Address = '$address', State = '$state', City = '$city', Zip = '$zip', CountryId = '$countryId', DefaultAddress = '0'");
				$shippingAddressID = $objDBCD14->lastInsertedId();
			}
			if($defaultAddress == '1')
			{
				$objDBCD14->execute("UPDATE tbl_gf_shipping_addresses SET DefaultAddress = '0' WHERE CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."'");
				$objDBCD14->execute("UPDATE tbl_gf_shipping_addresses SET DefaultAddress = '$defaultAddress' WHERE ShipAddressId = '$shippingAddressID'");
			}
			
			//============================= SAVING CART =====================================//
			$cartAmountItems = count($_SESSION["CART_PRODUCTS"]);
			if($cartAmountItems > 0 && isset($_SESSION["CART_PRODUCTS"]))
			{
				$cartAmount = 0;
				$strCart = '';
				foreach ($_SESSION["CART_PRODUCTS"] as $cartItm)
				{
					$itmTotal = roundMe($cartItm['productPrice']);// * $cartItm['productQty']);
					$itmQty = $cartItm['productQty'];
					$itmID = $cartItm['productId'];
					$itmDiscount = 0;
					if($cartItm['discountApplied'] == '1')
						$itmDiscount = $cartItm['promoDiscount'];
					if($strCart != '')
						$strCart .= ',';
					$cols_cfields = '';
					$vals_cfields = '';
					if(isset($cartItm['prodFlds']) && $cartItm['prodFlds'] > 0)
					{
						for($k = 1; $k <= $cartItm['prodFlds']; $k++)
						{
							if(isset($cartItm['colNm'.$k]) && $cartItm['colNm'.$k] != '')
							{
								$col = isset($cartItm['colNm'.$k]) ? $purifier->purify(check_input(trim($cartItm['colNm'.$k]), $objDBCD14->dbh)) : '';
							}
							if($col != '')
							{
								$cols_cfields .= ", $col";
								//$val = isset($cartItm['fld'.$k]) ? check_input(trim($cartItm['lbl'.$k].': '.$cartItm['fld'.$k]), $objDBCD14->dbh) : '';
								$val = isset($cartItm['fld'.$k]) ? $purifier->purify(check_input(trim($cartItm['fld'.$k]), $objDBCD14->dbh)) : '';
								$vals_cfields .= ", '$val'";
							}
						}
					}
					$objDBCD14->execute("INSERT INTO tbl_gf_cart (OrderId, ProductId, Price, PromoDiscount, Quantity $cols_cfields) VALUES ('$orderId', '$itmID', '$itmTotal',
							'$itmDiscount', '$itmQty' $vals_cfields)");
				}
			}
			//============================= SAVING CART =====================================//

			//===================== EMPTY THE CART FROM SESSION =======================//
			unset($_SESSION['CART_PRODUCTS']);
			//===================== EMPTY THE CART FROM SESSION =======================//
			
			if($pMethodType == '1') //PAY PAL
			{
				$myURL = 'http://'.$myURL;
				$successRetPage = $myURL . '/order_placed.php';
				$cancelRetPage  = $myURL . '/order_cancelled.php';
				$itemName = $packTitle .'-'. $orderId;
				echo "	<html><body><form name='frmOrder' id='frmOrder' action='https://www.paypal.com/cgi-bin/webscr' method='post'>
						<input type='hidden' name='rm' value='2' />
						<input type='hidden' name='no_shipping' value='2' />
						<input type='hidden' name='cmd' value='_xclick'>
						<input type='hidden' name='business' value='".$accountId."'>
						<input type='hidden' name='item_name' value='".$itemName."'>
						<input type='hidden' name='item_number' value='".$invId."'>
						<input type='hidden' name='amount' value='".roundMe($amount)."'>
						<input type='hidden' name='currency_code' value='".$_SESSION['CurrencyAbb']."'>
						<input type='hidden' name='charset' value='utf-8'>
						<input type='hidden' name='return' value='".$successRetPage."'>
						<input type='hidden' name='cancel_return' value='".$cancelRetPage."'>";
				$notificationPage = $myURL . '/shop-paypal-ipn.php';
				echo "<input type='hidden' name='notify_url' value='".$notificationPage."'>";
				echo "	</form></body></html><script language='javascript' type='text/javascript'>document.getElementById('frmOrder').submit();</script>";
				exit;
			}
			else if($pMethodType == '14')// NETWORK CC
			{
				$itmNm = $frmName.' Credits';
				$action = $BASE_URL.'shop_networkcc.php';
				echo "	<html><body><form name='frmOrder' id='frmOrder' action='".$action."' method='post'>
						<input type='hidden' name='amount' value='".roundMe($amount)."'/>
						<input type='hidden' name='service' value='Shop Order'/>
						<input type='hidden' name='pMId' value='".$paymentMethod."'/>
						<input type='hidden' name='invId' value='".$invId."'>
						<input type='hidden' name='rstrctdCurrId' value='".$rstrctdCurrId."'>
						<input type='hidden' name='currency' value='".$_SESSION['CurrencyAbb']."'/>";
				echo "	</form></body></html><script language='javascript' type='text/javascript'>document.getElementById('frmOrder').submit();</script>";
				exit;
			}
			//else if($pMethodType == '3')// BANK TRANSFER
			else
			{
				$arr = getEmailDetails($objDBCD14);
				invoiceEmail($arr[4], 'Admin', $invId, $price, $amount, $_SESSION['CurrencyAbb'], $currDtTm, $PAYMENT_METHOD, $objDBCD14, 8, $BACKEND_FOLDER);
				newShopOrderEmail($invId, $arr, $objDBCD14);
			}
	
			$message = "Order # $orderId has been placed successfully. We'll contact you soon for your order!";
		}
	}
	else
		$errorMsg = 'Your shopping cart is empty!';
}
include 'shop-header.php';
$rsShippingMethods = $objDBCD14->query('SELECT * FROM tbl_gf_shipping_method WHERE DisableMethod = 0 ORDER BY Method');

$rsPMethods = $objDBCD14->query("SELECT PaymentMethodId, PaymentMethod, ShopFee, PayMethodTypeId FROM tbl_gf_payment_methods WHERE DisablePaymentMethod = 0 
				AND ForShop = '1' ORDER BY OrderBy");
/*$rsPMethods = $objDBCD14->query("SELECT PaymentMethodId, PaymentMethod, ShopFee, PayMethodTypeId FROM tbl_gf_payment_methods WHERE DisablePaymentMethod = 0 
				AND PayMethodTypeId IN (1, 3, 10, 11) AND ForShop = '1' ORDER BY OrderBy");*/
$totalPmntMthds = $objDBCD14->numRows($rsPMethods);

$rsShippingAddrs = $objDBCD14->query("SELECT A.*, Country FROM tbl_gf_shipping_addresses A, tbl_gf_countries B WHERE A.CountryId = B.CountryId AND 
							CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."' ORDER BY ShipAddressId");
$ifShippingAddrs = $objDBCD14->numRows($rsShippingAddrs);

$rsCountries = $objDBCD14->query("SELECT CountryId, Country, ISO FROM tbl_gf_countries WHERE DisableCountry = 0 ORDER BY Country");
//$IP = $_SERVER['REMOTE_ADDR'];
$IP = getRealUserIp();
$countryISO = '';
if($IP != '')
	$countryISO = getLocationInfoByIp($IP);

include "template$THEME/shop-checkout.php";
include 'footer.php';
?>
<script language="javascript" src="<? echo $BASE_URL;?>include/js/modules/scheckout.js?v=<?=filemtime('include/js/modules/scheckout.js');?>"></script>
<link rel="stylesheet" href="<? echo $BASE_URL;?>template1/js/select2/select2.css">
<script src="<? echo $BASE_URL;?>template1/js/select2/select2.min.js"></script>
<script type="text/javascript">
$(document).ready(function() {
	$('select').select2();
});
</script>