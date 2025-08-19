<?
function fetchCredits($id, $accountId, $apiKey, $apiType, $url, $apiKey2, $apiPwd)
{
	if($apiType == '0')
	{
		if($id == '202') // Blue Unlock
		{
			require_once('../../../apis/blueunlock/api.php');
			$api=new GFM_API();
			$api->sendCommand('GET_CREDITS', $apiKey, $url, array());
			$resultArray = $api->parse2Array($api->getResult());
			$strError = $api->checkError($resultArray['RESULT']);
			if($strError)
			{
				$msg = 'Connection Error: ' . $strError;
			}
			else
			{
				$result = $resultArray['RESULT'];
				$msg = $result['CREDITS'];
			}
		}
		else if($id == '204') //Unlock Base
		{
			require_once('../../../apis/unlockbase/API.php');
			$XML = UnlockBase::CallAPI($apiKey, $url, 'AccountInfo');
			if (is_string($XML))
			{
				$Data = UnlockBase::ParseXML($XML);
				if (is_array($Data))
				{
					if (isset($Data['Error']))
					{
						$msg = 'Connection Error: ' . htmlspecialchars($Data['Error']);
					}
					else
					{
						$msg = htmlspecialchars($Data['Credits']);
					}
				}
				else
				{
					$msg = 'Connection Error: Could not parse the XML stream!';
				}
			}
			else
			{
				$msg = 'Connection Error: Could not communicate with the api!';
			}
		}
		else if($id == '206') //bruteforce.mobi
		{
			require('../../../apis/bruteforce.mobi/bruteforce.mobi_api.php');
			$arrayData = GetBalance($url, $accountId, $apiPwd, $apiKey, $apiKey2);
			if ($arrayData->status == 'ok')
			{
				$msg = trim($arrayData->balance);
			}
		}
		else if($id == '207') //mybruteforce.com
		{
			require_once('../../../apis/mybruteforce/mybruteforce_api.php');
			$mbfAPI = new Api();
			$arrResult = $mbfAPI->doAction('info', $url, $accountId, $apiKey, array());
			if (isset($arrResult['credits']))
			{
				$msg = $arrResult['credits'];
			}
			else
			{
				$msg = 'Connection Error! '.$arrResult['errors'];
			}
		}
		else if($id == '208') //simunlocks.com
		{
			require_once('../../../apis/simunlocks_api/class.mgr_simunlocks.php');
			$objAPI = new mgr_simunlocks($url, $apiKey);
			$response = $objAPI->credits_balance('');
			if(is_numeric($response))
				$msg = $response;
			else
				$msg = 'Connection Error!';
		}
		else if($id == '210') //gsmunlockusa.com
		{
			require_once('../../../apis/gsmunlockusa.com/API.php');
			require_once('../../../apis/gsmunlockusa.com/ArrayToXML.php');
			
			$Data = GetAccountInfo($apiKey, $url);
			if (!empty($Data) && $Data != null) 
			{
				if(isset($Data['GetAccountInfoResult']['API']['Result']['Credits']))
					$msg = $Data['GetAccountInfoResult']['API']['Result']['Credits'];
			}
			else $msg = 'Connection Error!';
		}
		else if($id == '211') //unlock.uk
		{
			require_once('../../../apis/unlock.hk/API.php');
			$XML = UnlockHK::CallAPI($apiKey, $accountId, $url, 'AccountInfo');				
			if (is_string($XML))
			{
				$Data = UnlockHK::ParseXML($XML);
				if (is_array($Data))
				{
					if (isset($Data['Error']))
					{
						$msg = 'Connection Error: ' . htmlspecialchars($Data['Error']);
					}
					else
					{
						$msg = htmlspecialchars($Data['Credits']);
					}
				}
				else
				{
					$msg = 'Could not communicate with the api';
				}
			}
			else
			{
				$msg = 'Could not communicate with the api';
			}
		}
		else if($id == '212') //unlocktele.com
		{
			require_once('../../../apis/unlocktele.com/API.php');
			$XML = UnlockHK::CallAPI($apiKey, $accountId, $url, 'AccountInfo');	
			
			if (is_string($XML))
			{
				$Data = UnlockHK::ParseXML($XML);
				if (is_array($Data))
				{
					if (isset($Data['Error']))
					{
						$msg = 'Connection Error: ' . htmlspecialchars($Data['Error']);
					}
					else
					{
						$msg = htmlspecialchars($Data['Credits']);
					}
				}
				else
				{
					$msg = 'Could not communicate with the api';
				}
			}
			else
			{
				$msg = 'Could not communicate with the api';
			}
		}
		else if($id == '218' || $id == '223') //sl3team.com
		{
			if($id == '218') //sl3team.com
				require_once('../../../apis/sl3team.com/sl3.inc.php');
			else if($id == '223') //sl3team.com
				require_once('../../../apis/sl3bf.net/sl3.inc.php');
			$api = new SL3_API($apiKey);
			$response = $api->accountInfo();
			if (isset($response['msg_code']) && $response['msg_code'] == 0)
				$msg = $response['credit'];
			else
				$msg = 'Connection Error: ' . $api->getMessage($response['msg_code']);
		}
		else if($id == '222')
		{
			require_once('../../../apis/chimeratoolapi/chimeratoolapi.php');
			$api = new ChimeraApi();
			$data = $api->getInfo($apiKey, $accountId, $url);
			if (is_array($data))
			{
				if (isset($data['success']) && $data['success'] == '1')
				{
					$msg = $data['creditBalance'];
				}
				else if (isset($data['message']) && $data['success'] == '')
				{
					$msg = 'Connection Error: ' . $data['message'];
				}
				else
				{
					$msg = 'Error while connecting to Chimera tool API!';
				}
			}
			else
			{
				$msg = 'Error while connecting to Chimera tool API!';
			}
		}
		else if($id == '224')
		{
			require_once('../../../apis/unlockcodesource.com/ucs.php');
			$ucs = new UCS();
			$ucs->setApikey($apiKey);
			$data = $ucs->getAccount();
			if (is_array($data))
			{
				if (isset($data['name']) && $data['name'] != '')
				{
					$msg = $data['credits'];
				}
				else if (isset($data['message']) && $data['message'] != '')
				{
					$msg = 'Connection Error:<br />' . $data['message'];
				}
				else
				{
					$msg = 'Error while connecting to Unlock Code Source API!';
				}
			}
			else
			{
				$msg = 'Error while connecting to Unlock Code Source API!';
			}
		}
		else if($id == '225')
		{
			require_once('../../../apis/gsmkody.pl/api.php');
			$objAPI = new gsmkody();
			$objAPI->doAction('account.json', $apiKey, $url, 'GET');
			$arrData = $objAPI->getResult();
			$strErr = $objAPI->checkError($arrData);
			if(trim($strErr) != '')
			{
				$msg = $strErr;
			}
			else
			{
				if(isset($arrData['status']) && $arrData['status'] == 'ok')
				{
					if(isset($arrData['account']) && isset($arrData['account']['id']))
						$msg = $arrData['account']['credits'];
				}
			}
		}
		else if($id == '229' || $id == '260')
		{
			require_once('../../../apis/z3x-team.com/z3xteamapi.class.php');
			$api = new Z3XTeam();
			$data = $api->action('credits_left', $apiKey, $url);
			if (is_object($data))
			{
				if ($data->ErrorCode == 0)
				{
					$msg = $data->Data->sams_upd;
				}
				else if ($data->ErrorCode > 0)
				{
					$msg = 'Connection Error: ' . $data->ErrorTxt;
				}
			}
			else
			{
				$msg = 'Error while connecting to API!';
			}
		}
		else if($id == '255')
		{
			require('../../../apis/furiousgold.com/furiousgold_api.php');
			list($result, $info, $error, $errorno) = call_api('CHECK_MY_CREDITS', $accountId, $apiKey, $url);
		
			if (isset($result['ERROR']))
			{
				$errors['response'] = $result['ERROR'] . ' => error number ' . $result['ERROR_CODE'];
				$msg = 'Connection Error: ' . $errors['response'];
			}
			else if (isset($result['REQUESTED_METHOD']) && $result['REQUESTED_METHOD'] == 'CHECK_MY_CREDITS') // the response is valid
			{
				$response = $result['RESULT']['AMOUNT'] . ' ' . $result['RESULT']['CURRENCY'];
				$msg = $response;
			}
			else
				$msg = 'Unknown API Connection Error';
		}
		else if($id == '256')
		{
			require('../../../apis/dc-unlocker.com/DcUnlockerAPI.class.php');
			$API = new DCUnlockerAPI($accountId, $apiKey);
			$action = $API->information();
			$action->creditsLeft();      
			$message = $action->submit();
			$results = $message->get_response();
			if (isset($results['errors']))
			{
				if($results['errors'] == 0)
					$msg = extractFloatFromString($results['response']['message']);
				else
					$msg = 'Connection Error: ' . $results['response']['message'];
			}
			else
				$msg = 'Connection Error! - Unknown Error';
		}
	}
	else if($apiType == '1' || $apiType == '7')
	{
		require_once('../../../apis/fusionclientapi/dhrufusionapi.class.php');
		$api = new DhruFusion();
		$arrResponse = $api->action('imeiservicelist', $apiKey, $accountId, $url);
		if (is_array($arrResponse))
		{
			if (isset($arrResponse['SUCCESS'][0]))
				$msg = 'Connected Successfully!';
			else if (isset($arrResponse['ERROR'][0]))
				$msg = 'Connection Error: ' . htmlspecialchars($arrResponse['ERROR'][0]['MESSAGE']);
		}
		else
		{
			$msg = 'Connection Error: Could not parse the XML stream! Try changing the URL.';
		}
	}
	else if($apiType == '2')
	{
		require_once('../../../../apis/fusionclientapi/dhrufusionapi.class.php');
		$api = new DhruFusion();
		$arrResponse = $api->action('accountinfo', $apiKey, $accountId, $url);
		if (is_array($arrResponse))
		{
			if (isset($arrResponse['SUCCESS'][0]['AccoutInfo']['credit']))
				$msg = $arrResponse['SUCCESS'][0]['AccoutInfo']['credit'];
			else if (isset($arrResponse['ERROR'][0]))
				$msg = 'Connection Error: ' . htmlspecialchars($arrResponse['ERROR'][0]['MESSAGE']);
		}
		else
		{
			$msg = 'Connection Error: Could not parse the XML stream!';
		}
	}
	else if($apiType == '4' || $apiType == '6')
	{
		require_once('../../../../apis/gsmfusionapi/api/gsmfusion_api.php');
		$objGSMFUSIONAPI = new GSMFUSIONAPI();
		$objGSMFUSIONAPI->doAction('accountinfo', $apiKey, $url, $accountId, array());
		//$objGSMFUSIONAPI->getResult();
		$objGSMFUSIONAPI->XmlToArray($objGSMFUSIONAPI->getResult());
		$arrayData = $objGSMFUSIONAPI->createArray();
		if(isset($arrayData['error']) && sizeof($arrayData['error']) > 0)
		{
			$msg = '<b>'.$arrayData['error'][0].'</b>';
		}
		else if(isset($arrayData['Client']['ClientCredits']))
		{
			$msg = $arrayData['Client']['ClientCredits'];
		}
	}
	return trim($msg);
}
?>