<?

require('include/php/startsession.php');
include 'header_includes.php';
include('include/php/checkshopexpiry.php');
include 'shop-header.php';
$INV_LOGO = '';
$validTransaction = false;
$amountPaid = 0;
$id = isset($_REQUEST['id']) ? $purifier->purify(check_input($_REQUEST['id'], $objDBCD14->dbh)) : '0';
$type = isset($_REQUEST['type']) ? 1 : '0';
$csrfTkn = isset($_POST['csrfToken']) ? check_input($_POST['csrfToken'], $objDBCD14->dbh) : '';

$pckgDetailsCustomer = '';
$cucstomerId = $_SESSION['GSM_FUS_ECustomerId'];

$rowSettings = $objDBCD14->queryUniqueObject("SELECT Company, ToEmail FROM tbl_gf_email_settings");	
 
$orderPckgs = $objDBCD14->query("SELECT * FROM tbl_gf_store_home_packages ORDER BY Id ASC");

$queryCustomerPckg = "SELECT pckl.*, pckhm.Name FROM tbl_gf_home_packages_purchase as pckl JOIN tbl_gf_store_home_packages as pckhm ON pckl.PckgId = pckhm.Id WHERE pckl.CustId = '$cucstomerId' ORDER BY pckl.Id DESC ";

$rowCustomerPckg = $objDBCD14->queryUniqueObject($queryCustomerPckg);
if(isset($rowCustomerPckg->Id)){
	$pckgDetailsCustomer = '<div class="alert alert-success" style=" padding: 10px; font-weight: 500; font-size: 22px; text-align: center; ">Your current advertisement is <strong>'.$rowCustomerPckg->Name.'</strong>, and will expire on <strong>'.date('d M Y',strtotime($rowCustomerPckg->EndDate)).'</strong></div>';
}

$message = '';

include "template$THEME/store-publish-pckg.php";
include 'clientfooter.php';
?>
