<?
/* ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);
 */
//error_reporting(0);

ini_set('memory_limit', '1024M');

include('include/php/config.php');

include($BACKEND_FOLDER.'include/php/config.php');
include($BACKEND_FOLDER."include/php/crypt.php");

include($BACKEND_FOLDER.'include/php/functions.php');

@set_time_limit(0);
include($BACKEND_FOLDER."include/php/db_c_n_f_g.php");
include($BACKEND_FOLDER."include/php/cd14db.class.php");
$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);

runEmails($objDBCD14);


$return = '';
//$objDBCD14->close();
/* backup the db OR just a table */
function runEmails($objDBCD14, $tables = '*')
{
	$html = '';
	$sendDetails = false;
	
	// For Invoices which are paid (credits update) more then 1 time
	$rs = $objDBCD14->queryUniqueObject("SELECT COUNT(*) as InvCount, GROUP_CONCAT(OrderPaymentId) as Ids FROM tbl_gf_order_payments WHERE PaymentStatus = 2 AND AddInvoiceCount > 1 AND DATE(DATE(PaymentDtTm)) = CURDATE()");
		
	if($rs->InvCount > 0){
		$sendDetails = true;
		$html .= '<p style="background:#e26b6b; margin-bottom:0px; margin-left:0px; margin-right:0px; margin-top:0px; padding:15px; color: #fff; "> Multiple Times Invoices added in System please verify manually ' . $rs->Ids . '<p>';
	}	
	
	// For Invoices which are of other webs but invoice paid, but credits not update in our system nor update to other webs
	$rs1 = $objDBCD14->queryUniqueObject("SELECT COUNT(*) as InvCount, GROUP_CONCAT(OrderPaymentId) as Ids FROM tbl_gf_order_payments WHERE PaymentStatus = 2 AND OtherWebsFuncReach = 0 AND UnlockInvoiceId > 0 AND DATE(DATE(PaymentDtTm)) = CURDATE()");
		
	if($rs1->InvCount > 0){
		$sendDetails = true;
		$html .= '<p style="background:#e26b6b; margin-bottom:0px; margin-left:0px; margin-right:0px; margin-top:0px; padding:15px; color: #fff; "> Customer Credits for other webs, Invoices not updated in System please verify manually ' . $rs1->Ids . '<p>';
	}	
	
	if($sendDetails == true){
		
		$RowSettings = $objDBCD14->queryUniqueObject("SELECT ToEmail FROM tbl_gf_email_settings WHERE Id = 1");
		$arr = getEmailDetails($objDBCD14);
		sendGeneralEmail($RowSettings->ToEmail, $arr[0], $arr[1], 'Admin', 'Valgur Invoices Report '.$arr[2], '', $html, $objDBCD14);
		
	}
	
}

?>