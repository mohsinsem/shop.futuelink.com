<style>
    .row{
        display: flex;
        flex-wrap: wrap;
    }
    .align-items-center{
        align-items: center;
    }
	.col-sm-12 h3{
		margin-top: 5px;
		font-size: 20px;
	}
	.card {
		box-shadow: 0 0 0.875rem 0 rgba(33,37,41,.05);
		margin-bottom: 24px;
		--bs-card-spacer-y: 0.4rem;
		--bs-card-spacer-x: 1.25rem;
		--bs-card-title-spacer-y: 0.5rem;
		--bs-card-title-color: #939ba2;
		--bs-card-subtitle-color: ;
		--bs-card-border-width: 0;
		--bs-card-border-color: transparent;
		--bs-card-border-radius: 0.25rem;
		--bs-card-box-shadow: ;
		--bs-card-inner-border-radius: 0.25rem;
		--bs-card-cap-padding-y: 1rem;
		--bs-card-cap-padding-x: 1.25rem;
		--bs-card-cap-bg: #fff;
		--bs-card-cap-color: ;
		--bs-card-height: ;
		--bs-card-color: ;
		--bs-card-bg: #fff;
		--bs-card-img-overlay-padding: 1rem;
		--bs-card-group-margin: 12px;
		word-wrap: break-word;
		background-clip: border-box;
		background-color: var(--bs-card-bg);
		border: var(--bs-card-border-width) solid var(--bs-card-border-color);
		border-radius: var(--bs-card-border-radius);
		color: var(--bs-body-color);
		display: flex;
		flex-direction: column;
		height: var(--bs-card-height);
		min-width: 0;
		position: relative;
	}
	.card-body {
		color: var(--bs-card-color);
		flex: 1 1 auto;
		padding: var(--bs-card-spacer-y) var(--bs-card-spacer-x);
	}

	.content {
		margin-top: -15px;
		padding: 1.5rem 1.5rem 0.5rem;;
		direction: ltr;
		flex: 1;
		max-width: 100vw;
		background: #f5f7fb;
	}
	.card-title {
		color: #939ba2 !important;
		font-weight: 600 !important;
		
		color: var(--bs-card-title-color);
		margin-bottom: var(--bs-card-title-spacer-y);

		padding: 0px 15px !important;
    	font-size: 14px !important !important;
		margin-top: 3px;
	}
	.col-auto {
		flex: 0 0 auto;
		width: auto;
	}
	.stat {
		align-items: center;
		background: #d3e2f7;
		border-radius: 50% !important;
		color: #3b7ddd !important;
		display: flex;
		height: 20px;
		justify-content: center;
		width: 20px;
		margin-right: 15px;
	}
	.mb-3 {
		margin-bottom: 4px!important;
	}

	.mt-1 {
		margin-top: 0px !important;
		font-weight: 600 !important;
		font-size: 17px;
	}
	.mt-0 {
		margin-top: 0!important;
	}
	.col {
		flex: 1 0 0%;
	}
	.customBoxes {
		margin-left: 14px !important;
		display: flex !important;
    	width: 97% !important;
	}	
	.customBoxes > .btn{
		flex: 1;
	}
	.customBoxes > .btn:not(:first-child) {
		margin-left: 5px !important;
	}
	#chart_div {
		margin-left: -8%;
	}
	#chart_div svg{
		width: 80% !important;
	}
	.card.bg-info {
		background: #5bc0de;
		color: #fff !important;
	}
</style>

<?php
include 'header.php';

include 'bckdmenu.php';

$today = date ("Y-m-d");
$currDt = $today;
$totalRequestsToday = 0;
$codesAvailableToday = 0;
$codesNotAvailableToday = 0;
$codesInProcessToday = 0;;
	
