<? include "template$THEME/shop-header-client.php"; 
$txtlqry = '';
$searchText = '';
$searchConcat = '';
$page_name = $_SERVER['PHP_SELF'];
$total = '';
if(!isset($start))
	$start = 0;
if(isset($_GET["start"]))
	$start = $_GET["start"];
	
if(isset($_GET["searchValue"])){
    $searchText = $_GET["searchValue"];    
    $searchConcat = ' AND (A.PayerEmail LIKE "%'.$searchText.'%" OR A.ShippingFname LIKE "%'.$searchText.'%" OR A.TransactionId LIKE "%'.$searchText.'%")';
}
	
$eu = ($start - 0);
$limit = isset($_REQUEST['records']) ? $purifier->purify(check_input($_REQUEST['records'], $objDBCD14->dbh)) : 50;
$thisp = $eu + $limit;
$back = $eu - $limit;
$next = $eu + $limit;
$rsPaid = $objDBCD14->queryUniqueObject("SELECT SUM(Amount) as 'totalAmount' , Count(OrderPaymentId) as 'totalPaidInv' FROM tbl_gf_ecommerce_pstatus D, tbl_gf_order_payments A LEFT JOIN 
			tbl_gf_payment_methods C ON (A.PaymentMethod = C.PaymentMethodId) WHERE A.PaymentStatus = 2 AND A.PaymentStatus = D.PaymentStatusId AND A.CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."' 
			 AND DATE(PaymentDtTm) = CURDATE() {$searchConcat} ORDER BY OrderPaymentId DESC");
$rsUnPaid = $objDBCD14->queryUniqueObject("SELECT SUM(Amount) as 'totalAmount' , Count(OrderPaymentId) as 'totalUnPaidInv' FROM tbl_gf_ecommerce_pstatus D, tbl_gf_order_payments A LEFT JOIN 
			tbl_gf_payment_methods C ON (A.PaymentMethod = C.PaymentMethodId) WHERE A.PaymentStatus = 1 AND A.PaymentStatus = D.PaymentStatusId AND A.CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."' 
			AND DATE(PaymentDtTm) = CURDATE() {$searchConcat} ORDER BY OrderPaymentId DESC");
$rsTotal = $objDBCD14->queryUniqueObject("SELECT SUM(Amount) as 'totalAmount' , Count(OrderPaymentId) as 'totalPaidInv' FROM tbl_gf_ecommerce_pstatus D, tbl_gf_order_payments A LEFT JOIN 
			tbl_gf_payment_methods C ON (A.PaymentMethod = C.PaymentMethodId) WHERE A.PaymentStatus = 2 AND A.PaymentStatus = D.PaymentStatusId AND A.CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."' 
			 {$searchConcat} ORDER BY OrderPaymentId DESC");


$rsTotalStoreNewOrders = $objDBCD14->queryUniqueObject("SELECT SUM(so.Amount) as 'totalAmount' , COUNT(so.Id) as 'totalServiceOrders'  FROM tbl_gf_store_order_items oi 
LEFT JOIN tbl_gf_store_services ss on oi.ServiceId = ss.Id 
LEFT JOIN tbl_gf_store_orders so on so.Id = oi.OrderId 
LEFT JOIN tbl_gf_order_payments op on op.OrderPaymentId = so.InvoiceId 
LEFT JOIN tbl_gf_store_services_status sss on oi.Status = sss.Id 
WHERE so.StoreId = '".$_SESSION['GSM_FUS_ECustomerId']."' AND op.PaymentStatus = 2 AND oi.Status = 1");	

$rsTotalStoreProcessOrders = $objDBCD14->queryUniqueObject("SELECT SUM(so.Amount) as 'totalAmount' , COUNT(so.Id) as 'totalServiceOrders' FROM tbl_gf_store_order_items oi 
LEFT JOIN tbl_gf_store_services ss on oi.ServiceId = ss.Id 
LEFT JOIN tbl_gf_store_orders so on so.Id = oi.OrderId 
LEFT JOIN tbl_gf_order_payments op on op.OrderPaymentId = so.InvoiceId 
LEFT JOIN tbl_gf_store_services_status sss on oi.Status = sss.Id 
WHERE so.StoreId = '".$_SESSION['GSM_FUS_ECustomerId']."' AND op.PaymentStatus = 2 AND oi.Status = 4");	

$rsTotalStoreHistoryOrders = $objDBCD14->queryUniqueObject("SELECT SUM(so.Amount) as 'totalAmount' , COUNT(so.Id) as 'totalServiceOrders' FROM tbl_gf_store_order_items oi 
LEFT JOIN tbl_gf_store_services ss on oi.ServiceId = ss.Id 
LEFT JOIN tbl_gf_store_orders so on so.Id = oi.OrderId 
LEFT JOIN tbl_gf_order_payments op on op.OrderPaymentId = so.InvoiceId 
LEFT JOIN tbl_gf_store_services_status sss on oi.Status = sss.Id 
WHERE so.StoreId = '".$_SESSION['GSM_FUS_ECustomerId']."' AND op.PaymentStatus = 2");			 
?>
<!--**********************************
	Content body start
***********************************-->
<style>
    .user_icon{
        font-size: 60px;
        margin-right: 20px;
        color: #1eaae7;
    }
	.fa-download{
		font-size: 23px;
		vertical-align: middle;
		margin: 0px 6px;
	}
	td:nth-child(2) > span{
		display: inline-block;
		white-space: nowrap;
		overflow: hidden !important;
		text-overflow: ellipsis;
	}
	.fancybox{
		color: #000 !important;
	}
	.fancybox:hover{
		color: #1EAAE7 !important;
		font-weight: 600;
	}
	.search-area-custom{
		float: right;
		width: 100px;
		position: absolute;
		right: 15px;
		top: 12px;
	}
	.search-area-custom .form-control {
		background: #EFEFEF !important;
		border-width: 0px;
		padding-left: 20px;
		min-height: 35px;
		border-radius: 0px !important;
		width: 100%;
	}
	.media-body{
		min-width: 190px;
	}
	
	
	td.actionTd{
		display: flex;
		padding-top: 22px;
	}
	td.actionTd a {
		display: flow-root;
		min-width: 30px;
		font-size: 19px;
	}
	.refundRequest img{
		width: 19px;
		margin-top: -4px;
	}
	.card-body {
		padding: 0.5rem;
	}
	</style>
<div class="content-body">
	<!-- row -->
	<div class="container-fluid pt-2">
	
		<? if(isset ($_SESSION['GSM_FUS_ECustomerId']) && $_SESSION['GSM_FUS_ECustomerId'] != '' && $isMerchant == 1 && $isDisableMerchantStore == 0 && $storeName == ''){ ?>
			<span class="alert alert-info" style="color: #004085; background-color: #cce5ff; border-color: #b8daff;padding: 12px 10px;border-radius: 10px;display: block;width: 100%;">
			Your store is activated please set a link for your store.
			<a class="text-center alert-link" style=" padding: 3px 10px !important; margin: 2px 0px; color: #0c5460; font-weight: 700;" href="<? echo $BASE_URL; ?>shop/account">Click here</a> 
			</span>
		<? } ?>							
		<div class="form-head mb-2">
			<h2 class="text-black font-w600 mb-0">Dashboard 

			<?php if($rsTelegramChk->UserId != '' && $rsTelegramChk->TelegramId != ''){?>
				<!--<a href="javascript:void(0);" class="btn btn-danger float-right" onclick="confirmDeleteTelegram()"> 
              		<i class="fa fa-times" aria-hidden="true"></i> Disconnect from telegram</a>
				-->
			<? } ?>	
			</h2>
		</div>
		<div class="row">
		
			<div class="col-xl-12">
			<?
				if($isMerchant == 1){
					if($verified == 0){
						echo '<div class="alert alert-danger">Your Account is not verified, Please <a style="color: #7a7070;" href="'.$BASE_URL.'shop-account.php#kyc">click here</a> to verify</div>';
					}
					else if($verified == 2){
						echo '<div class="alert alert-warning">Your Account is pending, Please wait for admin to verify.</div>';
					}
				}
					
			?>
			<div class="card stacked-2">
				<div class="card-header flex-wrap border-0 pb-0 align-items-end" style="display: flex;">
					<div class="d-flex align-items-center mb-3 mr-3">
						<svg class="mr-3" width="68" height="68" viewBox="0 0 68 68" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M59.4999 31.688V19.8333C59.4999 19.0818 59.2014 18.3612 58.6701 17.8298C58.1387 17.2985 57.418 17 56.6666 17H11.3333C10.5818 17 9.86114 16.7014 9.32978 16.1701C8.79843 15.6387 8.49992 14.9181 8.49992 14.1666C8.49992 13.4152 8.79843 12.6945 9.32978 12.1632C9.86114 11.6318 10.5818 11.3333 11.3333 11.3333H56.6666C57.418 11.3333 58.1387 11.0348 58.6701 10.5034C59.2014 9.97208 59.4999 9.25141 59.4999 8.49996C59.4999 7.74851 59.2014 7.02784 58.6701 6.49649C58.1387 5.96514 57.418 5.66663 56.6666 5.66663H11.3333C9.07891 5.66663 6.9169 6.56216 5.32284 8.15622C3.72878 9.75028 2.83325 11.9123 2.83325 14.1666V53.8333C2.83325 56.0876 3.72878 58.2496 5.32284 59.8437C6.9169 61.4378 9.07891 62.3333 11.3333 62.3333H56.6666C57.418 62.3333 58.1387 62.0348 58.6701 61.5034C59.2014 60.9721 59.4999 60.2514 59.4999 59.5V47.6453C61.1561 47.0683 62.5917 45.9902 63.6076 44.5605C64.6235 43.1308 65.1693 41.4205 65.1693 39.6666C65.1693 37.9128 64.6235 36.2024 63.6076 34.7727C62.5917 33.3431 61.1561 32.265 59.4999 31.688ZM53.8333 56.6666H11.3333C10.5818 56.6666 9.86114 56.3681 9.32978 55.8368C8.79843 55.3054 8.49992 54.5847 8.49992 53.8333V22.1453C9.40731 22.4809 10.3658 22.6572 11.3333 22.6666H53.8333V31.1666H45.3333C43.0789 31.1666 40.9169 32.0622 39.3228 33.6562C37.7288 35.2503 36.8333 37.4123 36.8333 39.6666C36.8333 41.921 37.7288 44.083 39.3228 45.677C40.9169 47.2711 43.0789 48.1666 45.3333 48.1666H53.8333V56.6666ZM56.6666 42.5H45.3333C44.5818 42.5 43.8611 42.2015 43.3298 41.6701C42.7984 41.1387 42.4999 40.4181 42.4999 39.6666C42.4999 38.9152 42.7984 38.1945 43.3298 37.6632C43.8611 37.1318 44.5818 36.8333 45.3333 36.8333H56.6666C57.418 36.8333 58.1387 37.1318 58.6701 37.6632C59.2014 38.1945 59.4999 38.9152 59.4999 39.6666C59.4999 40.4181 59.2014 41.1387 58.6701 41.6701C58.1387 42.2015 57.418 42.5 56.6666 42.5Z" fill="#1EAAE7"/>
						</svg>
						<div class="mr-auto">
							<h5 class="fs-20 text-black font-w600">Main Balance</h5>
							<span class="text-num text-black font-w600"><? echo $balance != '' ? ' '.$balance : '';?></span>
						</div>
					</div>
					<div class="d-flex align-items-center mb-3 m-md-auto">
						<div>
						    <i class="fas fa-user-tie user_icon"></i>
						</div>
						<div class="">
    						<h5 class="fs-20 text-black font-w600">Name</h5>
    						<span class="text-num text-black font-w600"><?php echo $_SESSION['EFName'].' '.$_SESSION['ELName']; ?></span>
    					</div>
					</div>
				</div>
				<div class="card-body pt-2">
					<div class="progress mb-4" style="height:18px;">
						<div class="progress-bar bg-inverse progress-animated" style="width: 100%; height:18px;" role="progressbar">
							<span class="sr-only">100% Complete</span>
						</div>
					</div>
					<div class="row align-items-center">
						<div class="col-xl-3 mb-3 col-xxl-4 col-md-6 col-sm-6">
							<div class="media align-items-center bgl-secondary rounded p-2">
								
									<div class="d-inline-block mr-3 position-relative donut-chart-sale2">
										<span class="donut2" data-peity='{ "fill": ["rgb(172, 57, 212)", "rgba(255, 255, 255, 0)"],   "innerRadius": 23, "radius": 10}'>8/8</span>
										<small class="text-secondary"><? echo $rsTotal->totalPaidInv; ?></small>
									</div>
									<div class="media-body">
										<a href="<? echo $BASE_URL; ?>shop-invoices.php?status=2">
											<h4 class="fs-15 text-black font-w600 mb-0">Total Paid Invoices</h4>
											<span class="fs-14">$<? echo isset($rsTotal->totalAmount) ? number_format($rsTotal->totalAmount,2,",",".") : '0'; ?></span>
										</a>	
									</div>
							</div>
						</div>
						<div class="col-xl-3 mb-3 col-xxl-4 col-md-6 col-sm-6">
							<div class="media bgl-success rounded p-2 align-items-center">
								<div class="d-inline-block mr-3 position-relative donut-chart-sale2">
									<span class="donut2" data-peity='{ "fill": ["rgb(43, 193, 85)", "rgba(255, 255, 255, 0)"],   "innerRadius": 23, "radius": 10}'>10/10</span>
									<small class="text-success"><? echo $rsPaid->totalPaidInv; ?></small>
								</div>
								<div class="media-body">
									<a href="<? echo $BASE_URL; ?>shop-invoices.php?status=2&<? echo 'txtFromDt='.date('Y-m-d'); ?>">
										<h4 class="fs-15 text-black font-w600 mb-0">Today's Paid Invoices</h4>
										<span class="fs-14">$<? echo isset($rsPaid->totalAmount) ? number_format($rsPaid->totalAmount,2,",",".") : '0'; ?></span>
									</a>
								</div>
							</div>
						</div>
						<div class="col-xl-3 mb-3 col-xxl-4 col-md-6 col-sm-6">
							<div class="media bgl-info rounded p-2 align-items-center">
								<div class="d-inline-block mr-3 position-relative donut-chart-sale2">
									<span class="donut2" data-peity='{ "fill": ["rgb(70, 30, 231)", "rgba(255, 255, 255, 0)"],   "innerRadius": 23, "radius": 10}'>10/10</span>
									<small class="text-info"><? echo $rsUnPaid->totalUnPaidInv; ?></small>
								</div>
								<div class="media-body">
									<a href="<? echo $BASE_URL; ?>shop-invoices.php?status=1&<? echo 'txtFromDt='.date('Y-m-d'); ?>">
										<h4 class="fs-15 text-black font-w600 mb-0">Today's Unpaid Invoices</h4>
										<span class="fs-14">$<? echo isset($rsUnPaid->totalAmount) ? number_format($rsUnPaid->totalAmount,2,",",".") : '0'; ?></span>
									</a>	
								</div>
							</div>
						</div>
						
						<? if(isset ($_SESSION['GSM_FUS_ECustomerId']) && $_SESSION['GSM_FUS_ECustomerId'] != '' && $isMerchant == 1 && $isDisableMerchantStore == 0 && $storeName != ''){ ?>
						
							<div class="col-xl-3 mb-3 col-xxl-4 col-md-6 col-sm-6">
								<div class="media align-items-center bgl-secondary rounded p-2">
									
									<div class="d-inline-block mr-3 position-relative donut-chart-sale2">
										<span class="donut2" data-peity='{ "fill": ["rgb(172, 57, 212)", "rgba(255, 255, 255, 0)"],   "innerRadius": 23, "radius": 10}'>8/8</span>
										<small class="text-secondary"><? echo $rsTotalStoreNewOrders->totalServiceOrders; ?></small>
									</div>
									<div class="media-body">
										<a href="<? echo $BASE_URL; ?>shop-rtlhistory.php">
											<h4 class="fs-15 text-black font-w600 mb-0">Store New Orders</h4>
											<span class="fs-14">$<? echo isset($rsTotalStoreNewOrders->totalAmount) ? number_format($rsTotalStoreNewOrders->totalAmount,2,",",".") : '0'; ?></span>
										</a>	
									</div>
								</div>
							</div>
							
							<div class="col-xl-3 mb-3 col-xxl-4 col-md-6 col-sm-6">
								<div class="media bgl-success rounded p-2 align-items-center">
									<div class="d-inline-block mr-3 position-relative donut-chart-sale2">
										<span class="donut2" data-peity='{ "fill": ["rgb(43, 193, 85)", "rgba(255, 255, 255, 0)"],   "innerRadius": 23, "radius": 10}'>10/10</span>
										<small class="text-success"><? echo $rsTotalStoreProcessOrders->totalServiceOrders; ?></small>
									</div>
									<div class="media-body">
										<a href="<? echo $BASE_URL; ?>shop-process-rtlhistory.php">
											<h4 class="fs-15 text-black font-w600 mb-0">Store   In-Process Orders</h4>
											<span class="fs-14">$<? echo isset($rsTotalStoreProcessOrders->totalAmount) ? number_format($rsTotalStoreProcessOrders->totalAmount,2,",",".") : '0'; ?></span>
										</a>
									</div>
								</div>
							</div>
							
							<div class="col-xl-3 mb-3 col-xxl-4 col-md-6 col-sm-6">
								<div class="media bgl-info rounded p-2 align-items-center">
									<div class="d-inline-block mr-3 position-relative donut-chart-sale2">
										<span class="donut2" data-peity='{ "fill": ["rgb(70, 30, 231)", "rgba(255, 255, 255, 0)"],   "innerRadius": 23, "radius": 10}'>10/10</span>
										<small class="text-info"><? echo $rsTotalStoreHistoryOrders->totalServiceOrders; ?></small>
									</div>
									<div class="media-body">
										<a href="<? echo $BASE_URL; ?>shop-storehistory.php">
											<h4 class="fs-15 text-black font-w600 mb-0">Store Total Orders</h4>
											<span class="fs-14">$<? echo isset($rsTotalStoreHistoryOrders->totalAmount) ? number_format($rsTotalStoreHistoryOrders->totalAmount,2,",",".") : '0'; ?></span>
										</a>	
									</div>
								</div>
							</div>
							
						<? } ?>
						
						
						<? if($packageName){ ?>
						<div class="col-xl-3 mb-3 col-xxl-4 col-md-6 col-sm-6">
							<div class="media bgl-info rounded p-2 align-items-center">
								<div class="d-inline-block mr-3 position-relative donut-chart-sale2">
									<span class="donut2" data-peity='{ "fill": ["rgb(70, 30, 231)", "rgba(255, 255, 255, 0)"],   "innerRadius": 23, "radius": 10}'>10/10</span>
									<small class="text-info">100%</small>
								</div>
								<div class="media-body">
									<h4 class="fs-15 text-black font-w600 mb-0">Package <? echo $packageName; ?></h4>
									<span class="fs-14">$<? echo $packagePrice; ?></span>
								</div>
							</div>
						</div>
						<? }
						if($allowWithDraw){ ?>
						<div class="col-xl-3 mb-3 col-xxl-4 col-md-6 col-sm-6">
							<div class="media bgl-info rounded p-2 align-items-center">
								<div class="d-inline-block mr-3 position-relative donut-chart-sale2">
									<span class="donut2" data-peity='{ "fill": ["rgb(172, 57, 212)", "rgba(255, 255, 255, 0)"],   "innerRadius": 23, "radius": 10}'>8/8</span>
									<small class="text-info"><? echo $withDrawAmountCount; ?></small>
								</div>
								<div class="media-body">
								<a href="<? echo $BASE_URL; ?>shop/withdrawal">
									<h4 class="fs-15 text-black font-w600 mb-0">Withdraw Amounts</h4>
									<span class="fs-14">$<? echo isset($withDrawAmounts) ? number_format($withDrawAmounts,2,",",".") : '0'; ?></span>
								</a>	
								</div>
							</div>
						</div>
						<? } ?>
						<div class="col-xl-3 mb-3 col-xxl-4 col-md-6 col-sm-6">
							<div class="media bgl-info rounded p-2 align-items-center">
								<div class="d-inline-block mr-3 position-relative donut-chart-sale2">
									<span class="donut2" data-peity='{ "fill": ["rgb(43, 193, 85)", "rgba(255, 255, 255, 0)"],   "innerRadius": 23, "radius": 10}'>10/10</span>
									<small class="text-info"><? echo $totalRecordsShopOrders; ?></small>
								</div>
								<div class="media-body">
									<a href="<? echo $BASE_URL; ?>shop/history">
										<h4 class="fs-15 text-black font-w600 mb-0">E-commerce Orders</h4>
										<span class="fs-14"><? echo number_format($totalRecordsShopOrdersAmount,2); ?></span>
									</a>
								</div>
							</div>
						</div>
						<div class="col-xl-3 mb-3 col-xxl-4 col-md-6 col-sm-6">
							<div class="media bgl-info rounded p-2 align-items-center">
								<div class="d-inline-block mr-3 position-relative donut-chart-sale2">
									<img style=" width: 63px; border-radius: 50%; " src="<? echo $BASE_URL; ?>template1/img/telegram_logo.png"></img>
								</div>
								<div class="media-body">
									<a href="javascript:void(0)">
										<h4 class="fs-15 text-black font-w600 mb-0">Telegram Notifications</h4>
										
										<?php if($rsTelegramChk->UserId == '' && $rsTelegramChk->TelegramId == ''){?>
											<a href="javascript:;" onclick="return connectTelegram();"> <span class="fs-14">Connect Telegram</span></a>

										<?php }else{ ?>		

											<a href="javascript:void(0);" class="text-danger" onclick="confirmDeleteTelegram()"> 
        	      							<i class="fa fa-times" aria-hidden="true"></i><span class="fs-14"> Disconnect from telegram</span></a>
										<?php } ?>	
									</a>	
								</div>
							</div>
						</div>
						<div class="col-xl-12 col-xxl-12">
        					<div class="row">
        						<div class="col-xl-4 col-xxl-4 col-lg-6 col-sm-6 mt-md-0 mt-3">
        							<div class="card bg-primary mb-0" style="height: calc(100% - 0px) !important;">
        								<div class="card-body p-3">
        									<a href="/transfercredits.php">
        									<div class="d-flex align-items-center">
        										<span class="bg-white rounded-circle p-3 mr-4">
        											<svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
        												<g opacity="0.98" clip-path="">
        												<path d="M9.77812 2.0125C10.1062 2.69062 9.81641 3.51094 9.13828 3.83906C7.25156 4.74688 5.65469 6.15781 4.51719 7.92422C3.35234 9.73437 2.73438 11.8344 2.73438 14C2.73438 20.2125 7.7875 25.2656 14 25.2656C20.2125 25.2656 25.2656 20.2125 25.2656 14C25.2656 11.8344 24.6477 9.73437 23.4883 7.91875C22.3563 6.15234 20.7539 4.74141 18.8672 3.83359C18.1891 3.50547 17.8992 2.69063 18.2273 2.00703C18.5555 1.32891 19.3703 1.03906 20.0539 1.36719C22.4 2.49375 24.3852 4.24375 25.7906 6.44219C27.2344 8.69531 28 11.3094 28 14C28 17.7406 26.5453 21.257 23.8984 23.8984C21.257 26.5453 17.7406 28 14 28C10.2594 28 6.74297 26.5453 4.10156 23.8984C1.45469 21.2516 1.22342e-07 17.7406 1.66948e-07 14C1.99034e-07 11.3094 0.765625 8.69531 2.21484 6.44219C3.62578 4.24922 5.61094 2.49375 7.95156 1.36719C8.63516 1.04453 9.45 1.3289 9.77812 2.0125Z" fill="#1EAAE7"/>
        												<path d="M8.67896 13.2726C8.41099 13.0047 8.27974 12.6547 8.27974 12.3047C8.27974 11.9547 8.41099 11.6047 8.67896 11.3367L12.1188 7.89685C12.6219 7.39373 13.2891 7.12029 13.9946 7.12029C14.7 7.12029 15.3727 7.3992 15.8704 7.89685L19.3102 11.3367C19.8461 11.8726 19.8461 12.7367 19.3102 13.2726C18.7743 13.8086 17.9102 13.8086 17.3743 13.2726L15.3563 11.2547L15.3563 19.0258C15.3563 19.7804 14.7438 20.3929 13.9891 20.3929C13.2344 20.3929 12.6219 19.7804 12.6219 19.0258L12.6219 11.2492L10.604 13.2672C10.079 13.8031 9.21489 13.8031 8.67896 13.2726Z" fill="#1EAAE7"/>
        												</g>
        												<defs>
        												<clipPath id="clip11">
        												<rect width="28" height="28" fill="white" transform="matrix(1.19249e-08 -1 -1 -1.19249e-08 28 28)"/>
        												</clipPath>
        												</defs>
        											</svg>
        										</span>
        										<span class="fs-20 text-white">Transfer </span>
        									</div>
        									</a>
        								</div>
        							</div>
        						</div>
        						<div class="col-xl-4 col-xxl-4 col-lg-6 col-sm-6 mt-md-0 mt-3">
        							<div class="card bg-success mb-0" style="height: calc(100% - 0px) !important;">
        								<div class="card-body p-3">
        									<a href="/buycredits.php">
        									<div class="d-flex align-items-center">
        										<span class="bg-white rounded-circle p-3 mr-4">
        											<svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
        												<path d="M22.1667 1.16669H5.83342C4.59574 1.16669 3.40875 1.65835 2.53358 2.53352C1.65841 3.40869 1.16675 4.59568 1.16675 5.83335V14C1.16675 14.3094 1.28966 14.6062 1.50846 14.825C1.72725 15.0438 2.024 15.1667 2.33341 15.1667H8.16675V25.6667C8.1662 25.8898 8.22965 26.1085 8.34959 26.2966C8.46952 26.4848 8.6409 26.6346 8.84342 26.7284C9.0464 26.8218 9.27195 26.855 9.49325 26.824C9.71455 26.7929 9.92228 26.699 10.0917 26.5534L13.4167 23.7067L16.7417 26.5534C16.9531 26.7341 17.222 26.8334 17.5001 26.8334C17.7782 26.8334 18.0471 26.7341 18.2584 26.5534L21.5834 23.7067L24.9084 26.5534C25.1197 26.7341 25.3887 26.8334 25.6667 26.8334C25.8355 26.8322 26.0023 26.7964 26.1567 26.7284C26.3593 26.6346 26.5306 26.4848 26.6506 26.2966C26.7705 26.1085 26.834 25.8898 26.8334 25.6667V5.83335C26.8334 4.59568 26.3418 3.40869 25.4666 2.53352C24.5914 1.65835 23.4044 1.16669 22.1667 1.16669ZM3.50008 12.8334V5.83335C3.50008 5.21452 3.74591 4.62102 4.1835 4.18344C4.62108 3.74585 5.21458 3.50002 5.83342 3.50002C6.45225 3.50002 7.04575 3.74585 7.48333 4.18344C7.92092 4.62102 8.16675 5.21452 8.16675 5.83335V12.8334H3.50008ZM24.5001 23.135L22.3417 21.28C22.1304 21.0993 21.8615 20.9999 21.5834 20.9999C21.3053 20.9999 21.0364 21.0993 20.8251 21.28L17.5001 24.1267L14.1751 21.28C13.9638 21.0993 13.6948 20.9999 13.4167 20.9999C13.1387 20.9999 12.8697 21.0993 12.6584 21.28L10.5001 23.135V5.83335C10.4986 5.01375 10.2813 4.20898 9.87008 3.50002H22.1667C22.7856 3.50002 23.3791 3.74585 23.8167 4.18344C24.2542 4.62102 24.5001 5.21452 24.5001 5.83335V23.135ZM22.1667 7.00002C22.1667 7.30944 22.0438 7.60619 21.825 7.82498C21.6062 8.04377 21.3095 8.16669 21.0001 8.16669H14.0001C13.6907 8.16669 13.3939 8.04377 13.1751 7.82498C12.9563 7.60619 12.8334 7.30944 12.8334 7.00002C12.8334 6.6906 12.9563 6.39386 13.1751 6.17506C13.3939 5.95627 13.6907 5.83335 14.0001 5.83335H21.0001C21.3095 5.83335 21.6062 5.95627 21.825 6.17506C22.0438 6.39386 22.1667 6.6906 22.1667 7.00002ZM22.1667 11.6667C22.1667 11.9761 22.0438 12.2729 21.825 12.4916C21.6062 12.7104 21.3095 12.8334 21.0001 12.8334H14.0001C13.6907 12.8334 13.3939 12.7104 13.1751 12.4916C12.9563 12.2729 12.8334 11.9761 12.8334 11.6667C12.8334 11.3573 12.9563 11.0605 13.1751 10.8417C13.3939 10.6229 13.6907 10.5 14.0001 10.5H21.0001C21.3095 10.5 21.6062 10.6229 21.825 10.8417C22.0438 11.0605 22.1667 11.3573 22.1667 11.6667ZM22.1667 16.3334C22.1667 16.6428 22.0438 16.9395 21.825 17.1583C21.6062 17.3771 21.3095 17.5 21.0001 17.5H14.0001C13.6907 17.5 13.3939 17.3771 13.1751 17.1583C12.9563 16.9395 12.8334 16.6428 12.8334 16.3334C12.8334 16.0239 12.9563 15.7272 13.1751 15.5084C13.3939 15.2896 13.6907 15.1667 14.0001 15.1667H21.0001C21.3095 15.1667 21.6062 15.2896 21.825 15.5084C22.0438 15.7272 22.1667 16.0239 22.1667 16.3334Z" fill="#2BC155"/>
        											</svg>
        										</span>
        										<span class="fs-20 text-white">Add Funds</span>
        									</div>
        									</a>
        								</div>
        							</div>
        						</div>
        						<div class="col-xl-4 col-xxl-4 col-lg-6 col-sm-6 mt-md-0 mt-3">
        							<div class="card mb-0" style="background-color: #441de0; height: calc(100% - 0px) !important;">
        								<div class="card-body p-3">
        									<a href="/shop">
        									<div class="d-flex align-items-center">
        										<span class="bg-white rounded-circle p-3 mr-4">
        											<i class="fas fa-store" style="font-size: 26px;color: #441de0;"></i>
        										</span>
        										<span class="fs-20 text-white">Go To Shop</span>
        									</div>
        									</a>
        								</div>
        							</div>
        						</div>
        					</div>
        				</div>
					</div>
				</div>
			</div>
		</div>
							
			<div class="col-lg-12">
				<div class="table-responsive table-hover fs-14">
					<table class="table display mb-4 dataTablesCard " id="example5">
						<thead>
							<tr>
								<th nowrap="nowrap"><strong>Inv</strong></th>
                                <th><strong>Name</strong></th>
                                <th><strong>Amount</strong></th>
                                <th><strong>Method/Tr Id</strong></th>
                                <th><strong>Date</strong></th>
                                <th><strong>Payer Email</strong></th>
                                <th><strong>Status</strong></th>
								<th><strong>Action</strong></th>
							</tr>
						</thead>
						<tbody>
                            <?
                            if($totalRecords != 0)
                            {
                                $i = 0;
                                while($row = $objDBCD14->fetchNextObject($rs))
                                {
									$row->Currency = '';	
									if($row->PaymentStatusId == '1') //Unpaid
										$badgeColor = 'btn-dark';
									else if($row->PaymentStatusId == '2') //Paid
										$badgeColor = 'btn-success';
									else if($row->PaymentStatusId == '3') //Cancel
										$badgeColor = 'btn-danger';
									else if($row->PaymentStatusId == '4') //Refunded
										$badgeColor = 'btn-info';
									else if($row->PaymentStatusId == '5') //Review
										$badgeColor = 'btn-warning';
									
									
									// check Invoice Type 
									if($row->OrderNoAtMerchant > 0){	
										$icon = '<img style=""  data-toggle="tooltip"  title="Other Webs" src="'.$BASE_URL.'template1/img/icons/otherweb_grey.png"></img>';	
									}
									else if($row->PayFromLink == 1){	
										$icon = '<img style=""  data-toggle="tooltip"  title="Other Webs" src="'.$BASE_URL.'template1/img/icons/link_grey.png"></img>';	
									}
									else if($row->IsStore == 1){	
										$icon = '<img style="" data-toggle="tooltip"   title="Store Checkout" src="'.$BASE_URL.'template1/img/icons/store_grey.png"></img>';	
									}	
									else if($row->IsWithDraw == 1){	
										$icon = '<img style=""  data-toggle="tooltip"  title="Amount Withdraw" src="'.$BASE_URL.'template1/img/icons/withdraw.jpg"></img>';	
									}
									else if($row->IsPckgPurchase > 0){	
										$icon = '<img style=""  data-toggle="tooltip" title="Package Purchase" src="'.$BASE_URL.'template1/img/icons/package_grey.png"></img>';	
									}
									else{	
										$icon = '<img style=""  data-toggle="tooltip"  title="Shop checkout" src="'.$BASE_URL.'template1/img/icons/shop_grey.png"></img>';	
									}
									
									$reviewText = '';
									$cssContact = '';									
									if($row->OrderNoAtMerchant == 0){	
										
										if($row->CustReviewEmail == $row->PayerEmail){
											$cssContact = 'background-color: #35aa47; font-weight: 700; color: #fff !important; padding: 3px;';
										}
										if(($row->CustReviewEmail != $row->PayerEmail) && $row->PaymentStatusId == 2){
											$cssContact = 'background-color: red; font-weight: 700; color: #fff !important; padding: 3px;';
											$reviewText = 'data-toggle="tooltip" title="Please take a review from customer"';
										}
									}
                                ?>
                                    <tr>
                                        <td class="text-center">
										
										<? if($row->OrderNoAtMerchant != 0){ ?>
											<a <? echo $reviewText; ?>  style="text-decoration:underline; <?php echo $cssContact; ?>" class="text-black font-w500" href="<? echo $BASE_URL; ?>order_details.php?id=<? echo $row->OrderNoAtMerchant;?>"><? echo $row->OrderPaymentId; ?></a>
										<? }else{ ?>
											<a <? echo $reviewText; ?>  style="text-decoration:underline; <?php echo $cssContact; ?>" class="fancybox fancybox.ajax text-black font-w500" href="<? echo $BASE_URL; ?>shop-invoice.php?id=<? echo $row->OrderPaymentId;?>"><? echo $row->OrderPaymentId; ?></a>
										<? }?>	
										
										</td>
                                        <td><span class="fs-15 mb-0 text-nowrap text-black d-block"><? echo (stripslashes($row->ShippingFName) ? stripslashes($row->ShippingFName) : $row->Email);?></span>
										
										<span class="fs-12">
											<? if($row->OrderNoAtMerchant){echo '<a href="'.$BASE_URL.'order_details.php?id='.$row->OrderNoAtMerchant.'"> <span style="text-decoration:underline; font-weight: 700; color: #000 !important; padding: 3px;" > Order# ' .$row->OrderNoAtMerchant.'</span> </a>';  } ?>
										</span>
										</td>
										 <td><h6 class="text-black"><? echo $row->Currency.''.roundMe($row->Amount);?></h6></td>
                                       <td>
											<span class="text-black"><? echo($row->PaymentMethod == '' ? '-' : $row->PaymentMethod) . '<br/>';?></span>
											<? if($row->TransactionId){ ?>	
												<span class="text-black"><? echo stripslashes($row->TransactionId);?></span>
											<? } ?>
										</td>
                                        
                                        <td><span class="text-black"><? echo $row->PaymentDtTm ? convertDate($row->PaymentDtTm) : '';?></span></td>
                                        <td><span class="text-black"><? echo stripslashes($row->PayerEmail);?></span></td>
										<td class="text-center">
											
											<? if($row->PaymentStatusId == 2){ ?>
												<svg  title="Paid"  data-toggle="tooltip"    width="20" height="20" viewBox="0 0 34 34" fill="none" xmlns="http://www.w3.org/2000/svg">
												<path d="M32.3668 9.72969C30.9793 6.78884 28.782 4.31932 26.0137 2.58667C22.1634 0.18354 17.6028 -0.579886 13.1815 0.442442C8.7603 1.45813 4.99628 4.14008 2.59315 7.9904C0.183379 11.8407 -0.580047 16.3947 0.44228 20.8226C1.46461 25.2438 4.14656 29.0079 7.99024 31.411C10.6987 33.1038 13.8056 34 16.9854 34H17.1912C20.3577 33.9602 23.438 33.0441 26.1067 31.3579C26.8834 30.8666 27.1091 29.8443 26.6178 29.0676C26.1266 28.2909 25.1043 28.0652 24.3276 28.5564C22.1833 29.9173 19.7005 30.6542 17.1514 30.6874C14.5358 30.7206 11.98 29.997 9.74944 28.6095C6.64927 26.6711 4.49176 23.644 3.67522 20.0857C2.85869 16.5275 3.46943 12.8631 5.40787 9.76288C9.40424 3.37001 17.8617 1.4183 24.2545 5.41467C26.4851 6.80875 28.2509 8.79366 29.3662 11.157C30.4549 13.4605 30.8797 16.0163 30.5943 18.539C30.4947 19.4484 31.1453 20.2716 32.0614 20.3712C32.9709 20.4708 33.794 19.8202 33.8936 18.9041C34.2455 15.7641 33.7144 12.5909 32.3668 9.72969Z" fill="#2BC155"/>
												<path d="M22.4914 11.2377L14.4846 19.2445L11.5169 16.2768C10.8663 15.6262 9.81732 15.6262 9.16669 16.2768C8.51605 16.9274 8.51605 17.9764 9.16669 18.6271L13.3095 22.7699C13.6348 23.0952 14.0597 23.2545 14.4846 23.2545C14.9095 23.2545 15.3345 23.0952 15.6598 22.7699L24.8351 13.588C25.4857 12.9373 25.4857 11.8883 24.8351 11.2377C24.1844 10.5937 23.1354 10.5937 22.4914 11.2377Z" fill="#2BC155"/>
											</svg>
											<? } else if($row->PaymentStatusId == 1){ ?>
												<? 
													echo '<img style=""  data-toggle="tooltip"  title="Un Paid Invoice" src="'.$BASE_URL.'template1/img/icons/unpaid icon.png"></img>';	
												?>
											<? } else if($row->PaymentStatusId == 3){ ?>
												<svg width="20" title="Rejected/Cancel"  data-toggle="tooltip"   height="20" viewBox="0 0 34 34" fill="none" xmlns="http://www.w3.org/2000/svg">
													<g clip-path="url(#clip0)">
													<path d="M32.3733 9.72855C30.9854 6.78675 28.7873 4.31644 26.0182 2.58323C22.1666 0.179327 17.6112 -0.584345 13.1819 0.438311C8.75922 1.45433 4.99399 4.13714 2.59008 7.9887C0.179532 11.8403 -0.58414 16.3957 0.438516 20.825C1.46117 25.2477 4.14399 29.0129 7.98891 31.4168C10.6983 33.1102 13.8061 34.0067 16.987 34.0067H17.1928C20.3604 33.9668 23.4416 33.0504 26.1112 31.3637C26.8881 30.8723 27.1139 29.8496 26.6225 29.0727C26.1311 28.2957 25.1084 28.07 24.3315 28.5614C22.1866 29.9227 19.703 30.6598 17.153 30.693C14.5366 30.7262 11.9799 30.0024 9.74867 28.6145C6.6475 26.6754 4.4893 23.6473 3.6725 20.0879C2.8557 16.5153 3.46664 12.8496 5.4057 9.74847C9.40336 3.35355 17.8635 1.4012 24.2584 5.39886C26.4897 6.79339 28.2561 8.77894 29.3717 11.143C30.4608 13.4473 30.8858 16.0039 30.6002 18.5274C30.5006 19.4371 31.1514 20.2606 32.0678 20.3602C32.9776 20.4598 33.801 19.809 33.9006 18.8926C34.2526 15.7649 33.7213 12.5907 32.3733 9.72855Z" fill="#FF2E2E"/>
													<path d="M22.7647 11.2359C22.114 10.5852 21.0647 10.5852 20.414 11.2359L17.0007 14.6559L13.5874 11.2426C12.9366 10.5918 11.8874 10.5918 11.2366 11.2426C10.5858 11.8934 10.5858 12.9426 11.2366 13.5934L14.6499 17.0066L11.2366 20.4199C10.5858 21.0707 10.5858 22.1199 11.2366 22.7707C11.562 23.0961 11.987 23.2555 12.412 23.2555C12.837 23.2555 13.262 23.0961 13.5874 22.7707L17.0007 19.3574L20.414 22.7707C20.7394 23.0961 21.1644 23.2555 21.5894 23.2555C22.0144 23.2555 22.4394 23.0961 22.7647 22.7707C23.4155 22.1199 23.4155 21.0707 22.7647 20.4199L19.3515 17L22.7647 13.5867C23.4155 12.9359 23.4155 11.8867 22.7647 11.2359Z" fill="#FF2E2E"/>
													</g>
													<defs>
													<clipPath id="clip0">
													<rect width="34" height="34" fill="white"/>
													</clipPath>
													</defs>
												</svg>
											<? } else if($row->PaymentStatusId == 5){ ?>
												<svg width="20"  data-toggle="tooltip"   title="Review"  height="20" viewBox="0 0 34 34" fill="none" xmlns="http://www.w3.org/2000/svg">
													<path d="M26.9165 1.41669H7.08317C5.58028 1.41669 4.13894 2.01371 3.07623 3.07642C2.01353 4.13912 1.4165 5.58046 1.4165 7.08335V17C1.4165 17.3757 1.56576 17.7361 1.83144 18.0018C2.09711 18.2674 2.45745 18.4167 2.83317 18.4167H9.9165V31.1667C9.91583 31.4376 9.99289 31.7031 10.1385 31.9316C10.2842 32.1601 10.4923 32.342 10.7382 32.4559C10.9847 32.5693 11.2585 32.6096 11.5273 32.5719C11.796 32.5343 12.0482 32.4202 12.254 32.2434L16.2915 28.7867L20.329 32.2434C20.5856 32.4628 20.9122 32.5834 21.2498 32.5834C21.5875 32.5834 21.9141 32.4628 22.1707 32.2434L26.2082 28.7867L30.2457 32.2434C30.5023 32.4628 30.8289 32.5834 31.1665 32.5834C31.3715 32.5819 31.574 32.5385 31.7615 32.4559C32.0074 32.342 32.2155 32.1601 32.3612 31.9316C32.5068 31.7031 32.5838 31.4376 32.5832 31.1667V7.08335C32.5832 5.58046 31.9862 4.13912 30.9234 3.07642C29.8607 2.01371 28.4194 1.41669 26.9165 1.41669ZM4.24984 15.5834V7.08335C4.24984 6.33191 4.54835 5.61124 5.0797 5.07988C5.61105 4.54853 6.33172 4.25002 7.08317 4.25002C7.83462 4.25002 8.55529 4.54853 9.08664 5.07988C9.61799 5.61124 9.9165 6.33191 9.9165 7.08335V15.5834H4.24984ZM29.7498 28.0925L27.129 25.84C26.8724 25.6205 26.5458 25.4999 26.2082 25.4999C25.8705 25.4999 25.5439 25.6205 25.2873 25.84L21.2498 29.2967L17.2123 25.84C16.9557 25.6205 16.6292 25.4999 16.2915 25.4999C15.9538 25.4999 15.6273 25.6205 15.3707 25.84L12.7498 28.0925V7.08335C12.7481 6.08812 12.4842 5.1109 11.9848 4.25002H26.9165C27.668 4.25002 28.3886 4.54853 28.92 5.07988C29.4513 5.61124 29.7498 6.33191 29.7498 7.08335V28.0925ZM26.9165 8.50002C26.9165 8.87574 26.7673 9.23608 26.5016 9.50175C26.2359 9.76743 25.8756 9.91669 25.4998 9.91669H16.9998C16.6241 9.91669 16.2638 9.76743 15.9981 9.50175C15.7324 9.23608 15.5832 8.87574 15.5832 8.50002C15.5832 8.1243 15.7324 7.76396 15.9981 7.49829C16.2638 7.23261 16.6241 7.08335 16.9998 7.08335H25.4998C25.8756 7.08335 26.2359 7.23261 26.5016 7.49829C26.7673 7.76396 26.9165 8.1243 26.9165 8.50002ZM26.9165 14.1667C26.9165 14.5424 26.7673 14.9027 26.5016 15.1684C26.2359 15.4341 25.8756 15.5834 25.4998 15.5834H16.9998C16.6241 15.5834 16.2638 15.4341 15.9981 15.1684C15.7324 14.9027 15.5832 14.5424 15.5832 14.1667C15.5832 13.791 15.7324 13.4306 15.9981 13.165C16.2638 12.8993 16.6241 12.75 16.9998 12.75H25.4998C25.8756 12.75 26.2359 12.8993 26.5016 13.165C26.7673 13.4306 26.9165 13.791 26.9165 14.1667ZM26.9165 19.8334C26.9165 20.2091 26.7673 20.5694 26.5016 20.8351C26.2359 21.1008 25.8756 21.25 25.4998 21.25H16.9998C16.6241 21.25 16.2638 21.1008 15.9981 20.8351C15.7324 20.5694 15.5832 20.2091 15.5832 19.8334C15.5832 19.4576 15.7324 19.0973 15.9981 18.8316C16.2638 18.5659 16.6241 18.4167 16.9998 18.4167H25.4998C25.8756 18.4167 26.2359 18.5659 26.5016 18.8316C26.7673 19.0973 26.9165 19.4576 26.9165 19.8334Z" fill="#858585"/>
												</svg>
											<? } ?>
											
											<? echo $icon; ?>
										</td>
										<td class="actionTd">
										<? if($row->OrderNoAtMerchant != 0){ ?>
											<a style="display:inline-block;"  target="_blank" href="<? echo $BASE_URL; ?>order_details.php?id=<?php echo($row->OrderNoAtMerchant);?>" class="" >	
												<i class="flaticon-381-zoom-in" data-toggle="tooltip" title="View Order #<? echo $row->OrderNoAtMerchant;?>" aria-hidden="true"></i>
											</a>
										<? }else{ ?>
											<a style="display:inline-block;"  target="_blank" href="<? echo $BASE_URL; ?>invoice.php?id=<?php echo($row->OrderPaymentId);?>" class="" >	
												<i class="flaticon-381-zoom-in" data-toggle="tooltip" title="View Invoice #<? echo $row->OrderPaymentId;?>" aria-hidden="true"></i>
											</a>
										<? }?>	
											
											<? if($row->PaymentStatusId == 2){ ?>
												<a  data-id="<? echo stripslashes(base64_encode($row->OrderPaymentId));?>" href="javascript:void(0);" class="reviewLink"><i class="fa fa-comments" aria-hidden="true"></i></a>
											<? } ?>	
											<? if($row->InvGenerate == 1){ ?>
												<a  data-id="<? echo stripslashes(base64_encode($row->OrderPaymentId));?>" data-name="<? echo stripslashes($row->Name);?>" href="javascript:void(0);" class="showPayTabCustomerLink"><i class="fa fa-copy"></i></a>
											<? } ?>	
											
											<a data-toggle="tooltip" title="Comments" data-id="<? echo stripslashes(base64_encode($row->OrderPaymentId));?>" data-name="<? echo stripslashes($row->Name);?>" href="javascript:void(0);" class="checkMerchantComment">
											<i <? echo ($row->CommentsCount > 0 ? 'style="color:#35aa47; font-size: 20px;"' : ""); ?> class="fa fa-<? echo ($row->CommentsCount > 0 ? 'check' : "envelope"); ?>" aria-hidden="true"></i></a>
											
											<? if($row->RefundStatus == 0 && $row->PaymentStatusId == 2){ ?>
												<a data-toggle="tooltip" title="Refund Request" data-id="<? echo stripslashes(base64_encode($row->OrderPaymentId));?>" data-name="<? echo stripslashes($row->Name);?>" href="javascript:void(0);" class="refundRequest">
													<img style=""  src="<? echo $BASE_URL; ?>img/3239764.png"></img>
												</a>
											<? }
												elseif($row->RefundStatus == 1 && $row->PaymentStatusId != 4){ 
													echo '<a style="" href="javascript:void(0)" data-id="'.stripslashes(base64_encode($row->OrderPaymentId)).'" class="showReason">
													<img src="'.$BASE_URL.'template1/img/icons/3239764.png"></img></a>'; 
												}
												
												elseif($row->RefundStatus == 2){ 
													echo '<a data-id="'.stripslashes(base64_encode($row->OrderPaymentId)).'"  style="" href="javascript:void(0)" class="showReason">
													<img src="'.$BASE_URL.'template1/img/icons/3239764.png"></img></a>'; 
												}
												
												elseif($row->RefundStatus == 3){ 
													echo '<a data-id="'.stripslashes(base64_encode($row->OrderPaymentId)).'"   href="javascript:void(0)" class="showReason"><img src="'.$BASE_URL.'template1/img/icons/3239764.png"></img></a>'; 
												} 
											?>	
										</td>
                                    </tr>
                            <?
                                    $i++;
                                }
                            }
                            else
                                echo '<tr><td colspan="8" style=" text-align: center; "><strong>No Orders Found!</strong></td></tr>';
                            ?>
                        </tbody>
						
					</table>
				</div>
				
			</div>
		</div>
	</div>
</div>
<!--**********************************
	Content body end
***********************************-->
<!-- Modal Generate Link -->
<div class="modal fade" id="showModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel"></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
			<div id="linkHtml"></div>
			<div id="reviewTable" style="margin-top: 20px;"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>


<!-- Modal Generate Link -->
<div class="modal fade" id="showModalComments" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title commentsTitle" id="exampleModalLabel"></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
			<div id="commentsHtml"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>



<!-- Modal Generate Link -->
<div class="modal fade" id="showModalRefund" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title refundTitle" id="exampleModalLabel"></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
			<div id="refundHtml"></div>
			<? if($refundNote){ ?>
				<p style="color: red; margin-top: -13px; line-height: 1.3;"><? echo 'Note: ' . $refundNote; ?></p>
			<? } ?>
      </div>
      <div class="modal-footer">
	    <button type="submit" class="btn btn-primary saveRefund" style="margin-top: 5px;">Save</button>
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>



<? include "template$THEME/shop-footer-client.php"; ?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootbox.js/4.4.0/bootbox.min.js"></script>
<script>
	$(document).ready(function(){
	  $('[data-toggle="tooltip"]').tooltip();   
	});
	
	$(document).ready(function(){
	
	var url = "<?php echo $actual_link = "https://$_SERVER[HTTP_HOST]"; ?>";
	
});	
function myFunction() {
  /* Get the text field */
  var copyText = document.getElementById("myInput");
  /* Select the text field */
  copyText.select();
  copyText.setSelectionRange(0, 99999); /* For mobile devices */
  /* Copy the text inside the text field */
  document.execCommand("copy");
  /* Alert the copied text */
  alert("Copied the text: " + copyText.value);
}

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


$(document).ready(function(){
	  $('[data-toggle="tooltip"]').tooltip();   
	});
	/* $( ".status" ).change(function() {
	    var newurl = window.location.protocol + "//" + window.location.host + window.location.pathname + '?status='+$(this).val();
        window.history.pushState({path:newurl},'',newurl);
		window.location.reload();
	}); */
	
	
	$(document).ready(function(){
	
		var url = "<?php echo $actual_link = "https://$_SERVER[HTTP_HOST]"; ?>";
		
		$(document).on('click','a.reviewLink',function (){
			var id = $(this).attr('data-id');
			var name = $(this).attr('data-name');
			var link = url+'/review.php?invId='+id;
			
			$.ajax({
				url: url+"/get_review.php",
				type: "post",
				data: {id:id},
				success: function (response) {
					$('#showModal').modal('show');
					$('.modal-title').html('Customer Review');
					$('#linkHtml').html('<h4>Link: <a href="'+link+'">'+link+' </a></h4>');
					$('#linkHtml').html('<input type="text" value="'+link+'" id="myInput" class="form-control"> <button onclick="myFunction()" class="btn btn-primary" style="margin-top: 11px;">Copy text</button>');
					
					$('#reviewTable').html(response);
				},
				error: function(jqXHR, textStatus, errorThrown) {
				   console.log(textStatus, errorThrown);
				}
			});	
		});
		
		$(document).on('click','a.showReason',function (){
			var id = $(this).attr('data-id');
			var name = $(this).attr('data-name');
			
			$.ajax({
				url: url+"/request_for_refund.php",
				type: "post",
				data: {id:id,type:3},
				dataType: "JSON",
				success: function (response) {
					Swal.fire(
					  'Refund Request Reason!',
					  response.html,
					  'success'
					)
				},
				error: function(jqXHR, textStatus, errorThrown) {
				   console.log(textStatus, errorThrown);
				}
			});	
		});
		
		
		$(document).on('click','a.refundRequest',function (){
			var id = $(this).attr('data-id');
			var name = $(this).attr('data-name');
			
			$.ajax({
				url: url+"/request_for_refund.php",
				type: "post",
				data: {id:id,type:1},
				dataType: "JSON",
				success: function (response) {
					$('#showModalRefund').modal('show');
					$('.refundTitle').html('#' + response.id+ ' Refund Request');
					$('#refundHtml').html(response.html);
				},
				error: function(jqXHR, textStatus, errorThrown) {
				   console.log(textStatus, errorThrown);
				}
			});	
		});
		
		
		$(document).on('click','a.checkMerchantComment',function (){
			var id = $(this).attr('data-id');
			var name = $(this).attr('data-name');
			
			$.ajax({
				url: url+"/get_comments.php",
				type: "post",
				data: {id:id},
				dataType: "JSON",
				success: function (response) {
					$('#showModalComments').modal('show');
					$('.commentsTitle').html('#' + response.id+ ' Invoice Comments');
					$('#commentsHtml').html(response.html);
				},
				error: function(jqXHR, textStatus, errorThrown) {
				   console.log(textStatus, errorThrown);
				}
			});	
		});
		$(document).on('click','a.removeComment',function (){
			var id = $(this).attr('data-id');
			
			$.ajax({
				url: url+"/get_comments.php",
				type: "post",
				data: {id:id,type:"delete"},
				dataType: "JSON",
				success: function (response) {
					$('#notificationId'+response.id).css('background-color','red');
					$('#notificationId'+response.id).css('color','white');
					$('#notificationId'+response.id).fadeOut('slow');
				},
				error: function(jqXHR, textStatus, errorThrown) {
				   console.log(textStatus, errorThrown);
				}
			});	
		});
		
		$(document).on('click','.saveComment',function (){
			var id = $(this).attr('data-id');
			var comment = $('#invComment').val();
			
			$.ajax({
				url: url+"/get_comments.php",
				type: "post",
				data: {id:id,comment:comment,type:"save"},
				dataType: "JSON",
				success: function (response) {
					$('.appendTable tr:last').after(response.html);
					$('#notificationId'+response.id).css('background-color','green');
					$('#notificationId'+response.id).css('color','white');
					$('#notificationId'+response.id).fadeIn('slow');
					setTimeout(function(){ 
						$('#notificationId'+response.id).css('background-color','white');
						$('#notificationId'+response.id).css('color','#7e7e7e');
					}, 1000);
					$('#invComment').val('');
				},
				error: function(jqXHR, textStatus, errorThrown) {
				   console.log(textStatus, errorThrown);
				}
			});	
		});
		$(document).on('click','.saveRefund',function (){
			var id = $("#invIdRefund").val();
			var reason = $('#invRefundReason').val();
			
			$.ajax({
				url: url+"/request_for_refund.php",
				type: "post",
				data: {invIdRefund:id,invRefundReason:reason,type:"2"},
				dataType: "JSON",
				success: function (response) {
					Swal.fire(
					  'Refund Request Submited!',
					  '',
					  'success'
					)
					
					setTimeout(function(){ 
						window.location.reload();
					}, 2000);
				},
				error: function(jqXHR, textStatus, errorThrown) {
				   console.log(textStatus, errorThrown);
				}
			});	
		});
	});	
</script>