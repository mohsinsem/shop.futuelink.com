<?php
require('../../php/startsession.php');
require('../../php/config.php');
include("../../../".$BACKEND_FOLDER."include/php/db_c_n_f_g.php");
include("../../../".$BACKEND_FOLDER."include/php/cd14db.class.php");
$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
include("../../../".$BACKEND_FOLDER."include/php/config.php");
include("../../../".$BACKEND_FOLDER."include/php/functions.php");
require_once $HTML_PURIFIER_TYPE == '0' ? '../../php/htmlpurifier/library/HTMLPurifier.auto.php' : '../../php/htmlpurifier_STANDALONE/HTMLPurifier.standalone.php';
$purifier = new	HTMLPurifier(); 
$purpose = $_POST['purpose'];
if ($purpose == 'newsltr')
{
	$email = isset($_POST['email']) ? $purifier->purify(check_input($_POST['email'], $objDBCD14->dbh)) : '';
	$type = isset($_POST['type']) ? $purifier->purify(check_input($_POST['type'], $objDBCD14->dbh)) : '0';
	if($email != '')
	{
		$row = $objDBCD14->queryUniqueObject("SELECT Count(Id) AS TotalRecs FROM tbl_gf_subscriptions WHERE Email = '$email' AND EmailType = '$type'");
		if ($row->TotalRecs > 0)
		{
			$msg = "<b>$email</b> already exists, please select a different E-mail Address!~0";
		}
		else
		{
			$objDBCD14->execute("INSERT INTO tbl_gf_subscriptions (Email, EmailType) VALUES ('$email', '$type')");
			$msg = "Thank you! You've been added to our email list.!~1";
		}
	}
	else
	{
		$msg = "Invalid E-mail Address!~0";
	}
}
$objDBCD14->close();
echo $msg;
?>