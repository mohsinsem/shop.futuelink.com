<?php
require('../../php/startsession.php');
require('../../../switchlanguage.php');
include("../../php/db_c_n_f_g.php");
include("../../php/cd14db.class.php");
$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
include("../../php/functions.php");
$purpose = $_REQUEST['purpose'];

if($purpose == 'save')
{
	$maintainance = check_input($_POST['maintainance'], $objDBCD14->dbh);
	$msg = ($maintainance == 1 ? 'Maintainance Mode On' : 'Maintainance Mode Off');
	
	$query1 = "	UPDATE tbl_gf_email_settings SET MaintainanceMode = '$maintainance' WHERE Id = '1'";
	$objDBCD14->execute($query1);	
	
}
$objDBCD14->close();
echo $msg;
?>