<?php
include 'include/php/startsession.php';
ob_start();

$str = '';
$ids = '';

$userId = isset($_REQUEST['userId']) ? $_REQUEST['userId'] : 0;
$strWhere = $dtFrom = $dtTo = $type = '';
$txtlqry = "&cs.CustomerId=".$userId;

$type = isset($_REQUEST['type']) ? $_REQUEST['type'] : '0';
$invNo = isset($_REQUEST['invNo']) ? $_REQUEST['invNo'] : '';
$email = isset($_REQUEST['txtEmail']) ? $_REQUEST['txtEmail'] : '';


if(isset($_REQUEST))
{
        
    if($type == 1){
        $strWhere .= " AND (
            (cs.Description LIKE '%Money out%' OR cs.Description LIKE '%Rebate%')
            AND cs.Description NOT LIKE '%Cancel%'
            AND cs.Comments NOT LIKE '%payment is deducted from your balance%'
            -- AND cs.Comments NOT LIKE '%We rebated%Total credits deducted%'
            AND cs.Comments NOT LIKE '%disputed%'
            AND cs.Comments NOT LIKE '%duplicate%'
        )";
        $txtlqry .= "&type=1";
    }
    if($invNo != ''){
        $strWhere .= " And  (Description LIKE '%$invNo%' || cs.Comments LIKE '%$invNo%')";
        $txtlqry .= "&invNo=$invNo";
    }
    if($email!= '')
    {
        $strWhere .= " AND ct.UserName LIKE '%$email%'";
        $txtlqry .= "&txtEmail=".$email;
    }
    if(isset($_REQUEST['txtFromDt']))
    {
        $dtFrom = isset($_REQUEST['txtFromDt']) ? $_REQUEST['txtFromDt']: '';
        $dtTo = isset($_REQUEST['txtToDt']) ? $_REQUEST['txtToDt']: '';
        
        if($dtFrom != '')
        {
                $strWhere .= " And DATE(HistoryDtTm) >= '$dtFrom' ";
                $txtlqry .= "&txtFromDt=$dtFrom";
        }
        if($dtTo != '')
        {
                $strWhere .= " AND DATE(HistoryDtTm) <= '$dtTo'";
                $txtlqry .= "&txtToDt=$dtTo";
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
}

if(isset($_REQUEST))
{
	include("include/php/db_c_n_f_g.php");
	include("include/php/cd14db.class.php");
	$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
	include 'include/php/functions.php';
	$str .= "User Name, Description,Comments,Credits,CreditsLeft,Fee,Date\n";
	
	$rsHistory = $objDBCD14->query("SELECT ct.UserName, Description, cs.Comments, Credits, CreditsLeft, Fee, DATE(HistoryDtTm) AS HistoryDtTm FROM tbl_gf_customer_statement  cs LEFT JOIN tbl_gf_customers as ct ON cs.CustomerId = ct.CustomerId WHERE cs.CustomerId != '' $strWhere ORDER BY HistoryId DESC");
	
	$count = $objDBCD14->numRows($rsHistory);
	
	$totalMoneyOut = 0;
	$totalMoneyOutFee = 0;
	
    function cleanString($string) {
        // Trim leading/trailing spaces
        $string = trim($string);
        
        // Remove all special characters except spaces
        $string = preg_replace('/[^A-Za-z0-9 ]/', '', $string);
        
        // Replace multiple spaces/newlines/tabs with a single space
        $string = preg_replace('/\s+/', ' ', $string);
        
        return $string;
    }

	$objDBCD14->close();
	while($row = $objDBCD14->fetchNextObject($rsHistory))
	{
		$totalMoneyOut += $row->Credits;
		$totalMoneyOutFee+=$row->Fee;
				
        $oneLine = preg_replace('/\s+/', ' ', trim($row->Comments));

		$dtTm = $row->HistoryDtTm;
		$str .= $row->UserName . ",";
		$str .= preg_replace("/[^a-zA-Z0-9\s]/", "", cleanString($row->Description)) . ",";
		$str .= preg_replace("/[^a-zA-Z0-9\s]/", "", cleanString($oneLine)) . ",";
		$str .= $row->Credits . ",";
		$str .= $row->CreditsLeft . ",";
		$str .= $row->Fee . ",";
		$str .= $dtTm . ",". "\n";;
	}
	
	$str .= ",";
	$str .= ",";
	$str .= ",";
	$str .= 'Total: ' .$totalMoneyOut. ",";
	$str .= ",";
	$str .= 'Total Fee: ' .$totalMoneyOutFee. ",";
	$str .= ",";
		
	header("Pragma: public");
	header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
	header('Content-Disposition: attachment; filename="PayoutStatements-'.date('Y-m-d').'-'.$count.'.csv"');
	print($str);
}
?>