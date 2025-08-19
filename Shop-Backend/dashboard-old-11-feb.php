<style>
    .row{
        display: flex;
        flex-wrap: wrap;
    }
    .align-items-center{
        align-items: center;
    }
</style>

<?php
include 'header.php';
$today = date ("Y-m-d");
$currDt = $today;
$totalRequestsToday = 0;
$codesAvailableToday = 0;
$codesNotAvailableToday = 0;
$codesInProcessToday = 0;;

$row = $objDBCD14->queryUniqueObject("SELECT SUM( IF( ByAdmin = '1', 1, 0 ) ) AS `AdminInvoices`, SUM( IF( ByAdmin = '0', 1, 0 ) ) AS `UserInvoices` FROM tbl_gf_order_payments WHERE PaymentStatus = '1'");

$PENDING_INV = $row->UserInvoices == '' ? 0 : $row->UserInvoices;
$PENDING_INV_ADMIN = $row->AdminInvoices == '' ? 0 : $row->AdminInvoices;
$html = '';
include 'bckdmenu.php';
//$showDashboard = false;

$TD_INV_CREDITS = 0;
$rowTotalSumToday = $objDBCD14->queryUniqueObject("SELECT SUM(OrderPrice) AS TotalBalance FROM tbl_gf_order_payments A  WHERE A.PaymentStatus = 2 AND DATE(PaymentDtTm) = CURDATE()");
$TD_INV_CREDITS = isset($rowTotalSumToday->TotalBalance) ? $rowTotalSumToday->TotalBalance : 0;

