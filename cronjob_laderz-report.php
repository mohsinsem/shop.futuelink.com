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



// Current date (YYYY-MM-DD format)
$date = date("Y-m-d");

runEmails($objDBCD14, $date);

function runEmails($objDBCD14, $date)
{

	$html = '';
	// HTML table
	$html .= '
	<html>
	<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
  	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">

	<style>
		table {
		border-collapse: collapse;
		width: 100%;
		font-family: Arial, sans-serif;
		}
		th, td {
		border: 1px solid #ddd;
		padding: 8px;
		text-align: left;
		}
		th {
		background-color: #f2f2f2;
		font-weight: bold;
		}
	</style>
	</head>
	<body>
	<h3>Invoices Ladgers '.$date.'</h3>
	<table>
		<tr>
		<th>Name</th>
		<th>Closing</th>
		<th>Opening</th>
		<th>Summary</th>
		<th>Total Credits</th>
		<th>Rebate</th>
		<th>Cancel</th>
		<th>Details</th>
		</tr>';

	$merchantTodayStatements = "SELECT ct.UserName, ct.FirstName, ct.LastName, ct.CustomerId, DATE(st.HistoryDtTm) AS HistoryDtTm FROM tbl_gf_customer_statement as st LEFT JOIN tbl_gf_customers as ct on ct.CustomerId = st.CustomerId WHERE DATE(st.HistoryDtTm) = '$date' GROUP BY st.CustomerId ORDER BY st.CustomerId";

	$merchantsStatements 	= $objDBCD14->query($merchantTodayStatements);
	$totalMerchants 		= $objDBCD14->numRows($merchantsStatements);

	if($totalMerchants > 0){

		$arr = getEmailDetails($objDBCD14);
		$k = 1;

		$strWhere  =  '';
		while($row = $objDBCD14->fetchNextObject($merchantsStatements))
		{
			if($row->CustomerId){

				$customerId   	= $row->CustomerId;

				$merchantsQry = "
					SELECT 
						ct.UserName, 
						ct.FirstName, 
						ct.LastName, 
						ct.CustomerId,
						DATE(op.PaymentDtTm) AS InvoiceDate, 
						COUNT(op.OrderPaymentId) AS TotalInvoices, 
						SUM(op.OrderPrice) AS OrderPrice, 
						SUM(op.Amount) AS TotalAmount
					FROM tbl_gf_customers ct
					LEFT JOIN tbl_gf_order_payments op 
						ON ct.CustomerId = op.CustomerId
						AND DATE(op.PaymentDtTm) = '$date'
						AND op.PaymentStatus = 2
					WHERE ct.CustomerId = '$customerId'
					GROUP BY ct.CustomerId, DATE(op.PaymentDtTm)
					ORDER BY ct.CustomerId
				";
				
				$merchantDetails = $objDBCD14->queryUniqueObject($merchantsQry);

				$email   		= $merchantDetails->UserName;
				$fullName   	= $merchantDetails->FirstName . ' ' . $merchantDetails->LastName;

				$totalCredits 	= $merchantDetails->OrderPrice;
				$totalAmount  	= $merchantDetails->TotalAmount;
				$totalInvoices  = $merchantDetails->TotalInvoices;


				$strWhere  =  " WHERE CustomerId = '$customerId' AND DATE(HistoryDtTm) = '$date'";

				// P2P money In amount
				$rowUserP2P = $objDBCD14->queryUniqueObject("SELECT SUM(Credits) as 'TotalAmount' FROM `tbl_gf_customer_statement` $strWhere AND `Description` LIKE '%Money In%'");
				$p2pAmount = $rowUserP2P->TotalAmount ?? 0;


				// Statements 
				$qry = "SELECT 
					SUM(
						CASE 
							WHEN Description LIKE '%Add funds%' 
							THEN Credits 
							ELSE 0 
						END
					) AS total_add_funds,

					SUM(
						CASE 
							WHEN (Description LIKE '%Add Store Order%' OR Description LIKE '%Shop Order%') 
							THEN Credits 
							ELSE 0 
						END
					) AS total_add_funds_store_orders,

					SUM(
						CASE 
							WHEN Description LIKE '%Add funds%' 
							THEN Fee 
							ELSE 0 
						END
					) AS total_add_funds_fee,

					SUM(
						CASE 
							WHEN (Description LIKE '%Rebated Funds%'  OR Description LIKE '%Money out%' OR Comments LIKE '%Rebate%'  OR Comments LIKE '%Rejected Store Order Invoice%' OR Description LIKE '%Rejected Store Order Invoice%') 
								-- AND Description NOT LIKE '%Cancel%' AND Comments NOT LIKE '%Cancel%'
								-- AND Comments NOT LIKE '%payment is deducted from your balance%'
								-- AND Comments NOT LIKE '%We rebated%Total credits deducted%'
								-- AND Comments NOT LIKE '%disputed%'
								-- AND Comments NOT LIKE '%duplicate%'
							THEN ABS(Credits) 
							ELSE 0 
						END
					) AS total_rebate,

					SUM(
						CASE 
							WHEN Description LIKE '%Money out%' 
							THEN Fee 
							ELSE 0 
						END
					) AS total_money_out_fee

				FROM tbl_gf_customer_statement $strWhere";
			
				$rowStatements = $objDBCD14->queryUniqueObject($qry);
				
				
				// get last date last record, Credit left. It will be suppose to be opening balance.
				$rowOpeningBalance = $objDBCD14->queryUniqueObject("SELECT HistoryId, CreditsLeft from tbl_gf_customer_statement WHERE CustomerId = '$customerId' AND DATE(HistoryDtTm) < '$date' ORDER BY HistoryId DESC"); 

				$rowClosingBalance = $objDBCD14->queryUniqueObject("SELECT HistoryId, CreditsLeft from tbl_gf_customer_statement WHERE CustomerId = '$customerId' AND DATE(HistoryDtTm) <= '$date' ORDER BY HistoryId DESC"); 

				// This is combine for all, add credits, store orders, money in (P2P)
				$rowStatementsAddFunds = $objDBCD14->queryUniqueObject("SELECT Count(*) as 'total_invoices_add_funds', SUM(Credits) as 'total_invoices_sum_add_funds'  FROM `tbl_gf_customer_statement` $strWhere AND (Description LIKE '%Add Funds%')");
				
				$rowStatementsCancelFunds = $objDBCD14->queryUniqueObject("SELECT Count(*) as 'total_invoices_cancel_funds', SUM(Credits) as 'total_invoices_sum_cancel_funds'  FROM `tbl_gf_customer_statement` $strWhere AND (`Description` LIKE '%Rebated Funds%' AND Comments LIKE '%Cancel and payment is deducted%')");
				
				$storeAddFunds  	= $rowStatements->total_add_funds_store_orders ?? 0;
				$closingBalance 	= $rowClosingBalance->CreditsLeft ?? 0;
				$openingBalance 	= $rowOpeningBalance->CreditsLeft ?? 0;
				$cancelCredits  	= $rowStatementsCancelFunds->total_invoices_sum_cancel_funds ?? 0;
				$rebateCredits  	= $rowStatements->total_rebate ?? 0;
				$totalMoneyOutFee  	= $rowStatements->total_money_out_fee ?? 0;
				
				$statementsTotalAddFunds = $rowStatementsAddFunds->total_invoices_sum_add_funds ?? 0;

				$finalAmount 	= number_format(($statementsTotalAddFunds + $storeAddFunds + $p2pAmount), 2);
				$ct1 			= str_replace(',', '', $finalAmount) - str_replace(',', '', $cancelCredits);
				$ct2 			= number_format(str_replace(',', '', $totalCredits), 2);
				$diff 			= $ct1 - $totalCredits;

				$summary = '';
				$summary .='                
				Invoices Funds: <span class="text text-success"><b>'.number_format($totalCredits, 2).'</span> </b> </br>
				Money In (P2P): <span class="text text-success"><b>'.number_format($p2pAmount, 2).'</span> </b> </br>
				<span class="help-block">Invoices Count: '.$totalInvoices.'</span>  
			
				<hr style="margin: 8px 1px 20px 0">

				Statements Add Credits: <span class="text text-success"><b> '.number_format(($statementsTotalAddFunds), 2).' </span> </b> </br>
				
				Money In (P2P): <span class="text text-success"><b>'.number_format($p2pAmount, 2).'</span> </b> </br>

				Store Orders: <span class="text text-success"><b> '.number_format($storeAddFunds, 2).'</span> </b> 

				<hr style="margin: 8px 1px 20px 0">

				Rebate: <span class="text text-danger"><b>'.number_format($rebateCredits, 2).'</span> </b> </br>

				Money out: <span class="text text-danger"><b>'.number_format($totalMoneyOutFee, 2).'</span> </b> 

				
				<hr style="margin: 8px 1px 20px 0">

				Final Credits: <span class="text text-success"><b> '.$finalAmount.' </span> </b> </br>

				<!-- Invoices funds should match (Final Credits - Cancel Credits) </br>  -->
				
				<hr style="margin: 8px 1px 20px 0">

				<b>Final Credits - Cancel Credits:</b> ' . number_format($ct1,2) .' </br>
				<b>Add Funds Credits:</b> ' . number_format($totalCredits,2) .' </br>';

				if($ct1 == $ct2){
					$summary.='<span class="alert alert-success" style="display: block; padding: 5px; margin-top: 10px;"><b> All good.</b> </span>';
				}
				else{
					$summary.='<span class="alert alert-danger" style="display: block; padding: 5px 0px; margin-top: 10px;"><b>Calculation differences:  '.number_format($diff, 2).'.</b> </span>';
				}
				
				$finalAmountClosing = str_replace(',', '', $finalAmount) - $rebateCredits; 
				if(str_replace(',', '', $openingBalance) > 0){
					$finalAmountClosing+= str_replace(',', '', $openingBalance);
				}
				
				if(number_format($finalAmountClosing, 2) == number_format($closingBalance, 2)){
					$details = '<span class="text text-success"><b>Amount is verified.</b></span>';
				}
				else{
					$details = '<span class="text text-danger"><b>Amount is not verified.</b></span>';
				}
				
				$bgColor = ($k % 2 == 1) ? "#aeaeae1c" : "#ffffff"; 
				$html.= '<tr style="background: '.$bgColor.';">
					<td>'.$email . '<br>' . $fullName .'</td>
					<td>'.$closingBalance.'</td>
					<td>'.$openingBalance.'</td>
					<td>'.$summary.'</td>
					<td>'.$finalAmount .'</td>
					<td>'.$rebateCredits.' <br> (Including money out) </td>
					<td>'.$cancelCredits.'</td>
					<td>'.$finalAmountClosing . '<br>' . $details .'</td>
				</tr>';

				$k++;
			}
			
		}

		$html.= '
		</table>
		</body>
		</html>';
		
		// File name with today's date
		$filename = "uplds1/laderz/report_" . $date . ".html";

		// Write into file
		if (file_put_contents($filename, $html)) {
			//echo "File '$filename' created successfully!";
		} else {
			//echo "Error writing file.";
		}


		$link 	  = getBaseUrl().$filename;
		$emailMsg = '<p style="background:#0097d8; margin-bottom:0px; margin-left:0px; margin-right:0px; margin-top:0px; padding:15px; color: #fff; "> This report contains today’s invoice details, including openings, closings, credits, rebates, and transaction summaries for merchants. </p> <br />
					
		Please find attached the Ledger Report for '.date('d M Y', strtotime($date)).' .<br />
		
		<div style="background:#ffffff;border-radius:3px;border:1px solid #eaeaea;line-height:18px;margin: 25px 0px;padding:10px 20px">
		<table width="98%" cellspacing="0" cellpadding="0" border="0">
			<tbody>
				
				<tr>
					<td valign="top" align="left">
						<br />
						<a style="background: #0097d8; color: #fff; padding: 10px 40px; text-align: center; " href="'.$link.'" target="_blank">Click here</a><br />
					</td>
				</tr>
			</tbody>
		</table>
		<br />
		</div>';
		
		sendGeneralEmail('engmohsinshaikh@gmail.com', $arr[0], $arr[1], 'Admin', 'Ladger report ' .$date. ' ' .$arr[2], '', $emailMsg, $objDBCD14);

		sendGeneralEmail($arr[4], $arr[0], $arr[1], 'Admin', 'Ladger report ' .$date. ' ' .$arr[2], '', $emailMsg, $objDBCD14);
	}

	//echo $html;

}

?>