<?php
require('../../php/startsession.php');
require('../../../switchlanguage.php');
include("../../php/db_c_n_f_g.php");
include("../../php/cd14db.class.php");
$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
include("../../php/functions.php");
$purpose = $_REQUEST['purpose'];

if ($purpose == 'save')
{
	$id = check_input($_POST['id'], $objDBCD14->dbh);
	$currency = check_input($_POST['currency'], $objDBCD14->dbh);
	$abb = check_input($_POST['abb'], $objDBCD14->dbh);
	$symbol = check_input($_POST['symbol'], $objDBCD14->dbh);
	$disableVal = check_input($_POST['disable'], $objDBCD14->dbh);
	$defaultCur = check_input($_POST['defaultCur'], $objDBCD14->dbh);
	$retailCurr = check_input($_POST['retailCurr'], $objDBCD14->dbh);
	$rate = check_input($_POST['rate'], $objDBCD14->dbh);
	$msg = '';
	$query = "SELECT CurrencyId FROM tbl_gf_currency WHERE Currency = '$currency' AND DisableCurrency = '$disableVal'";
	if($id > 0)
		$query .= " AND CurrencyId <> ".$id;
	$row = $objDBCD14->queryUniqueObject($query);
	if (isset($row->CurrencyId) && $row->CurrencyId != '')
		$msg = "'" .$currency . "' $BE_GNRL_10~0"; 
	else
	{
		if($rate == '')
			$rate = 0;
		if($defaultCur == '1')
			$objDBCD14->execute("UPDATE tbl_gf_currency SET DefaultCurrency = 0");
		if($id == 0)
		{
			$query = "INSERT INTO tbl_gf_currency (Currency, ConversionRate, CurrencyAbb, CurrencySymbol, DefaultCurrency, DisableCurrency, RetailCurrency) 
					VALUES ('$currency', '$rate', '$abb', '$symbol', '$defaultCur', '$disableVal', '$retailCurr')";
			$msg =  $BE_GNRL_11."~1";
		}			
		else
		{
			$query = "UPDATE tbl_gf_currency SET Currency = '$currency', ConversionRate = '$rate', DisableCurrency = '$disableVal', DefaultCurrency = '$defaultCur',
					CurrencyAbb = '$abb', CurrencySymbol = '$symbol', RetailCurrency = '$retailCurr' WHERE CurrencyId = $id";
			$msg = $BE_GNRL_11."~0";
		}
		$objDBCD14->execute($query);
	}
}
else if ($purpose == 'refreshprices')
{
	$id = check_input($_POST['id'], $objDBCD14->dbh);
	//========================================== FOR SERVICES PRICES =================================================//
	$objDBCD14->execute("DELETE FROM tbl_gf_packages_currencies WHERE CurrencyId = '$id'");
	$objDBCD14->execute("DELETE FROM tbl_gf_log_packages_currencies WHERE CurrencyId = '$id'");	
	//========================================== CONVERT SERVICES PRICES =================================================//

	//========================================== FOR PACKS PRICES =================================================//
	$objDBCD14->execute("DELETE FROM tbl_gf_plans_packages_prices WHERE CurrencyId = '$id'");
	//========================================== CONVERT PACKS PRICES =================================================//

	//========================================== FOR USERS PRICES =================================================//
	$strUserIds = '0';
	$rsUsers = $objDBCD14->query("SELECT UserId FROM tbl_gf_users WHERE CurrencyId = '$id'");
	while($row = $objDBCD14->fetchNextObject($rsUsers))
	{
		$strUserIds .= ", ".$row->UserId;
	}
	if($strUserIds != '0')
	{
		$objDBCD14->execute("DELETE FROM tbl_gf_users_packages_prices WHERE UserId IN ($strUserIds)");
		$objDBCD14->execute("DELETE FROM tbl_gf_users_log_packages_prices WHERE UserId IN ($strUserIds)");
	}
	$msg = $BE_GNRL_11;
	//========================================== CONVERT USERS PRICES =================================================//

/*
	$row = $objDBCD14->queryUniqueObject("SELECT ConversionRate FROM tbl_gf_currency WHERE CurrencyId = '$id' AND DisableCurrency = 0 AND DefaultCurrency = 0");
	if (isset($row->ConversionRate) && $row->ConversionRate > 0)
	{
		$cRate = $row->ConversionRate;

		//========================================== CONVERT SERVICES PRICES =================================================//
		$rsPacks = $objDBCD14->query("SELECT PackageId, PackagePrice FROM tbl_gf_retail_services WHERE ArchivedPack = '0' AND DisablePackage = 0");
		$count = $objDBCD14->numRows($rsPacks);
			
		while($row = $objDBCD14->fetchNextObject($rsPacks))
		{
			$PACK_PRICES[$row->PackageId] = $row->PackagePrice;
		}
		//========================================== CONVERT SERVICES PRICES =================================================//
	}*/
}
$objDBCD14->close();
echo $msg;
?>