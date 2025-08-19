<style>
	.dropdown-toggle{
		min-width: 150px;
	}
	td{
		font-size: 14px;
	}
</style>
<?
$arrPayment = array();
$rsPaymentInvoices = $objDBCD14->query("SELECT SUM(OrderPrice) AS Orders, MONTH(PaymentDtTm) AS Month FROM tbl_gf_order_payments WHERE PaymentStatus = '2' AND  OrderNoAtMerchant = '' AND YEAR(PaymentDtTm) = YEAR('$currDt') GROUP BY MONTH(PaymentDtTm)");
while($row = $objDBCD14->fetchNextObject($rsPaymentInvoices))
{
	$arrPayment[$row->Month] = $row->Orders;
}

$arrPaymentShopOrders = array();
$rsShopOrdersInvoices = $objDBCD14->query("SELECT SUM(OrderPrice) AS Orders, MONTH(PaymentDtTm) AS Month FROM tbl_gf_order_payments WHERE PaymentStatus = '2' AND  OrderNoAtMerchant != '' AND YEAR(PaymentDtTm) = YEAR('$currDt') GROUP BY MONTH(PaymentDtTm)");
while($row = $objDBCD14->fetchNextObject($rsShopOrdersInvoices))
{
	$arrPaymentShopOrders[$row->Month] = $row->Orders;
}
?>
<div class="col-md-9 col-sm-9">
    <div class="portlet-body">
        <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
        <script type="text/javascript">
            google.charts.load('current', {'packages':['corechart']});
            google.charts.setOnLoadCallback(drawVisualization);
            
            function drawVisualization() {
            // Some raw data (not necessarily accurate)
            var data = google.visualization.arrayToDataTable([
              ['Year', 'Payments','E-commerece Orders'],
              ['Jan',  <? echo isset($arrPayment['1']) ? $arrPayment['1'] : 0;?>,  <? echo isset($arrPaymentShopOrders['1']) ? $arrPaymentShopOrders['1'] : 0;?>],
              ['Feb',  <? echo isset($arrPayment['2']) ? $arrPayment['2'] : 0;?>,  <? echo isset($arrPaymentShopOrders['2']) ? $arrPaymentShopOrders['2'] : 0;?>],
              ['Mar',  <? echo isset($arrPayment['3']) ? $arrPayment['3'] : 0;?>,  <? echo isset($arrPaymentShopOrders['3']) ? $arrPaymentShopOrders['3'] : 0;?>],
              ['Apr',  <? echo isset($arrPayment['4']) ? $arrPayment['4'] : 0;?>,  <? echo isset($arrPaymentShopOrders['4']) ? $arrPaymentShopOrders['4'] : 0;?>],
              ['May',  <? echo isset($arrPayment['5']) ? $arrPayment['5'] : 0;?>,  <? echo isset($arrPaymentShopOrders['5']) ? $arrPaymentShopOrders['5'] : 0;?>],
              ['Jun',  <? echo isset($arrPayment['6']) ? $arrPayment['6'] : 0;?>,  <? echo isset($arrPaymentShopOrders['6']) ? $arrPaymentShopOrders['6'] : 0;?>],
              ['Jul',  <? echo isset($arrPayment['7']) ? $arrPayment['7'] : 0;?>,  <? echo isset($arrPaymentShopOrders['7']) ? $arrPaymentShopOrders['7'] : 0;?>],
              ['Aug',  <? echo isset($arrPayment['8']) ? $arrPayment['8'] : 0;?>,  <? echo isset($arrPaymentShopOrders['8']) ? $arrPaymentShopOrders['8'] : 0;?>],
              ['Sep',  <? echo isset($arrPayment['9']) ? $arrPayment['9'] : 0;?>,  <? echo isset($arrPaymentShopOrders['9']) ? $arrPaymentShopOrders['9'] : 0;?>],
              ['Oct',  <? echo isset($arrPayment['10']) ? $arrPayment['10'] : 0;?>,  <? echo isset($arrPaymentShopOrders['10']) ? $arrPaymentShopOrders['10'] : 0;?>],
              ['Nov',  <? echo isset($arrPayment['11']) ? $arrPayment['11'] : 0;?>,  <? echo isset($arrPaymentShopOrders['11']) ? $arrPaymentShopOrders['11'] : 0;?>],
              ['Dec',  <? echo isset($arrPayment['12']) ? $arrPayment['12'] : 0;?>,  <? echo isset($arrPaymentShopOrders['12']) ? $arrPaymentShopOrders['12'] : 0;?>]
            ]);
            
            var options = {
                title: 'Annually Completed Payments',
				legend: 'none',
				hAxis: { minValue: 0, maxValue: 30},
				pointSize: 7,
			chartArea: {
				backgroundColor: {
				  fillOpacity: 0.1
				},
			},	
			backgroundColor: {
				fill: 'transparent',
				fillOpacity: 0.8
			  },
          series: {
                0: { 
					pointShape: 'circle', 
				},
                1: { 
					pointShape: 'circle', 
					color: '#2bc155'
				}
            },
				curveType: 'function',
				legend: { position: 'bottom' },
                colors: ['#7AB5EF']
                };
                var chart = new google.visualization.LineChart(document.getElementById('chart_div'));
                chart.draw(data, options);
            }
        </script>
		<div class="col-md-9 col-sm-9" style="">
            <div id="chart_div" style="height: 400px"></div>
		</div>
		
    </div>
	
	<div class="clearfix"></div>
        <!--<div class="portlet box blue">-->
		    <h4 align="center" style="margin-top: 40px;"><strong>Pending/Accepted Orders</strong></h4>
            <div class="portlet-body">
                <div class="row">
					  <div class="col-md-12" style="margin: 0 auto;/* width: 440px; */display: block;width: 322px;">
					        <div class="row">
					            <div class="col-md-6">
                                    <div class="easy-pie-chart">
                                        <div class="number transactions easyPieChart" data-percent="0" style="width: 75px; height: 75px; line-height: 75px;">
                                            <span>
                                                <? echo $countOrders; ?> 
        									</span>
                                        <canvas width="75" height="75"></canvas></div>
            
                                        <br/>
                                        
                                        <div class="btn-group">
                                            <button class="btn default dropdown-toggle" data-toggle="dropdown">Store Orders <i class="fa fa-angle-down"></i></button>
                                            <ul class="dropdown-menu" role="menu" style="width:250px;">
                                                <li role="presentation">
                                                    <a role="menuitem" href="JavaScript:void(0);" style="text-align:left"><strong>Today's</strong>
                                                    <span class="pull-right" style="padding-right:10px;"><strong><? echo $countOrders; ?> </strong></span>
                                                    </a>
                                                </li>
                                                <li role="presentation">
                                                    <a role="menuitem" href="eorders.php?statusId=1&searchType=1&frmId=263&fTypeId=22&txtFromDt=<? echo date('Y-m-d');?>" style="text-align:left">New Orders 	                                            
        											<span class="pull-right" style="padding-right:10px;"><strong><? echo $newOrdersToday; ?></strong></span>
                                                    </a>
                                                </li>
                                                <li role="presentation">
                                                    <a role="menuitem" href="eorders.php?statusId=2&searchType=1&frmId=263&fTypeId=22&txtFromDt=<? echo date('Y-m-d');?>" style="text-align:left">Accepted Orders 	                                            
        											<span class="pull-right" style="padding-right:10px;"><strong><? echo $newCompletedToday; ?></strong></span>
                                                    </a>
                                                </li>
                                                <li role="presentation">
                                                    <a role="menuitem" href="eorders.php?searchType=1&frmId=263&fTypeId=22&txtFromDt=<? echo date('Y-m-d');?>" style="text-align:left">Orders History 	                                            
        											<span class="pull-right" style="padding-right:10px;"><strong><? echo $countOrders; ?></strong></span>
                                                    </a>
                                                </li>
                                                <li role="presentation" class="divider"></li>
                                                <li role="presentation">
                                                    <a role="menuitem" href="eorders.php?pStatusId=2&searchType=1&frmId=263&fTypeId=22&txtFromDt=<? echo date('Y-m-').'01';?>&txtToDt=<? echo date('Y-m-').'31';?>" style="text-align:left"><strong>Orders Paid This Month</strong>
                                                    <span class="pull-right" style="padding-right:10px;"><strong><? echo $OrderMonth; ?></strong></span>
                                                    </a>
                                                </li>
                                                <li role="presentation" class="divider"></li>
                                                <li role="presentation">
                                                    <a role="menuitem" href="eorders.php?pStatusId=2&searchType=1&frmId=263&fTypeId=22&txtFromDt=<? echo date('Y-01-').'01';?>&txtToDt=<? echo date('Y-12-').'31';?>" style="text-align:left"><strong>Orders Paid This Year</strong>
                                                    <span class="pull-right" style="padding-right:10px;">
                                                        <strong><? echo $OrderYear; ?></strong>
                                                    </span>
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                        
                                    </div>
                                </div>               
					    
        						<div class="col-md-6">
                                    <div class="easy-pie-chart">
                                        <div class="number transactions easyPieChart" data-percent="0" style="width: 75px; height: 75px; line-height: 75px;">
                                            <span>
                                                <? echo $pckgAInvToday; ?> 
        									</span>
                                        <canvas width="75" height="75"></canvas></div>
            
                                        <br>
                                        <div class="btn-group ">
                                            <button class="btn default dropdown-toggle" data-toggle="dropdown">Packages <i class="fa fa-angle-down"></i>
                                            </button>
                                            <ul class="dropdown-menu" role="menu" style="width:250px;">
                                                <li role="presentation">
                                                    <a role="menuitem" href="JavaScript:void(0);" style="text-align:left"><strong>Today's</strong>
                                                    <span class="pull-right" style="padding-right:10px;"><strong><? echo $pckgAInvToday; ?></strong></span>
                                                    </a>
                                                </li>
                                                <li role="presentation">
                                                    <a role="menuitem" href="einvoices.php?frmId=274&fTypeId=7&pStatusId=2&reviewInvoices=5&txtFromDt=<? echo date('Y-m-d');?>" style="text-align:left">Paid	                                            
        											<span class="pull-right" style="padding-right:10px;"><strong> <? echo $PckgTd; ?> </strong></span>
                                                    </a>
                                                </li>
                                                 <li role="presentation">
                                                    <a role="menuitem" href="einvoices.php?frmId=274&fTypeId=7&pStatusId=1&reviewInvoices=5&txtFromDt=<? echo date('Y-m-d');?>" style="text-align:left">UnPaid	                                            
        											<span class="pull-right" style="padding-right:10px;"><strong> <? echo $PckgUnPaid; ?> </strong></span>
                                                    </a>
                                                </li>
                                                
                                                <li role="presentation" class="divider"></li>
                                                <li role="presentation">
                                                    <a role="menuitem" href="einvoices.php?frmId=274&fTypeId=7&pStatusId=2&reviewInvoices=5&txtFromDt=<? echo date('Y-m-');?>01" style="text-align:left"><strong>Package Purchased This Month</strong>
                                                    <span class="pull-right" style="padding-right:10px;">
                                                        <strong><? echo $PckgMonth; ?></strong>
                                                    </span>
                                                    </a>
                                                </li>
                                                <li role="presentation" class="divider"></li>
                                                <li role="presentation">
                                                    <a role="menuitem" href="einvoices.php?frmId=274&fTypeId=7&pStatusId=2&reviewInvoices=5&txtFromDt=<? echo date('Y-');?>01-01" style="text-align:left"><strong>Package Purchased This Year</strong>
                                                    <span class="pull-right" style="padding-right:10px;">
                                                        <strong><? echo $PckgYear; ?></strong>
                                                    </span>
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
            
                                    </div>
                                </div>
                                <div class="margin-bottom-10 visible-sm">
                                </div>
        						
                                <div class="margin-bottom-10 visible-sm">
                                </div>
					        </div>
					  </div>
				</div>
            </div>
