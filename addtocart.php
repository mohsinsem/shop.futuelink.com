<?php
require('include/php/startsession.php');
include 'header_includes.php';
$errorMsg = '';

$check_cart = isset($_REQUEST['check_cart']) ? $purifier->purify(check_input($_REQUEST['check_cart'], $objDBCD14->dbh)) : 0;
$id = isset($_REQUEST['id']) ? $purifier->purify(check_input($_REQUEST['id'], $objDBCD14->dbh)) : 0;
$qty = isset($_POST['txtQty']) ? $purifier->purify(check_input($_POST['txtQty'], $objDBCD14->dbh)) : '1';

if($id > 0)
{
	/* if(!isset($_POST['prodFlds']))
	{
		$rwProdFld = $objDBCD14->queryUniqueObject("SELECT COUNT(FieldId) TotalFields FROM tbl_gf_product_fields WHERE ProductId = '$id'");
		if($rwProdFld->TotalFields > 0) // Custom Fields Exist 
		{
			header("Location: shop-product.php?id=$id");
			exit;
		}
	} */
	$PRODUCT = array();
	$rwProduct = $objDBCD14->queryUniqueObject("SELECT ProductId, ProductName, ProductPrice, Picture, PromoStartDate, PromoEndDate, PromoDiscount, SEOURLName, Shipping, 
				ProdWeight FROM tbl_gf_products WHERE DisableProduct = 0 AND ProductId = '$id'");
	
	if (isset($rwProduct->ProductId) && $rwProduct->ProductId != '')
	{
		$prodPrice = getProductPrice($id, $rwProduct->ProductPrice, $rwProduct->PromoStartDate, $rwProduct->PromoEndDate, $rwProduct->PromoDiscount, $TODAY_DT_TM, $qty, $objDBCD14);
		//========================= IN CASE OF ANY CUSTOM FIELDS ===============================//
		//$ttlFields = isset($_POST["prodFlds"]) ? check_input($_POST["prodFlds"], $objDBCD14->dbh) : '0';
		$rsFields = $objDBCD14->query("SELECT A.FieldId, FieldLabel, FieldType, FieldColName, MaxLength,Mandatory FROM tbl_gf_product_fields A, tbl_gf_efields B WHERE A.FieldId = B.FieldId AND ProductId = '$id' ORDER BY FieldLabel");
		$totalFields = $objDBCD14->numRows($rsFields);

		for($x = 1; $x <= $totalFields; $x++)
		{
			$col = isset($_POST['colNm'.$x]) ? check_input(trim($_POST['colNm'.$x]), $objDBCD14->dbh) : '';
			$lblName = isset($_POST['lbl'.$x]) ? check_input(trim($_POST['lbl'.$x]), $objDBCD14->dbh) : '';
			if($col != '')
			{
				//$cols_cfields .= ", $col";
				
				$val = isset($_POST['fld'.$x]) ? check_input(trim($_POST['fld'.$x]), $objDBCD14->dbh) : '';
				$mandatory = isset($_POST['mandatory'.$x]) ? check_input(trim($_POST['mandatory'.$x]), $objDBCD14->dbh) : '';
				//$vals_cfields .= ", '$val'";
				if($val != ''){
					$PRODUCT['custom_fields'][$lblName] = $val;
					//$PRODUCT[$col] = $val;
				}
				if($mandatory == 1 && $val == ''){
					$errorMsg .= "<p style='color:red; margin: 2px; font-weight: 400;' >".$_POST['lbl'.$x]." can not be empty.</p>";
				}
			}
		}
		
		if($errorMsg != ''){
			$data['status'] = false;
			$data['error_message'] = $errorMsg;
			
			echo json_encode($data);
			exit;
		}
		//========================= IN CASE OF ANY CUSTOM FIELDS ===============================//
		if(isset($_POST['prodFlds']) && $_POST['prodFlds'] > 0)
		{
			foreach($_POST as $key => $value)
			{
				$PRODUCT[$key] = filter_var($value, FILTER_SANITIZE_STRING);
				if(trim($value) == '0')
				{
					header("Location: shop-product.php?id=$id&err=1");
					exit;
				}
				
			}
			unset($PRODUCT['txtQty']);
			unset($PRODUCT['id']); 
/*			echo '<pre>';
			print_r($PRODUCT);
			echo '</pre>';
			exit;*/
		}
		
		//we need to get product name and price from database.

		$PRODUCT["productId"] = $id;
		$PRODUCT["productName"] = stripslashes($rwProduct->ProductName);
		$PRODUCT["productPrice"] = $prodPrice;
		$PRODUCT["productOriginalPrice"] = roundMe($rwProduct->ProductPrice);
		$PRODUCT["productPic"] = $rwProduct->Picture == '' ? 'template1/img/products/product.jpg' : "uplds$THEME/".$rwProduct->Picture;
		$PRODUCT["promoStDt"] = $rwProduct->PromoStartDate;
		$PRODUCT["promoEndDt"] = $rwProduct->PromoEndDate;
		$PRODUCT["promoDiscount"] = $rwProduct->PromoDiscount;
		$PRODUCT["SEOURLName"] = $rwProduct->SEOURLName;
		$PRODUCT["isShipping"] = $rwProduct->Shipping;
		$PRODUCT["productWeight"] = $rwProduct->ProdWeight;
		$PRODUCT["discountApplied"] = ifPromoDiscountApplied($TODAY_DT_TM, $rwProduct->PromoStartDate, $rwProduct->PromoEndDate);
		if(isset($_SESSION["CART_PRODUCTS"]) && isset($_SESSION["CART_PRODUCTS"][$id]))
		{
			// NEED TO ADD QUANTITY IN EXISTING CART PRODUCT
			//unset($_SESSION["CART_PRODUCTS"][$PRODUCT['product_code']]); //unset old array item
			$PRODUCT["productQty"] = $_SESSION["CART_PRODUCTS"][$id]["productQty"] + $qty;
			//$PRODUCT["productQty"] = $qty;
			$_SESSION["CART_PRODUCTS"][$id] = $PRODUCT; //update or create product session with new item
		}
		if(!isset($_SESSION["CART_PRODUCTS"][$id]))
		{
			$PRODUCT["productQty"] = $qty;
			$_SESSION["CART_PRODUCTS"][$id] = $PRODUCT; //update or create product session with new item
		}
		
		// This is for Cart HTML
		$htmlCart = '';
		$totalItems = isset($_SESSION["CART_PRODUCTS"]) ? count($_SESSION["CART_PRODUCTS"]) : array();	
		$total = 0;
		$cartItems = 0;
		if($totalItems > 0 && isset($_SESSION["CART_PRODUCTS"]))
		{
			
			foreach ($_SESSION["CART_PRODUCTS"] as $cartItem)
			{
				$subtotal = roundMe($cartItem['productPrice'] * $cartItem['productQty']);
				$total = ($total + $subtotal);
				$cartItems += $cartItem['productQty'];
				include 'item_options.php';
				if($cartItem['SEOURLName'] != '')
					$prodURL = 'shop/product/'.$cartItem['SEOURLName'];
				else
					$prodURL = "shop-product.php?id=".$cartItem['productId'];
				
				
				$htmlCart.= '<li class="product" id="p_'.$cartItem['productId'].'">
                <a href="'.$BASE_URL.$prodURL.'" class="product-link">
                    <span class="product-image">
                        <img src="'.$BASE_URL.$cartItem['productPic'].'" alt="'.$cartItem['productName'].'">
                    </span>
                    <span class="product-details">
                        <h3>'.$cartItem['productName'].'</h3>
                        <span class="qty-price">
                            <span class="qty">
								<form action="#" name="qty-form" id="qty-form-1" onsubmit="return false">
									<button class="minus-button cartQtyMinus" data-id="'.$cartItem['productId'].'" id="minus-button-1">-</button>
									<input type="number" id="qty-input-3" class="qty-input" step="1" min="1" max="1000" name="qty-input-'.$cartItem['productId'].'" value="'.$cartItem['productQty'].'" pattern="[0-9]*" title="Quantity" inputmode="numeric">
									<button class="plus-button cartQtyPlus" data-id="'.$cartItem['productId'].'" id="plus-button-1">+</button>
									<input type="hidden" name="item-price" id="item-price-3" value="'.$cartItem['productPrice'].'">
								</form>
							</span>
                            <span class="price">$'.$cartItem['productPrice'].'</span>
                        </span>
                    </span>
                </a>
				<a href="javascript:void(0);" data-id="'.$cartItem['productId'].'" data-title="'.$cartItem['productName'].'" onclick="return confirm("Are you sure you want to remove this item?")" title="Remove Item from cart" class="remove-button text-danger removeCartAjx">
                    <i class="fas fa-times"></i>
                </a>
            </li>';		
			} 
		} 	
		
		$_SESSION['CART_TOTAL'] = $total;
		
		$data['p_count'] 		= (count($_SESSION["CART_PRODUCTS"]) ? count($_SESSION["CART_PRODUCTS"]) : 1);
		$data['result'] 		= (count($_SESSION["CART_PRODUCTS"]) ? count($_SESSION["CART_PRODUCTS"]) : 1);
		$data['htmlCart']  		= $htmlCart;
		$data['carPrice']  		= '$'.$total;
		$data['msgCart']  		= ($_SESSION["CART_PRODUCTS"][$id]["productQty"] == 1 ? ' has been added' : ' has been updated');
		
		echo json_encode($data);
		exit;
		//return stripslashes($rwProduct->ProductName) . ' has been added.';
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