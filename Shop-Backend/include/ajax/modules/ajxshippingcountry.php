<?php
require('../../php/startsession.php');
require('../../../switchlanguage.php');
include("../../php/db_c_n_f_g.php");
include("../../php/cd14db.class.php");
$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
include("../../php/functions.php");
$purpose = $_POST['purpose'];

if($purpose == 'save')
{
	$id = isset($_POST['id']) ? check_input($_POST['id'], $objDBCD14->dbh) : 0;
	$country = isset($_POST['country']) ? check_input($_POST['country'], $objDBCD14->dbh) : '';
	$freeShipping = isset($_POST['freeShipping']) ? check_input($_POST['freeShipping'], $objDBCD14->dbh) : '0';
	$disable = isset($_POST['disable']) ? check_input($_POST['disable'], $objDBCD14->dbh) : '0';
	$amount = isset($_POST['amount']) ? check_input($_POST['amount'], $objDBCD14->dbh) : '0';

	if(trim($amount) == '')
		$amount = 0;
	$msg = '';	
	$query = "SELECT Count(CountryId) AS TotalRecs FROM tbl_gf_shipping_country WHERE Country = '$country'";
	if($id > 0)
		$query .= " AND CountryId <> '$id'";
	$row = $objDBCD14->queryUniqueObject($query);
	if ($row->TotalRecs > 0)
	{
		$msg = "Shipping Country '<b>$country</b>' $BE_GNRL_10~0"; 
	}
	else
	{
		if($id == 0)
		{
			$objDBCD14->execute("INSERT INTO tbl_gf_shipping_country (Country, FreeShipping, MinShippingAmount, DisableCountry) 
							VALUES ('$country', '$freeShipping', '$amount', '$disable')");
			$msg =  "$BE_GNRL_11~1";
		}
		else
		{
			$objDBCD14->execute("UPDATE tbl_gf_shipping_country SET Country = '$country', FreeShipping = '$freeShipping', MinShippingAmount = '$amount', 
							DisableCountry = '$disable' WHERE CountryId = '$id'");
			$msg =  "$BE_GNRL_11~0";
		}
	}
}
else if($purpose == 'save_method')
{
	$id = isset($_POST['id']) ? check_input($_POST['id'], $objDBCD14->dbh) : 0;
	$method = isset($_POST['method']) ? check_input($_POST['method'], $objDBCD14->dbh) : '';
	$dT = isset($_POST['dT']) ? check_input($_POST['dT'], $objDBCD14->dbh) : '';
	$disable = isset($_POST['disable']) ? check_input($_POST['disable'], $objDBCD14->dbh) : '0';
	$amount = isset($_POST['amount']) ? check_input($_POST['amount'], $objDBCD14->dbh) : '0';

	if(trim($amount) == '')
		$amount = 0;
	$msg = '';	
	$query = "SELECT Count(MethodId) AS TotalRecs FROM tbl_gf_shipping_method WHERE Method = '$method'";
	if($id > 0)
		$query .= " AND MethodId <> '$id'";
	$row = $objDBCD14->queryUniqueObject($query);
	if ($row->TotalRecs > 0)
	{
		$msg = "Shipping Method '<b>$method</b>' $BE_GNRL_10~0"; 
	}
	else
	{
		if($id == 0)
		{
			$objDBCD14->execute("INSERT INTO tbl_gf_shipping_method (Method, ShippingAmount, DisableMethod, DeliveryTime) VALUES ('$method', '$amount', '$disable', '$dT')");
			$msg =  "$BE_GNRL_11~1";
		}
		else
		{
			$objDBCD14->execute("UPDATE tbl_gf_shipping_method SET Method = '$method', ShippingAmount = '$amount', DisableMethod = '$disable', DeliveryTime = '$dT' 
					WHERE MethodId = '$id'");
			$msg =  "$BE_GNRL_11~0";
		}
	}
}
$objDBCD14->close();
echo $msg;
?>