$rsInvoicesTd = $objDBCD14->queryUniqueObject("SELECT 
SUM(CASE WHEN PaymentStatus = 1 THEN OrderPrice ELSE 0 END) AS TotalUnPaid, 
SUM(CASE WHEN PaymentStatus = 2 THEN OrderPrice ELSE 0 END) AS TotalPaid, 
SUM(CASE WHEN PaymentStatus = 1 THEN 1 ELSE 0 END) AS UnPaidCount, 
SUM(CASE WHEN PaymentStatus = 2 THEN 1 ELSE 0 END) AS PaidCount 
FROM tbl_gf_order_payments A WHERE DATE(PaymentDtTm) = CURDATE()");


$rsInvoicesMnth = $objDBCD14->queryUniqueObject("SELECT 
SUM(CASE WHEN PaymentStatus = 2 AND YEAR(PaymentDtTm) = YEAR(CURDATE()) AND MONTH(PaymentDtTm) = MONTH(CURDATE()) THEN 1 ELSE 0 END) AS TotalPaidThisMonth, 
SUM(CASE WHEN PaymentStatus = 2 AND YEAR(PaymentDtTm) = YEAR(CURDATE()) AND MONTH(PaymentDtTm) = MONTH(CURDATE()) THEN OrderPrice ELSE 0 END) AS TotalPaidAmountThisMonth, 

SUM(CASE WHEN PaymentStatus = 2 AND YEAR(PaymentDtTm) = YEAR(CURDATE())  THEN 1 ELSE 0 END) AS TotalPaidThisYear, 
SUM(CASE WHEN PaymentStatus = 2 AND YEAR(PaymentDtTm) = YEAR(CURDATE())  THEN OrderPrice ELSE 0 END) AS TotalPaidAmountThisYear

FROM tbl_gf_order_payments A WHERE PaymentStatus = 2");

$qryOrders = $objDBCD14->queryUniqueObject("SELECT 
SUM(CASE WHEN PaymentStatus = 1 AND DATE(so.RequestedAt) = CURDATE() THEN 1 ELSE 0 END) AS UnPaidTdOrdersCount, 

SUM(CASE WHEN PaymentStatus = 2 AND DATE(so.RequestedAt) = CURDATE() THEN 1 ELSE 0 END) AS PaidTdOrdersCount,


SUM(CASE WHEN PaymentStatus = 2 AND OrderStatusId = 1 AND DATE(so.RequestedAt) = CURDATE() THEN 1 ELSE 0 END) AS TodayNewOrders, 
SUM(CASE WHEN PaymentStatus = 2 AND OrderStatusId = 1 AND DATE(so.RequestedAt) = CURDATE() THEN 1 ELSE 0 END) AS TodayNewOrders, 

SUM(CASE WHEN PaymentStatus = 2 AND OrderStatusId = 2 AND DATE(so.RequestedAt) = CURDATE() THEN 1 ELSE 0 END) AS TodayCompletedOrders, 
SUM(CASE WHEN PaymentStatus = 2 AND OrderStatusId = 2 AND YEAR(PaymentDtTm) = YEAR(CURDATE()) AND MONTH(PaymentDtTm) = MONTH(CURDATE()) THEN 1 ELSE 0 END) AS MonthCompletedOrders, 
SUM(CASE WHEN PaymentStatus = 2 AND OrderStatusId = 2 AND YEAR(PaymentDtTm) = YEAR(CURDATE()) THEN 1 ELSE 0 END) AS YearCompletedOrders, 

SUM(CASE WHEN PaymentStatus = 2 THEN so.OrderAmount ELSE 0 END) AS TotalPaidAmount
FROM tbl_gf_store_orders as so
LEFT JOIN tbl_gf_order_payments as op on so.InvoiceId = op.OrderPaymentId");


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


$rowTotalSumUnPaidClient = $objDBCD14->queryUniqueObject("SELECT SUM(OrderPrice) AS TotalBalance FROM tbl_gf_order_payments A WHERE A.PaymentStatus = 1 AND  A.ByAdmin = 0");
$rowTotalSumUnPaidClientSum = isset($rowTotalSumUnPaidClient->TotalBalance) ? $rowTotalSumUnPaidClient->TotalBalance : 0;

$showDashboard = true;
if($showDashboard == true)
{
?>
	<link href="../assets/plugins/jquery-easy-pie-chart/jquery.easy-pie-chart.css" rel="stylesheet" type="text/css"/>
			<div class="row content">
				<div class="col-sm-9">
					<div class="w-100">
						<div class="row">

							<div class="col-sm-12">
								<h3 style=" margin-top: 0px; "><strong>Payments/ Invoices</strong></h3>
							</div>

							<p align="" class="customBoxes" style=" margin-bottom: 12px; ">
								<a class="btn btn-default" href="einvoices.php?frmId=274&pMethodId=0&pStatusId=2&txtFromDt=<?php echo date('Y-m-d')?>&txtToDt=<?php echo date('Y-m-d')?>">Today Paid: <? echo $rsInvoicesTd->PaidCount; ?></a>

								<a class="btn btn-default" href="einvoices.php?frmId=274&pMethodId=0&pStatusId=1&txtFromDt=<?php echo date('Y-m-d')?>&txtToDt=<?php echo date('Y-m-d')?>">Today Un Paid: <? echo $rsInvoicesTd->UnPaidCount; ?></a>

								<a class="btn btn-default" href="einvoices.php?frmId=274&pMethodId=0&pStatusId=2&txtFromDt=<?php echo date('Y-m').'-1'?>&txtToDt=<?php echo $lastDate; ?>"><? echo 'Completed This Month: ' . $rsInvoicesMnth->TotalPaidThisMonth; ?></a>

								<a class="btn btn-default" href="einvoices.php?frmId=274&pMethodId=0&pStatusId=2&txtFromDt=<?php echo date('Y-m').'-1'?>&txtToDt=<?php echo date('Y').'-12-31'; ?>">Completed This Year: <? echo $rsInvoicesMnth->TotalPaidThisYear; ?></a>
							</p>

							<div class="col-sm-4">
								<div class="card bg-info">
									<div class="card-body">
										<div class="row">
											<div class="col mt-0">
												<h5 class="card-title text-white" style="color: #fff !important;">Todays Income</h5>
											</div>

											<div class="col-auto">
												<div class="stat text-primary">
												<svg xmlns="http://www.w3.org/2000/svg" width="24" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-dollar-sign align-middle"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
												</div>
											</div>
										</div>
										<h1 class="mt-1 mb-3"><? echo Round($rsInvoicesTd->TotalPaid); ?> USD</h1>
										<div class="mb-0">
										</div>
									</div>
								</div>
							</div>

							
							<div class="col-sm-4">
								<div class="card">
									<div class="card-body">
										<div class="row">
											<div class="col mt-0">
												<h5 class="card-title">This Month</h5>
											</div>

											<div class="col-auto">
												<div class="stat text-primary">
												<svg xmlns="http://www.w3.org/2000/svg" width="24" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-dollar-sign align-middle"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
												</div>
											</div>
										</div>
										<h1 class="mt-1 mb-3"><? echo Round($rsInvoicesMnth->TotalPaidAmountThisMonth); ?> USD</h1>
										<div class="mb-0">
										</div>
									</div>
								</div>
							</div>

							
							<div class="col-sm-4">
								<div class="card">
									<div class="card-body">
										<div class="row">
											<div class="col mt-0">
												<h5 class="card-title">This Year</h5>
											</div>

											<div class="col-auto">
												<div class="stat text-primary">
												<svg xmlns="http://www.w3.org/2000/svg" width="24" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-dollar-sign align-middle"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
												</div>
											</div>
										</div>
										<h1 class="mt-1 mb-3"><? echo Round($rsInvoicesMnth->TotalPaidAmountThisYear); ?> USD</h1>
										<div class="mb-0">
										</div>
									</div>
								</div>
							</div>

							

							<div class="col-sm-12">
								<h3 style="margin-top: 20px;"><strong>Store Orders</strong></h3>
							</div>

							<p align="" class="customBoxes">
								<a class="btn btn-info" href="einvoices.php?frmId=274&pMethodId=0&pStatusId=2&txtFromDt=<?php echo date('Y-m-d')?>&txtToDt=<?php echo date('Y-m-d')?>">Today New Orders: <? echo $qryOrders->TodayNewOrders; ?></a>

								<a class="btn btn-default" href="einvoices.php?frmId=274&pMethodId=0&pStatusId=1&txtFromDt=<?php echo date('Y-m-d')?>&txtToDt=<?php echo date('Y-m-d')?>">Today Completed Orders: <? echo $qryOrders->TodayCompletedOrders; ?></a>

								<a class="btn btn-default" title="Completed This Month" href="einvoices.php?frmId=274&pMethodId=0&pStatusId=2&txtFromDt=<?php echo date('Y-m').'-1'?>&txtToDt=<?php echo $lastDate; ?>"><? echo 'This Month: ' . $qryOrders->MonthCompletedOrders; ?></a>

								<a class="btn btn-default" title="Completed This Year" href="einvoices.php?frmId=274&pMethodId=0&pStatusId=2&txtFromDt=<?php echo date('Y-m').'-1'?>&txtToDt=<?php echo date('Y').'-12-31'; ?>">This Year: <? echo $qryOrders->YearCompletedOrders; ?></a>
							</p>

							

							<? include 'dashboard_chart_new.php';?>

						</div>
					</div>
				</div>

				<div class="col-sm-3">
					<div >
						<h4 class="alert-heading" align="left" style="margin-top: 40px;"><strong>Frequently Used</strong></h4>
						<table class="" width="100%">
							<tbody>
								<tr height="35px;">
									<td>
										<a href="customers.php?frmId=26&amp;fTypeId=5" style="color:#3D3D3D; text-decoration:none;"><i class="fa fa-hand-o-right"></i>&nbsp;&nbsp;Clients</a>
									</td>
								</tr>
								<tr height="35px;">
									<td>
										<a href="einvoices_reports.php?frmId=353&amp;fTypeId=15" style="color:#3D3D3D; text-decoration:none;"><i class="fa fa-hand-o-right"></i>&nbsp;&nbsp;Gateway Reports</a>
									</td>
								</tr>
								<tr height="35px;">
									<td>
										<a href="tradings.php?frmId=358&amp;fTypeId=24" style="color:#3D3D3D; text-decoration:none;"><i class="fa fa-hand-o-right"></i>&nbsp;&nbsp;Manage Trading</a>
									</td>
								</tr>

								<tr height="35px;">
									<td>
										<a href="eorder_service_history.php?frmId=265&fTypeId=22" style="color:#3D3D3D; text-decoration:none;"><i class="fa fa-hand-o-right"></i>&nbsp;&nbsp;Store Orders</a>
									</td>
								</tr>

								
								<tr height="35px;">
									<td>
										<a href="einvoices.php?frmId=274&fTypeId=7" style="color:#3D3D3D; text-decoration:none;"><i class="fa fa-hand-o-right"></i>&nbsp;&nbsp;Invoices</a>
									</td>
								</tr>
								
							</tbody>
						</table>


						<h4 class="alert-heading" align="left" style="margin-top: 40px;"><strong>Actions To Do</strong></h4>
						<table class="table" width="100%">
							<tbody>
							<tr>
							<td width="20%">
								<a href="customermoneyoutstatement.php?frmId=362&fTypeId=15&txtFromDt=<? echo date('Y-m-d'); ?>">
									<span class="pull-left" style="font-size:16px; color:#3D3D3D;">
										<b><? echo $rsP2PToday; ?></b>
									</span>
								</a>
							</td>
							<td width="80%">P2P Transfer </td>
						</tr>
						<tr>
							<td width="20%">
								<a href="customerpayoutstatement.php?frmId=367&fTypeId=15&txtFromDt=<? echo date('Y-m-d'); ?>">
									<span class="pull-left" style="font-size:16px; color:#3D3D3D;">
										<b><? echo $moneyOut; ?></b>
									</span>
								</a>
							</td>
							<td width="80%">Withdrawals Reports</td>
						</tr>
						<tr>
							<td width="20%">
								<a href="customers_withdraws.php?frmId=355&fTypeId=7&pStatusId=5">
									<span class="pull-left" style="font-size:16px; color:#3D3D3D;">
										<b><? echo $rsWithDraws; ?></b>
									</span>
								</a>
							</td>
							<td width="80%">Payout</td>
						</tr>
						<tr>
							<td width="20%">
								<a href="einvoices.php?frmId=274&fTypeId=7&reviewInvoices=4">
									<span class="pull-left" style="font-size:16px; color:#3D3D3D;">
										<b><? echo $rsInvoicesSkipCount; ?></b>
									</span>
								</a>
							</td>
							<td width="80%">Skip Invoices</td>
						</tr>
						<tr>
							<td width="20%">
								<a href="einvoices.php?frmId=274&fTypeId=7&pStatusId=5">
									<span class="pull-left" style="font-size:16px; color:#3D3D3D;">
										<b><? echo $rsInvoicesReviewCount; ?></b>
									</span>
								</a>
							</td>
							<td width="80%">Review Invoices</td>
						</tr>
							
							</tbody>
						</table>

							
						<table class="table" width="100%" style="margin-top: 30px;">
							<tbody>
							
							<tr>
								<td width="20%">
									<a href="tickets.php?frmId=52&fTypeId=12&sId=1">
										<span class="pull-left" style="font-size:16px; color:#3D3D3D;">
											<b><? echo number_format($rowTotalSumUnPaidClientSum,2); ?> USD</b>
										</span>
									</a>
								</td>
								<td width="80%">UnPaid Invoices By Admin</td>
							</tr>
							
							
							</tbody>
						</table>
					</div>
				</div>
			</div>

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

jQuery(document).ready(function() {    
   App.init();
   Index.init();
   Index.initCharts();
   Index.initMiniCharts();
   Index.initIntro();
   Tasks.initDashboardWidget();
   
});


function connectTelegram() {
	
	$.post(link, function(token){
		bootbox.alert({
			title: "Connect Telegram",
			message: token,
		});
	});
	return false;
}

if (navigator.userAgent.indexOf('Mac OS X') != -1) {
  $("#chart_div").css("width","1000px");
} else {
  $("#chart_div").css("width","1020px");
}

</script>
</body>
</html>
<?php $objDBCD14->close(); ?>
