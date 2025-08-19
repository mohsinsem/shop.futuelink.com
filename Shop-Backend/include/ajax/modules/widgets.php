<?php
//require('../../../switchlanguage.php');
include("../../php/db_c_n_f_g.php");
include("../../php/cd14db.class.php");
$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
include("../../php/functions.php");

require('../../php/startsession.php');

$msg = '';

$rsP2P = $objDBCD14->query("SELECT UniqueCode FROM `tbl_gf_customer_statement` WHERE DATE(HistoryDtTm) = CURDATE() AND IsTransfer = 1 GROUP BY UniqueCode ORDER BY HistoryId DESC");
$rsP2PToday = $objDBCD14->numRows($rsP2P);

$rsWithDraws = $objDBCD14->queryUniqueObject("SELECT Count(OrderPaymentId) as totalWithdrawToday FROM tbl_gf_order_payments A  WHERE IsWithDraw = 1  AND PaymentStatus = 5");
$rsWithDraws = isset($rsWithDraws->totalWithdrawToday) ? $rsWithDraws->totalWithdrawToday : 0;

$rsHistory = $objDBCD14->queryUniqueObject("SELECT Count(HistoryId) as TotalPayout FROM tbl_gf_customer_statement WHERE CustomerId != ''  And (Description LIKE '%Money out%' || Description LIKE '%Rebate%') AND DATE(HistoryDtTm) = CURDATE() ORDER BY HistoryId DESC");
$moneyOut = isset($rsHistory->TotalPayout) ? $rsHistory->TotalPayout : 0;

$rsInvoicesSkip = $objDBCD14->queryUniqueObject("SELECT Count(OrderPaymentId) as totalSkip FROM tbl_gf_order_payments A WHERE PaymentStatus = 1 AND IsSkip = 1 AND ( OrderNoAtMerchant = '' || OrderNoAtMerchant = 0)");
$rsInvoicesSkipCount = isset($rsInvoicesSkip->totalSkip) ? $rsInvoicesSkip->totalSkip : 0;

$rsInvoicesReview = $objDBCD14->queryUniqueObject("SELECT Count(OrderPaymentId) as totalReview FROM tbl_gf_order_payments A WHERE PaymentStatus = 5 AND ( OrderNoAtMerchant = '' || OrderNoAtMerchant = 0)");
$rsInvoicesReviewCount = isset($rsInvoicesReview->totalReview) ? $rsInvoicesReview->totalReview : 0;


$rowTotalSumUnPaidClient = $objDBCD14->queryUniqueObject("SELECT SUM(OrderPrice) AS TotalBalance FROM tbl_gf_order_payments A WHERE A.PaymentStatus = 1 AND  A.ByAdmin = 1");
$rowTotalSumUnPaidClientSum = isset($rowTotalSumUnPaidClient->TotalBalance) ? $rowTotalSumUnPaidClient->TotalBalance : 0;

$data['rsP2PToday'] 			= $rsP2PToday;
$data['rsWithDraws'] 	= $rsWithDraws;
$data['moneyOut'] 		= $moneyOut;
$data['rsInvoicesSkipCount'] = $rsInvoicesSkipCount;
$data['rsInvoicesReviewCount'] = $rsInvoicesReviewCount;
$data['rowTotalSumUnPaidClientSum'] = $rowTotalSumUnPaidClientSum . ' USD';

echo json_encode($data);
exit;
?>