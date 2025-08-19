<?php
require('../../php/startsession.php');
require('../../../switchlanguage.php');
include("../../php/db_c_n_f_g.php");
include("../../php/cd14db.class.php");
$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
include("../../php/functions.php");
$msg = '';
$purpose = $_REQUEST['purpose'];
if ($purpose == 'save')
{
	$id = isset($_POST['id']) ? check_input($_POST['id'], $objDBCD14->dbh) : 0;
	$stDt = $_POST['stDt'] ? check_input($_POST['stDt'], $objDBCD14->dbh): '0000-00-00';
	$endDt = $_POST['endDt'] ? check_input($_POST['endDt'], $objDBCD14->dbh) : '0000-00-00';
	$discount = $_POST['pDiscount'] ? check_input($_POST['pDiscount'], $objDBCD14->dbh) : 0;
	$type = isset($_POST['type']) ? check_input($_POST['type'], $objDBCD14->dbh) : 0;
	$tbl = 'tbl_gf_products';
	$idCol = 'ProductId';
	if($type == '1')
	{
		$tbl = 'tbl_gf_retail_services';
		$idCol = 'PackageId';
	}
	if($stDt == '')
		$stDt = '0000-00-00';
	if($stDt == '')
		$endDt = '0000-00-00';
	if(is_numeric($discount))
	{
		$objDBCD14->execute("UPDATE $tbl SET PromoStartDate = '$stDt', PromoEndDate = '$endDt', PromoDiscount = '$discount' WHERE $idCol = '$id'");
		$objDBCD14->execute("INSERT INTO tbl_gf_service_promo_history SET StartDate = '$stDt', EndDate = '$endDt', Discount = '$discount', ServiceId = '$id', Servicetype='$type'");
		$msg = 'Operation has been completed successfully!';
	}
	else
		$msg = 'Invalid value of Promotion Discount!';
}
else if ($purpose == 'sendsrvcemail')
{
	$id = isset($_POST['id']) ? check_input($_POST['id'], $objDBCD14->dbh) : 0;
	$sc = '3';
	$notes = isset($_POST['notes']) ? check_input($_POST['notes'], $objDBCD14->dbh) : '';
	$groupId = isset($_POST['groupId']) ? check_input($_POST['groupId'], $objDBCD14->dbh) : 0;
	$strAND = '';
	
	if($groupId > 0)
		$strAND = " AND PricePlanId = '$groupId'";
	$rw = $objDBCD14->queryUniqueObject("SELECT ProductName, TimeTaken, ProductDescription, SEOURLName FROM tbl_gf_products WHERE ProductId = '$id'");
	if (isset($rw->ProductName) && $rw->ProductName != '')
	{
		$packageTitle = stripslashes($rw->ProductName);
		$timeTaken = stripslashes($rw->TimeTaken);
		$mustRead = stripslashes($rw->ProductDescription);
	}
	$BASE_URL = getDomainName();
	$rsUsers = $objDBCD14->query("SELECT CustomerId, CONCAT(FirstName, ' ', LastName) AS ClientName, UserName, PricePlanId FROM tbl_gf_customers WHERE (1) $strAND");
	$strPrices = '';
	while($row = $objDBCD14->fetchNextObject($rsUsers))
	{
		if($row->SEOURLName != '')
			$prodURL = 'shop/product/'.$row->SEOURLName;
		else
			$prodURL = "shop-product.php?id=".$id;
		if($strPrices != '')
			$strPrices .= ',';
		$strPrices .= "('$id', '".check_input($row->ClientName, $objDBCD14->dbh)."', '".check_input($row->UserName, $objDBCD14->dbh)."', '$BASE_URL/$prodURL', 
			'$notes', '".check_input($packageTitle, $objDBCD14->dbh)."', '".check_input($timeTaken, $objDBCD14->dbh)."', '".check_input($mustRead, $objDBCD14->dbh)."')";
	}
	if($strPrices != '')
	{
		$objDBCD14->execute("DELETE FROM tbl_gf_product_email WHERE PackageId = '$id'");
		$objDBCD14->execute("INSERT INTO tbl_gf_product_email (PackageId, ClientName, ClientEmail, ProdURL, UserNotes, ServiceName, DeliveryTime, Description) VALUES $strPrices");
	}
	$msg = $BE_GNRL_11;
}
else if ($purpose == 'eorderemail')
{
	$id = isset($_POST['id']) ? check_input($_POST['id'], $objDBCD14->dbh) : 0;
	$supplierEmail = isset($_POST['email']) ? check_input($_POST['email'], $objDBCD14->dbh) : '';
	if($supplierEmail != '')
	{
		$arr = getEmailDetails($objDBCD14);
		newShopOrderEmail($id, $arr, $objDBCD14, $supplierEmail);
		$msg = $BE_GNRL_11;
	}
	else
		$msg = 'Email can not be empty!';
}
$objDBCD14->close();
echo $msg;
?>