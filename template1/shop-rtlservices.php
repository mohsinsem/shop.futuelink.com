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
	.card {
		border: 1px solid #aeaeae59;
		padding: 5px 10px;
		border-radius: 10px;
	}
	.min-three-lines {
	  line-height: 1.2; /* Adjust this value as needed */
	  height: 3.6em; /* 3 lines with 1.2em line-height */
	  overflow: hidden;
	}
	@media (min-width: 992px){
		.modal-lg, .modal-xl {
			max-width: 1300px;
		}
	}
	
	.slider.round:before {
	  border-radius: 50%;}
	  
	   .ring {
     position: fixed;
     top: 49%;
     left: 50%;
     transform: translate(-50%,-50%);
     width: 100px;
     height: 100px;
     background: #b3b5b9;
     border: 3px solid #3c3c3c;
     border-radius: 50%;
     text-align: center;
     line-height: 100px;
     font-family: sans-serif;
     font-size: 11px;
     color: #fff;
     letter-spacing: 4px;
     text-transform: uppercase;
     text-shadow: 0 0 10px #fff000;
     box-shadow: 0 0 20px rgb(0 0 0 / 50%);
     z-index: 99999999;
}
 .ring:before {
     content:'';
     position:absolute;
     top:-3px;
     left:-3px;
     width:100%;
     height:100%;
     border:3px solid transparent;
     border-top:3px solid #fff000;
     border-right:3px solid #fff000;
     border-radius:50%;
     animation:animateC 2s linear infinite;
}
 .ringspan {
     display:block;
     position:absolute;
     top:calc(50% - 2px);
     left:50%;
     width:50%;
     height:4px;
     background:transparent;
     transform-origin:left;
     animation:animate 2s linear infinite;
}
 .ringspan:before {
     content:'';
     position:absolute;
     width:16px;
     height:16px;
     border-radius:50%;
     background:#fff000;
     top:-6px;
     right:-8px;
     box-shadow:0 0 20px #fff000;
}
 @keyframes animateC {
     0% {
         transform:rotate(0deg);
    }
     100% {
         transform:rotate(360deg);
    }
}
 @keyframes animate {
     0% {
         transform:rotate(45deg);
    }
     100% {
         transform:rotate(405deg);
    }
}
 .bodyOpacity{
     opacity: 0.7;
}
	 <? if($allowFreeHand == 0){ ?> 
	  .packageExpire{
		border: 3px solid #ffffff;
		background-color: #cccccc63;
		color: #1d4293;
		pointer-events: none;
		margin-bottom: 7px;
		margin-top: 5px;
	  }
	 <? } ?> 
	
	.new-arrival-product .new-arrivals-img-contnent img {
		height: 170px;
	}
	.new-arrival-content h4{
		margin-top: 20px;
		line-height: 1.2; /* Adjust this value as needed */
		height: 3.6em; /* 3 lines with 1.2em line-height */
		overflow: hidden;
	}
	.new-arrival-content .price{
		font-size: 20px;
	}
