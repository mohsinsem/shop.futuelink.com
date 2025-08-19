<?
require('include/php/startsession.php');
include 'header_includes.php';
include('include/php/checkshopexpiry.php');
include 'shop-header.php';
$INV_LOGO = '';
$validTransaction = false;
$amountPaid = 0;
$id = isset($_REQUEST['id']) ? $purifier->purify(check_input($_REQUEST['id'], $objDBCD14->dbh)) : '0';
$csrfTkn = isset($_POST['csrfToken']) ? check_input($_POST['csrfToken'], $objDBCD14->dbh) : '';

$rowSettings = $objDBCD14->queryUniqueObject("SELECT Company, ToEmail,ContactUsEmail FROM tbl_gf_email_settings");
		 
if($id > 0)
{
	$row = $objDBCD14->queryUniqueObject("SELECT A.*, C.OrderStatus , B.OrderPrice, B.OrderPrice , DATE(B.PaymentDtTm) AS PaymentDtTm, B.OrderPaymentId, D.PaymentMethod, B.PaymentMethod as PaymentMethodIdInv, B.Fee, B.Vat, B.Flat, B.Amount as 'InvAmount', B.TransactionId, A.ShippingMethodId, E.PaymentStatus, E.PaymentStatusId,F.FirstName as ShpAddressFName,F.LastName as ShpAddressLName,F.Mobile as ShpAddressMobile,F.Address as ShpAddressAddress,F.City as ShpAddressCity,F.CountryId as ShpAddressCountryId, G.Country as ShpAddressCountryName FROM tbl_gf_orders A 
			LEFT JOIN tbl_gf_order_payments B ON (A.PaymentId = B.OrderPaymentId)  
			LEFT JOIN tbl_gf_order_status C ON (A.OrderStatusId = C.OrderStatusId)  
			LEFT JOIN tbl_gf_payment_methods D ON (D.PaymentMethodId = B.PaymentMethod)  
			LEFT JOIN tbl_gf_payment_status E ON (E.PaymentStatusId = B.PaymentStatus) 
			LEFT JOIN tbl_gf_shipping_addresses F ON (F.ShipAddressId = A.ShippingMethodId) 
			LEFT JOIN tbl_gf_countries G ON (G.CountryId = F.CountryId) 
			WHERE A.OrderId = '".$id."' AND A.CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."' ORDER BY OrderId DESC");
	
	if (isset($row->OrderPaymentId) && $row->OrderPaymentId != '')
	{
		$INV_PAY_TO = '';
		$invId = $row->PaymentId;
		$pStatusId = $row->PaymentStatusId;
		$oStatusId = $row->OrderStatusId;
		$transactionId = $row->TransactionId;
		$pMethod = $row->PaymentMethod;
		$pMethodId = $row->PaymentMethodIdInv;
		$paidDtTm = '';
		$payerEmail = $row->Email;
		$orderFee = $row->Fee;
		$orderVat = $row->Vat;
		$orderFlat = $row->Flat;
		$balance = $row->OrderAmount;
		$subBalance = $invCredits = $row->OrderPrice == '' ? 0 : $row->OrderPrice;
		$validTransaction = true;
		$vat = '';
		$invAmount = $row->InvAmount;
		$invDate = date('Y-m-d h:i A',strtotime($row->RequestedAt));
		
		$shpAddressId 			= $row->ShippingMethodId;
		$shpAddressFName 		= $row->ShpAddressFName;
		$shpAddressLName 		= $row->ShpAddressLName;
		$shpAddressMobile 		= $row->ShpAddressMobile;
		$shpAddressAddress 		= $row->ShpAddressAddress;
		$shpAddressCity 		= $row->ShpAddressCity;
		$shpAddressCountryId 	= $row->ShpAddressCountryId;
		$shpAddressCountryName 	= $row->ShpAddressCountryName;
		
	}
	else{
		echo "<script>window.location = 'shop/orders'</script>";
		exit; 
	}
	//include 'masspayment.php';	
	$row = $objDBCD14->queryUniqueObject("SELECT A.* , B.Country  FROM tbl_gf_customers A LEFT JOIN tbl_gf_countries B ON A.CountryId = B.CountryId WHERE CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."'");
	
	if (isset($row->CustomerId) && $row->CustomerId != '')
	{
		$email = $row->UserName;
		$firstName = stripslashes($row->FirstName);
		$lastName = stripslashes($row->LastName);
		$address = stripslashes($row->Address);
		$phone = stripslashes($row->Phone);
		$country = stripslashes($row->Country);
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
	$rsInvLogo = $objDBCD14->queryUniqueObject('SELECT LogoPath FROM tbl_gf_logo WHERE DisableLogo = 0 AND LogoId = 4');
	if (isset($rsInvLogo->LogoPath) && $rsInvLogo->LogoPath != '')
		$INV_LOGO = "uplds"."/".$rsInvLogo->LogoPath;
	
	
	$rsPMethods = $objDBCD14->query("SELECT PaymentMethodId, PaymentMethod, Fee, Vat, Description, PayMethodTypeId, PayImage FROM tbl_gf_payment_methods WHERE DisablePaymentMethod = 0 AND ForWholeSale = '1' AND IsWithDraw = 0 AND PaymentMethodId IN (SELECT PaymentMethodId FROM tbl_gf_customer_payment_methods WHERE CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."') ORDER BY OrderBy");
	
	$rsPMethods2 = $objDBCD14->query("SELECT PaymentMethodId, PaymentMethod, Fee, Vat, Description, PayMethodTypeId, PayImage FROM tbl_gf_payment_methods WHERE DisablePaymentMethod = 0 AND ForWholeSale = '1' AND IsWithDraw = 0 AND PaymentMethodId IN (SELECT PaymentMethodId FROM tbl_gf_customer_payment_methods WHERE CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."') ORDER BY OrderBy");
	
	$orderProduts = $objDBCD14->query("SELECT B.CartId, B.ProdStatus, D.OrderStatus, A.* , B.Price, B.Quantity, C.ProductName, C.Picture as Image FROM  tbl_gf_orders as A LEFT JOIN tbl_gf_cart B on A.OrderId = B.OrderId LEFT JOIN tbl_gf_products C on B.ProductId = C.ProductId  LEFT JOIN tbl_gf_order_status D on D.OrderStatusId = B.ProdStatus WHERE A.OrderId = '".$id."' AND A.CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."'");
	
	$rsHistory = $objDBCD14->query("SELECT * FROM `tbl_gf_order_history` WHERE OrderId = '$id' ORDER BY Id");
	$countHistory = $objDBCD14->numRows($rsHistory);
	
}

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

include "template$THEME/order_details.php";
include 'clientfooter.php';
?>
<script>
function massPayFile(id)
{
	window.location.href = 'masspayfile.php?id='+id;
}
</script>