</div>

 
		
<?
$DEFAULT_CURR_SYM = '';
$DEFAULT_CURR_ABB = '';
$DEFAULT_CURR_ID = '';
include("include/php/crypt.php");
$crypt = new crypt;

$IMEI_ORDERS_COUNT_TODAY = array();
$yesterday = @date('Y-m-d H:i:s', @strtotime($currDt) - 1 * 3600);
$arrYesDt = explode(' ', $yesterday);
$yesDtOnly = $arrYesDt[0];

$arrCurrDt = explode(' ', $currDt);
$currDtOnly = $arrCurrDt[0];
$arrCurrMY = explode('-', $currDtOnly);
$thisMonth = $arrCurrMY[0].'-'.$arrCurrMY[1].'-01';
$thisYear = $arrCurrMY[0].'-01-01';

$rwCurrency = $objDBCD14->queryUniqueObject('SELECT CurrencyId, CurrencyAbb, CurrencySymbol FROM tbl_gf_currency WHERE DisableCurrency = 0 AND DefaultCurrency = 1');
if(isset($rwCurrency->CurrencyId) && $rwCurrency->CurrencyId != '')
{
	$DEFAULT_CURR_ID = $rwCurrency->CurrencyId;
	$DEFAULT_CURR_SYM = stripslashes($rwCurrency->CurrencySymbol);
	$DEFAULT_CURR_ABB = stripslashes($rwCurrency->CurrencyAbb);
}

