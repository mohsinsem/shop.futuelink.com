<?
require('../../php/startsession.php');
require('../../php/config.php');
include("../../../".$BACKEND_FOLDER."include/php/db_c_n_f_g.php");
include("../../../".$BACKEND_FOLDER."include/php/cd14db.class.php");
$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
include("../../../".$BACKEND_FOLDER."include/php/config.php");
include("../../../".$BACKEND_FOLDER."include/php/functions.php");
require_once $HTML_PURIFIER_TYPE == '0' ? '../../php/htmlpurifier/library/HTMLPurifier.auto.php' : '../../php/htmlpurifier_STANDALONE/HTMLPurifier.standalone.php';
if($_SERVER['HTTP_HOST'] == 'localhost')
{
    error_reporting(0);
}
$html = $emailMsg = '';	
	
$arr = getEmailDetails($objDBCD14);		
if(isset ($_SESSION['GSM_FUS_ECustomerId']) && $_SESSION['GSM_FUS_ECustomerId'] != '' && $_POST['address'] != '') {
	
	$custId 	= $_SESSION['GSM_FUS_ECustomerId'];
	$address 	= $_POST['address'];
	$lat	 	= $_POST['str_lat'];
	$long 		= $_POST['str_long'];
	
	
	$objDBCD14->execute("UPDATE tbl_gf_customers SET StoreLocation = '$address', StoreLat = '$lat', StoreLon = '$long' WHERE CustomerId = '$custId';");
		
}

?>