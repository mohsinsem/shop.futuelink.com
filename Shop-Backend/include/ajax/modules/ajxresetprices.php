<?php
require('../../php/startsession.php');
require('../../../switchlanguage.php');
include("../../php/db_c_n_f_g.php");
include("../../php/cd14db.class.php");
$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
include("../../php/functions.php");
$purpose = $_POST['purpose'];
if ($purpose == 'update')
{
	$categoryId = isset($_POST['categoryId']) ? check_input($_POST['categoryId'], $objDBCD14->dbh) : 0;
	$serviceId = isset($_POST['serviceId']) ? check_input($_POST['serviceId'], $objDBCD14->dbh) : 0;
	$groupId = isset($_POST['groupId']) ? check_input($_POST['groupId'], $objDBCD14->dbh) : 0;
	$srvc = isset($_POST['srvc']) ? check_input($_POST['srvc'], $objDBCD14->dbh) : 0;
	$groupPrices = isset($_POST['groupPrices']) ? check_input($_POST['groupPrices'], $objDBCD14->dbh) : 0;
	$strWhere = '';
	$strWhere1 = '';
	switch($srvc)
	{
		case '0': // IMEI services
			$query = 'DELETE FROM  WHERE PackageId IN (SELECT PackageId FROM tbl_gf_packages WHERE sl3lbf = 0)';
			$colPack = 'PackageId';
			$tblPack = 'tbl_gf_packages';
			$tblUserPr = 'tbl_gf_users_packages_prices';
			break;
		case '1': // File services
			$query = 'DELETE FROM tbl_gf_users_packages_prices WHERE PackageId IN (SELECT PackageId FROM tbl_gf_packages WHERE sl3lbf = 1)';
			$colPack = 'PackageId';
			$tblPack = 'tbl_gf_packages';
			$tblUserPr = 'tbl_gf_users_packages_prices';
			break;
		case '2': // Server services
			$query = 'DELETE FROM ';
			$colPack = 'LogPackageId';
			$tblPack = 'tbl_gf_log_packages';
			$tblUserPr = 'tbl_gf_users_log_packages_prices';
			break;
	}
	if($categoryId > 0 && $serviceId > 0) // BOTH SELECTED
	{
		$strWhere = " WHERE $colPack = '$serviceId'";
		$strWhere1 = " AND PackageId = '$serviceId'";
	}
	else if($categoryId > 0 && $serviceId == 0) // ONLY CATEGORY SELECTED
	{
		$strWhere = " WHERE $colPack IN (SELECT $colPack FROM $tblPack Where CategoryId = '$categoryId')";
		$strWhere1 = " AND PackageId IN (SELECT $colPack FROM $tblPack Where CategoryId = '$categoryId')";
	}
	else if($categoryId == 0 && $serviceId == 0) // BOTH NOT SELECTED
	{
		if($srvc != '2')
			$strWhere = " WHERE PackageId IN (SELECT PackageId FROM tbl_gf_packages WHERE sl3lbf = '$srvc')";
	}
	echo "DELETE FROM $tblUserPr $strWhere";
	$objDBCD14->execute("DELETE FROM $tblUserPr $strWhere");
	if($groupPrices == '1')
	{
		if($groupId > 0)
			$strWhere1 .= " AND PlanId = '$groupId'";
		$objDBCD14->execute("DELETE FROM tbl_gf_plans_packages_prices WHERE ServiceType = '$srvc' $strWhere1");
	}
}
$objDBCD14->close();
echo $BE_GNRL_11;
?>