$qryOrders = "SELECT COUNT(oi.ServiceId) as TotalOrders ,ss.ServiceTitle, SUM(so.Amount) as 'SalePrice', SUM(oi.Qty) as SaleQty FROM tbl_gf_store_services as ss
LEFT JOIN tbl_gf_store_order_items as oi on oi.ServiceId = ss.Id
LEFT JOIN tbl_gf_store_orders as so on oi.OrderId = so.Id AND so.OrderStatusId = 2
LEFT JOIN tbl_gf_customers c on ss.CustId = c.CustomerId WHERE DATE(so.RequestedAt) = CURDATE() 
ORDER BY SalePrice DESC";

$rsTodayStoreSale = $objDBCD14->queryUniqueObject($qryOrders);



$qryOrdersMonth = "SELECT COUNT(oi.ServiceId) as TotalOrders ,ss.ServiceTitle, SUM(so.Amount) as 'SalePrice', SUM(oi.Qty) as SaleQty FROM tbl_gf_store_services as ss
LEFT JOIN tbl_gf_store_order_items as oi on oi.ServiceId = ss.Id
LEFT JOIN tbl_gf_store_orders as so on oi.OrderId = so.Id AND so.OrderStatusId = 2
LEFT JOIN tbl_gf_customers c on ss.CustId = c.CustomerId WHERE MONTH(so.RequestedAt) = MONTH(CURRENT_DATE()) AND YEAR(so.RequestedAt) = YEAR(CURRENT_DATE())
ORDER BY SalePrice DESC";

