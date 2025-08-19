<?php
//require('../../../switchlanguage.php');
include("../../php/db_c_n_f_g.php");
include("../../php/cd14db.class.php");
$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
include("../../php/functions.php");

require_once '../../../../vendor/maxmind/vendor/autoload.php';
use MaxMind\MinFraud\ReportTransaction;

$msg = '';
require('../../php/startsession.php');
if( isset( $_SERVER['HTTP_X_REQUESTED_WITH'] ) && ( $_SERVER['HTTP_X_REQUESTED_WITH'] == 'XMLHttpRequest' ) )
{
	$id = check_input($_POST['id'], $objDBCD14->dbh);
	
	if (isset($id))
	{
		if ($_POST['id'] != '0' && $_POST['id'] != '')
		{
			$details = $objDBCD14->queryUniqueObject('SELECT * FROM tbl_gf_schedule_emails_templates WHERE Id = '.$id);
			
			$msg = $details->Description;	
		}
	}
	$objDBCD14->close();
	echo $msg;
}
else
{
    echo 'Direct access not allowed.';
} 
?>