<?
include_once('../include/php/config.php');
include_once('../'.$BACKEND_FOLDER."include/php/config.php");
include_once('../'.$BACKEND_FOLDER."include/php/db_c_n_f_g.php");
include_once('../'.$BACKEND_FOLDER."include/php/cd14db.class.php");
$objDB = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
include_once('../'.$BACKEND_FOLDER.'include/php/functions.php');

/*
require_once $HTML_PURIFIER_TYPE == '0' ? 'include/php/htmlpurifier/library/HTMLPurifier.auto.php' : 'include/php/htmlpurifier_STANDALONE/HTMLPurifier.standalone.php';

$purifier = new	HTMLPurifier(); 
*/
$currDtTm = setDtTmWRTYourCountry($objDB);
$strUpdate = '';

$rsStngs = $objDB->queryUniqueObject('SELECT EncKeyPwd, EncKeyLen FROM tbl_gf_email_settings WHERE Id = 1');
$API_KEY_ENCRYPT_PWD = $rsStngs->EncKeyPwd;
$API_KEY_ENCRYPT_LEN = $rsStngs->EncKeyLen;

$rs = $objDB->query("SELECT A.Id, OrderAPIType AS APIType, ItemAPIId AS APIId, OrderAPIKey AS APIKey, 
		OrderAPIURL, OrderAPIUserName AS APIUserName, ItemAPIServiceId AS APIServiceId, B.CustomerId, ServiceId, 
		B.Id AS StoreOrderId FROM tbl_gf_store_order_items A, tbl_gf_store_orders B, tbl_gf_customers C,
		tbl_gf_api D, tbl_gf_order_payments	E WHERE B.CustomerId = C.CustomerId AND A.OrderId = B.Id 
		AND B.InvoiceId = E.OrderPaymentId AND A.ItemAPIId = D.APIId AND E.PaymentStatus = '2' AND ItemAPIId > 0
		AND OrderAPIURL <> '' AND Status = '1' AND HiddenStatus = '0' ORDER BY Id LIMIT 0, 15");
//set_include_path(dirname(__FILE__));
while($row = $objDB->fetchNextObject($rs))
{
	if(isset($row->Id) && $row->Id > 0)
	{
		$objDB->execute("UPDATE tbl_gf_store_order_items SET HiddenStatus = '1' WHERE Id = '".$row->Id."'");
		$apiError = $orderIdFromServer = '';
		$msgFromServer = $strUpdate = $codeVal = $CODE = '';
		$ifCodeSentToServer = $REJECTED = 0;
		unset($para); 
		$para = array();

		$MY_API_KEY = decryptAPIKey($row->APIKey, $API_KEY_ENCRYPT_PWD, $API_KEY_ENCRYPT_LEN);

		if($row->APIType == '1') // DHRU FUSION
		{
			include 'srvrorder_dhru.php';
		}
		
		if(trim($orderIdFromServer != '') && $ifCodeSentToServer == '1')
		{
			$strUpdate .= ", Status = '4', HiddenStatus = '0', 
			OrderIdFromServer = '".check_input($orderIdFromServer, $objDB->dbh)."'";
			$objDB->execute("UPDATE tbl_gf_store_orders SET OrderStatusId='4' WHERE Id='".$row->StoreOrderId."'");
		}

		$objDB->execute("UPDATE tbl_gf_store_order_items SET CodeSentToOtherServer = '$ifCodeSentToServer', 
				MessageFromServer = '".check_input($msgFromServer, $objDB->dbh)."' $strUpdate 
				WHERE Id = '".$row->Id."'");
	}
}
$objDB->close();
?>