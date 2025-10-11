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
//$date = '2025-09-22';

runEmails($objDBCD14, $date);

function runEmails($objDBCD14, $date)
{

	$html = '';
	// HTML table
	$header = '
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
		border: 1px solid #b6b6b6;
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
	<h3>Merchant Daily Ladgers '.date('d M Y', strtotime($date)).'</h3>
	<table>
		<tr>
		<th>Merchant</th>
		<th>Details</th>
		<th>Credits</th>
		<th>Debit</th>
		<th>Credits Left</th>
		<th>Date</th>
		<th>Note</th>
		</tr>';

	$merchantTodayStatements = "SELECT ct.UserName, ct.FirstName, ct.LastName, ct.CustomerId, DATE(st.HistoryDtTm) AS HistoryDtTm FROM tbl_gf_customer_statement as st LEFT JOIN tbl_gf_customers as ct on ct.CustomerId = st.CustomerId WHERE DATE(st.HistoryDtTm) = '$date' GROUP BY st.CustomerId ORDER BY st.CustomerId";

	$merchantsStatements 	= $objDBCD14->query($merchantTodayStatements);
	$totalMerchants 		= $objDBCD14->numRows($merchantsStatements);

	if($totalMerchants > 0){

		$arr = getEmailDetails($objDBCD14);
		$k = 1;

		$strWhere  =  '';
		while($row1 = $objDBCD14->fetchNextObject($merchantsStatements))
		{
			if($row1->CustomerId){

				$html = $header;

				$customerId   	= $row1->CustomerId;			
				$fullName   	= $row1->FirstName . ' ' . $row1->LastName;			
				$email   		= $row1->UserName;			
				$isSendEmail 	= 0;

				$rsHistory = $objDBCD14->query("SELECT UniqueCode,Description, Comments, Credits, CreditsLeft, Fee, DATE(HistoryDtTm) AS HistoryDtTm FROM tbl_gf_customer_statement WHERE CustomerId = '$customerId' AND DATE(HistoryDtTm) = '$date'  ORDER BY HistoryId DESC");
				$count = $objDBCD14->numRows($rsHistory);
				
				// First: fetch all rows into an array
				$rows = [];
				while ($row = $objDBCD14->fetchNextObject($rsHistory)) {
					$rows[] = $row;
				}
				
				$rowCount = count($rows);

				for ($i = 0; $i < $rowCount; $i++) {
					$row = $rows[$i];

					// removing this - sign its causing issue.
					$row->Credits = str_replace('-','',$row->Credits);

					// check here text in description is invoice is credit or debited.
					$rebatetWords = ["Rebated Funds", "Money out", "Rebate", "Rejected Store Order Invoice"];
					$creditWords  = ["Add funds", "Add Store", "Money In"];  

					$credit   = false; 
					$credited = $debited = '';

					$description = $row->Description ?? '';
					$comments    = $row->Comments ?? '';

					$searchText = $description . ' ' . $comments;

					foreach ($creditWords as $word) {
						if ($word == 'Add funds') {
							$searchText = $description;
						}
						if (stripos($searchText, $word) !== false) {
							$credit = true;
							break;
						}
					}

					if ($credit == true) {
						$credited = $row->Credits;
					} else {
						$debited = $row->Credits;
					}

					$row->TransactionType = $credit == true ? 1 : 2;
					$trStyle = 'cfebcf';

					$note 			= ' All good';
					$desc 			= $row->Description;
					$currentRowCredLf = $row->CreditsLeft;

					
					// ✅ Instead of prevRow, we now check NEXT row if exists
					if ($i + 1 < $rowCount) {
						$nextRow = $rows[$i + 1];

						$currentCreditsLeft = $row->CreditsLeft;
						$currentCredits     = $row->Credits;

						$payoutCheck = false;
						// check if its payout then also add fee.
						if (stripos($searchText, 'Money out') !== false) {
							$payoutCheck = true;

							$currentCredits = $currentCredits + $row->Fee;
						}

						$nextCreditsLeft    = $nextRow->CreditsLeft;

						if ($row->TransactionType == 1) { 
							// Add credits
							$expected = $nextCreditsLeft + $currentCredits;

							if (abs($currentCreditsLeft - $expected) > 0.005) {

								$isSendEmail = 1;
								$trStyle = 'fac0c0';
								$note = 'Current ' . round($currentCreditsLeft, 2) . 
										' <br> Should be ' . round($expected, 2);
							}

						} else if ($row->TransactionType == 2) {
							// Debit credits
							$expected = $nextCreditsLeft - $currentCredits;

							if (abs($currentCreditsLeft - $expected) > 0.005) { 

								$isSendEmail = 1;
								$trStyle = 'fac0c0';
								$note = 'Current ' . round($currentCreditsLeft, 2) . 
										' <br> Should be ' . round($expected, 2);
							}
						}


						$desc1 = strtolower(preg_replace('/\s+/', '', $row->Description));
						$desc2 = strtolower(preg_replace('/\s+/', '', $nextRow->Description));

						if ($desc1 === $desc2 && strpos($desc1, 'addfunds') !== false) {
							// Both descriptions are equal (ignoring spaces/case)
							// AND contain the text "Add Funds"

							$isSendEmail = 1;
							$trStyle = 'fac0c0';
							$note = 'Duplicate Invoice';
						}
					}

					$html.= '<tr style="background: #'.$trStyle.'">
						<td>'.$email . '<br>' . $fullName .'</td>
						<td>'.$desc.'</td>
						<td>'.$credited.'</td>
						<td>'.$debited.'</td>
						<td>'.$currentRowCredLf.'</td>
						<td>'.date('d M Y', strtotime($date)) .'</td>
						<td>'.$note.'</td>
					</tr>';

					$k++;
				}
				$html.= '
				</table>
				</body>
				</html>';

				$subject = $email.' Ladger report ' .$date. ' ' .$arr[2];

				if($isSendEmail  == 1){
						
					$subject = $email.' Duplicate Invoice Ladger report ' .$date. ' ' .$arr[2];

					// File name with today's date
					$filename = "uplds1/laderz/customer".$customerId."_report_" . $date . ".html";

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
					
					sendGeneralEmail('engmohsinshaikh@gmail.com', $arr[0], $arr[1], 'Admin', $subject , '', $emailMsg, $objDBCD14);

					sendGeneralEmail($arr[4], $arr[0], $arr[1], 'Admin', 'Ladger report ' .$date. ' ' .$arr[2], '', $emailMsg, $objDBCD14);

					
					// echo $html;
					// exit;

				}

			}	
		}
		
	}

	//echo $html;

}

?>