<? include "template$THEME/shop-header-client.php"; ?>
<link rel="stylesheet" type="text/css" href="<? echo $BASE_URL;?>assets/plugins/bootstrap-switch/static/stylesheets/bootstrap-switch.css"/>

<!--**********************************
	Content body start
***********************************-->

<style>
	.page-titles{
		margin: 0px -20px;
	}
	.product {
		display: flex;
		font-size: 14px;
		line-height: 22px;
	}
	.long-list * {
		box-sizing: border-box;
	}
	.product__image {
		flex-basis: 72px;
		width: 72px;
		height: 72px;
		margin-right: 24px;
	}
	.product__image img {
		position: relative;
		top: 50%;
		left: 50%;
		max-width: 100px;
		height: 54px;
		max-height: 100%;
		-webkit-transform: translate(-50%, -50%);
		transform: translate(-50%, -50%);
	}
	.product__info {
		flex: 1;
		word-wrap: break-word;
		width: 300px;
    	text-align: left;
	}
	.long-list * {
		box-sizing: border-box;
	}
	.product__details-wrapper {
		display: flex;
	}
	a.product__name {
		color: #1f2328;
	}
	.product__name {
		flex-basis: 100%;
		display: inline;
		overflow: hidden;
		margin: -12px 0 0 -8px;
		padding: 8px 10px 4px 8px;
		vertical-align: baseline;
		cursor: pointer;
		font-size: 16px;
		line-height: 24px;
		font-weight: 600;
		color: #1f2328;
		word-wrap: break-word;
		word-break: break-word;
	}
	a.product__sku {
		color: #7d8d9e;
	}
	.product__status {
		white-space: nowrap;
		margin-top: 20px;
	}
	.product__status {
		vertical-align: top;
	}
	.list-item__actions {
		max-width: 35%;
		display: block;
		margin-top: -5px;
	}
	.list-item__ribbons {
		display: inline-block;
		margin-bottom: 8px;
		margin-left: auto;
		padding-left: 60px;
		text-align: right;
		vertical-align: middle;
	}
	.dropdown-menu li{
		font-size: 14px;
		padding: 3px 10px;
		border-bottom: 1px solid #dbd1d1;
	}
	.ribbon--nowrap {
		white-space: nowrap;
	}
	.ribbon{
		-webkit-font-smoothing: antialiased;
		transition: background-color .1s linear 0s;
		word-wrap: break-word;
		word-break: break-word;
	}
	.product__price {
		display: inline-block;
		margin-top: 0;
		vertical-align: middle;
		font-size: 17px;
		line-height: 28px;
		color: #1f2328;
		margin-bottom: 8px;
		margin-left: auto;
		padding-left: 16px;
		white-space: nowrap;
		font-weight: 600;
	}
	.product-instock--yes, .product-instock--yes .btn.btn-default {
		color: #1f2328;
	}
	.product-instock {
		display: inline-block;
		padding-bottom: 4px;
		vertical-align: top;
		font-size: 14px;
		line-height: 22px;
		margin-left: 9%;
		color: #a5a5a5;
	}
	.form-check{
		padding-left: 0px;
		position: initial;
		text-align: center;
	}
	.list-item {
		border-width: 1px;
		transition: border-color 100ms ease-out;
	}
	.card-body{
		padding: 0px;
	}
	.long-list {
		box-shadow: 0 5px 10px rgb(0 0 0 / 15%);
	}
	.card{
		margin-top: 5px;
		border-radius: 0px;
	}
	.inline-text-tag--highlight {
		background: #1f2328;
	}
	.table .tdWidth{
		padding: 22px 16px;
	}
	.inline-text-tag {
		display: inline-block;
		margin: -2px 0;
		padding: 2px 8px;
		border-radius: 2px;
		color: #fff;
		font-weight: 500;
		font-size: 12px;
		line-height: 18px;
		min-width: 100px;
	}
	.firstTd{
		padding: 12px 0px 15px 31px !important;
	}
	.has-switch span, .has-switch label{
		font-size: 11px;
		line-height: 11px;
		font-weight: 700;
	}
	.list-item-details__link {
		display: inline-block;
		align-items: center;
		align-self: stretch;
		cursor: pointer;
		-ms-grid-column-align: center;
		justify-items: center;
		float: right;
	}
	.list-item-details__link::after {
		content: '';
		display: block;
		width: 25px;
		height: 25px;
		float: right;
		background: url(<? echo $BASE_URL;?>assets/img/arrow.svg) center top no-repeat;
		margin-left: 30px;
		margin-top: -10px;
	}
	.price{
		color: #1f2328;
		display: inline-block;
		text-align: right;
		margin-left: 12px;
		font-size: 15px;
	}
	.ms-auto{
		margin-top: 10px;
	}
	.dropdownct{
		display: inline-block;
		margin-left: 63px;
	}
	.dropdown-toggle-ct{
		width: 125px;
		border-radius: 0;
	}
	.dropdown-toggle::after {
		font-size: 20px;
		margin-right: -10px;
	}
	tr button.btn.btn-primary {
		border: 1px solid #aeaeae;
		border-radius: 6px;
		background: #fff;
		color: #000;
	}
	.btn-reveal-trigger{
		border: 2px solid #dce0e5;
	}
	.btn-reveal-trigger:hover {
		background-color: #d9e1ea;
	}
	
	.fa-plus{
		color: #fff;
	}
	.ctButtons{
		margin-bottom: 10px;
		background-color: #1EAAE7 !important;
		color: #fff !important;
	}
	.ctDanger{
		background-color: #FF2E2E;
		border-color: #FF2E2E;
		color: #fff;
	}
	
	.product__details {
		margin-top: 20px;
		margin-left: 13px;
	}
	.ctLineHeight{
		line-height: 16px;
	}
	tr.disableRow {
		background: whitesmoke;
	}
	
	
	.switch {
	  position: relative;
	  display: inline-block;
	  width: 62px;
	  height: 20px;
	}

	.switch input {display:none;}

	.slider {
	  position: absolute;
	  cursor: pointer;
	  top: 0;
	  left: 0;
	  right: 0;
	  bottom: 0;
	  background-color: #7676769e;
	  -webkit-transition: .4s;
	  transition: .4s;
	}

	.slider:before {
	  position: absolute;
	  content: "";
	  height: 12px;
		width: 12px;
		left: 5px;
		bottom: 4px;
	  background-color: white;
	  -webkit-transition: .4s;
	  transition: .4s;
	}

	input:checked + .slider {
	  background-color: #2ab934;
	}

	input:focus + .slider {
	  box-shadow: 0 0 1px #2196F3;
	}

	input:checked + .slider:before {
	  -webkit-transform: translateX(40px);
	  -ms-transform: translateX(40px);
	  transform: translateX(40px);
	}

	/*------ ADDED CSS ---------*/
	.on
	{
	  display: none;
	}

	.on, .off
	{
	  color: white;
	  position: absolute;
	  transform: translate(-50%,-50%);
	  top: 50%;
	  left: 50%;
	  font-size: 10px;
	  font-family: Verdana, sans-serif;
	  font-weight: 700;
	}

	input:checked+ .slider .on
	{display: block;}

	input:checked + .slider .off
	{display: none;}

	/*--------- END --------*/

	/* Rounded sliders */
	.slider.round {
	  border-radius: 34px;
	}

	.slider.round:before {
	  border-radius: 50%;}
	  
	  .label-info {
		background: #1eaae7;
		color: #fff;
	}
	
	.card-tabs .nav-tabs .nav-link.active {
		background: #1EAAE7;
		color: #fff;
	}
	.nav-tabs{
		margin-bottom: 10px;
		background: #e1e2e5;
		border-radius: 0px;
	}
	.card-tabs .nav-tabs .nav-link {
		border-radius: 0px;
		padding: 7px 20px;
		font-weight: 600;
		font-size: 17px;
		border: 1px solid #c9c9c9;
		color: #7e7e7e;
		
	}
