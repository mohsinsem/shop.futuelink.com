<?php
include 'header.php';
$message = '';
$search = isset($_REQUEST['search']) ? check_input($_REQUEST['search'], $objDBCD14->dbh) : '';

$records = $objDBCD14->query('SELECT  * FROM ( select IsStore,ByAdmin,IsWithDraw,UnlockInvoiceId,PayFromLink,PaymentStatus,CustomerId,op.OrderPaymentId as RecordId, CONVERT(CONCAT_WS(" " , FirstName, LastName, "<br>" ,PayerEmail, "<br>" ,TransactionId) USING utf8) as PayerDetails, CONVERT(CONCAT_WS(" " , Email) USING utf8) as ShortDetails, op.PaymentDtTm as DateTime, op.Amount as Amount, "payments" as "Table" from tbl_gf_order_payments op
where OrderPaymentId LIKE "'.$search.'" OR UnlockInvoiceId LIKE "'.$search.'" OR UnlockUserName LIKE "%'.$search.'%" OR UnlockUserEmail LIKE "%'.$search.'%" OR TransactionId LIKE "%'.$search.'%" OR ShippingAddress LIKE "%'.$search.'%" OR ShippingEmail LIKE "%'.$search.'%" OR ShippingFName LIKE "%'.$search.'%"
union
select "1" as IsStore ,"1" as ByAdmin,"1" as IsWithDraw,"1" as UnlockInvoiceId,"1" as PayFromLink, "emptyignore" as PaymentStatus,CustomerId, cs.HistoryId  as RecordId, "emptyignore" as PayerDetails, CONVERT(cs.Description USING utf8) as ShortDetails, cs.HistoryDtTm as DateTime, cs.Credits as Amount, "statements" as "Table" from tbl_gf_customer_statement cs
where Description LIKE "%'.$search.'%" OR Comments LIKE "%'.$search.'%"
union
select IsStore,ByAdmin,IsWithDraw,UnlockInvoiceId,PayFromLink,PaymentStatus, o.CustomerId, UniqueOrderId as RecordId, CONVERT(CONCAT_WS(" " , FirstName, LastName, "<br>" ,PayerEmail, "<br>" ,TransactionId) USING utf8) as PayerDetails, CONVERT(CONCAT_WS(" " , op2.Email) USING utf8) as ShortDetails, "test" as DateTime, o.Amount as Amount, "orders" as "Table" from tbl_gf_store_orders o JOIN tbl_gf_order_payments as op2 on o.InvoiceId = op2.OrderPaymentId
where InvoiceId LIKE "%'.$search.'%" OR UniqueOrderId LIKE "%'.$search.'%"
union
select "1" as IsStore ,"1" as ByAdmin,"1" as IsWithDraw,"1" as UnlockInvoiceId,"1" as PayFromLink, DisableUser as PaymentStatus,Phone,CustomerId as RecordId , CONVERT(CONCAT_WS(" " , FirstName, LastName, "<br>", Phone) USING utf8) as PayerDetails , CONVERT(CONCAT(UserName) USING utf8) as ShortDetails, c.AddedAt as DateTime, UserName as Amount, "customers" as "Table" from tbl_gf_customers c
where CustomerId LIKE "%'.$search.'%" OR FirstName LIKE "%'.$search.'%"  OR LastName LIKE "%'.$search.'%"  OR UserName LIKE "%'.$search.'%" ) dum ORDER BY RecordId DESC');
$count = $objDBCD14->numRows($records);

