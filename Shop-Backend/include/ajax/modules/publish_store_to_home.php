<?php
//require('../../../switchlanguage.php');
include("../../php/db_c_n_f_g.php");
include("../../php/cd14db.class.php");
$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
include("../../php/functions.php");

require('../../php/startsession.php');

$msg = '';

if( isset( $_SERVER['HTTP_X_REQUESTED_WITH'] ) && ( $_SERVER['HTTP_X_REQUESTED_WITH'] == 'XMLHttpRequest' ) )
{
	$custId = check_input($_POST['id'], $objDBCD14->dbh);
	
	if (isset($custId))
	{
		$customerDetails = $objDBCD14->queryUniqueObject("SELECT CustomerId AS Id, CONCAT(FirstName,' ',LastName) AS Value, ShowStoreHome FROM tbl_gf_customers WHERE CustomerId = " . $custId);
		
		$status = 1;
		if($customerDetails->ShowStoreHome == 1){
			$status = 0;
		}
		$objDBCD14->execute("UPDATE tbl_gf_customers SET ShowStoreHome = '$status'  WHERE CustomerId = '$custId'");
			
	}
	$objDBCD14->close();
	echo $msg;
}
else
{
    echo 'Direct access not allowed.';
} 
?>