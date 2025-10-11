<?
include_once('../include/php/config.php');
include_once('../'.$BACKEND_FOLDER."include/php/config.php");
include_once('../'.$BACKEND_FOLDER."include/php/db_c_n_f_g.php");
include_once('../'.$BACKEND_FOLDER."include/php/cd14db.class.php");
$objDB = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
include_once('../'.$BACKEND_FOLDER.'include/php/functions.php');

$strUpdate = '';
$BASE_URL = 'https://'.$_SERVER['HTTP_HOST'].'/';
$rsStngs = $objDB->queryUniqueObject('SELECT EncKeyPwd, EncKeyLen FROM tbl_gf_email_settings WHERE Id = 1');
$API_KEY_ENCRYPT_PWD = $rsStngs->EncKeyPwd;
$API_KEY_ENCRYPT_LEN = $rsStngs->EncKeyLen;

$rs = $objDB->query("SELECT A.Id, OrderIdFromServer, OrderAPIType AS APIType, ItemAPIId AS APIId, 
		OrderAPIKey AS APIKey, OrderAPIURL, OrderAPIUserName AS APIUserName, ItemAPIServiceId AS APIServiceId, 
		B.CustomerId, ServiceId, B.Id AS StoreOrderId, C.UserName AS Email, ServiceTitle, 
		CONCAT(C.FirstName, ' ', C.LastName) AS CustomerName, Pic 
		FROM tbl_gf_store_order_items A, tbl_gf_store_orders B, tbl_gf_customers C, tbl_gf_api D,
		tbl_gf_store_services E 
		WHERE B.CustomerId = C.CustomerId AND A.OrderId = B.Id AND A.ItemAPIId = D.APIId 
		AND A.ServiceId = E.Id AND ItemAPIId > 0 
		AND OrderAPIURL <> '' AND OrderIdFromServer <> '' AND OrderIdFromServer <> '0' AND A.Status = '4' 
		ORDER BY Id LIMIT 0, 15");

while($row = $objDB->fetchNextObject($rs))
{
	$image = '';
	$orderDt = setDtTmWRTYourCountry($objDB);
	if($row->Pic != '')
	{
		$image = 'uplds1/'.$row->Pic;		
	}
	if(isset($row->Id) && $row->Id > 0)
	{
		$objDB->execute("UPDATE tbl_gf_store_order_items SET HiddenStatus = '2' WHERE Id = '".$row->Id."'");

		$MY_API_KEY = decryptAPIKey($row->APIKey, $API_KEY_ENCRYPT_PWD, $API_KEY_ENCRYPT_LEN);

		if($row->APIType == '1') // DHRU FUSION
		{
			include 'getsrvrorder_dhru.php';
		}
	}
}
$objDB->close();
?>