// CONVERT(o.OrderPaymentId USING utf8)
$payments = $customers = $orders = $statements = array();
if($count != 0 && $search != ''){
	$link = $img = $title = $desc = $datetime = $price = '';
	$i = 1;
	while($row = $objDBCD14->fetchNextObject($records))
	{
		if($row->Table == 'payments'){
			$row->Link = 'einvoices.php?frmId=274&fTypeId=7&txtPaymentId='.$row->RecordId;
			$row->Desc = $row->ShortDetails . '<br>' . $row->PayerEmail;
				if($row->PaymentStatus == 1){
					$row->StatusSign = '<span class="label label-warning">Unpaid</span>';
				}
				if($row->PaymentStatus == 2){
					$row->StatusSign = '<span class="label label-success">Paid</span>';
				}
				if($row->PaymentStatus == 3){
					$row->StatusSign = '<span class="label label-danger">Cancel</span>';
				}
				if($row->PaymentStatus == 4){
					$row->StatusSign = '<span class="label label-info">Refunded</span>';
				}
				if($row->PaymentStatus == 5){
					$row->StatusSign = '<span class="label label-info">Review</span>';
				}

				$type = 'Anyother';
				if($row->IsStore == 1){
					$type = 'Store Order';
				}
				else if($row->ByAdmin == 1){
					$type = 'Admin Created';
				}
				else if($row->IsWithDraw == 1){
					$type = 'With Draw';
				}
				else if($row->PayFromLink == 1){
					$type = 'Link Payment';
				}
				else if($row->UnlockInvoiceId > 0){
					$type = 'Other Webs';
				}
				$row->Type = $type;

			$payments[] = $row;
		}
		else if($row->Table == 'orders'){

			if($row->PaymentStatus == 1){
				$row->StatusSign = '<span class="label label-warning">Unpaid</span>';
			}
			if($row->PaymentStatus == 2){
				$row->StatusSign = '<span class="label label-success">Paid</span>';
			}
			if($row->PaymentStatus == 3){
				$row->StatusSign = '<span class="label label-danger">Cancel</span>';
			}
			if($row->PaymentStatus == 4){
				$row->StatusSign = '<span class="label label-info">Refunded</span>';
			}
			if($row->PaymentStatus == 5){
				$row->StatusSign = '<span class="label label-info">Review</span>';
			}

			$row->Link = 'eorder_service_history.php?frmId=265&fTypeId=22&txtOrderId='.$row->RecordId;
			$row->Desc = $row->ShortDetails . '<br>' . $row->PayerEmail;
			$orders[] = $row;
		}
		else if($row->Table == 'statements'){
			$row->Link = 'customerstatement.php?txtHistory='.$row->RecordId.'&userId='.$row->CustomerId;
			$row->Desc = $row->ShortDetails . '<br>' . $row->PayerEmail;
			$statements[] = $row;
		}
		else if($row->Table == 'customers'){

			// For Disable
			$row->StatusSign = '<span class="label label-success">Verified</span>';
			if($row->PaymentStatus == 1){
				$row->StatusSign = '<span class="label label-danger">Not Verified</span>';
			}

			$row->Link = 'overview.php?id='.$row->RecordId;
			$row->Desc = $row->ShortDetails . '<br/>' . $row->PayerDetails;
			$customers[] = $row;
		}
	}
}


include 'bckdmenu.php';
?>
<link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css" rel="stylesheet">
<style>
.img-sm {
	vertical-align: top;
    margin-right: 14px;
    width: 90px;
    height: 60px;
}

.rounded-circle, .settings-panel .color-tiles .tiles {
    border-radius: 50% !important;
}

body{
    margin-top:20px;
    background:#FAFAFA;
}
.order-card {
    color: #fff;
}

.bg-c-blue {
	background: linear-gradient(45deg,#002a5b00,#2632380a);
    color: #000;
}

.card {
    border-radius: 5px;
    -webkit-box-shadow: 0 1px 2.94px 0.06px rgba(4,26,55,0.16);
    box-shadow: 0 1px 2.94px 0.06px rgba(4,26,55,0.16);
    border: none;
	border-bottom: 1px solid #aeaeae;
    -webkit-transition: all 0.3s ease-in-out;
    transition: all 0.3s ease-in-out;
}

.card .card-block {
    padding: 5px 10px;
}

.order-card i {
    font-size: 26px;
}

.f-left {
    float: left;
}

.f-right {
    float: right;
}    
.order-card:hover{
	box-shadow: 0 0 11px #3b484c;
	text-decoration: none;
}
.inline-block{
	display: inline-block;
}
.w-100{
	width: 100%;
}
#payments .mainDiv , #orders .mainDiv , #statements .mainDiv{ 
	display:none;
}
#loadMorepayments , #loadMoreorders , #loadMorestatements  {
    display: block;
    cursor:pointer;
}
@media (min-width: 768px){
	.responsiveset{
		inline-size: 200px;
		overflow-wrap: break-word;
	}
}
</style>