</style>



        <!--**********************************
            Content body start
        ***********************************-->
        <div class="content-body">
			<div class="container-fluid">
				
				<h2><strong> New Orders </strong></h2>
				
				<div class="card-tabs card-action card-tabs mt-3 mt-sm-0">
					<ul class="nav nav-tabs" role="tablist">
						<li class="nav-item">
							<a class="nav-link <? if($CURRENT_PAGE=='shop-rtlhistory.php' || $CURRENT_PAGE=='store_order_process.php' ) echo 'active' ;?>"  href="<? echo $BASE_URL;?>shop-rtlhistory.php">New Orders</a>
						</li>
						<li class="nav-item">
							<a class="nav-link <? if($CURRENT_PAGE=='store_order_accepted.php' ) echo 'active' ;?>"  href="<? echo $BASE_URL;?>store_order_accepted.php?statusId=4">In-Process Orders</a>
						</li>
						<li class="nav-item">
							<a class="nav-link <? if($CURRENT_PAGE=='shop-storehistory.php' ) echo 'active' ;?>"  href="<? echo $BASE_URL;?>shop-storehistory.php">Orders History</a>
						</li>
					</ul>
				</div>
										
			   <div class="row">
                    <div class="col-lg-12">
						
					 <? if($countStoreOrders != 0){ ?>
                        <div class="card">
                            <div class="card-body">
                                <div class="table-responsive long-list">
                                    <table class="table table-sm mb-0 table-responsive-lg text-black">
                                        <thead>
										<tr>
											<th nowrap="nowrap" width="3%">Sr. #</th>
											<th style=" text-align: center; ">Service Name</th>
											<th>Total Orders</th>
											<!-- <th>Api</th> -->
											<th>Status</th>
										    <th>Action</th>
										</tr>
										</thead>
                                        <tbody id="orders">
                                           
										    <?
												$i = 1;
												while($row = $objDBCD14->fetchNextObject($rsDataStoreOrders))
												{
													if($row->ItemStatus == '1') //pending
														$badgeColor =  'warning';
													else if($row->ItemStatus == '2') //Success
														$badgeColor =  'success';
													else if($row->ItemStatus == '3') //Cancel
														$badgeColor =  'danger';
													else if($row->ItemStatus == '4') //In-Process
														$badgeColor =  'info';
													
												?>
                                            <tr class="btn-reveal-trigger <? echo ($row->IsDisabled == 1 ? 'disableRow' : ''); ?>" id="rowId_<? echo $row->Id; ?>">
                                                <td class="py-2 firstTd">
                                                    <? echo $i; ?>
                                                </td>
												
                                                <td class="py-2 tdWidth" style="text-align: center; display: flex;">
                                                    <div class="product" style="margin: 0 auto;">
														   <div class="product__image">
															  <a class="gwt-Anchor" href="<? echo $BASE_URL;?>shop/rtladd?id=<? echo $row->ServiceId; ?>">
																<? 
																	$image = $defaultImage;
																	if(str_replace(' ','',$row->Pic)){
																		$image = $UPLOAD_FOLDER.$THEME.'/'.$row->Pic;	
																	} 
																?>	
																
																<img class="gwt-Image" src="<? echo $image; ?>">
																 
																 <div class="gwt-Label product-placeholder colored-background-3" aria-hidden="true" style="display: none;"></div>
															  </a>
														   </div>
														   <div class="product__info">
															  <div class="product__details-wrapper">
																 <div class="product__details">
																	<a class="product__name" href="store_order_process.php?statusId=2&sId=<? echo($row->ServiceId);?>"><? echo $row->ServiceTitle; ?></a> 
																	
																	<span style="margin-left: 0px;" class="product-instock product-instock--yes"><? echo $row->ShortDetails; ?></span>
																 </div>

																 
																<div class="product__status">
																	<? if($row->MessageFromServer != ''){  ?>

																		<i data-toggle="tooltip" data-placement="top" title="<? echo $row->MessageFromServer; ?>" class="fa fa-flag" style="color: red;"></i>
																		
																	<? }  ?>
																</div>
																
																
															  </div>
														   </div>
														</div>
												</td>
												<td>
												<span class="label label-primary"> 
													<? echo $row->totalServiceOrders;?>
												</span>
												</td>
												
												<!-- <td>
													<? if($row->APITitle != ''){ ?>
														<span style="margin-left: 0px; display: block; color: #90909091; font-weight: 600;" class="product-instock product-instock--yes">
														Api: 	
														<? echo $row->APITitle; ?></span>
													
														<span style="margin-left: 0px; display: block; color: #90909091; font-weight: 600;" class="product-instock product-instock--yes">
														Service: 	
														<? echo $row->ServiceName; ?></span>

													<? } ?>
												</td> -->
												<td>
												  <span class="label label-<? echo $badgeColor;?>">
													<? echo $row->ServiceStatus; ?>
												  </span>
												</td> 
												<td>
													<a href="store_order_process.php?statusId=2&sId=<? echo($row->ServiceId);?>" ><i class="fa fa-search-plus"></i></a>
													 
													<? if (empty($row->APITitle) || $row->MessageFromServer != '') { 
														echo '&nbsp';
														?>
														<a href="store_order_api_assign.php?statusId=2&sId=<? echo($row->ServiceId);?>"> <i class="fa fa-cog"></i> </a>
													<? } ?>
												</td>
                                            </tr>
                                            
											 <?
                                            $i++;
												}
											?>
											
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
						<? }
						else
							echo '<p class="alert alert-primary text-center" style="padding: 5px;">No Services found</p>'; ?>
                    </div>
                </div>
            </div>
        </div>
       
<? include "template$THEME/shop-footer-client.php"; ?>

<script src="<? echo $BASE_URL;?>assets/plugins/bootstrap-switch/static/js/bootstrap-switch.js"></script>

<script src="https://shopvseven.futuelink.com/template1/js/bootstrap-notify.min.js" ></script>
	
<script>
	$(document).ready(function() {
	$('[data-toggle="tooltip"]').tooltip();
	});
</script>