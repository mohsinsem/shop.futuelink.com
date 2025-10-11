<?php
require('include/php/startsession.php');
include 'header_includes.php';
include('include/php/checkshopexpiry.php');
include 'shop-header.php';
error_reporting(0);

$apiId = $apiType = $active = $showBtns = 0;
$apiTitle = $apiKey = $url = $username = $message = '';

if (isset($_POST['txtTitle']) && isset($_SESSION['GSM_FUS_ECustomerId']))
{
	$col1 = $colVal1 = $colVal2 = '';
	$apiKey = check_input($_POST['txtAPIKey'], $objDBCD14->dbh);
	if(trim($apiKey) != '')
	{
		$apiKey = encryptAPIKey($apiKey, $API_KEY_ENCRYPT_PWD, $API_KEY_ENCRYPT_LEN);

		$col1 = ', APIKey';
		$colVal1 = ", '$apiKey'";
		$colVal2 = ", APIKey = '$apiKey'";
	}

	$apiType = check_input($_POST['apiType'], $objDBCD14->dbh);
	$apiTitle = check_input($_POST['txtTitle'], $objDBCD14->dbh);
	$url = check_input($_POST['txtURL'], $objDBCD14->dbh);
	$username = check_input($_POST['txtUsername'], $objDBCD14->dbh);
	$active = check_input($_POST['rdAction'], $objDBCD14->dbh);

	$row = $objDBCD14->queryUniqueObject("SELECT COUNT(APIId) AS APIExists FROM tbl_gf_api WHERE CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."'");
	if ($row->APIExists == '0')
	{
		// API does not exist, then create a new one.
		$objDBCD14->execute("INSERT INTO tbl_gf_api (CustomerId, APIType, APITitle, APIURL, APIUsername, Active $col1) 
			VALUES ('".$_SESSION['GSM_FUS_ECustomerId']."', '$apiType', '$apiTitle', '$url', '$username', '$active' $colVal1)");
		$message = 'API has been added successfully!';
	}
	else
	{
		// API exists, then update it.
		$objDBCD14->execute("UPDATE tbl_gf_api SET APIType = '$apiType', APITitle = '$apiTitle', APIURL = '$url', APIUsername = '$username', Active = '$active' $colVal2 WHERE CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."'");
		$message = 'API has been updated successfully!';
	}
}
$row = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_api WHERE CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."'");
if (isset($row->APIId) && $row->APIId != '')
{
	$apiType = $row->APIType;
	$apiTitle = stripslashes($row->APITitle);
	$url = $row->APIURL;
	$username = $row->APIUsername;
	$apiKey = $row->APIKey;
	$active = $row->Active;
	$apiId = $row->APIId;
	$showBtns = '1';
}
include "template$THEME/api.php";
include 'clientfooter.php';
?>
<script language="javascript" src="include/js/modules/api.js?v=<?=rand_string(5);?>"></script>