</style>



        <!--**********************************
            Content body start
        ***********************************-->
        <div class="content-body">
			<div class="container-fluid">
				<span style=" color: <? echo ($isExpired == 1 ? 'red;' : '#7d8d9e;'); ?> margin-top: -18px; position: absolute;"><? echo $textPckg; ?> </span> 
				
				<span class="" style=" color: #7d8d9e; margin-right: 14px; margin-top: 6px; display: block;" >Services Added: <strong> <? echo $countStoreServices; ?></strong></span>
				
				<span class="" style=" color: #7d8d9e; margin-right: 14px; display: block; margin-bottom: 20px;" >Services Remaining: <strong><? echo $totalservicesAllow; ?></strong></span>
			   
			   <div class="row">
                    <div class="col-lg-12">
						
						<? if(isset ($_SESSION['GSM_FUS_ECustomerId']) && $_SESSION['GSM_FUS_ECustomerId'] != '' && $isMerchant == 1 && $isDisableMerchantStore == 0 && $storeName == ''){ ?>
					
							<a href="javascript:void(0)" class="ctButtons btn btn-rounded btn-primary cantAdd" style="margin-bottom: 10px; "><span class="btn-icon-start"><i class="fa fa-plus color-primary"></i></span> Add New Product</a>
						
						<? }else if($totalservicesAllow > 0){ ?>
							
							<a href="<? echo $BASE_URL;?>shop/rtladd" class="ctButtons btn btn-rounded btn-primary"><span
							class="btn-icon-start text-primary"><i class="fa fa-plus color-primary"></i></span> Add New Product</a>
							
						<? }else{ ?>
						
							<a href="javascript:void(0)" class="ctButtons btn btn-rounded btn-primary noProductAccess"><span
							class="btn-icon-start text-primary"><i class="fa fa-plus color-primary"></i></span> Add New Product</a>
							
						<? } ?>
						
						<a href="javascript:void(0)" class="btn btn-rounded btn-danger float-right ctDanger deleteStoreMultiProduct"><span
							class="btn-icon-start text-danger"><i style="color: #fff;" class="fa fa-trash"></i>
						</span>Delete Products</a>
						
						
						<a style="background: #2bc155; margin-right: 15px; color: #fff;" href="<? echo $BASE_URL;?>shop-packages.php?type=store" class="btn btn-rounded btn-success float-right"><span
							class="btn-icon-start"><i style="color: #fff;" class="fa fa-star"></i>
						</span>Upgrade</a>
						
						
						<a style="margin-right: 15px; color: #fff;" href="<? echo $BASE_URL;?>shop-import-services.php" class="btn btn-rounded btn-primary float-right"><span
							class="btn-icon-start"><i style="color: #fff;" class="fa fa-copy"></i>
						</span>Copy Store Services </a>
						
						
						
						
							<a style="margin-right: 15px; color: #fff;"  data-toggle="modal" data-target="#importServiceModal" class="btn btn-rounded btn-primary float-right"><span
								class="btn-icon-start"><i style="color: #fff;" class="fa fa-copy"></i>
							</span>Import Services </a>
						
						
						<form action="" method="GET" name="filter" id="filter">
						<div class="row">
							<div class="col-md-8">
								<div class="input-group search-area d-lg-inline-flex d-block" style=" width: 100%; ">
									<div class="input-group-append">
										<button class="input-group-text"><i class="flaticon-381-search-2"></i></button>
									</div>
									<input type="text" class="form-control" name="service_title" value="<? echo (isset($_REQUEST['service_title']) ? $_REQUEST['service_title'] : ''); ?>" placeholder="Search here...">
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-control--select-inline">
								   <select class="form-control" name="ordering" id="ordering">
									  <option value="1" <? echo ($ordering == 1 ? 'selected' : ''); ?> >Name: A to Z</option>
									  <option value="2" <? echo ($ordering == 2 ? 'selected' : ''); ?>>Name: Z to A</option>
									  <option value="3" <? echo ($ordering == 3 ? 'selected' : ''); ?>>Price: Lower first</option>
									  <option value="4" <? echo ($ordering == 4 ? 'selected' : ''); ?>>Price: Higher first</option>
									  <option value="5" <? echo ($ordering == 5 ? 'selected' : ''); ?>>Date added: Most recent first</option>
									  <option value="6" <? echo ($ordering == 6 ? 'selected' : ''); ?>>Date added: Most olders first</option>
								   </select>
								</div>
							</div>
							<div class="col-md-1" style=" margin: 5px 0px 0px -18px; float: none; text-align: center; ">
								<button type="submit" class="btn btn-primary">
									Search
								</button>
							</div>
						</div>
						</form>
						 <?
							if($countStoreServices != 0){ ?>
                        <div class="card">
                            <div class="card-body">
                                <div class="table-responsive long-list">
                                    <table class="table table-sm mb-0 table-responsive-lg text-black">
                                        
                                        <tbody id="orders">
                                           
										    <?
												$i = 0;
												while($row = $objDBCD14->fetchNextObject($rsDataStoreServices))
												{
													
													if($row->ServiceStatusId == '1') //pending
														$badgeColor =  'warning';
													else if($row->ServiceStatusId == '2') //Success
														$badgeColor =  'success';
													else if($row->ServiceStatusId == '3') //Cancel
														$badgeColor =  'danger';
													
												?>
												
                                            <tr class="btn-reveal-trigger <? echo ($isExpired == 1 ? ($row->IsDisabledBczOfPackExpire == 1 ? 'packageExpire' : '') : ''); ?> <? echo ($row->IsDisabled == 1 ? 'disableRow' : ''); ?>" id="rowId_<? echo $row->Id; ?>">
                                                <td class="py-2 firstTd" style="width: 6%;">
                                                    <div class="form-check custom-checkbox checkbox-success">
														<input type="checkbox" class="form-check-input emp_checkbox" id="checkbox<? echo $row->Id; ?>" data-emp-id="<?php echo $row->Id; ?>">
														<label class="custom-control-label" for="checkbox<? echo $row->Id; ?>"></label>
													</div>
                                                </td>
                                                <td class="py-2 tdWidth">
                                                    <div class="product">
														   <div class="product__image">
															  <a class="gwt-Anchor" href="<? echo $BASE_URL;?>shop/rtladd?id=<? echo $row->Id; ?>">
																<? 
																	$image = $BASE_URL.'uplds1/'.$defaultImage;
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
																	<a class="product__name" href="<? echo $BASE_URL;?>shop/rtladd?id=<? echo $row->Id; ?>"><? echo $row->ServiceTitle; ?></a> 
																	<div class="product__status">
																	   
																	   <!--
																	   <label class="checkbox micro">
																			<div id="dimension-switch" class="make-switch" data-on-label='ON' data-off-label='Off'>
																			<input type="checkbox" class="swtichCheckbox" data-id="<? echo $row->Id; ?>" <? echo ($row->IsDisabled == 1 ? '' : 'checked'); ?>>
																		  </div>
																	   </label>
																	   -->
																	   
																	   <label class="switch">
																		 <input type="checkbox" id="togBtn" class="togBtn swtichCheckbox"  <? echo ($row->IsDisabled == 1 ? '' : 'checked'); ?> data-id="<? echo $row->Id; ?>" >
																		 <div class="slider round">
																		  <!--ADDED HTML -->
																		  <span class="on">ON</span>
																		  <span class="off">OFF</span>
																		  <!--END-->
																		 </div>
																		</label>


																	   <span class="product-instock product-instock--yes text-success mt-2"><? //echo ($row->IsShowMAinSiteHome == 1 ? 'Published on main website' : ''); ?></span>
																	   
																	</div>
																	
																	<p style="display: block; padding: 0px; margin: 0px; " class="product-instock product-instock--yes">Service Type: <? echo ($row->ServiceType == 1 ? 'Digital' : 'Physical'); ?></p>

																	<span style="margin-left: 0px;" class="product-instock product-instock--yes"><? echo $row->ShortDetails; ?></span>

																	<? if($row->APITitle != ''){ ?>
																	<span style="margin-left: 0px; display: block; color: #90909091; font-weight: 600;" class="product-instock product-instock--yes">
																	Api: 	
																	<? echo $row->APITitle; ?></span>
																	<? } ?>
																 </div>
															  </div>
														   </div>
														</div>
												</td>
												<td style="width: 31%;">
													
													 <div class="product__price">
													 
														 <div class="list-item__ribbons">
															<span class="inline-text-tag badge badge-<? echo $badgeColor; ?>"><? echo $row->ServiceStatus; ?></span> 
														
														</div>
														<div class="price"><? echo number_format($row->Price,2).' $'; ?></div>
														
														<div class="dropdown ms-auto">
															<div class="dropdown dropdownct">
															  <div class="btn-group">
																  <button type="button" class="btn btn-primary ctLineHeight">
																  <a href="<? echo $BASE_URL;?>shop/rtladd?id=<? echo $row->Id; ?>">
																  Edit Service
																  </a>
																  </button>
																  <button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown">
																	<span class="caret"></span>
																  </button>
																  <ul class="dropdown-menu" role="menu">
																	<li><a href="<? echo $BASE_URL;?>shop/rtladd?id=<? echo $row->Id; ?>">Edit Service</a></li>
																	<li><a href="javascript:void(0);" class="deleteStoreProduct" data-id="<? echo $row->Id; ?>">Delete Product</a></li>
																  </ul>
																</div>
															</div>
															
															<a href="<? echo $BASE_URL;?>shop/rtladd?id=<? echo $row->Id; ?>">
																<div class="list-item-details__link"></div>
															</a>
														</div>
															
													 </div>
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
        <!--**********************************
            Content body end
        

<!-- Modal Generate Link -->
<div class="modal fade" id="showModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document" style="min-width: 700px;">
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
        <a type="button" class="btn btn-secondary" href="/shop-rtlservices.php">Close</a>
      </div>
    </div>
  </div>
</div>


<!-- Modal -->
<div class="modal fade" id="copyModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Copy Services for your store</h5>
		
		<div class="">
			<a href="javascript:void(0);" class="btn btn-primary copyStoreProduct mr-5"  onclick="getSelectedCheckboxes()" >Click here to copy selected services</a>
		</div>
		
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="row storeProducts">  
		  <?
			$rsDataStoreServices = $objDBCD14->query("SELECT (SELECT count(*) FROM `tbl_gf_custom_store_fields` as PF WHERE `PF`.`StoreServiceId` = A.Id) AS `FieldsCount`,S.Id as 'ServiceStatusId' , S.ServiceStatus, A.* FROM tbl_gf_store_services A, tbl_gf_store_services_cat B , tbl_gf_store_services_status S WHERE A.Id = B.StoreServiceId AND A.Status = S.Id AND A.CustId = '2501' AND IsDisabled = 0 AND Status = 2 
			GROUP BY  A.Id ORDER BY A.SortOrder ASC");
			
			$countStoreTotalServices = $objDBCD14->numRows($rsDataStoreServices);
	
			$rwCurr = $objDBCD14->queryUniqueObject("SELECT ConversionRate FROM tbl_gf_currency WHERE Currency = 'AED'");
			
			$rwCurrPk = $objDBCD14->queryUniqueObject("SELECT ConversionRate FROM tbl_gf_currency WHERE Currency = 'PKR'");
			
			$i = 0;
			if($countStoreTotalServices > 0){
			while($row = $objDBCD14->fetchNextObject($rsDataStoreServices))
			{ 
				$amountCnvtAED = roundMe_2Digits($row->Price * $rwCurr->ConversionRate);
				$amountCnvtPk = roundMe_2Digits($row->Price * $rwCurrPk->ConversionRate);
				
				$image = $BASE_URL.$UPLOAD_FOLDER.$THEME.'/'.$defaultImg;
				if(str_replace(' ','',$row->Pic)){
					$image = $BASE_URL.$UPLOAD_FOLDER.$THEME.'/'.$row->Pic;	
				}
				
				$htmlIcon = $icon = '';
				if($row->MinQty > 1){
					//$htmlIcon.='<span class="text-primary qtyAndTime"> Qty: (' . $row->MinQty .'-' . $row->MaxQty.'). </span>';
				}
				if($row->DeliveryTime != ''){
					$htmlIcon.='<span class="text-primary qtyAndTime"> Delivery Time: ' . $row->DeliveryTime .'</span>';
				}
				
				if($htmlIcon != ''){
					$icon = $htmlIcon;
				}
			?>
				<div class="col-xl-3 col-lg-6 col-md-6 col-sm-6" id="hide_div_<? echo $row->Id;?>">
					<div class="card">
						<div class="card-body">
							<div class="new-arrival-product">
								
								<a href="">
									<div class="new-arrival-content text-center mt-3">
										<div class="new-arrivals-img-contnent">
											<img class="img-fluid" src="<? echo $BASE_URL.'uplds1/'.$row->Pic; ?>" alt="">
										</div>
										<h4><? echo $row->ServiceTitle; ?></h4>
										<ul class="star-rating">
											<li><i class="fa fa-star"></i></li>
											<li><i class="fa fa-star"></i></li>
											<li><i class="fa fa-star"></i></li>
											<li><i class="fa fa-star"></i></li>
											<li><i class="fa fa-star"></i></li>
										</ul>
										<span class="price">Sell Price: $<? echo $row->Price;?></span> <br/>
										<span class="" style=" color: #3d4465; font-weight: 600; ">Cost Price: $<? echo $row->CostPrice;?></span>
										
										<p class="text-content min-three-lines"><? echo $row->ShortDetails; ?></p>
										
										<!--
										<div class="">
											<a href="javascript:void(0);" class="btn btn-primary copyStoreProduct" data-id="<? echo $row->Id;?>" data-title="<? echo $row->ServiceTitle;?>">Copy Service for your store</a>
										</div>
										-->
										
										<div class="checkboxCopy">
											<label>
												<input type="checkbox" class="selectedIds" name="selectedIds" value="<? echo $row->Id;?>" id="id<? echo $row->Id;?>">
												Select for copy
											</label>
										</div>
									</div>
								</a>
							</div>
						</div>
					</div>
				</div>
				
			<? }  
			
			}
			?>
			
		 </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal -->
<div class="modal fade" id="importServiceModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Import Services for your store</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="row storeProducts">  
			<h4>To download format for store services </h4> <button id="generateExcel"  class="text-primary" style="margin-left: 5px;background: none;border: none;padding: 0px;margin: -9px 10px 10px 10px;"> <b> Click here</b> </button>
			<br/><br/>
			
			<form method="POST" action="import_services_data.php" enctype="multipart/form-data">
				<div class="form-group">
					<label>Choose File</label>
					<input type="file" name="uploadFile" class="form-control" />
				</div>
				<div class="form-group">
					<button type="submit" name="submit" class="btn btn-success">Import Services</button>
				</div>
			</form>
		 </div>
      </div>
    </div>
  </div>
</div>

<? include "template$THEME/shop-footer-client.php"; ?>

<div class="ring d-none">Loading
  <span></span>
</div>

<script src="<? echo $BASE_URL;?>assets/plugins/bootstrap-switch/static/js/bootstrap-switch.js"></script>
<script type="text/javascript" src="<? echo $BASE_URL;?>assets/plugins/sorting/jquery.mjs.nestedSortable.js"></script>

<script>
$(document).on('click','.noProductAccess',function (){
	
	swal({
	  title: 'Limit Completed',
	  text: "Limit of product is completed buy Premium to add more product",
	  timer: 4000,
	  type: 'warning',
	  showCancelButton: false,
	  showConfirmButton: false
	}).then(
	  function () {},
	  // handling the promise rejection
	  function (dismiss) {
		if (dismiss === 'timer') {
		  //console.log('I was closed by the timer')
		}
	  }
	)

	
	setTimeout(function(){ 
		window.location.replace("<? echo $BASE_URL.'shop-packages.php?type=store'; ?>");
	}, 4000); 
	
});	



$('.swtichCheckbox').change(function (e) {

	var id = $(this).attr('data-id');
	
	var me = $(this);
    e.preventDefault();

    if ( me.data('requestRunning') ) {
        return;
    }
    me.data('requestRunning', true);

    $.ajax({
        type: "POST",
		dataType: 'JSON',
        url: 'include/ajax/modules/change_store_prod_status.php',
        data: {id: id},
        success: function(response) {
			
			if(response.status == 0){
				$('#rowId_'+response.id).removeClass('disableRow');
			}
			else if(response.status == 1){
				$('#rowId_'+response.id).addClass('disableRow');
			}
			else{
				swal(
				'Access Denied!',
				response.message,
				'warning'
			  );
			}
			
			
			if(response.status != 2){
				
				  swal({
				  title: 'Updated!',
				  text: response.message,
				  type: 'success',
				  timer: 2000,
				  showCancelButton: false,
				  showConfirmButton: false
				}).then(
				  function () {},
				  // handling the promise rejection
				  function (dismiss) {
					if (dismiss === 'timer') {
					  //console.log('I was closed by the timer')
					}
				  }
				)
			}
        },
        complete: function() {
            me.data('requestRunning', false);
        }
    });      
	
});


$("#orders").sortable({
	update : function () {
		serial = $('#orders').sortable('serialize');
		$.ajax({
			type: "post",
			url: "<?php echo $BASE_URL; ?>include/ajax/modules/sortable.php",
			data: serial,
			success: function(data){
				// location.reload();
			},
			error: function(){
				alert("theres an error with AJAX");
			}
		});
	}
});

$(document).on('click','.cantAdd',function (){		
	swal({
	  title: 'Add Store Link',
	  text: "Please set a link of your store then you can add categories",
	  timer: 7000,
	  type: 'warning',
	  confirmButtonText: "Go to profile",
	  showCancelButton: false,
	  showConfirmButton: true
	}).then(
	  function () {
		  window.location = "<? echo $BASE_URL.'shop/account'; ?>";
	  },
	 
	)
});
</script>
<script src="https://code.jquery.com/jquery-2.1.3.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert-dev.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css">
<script>
	
$(document).on('click','.deleteStoreMultiProduct',function (){
	var employee = [];  
	$(".emp_checkbox:checked").each(function() {  
		employee.push($(this).data('emp-id'));
	});	

	swal({
	  title: 'Are you sure you want to delete it?',
	  text: "It will permanently deleted !",
	  type: 'warning',
	  showCancelButton: true,
	  confirmButtonColor: '#3085d6',
	  cancelButtonColor: '#d33',
	  confirmButtonText: 'Yes, delete it!'
	},
	  function() {
		var selected_values = employee.join(","); 
		$.ajax({ 
			type: "POST",  
			url: 'include/ajax/modules/remove_store_product.php',
			cache:false,  
			dataType: 'JSON',
			data: 'ids='+selected_values,  
			success: function(response) {	
				// remove deleted employee rows
					
				swal({
				  title: 'Deleted Successfully',
				  text: "",
				  type: 'success'
				})	
				
				setTimeout(function(){ 
					window.location.replace("<? echo $BASE_URL.'shop-rtlservices.php'; ?>");
				}, 3000);
			}   
		});
	  })

});	


$(document).on('click','.deleteStoreProduct',function (){
	var id = $(this).attr('data-id'); 
	//var selected_date = $('input[name=hidden_date]').val();
	
	swal({
	  title: 'Are you sure you want to delete it?',
	  text: "It will permanently deleted !",
	  type: 'warning',
	  showCancelButton: true,
	  confirmButtonColor: '#3085d6',
	  cancelButtonColor: '#d33',
	  confirmButtonText: 'Yes, delete it!'
	},function() {
		
		$.ajax({
			type: "POST",
			async: false,
			cache:false,  
			dataType: 'JSON',
			url: 'include/ajax/modules/remove_store_product.php',
			data: {id: id},
			success: function (response) {
			
			$('#rowId_'+response.id).css('background','#efefef');
			$('#rowId_'+response.id).css('color','#fff');
			$('#rowId_'+response.id).fadeOut(2000);
				
			 swal(
				'Deleted!',
				response.message,
				'success'
			  );
			}
		});
		
	}
		
	)

});	


	document.getElementById('generateExcel').addEventListener('click', function() {
		var xhr = new XMLHttpRequest();
		xhr.open('GET', 'generate_store_services_excel.php', true);
		xhr.responseType = 'blob';

		xhr.onload = function() {
			if (this.status === 200) {
				var blob = new Blob([xhr.response], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' });
				var link = document.createElement('a');
				link.href = window.URL.createObjectURL(blob);
				link.download = 'store_services.xls';
				link.click();
			}
		};

		xhr.send();
	});
	
	
   function getSelectedCheckboxes() {
		// Select all checkboxes with the class "checkbox"
		const checkboxes = document.querySelectorAll('.selectedIds');
		const selectedIDs = [];

		checkboxes.forEach(checkbox => {
			if (checkbox.checked) {
				selectedIDs.push(checkbox.value);
			}
		});

		if(selectedIDs != ''){
					
			swal({
			  title: 'Import Selected Services',
			  text: "Are you sure you want to copy service for you store?",
			  type: 'warning',
			  showCancelButton: true,
			  confirmButtonColor: '#3085d6',
			  cancelButtonColor: '#d33',
			  confirmButtonText: 'Yes, confirm!'
			},function() {
				
				$('body').addClass('bodyOpacity');
				$('.ring').removeClass('d-none');
		
				$.ajax({
					type: "POST",
					dataType: 'JSON',
					url: 'include/ajax/modules/copy_store_product.php',
					data: {id: selectedIDs},
					success: function (response) {
						
						if(response.id){
							
							var inputString = response.id;
							var dataArray = inputString.split(',');

							// Loop through the array
							$.each(dataArray, function(index, value) {
								$('#hide_div_'+value).fadeOut('slow');
							});
						}
						
						$('body').removeClass('bodyOpacity');
						$('.ring').addClass('d-none');
		
		
						if(response.status == 1){
							 swal(
								'Success',
								response.message,
								'success'
							  );
						}else{
							 swal(
								'Error',
								response.message,
								'error'
							  );
						}
					}
				});
				
			}
				
			)
		}
		else{
			swal({
			  title: 'Please select services',
			  timer: 4000,
			  type: 'warning',
			  showCancelButton: false,
			  showConfirmButton: false
			})
		}
	}
    </script>




