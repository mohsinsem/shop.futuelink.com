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
$id 			= isset($_REQUEST['id']) ? $purifier->purify(check_input($_REQUEST['id'], $objDBCD14->dbh)) : '0';
$invId 			= isset($_REQUEST['payment_id']) ? $purifier->purify(check_input($_REQUEST['payment_id'], $objDBCD14->dbh)) : '0';
$type 			= isset($_REQUEST['type']) ? $purifier->purify(check_input($_REQUEST['type'], $objDBCD14->dbh)) : '0';
$country 		= isset($_REQUEST['country']) ? $purifier->purify(check_input($_REQUEST['country'], $objDBCD14->dbh)) : '0';
$storeId 		= isset($_REQUEST['storeId']) ? $purifier->purify(check_input($_REQUEST['storeId'], $objDBCD14->dbh)) : '0';
$shippingMethod = isset($_REQUEST['shippingMethod']) ? $purifier->purify(check_input($_REQUEST['shippingMethod'], $objDBCD14->dbh)) : '0';
	
$rsShippingFlat = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_shipping_method WHERE IsFlat = 1 AND DisableMethod = 0 AND CustomerId = '".$storeId."' ORDER BY MethodId DESC");
$shpFeeFlat = isset($rsShippingFlat->Price) ? $rsShippingFlat->Price : '0';


if($id > 0)
{
		
	$row = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_payment_methods WHERE PaymentMethodId = '".$id."'");
	$rowShp = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_shipping_method WHERE MethodId = '".$shippingMethod."'");
	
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
		$shpFee = 0;

		$count = 1;
		if(isset($_SESSION["CART_PRODUCTS_STORE".$storeId]))
		{
			foreach ($_SESSION["CART_PRODUCTS_STORE".$storeId] as $cartItem)
			{
				$subtotal = roundMe($cartItem['productPrice'] * $cartItem['productQty']);

				// Physical
			   if(isset($cartItem['serviceType']) && $cartItem['serviceType'] == 2){
				 
				 // Flat
				  if(isset($cartItem['shpType']) && $cartItem['shpType'] == 1){
					 if($count == 1){
						// add only once flat
						$shpFee   += $shpFeeFlat;
						$count++;
					 }
					
				  }
				  else if(isset($cartItem['serviceWeight']) && $cartItem['serviceWeight'] > 0){
					 $shpFee   += ($rowShp->Price * $cartItem['serviceWeight']) * $cartItem['productQty'];
				  }
			   }

				$subtotalconcat+= $subtotal;
				$total = ($total + $subtotal);
			}
		}
		$percentage = $total * ($fee/100);
		
		$shpFeePrice = isset($rowShp->Price) ? number_format($rowShp->Price,2) : 0;
		$shpName = isset($rowShp->Method) ? $rowShp->Method : '';
		
		// if payment method is wallet then Flat,Vat 0, override values.
		if($id == 36){
			$vat = $flat = $feePercent = 0;
		}
		
		$feeActual = $total * ($row->FeeReal/100);
		$feeActual = $feeActual + $row->FlatReal;

		$vatNew = $feeActual * ($row->FeeTax/100);
		
		$data['percentage'] = roundMe($percentage + $flat);
		$data['fee_html'] = $percentage. '<span class="flatAndVat"> (' .($feePercent ? $feePercent : '0') .'% + '. ($flat + $radarFee) . ($vatNew > 0 ? ' + ' . $vatNew : '') . ') </span>';
		$data['flat'] = roundMe($flat);
		$data['vat'] = roundMe($vat);
		$data['shippingFee'] = number_format($shpFee,2);
		$data['shippingName'] = $shpName;
		$data['grandtotal'] = number_format($total+$percentage+$vat+$flat+$shpFee,2);
		$data['subtotal'] = number_format($subtotalconcat,2);
		
		echo json_encode($data);
		exit;
		
	}
	//include 'masspayment.php';	
}

?>