<div class="">
    <hr>
    <ol class="breadcrumb">
        <li><a href="#">Search Results</a></li>
        <li class="pull-right"><a href="" class="text-muted"><i class="fa fa-refresh"></i></a></li>
    </ol>
    <div class="row">
        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
			<!--	
			<div class="well search-result">
				<form action="advancesearch.php" method="get">
					<div class="input-group">
						<input type="text" class="form-control" placeholder="Search" name="search" id="search" value="<? //echo $search; ?>">
						<span class="input-group-btn">
							<button class="btn btn-info btn-lg" type="submit" style="padding: 5px 16px;">
								<i class="glyphicon glyphicon-search"></i>
								Search
							</button>
						</span>
					</div>
				</form>
            </div>
			-->
				<?php
				if(count($customers) != 0 && $search != '')
				{
					echo '<h2 class="col-xs-12 col-sm-12 col-md-12 col-lg-12" style="width: 98%; margin-left: 14px !important; background: linear-gradient(45deg,#002a5bb3,#263238db);color: #fff;padding: 9px;margin: 0px;font-weight: 700 !important;font-size: 19px;">Clients <i class="fa fa-user"></i> </h2>';
					$link = $img = $title = $desc = $datetime = $price = '';
					$i = 1;
					foreach($customers as $row){?>
						<div class="col-md-4">
						<ul class="list-group list-group-horizontal">
			
						<li class="list-group-item inline-block w-100">
						<a href="<? echo $row->Link; ?>" target="_blank" style="text-decoration: unset;">
							<img class="img-sm rounded-circle"  src="https://www.seekpng.com/png/detail/73-730482_existing-user-default-avatar.png" alt="profile"> 	
							<div class="inline-block">	
								<p><strong><? echo $row->ShortDetails; ?></strong></p>
								<span><? echo $row->PayerDetails; ?></span>
							</div>
							<span style="float:right;"><?php echo $row->StatusSign; ?></span>
						</a>
						</li>
							
						</ul>	
					</div>	
					<?php		
					}	
				}
			?>	
			<div class="clearfix"></div>

			<div class="col-md-4 col-xl-3" id="payments">
				<h2 style="background: linear-gradient(45deg,#002a5bb3,#263238db);color: #fff;padding: 9px;margin: 0px;font-weight: 700 !important;font-size: 19px;">Invoices <i class="fa fa-dollar float-right"></i> </h2>
				<div class="list-group">

				<?php
				if(count($payments) != 0 && $search != '')
				{
					$link = $img = $title = $desc = $datetime = $price = '';
					$i = 1;
					foreach($payments as $row){
					?>	
						<a href="<? echo $row->Link; ?>" target="_blank" style="text-decoration: unset;" class="mainDiv">
							<div class="card bg-c-blue order-card">
								<div class="card-block">		
									<table class="table table-responsive" style="margin-bottom: 0px;">
										<tr>
											<td width="300" style="padding:2px; border: none; ">
													<h4>
														<p class="d-block responsiveset"><strong class="d-block" style="font-size: 16px;"><? echo $row->ShortDetails; ?></strong></p>
														<p class="d-block"><strong style="margin-top: 16px;display: block;"></strong></p>
														<span style=" font-size: 16px; line-height: 1.4; ">Inv #: <? echo $row->RecordId . '<br>' . $row->PayerDetails; ?></span>
													</h4>
											</td>
											<td style="float:right; padding:2px; border: none; ">
											<span style=" font-size: 20px;"><strong><? echo number_format($row->Amount,2) . '$'; ?></strong></span>
										</td>
										</tr>
										<tr>
											<td>
											<span style=" font-size: 20px;margin: 0 auto;text-align: center;">	
												<strong><span class="label label-info"><strong><? echo $row->Type ; ?></strong></span></strong>
											</span>
											</td>
											<td><span style=" font-size: 20px;margin: 0 auto;text-align: center;display: block;"><strong><? echo $row->StatusSign; ?></strong></span></td>	

										<tr>
									</table>
								</div>
							</div>
						</a>
						
				<? $i++; } }  ?>		
				</div>
				<div id="loadMorepayments" class="btn btn-info d-block">Load more</div>

			</div>
			
			
			<div class="col-md-4 col-xl-3"  id="orders">
				<h2 style="background: linear-gradient(45deg,#002a5bb3,#263238db);color: #fff;padding: 9px;margin: 0px;font-weight: 700 !important;font-size: 19px;">Orders <i class="fa fa-cart float-right"></i> </h2>
				<div class="list-group">

				<?php
				if(count($orders) != 0 && $search != '')
				{
					$link = $img = $title = $desc = $datetime = $price = '';
					$i = 1;
					foreach($orders as $row){
					?>	
						<a href="<? echo $row->Link; ?>" target="_blank" style="text-decoration: unset;" class="mainDiv">
							<div class="card bg-c-blue order-card">
								<div class="card-block">		
									<table class="table table-responsive" style="margin-bottom: 0px;">
										<tr>
											<td width="300" style="padding:2px; border: none; ">
													<h4>
														<p class="d-block responsiveset"><strong class="d-block" style="font-size: 16px;"><? echo $row->ShortDetails; ?></strong></p>
														<p class="d-block"><strong style="margin-top: 16px;display: block;"></strong></p>
														<span style=" font-size: 16px; line-height: 1.4; ">Order #: <? echo $row->RecordId . '<br>' . $row->PayerDetails; ?></span>
													</h4>
											</td>
											<td style="float:right; padding:2px; border: none; ">
											<span style=" font-size: 20px;"><strong><? echo number_format($row->Amount,2) . '$'; ?></strong></span>
										</td>
										</tr>
										<tr>
											<td></td>
											<td><span style=" font-size: 20px;margin: 0 auto;text-align: center;display: block;"><strong><? echo $row->StatusSign; ?></strong></span></td>	

										<tr>
									</table>
								</div>
							</div>
						</a>
						
				<? $i++; } }  ?>		
				</div>

				<div id="loadMoreorders" class="btn btn-info d-block">Load more</div>
			</div>

			
			<div class="col-md-4 col-xl-3"  id="statements">
				<h2 style="background: linear-gradient(45deg,#002a5bb3,#263238db);color: #fff;padding: 9px;margin: 0px;font-weight: 700 !important;font-size: 19px;">Statements <i class="fa fa-dollar float-right"></i> </h2>
				<div class="list-group">

				<?php
				if(count($statements) != 0 && $search != '')
				{
					$link = $img = $title = $desc = $datetime = $price = '';
					$i = 1;
					foreach($statements as $row){
					?>	
						<a href="<? echo $row->Link; ?>" target="_blank" style="text-decoration: unset;" class="mainDiv">
							<div class="card bg-c-blue order-card">
								<div class="card-block">		
									<table class="table table-responsive" style="margin-bottom: 0px;">
										<tr>
											<td width="300" style="padding:2px; border: none; ">
													<h4>
														<p class="d-block responsiveset"><strong class="d-block" style="font-size: 16px;"><? echo $row->ShortDetails; ?></strong></p>
														<p class="d-block"><strong style="margin-top: 16px;display: block;"></strong></p>
														
													</h4>
											</td>
											<td style="float:right; padding:2px; border: none; ">
											<span style=" font-size: 20px;"><strong><? echo number_format($row->Amount,2) . '$'; ?></strong></span>
										</td>
										</tr>
									</table>
								</div>
							</div>
						</a>
						
				<? $i++; } }  ?>		
				</div>
				<div id="loadMorestatements" class="btn btn-info d-block">Load more</div>
			</div>


        </div>
    </div>
