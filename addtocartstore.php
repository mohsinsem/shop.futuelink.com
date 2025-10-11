<?php
require('include/php/startsession.php');
include 'header_includes.php';
$errorMsg = '';

$check_cart = isset($_REQUEST['check_cart']) ? $purifier->purify(check_input($_REQUEST['check_cart'], $objDBCD14->dbh)) : 0;
$id = isset($_REQUEST['id']) ? $purifier->purify(check_input($_REQUEST['id'], $objDBCD14->dbh)) : 0;
$qty = isset($_POST['txtQty']) ? $purifier->purify(check_input($_POST['txtQty'], $objDBCD14->dbh)) : '1';
$storeId = isset($_POST['storeId']) ? $purifier->purify(check_input($_POST['storeId'], $objDBCD14->dbh)) : '1';

$rowSettings = $objDBCD14->queryUniqueObject('SELECT StoreDefaultImage FROM tbl_gf_email_settings WHERE Id = 1');
$defaultImg = $rowSettings->StoreDefaultImage;

if($id > 0)
{
	$PRODUCT = array();
	$rwProduct = $objDBCD14->queryUniqueObject("SELECT S.Id as 'ServiceStatusId' , S.ServiceStatus, A.* FROM tbl_gf_store_services A, tbl_gf_store_services_cat B , tbl_gf_store_services_status S WHERE A.Id = B.StoreServiceId AND A.Status = S.Id AND IsDisabled = 0 AND Status = 2 AND A.Id = '$id' AND A.CustId = '$storeId' GROUP BY  A.Id ORDER BY A.Id");
	
	if (isset($rwProduct->Id) && $rwProduct->Id != '')
	{

		if(isset($_SESSION['GSM_FUS_ECustomerId']) && ($storeId == $_SESSION['GSM_FUS_ECustomerId'])){
			$data['status'] = false;
			$data['error_message'] = 'Orders cannot be placed using a merchant account. Please use a client account for purchases.';
			
			echo json_encode($data);
			exit;
		}
		
		$minQty = $rwProduct->MinQty;
    	$maxQty = $rwProduct->MaxQty;
		
		$go = true;
		if($minQty != 0){
			if(($minQty <= $qty) && ($qty <= $maxQty)){
				$go = true;
			}
			else{
				$go = false;
			}
		}
		
		if($go == true){
			
			$rsFields = $objDBCD14->query("SELECT A.* FROM tbl_gf_custom_store_fields A WHERE StoreServiceId = '$id' AND ParentId = 0 ORDER BY Id ASC");
			$totalFields = $objDBCD14->numRows($rsFields);

			if($totalFields > 0){
				while($row = $objDBCD14->fetchNextObject($rsFields)) {
					
					$fieldName = strtolower(str_replace(' ','_',$row->FieldName));
					$value = isset($_POST[$fieldName]) ? check_input(trim($_POST[$fieldName]), $objDBCD14->dbh) : '';
					$label = $row->FieldName;
					
					if($value != '')
					{
						$PRODUCT['custom_fields'.$storeId.'_'.$rwProduct->Id][$fieldName] = $value;
						$PRODUCT['mapped_api_fields'.$storeId.'_'.$rwProduct->Id][$fieldName] = $row->APIField;
					}
					else{
						$errorMsg .= "<p style='color:red; margin: 2px; font-weight: 400;' >".$label." can not be empty.</p>";
					}
				}
			}
			
			if($errorMsg != ''){
				$data['status'] = false;
				$data['error_message'] = $errorMsg;
				
				echo json_encode($data);
				exit;
			}
			
			//we need to get product name and price from database.
			
			$PRODUCT["Id"] = $id;
			$PRODUCT["ServiceTitle"] = stripslashes($rwProduct->ServiceTitle);
			$PRODUCT["productPrice"] = $rwProduct->Price;
			$PRODUCT["productPic"] = $rwProduct->Pic;
			$PRODUCT["serviceType"] = $rwProduct->ServiceType;
			$PRODUCT["shpType"] = $rwProduct->ShpType;
			$PRODUCT["serviceWeight"] = $rwProduct->ServiceWeight;
			$PRODUCT["apiId"] = $rwProduct->APIId;
			$PRODUCT["apiServiceId"] = $rwProduct->APIServiceId;
			
			/* echo "<pre>";
			print_r($_SESSION["CART_PRODUCTS_STORE".$storeId]);
			exit;
			*/
			
			if(isset($_SESSION["CART_PRODUCTS_STORE".$storeId]) && isset($_SESSION["CART_PRODUCTS_STORE".$storeId][$id]))
			{
				// NEED TO ADD QUANTITY IN EXISTING CART PRODUCT
				//unset($_SESSION["CART_PRODUCTS"][$PRODUCT['product_code']]); //unset old array item
				
				//This is causin quanityt issue, commenting on 20th august 2025
				//$PRODUCT["productQty"] = $_SESSION["CART_PRODUCTS_STORE".$storeId][$id]["productQty"] + $qty;
				//$PRODUCT["productQty"] = $qty;

				$PRODUCT["productQty"] = $qty;
				$_SESSION["CART_PRODUCTS_STORE".$storeId][$id] = $PRODUCT; //update or create product session with new item
			}
			if(!isset($_SESSION["CART_PRODUCTS_STORE".$storeId][$id]))
			{
				$PRODUCT["productQty"] = $qty;
				$_SESSION["CART_PRODUCTS_STORE".$storeId][$id] = $PRODUCT; //update or create product session with new item
			}
			
			// This is for Cart HTML
			$htmlCart = '';
			$totalItems = isset($_SESSION["CART_PRODUCTS_STORE".$storeId]) ? count($_SESSION["CART_PRODUCTS_STORE".$storeId]) : array();	
			$total = 0;
			$cartItems = 0;

			if($totalItems > 0 && isset($_SESSION["CART_PRODUCTS_STORE".$storeId]))
			{
				foreach ($_SESSION["CART_PRODUCTS_STORE".$storeId] as $cartItem)
				{
					$subtotal = roundMe($cartItem['productPrice'] * $cartItem['productQty']);
					$total = ($total + $subtotal);
					$cartItems += $cartItem['productQty'];
					$image = $BASE_URL.$UPLOAD_FOLDER.$THEME.'/'.$defaultImg;
					if(str_replace(' ','',$cartItem['productPic'])){
						$image = $BASE_URL.$UPLOAD_FOLDER.$THEME.'/'.$cartItem['productPic'];	
					}
					
					$fieldsHtml = '';
					$icon = '';
					
					if(isset($cartItem['custom_fields'.$storeId.'_'.$cartItem['Id']])){
						
						foreach($cartItem['custom_fields'.$storeId.'_'.$cartItem['Id']] as $key=>$single){
							$fieldsHtml .= ucwords(str_replace('_',' ',$key)).': ' . $single . PHP_EOL;
						}
					}
					
					if($fieldsHtml){
						$icon = '<i class="fa fa-info-circle microtip" title="'.$fieldsHtml.'"></i>';
					}
					
					$priceTag = $cartItem['productPrice'] . ' * ' . $cartItem['productQty'] . ' = ' . number_format($cartItem['productPrice'] * $cartItem['productQty'],2);
					
					$htmlCart.= '<li class="product pCart_'.$cartItem['Id'].'" id="pCart_'.$cartItem['Id'].'">
						<a href="" class="product-link">
							<span class="product-image">
								<img src="'.$image.'" alt="'.$cartItem['ServiceTitle'].'">
							</span>
							<span class="product-details">
								<h3>'.$cartItem['ServiceTitle']. ' '. $icon . ' </h3>
								<span class="qty-price">
									<span class="qty">
										<form action="#" name="qty-form" id="qty-form-1" onsubmit="return false">
											
											<button class="minus-button cartQtyMinus" data-id="1" id="minus-button-1">-</button>
											
											<input type="number" id="qty-input-3" class="qty-input" step="1" min="1" max="1000" name="qty-input-1" value="'.$cartItem['productQty'].'" pattern="[0-9]*" title="Quantity" inputmode="numeric">
											
											<button class="plus-button cartQtyPlus" data-id="1" id="plus-button-1">+</button>
											<input type="hidden" name="item-price" id="item-price-3" value="5">
										</form>
									</span>
									<span class="price productPrice">'.$priceTag.'</span>
								</span>
							</span>
						</a>
						<a href="javascript:void(0);" data-id="'.$cartItem['Id'].'" data-title="'.$cartItem['ServiceTitle'].'" title="Remove Item from cart" class="remove-button text-danger removeCartAjxStore">
							<i class="fas fa-times"></i>
						</a>
					</li>';			
				} 
			} 	
			
			$_SESSION['CART_TOTAL'] = $total;
			
			$data['p_count'] 		= (count($_SESSION["CART_PRODUCTS_STORE".$storeId]) ? count($_SESSION["CART_PRODUCTS_STORE".$storeId]) : 1);
			$data['result'] 		= (count($_SESSION["CART_PRODUCTS_STORE".$storeId]) ? count($_SESSION["CART_PRODUCTS_STORE".$storeId]) : 1);
			$data['htmlCart']  		= $htmlCart;
			$data['carPrice']  		= '$'.$total;
			$data['msgCart']  		= ($_SESSION["CART_PRODUCTS_STORE".$storeId][$id]["productQty"] == 1 ? ' has been added' : ' has been updated');
			
			echo json_encode($data);
			exit;
			//return stripslashes($rwProduct->ProductName) . ' has been added.';
		}
		else{
			
			$data['status'] = false;
			$data['error_message'] = 'Quantity Can be between ' . $minQty . ' - ' . $maxQty;
			
			echo json_encode($data);
			exit;
			
		}
		
	}
}
else if($check_cart == 1){
	if(isset($_SESSION["CART_PRODUCTS"])){
		$data['p_count'] 		= (count($_SESSION["CART_PRODUCTS"]) ? count($_SESSION["CART_PRODUCTS"]) : 0);
	}
	else{
		$data['p_count'] = 0;
	}
	echo json_encode($data);
	exit;
}

//header('Location:'.$BASE_URL.'shop/cart');
?>