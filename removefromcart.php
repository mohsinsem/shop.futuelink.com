<?php
require('include/php/startsession.php');
include 'header_includes.php';
$id = isset($_REQUEST['id']) ? check_input($_REQUEST['id'], $objDBCD14->dbh) : 0;
$type = isset($_REQUEST['type']) ? check_input($_REQUEST['type'], $objDBCD14->dbh) : 0;
if($id > 0)
{
	if(isset($_SESSION["CART_PRODUCTS_MAINWEB"][$id]))
		unset($_SESSION["CART_PRODUCTS_MAINWEB"][$id]);
}
if($type == 1){
	//header('Location:'.$BASE_URL.'shop');
	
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
		} 
	}
	$_SESSION['CART_TOTAL'] = $total;
		
	$data['p_count'] 		= (count($_SESSION["CART_PRODUCTS_MAINWEB"]) ? count($_SESSION["CART_PRODUCTS_MAINWEB"]) : 1);
	$data['htmlCart']  		= $htmlCart;
	$data['carPrice']  		= '$'.$total;
	$data['productId']  	= $id;
	
	echo json_encode($data);
	exit;
}
else{
	header('Location:'.$BASE_URL.'shop/cart');
}
?>