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

	$qry = "SELECT  repo.* FROM `verify-report` as repo 
	WHERE is_from_paymentmethod = 1 AND in_process = 1 Order By id DESC";
	$rsReport = $objDBCD14->queryUniqueObject($qry);

	if(isset($rsReport->id) && $rsReport->from_date != ''  && $rsReport->end_date != ''){

	$strWhere	= '';
	$report_id	= $rsReport->id;
	$dtFrom		= $rsReport->from_date;
	$dtTo		= $rsReport->end_date;
	$custId		= $rsReport->custId;

	if($dtFrom != '')
		$strWhere .= " AND DATE(PaymentDtTm) >= '" . $dtFrom . "'";
	if($dtTo!= '')
		$strWhere .= " AND DATE(PaymentDtTm) <= '" . $dtTo . "'";

	if($custId > 0){
		$strWhere .= " AND CustomerId = $custId";
	}
	
	$rs = $objDBCD14->query("SELECT OrderNoCustom,A.PaymentStatus,A.OrderPaymentId, B.APIUsername, B.APIPassword, PayerEmail, OrderPrice AS Credits, Email, CONCAT(`FirstName`, ' ', `LastName`) as CustName, CustomerId, Amount, Currency, DATE(PaymentDtTm) AS PaymentDtTm, AutoPayment, A.Fee, B.PaymentMethod, UnlockInvoiceId, UnlockUserName, UnlockUserEmail, A.Flat , A.Vat FROM tbl_gf_order_payments A, tbl_gf_payment_methods B WHERE A.PaymentMethod = B.PaymentMethodId AND PaymentStatus = 2 AND A.PaymentMethod = '28' $strWhere  Group BY OrderPaymentId");
	
	$arr = getEmailDetails($objDBCD14);
	$rwCurr = $objDBCD14->queryUniqueObject("SELECT ConversionRate FROM tbl_gf_currency WHERE Currency = 'AED'");
	
	$totalSkipInvoices = $objDBCD14->numRows($rs);

	if($totalSkipInvoices > 0){
		while($row = $objDBCD14->fetchNextObject($rs))
		{	
			if(isset($row->OrderPaymentId) && $row->PaymentStatus == 2){
				
				$paymentId	=  $row->OrderPaymentId;

					// Check if record already eixt.
					$rsCheck = $objDBCD14->queryUniqueObject("SELECT * FROM `verify-report-payment-method` WHERE `report_id` = $report_id AND `invId` = $paymentId ORDER BY `id` DESC");

					if(!isset($rsCheck->id)){

					$customerId = $row->CustomerId;
					$myCredits = $row->Credits;
					$INV_AMOUNT = $row->Amount;
					$INV_DT = $row->PaymentDtTm;
					$PAYMENT_METHOD = $row->PaymentMethod;
					
					$amountCnvtAED = roundMe_2Digits($row->Amount * $rwCurr->ConversionRate);
					$amount = $row->Amount;
					
					if(isset($row->OrderNoCustom) && $row->OrderNoCustom != ''){
						$order_id = $row->OrderNoCustom;
					}
					else{
						$order_id = $row->OrderPaymentId;
					}

					$transaction_id = '';
					$API_UserName = $row->APIUsername;
					$API_Password = $row->APIPassword;;
					//$authorization = '';
					$authorization = base64_encode('merchant.'.$API_UserName.':'.$API_Password);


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
					
					$json = $jsonDb =utf8_encode($response);
					$json = json_decode($json);
					
					
					$process = false;
					
					$transactionAttempts = count($json->transaction);
					
					if($transactionAttempts > 0){				
						for($i = 1; $i<=$transactionAttempts; $i++){
							
							if(isset($json->transaction[$i]->transaction->acquirer)){
							
								
								$statusFinal  = isset($json->transaction[$i]->order->status) ? $json->transaction[$i]->order->status : '';
								$resultFinal  = isset($json->transaction[$i]->result) ? $json->transaction[$i]->result : '';
								$transactionId = isset($json->transaction[$i]->transaction->acquirer->transactionId) ? $json->transaction[$i]->transaction->acquirer->transactionId : '';
								
								$responseCode 		= isset($json->transaction[$i]->response->acquirerCode) ? $json->transaction[$i]->response->acquirerCode : '';
								$transactionId 		= isset($json->transaction[$i]->transaction->acquirer->transactionId) ? $json->transaction[$i]->transaction->acquirer->transactionId : '';
								
								if(isset($json->transaction[$i]->transaction->acquirer->transactionId) && $responseCode == '00' && $statusFinal == 'CAPTURED' && $resultFinal == 'SUCCESS'){
									
									$responseRakPayment = $json->transaction[$i]->order->amount;
									
									$process = true;
								
								}
									
							}
						}
					}

					$status_id = 2;
					if($process == true){
						if (isset($row->CustomerId) && $row->CustomerId != '' && $transactionId != '' && $responseCode == '00'  && $resultFinal == 'SUCCESS' && $statusFinal == 'CAPTURED')
						{
							$status_id = 1;
						}
					}

					$jsonDb	= str_replace("'",'',$jsonDb);
					// Insert details in report table
					$objDBCD14->execute("INSERT INTO `verify-report-payment-method` (report_id, invId,status_id,JsonData) 
					VALUES ('$report_id', '$paymentId', '$status_id', '$jsonDb')");


				}
			}
		}	

		// update report status
		$objDBCD14->execute("UPDATE `verify-report` SET in_process = '2' WHERE id  = '$report_id'");
	}
	else{
		// update report status
		$objDBCD14->execute("UPDATE `verify-report` SET in_process = '2' WHERE id  = '$report_id'");
	}
}
	
}

?>