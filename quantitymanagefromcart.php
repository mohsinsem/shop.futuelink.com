<?php
require('include/php/startsession.php');
include 'header_includes.php';
$id = isset($_REQUEST['id']) ? check_input($_REQUEST['id'], $objDBCD14->dbh) : 0;
$qty = isset($_REQUEST['qty']) ? check_input($_REQUEST['qty'], $objDBCD14->dbh) : 1;
$type = isset($_REQUEST['type']) ? check_input($_REQUEST['type'], $objDBCD14->dbh) : 0;
$storeId = isset($_REQUEST['store']) ? check_input($_REQUEST['store'], $objDBCD14->dbh) : 0;

if($id != '' && $storeId == 0){
	
	$PRODUCT = array();
	$rwProduct = $objDBCD14->queryUniqueObject("SELECT S.Id as 'ServiceStatusId' , S.ServiceStatus, A.* FROM tbl_gf_store_services A, tbl_gf_store_services_cat B , tbl_gf_store_services_status S WHERE A.Id = B.StoreServiceId AND A.Status = S.Id AND IsDisabled = 0 AND Status = 2 AND A.Id = '$id' AND A.CustId = '$storeId' GROUP BY  A.Id ORDER BY A.Id");
	
	if (isset($rwProduct->Id) && $rwProduct->Id != '')
	{
		//we need to get product name and price from database.
		
		$PRODUCT["Id"] = $id;
		$PRODUCT["ServiceTitle"] = stripslashes($rwProduct->ServiceTitle);
		$PRODUCT["productPrice"] = $rwProduct->Price;
		$PRODUCT["productPic"] = $rwProduct->Pic;
		
		$PRODUCT["productQty"] = $qty;
		$_SESSION["CART_PRODUCTS_MAINWEB"][$id] = $PRODUCT; //update or create product session with new item
		
		// This is for Cart HTML
		$htmlCart = '';
		$totalItems = isset($_SESSION["CART_PRODUCTS_MAINWEB"]) ? count($_SESSION["CART_PRODUCTS_MAINWEB"]) : array();	
		$total = 0;
		$cartItems = 0;
		if($totalItems > 0 && isset($_SESSION["CART_PRODUCTS_MAINWEB"]))
		{
			foreach ($_SESSION["CART_PRODUCTS_MAINWEB"] as $cartItem)
			{
				$subtotal = roundMe($cartItem['productPrice'] * $cartItem['productQty']);
				$total = ($total + $subtotal);
				$cartItems += $cartItem['productQty'];
				$image = 'img/noImageFound.png';
				if(str_replace(' ','',$cartItem['productPic'])){
					$image = $BASE_URL.$UPLOAD_FOLDER.$THEME.'/'.$cartItem['productPic'];	
				}
				
				$htmlCart.= '<li class="product" id="pCart_'.$cartItem['Id'].'">
					<a href="" class="product-link">
						<span class="product-image">
							<img src="'.$image.'" alt="'.$cartItem['ServiceTitle'].'">
						</span>
						<span class="product-details">
							<h3>'.$cartItem['ServiceTitle'].'</h3>
							<span class="qty-price">
								<span class="qty">
									<form action="#" name="qty-form" id="qty-form-1" onsubmit="return false">
										
										<button class="minus-button cartQtyMinus" data-id="1" id="minus-button-1">-</button>
										
										<input type="number" id="qty-input-3" class="qty-input" step="1" min="1" max="1000" name="qty-input-1" value="'.$cartItem['productQty'].'" pattern="[0-9]*" title="Quantity" inputmode="numeric">
										
										<button class="plus-button cartQtyPlus" data-id="1" id="plus-button-1">+</button>
										<input type="hidden" name="item-price" id="item-price-3" value="5">
									</form>
								</span>
								<span class="price productPrice">$'.number_format($cartItem['productPrice'],2).'</span>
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
		
		$data['p_count'] 		= (count($_SESSION["CART_PRODUCTS_MAINWEB"]) ? count($_SESSION["CART_PRODUCTS_MAINWEB"]) : 1);
		$data['result'] 		= (count($_SESSION["CART_PRODUCTS_MAINWEB"]) ? count($_SESSION["CART_PRODUCTS_MAINWEB"]) : 1);
		$data['htmlCart']  		= $htmlCart;
		$data['carPrice']  		= '$'.$total;
		
		echo json_encode($data);
		exit;
		//return stripslashes($rwProduct->ProductName) . ' has been added.';
	}
}
else{
	
	$PRODUCT = array();
	$rwProduct = $objDBCD14->queryUniqueObject("SELECT S.Id as 'ServiceStatusId' , S.ServiceStatus, A.* FROM tbl_gf_store_services A, tbl_gf_store_services_cat B , tbl_gf_store_services_status S WHERE A.Id = B.StoreServiceId AND A.Status = S.Id AND IsDisabled = 0 AND Status = 2 AND A.Id = '$id' AND A.CustId = '$storeId' GROUP BY  A.Id ORDER BY A.Id");
	
	if (isset($rwProduct->Id) && $rwProduct->Id != '')
	{
		if($qty > $rwProduct->MaxQty){
			$qty = $rwProduct->MaxQty;
		}

		//we need to get product name and price from database.
		
		$PRODUCT["Id"] = $id;
		$PRODUCT["ServiceTitle"] = stripslashes($rwProduct->ServiceTitle);
		$PRODUCT["productPrice"] = $rwProduct->Price;
		$PRODUCT["productPic"] = $rwProduct->Pic;
		
		$PRODUCT["productQty"] = $qty;
		$_SESSION["CART_PRODUCTS_STORE".$storeId][$id] = $PRODUCT; //update or create product session with new item
		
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
				$image = 'img/noImageFound.png';
				if(str_replace(' ','',$cartItem['productPic'])){
					$image = $BASE_URL.$UPLOAD_FOLDER.$THEME.'/'.$cartItem['productPic'];	
				}
				
				$htmlCart.= '<li class="product" id="pCart_'.$cartItem['Id'].'">
					<a href="" class="product-link">
						<span class="product-image">
							<img src="'.$image.'" alt="'.$cartItem['ServiceTitle'].'">
						</span>
						<span class="product-details">
							<h3>'.$cartItem['ServiceTitle'].'</h3>
							<span class="qty-price">
								<span class="qty">
									<form action="#" name="qty-form" id="qty-form-1" onsubmit="return false">
										
										<button class="minus-button cartQtyMinus" data-id="1" id="minus-button-1">-</button>
										
										<input type="number" id="qty-input-3" class="qty-input" step="1" min="1" max="1000" name="qty-input-1" value="'.$cartItem['productQty'].'" pattern="[0-9]*" title="Quantity" inputmode="numeric">
										
										<button class="plus-button cartQtyPlus" data-id="1" id="plus-button-1">+</button>
										<input type="hidden" name="item-price" id="item-price-3" value="5">
									</form>
								</span>
								<span class="price productPrice">$'.number_format($cartItem['productPrice'],2).'</span>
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
		
		echo json_encode($data);
		exit;
		//return stripslashes($rwProduct->ProductName) . ' has been added.';
	}
}
?>