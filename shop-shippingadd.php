<?php
require('include/php/startsession.php');
include 'header_includes.php';
include('include/php/checkshopexpiry.php');
include 'shop-header.php';
require($BACKEND_FOLDER.'include/php/filemanager.php');


if(!isset($_SESSION['GSM_FUS_ECustomerId'])){
	echo 'You dont have access';
	exit;
}
$message = $errorMsg = $file = '';

$arr = getEmailDetails($objDBCD14);
	
$id = isset($_REQUEST['id']) ? check_input($_REQUEST['id'], $objDBCD14->dbh) : 0;

$name = $price = $status = $message = '';

$customerId = $_SESSION['GSM_FUS_ECustomerId'];

if (isset($_POST['txtName']))
{
	
	$name   = isset($_POST['txtName']) ? check_input($_POST['txtName'], $objDBCD14->dbh) : '';
	$price  = isset($_POST['txtPrice']) ? check_input($_POST['txtPrice'], $objDBCD14->dbh) : '';
	$status = isset($_POST['status']) ? check_input($_POST['status'], $objDBCD14->dbh) : 0;
	
	if($id == 0){
			
		$objDBCD14->execute("INSERT INTO tbl_gf_shipping_method (CustomerId, Method, Price, DisableMethod) VALUES ('$customerId', '$name', '$price', '$status')");
		$id = $objDBCD14->lastInsertedId();

		$message = 'Shipping method successfully saved.';
	}
	else{
		$objDBCD14->execute("UPDATE tbl_gf_shipping_method SET CustomerId = '$customerId', Method = '$name', Price = '$price', DisableMethod = '$status' WHERE MethodId = '$id'");

		$message = 'Shipping method successfully updated.';
	}	
	
}


if($id > 0)
{
	$row = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_shipping_method WHERE MethodId = '$id'");

	if (isset($row->MethodId) && $row->MethodId != '')
	{
		$name = stripslashes($row->Method);
		$price = $row->Price;
		$status = $row->DisableMethod;
	}
	else{
		echo "<script>window.location = '/shop/shippingadd'</script>";
		exit;
		
	}
}


include "template$THEME/shop-shippingadd.php";
include 'footer.php';
?>