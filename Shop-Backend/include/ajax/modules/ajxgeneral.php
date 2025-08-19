<?php
require('../../php/startsession.php');
require('../../../switchlanguage.php');
include("../../php/db_c_n_f_g.php");
include("../../php/cd14db.class.php");
$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
include("../../php/functions.php");
$purpose = isset($_POST['purpose']) ? $_POST['purpose'] : '';
$delAll = isset($_POST['delAll']) ? $_POST['delAll'] : '';

if($delAll == '1')
{
	/* 
		$ip = $_SERVER['REMOTE_ADDR'];
		$encIP = encryptThe_String($ip, 'ADAIP', 10);
		echo $encIP;
		exit;
	*/
	$objDBCD14->query("DELETE FROM tbl_gf_allowed_ips");
	$msg = $BE_GNRL_12;
}

if ($purpose == 'getsrvcs')
{
	$categoryId = isset($_POST['categoryId']) ? check_input($_POST['categoryId'], $objDBCD14->dbh) : 0;
	$sc = isset($_POST['sc']) ? check_input($_POST['sc'], $objDBCD14->dbh) : 0;
	switch($sc)
	{
		case '0': // IMEI services
			$strWhere .= " AND sl3lbf = 0";
			$tblPckName = 'tbl_gf_packages';
			$colId = 'PackageId';
			$colTitle = 'PackageTitle';
			$disableCol = 'DisablePackage';
			$sortCol = 'PackOrderBy';
			break;
		case '1': // File services
			$strWhere .= " AND sl3lbf = 1";
			$tblPckName = 'tbl_gf_packages';
			$colId = 'PackageId';
			$colTitle = 'PackageTitle';
			$disableCol = 'DisablePackage';
			$sortCol = 'PackOrderBy';
			break;
		case '2': // File services
			$tblPckName = 'tbl_gf_log_packages';
			$colId = 'LogPackageId';
			$colTitle = 'LogPackageTitle';
			$disableCol = 'DisableLogPackage';
			$sortCol = 'PackOrderBy';
			break;
		case '3': // Retail services
			$tblPckName = 'tbl_gf_retail_services';
			$colId = 'PackageId';
			$colTitle = 'PackageTitle';
			$disableCol = 'DisablePackage';
			$sortCol = 'OrderBy';
			break;
	}

	$rsSrvcs = $objDBCD14->query("SELECT $colId AS Id, $colTitle AS Value FROM $tblPckName WHERE $disableCol = 0 $strWhere AND CategoryId = '$categoryId' ORDER BY $sortCol, $colTitle");
	$msg = "<option value='0' selected='selected'>Please Choose Service...</option>";
	while($row = $objDBCD14->fetchNextObject($rsSrvcs))
	{
		$msg .= "<option value='".$row->Id."'>".stripslashes($row->Value)."</option>";
	}
}
if ($purpose == 'rmvprf')
{
	$orderNo = isset($_POST['orderNo']) ? check_input($_POST['orderNo'], $objDBCD14->dbh) : 0;
	$sc = isset($_POST['sc']) ? check_input($_POST['sc'], $objDBCD14->dbh) : 0;
	switch($sc)
	{
		case '0':
			$tbl = 'tbl_gf_codes';
			$colId = 'CodeId';
			break;
		case '1':
			$tbl = 'tbl_gf_codes_slbf';
			$colId = 'CodeId';
			break;
		case '2':
			$tbl = 'tbl_gf_log_requests';
			$colId = 'LogRequestId';
			break;
	}
	$objDBCD14->query("UPDATE $tbl SET Profit = 0 WHERE $colId = '$orderNo'");
	$msg = "Profit has been removed for Order No. $orderNo";
}
$objDBCD14->close();
echo $msg;
?>