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
	$qry = "SELECT  * FROM `verify-report` WHERE in_process = 1 AND is_from_paymentmethod = 0 Order By id ASC";
	$report = $objDBCD14->queryUniqueObject($qry);
	$rwCurr = $objDBCD14->queryUniqueObject("SELECT ConversionRate FROM tbl_gf_currency WHERE Currency = 'AED'");
	
	if(isset($report->id)){
		
		$id	= $report->id;
		$csvFile= getDomainName().'/uplds1/'.$report->report_file; 
		
		// Open the file for reading
		if (($handle = fopen($csvFile, 'r')) !== FALSE) {
			// Get the header row (first row) if your CSV has headers
			$header = fgetcsv($handle);
			
			// Loop through each row of the CSV file
			while (($data = fgetcsv($handle, 6000, ',')) !== FALSE) {
				// Combine header and data into an associative array
				$row = array_combine($header, $data);

				// echo "<pre>";
				// print_r($row);
				// exit;

				$csvOrderId 		= $row['Order ID'];
				$csvOrderStatus 	= $row['Order Status'];
				$csvOrderDate 		= $row['Order Date'];
				$csvOrderAmount 	= $row['Order Amount (amount only)'];
				$csvOrderAmount		= str_replace(',','',$csvOrderAmount);

				$csvMercId 			= '';

				// Check in our system and update accordingly in report table
				$rs = $objDBCD14->queryUniqueObject("SELECT A.PaymentStatus,A.OrderPaymentId, B.APIUsername, B.APIPassword, PayerEmail, OrderPrice AS Credits, Email, CONCAT(`FirstName`, ' ', `LastName`) as CustName, CustomerId, Amount, Currency, DATE(PaymentDtTm) AS PaymentDtTm, AutoPayment, A.Fee, B.PaymentMethod, UnlockInvoiceId, UnlockUserName, UnlockUserEmail, A.Flat , A.Vat FROM tbl_gf_order_payments A, tbl_gf_payment_methods B WHERE A.PaymentMethod = B.PaymentMethodId AND A.PaymentMethod = '28' AND (OrderPaymentId = '$csvOrderId' OR OrderNoCustom = '$csvOrderId') ");

				$json	 = '';
				$message = 'Invoice # ' . $csvOrderId .' Not found in our system';
				$statusInv	= '3';

				if(isset($rs->OrderPaymentId)){
					// Invoice Found
					$myCredits 	= $rs->Credits;
					$INV_AMOUNT = $rs->Amount;
					$invAmount 	= roundMe_2Digits($INV_AMOUNT * $rwCurr->ConversionRate);
					$invAmount	= str_replace(',','',$invAmount);
					$INV_DT 	= $rs->PaymentDtTm;

					$date1 = date('d M Y',strtotime($INV_DT));
					$date2 = date('d M Y',strtotime($csvOrderDate));

					if($rs->PaymentStatus == 2 && $csvOrderStatus == 'Captured'){
						// Check payment status of ours and csv report

						$message = 'Invoice # ' . $csvOrderId .' Is okay in all cases.';
						// Check amount
						if(floor($csvOrderAmount) == floor($invAmount)){

							$statusInv	= '1';
							$message = 'Invoice # ' . $csvOrderId .' Is okay in all cases.';
						}
						else if($date1 != $date2){

							// Compare dates
							$statusInv	= '2';
							$message = 'Invoice # ' . $csvOrderId .' Dates not matched.';
						}
						else{
							$statusInv	= '2';
							$message = 'Invoice # ' . $csvOrderId .' Amount is mistached.';
						}
					}
					else if($rs->PaymentStatus == 1 && $csvOrderStatus == 'Failed'){

						$statusInv	= '1';
						$message = 'Invoice # ' . $csvOrderId .' Payment is failed in rakbank and unpaid in our system.';
					}
					
					else if($rs->PaymentStatus == 1 && $csvOrderStatus == 'Authentication Initiated'){

						$statusInv	= '1';
						$message = 'Invoice # ' . $csvOrderId .' Payment is Authentication Initiated in rakbank and unpaid in our system.';
					}
					
					else if($rs->PaymentStatus == 1 && $csvOrderStatus == 'Authentication Unsuccessful'){

						$statusInv	= '1';
						$message = 'Invoice # ' . $csvOrderId .' Payment is Authentication Unsuccessful in rakbank and unpaid in our system.';
					}

					else{
						$statusInv	= '4';
						$message = 'Invoice # ' . $csvOrderId .' statuses are different in our system and in export.';
					}

				}
				else if(!isset($rs->OrderPaymentId)  && $csvOrderStatus == 'Captured'){
					$statusInv	= '5';
					$message = 'Invoice # ' . $csvOrderId .' not found in our. but its paid on rakbank, so it will gsmfastest payment or other web payment. verify manually';
				}
				else{

					$statusInv	= '3';
					$message = 'Invoice # ' . $csvOrderId .' not found in our system.';
				}

				$objDBCD14->execute("INSERT INTO `verify-report-invoices` (report_id, csv_order_id, csv_merchant_id,csv_order_status,csv_order_date, system_date,csv_amount,jsonResponse,reportPayType,statusInv,finalMessage) 
				VALUES ('$id', '$csvOrderId', '$csvMercId', '$csvOrderStatus','$csvOrderDate','$date1','$csvOrderAmount','$json','28','$statusInv','$message')");
				
			}

			// Close the file
			fclose($handle);
		}

		// update report status
		$objDBCD14->execute("UPDATE `verify-report` SET in_process = '2' WHERE id  = '$id'");
	} 

}

?>