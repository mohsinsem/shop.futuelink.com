<!DOCTYPE html>
<html lang="en">
<head>
  <title>Bootstrap Example</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</head>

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

	
	$rs = $objDBCD14->query("SELECT MONTH(PaymentDtTm) AS 'Month', A.PaymentStatus, A.OrderPaymentId, B.APIUsername, B.APIPassword, PayerEmail, OrderPrice AS Credits, Email, CONCAT(`FirstName`, ' ', `LastName`) AS CustName, CustomerId, Amount, Currency, DATE(PaymentDtTm) AS PaymentDtTm, AutoPayment, A.Fee, B.PaymentMethod, UnlockInvoiceId, UnlockUserName, UnlockUserEmail, A.Flat, A.Vat FROM tbl_gf_order_payments A JOIN tbl_gf_payment_methods B ON A.PaymentMethod = B.PaymentMethodId WHERE A.PaymentMethod = '28' AND IsStore = '0' AND PaymentStatus = 2 AND PaymentDtTm BETWEEN '2024-08-24' AND '2024-08-31'  ORDER BY OrderPaymentId DESC");

	// Send Email for ids to track the skip ID'S 
	// $rsIds = $objDBCD14->queryUniqueObject("SELECT GROUP_CONCAT(A.OrderPaymentId) as 'IDS' FROM tbl_gf_order_payments A, tbl_gf_payment_methods B WHERE A.PaymentMethod = B.PaymentMethodId AND PaymentStatus = 1 AND PayMethodTypeId = '18' AND IsStore = '0' AND PaymentDtTm > (NOW() - INTERVAL 25 MINUTE)");
	// if(isset($rsIds->IDS)){
		
	// 	$ids = $rsIds->IDS;
	// 	CRONTEST('ahmedjavedsw15@gmail.com',$objDBCD14,$ids);
	// }
	
	$html = '';
	$html .= '<table class="table">
	<thead>';
	$html .= '<tr>
		<th>#</th>
		<th>Order Id</th>
		<th>Amount Futue</th>
		<th>Amount Rak</th>
		<th>Futue Date</th>
		<th>Rak Date</th>
	</tr><tbody>';

	$arr = getEmailDetails($objDBCD14);
	$rwCurr = $objDBCD14->queryUniqueObject("SELECT ConversionRate FROM tbl_gf_currency WHERE Currency = 'AED'");
	
	$totalSkipInvoices = $objDBCD14->numRows($rs);	

	
	if($totalSkipInvoices > 0){
		$k = 1;
		while($row = $objDBCD14->fetchNextObject($rs))
		{	
			if(isset($row->OrderPaymentId)){
				
				$paymentId	=  $row->OrderPaymentId;
				$customerId = $row->CustomerId;
				$myCredits = $row->Credits;
				$INV_AMOUNT = $row->Amount;
				$INV_CURRENCY = $row->Currency;
				$INV_DT = $row->PaymentDtTm;
				$PAYMENT_METHOD = $row->PaymentMethod;
				$AUTO_FILL = $row->AutoPayment;
				$flat = $row->Flat;
				$vat = $row->Vat;
				$UNLOCKING_INV_ID = $row->UnlockInvoiceId;
				$fees = $row->Fee;
				$userName = $row->CustName;
				
				
				$amountCnvtAED = roundMe_2Digits($row->Amount * $rwCurr->ConversionRate);
				$amount = $row->Amount;
				$order_id = $row->OrderPaymentId;
				$transaction_id = '';
				$API_UserName = $row->APIUsername;
				$API_Password = $row->APIPassword;;
				//$authorization = '';
				$authorization = base64_encode('merchant.'.$API_UserName.':'.$API_Password);

				// if (strpos($order_id, '-') !== false) {

				//     // Split the string by dash
				//     $exploded = explode('-', $order_id);
				// 	$order_id = $exploded[0];
				// }
				
				$order_id_rak = $order_id.'-Futue';

				$url = "https://rakbankpay-nam.gateway.mastercard.com/api/rest/version/81/merchant/{$API_UserName}/order/{$order_id}?apiOperation=RETRIEVE_ORDER";

				$ch = curl_init($url);
				curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, FALSE);
				curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
				curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
					
				$headers = array();
				$headers[] = 'Authorization: Basic '. $authorization;
				$headers[] = 'Cache-Control: no-cache';
				$headers[] = 'Content-Type: application/json';

				curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
				$response = curl_exec($ch);

				$json = json_decode(utf8_encode($response), true);
				
				$json = utf8_encode($response);
				$json = json_decode($json);
				
				$process = false;
				
				if(isset($json->transaction)){

					$transactionAttempts = count($json->transaction);
				
					if($transactionAttempts > 0){		
						
						$INV_DT_Rak = date('d M Y',strtotime($json->creationTime));
	
						for($i = 1; $i<=$transactionAttempts; $i++){
							
							if(isset($json->transaction[$i]->transaction->acquirer)){
							
								
								$statusFinal  = isset($json->transaction[$i]->order->status) ? $json->transaction[$i]->order->status : '';
								$resultFinal  = isset($json->transaction[$i]->result) ? $json->transaction[$i]->result : '';
								$transactionId = isset($json->transaction[$i]->transaction->acquirer->transactionId) ? $json->transaction[$i]->transaction->acquirer->transactionId : '';
								
								$responseCode 		= isset($json->transaction[$i]->response->acquirerCode) ? $json->transaction[$i]->response->acquirerCode : '';
								$transactionId 		= isset($json->transaction[$i]->transaction->acquirer->transactionId) ? $json->transaction[$i]->transaction->acquirer->transactionId : '';
								
								if(isset($json->transaction[$i]->transaction->acquirer->transactionId) && $responseCode == '00' && $statusFinal == 'CAPTURED' && $resultFinal == 'SUCCESS'){
									
									$shpFname = cleanText(isset($json->customer->firstName) ? $json->customer->firstName : '') . ' ' .cleanText(isset($json->customer->lastName) ? $json->customer->lastName : '');
									
									$shpAddress = cleanText(isset($json->transaction[$i]->billing->address->street) ? $json->transaction[$i]->billing->address->street : '');
									$shpCity = cleanText(isset($json->transaction[$i]->billing->address->city) ? $json->transaction[$i]->billing->address->city : '');
									$shpState = cleanText(isset($json->transaction[$i]->billing->address->stateProvince) ? $json->transaction[$i]->billing->address->stateProvince : '');
									$shpZip = cleanText(isset($json->transaction[$i]->billing->address->postcodeZip) ? $json->transaction[$i]->billing->address->postcodeZip : '');
									$shpCountry = cleanText(isset($json->transaction[$i]->billing->address->country) ? $json->transaction[$i]->billing->address->country : '');
									
									$responseRakPayment = $json->transaction[$i]->order->amount;
									
									$responseRakPaymentUsd = roundMe_2Digits($responseRakPayment/3.6925);
									$process = true;
								
								}
							}
						}
					}
					
					if($process == true){
						
						$shpIp = getRealUserIp();
						$billFname = cleanText($shpFname);
						$billEmail = '';
						$billAddress = cleanText($shpAddress);
						$billCity = cleanText($shpCity);
						$billState = cleanText($shpState);
						$billZip = cleanText($shpZip);
						$billCountry = cleanText($shpCountry);
						
						$makePayment = true;
						$isMisMatch = 0;
						//var_dump($makePayment);
						
						if (isset($row->CustomerId) && $row->CustomerId != '' && $transactionId != '' && $responseCode == '00'  && $resultFinal == 'SUCCESS' && $statusFinal == 'CAPTURED')
						{
							$comments = cleanText($shpFname) . ' Credits added';
	
							$date1 = date('d M Y',strtotime($INV_DT));
							$date2 = $INV_DT_Rak;

							$color = '';
							if(roundMe_2Digits($INV_AMOUNT) != roundMe_2Digits($responseRakPaymentUsd)){
								$color = 'style="background-color: #ff00008c;"';
							}

							if($date1 != $date2){
								$color = 'style="background-color: yellow;"';
							}

							$html .='<tr '.$color.'>
								<td>'.$k.'</td>
								<td>'.$paymentId.'</td>
								<td>'.$INV_AMOUNT.'$ </td>
								<td>'.$responseRakPaymentUsd.'$ (' .$responseRakPayment. ' AED) </td>
								<td>'.date('d M Y',strtotime($INV_DT)).'</td>
								<td>'.$INV_DT_Rak.'</td>
							</tr>';
							
						} 
						else{
	
							$message = 'Failed, payment is not paid! Please check manually';
	
							$reason = 'Auto payment not added due to some rakbank payment different response,  please check Invoice# '.$paymentId.' manually';
							//failurePaymentMaxmindEmailToAdmin($paymentId, $reason,$objDBCD14);
	
						}
					}
					else{
						$message = 'Failed, payment is not paid! Please check manually';
					}
				}
				
			}
			$k++;
			
		}	
	}	

	echo $html;

}

?>
</tbody> </table> </body>
</html>