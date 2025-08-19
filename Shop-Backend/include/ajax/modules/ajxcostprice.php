<?php
include("../../php/config.php");
include("../../php/db_c_n_f_g.php");
include("../../php/cd14db.class.php");
$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
include("../../php/functions.php");
$purpose = $_POST['purpose'];
@set_time_limit(0);
$costPrice = 0;
$rsStngs = $objDBCD14->queryUniqueObject('SELECT EncKeyPwd, EncKeyLen FROM tbl_gf_email_settings WHERE Id = 1');
$API_KEY_ENCRYPT_PWD = $rsStngs->EncKeyPwd;
$API_KEY_ENCRYPT_LEN = $rsStngs->EncKeyLen;
if ($purpose == 'getCP')
{
	$apiId = isset($_POST['apiId']) ? check_input($_POST['apiId'], $objDBCD14->dbh) : 0;
	$srvcId = isset($_POST['srvcId']) ? check_input($_POST['srvcId'], $objDBCD14->dbh) : 0;
	$packageId = isset($_POST['packageId']) ? check_input($_POST['packageId'], $objDBCD14->dbh) : 0;
	$serviceType = isset($_POST['serviceType']) ? check_input($_POST['serviceType'], $objDBCD14->dbh) : 0;
	$costPrice = getServiceCostPrice($apiId, $srvcId, $objDBCD14, $API_KEY_ENCRYPT_PWD, $API_KEY_ENCRYPT_LEN, $packageId, $serviceType);
}
else if ($purpose == 'getCPs')
{
	$apiId = isset($_POST['apiId']) ? check_input($_POST['apiId'], $objDBCD14->dbh) : 0;
	$syncAll = isset($_POST['syncAll']) ? check_input($_POST['syncAll'], $objDBCD14->dbh) : 0;
	$reqIds = isset($_POST['reqIds']) ? check_input($_POST['reqIds'], $objDBCD14->dbh) : 0;
	$sc = isset($_POST['sc']) ? check_input($_POST['sc'], $objDBCD14->dbh) : 0;
	$arr = explode(',', $reqIds);
	$tbl = 'tbl_gf_packages';
	$col = 'PackageId';
	if ($sc == '1')
	{
		$tbl = 'tbl_gf_log_packages';
		$col = 'LogPackageId';
	}
	if(is_array($arr))
	{
		foreach($arr as $key => $value)
		{
			$arrVal = explode('|', $value);
			if($arrVal[0] > 0 && $arrVal[1] > 0)
			{
				if($syncAll == '1')
				{
					$costPrice = getServiceCostPrice($apiId, $arrVal[1], $objDBCD14, $API_KEY_ENCRYPT_PWD, $API_KEY_ENCRYPT_LEN, $arrVal[0], $serviceType);
				}
				else
				{
					if($arrVal[2] == '1')
						$costPrice = getServiceCostPrice($apiId, $arrVal[1], $objDBCD14, $API_KEY_ENCRYPT_PWD, $API_KEY_ENCRYPT_LEN, $arrVal[0], $serviceType);
				}
				if($costPrice > 0)
				{
					$objDBCD14->query("UPDATE $tbl SET CostPriceFromAPI = '1', CostPrice = '$costPrice' WHERE $col = '".$arrVal[0]."'");
				}
			}
		}
	}
	$costPrice = '1';
}
function getServiceCostPrice($apiId, $srvcId, $objDBCD14, $API_KEY_ENCRYPT_PWD, $API_KEY_ENCRYPT_LEN, $packageId, $serviceType = 0)
{
	$costPrice = '';
	$row = $objDBCD14->queryUniqueObject("SELECT APITitle, APIKey, ServerURL, AccountId, ServiceId, APIType FROM tbl_gf_api WHERE APIId = '$apiId'");
	if (isset($row->APITitle) && $row->APITitle != '')
	{
		$apiTitle = stripslashes($row->APITitle);
		$apiKey = decryptAPIKey($row->APIKey, $API_KEY_ENCRYPT_PWD, $API_KEY_ENCRYPT_LEN);
		$url = $row->ServerURL;
		$accountId = $row->AccountId;
		$apiType = $row->APIType;
	}
	if($apiType == '0')
	{
		switch($apiId)
		{
			case '224':
				require_once('../../../apis/unlockcodesource.com/ucs.php');
				$ucs = new UCS();
				$ucs->setApikey($apiKey);
				$arrTools = $ucs->getTools();
				if (isset($arrTools[0]['toolId']) && $arrTools[0]['toolId'] != '')
				{
					$totalTools = count($arrTools);
					for($count = 1; $count <= $totalTools; $count++)
					{
						if(isset($arrTools[$count]['toolId']) && $arrTools[$count]['toolId'] == $srvcId)
						{
							$costPrice = $arrTools[$count]['price'];
							break;
						}
					}
				}
				break;
			case '204':
				require_once('../../../apis/unlockbase/API.php');
				$XML = UnlockBase::CallAPI($apiKey, $url, 'GetTools');
				if (is_string($XML))
				{
					$Data = UnlockBase::ParseXML($XML);
					if (is_array($Data))
					{
						if (!isset($Data['Error']))
						{
							foreach ($Data['Group'] as $Group)
							{
								foreach ($Group['Tool'] as $Tool)
								{
									if(isset($Tool['ID']) && $Tool['ID'] == $srvcId)
									{
										$costPrice = $Tool['Credits'];
										break;
									}
								}
							}
						}
					}
				}
				break;
			case '210':
				include 'sync_gsmunlockusa.com.php';
				break;
		}
	}
	if($apiType == '1' || $apiType == '2' || $apiType == '7')
	{
		require_once('../../../../apis/fusionclientapi/dhrufusionapi.class.php');
		$api = new DhruFusion();
		$para['ID'] = $srvcId;
		$arrResponse = $api->action('getimeiservicedetails', $apiKey, $accountId, $url, $para);
		if(isset($arrResponse['SUCCESS']['0']['LIST']['credit']) && isset($arrResponse['SUCCESS']['0']['LIST']['discount']))
		{
			$costPrice = $arrResponse['SUCCESS']['0']['LIST']['credit'] - $arrResponse['SUCCESS']['0']['LIST']['discount'];
		}
		else if(isset($arrResponse['SUCCESS']['0']['LIST']['credit']) && !isset($arrResponse['SUCCESS']['0']['LIST']['discount']))
		{
			$costPrice = $arrResponse['SUCCESS']['0']['LIST']['credit'];
		}
	}
	else if($apiType == '4' || $apiType == '6')
	{
		require_once('../../../../apis/gsmfusionapi/api/gsmfusion_api.php');
		$objGSMFUSIONAPI = new GSMFUSIONAPI();
		if($serviceType == '0')
			$objGSMFUSIONAPI->doAction('imeiservices', $apiKey, $url, $accountId, array());
		else if($serviceType == '1')
			$objGSMFUSIONAPI->doAction('fileservices', $apiKey, $url, $accountId, array());
		else if($serviceType == '2')
			$objGSMFUSIONAPI->doAction('serverservices', $apiKey, $url, $accountId, array());
		$objGSMFUSIONAPI->XmlToArray($objGSMFUSIONAPI->getResult());
		$arrayData = $objGSMFUSIONAPI->createArray();
		if(isset($arrayData['error']) && sizeof($arrayData['error']) > 0)
		{
			//$msg = '<b>'.$arrayData['error'][0].'</b>';
		}
		else
		{
			$RESPONSE_ARR = array();
			if(isset($arrayData['Packages']['Package']) && sizeof($arrayData['Packages']['Package']) > 0)
				$RESPONSE_ARR = $arrayData['Packages']['Package'];
			$total = count($RESPONSE_ARR);
			for($count = 0; $count < $total; $count++)
			{
				if(isset($RESPONSE_ARR[$count]['PackageId']) && $RESPONSE_ARR[$count]['PackageId'] == $srvcId)
				{
					$costPrice = $RESPONSE_ARR[$count]['PackagePrice'];
					break;
				}
			}
		}
	}
	else if($apiType == '5')
	{
		require_once('../../../apis/nakshsoft/naksh_api.php');
		$objAPI = new NAKSHAPI();
		$objAPI->doAction('imeiservices', $apiKey, $url, $accountId, array());
		$objAPI->XmlToArray($objAPI->getResult());
		$arrayData = $objAPI->createArray();
		if(isset($arrayData['error']) && sizeof($arrayData['error']) > 0)
		{
			//$msg = '<b>'.$arrayData['error'][0].'</b>';
		}
		else
		{
			$RESPONSE_ARR = array();
			if(isset($arrayData['Packages']['Package']) && sizeof($arrayData['Packages']['Package']) > 0)
				$RESPONSE_ARR = $arrayData['Packages']['Package'];
			$total = count($RESPONSE_ARR);
			for($count = 0; $count < $total; $count++)
			{
				if(isset($RESPONSE_ARR[$count]['PackageId']) && $RESPONSE_ARR[$count]['PackageId'] == $srvcId)
				{
					$costPrice = $RESPONSE_ARR[$count]['PackagePrice'];
					break;
				}
			}
		}
	}
	if($costPrice == '') // API SERVICE NOT FOUND
	{
		$tbl = 'tbl_gf_packages';
		$col = 'PackageId';
		$tCol = 'PackageTitle';
		$sType = 'IMEI ';
		if ($serviceType == '1')
			$sType = 'File ';
		else if ($serviceType == '2')
		{
			$tbl = 'tbl_gf_log_packages';
			$col = 'LogPackageId';
			$tCol = 'LogPackageTitle';
			$sType = 'Server ';
		}
		$objDBCD14->query("UPDATE $tbl SET APIId = '0', ExternalNetworkId = '' WHERE $col = '$packageId'");
		$rwP = $objDBCD14->queryUniqueObject("SELECT $tCol FROM $tbl WHERE $col = '$packageId'");
		$pckTitle = stripslashes($rwP->$tCol);
		apiDisconnectionEmail($pckTitle, $apiTitle, $sType, $objDBCD14);
	}
	return $costPrice;
}
$objDBCD14->close();
echo $costPrice;
?>