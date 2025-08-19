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
<div class="col-md-12">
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

        <div>
          <div id="chart_div" style="height: 370px;width: 500px; "></div>
        </div>
		
    </div>
	
</div>