</div>

<?php include 'footer.php';?> 

<script>
	$(document).ready(function () {

		size_li = $("#payments .mainDiv").size();
		if(size_li <= 10){
			$('#loadMorepayments').hide();
		}
		x=10;
		$('#payments .mainDiv:lt('+x+')').show();
		$('#loadMorepayments').click(function () {
			x= (x+10 <= size_li) ? x+10 : size_li;
			$('#payments .mainDiv:lt('+x+')').show();
			//$('#showLess').show();
			if(x == size_li){
				$('#loadMorepayments').hide();
			}
		});

		
		size_li = $("#orders .mainDiv").size();
		if(size_li <= 10){
			$('#loadMoreorders').hide();
		}
		x=10;
		$('#orders .mainDiv:lt('+x+')').show();
		$('#loadMoreorders').click(function () {
			x= (x+10 <= size_li) ? x+10 : size_li;
			$('#orders .mainDiv:lt('+x+')').show();
			//$('#showLess').show();
			if(x == size_li){
				$('#loadMoreorders').hide();
			}
		});

		
		size_li = $("#statements .mainDiv").size();
		
		if(size_li <= 10){
			$('#loadMorestatements').hide();
		}
		x=10;
		$('#statements .mainDiv:lt('+x+')').show();
		$('#loadMorestatements').click(function () {
			x= (x+10 <= size_li) ? x+10 : size_li;
			$('#statements .mainDiv:lt('+x+')').show();
			//$('#showLess').show();
			if(x == size_li){
				$('#loadMorestatements').hide();
			}
		});

	});
</script>