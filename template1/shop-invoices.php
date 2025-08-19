<? include "template$THEME/shop-header-client.php"; ?>
<style>
	.fa-download{
		font-size: 23px;
		vertical-align: middle;
		margin: 0px 6px;
	}
	td:nth-child(2) > span , td:nth-child(4) > span {
		display: inline-block;
		width: 170px;
		white-space: nowrap;
		overflow: hidden !important;
		text-overflow: ellipsis;
	}
	.table tbody tr td:nth-child(1) , .table tbody tr td:nth-child(3){
		min-width: 65px !important;
	}
	td:nth-child(1) img {
		float: left;
	}
	.fancybox{
		color: #000 !important;
	}
	.fancybox:hover{
		color: #1EAAE7 !important;
		font-weight: 600;
	}
	.table > thead > tr > th{
		width: 200px;
	}
	.search-area-custom .form-control {
		background: #fff !important;
		border-width: 0px;
		padding-left: 20px;
		min-height: 35px;
		border-radius: 0px !important;
		width: 100%;
	}
	.media-body{
		min-width: 190px;
	}
	.table tbody tr td {
		vertical-align: middle !important;
		min-width: 130px;
	}
	.actionTd a {
		font-size: 17px;
	}
	.rowRefundRequest td {
		background: #e5e0dd73;
		border-bottom: 1px solid #00000029 !important;
	}
	.rowRefundRequest:hover{
		background: transparent !important;
	}
	td.actionTd{
		display: flex;
		padding: 25px 0px;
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
<!--**********************************
	Content body start
***********************************-->
<div class="content-body">					
	<div class="container-fluid">
		<div class="form-head mb-4">
			<h2 class="text-black font-w600 mb-0">Payment History</h2>
		</div>
		<div class="row">						
	<div class="col-xl-4 col-sm-6">
		<div class="card">
			<div class="card-body">
				<div class="media align-items-center">
					<div class="media-body">
					<a href="invoices?status=2">
						<h2 class="fs-38 text-black font-w600"><? echo isset($rsPaid->totalInvoices) ? $rsPaid->totalInvoices : '0'; ?> 
						<span class="fs-18">(<? echo isset($rsPaid->totalInvoicesSum) ? number_format($rsPaid->totalInvoicesSum,2) : '0'; ?>$)</span> <br/>
						<span class="fs-18">Paid Invoices</span></h2> 
					</a>	
					</div>
					<span class="p-3 border ml-auto rounded-circle">
						<svg width="34" height="34" viewBox="0 0 34 34" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M32.3668 9.72969C30.9793 6.78884 28.782 4.31932 26.0137 2.58667C22.1634 0.18354 17.6028 -0.579886 13.1815 0.442442C8.7603 1.45813 4.99628 4.14008 2.59315 7.9904C0.183379 11.8407 -0.580047 16.3947 0.44228 20.8226C1.46461 25.2438 4.14656 29.0079 7.99024 31.411C10.6987 33.1038 13.8056 34 16.9854 34H17.1912C20.3577 33.9602 23.438 33.0441 26.1067 31.3579C26.8834 30.8666 27.1091 29.8443 26.6178 29.0676C26.1266 28.2909 25.1043 28.0652 24.3276 28.5564C22.1833 29.9173 19.7005 30.6542 17.1514 30.6874C14.5358 30.7206 11.98 29.997 9.74944 28.6095C6.64927 26.6711 4.49176 23.644 3.67522 20.0857C2.85869 16.5275 3.46943 12.8631 5.40787 9.76288C9.40424 3.37001 17.8617 1.4183 24.2545 5.41467C26.4851 6.80875 28.2509 8.79366 29.3662 11.157C30.4549 13.4605 30.8797 16.0163 30.5943 18.539C30.4947 19.4484 31.1453 20.2716 32.0614 20.3712C32.9709 20.4708 33.794 19.8202 33.8936 18.9041C34.2455 15.7641 33.7144 12.5909 32.3668 9.72969Z" fill="#2BC155"/>
							<path d="M22.4914 11.2377L14.4846 19.2445L11.5169 16.2768C10.8663 15.6262 9.81732 15.6262 9.16669 16.2768C8.51605 16.9274 8.51605 17.9764 9.16669 18.6271L13.3095 22.7699C13.6348 23.0952 14.0597 23.2545 14.4846 23.2545C14.9095 23.2545 15.3345 23.0952 15.6598 22.7699L24.8351 13.588C25.4857 12.9373 25.4857 11.8883 24.8351 11.2377C24.1844 10.5937 23.1354 10.5937 22.4914 11.2377Z" fill="#2BC155"/>
						</svg>
					</span>
				</div>
			</div>
		</div>
	</div>
	<div class="col-xl-4 col-sm-6">
		<div class="card">
			<div class="card-body">
				<div class="media align-items-center">
					<a href="invoices?status=1">
						<div class="media-body">
							<h2 class="fs-38 text-black font-w600"><? echo isset($rsUnPaid->totalInvoices) ? $rsUnPaid->totalInvoices : '0'; ?>
							<span class="fs-18">(<? echo isset($rsUnPaid->totalInvoicesSum) ? number_format($rsUnPaid->totalInvoicesSum,2) : '0'; ?>$)</span> <br/>
							<span class="fs-18">Total Unpaid Invoices</span>
							</h2>
						</div>
					</a>	
					<span class="p-3 border ml-auto rounded-circle">
						<svg width="34" height="34" viewBox="0 0 34 34" fill="none" xmlns="http://www.w3.org/2000/svg">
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
					</span>
				</div>
			</div>
		</div>
	</div>
	<div class="col-xl-4 col-sm-6">
		<div class="card">
			<div class="card-body">
				<div class="media align-items-center">
					<a href="invoices">
						<div class="media-body">
							<h2 class="fs-38 text-black font-w600"><? echo isset($rsTotal->totalInvoices) ? $rsTotal->totalInvoices : '0'; ?></br>
							<span class="fs-18">Total Invoices</span></h2>
						</div>
					</a>	
					<span class="p-3 border ml-auto rounded-circle">
						<svg width="34" height="34" viewBox="0 0 34 34" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M26.9165 1.41669H7.08317C5.58028 1.41669 4.13894 2.01371 3.07623 3.07642C2.01353 4.13912 1.4165 5.58046 1.4165 7.08335V17C1.4165 17.3757 1.56576 17.7361 1.83144 18.0018C2.09711 18.2674 2.45745 18.4167 2.83317 18.4167H9.9165V31.1667C9.91583 31.4376 9.99289 31.7031 10.1385 31.9316C10.2842 32.1601 10.4923 32.342 10.7382 32.4559C10.9847 32.5693 11.2585 32.6096 11.5273 32.5719C11.796 32.5343 12.0482 32.4202 12.254 32.2434L16.2915 28.7867L20.329 32.2434C20.5856 32.4628 20.9122 32.5834 21.2498 32.5834C21.5875 32.5834 21.9141 32.4628 22.1707 32.2434L26.2082 28.7867L30.2457 32.2434C30.5023 32.4628 30.8289 32.5834 31.1665 32.5834C31.3715 32.5819 31.574 32.5385 31.7615 32.4559C32.0074 32.342 32.2155 32.1601 32.3612 31.9316C32.5068 31.7031 32.5838 31.4376 32.5832 31.1667V7.08335C32.5832 5.58046 31.9862 4.13912 30.9234 3.07642C29.8607 2.01371 28.4194 1.41669 26.9165 1.41669ZM4.24984 15.5834V7.08335C4.24984 6.33191 4.54835 5.61124 5.0797 5.07988C5.61105 4.54853 6.33172 4.25002 7.08317 4.25002C7.83462 4.25002 8.55529 4.54853 9.08664 5.07988C9.61799 5.61124 9.9165 6.33191 9.9165 7.08335V15.5834H4.24984ZM29.7498 28.0925L27.129 25.84C26.8724 25.6205 26.5458 25.4999 26.2082 25.4999C25.8705 25.4999 25.5439 25.6205 25.2873 25.84L21.2498 29.2967L17.2123 25.84C16.9557 25.6205 16.6292 25.4999 16.2915 25.4999C15.9538 25.4999 15.6273 25.6205 15.3707 25.84L12.7498 28.0925V7.08335C12.7481 6.08812 12.4842 5.1109 11.9848 4.25002H26.9165C27.668 4.25002 28.3886 4.54853 28.92 5.07988C29.4513 5.61124 29.7498 6.33191 29.7498 7.08335V28.0925ZM26.9165 8.50002C26.9165 8.87574 26.7673 9.23608 26.5016 9.50175C26.2359 9.76743 25.8756 9.91669 25.4998 9.91669H16.9998C16.6241 9.91669 16.2638 9.76743 15.9981 9.50175C15.7324 9.23608 15.5832 8.87574 15.5832 8.50002C15.5832 8.1243 15.7324 7.76396 15.9981 7.49829C16.2638 7.23261 16.6241 7.08335 16.9998 7.08335H25.4998C25.8756 7.08335 26.2359 7.23261 26.5016 7.49829C26.7673 7.76396 26.9165 8.1243 26.9165 8.50002ZM26.9165 14.1667C26.9165 14.5424 26.7673 14.9027 26.5016 15.1684C26.2359 15.4341 25.8756 15.5834 25.4998 15.5834H16.9998C16.6241 15.5834 16.2638 15.4341 15.9981 15.1684C15.7324 14.9027 15.5832 14.5424 15.5832 14.1667C15.5832 13.791 15.7324 13.4306 15.9981 13.165C16.2638 12.8993 16.6241 12.75 16.9998 12.75H25.4998C25.8756 12.75 26.2359 12.8993 26.5016 13.165C26.7673 13.4306 26.9165 13.791 26.9165 14.1667ZM26.9165 19.8334C26.9165 20.2091 26.7673 20.5694 26.5016 20.8351C26.2359 21.1008 25.8756 21.25 25.4998 21.25H16.9998C16.6241 21.25 16.2638 21.1008 15.9981 20.8351C15.7324 20.5694 15.5832 20.2091 15.5832 19.8334C15.5832 19.4576 15.7324 19.0973 15.9981 18.8316C16.2638 18.5659 16.6241 18.4167 16.9998 18.4167H25.4998C25.8756 18.4167 26.2359 18.5659 26.5016 18.8316C26.7673 19.0973 26.9165 19.4576 26.9165 19.8334Z" fill="#858585"/>
						</svg>
					</span>
				</div>
			</div>
		</div>
	</div>
    
			<form action="#" class="horizontal-form" method="post" id="frmSrch" name="frmSrch" style="width:100%">
    			   
					<div class="col-md-12">
						<div class="row">
							<div class="col-md-5">
								<div class="form-group">
									<label class="control-label">From Date</label><br />
									<input autocomplete="off" class="form-control form-control-inline input-largest datepicker" type="text" name="txtFromDt" value="<? echo($dtFrom);?>" />
								</div>
							</div>
							<!--/span-->
							<div class="col-md-5">
								<div class="form-group">
									<label class="control-label">To Date</label><br />
									<input  autocomplete="off" class="form-control form-control-inline input-largest datepicker" type="text" name="txtToDt" value="<? echo($dtTo);?>" />
								</div>
							</div>
							<div class="col-md-2 mb-3" style=" margin-top: 35px; ">
								<button type="submit" class="btn btn-primary" >Search</button>

								<input type="button" value="Export" onclick="return exportPayments();" name="btnSubmit" class="btn btn-warning">

								<input type="hidden" name="userId" id="userId" value="<? echo $userId; ?>" />
								<input type="hidden" name="start" id="start" value="0" />
							</div>
						</div>
				</div>
			
			
			<div class="col-lg-12">
				<div class="d-sm-flex  d-block align-items-center row mb-2">
					<div class="col-md-10 col-9">
						<div class="dashboard_bar w-100">
							   <div class="input-group search-area d-inline-flex w-100">
								  <div class="input-group-append">
									 <button type="submit" class="input-group-text"><i class="flaticon-381-search-2"></i></button>
								  </div>
								  <input type="text" placeholder="Transaction ID/ Invoice ID/ Email/User Name" name="searchValue" value="<? echo($searchText);?>" class="form-control"> 
							   </div>
						 </div>
					</div>
					<div class="col-3 col-md-2">
					    <div class="input-group search-area search-area-custom ml-auto w-100">
							<select class="form-control status" name="status">
								<option value="">All</option>
								<?php
									while($row = $objDBCD14->fetchNextObject($status)){
										echo '<option '.($statusReq == $row->PaymentStatusId ? 'selected="selected"' : '').' value="'.$row->PaymentStatusId.'">'.$row->PaymentStatus.'</option>';
									}													
								?>
							</select>
						</div>
					</div>	
				</div>
				</form>
				
				
				<? if(isset($_REQUEST['message']) && $_REQUEST['message'] != '')
						echo '<div class="alert alert-success text-center" role="alert">'.$_REQUEST['message'].'</div>';
				?>
				<div class="table-responsive table-hover fs-14">
					<table class="table display mb-4 " id="example5">
						<thead>
							<tr>
								<th nowrap="nowrap"  class="text-center"><strong>Inv</strong></th>
                                <th><strong>Name</strong></th>
                                <th><strong>Amount</strong></th>
                                <th><strong>Method/Tr Id</strong></th>
                                <th><strong>Date</strong></th>
                                <th><strong>Payer Email</strong></th>
                                <th class="text-center"><strong>Status</strong></th>
                                <th style="width: 20%;"><strong>Action</strong></th>
							</tr>
						</thead>
						<tbody>
                            <?
                            if($totalRecords != 0)
                            {
								$icon = '';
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
									
									$reviewText = '';
									$cssContact = '';	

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
                                    <tr class="<?  echo ($row->RefundStatus == 1 && $row->PaymentStatusId != 4) ? 'rowRefundRequest' : ''; ?>">
                                        <td class="text-center">
										
										
										
										<? if($row->OrderNoAtMerchant != 0){ ?>
											<a <? echo $reviewText; ?>  style="text-decoration:underline; <?php echo $cssContact; ?>" class="text-black font-w500" href="<? echo $BASE_URL; ?>order_details.php?id=<? echo $row->OrderNoAtMerchant;?>"><? echo $row->OrderPaymentId; ?></a>
										<? }else{ ?>
											<a <? echo $reviewText; ?>  style="text-decoration:underline; <?php echo $cssContact; ?>" class="fancybox fancybox.ajax text-black font-w500" href="<? echo $BASE_URL; ?>shop-invoice.php?id=<? echo $row->OrderPaymentId;?>"><? echo $row->OrderPaymentId; ?></a>
										<? }?>	
										
										</td>
                                        <td><span class="fs-15 mb-0 text-nowrap text-black"><? echo (stripslashes($row->ShippingFName) ? stripslashes($row->ShippingFName) : $row->Email);?></span>
										
										
										<? if($row->OrderNoAtMerchant){
											echo '<span class="fs-12"><a href="'.$BASE_URL.'order_details.php?id='.$row->OrderNoAtMerchant.'"> <span style="text-decoration:underline; font-weight: 700; color: #000 !important; padding: 3px;" > Order# ' .$row->OrderNoAtMerchant.'</span> </a></span>';  } ?>
										
										</td>
                                        <td><h6 class="text-black">
										<? 
											if($row->StoreOrderAount > 0){
												echo $row->Currency.''.roundMe($row->StoreOrderAount);
											}
											else{
												echo $row->Currency.''.roundMe($row->Amount);
											}
											
										?>
										</h6></td>
                                        <td>
											<span class="text-black"><? echo($row->PaymentMethod == '' ? '-' : $row->PaymentMethod) . '<br/>';?></span>
											<? if($row->TransactionId){ ?>	
												<span class="text-black"><? echo stripslashes($row->TransactionId);?></span>
											<? } ?>
										</td>
                                        <td><span class="text-black"><? echo $row->PaymentDtTm ? convertDate($row->PaymentDtTm) : '-';?></span></td>
                                        <td><span class="fs-15 mb-0 text-nowrap text-black"><? echo stripslashes($row->PayerEmail);?></span></td>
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
                                echo '<tr><td colspan="8" style=" text-align: center; "><strong>No Invoices Found!</strong></td></tr>';
                            ?>
                        </tbody>
						
					</table>
					<div class="toolbar-bottom">
                        <div class="toolbar">
                            <div class="sorter">
                                <?        
                                $row = $objDBCD14->queryUniqueObject("SELECT COUNT(OrderPaymentId) AS TotalRecs FROM tbl_gf_order_payments A WHERE 
                                            A.CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."'" . $searchConcat);
								$totalRows = $row->TotalRecs;
                                if($totalRows > $limit)
                                    doShopPages($page_name, $back, $start, $txtlqry, $totalRows, $limit, $eu, $pLast, $thisp, $next);
                                ?>
                            </div>
                        </div>
                    </div>
				</div>
			</div>
		</div>
	</div>
</div>
<!--**********************************
	Content body end
***********************************-->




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
<div class="modal fade" id="showModal2" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel"></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<? include "template$THEME/shop-footer-client.php"; ?>
<script>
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




$(document).ready(function(){
	
	var url = "<?php echo $BASE_URL; ?>";
	
    $(document).on('click','a.showPayTabCustomerLink',function (){
        var id = $(this).attr('data-id');
        var name = $(this).attr('data-name');
		var link = url+'shop/pay_invoice?f='+id;
		$('#showModal2').modal('show');
		$('.modal-title').html('Customer ' +name);
		$('.modal-body').html('<h4>Link: <a href="'+link+'">'+link+' </a></h4>');
		$('.modal-body').html('<input type="text" value="'+link+'" id="myInput2" class="form-control"> <button onclick="myFunction2()" class="btn btn-primary" style="margin-top: 11px;">Copy text</button>');
		
    });
});	

function myFunction2() {
  /* Get the text field */
  var copyText = document.getElementById("myInput2");

  /* Select the text field */
  copyText.select();
  copyText.setSelectionRange(0, 99999); /* For mobile devices */

  /* Copy the text inside the text field */
  document.execCommand("copy");

  /* Alert the copied text */
  alert("Copied the text: " + copyText.value);
}

function exportPayments()
{
	window.location.href='<?php echo $BASE_URL; ?>exportrinvoices.php';
}

</script>