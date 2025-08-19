<?
require('include/php/startsession.php');
include 'header_includes.php';

if($_SERVER['HTTP_HOST'] == 'localhost')
{
    error_reporting(0);
}
//include('include/php/checkshopexpiry.php');
include 'shop-header.php';
$INV_LOGO = '';
$validTransaction = false;
$amountPaid = 0;
$id = isset($_REQUEST['id']) ? $purifier->purify(check_input($_REQUEST['id'], $objDBCD14->dbh)) : '0';
$invId = isset($_REQUEST['payment_id']) ? $purifier->purify(check_input($_REQUEST['payment_id'], $objDBCD14->dbh)) : '0';
$type = isset($_REQUEST['type']) ? $purifier->purify(check_input($_REQUEST['type'], $objDBCD14->dbh)) : '0';
$country = isset($_REQUEST['country']) ? $purifier->purify(check_input($_REQUEST['country'], $objDBCD14->dbh)) : '0';
$is_shop_pay_invoice = isset($_REQUEST['is_shop_pay_invoice']) ? $purifier->purify(check_input($_REQUEST['is_shop_pay_invoice'], $objDBCD14->dbh)) : '0';
		 
if($id > 0)
{
		
	$row = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_payment_methods WHERE PaymentMethodId = '".$id."'");
	$allowCountryVat = $row->AllowCountryVat;
	
	$fee = $row->Fee;
	$flat = $row->Flat;
	$radarFee = $row->RadarFee;
	$feePercent = $row->Fee;
	$vat = $row->Vat;
		
	// This is for shop order
	if($type == 'order'){
		
		
		$subtotalconcat = 0;
		$total = 0;
		$cartItems = 0;
		if(isset($_SESSION["CART_PRODUCTS_MAINWEB"]))
		{
			foreach ($_SESSION["CART_PRODUCTS_MAINWEB"] as $cartItem)
			{
				$subtotal = roundMe($cartItem['productPrice'] * $cartItem['productQty']);
				$subtotalconcat+= $subtotal;
				$total = ($total + $subtotal);
			}
		}
		$percentage = $total * ($fee/100);
		
		/* $rowCountryWithVat = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_country_vat WHERE Country = '".$country."'");
		if($rowCountryWithVat){
			$vatPercent = $rowCountryWithVat->Vat;
			$vat = ($total * $vatPercent) / 100;
		} */
		
		// if payment method is wallet then Flat,Vat 0, override values.
		if($id == 36){
			$vat = $flat = $feePercent = 0;
		}
		
		//over ride vat and vat percent if payment method Allow Country Vat is 0
		/* if($allowCountryVat == 0){
			$vatPercent = $vat = 0;
		} */

		$data['percentage'] = roundMe($percentage + $flat);
		$data['fee_html'] = $percentage+$flat . '<span class="flatAndVat"> (' .($feePercent ? $feePercent : '0') .'% + '. ($flat + $radarFee) . ') </span>';
		$data['flat'] = roundMe($flat);
		$data['vat'] = roundMe($vat);
		$data['grandtotal'] = number_format($total+$percentage+$vat+$flat,2);
		
		echo json_encode($data);
		exit;
		
	}
	else{
		
		if (isset($row->PaymentMethodId) && $row->PaymentMethodId != '')
		{
			$rs = $objDBCD14->queryUniqueObject("SELECT OrderPaymentId, Email,FirstName,LastName , OrderPrice, CustomerId, Amount, Currency, DATE(PaymentDtTm) AS PaymentDtTm, UnlockInvoiceId ,ShippingEmail,ShippingAddress,ShippingCity,ShippingCountry,ShippingPhoneNo,Vat FROM tbl_gf_order_payments A WHERE OrderPaymentId = '$invId' AND PaymentStatus = 1");
			
			$price  		= $rs->OrderPrice;
			$amount 		= $rs->Amount;
			$vatPercent = $row->FeeTax;
			$feeActual = $amount * ($row->FeeReal/100);
			$feeActual = $feeActual + $row->FlatReal;
			$flatPercent = $row->FeeTax;
			$vatNew = $feeActual * ($row->FeeTax/100);
			$vat 			= $vatNew;
			$customerId 	= $rs->CustomerId;
			
			$percentage = $price * ($fee/100);
			
			$data['percentage'] = roundMe($percentage + $flat);
			$data['fee_html'] = $percentage. '<span class="flatAndVat"> (' .($feePercent ? $feePercent : '0') .'% + '. $flat . ' + '.roundMe($vat) . ') </span>';
			$data['flat'] = roundMe($flat);
			$data['vat'] = roundMe($vat) . '<span class="flatAndVat"> ('. $vatPercent.'%) </span>';
			$data['grandtotal']  = roundMe($price+$percentage+$vat+$flat);
			
			echo json_encode($data);
			exit;
			//$objDBCD14->execute("UPDATE tbl_gf_order_payments SET TransactionId = '$transactionId' , PaymentMethod = '$payMethId', PaymentStatus = '5' WHERE OrderPaymentId = '$invId'");
			
		}
	}
	//include 'masspayment.php';	
}

?>