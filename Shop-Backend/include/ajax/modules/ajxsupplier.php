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
	$id = check_input($_POST['id'], $objDBCD14->dbh);
	$phone = check_input($_POST['phone'], $objDBCD14->dbh);
	$fName = check_input($_POST['fName'], $objDBCD14->dbh);
	$lName = check_input($_POST['lName'], $objDBCD14->dbh);
	$countryId = check_input($_POST['countryId'], $objDBCD14->dbh);
	$email = check_input($_POST['email'], $objDBCD14->dbh);
	$currencyId = check_input($_POST['currencyId'], $objDBCD14->dbh);
	if($_POST['pass'] != '')
		$pwd = encryptThe_String(check_input($_POST['pass'], $objDBCD14->dbh));
	$uName = check_input($_POST['uName'], $objDBCD14->dbh);
	$disable = check_input($_POST['disable'], $objDBCD14->dbh);
	$imeiServices = check_input($_POST['imeiServices'], $objDBCD14->dbh);
	$fileServices = check_input($_POST['fileServices'], $objDBCD14->dbh);
	$serverServices = check_input($_POST['serverServices'], $objDBCD14->dbh);
	$address = check_input($_POST['address'], $objDBCD14->dbh);
	$skype = check_input($_POST['skype'], $objDBCD14->dbh);
	$sonork = check_input($_POST['sonork'], $objDBCD14->dbh);

	$msg = '';	
	$query = "SELECT Count(SupplierId) AS TotalRecs FROM tbl_gf_suppliers WHERE UserName = '$uName'";
	if($id > 0)
		$query .= " AND SupplierId <> '$id'";
	$row = $objDBCD14->queryUniqueObject($query);
	if ($row->TotalRecs > 0)
	{
		$msg = "Username '<b>".$uName."</b>' $BE_GNRL_10~0"; 
	}
	else
	{
		if($id == 0)
		{
			$dtTm = setDtTmWRTYourCountry($objDBCD14);
			$objDBCD14->execute("INSERT INTO tbl_gf_suppliers (FirstName, LastName, UserName, SupplierPassword, CountryId, Phone, DisableSupplier, IMEIServices, 
			CurrencyId,	FileServices, ServerServices, Address, SupplierEmail, SupplierDtTm, Skype, Sonork) VALUES ('$fName', '$lName', '$uName', '$pwd', $countryId, '$phone', 
			'$disable', '$imeiServices', '$currencyId', '$fileServices', '$serverServices', '$address', '$email', '$dtTm', '$skype', '$sonork')");
			$msg =  "$BE_GNRL_11~1";

			$arr = getEmailDetails($objDBCD14);
			$emailMsg = '<p>Following are the login details of your supplier account.</p>
			<p>Username: <b>'.$uName.'</b></p>
			<p>Password: <b>'.$pwd.'</b></p>
			<p>To manage your profile details, please sign in to your '.$arr[2].' account at <a href="http://'.$arr[3].'/supplier.php" target="_blank">http://'.$arr[3].'/supplier.php</a></p>';
			sendGeneralEmail($email, $arr[0], $arr[1], $fName.' '.$lName, 'Supplier Account at '.$arr[2], 'Thank you for opening a supplier account with '.$arr[2], $emailMsg, $objDBCD14);
		}
		else
		{
			$qry = '';
			if($pwd != '')
				$qry = ", SupplierPassword = '$pwd'";
			$objDBCD14->execute("UPDATE tbl_gf_suppliers SET FirstName = '$fName', LastName = '$lName', Phone = '$phone' $qry, UserName = '$uName', DisableSupplier = $disable, 
						IMEIServices = $imeiServices, ServerServices = $serverServices, CountryId = $countryId, FileServices = $fileServices, CurrencyId = '$currencyId', 
						Address = '$address', SupplierEmail = '$email', Skype = '$skype', Sonork = '$sonork' WHERE SupplierId = '$id'");
			$msg =  "$BE_GNRL_11~0";
		}
	}
}	
if($purpose == 'account')
{
	$id = check_input($_POST['id'], $objDBCD14->dbh);
	$newCredits = isset($_POST['amount']) ? check_input($_POST['amount'], $objDBCD14->dbh) : 0;
	$pStatusId = check_input($_POST['pStatusId'], $objDBCD14->dbh);
	$pMethodId = check_input($_POST['pMethodId'], $objDBCD14->dbh);
	$transactionId = check_input($_POST['transactionId'], $objDBCD14->dbh);
	$notes = check_input($_POST['notes'], $objDBCD14->dbh);
	$curr = check_input($_POST['curr'], $objDBCD14->dbh);

	$credits = 0;
	$row = $objDBCD14->queryUniqueObject("SELECT Credits FROM tbl_gf_suppliers WHERE SupplierId = '$id'");
	if (isset($row->Credits) && $row->Credits != '')
		$credits = $row->Credits;
	if(is_numeric($newCredits))
	{
		$credits -= $newCredits;
		if(is_numeric($credits))
		{
			$objDBCD14->execute("UPDATE tbl_gf_suppliers SET Credits = '$credits' WHERE SupplierId = '$id'");
			$currDtTm = setDtTmWRTYourCountry($objDBCD14);
			
			$ip = $_SERVER['REMOTE_ADDR'];
			$objDBCD14->execute("INSERT INTO tbl_gf_supplier_payout_history SET SupplierId = '$id', Credits = '$newCredits', Description = 'Payout by Admin',  
			HistoryDtTm = '$currDtTm', CreditsLeft = '$credits', Comments = '$notes', TransactionId = '$transactionId', PaymentStatusId = '$pStatusId', 
			Currency = '$curr', PaymentMethodId = '$pMethodId', IP = '$ip'");
			$msg =  "$BE_GNRL_11";
		}
	}
}	
else if($purpose == 'srvcs')
{
	$sc = isset($_POST['sc']) ? check_input($_POST['sc'], $objDBCD14->dbh) : 0;
	$id = isset($_POST['id']) ? check_input($_POST['id'], $objDBCD14->dbh) : 0;
	$services = isset($_POST['services']) ? check_input($_POST['services'], $objDBCD14->dbh) : 0;
	switch($sc)
	{
		case '0':
			$col = 'IMEIServices';
			break;
		case '1':
			$col = 'FileServices';
			break;
		case '2':
			$col = 'ServerServices';
			break;
	}
	$objDBCD14->execute("UPDATE tbl_gf_suppliers SET $col = '$services' WHERE SupplierId = '$id'");
	if($services == '0')
		$objDBCD14->execute("DELETE FROM tbl_gf_supplier_packages WHERE SupplierId = '$id' AND ServiceType = '$sc'");
	$msg =  "$BE_GNRL_11~$services";
}	
/*
else if($purpose == 'filesrvcs')
{
	$id = check_input($_POST['id'], $objDBCD14->dbh);
	$fileServices = check_input($_POST['fileServices'], $objDBCD14->dbh);
	$objDBCD14->execute("UPDATE tbl_gf_suppliers SET FileServices = $fileServices WHERE SupplierId = '$id'");
	if($fileServices == '0')
		$objDBCD14->execute("DELETE FROM tbl_gf_supplier_packages WHERE SupplierId = '$id' AND ServiceType = 1");
	$msg =  "$BE_GNRL_11~$fileServices";
}	
else if($purpose == 'serversrvcs')
{
	$id = check_input($_POST['id'], $objDBCD14->dbh);
	$serverServices = check_input($_POST['serverServices'], $objDBCD14->dbh);
	$objDBCD14->execute("UPDATE tbl_gf_suppliers SET ServerServices = $serverServices WHERE SupplierId = '$id'");
	if($serverServices == '0')
		$objDBCD14->execute("DELETE FROM tbl_gf_supplier_packages WHERE SupplierId = '$id' AND ServiceType = 2");
	$msg =  "$BE_GNRL_11~$serverServices";
}	*/
$objDBCD14->close();
echo $msg;
?>