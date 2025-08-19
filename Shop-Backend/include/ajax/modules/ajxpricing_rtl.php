<?php
require('../../php/startsession.php');
require('../../../switchlanguage.php');
include("../../php/db_c_n_f_g.php");
include("../../php/cd14db.class.php");
$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
include("../../php/functions.php");
$purpose = $_REQUEST['purpose'];

if ($purpose == 'update')
{
	$price = isset($_POST['price']) ? check_input($_POST['price'], $objDBCD14->dbh) : 0;
	$type = isset($_POST['type']) ? check_input($_POST['type'], $objDBCD14->dbh) : 0;
	$pricing = isset($_POST['pricing']) ? check_input($_POST['pricing'], $objDBCD14->dbh) : 0;
	$otherCurr = isset($_POST['otherCurr']) ? check_input($_POST['otherCurr'], $objDBCD14->dbh) : 0;
	$categoryId = isset($_POST['countryId']) ? check_input($_POST['categoryId'], $objDBCD14->dbh) : 0;

	$strCategory = '';
	if($categoryId > 0)
		$strCategory = " AND CategoryId = '$categoryId'";
	if(is_numeric($price) && $price > 0)
	{
		$operator = $type == 0 ? '+' : '-';
		$setClause = '';
		if($pricing == '0')
		{
			$setClause = " PackagePrice $operator $price ";
		}
		else if($pricing == '1')
		{
			$setClause = " PackagePrice $operator (PackagePrice * $price/100) ";
		}
		$objDBCD14->execute("UPDATE tbl_gf_retail_services SET PackagePrice = $setClause $strCategory");
	}
/*
	if($otherCurr == '1')
	{
		$rsCurrencies = $objDBCD14->query("SELECT CurrencyId FROM tbl_gf_currency WHERE DisableCurrency = 0 AND DefaultCurrency = 0");
		$strCurrencies = '0';
		while($row = $objDBCD14->fetchNextObject($rsCurrencies))
		{
			$strCurrencies .= ', '.$row->CurrencyId;
		}
		if($strCurrencies != '0')
		{
			$objDBCD14->execute("DELETE FROM tbl_gf_retail_services_currencies WHERE CurrencyId IN ($strCurrencies) AND PackageId IN (SELECT PackageId FROM tbl_gf_retail_services 
				WHERE (1) $strCategory)");
			
			//========================================== FOR PACKS PRICES =================================================//
			$strPlanCountry = '';
			if($countryId > 0)
				$strPlanCountry = " AND PackageId IN (SELECT PackageId FROM tbl_gf_retail_services WHERE CountryId = '$countryId')";
			$objDBCD14->execute("DELETE FROM tbl_gf_plans_packages_prices WHERE CurrencyId IN ($strCurrencies) AND ServiceType = '0' $strPlanCountry");
			//========================================== CONVERT PACKS PRICES =================================================//
		
			//========================================== FOR USERS PRICES =================================================//
			$strUserCountry = '';
			if($countryId > 0)
				$strUserCountry = " AND PackageId IN (SELECT PackageId FROM tbl_gf_retail_services WHERE CountryId = '$countryId')";

			$strUserIds = '0';
			$rsUsers = $objDBCD14->query("SELECT UserId FROM tbl_gf_users WHERE CurrencyId IN ($strCurrencies)");
			while($row = $objDBCD14->fetchNextObject($rsUsers))
			{
				$strUserIds .= ", ".$row->UserId;
			}
			if($strUserIds != '0')
			{
				$objDBCD14->execute("DELETE FROM tbl_gf_users_packages_prices WHERE UserId IN ($strUserIds) $strUserCountry");
			}
			//========================================== CONVERT USERS PRICES =================================================//
		}
	}*/
	$msg = $BE_GNRL_11;
}
$objDBCD14->close();
echo $msg;
?>