<?php
require('include/php/startsession.php');
if($_SESSION['EMerchantAccount'] != '1')
{
	//echo "<script>window.location = '".$BASE_URL."shop/orders'</script>";
}
include 'header_includes.php';
include('include/php/checkshopexpiry.php');
include 'shop-header.php';

$userId = $_SESSION['GSM_FUS_ECustomerId'];
$strWhere = $dtFrom = $dtTo = '';
$txtlqry = "&userId=".$userId;

$dtFrom = isset($_REQUEST['txtFromDt']) ? check_input($_REQUEST['txtFromDt'], $objDBCD14->dbh) : '';
$dtTo   = isset($_REQUEST['txtToDt']) ? check_input($_REQUEST['txtToDt'], $objDBCD14->dbh) : '';
$type   = isset($_REQUEST['type']) ? check_input($_REQUEST['type'], $objDBCD14->dbh) : '';
$txtInv   = isset($_REQUEST['txtInv']) ? check_input($_REQUEST['txtInv'], $objDBCD14->dbh) : '';
$txtCode   = isset($_REQUEST['txtCode']) ? check_input($_REQUEST['txtCode'], $objDBCD14->dbh) : '';
$txtEmail   = isset($_REQUEST['txtEmail']) ? check_input($_REQUEST['txtEmail'], $objDBCD14->dbh) : '';
	
if(isset($_REQUEST['txtFromDt']))
{
	if($dtFrom != '' && $dtTo != '')
	{
			$strWhere .= " And DATE(HistoryDtTm) >= '$dtFrom' AND DATE(HistoryDtTm) <= '$dtTo'";
			$txtlqry .= "&txtFromDt=$dtFrom&txtToDt=$dtTo";
	}
	else
	{
		if($dtFrom != '')
		{
			$strWhere .= " AND DATE(HistoryDtTm) >= '$dtFrom'";
			$txtlqry .= "&txtFromDt=$dtFrom";
		}
		if($dtTo!= '')
		{
			$strWhere .= " AND DATE(HistoryDtTm) <= '$dtTo'";
			$txtlqry .= "&txtToDt=$dtTo";
		}
	}
}

if($type && $type <= 5){
	$strWhere .= " AND Type = '$type'";
	$txtlqry .= "&type=$type";
}
if($type && $type == 6){
	$strWhere .= " AND IsTransfer = '1'";
	$txtlqry .= "&type=$type";
}
if($txtInv){
	$strWhere .= " And Description LIKE '%$txtInv%'";
	$txtlqry .= "&txtInv=$txtInv";
}
if($txtEmail){
	$strWhere .= " And Description LIKE '%$txtEmail%'";
	$txtlqry .= "&txtEmail=$txtEmail";
}
if($txtCode){
	$strWhere .= " And UniqueCode LIKE '%$txtCode%'";
	$txtlqry .= "&txtCode=$txtCode";
}

$page_name = $_SERVER['PHP_SELF'];
if(!isset($start)){
	$start = 0;
}
if(isset($_REQUEST["start"])){
	$start = $_REQUEST["start"];
}
$eu = ($start - 0);
$limit = 50;
if(isset($_REQUEST["perPage"]) && $_REQUEST["perPage"] > 0){
	$limit 	 = $_REQUEST["perPage"];
	
	$thisp = $eu + $limit;
	$back = $eu - $limit;
	$next = $eu + $limit;
}



$rs = $objDBCD14->query("SELECT UniqueCode,Description, Comments, REPLACE(Credits, '-', '') as Credits, CreditsLeft, Fee, DATE(HistoryDtTm) AS HistoryDtTm , WithFee, IsSender FROM tbl_gf_customer_statement WHERE CustomerId = '$userId' $strWhere ORDER BY HistoryId DESC limit $eu, $limit");
$totalRecords = $objDBCD14->numRows($rs);

include "template$THEME/shop-statement.php";
include 'footer.php';
?>