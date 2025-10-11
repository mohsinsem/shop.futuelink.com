<?
include_once ('dhrufusionapi.class.php');

$para['ID'] = $row->OrderIdFromServer; // got REFERENCEID from placeimeiorder

$api = new DhruFusion();

$FU_CODES = $api->action('getimeiorder', $row->APIUserName, $MY_API_KEY, $row->OrderAPIURL, $para);

echo '<PRE>';
print_r($FU_CODES);
echo '</PRE>';

$returnarr = array();
$itemStatus = '1';

if(isset($FU_CODES['SUCCESS']))
{
	if(is_array($FU_CODES['SUCCESS'][0]))
	{
		if(isset($FU_CODES['SUCCESS'][0]['STATUS']))
			$returnarr['order_status'] = $FU_CODES['SUCCESS'][0]['STATUS'];
		if(isset($FU_CODES['SUCCESS'][0]['STATUS']))
			$returnarr['unlockdata'] = addslashes($FU_CODES['SUCCESS'][0]['CODE']);
	}
}

if(isset($returnarr['order_status']) && $returnarr['order_status'] != '')
{
	if($returnarr['order_status'] == '4' || $returnarr['order_status'] == '3') //Completed or Rejected
	{
		$rowFields = $objDB->query("SELECT MetaKey, MetaValue FROM tbl_gf_store_order_fields WHERE OrderServiceId = '".$row->Id."' ORDER BY Id");
		$countFields = $objDB->numRows($rowFields);
		$fields = '-';
		if($countFields > 0){
			$fields = '';
			while($rowField = $objDB->fetchNextObject($rowFields)){
				$fields.= ''.str_replace('_',' ',ucfirst($rowField->MetaKey)) . ': ' .$rowField->MetaValue. PHP_EOL;				
			}
		}

		if($returnarr['order_status'] == '4') //Completed
		{
			$itemStatus = '2';

			acceptedStoreServiceOrder($row->Email, $row->CustomerName, $row->ServiceTitle, $orderDt, $objDB, $fields, $row->StoreOrderId, $image, $BASE_URL, $row->Id);

		}
		else if($returnarr['order_status'] == '3') //Rejected
		{
			$itemStatus = '3';
			RejectedStoreServicesOrders($row->Email, $row->CustomerName, $row->ServiceTitle, $orderDt, $objDB, $fields, $row->StoreOrderId, $image, $BASE_URL);

		}

		$objDB->execute("UPDATE tbl_gf_store_order_items 
			SET Status = '$itemStatus', HiddenStatus = '0' WHERE Id = '".$row->Id."'");

		$objDB->execute("DELETE FROM tbl_gf_store_order_service_codes WHERE OrderServiceId = '".$row->Id."'");

		$objDB->execute("INSERT INTO tbl_gf_store_order_service_codes SET OrderServiceId = '".$row->Id."', 
		Text = '".check_input(strip_tags($returnarr['unlockdata']), $objDB->dbh)."'");

		$objDB->execute("UPDATE tbl_gf_store_orders SET OrderStatusId = '$itemStatus' WHERE Id = '".$row->StoreOrderId."'");
	}	
}
?>