$rsMonthStoreSale = $objDBCD14->queryUniqueObject($qryOrdersMonth);



$qryOrdersYear11 = "SELECT YEAR(so.RequestedAt), YEAR(CURRENT_DATE()), COUNT(oi.ServiceId) as TotalOrders, SUM(so.Amount) as 'SalePrice', SUM(oi.Qty) as SaleQty FROM tbl_gf_store_services as ss
LEFT JOIN tbl_gf_store_order_items as oi on oi.ServiceId = ss.Id
LEFT JOIN tbl_gf_store_orders as so on oi.OrderId = so.Id AND so.OrderStatusId = 2
LEFT JOIN tbl_gf_customers c on ss.CustId = c.CustomerId WHERE RequestedAt > 0 AND YEAR(so.RequestedAt) = YEAR(CURRENT_DATE())
ORDER BY SalePrice DESC";

$rsYearStoreSale = $objDBCD14->queryUniqueObject($qryOrdersYear11);

// echo "<pre>";
// print_r($rsYearStoreSale);
// exit;


?>
<style>
    @media screen and (min-width: 1400px){
        .pl-lg-5{
            padding-left: 10rem;
        }
    }
</style>
<div class="col-md-3">
	<div align="center"><a href="dashboard.php" class="btn btn-sm btn-default"><span class="fa fa-refresh"></span> Refresh Data</a></div>
    
    <div class="text-right" style="margin-top: 60px;">
        <h4 class="alert-heading" align="center"><strong>Income</strong></h4>
        <h3 align="center" id="pdInvTD" style="color:#A6A6A6;"><strong><? echo $DEFAULT_CURR_SYM.' '.roundMe($TD_INV_CREDITS); ?></strong></h3>
        <h3 align="center" id="pdInvMN" style="color:#A6A6A6; display:none;"><strong><? echo $DEFAULT_CURR_SYM.' '.roundMe($MN_INV_CREDITS); ?></strong></h3>
        <h3 align="center" id="pdInvYR" style="color:#A6A6A6; display:none;"><strong><? echo $DEFAULT_CURR_SYM.' '.roundMe($YR_INV_CREDITS); ?></strong></h3>
        <!--<h5 align="center"><? echo $DEFAULT_CURR_ABB?></h5>-->
        <!--<h5 align="center">Today</h5>-->
        <p align="center" style="margin-top: 35px;">
            <a class="btn btn-info" href="Javascript:void(0);" id="lnkPITd">Today's<br />Income</a>
            <a class="btn default" href="Javascript:void(0);" id="lnkPIMn">This<br />Month</a>
            <a class="btn blue" href="Javascript:void(0);" id="lnkPIYr">&nbsp;This&nbsp;<br />&nbsp;Year&nbsp;</a>
        </p>
    </div>

    
    <div class="text-right" style="margin-top: 60px;">
        <h4 class="alert-heading" align="center"><strong>Store Completed Orders</strong></h4>

            <table class="table" id="pdInvTDOrder" >
                <thead>
                    <tr>
                        <th>Orders</th>
                        <th>Price</th>
                        <th>Qty</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><? echo $rsTodayStoreSale->TotalOrders; ?></td>
                        <td><? echo $DEFAULT_CURR_SYM.' '.roundMe($rsTodayStoreSale->SalePrice); ?></td>
                        <td><? echo $rsTodayStoreSale->SaleQty; ?></td>
                    </tr>    
                </tbody>
            </table>
       
            <table class="table" id="pdInvMNOrder" style="display:none;">
                <thead>
                    <tr>
                        <th>Orders</th>    
                        <th>Price</th>
                        <th>Qty</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><? echo $rsMonthStoreSale->TotalOrders; ?></td>
                        <td><? echo $DEFAULT_CURR_SYM.' '.roundMe($rsMonthStoreSale->SalePrice); ?></td>
                        <td><? echo $rsMonthStoreSale->SaleQty; ?></td>
                    </tr>    
                </tbody>
            </table>

            <table class="table" id="pdInvYROrder" style="display:none;">
                <thead>
                    <tr>
                        <th>Orders</th>    
                        <th>Price</th>
                        <th>Qty</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><? echo $rsYearStoreSale->TotalOrders; ?></td>    
                        <td><? echo $DEFAULT_CURR_SYM.' '.roundMe($rsYearStoreSale->SalePrice); ?></td>
                        <td><? echo $rsYearStoreSale->SaleQty; ?></td>
                    </tr>    
                </tbody>
            </table>

        <!--<h5 align="center"><? echo $DEFAULT_CURR_ABB?></h5>-->
        <!--<h5 align="center">Today</h5>-->
        <p align="center" style="margin-top: 35px;">
            <a class="btn btn-info" href="Javascript:void(0);" id="lnkPITdOrder">Today's<br />Orders</a>
            <a class="btn default" href="Javascript:void(0);" id="lnkPIMnOrder">This<br />Month</a>
            <a class="btn blue" href="Javascript:void(0);" id="lnkPIYrOrder">&nbsp;This&nbsp;<br />&nbsp;Year&nbsp;</a>
        </p>
    </div>


    <div style="margin-top: 150px; padding-left: 15px;">
	<h4 class="alert-heading" align="left"><strong>Frequently Used</strong></h4>
	<table class="" width="100%">
		<tbody>
			<tr height="35px;">
				<td>
					<a href="customers.php?frmId=26&fTypeId=5" style="color:#3D3D3D; text-decoration:none;"><i class="fa fa-hand-o-right"></i>&nbsp;&nbsp;Clients</a>
				</td>
			</tr>
			<tr height="35px;">
				<td>
					<a href="einvoices_reports.php?frmId=353&fTypeId=15" style="color:#3D3D3D; text-decoration:none;"><i class="fa fa-hand-o-right"></i>&nbsp;&nbsp;Gateway Reports</a>
				</td>
			</tr>
			<tr height="35px;">
				<td>
					<a href="tradings.php?frmId=358&fTypeId=24" style="color:#3D3D3D; text-decoration:none;"><i class="fa fa-hand-o-right"></i>&nbsp;&nbsp;Manage Trading</a>
				</td>
			</tr>
			
			<!--
			<tr height="35px;">
				<td>
					<a href="customerstatement.php?userId=0&type=1" style="color:#3D3D3D; text-decoration:none;"><i class="fa fa-hand-o-right"></i>&nbsp;&nbsp;Payout</a>
				</td>
			</tr>
			
			<tr height="35px;">
				<td>
					<a href="einvoices.php?frmId=274&fTypeId=7&reviewInvoices=4" style="color:#3D3D3D; text-decoration:none;"><i class="fa fa-hand-o-right"></i>&nbsp;&nbsp;Skip Invoices (<? //echo $rsInvoicesSkipCount; ?>)</a>
				</td>
			</tr>
			-->
		</tbody>
	</table>
</div>
</div>