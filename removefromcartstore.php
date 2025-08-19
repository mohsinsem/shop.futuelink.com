<?php
require('include/php/startsession.php');
include 'header_includes.php';
$id = isset($_REQUEST['id']) ? check_input($_REQUEST['id'], $objDBCD14->dbh) : 0;
$type = isset($_REQUEST['type']) ? check_input($_REQUEST['type'], $objDBCD14->dbh) : 0;
$storeId = isset($_REQUEST['storeId']) ? check_input($_REQUEST['storeId'], $objDBCD14->dbh) : 0;
$isRedirect = isset($_REQUEST['isRedirect']) ? check_input($_REQUEST['isRedirect'], $objDBCD14->dbh) : 0;

if($id > 0)
{
	if(isset($_SESSION["CART_PRODUCTS_STORE".$storeId][$id]))
		unset($_SESSION["CART_PRODUCTS_STORE".$storeId][$id]);
}
if($type == 1){
	//header('Location:'.$BASE_URL.'shop');
	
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
		} 
	}
	$_SESSION['CART_TOTAL'] = $total;
		
	$data['p_count'] 		= (count($_SESSION["CART_PRODUCTS_STORE".$storeId]) ? count($_SESSION["CART_PRODUCTS_STORE".$storeId]) : 0);
	$data['htmlCart']  		= $htmlCart;
	$data['carPrice']  		= '$'.$total;
	$data['productId']  	= $id;
	$data['isRedirect']  	= $isRedirect;
	
	echo json_encode($data);
	exit;
}
else{
	header('Location:'.$BASE_URL.'shop/cart');
}
?>