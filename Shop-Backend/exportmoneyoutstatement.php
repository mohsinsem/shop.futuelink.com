<?php
include 'include/php/startsession.php';
ob_start();
error_reporting(1);
$str = '';
$ids = '';

$userId = isset($_REQUEST['userId']) ? $_REQUEST['userId'] : 0;
$strWhere = $dtFrom = $dtTo = $type = '';
$txtlqry = "&userId=".$userId;

$type = isset($_REQUEST['type']) ? $_REQUEST['type'] : '0';

function cleanString($string) {
    // Normalize encoding to UTF-8
    $string = mb_convert_encoding($string, 'UTF-8', 'UTF-8');

    // Replace newlines, tabs etc. with space
    $string = preg_replace('/\s+/', ' ', $string);

    // Remove all non-alphanumeric characters (keep spaces)
    $string = preg_replace('/[^A-Za-z0-9 ]+/', '', $string);

    // Collapse multiple spaces again (in case special chars left extra spaces)
    $string = preg_replace('/\s+/', ' ', $string);

    // Trim
    return trim($string);
}

if($type == 1){
	$strWhere .= " And (Description LIKE '%Money out%' || Description LIKE '%Rebate%')";
	$txtlqry .= "&type=1";
}
if(isset($_REQUEST['txtFromDt']))
{
	$dtFrom = isset($_REQUEST['txtFromDt']) ? $_REQUEST['txtFromDt'] : '';
	$dtTo = isset($_REQUEST['txtToDt']) ? $_REQUEST['txtToDt'] : '';
	if($dtFrom != '' && $dtTo != '')
	{
			$strWhere .= " And DATE(HistoryDtTm) >= '$dtFrom' AND DATE(HistoryDtTm) <= '$dtTo'";
			$txtlqry .= "&txtFromDt=$dtFrom&txtToDt=$dtTo";
	}
	else
	{
		if($dtFrom != '')
		{
			$strWhere .= " AND DATE(HistoryDtTm) >= '$dtFrom'";
			$txtlqry .= "&txtFromDt=$dtFrom";
		}
		if($dtTo!= '')
		{
			$strWhere .= " AND DATE(HistoryDtTm) <= '$dtTo'";
			$txtlqry .= "&txtToDt=$dtTo";
		}
	}
}

if(isset($_REQUEST['userId']) && $_REQUEST['userId'] != '')
{
	include("include/php/db_c_n_f_g.php");
	include("include/php/cd14db.class.php");
	$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
	include 'include/php/functions.php';
	$str = '';
	$str .= "Description,Comments,Credit,Debit,CreditsLeft,Fee,Date,Status\n";
	
	$rsHistory = $objDBCD14->query("SELECT Description, Comments, Credits, CreditsLeft, Fee, DATE(HistoryDtTm) AS HistoryDtTm FROM tbl_gf_customer_statement WHERE CustomerId = '$userId' $strWhere ORDER BY HistoryId DESC");
	$count = $objDBCD14->numRows($rsHistory);
	
	$totalMoneyOut = 0;
	$totalMoneyOutFee = 0;
	
	$objDBCD14->close();
	$rows = [];
	while ($row = $objDBCD14->fetchNextObject($rsHistory)) {
		$rows[] = $row;
	}

	$totalMoneyOut = 0;
	$totalMoneyOutFee = 0;
	
	$rowCount = count($rows);
	for ($i = 0; $i < count($rows); $i++) {
		$row      = $rows[$i];
		$prevRow  = $i > 0 ? $rows[$i - 1] : null;
		$nextRow  = $i < count($rows) - 1 ? $rows[$i + 1] : null;

		// Words that mean credit/debit
		$rebatetWords = ["Rebated Funds", "Money out", "Rebate", "Rejected Store Order Invoice"]; 
		$creditWords  = ["Add funds", "Add Store", "Money In"];  

		$credit   = false;
		$credited = $debited = '';

		$description = $row->Description ?? '';
		$comments    = $row->Comments ?? '';

		// Combine text to search in both columns
		$searchText = $description . ' ' . $comments;

		foreach ($creditWords as $word) {
			// Special case: "Add funds" should check only description
			if ($word == 'Add funds') {
				$searchText = $description;
			}

			if (stripos($searchText, $word) !== false) {
				$credit = true;
				break; // stop once found
			}
		}

		if ($credit) {
			$credited = $row->Credits;
		} else {
			$debited = $row->Credits;
		}

		$row->TransactionType = $credit == true ? 1 : 2;
		$trStyle = 'green';

		$note = ' All good';
		// ✅ Instead of prevRow, we now check NEXT row if exists
		if ($i + 1 < $rowCount) {
			$nextRow = $rows[$i + 1];

			$currentCreditsLeft = $row->CreditsLeft;
			$currentCredits     = $row->Credits;

			$nextCreditsLeft    = $nextRow->CreditsLeft;

			if ($row->TransactionType == 1) { 
				// Add credits
				$expected = $nextCreditsLeft + $currentCredits;

				if (abs($currentCreditsLeft - $expected) > 0.005) { 
					$trStyle = 'red';
					$note = 'Mismatch - Current ' . round($currentCreditsLeft, 2) . 
							' | Should be ' . round($expected, 2);
				}

			} else if ($row->TransactionType == 2) {
				// Debit credits
				$expected = $nextCreditsLeft - $currentCredits;

				if (abs($currentCreditsLeft - $expected) > 0.005) { 
					$trStyle = 'red';
					$note = 'Mismatch - Current ' . round($currentCreditsLeft, 2) . 
							' | Should be ' . round($expected, 2);
				}
			}

			if($row->Description == $nextRow->Description){
				$trStyle = 'red';
				$note = 'Duplicate record';
			}
		}

		// in case of Type dropdown select payout then we need to hide row red logic.
		if ($type == 1) {
			$note    = '';
		}
		
		//$note = '';
		// Totals
		$totalMoneyOut    += $row->Credits;
		$totalMoneyOutFee += $row->Fee;

		// Output
		$dtTm = $row->HistoryDtTm;
		$str .= cleanString($row->Description) . ",";
		$str .= cleanString($row->Comments) . ",";
		$str .= $credited . ",";
		$str .= $debited . ",";
		$str .= $row->CreditsLeft . ",";
		$str .= $row->Fee . ",";
		$str .= $dtTm . ",";
		$str .= $note . "," . "\n";
	}
	
	$str .= ",";
	$str .= ",";
	$str .= ",";
	$str .= 'Total: ' .$totalMoneyOut. ",";
	$str .= ",";
	$str .= 'Total Fee: ' .$totalMoneyOutFee. ",";
	$str .= ",";
	$str .= ",";
		
	header("Pragma: public");
	header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
	header('Content-Disposition: attachment; filename="MoneyTransferStatements-'.date('Y-m-d').'-'.$count.'.csv"');
	print($str);
}
?>