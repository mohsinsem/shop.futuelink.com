<?php
require('../../php/startsession.php');
if( isset( $_SERVER['HTTP_X_REQUESTED_WITH'] ) && ( $_SERVER['HTTP_X_REQUESTED_WITH'] == 'XMLHttpRequest' ) )
{
	require('../../../switchlanguage.php');
	include("../../php/db_c_n_f_g.php");
	include("../../php/cd14db.class.php");
	$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
	include("../../php/functions.php");
	
	$firstDueDate = check_input($_POST['firstDueDate'], $objDBCD14->dbh);
	$secondDueDate = check_input($_POST['secondDueDate'], $objDBCD14->dbh);
	$thirdDueDate = check_input($_POST['thirdDueDate'], $objDBCD14->dbh);
	$cancelAfterDue = check_input($_POST['cancelAfterDue'], $objDBCD14->dbh);
	$deleteAfterDue = check_input($_POST['deleteAfterDue'], $objDBCD14->dbh);
	$sendAdminEmail = check_input($_POST['sendAdminEmail'], $objDBCD14->dbh);
	$sendMerchantEmail = check_input($_POST['sendMerchantEmail'], $objDBCD14->dbh);

	$objDBCD14->execute("UPDATE tbl_gf_email_settings SET FirstDueDate = '$firstDueDate', SecondDueDate = '$secondDueDate', ThirdDueDate = '$thirdDueDate', CancelAfterDue = '$cancelAfterDue', DeleteAfterDue = '$deleteAfterDue', SendAdminEmail = '$sendAdminEmail', SendMerchantEmail = '$sendMerchantEmail' WHERE Id = '1'");

	$msg =  "$BE_GNRL_11!~0";
	$objDBCD14->close();
	echo $msg;
}
else
{
    echo 'Direct access not allowed.';
} 
?>