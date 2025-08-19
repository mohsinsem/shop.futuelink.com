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
	$subject = check_input($_POST['subject'], $objDBCD14->dbh);
	$dId = check_input($_POST['dId'], $objDBCD14->dbh);
	$cId = check_input($_POST['cId'], $objDBCD14->dbh);
	$pId = check_input($_POST['pId'], $objDBCD14->dbh);
	$stId = check_input($_POST['stId'], $objDBCD14->dbh);
	$tcktNo = check_input($_POST['tcktNo'], $objDBCD14->dbh);
	$invNo = check_input($_POST['invNo'], $objDBCD14->dbh);
	$senderEmail = check_input($_POST['senderEmail'], $objDBCD14->dbh);
	$cardNo = check_input($_POST['cardNo'], $objDBCD14->dbh);
	$notes = check_input($_POST['notes'], $objDBCD14->dbh);
	$objDBCD14->execute("UPDATE tbl_gf_tickets SET Subject = '$subject', DepartmentId = '$dId', CategoryId = '$cId', PriorityId = '$pId', StatusId = '$stId', 
			SenderEmail = '$senderEmail', 
			InvoiceNo = '$invNo', 
			CardNo = '$cardNo', 
			Notes = '$notes' WHERE TicketNo = '$tcktNo'");
	$msg = $BE_GNRL_11;
	$objDBCD14->close();
	echo $msg;
}
?>