$MN_INV_CREDITS = $MN_INV_PAID = 0;
$rsMnInv = $objDBCD14->queryUniqueObject("SELECT SUM(OrderPrice) AS TotalBalance , Count(OrderPaymentId) as totalMonthlyPaid FROM tbl_gf_order_payments A  WHERE A.PaymentStatus = 2 AND MONTH(PaymentDtTm) = MONTH(CURRENT_DATE())
AND YEAR(PaymentDtTm) = YEAR(CURRENT_DATE())");
$MN_INV_CREDITS = isset($rsMnInv->TotalBalance) ? $rsMnInv->TotalBalance : 0;
$MN_INV_PAID = isset($rsMnInv->totalMonthlyPaid) ? $rsMnInv->totalMonthlyPaid : 0;

$YR_INV_CREDITS = $YR_INV_PAID = 0;
$rsYrInv = $objDBCD14->queryUniqueObject("SELECT SUM(OrderPrice) AS TotalBalance , Count(OrderPaymentId) as totalYearlyPaid FROM tbl_gf_order_payments A  WHERE A.PaymentStatus = 2 AND YEAR(PaymentDtTm) = YEAR(CURRENT_DATE()) ");
$YR_INV_CREDITS = isset($rsYrInv->TotalBalance) ? $rsYrInv->TotalBalance : 0;
$YR_INV_PAID = isset($rsYrInv->totalYearlyPaid) ? $rsYrInv->totalYearlyPaid : 0;

$rsHistory = $objDBCD14->queryUniqueObject("SELECT Count(HistoryId) as TotalPayout FROM tbl_gf_customer_statement WHERE CustomerId != ''  And (Description LIKE '%Money out%' || Description LIKE '%Rebate%') AND DATE(HistoryDtTm) = CURDATE() ORDER BY HistoryId DESC");
$moneyOut = isset($rsHistory->TotalPayout) ? $rsHistory->TotalPayout : 0;

$rsInvoices = $objDBCD14->query("SELECT * FROM tbl_gf_order_payments A  WHERE DATE(PaymentDtTm) = CURDATE()");
$unpaidCInvToday = $paidAInvToday = $revAInvToday = $skipAInvToday = $rejAInvToday = $refAInvToday = $unpaidCInvTodayOrder = $paidAInvTodayOrder = $pckgAInvToday = 0;
while($row = $objDBCD14->fetchNextObject($rsInvoices))
{
	if($row->OrderNoAtMerchant){
		if($row->PaymentStatus == 1)
		{
			$unpaidCInvTodayOrder++;
		}
		else if($row->PaymentStatus == 2)
		{
			$paidAInvTodayOrder++;
		}
	}
	else{
		if($row->PaymentStatus == 1)
		{
			$unpaidCInvToday++;
		}
		else if($row->PaymentStatus == 2)
		{
			$paidAInvToday++;
		}
		else if($row->PaymentStatus == 3)
		{
			$rejAInvToday++;
		}
		else if($row->PaymentStatus == 4)
		{
			$refAInvToday++;
		}
		else if($row->PaymentStatus == 5)
		{
			$revAInvToday++;
		}
		
		if($row->IsSkip == 1 && $row->PaymentStatus == 1){
			$skipAInvToday++;
		}
		if($row->IsPckgPurchase > 0){
			$pckgAInvToday++;
		}
	}
}
$totalTotalInv = ($unpaidCInvToday + $revAInvToday + $refAInvToday + $paidAInvToday);
$totalTotalInvOrder = ($unpaidCInvTodayOrder + $paidAInvTodayOrder);

$rsInvoicesReview = $objDBCD14->queryUniqueObject("SELECT Count(OrderPaymentId) as totalReview FROM tbl_gf_order_payments A WHERE PaymentStatus = 5 AND ( OrderNoAtMerchant = '' || OrderNoAtMerchant = 0)");
$rsInvoicesReviewCount = isset($rsInvoicesReview->totalReview) ? $rsInvoicesReview->totalReview : 0;

$rsInvoicesSkip = $objDBCD14->queryUniqueObject("SELECT Count(OrderPaymentId) as totalSkip FROM tbl_gf_order_payments A WHERE PaymentStatus = 1 AND IsSkip = 1 AND ( OrderNoAtMerchant = '' || OrderNoAtMerchant = 0)");
$rsInvoicesSkipCount = isset($rsInvoicesSkip->totalSkip) ? $rsInvoicesSkip->totalSkip : 0;


$rowTotalSumUnPaidClient = $objDBCD14->queryUniqueObject("SELECT SUM(OrderPrice) AS TotalBalance FROM tbl_gf_order_payments A WHERE A.PaymentStatus = 1 AND  A.ByAdmin = 0");
$rowTotalSumUnPaidClientSum = isset($rowTotalSumUnPaidClient->TotalBalance) ? $rowTotalSumUnPaidClient->TotalBalance : 0;

$rowTotalSumUnPaidAdmin = $objDBCD14->queryUniqueObject("SELECT SUM(OrderPrice) AS TotalBalance FROM tbl_gf_order_payments A WHERE A.PaymentStatus = 1 AND A.ByAdmin = 1");
$rowTotalSumUnPaidAdminSum = isset($rowTotalSumUnPaidAdmin->TotalBalance) ? $rowTotalSumUnPaidAdmin->TotalBalance : 0;


$newOrdersToday = $newCompletedToday = 0;
$qryOrders = "SELECT so.* FROM tbl_gf_store_services as ss
LEFT JOIN tbl_gf_store_order_items as oi on oi.ServiceId = ss.Id
LEFT JOIN tbl_gf_store_orders as so on oi.OrderId = so.Id 
LEFT JOIN tbl_gf_customers c on ss.CustId = c.CustomerId WHERE DATE(so.RequestedAt) = CURDATE() ";
$rsOrders = $objDBCD14->query($qryOrders);

$countOrders = $objDBCD14->numRows($rsOrders);
if($countOrders != 0)
{
	$i = 0;
	while($row = $objDBCD14->fetchNextObject($rsOrders))
	{
		if($row->OrderStatusId == 1)
		{
			$newOrdersToday++;
		}
		else if($row->OrderStatusId == 2)
		{
			$newCompletedToday++;
		}
	}
}	

$OrderMonth = $OrderYear = 0;
$rsMnInvOrder = $objDBCD14->queryUniqueObject("SELECT SUM(OrderPrice) AS TotalBalance , Count(OrderPaymentId) as totalMonthlyPaid FROM tbl_gf_order_payments A  WHERE A.PaymentStatus = 2 AND OrderNoAtMerchant > 0 AND MONTH(PaymentDtTm) = MONTH(CURRENT_DATE())");
$OrderMonth = isset($rsMnInvOrder->totalMonthlyPaid) ? $rsMnInvOrder->totalMonthlyPaid : 0;

$rsYrInvOrder = $objDBCD14->queryUniqueObject("SELECT SUM(OrderPrice) AS TotalBalance , Count(OrderPaymentId) as totalYearlyPaid FROM tbl_gf_order_payments A  WHERE A.PaymentStatus = 2 AND OrderNoAtMerchant > 0  AND YEAR(PaymentDtTm) = YEAR(CURRENT_DATE()) ");
$OrderYear = isset($rsYrInvOrder->totalYearlyPaid) ? $rsYrInvOrder->totalYearlyPaid : 0;

$PckgMonth = $PckgUnPaid = $PckgYear = 0;
$rsMnInvPckg = $objDBCD14->queryUniqueObject("SELECT SUM(OrderPrice) AS TotalBalance , Count(OrderPaymentId) as totalMonthlyPaid FROM tbl_gf_order_payments A  WHERE A.PaymentStatus = 2 AND IsPckgPurchase > 0 AND MONTH(PaymentDtTm) = MONTH(CURRENT_DATE())
AND YEAR(PaymentDtTm) = YEAR(CURRENT_DATE())");
$PckgMonth = isset($rsMnInvPckg->totalMonthlyPaid) ? $rsMnInvPckg->totalMonthlyPaid : 0;

$rsYrInvPckg = $objDBCD14->queryUniqueObject("SELECT SUM(OrderPrice) AS TotalBalance , Count(OrderPaymentId) as totalYearlyPaid FROM tbl_gf_order_payments A  WHERE A.PaymentStatus = 2 AND IsPckgPurchase > 0  AND YEAR(PaymentDtTm) = YEAR(CURRENT_DATE()) ");
$PckgYear = isset($rsYrInvPckg->totalYearlyPaid) ? $rsYrInvPckg->totalYearlyPaid : 0;


$rsTdInvPckg = $objDBCD14->queryUniqueObject("SELECT SUM(OrderPrice) AS TotalBalance , Count(OrderPaymentId) as totalTdPaid FROM tbl_gf_order_payments A  WHERE A.PaymentStatus = 2 AND IsPckgPurchase > 0  AND DATE(PaymentDtTm) = CURDATE() ");
$PckgTd = isset($rsTdInvPckg->totalTdPaid) ? $rsTdInvPckg->totalTdPaid : 0;

$rsMnInvPckgUnpaid = $objDBCD14->queryUniqueObject("SELECT SUM(OrderPrice) AS TotalBalance , Count(OrderPaymentId) as totalUnPaidToday FROM tbl_gf_order_payments A  WHERE A.PaymentStatus = 1 AND IsPckgPurchase > 0 AND  DATE(PaymentDtTm) = CURDATE() ");
$PckgUnPaid = isset($rsMnInvPckgUnpaid->totalUnPaidToday) ? $rsMnInvPckgUnpaid->totalUnPaidToday : 0;


$qry2 = "SELECT PaymentId, OrderId, A.FirstName, A.LastName, A.Email, A.OrderStatusId, D.PaymentStatus,E.PaymentStatus as PaymentStatusTxt, OrderStatus, DATE(RequestedAt) AS RequestedAt, A.Email, OrderAmount, D.Vat, D.Flat, A.Currency, Mobile, PaymentId, A.ShippingAmount, CartAmount, PaymentFee FROM tbl_gf_orders A, tbl_gf_order_status C, tbl_gf_order_payments D, tbl_gf_payment_status E WHERE A.PaymentId = D.OrderPaymentId AND A.OrderStatusId = C.OrderStatusId  AND D.PaymentStatus = E.PaymentStatusId AND DATE(RequestedAt) = CURDATE() ORDER BY OrderId DESC";


$rsCodes = $objDBCD14->query($qry2);
$countShopOrders = $objDBCD14->numRows($rsCodes);
if($countShopOrders != 0)
{
	$i = 0;
	while($row = $objDBCD14->fetchNextObject($rsCodes))
	{
		
	}
}

$rsP2P = $objDBCD14->query("SELECT UniqueCode FROM `tbl_gf_customer_statement` WHERE DATE(HistoryDtTm) = CURDATE() AND IsTransfer = 1 GROUP BY UniqueCode ORDER BY HistoryId DESC");
$rsP2PToday = $objDBCD14->numRows($rsP2P);
	
$rsWithDraws = $objDBCD14->queryUniqueObject("SELECT Count(OrderPaymentId) as totalWithdrawToday FROM tbl_gf_order_payments A  WHERE IsWithDraw = 1  AND PaymentStatus = 5");
$rsWithDraws = isset($rsWithDraws->totalWithdrawToday) ? $rsWithDraws->totalWithdrawToday : 0;


$rsTckts = $objDBCD14->queryUniqueObject("SELECT Count(TicketId) as totalOpenTickets FROM `tbl_gf_tickets` WHERE `StatusId` = 1 AND `IsNotification` = 0 ");
$rsTcktsOpen = isset($rsTckts->totalOpenTickets) ? $rsTckts->totalOpenTickets : 0;
			 
if($showDashboard == true)
{
?>
	<link href="../assets/plugins/jquery-easy-pie-chart/jquery.easy-pie-chart.css" rel="stylesheet" type="text/css"/>
			<div class="row">
				<div class="col-md-12">
					<h3 class="page-title" style=" margin-bottom: 38px; ">
					<? echo $BE_LBL_4; ?></small>
					</h3>
                    <? if($html != '') { ?>
                        <ul class="page-breadcrumb breadcrumb">
                            <li style="font-size:20px; color:#6E1881;"><? echo $html; ?></li>
                        </ul>
                    <? } 
					
					  // Given a date in string format 
					$getDate = date('Y-m-d');
				  
					// Converting string to date
					$date = strtotime($getDate);
				   
					// Last date of current month.
					$lastGetDate = strtotime(date("Y-m-t", $date ));
					$lastDate = date("Y-m-d", $lastGetDate);

					?>
					
					<p align="" class="customBoxes">
						<a class="btn btn-default" href="einvoices.php?frmId=274&pMethodId=0&pStatusId=2&txtFromDt=<?php echo date('Y-m-d')?>&txtToDt=<?php echo date('Y-m-d')?>">Today Paid: <? echo $paidAInvToday+$paidAInvTodayOrder; ?></a>
						<a class="btn btn-default" href="einvoices.php?frmId=274&pMethodId=0&pStatusId=1&txtFromDt=<?php echo date('Y-m-d')?>&txtToDt=<?php echo date('Y-m-d')?>">Today Un Paid: <? echo $unpaidCInvToday; ?></a>
						<a class="btn btn-default" href="einvoices.php?frmId=274&pMethodId=0&pStatusId=2&txtFromDt=<?php echo date('Y-m').'-1'?>&txtToDt=<?php echo $lastDate; ?>"><? echo 'Completed This Month: ' . $MN_INV_PAID; ?></a>
						<a class="btn btn-default" href="einvoices.php?frmId=274&pMethodId=0&pStatusId=2&txtFromDt=<?php echo date('Y-m').'-1'?>&txtToDt=<?php echo date('Y').'-12-31'; ?>">Completed This Year: <? echo $YR_INV_PAID; ?></a>
					</p>
				</div>
			</div>
			<div class="row align-items-center">
            	<? include 'dashboard_chart.php';?>
			</div>
			<div class="clearfix"></div>
			<? include 'dashboard_orders.php'; ?>
            <? //include 'sixmonthsorders.php'; ?>
			
			<div class="row">
				<? //include 'dashboard_topdata.php'; ?>
				<? //include 'dashboard_activities.php'; ?>
			</div>
			<div class="clearfix"></div>
		</div>
	</div>
</div>

<div class="footer">
	<div class="footer-inner">
		 <? 
			if(isset($_SESSION['CopyRights'])){
				echo $_SESSION['CopyRights'] == '' ? '2014 &copy; GSM Fusion by GSM Genie' : $_SESSION['CopyRights']; 
			}
		?>	
	</div>
	<div class="footer-tools">
		<span class="go-top">
			<i class="fa fa-angle-up"></i>
		</span>
	</div>
</div>
<? } ?>

<!--[if lt IE 9]>
<script src="../assets/plugins/respond.min.js"></script>
<script src="../assets/plugins/excanvas.min.js"></script> 
<![endif]-->
<script src="../assets/plugins/jquery-1.10.2.min.js" type="text/javascript"></script>
<script src="../assets/plugins/jquery-migrate-1.2.1.min.js" type="text/javascript"></script>
<script src="../assets/plugins/jquery-ui/jquery-ui-1.10.3.custom.min.js" type="text/javascript"></script>
<script src="../assets/plugins/bootstrap/js/bootstrap.min.js" type="text/javascript"></script>
<script src="../assets/plugins/bootstrap-hover-dropdown/twitter-bootstrap-hover-dropdown.min.js" type="text/javascript"></script>
<script src="../assets/plugins/jquery-slimscroll/jquery.slimscroll.min.js" type="text/javascript"></script>
<script src="../assets/plugins/jquery.blockui.min.js" type="text/javascript"></script>
<script src="../assets/plugins/jquery.cokie.min.js" type="text/javascript"></script>
<script src="../assets/plugins/uniform/jquery.uniform.min.js" type="text/javascript"></script>
<script src="../assets/plugins/jquery.pulsate.min.js" type="text/javascript"></script>
<!-- IMPORTANT! fullcalendar depends on jquery-ui-1.10.3.custom.min.js for drag & drop support -->
<script src="../assets/plugins/jquery-easy-pie-chart/jquery.easy-pie-chart.js" type="text/javascript"></script>
<script src="../assets/plugins/jquery.sparkline.min.js" type="text/javascript"></script>
<script src="../assets/scripts/app.js" type="text/javascript"></script>
<script src="../assets/scripts/charts.js"></script>
<script src="../assets/scripts/index.js" type="text/javascript"></script>
<script src="../assets/scripts/tasks.js" type="text/javascript"></script>
<script language="javascript" src="include/js/modules/dashboard.js?v=<?=filemtime('include/js/modules/dashboard.js');?>"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootbox.js/4.4.0/bootbox.min.js"></script>

<script>

var url = "<?php echo $actual_link = "https://$_SERVER[HTTP_HOST]"; ?>";
var link = url+'/generate_token.php';
function connectTelegram() {
	
	$.post(link, function(token){
		bootbox.alert({
			title: "Connect Telegram",
			message: token,
		});
	});
	return false;
}

jQuery(document).ready(function() {    
   App.init();
   Index.init();
   Index.initCharts();
   Index.initMiniCharts();
   Index.initIntro();
   Tasks.initDashboardWidget();
   
});

if (navigator.userAgent.indexOf('Mac OS X') != -1) {
  $("#chart_div").css("width","1000px");
} else {
  $("#chart_div").css("width","1020px");
}

</script>
</body>
</html>
<?php $objDBCD14->close(); ?>
