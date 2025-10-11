<?
/*
$arrCustomFields = array();
require_once('../apis/dhru/dhrufusionapi.class.php');
$objFusion = new DhruFusion();

if($row->APIServiceId != '')
	$para['ID'] = $row->APIServiceId;

$para['IMEI'] = '211111111111111';

$rsFields = $objDB->query("SELECT MappedAPIField, MetaValue FROM tbl_gf_store_order_fields 
			WHERE OrderServiceId = '".$row->Id."'");

while($rwFld = $objDB->fetchNextObject($rsFields))
{
	$arrCustomFields[$rwFld->MappedAPIField] = stripslashes($rwFld->MetaValue).'1111';
}

echo '<pre>';
print_r($arrCustomFields);
echo '</pre>';

if(is_array($arrCustomFields) && sizeof($arrCustomFields) > 0)
{
	$para['customfield'] = base64_encode(json_encode($arrCustomFields));
}


echo '<pre>';
print_r($para);
echo '</pre>';

$RESPONSE_FU = $objFusion->action('placeimeiorder', $MY_API_KEY, $row->APIUserName, $row->OrderAPIURL, $para);
*/


include_once ('dhrufusionapi.class.php');
/*define("REQUESTFORMAT", "JSON");
define('DHRUFUSION_URL', $row->OrderAPIURL);
define("USERNAME", $row->APIUserName);
define("API_ACCESS_KEY", $MY_API_KEY);*/
$api = new DhruFusion();

$para['ID'] = $row->APIServiceId;
$arrCustomFields = array();

$rsFields = $objDB->query("SELECT MappedAPIField, MetaValue FROM tbl_gf_store_order_fields 
			WHERE OrderServiceId = '".$row->Id."'");

while($rwFld = $objDB->fetchNextObject($rsFields))
{
	$arrCustomFields[$rwFld->MappedAPIField] = stripslashes($rwFld->MetaValue);
	$para['IMEI'] = stripslashes($rwFld->MetaValue);
}

$para['customfield'] = base64_encode(json_encode($arrCustomFields));

$RESPONSE_FU = $api->action('placeimeiorder', $row->APIUserName, $MY_API_KEY, $row->OrderAPIURL, $para);


echo 'Response is <pre>';
print_r($RESPONSE_FU);
echo '</pre>';



if(isset($RESPONSE_FU['ERROR']))
{
	if(is_array($RESPONSE_FU['ERROR'][0]))
	{
		$ifCodeSentToServer = 0;
		$msgFromServer = 'Error while sending request to server!';
		if(isset($RESPONSE_FU['ERROR'][0]['MESSAGE']) && $RESPONSE_FU['ERROR'][0]['MESSAGE'] != '')
			$msgFromServer = strip_tags($RESPONSE_FU['ERROR'][0]['MESSAGE']);
		if(isset($RESPONSE_FU['ERROR'][0]['FULL_DESCRIPTION']))
		{
			if($RESPONSE_FU['ERROR'][0]['FULL_DESCRIPTION'] != '')
				$msgFromServer = strip_tags($RESPONSE_FU['ERROR'][0]['FULL_DESCRIPTION']);
			else if($RESPONSE_FU['ERROR'][0]['FULL_DESCRIPTION'][0] != '' || $RESPONSE_FU['ERROR'][0]['FULL_DESCRIPTION'][1] != '')
			{
				if(isset($RESPONSE_FU['ERROR'][0]['FULL_DESCRIPTION'][0]) && $RESPONSE_FU['ERROR'][0]['FULL_DESCRIPTION'][0] != '')
					$msgFromServer = strip_tags($RESPONSE_FU['ERROR'][0]['FULL_DESCRIPTION'][0]);
				if(isset($RESPONSE_FU['ERROR'][0]['FULL_DESCRIPTION'][1]) && $RESPONSE_FU['ERROR'][0]['FULL_DESCRIPTION'][1] != '')
					$msgFromServer = strip_tags($RESPONSE_FU['ERROR'][0]['FULL_DESCRIPTION'][1]);
			}
		}
		if(isset($RESPONSE_FU['ERROR'][0]['MESSAGE']['error']) && $RESPONSE_FU['ERROR'][0]['MESSAGE']['error'] != '')
			$msgFromServer = strip_tags($RESPONSE_FU['ERROR'][0]['MESSAGE']['error']);
	}
}
else if(isset($RESPONSE_FU['SUCCESS']))
{
	$ifCodeSentToServer = 1;
	if(is_array($RESPONSE_FU['SUCCESS'][0]))
	{
		if(isset($RESPONSE_FU['SUCCESS'][0]['REFERENCEID']))
			$orderIdFromServer = $RESPONSE_FU['SUCCESS'][0]['REFERENCEID'];
	}
}
?>