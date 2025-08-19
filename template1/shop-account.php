<? include "template$THEME/shop-header-client.php"; ?>

<style>
	.filter-option{
		margin-top: 5px;
	}
	
	.customBgCss{
		margin: 15px 0px;
		background: #f9f9f9;
		width: 100%;
		display: block;
		padding: 10px 10px 1px 10px;
	}
	.mdtp__wrapper{
		top: 10% !important;
		box-shadow: transparent !important;
	}
	.ui-widget.ui-widget-content {
		border: 1px solid #c5c5c5;
		max-width: 400px;
		padding: 0.25rem 0.5rem;
		color: #fff;
		text-align: center;
		background-color: #000;
		border-radius: 0.25rem;
	}
	
	#search-results{
		background-color: #fff;
		position: absolute!important;
		z-index: 1000;
		border-radius: 2px;
		border-top: 1px solid #d9d9d9;
		box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3);
		-moz-box-sizing: border-box;
		-webkit-box-sizing: border-box;
		box-sizing: border-box;
		overflow: hidden;
		left: 14px;
		width: 82%;
		top: 90%;
		list-style: none;
		padding: 0px 10px;
		border-color: rgb(206, 212, 218);
		border-width: 0px 1px 1px;
		box-shadow: rgba(0, 0, 0, 0.1) 1px 1px 5px 0px;
		border-bottom-left-radius: 8px;
		border-bottom-right-radius: 8px;
		max-height: 285px;
		overflow-y: auto;
	}
	#search-results li:before{
		content:"";
		padding:1px 1px 1px 0;
		height:22px;
		text-align:right;
		display:inline-block;
		width: 24px;
		background: url("<?php echo @$BASE_URL; ?>img/custom-location-pin.svg") no-repeat center right !important;
		
	}
	#search-results li:first-child {
		margin-top: 10px;
	}
	
	#search-results .f-14{
		margin-left: 7%;
		font-size: 16px;
		display: inline-block;
		margin-left: 10px;
		width: 85%;
	}
	
	#search-results .dark-gray{
		color: rgb(114, 114, 114) !important;
		font-size: 13px;
		margin-left: 6.5%;
		margin-top: -7px;
		width: 85%;
	}
	#search-results li {
		margin-bottom: 3px;
		padding: 2px 0px 5px 3px;
		border-bottom: 1px solid #aeaeae73;
	}
	ul#search-results li:hover {
		background-color: rgb(229, 229, 229);
		cursor: pointer;
	}
	.controls{
		margin-bottom: 10px;
		border: 1px solid #bfb2b2 !important;
		border-radius: 2px 0 0 2px !important;
		box-sizing: border-box;
		-moz-box-sizing: border-box;
		/* height: 32px; */
		outline: none;
		box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3) !important;
		width: 100%;
	}
	#locationDetails img{
		width: 20px;
	}
	#locationDetails{
		font-size: 17px;
		margin: 0px;
	}
	.pac-container{
		 z-index: 99999999999999999999;
	}
	.gmnoprint{
		display: none !important;
	}
	#searchInput{
		left: 0px !important;
	}
	#map-helper-tooltip {
		position: absolute;
		z-index: 999999;
		color: rgb(255, 255, 255);
		visibility: visible;
		opacity: 1;
		transition: visibility 0s linear 0s, opacity 300ms ease 0s;
		transform: translate(-50%, 0px);
		margin-left: auto;
		margin-right: auto;
		left: 50%;
		top: 55%;
		width: 60%;
		min-width: 275px;
		background: rgb(20, 30, 115);
		border-radius: 2px;
		box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 6px 0px, rgba(0, 0, 0, 0.12) 0px 0px 4px 0px;
		text-align: center !important;
	}
	.arrow_box::before {
		border-color: rgba(0, 0, 0, 0);
		border-width: 16px;
		margin-left: -16px;
	}
	.arrow_box::after {
		border-color: rgba(187, 61, 36, 0) rgba(187, 61, 36, 0) rgb(20, 30, 115);
		border-width: 10px;
		margin-left: -10px;
	}
	.arrow_box::after, .arrow_box::before {
		bottom: 100%;
		left: 50%;
		border: solid transparent;
		content: " ";
		height: 0px;
		width: 0px;
		position: absolute;
		pointer-events: none;
	}
	
	.text-input {
		position: absolute;
		top: 40%;
		left: 50%;
		transform: translate(-50%, -50%);
		padding: 10px;
		border-radius: 5px;
		display: flex;
		width: 50%;
	}
	#search-box-map-first{
		width: 100%;
		border: none !important;
		-webkit-box-pack: justify;
		border-radius: 8px;
		height: 51px;
		font-size: 17px;
	}
	.pd-0{
		padding: 0;
	}
	#search-box-map-first:focus {
		outline: none;
	}
	.gJwYAa{
		padding: 26px 10px;
		border-radius: 10px;
	}
	.kAZMlj{
		background: #1d4293;
		color: #fff;
		width: 102px;
		margin-left: 16px;
		box-shadow: none;
		font-size: 14px;
		display: inline-block;
		font-weight: 400;
		text-align: center;
		vertical-align: middle;
		touch-action: manipulation;
		cursor: pointer;
		border: 1px solid transparent;
		white-space: nowrap;
		padding: 6px 12px;
		line-height: 1.42857;
		border-radius: 4px;
		height: 52px;
		margin-top: 9% !important;
		font-weight: 600;
	}
	.gJwYAa img {
		width: 24px;
		height: 24px;
	}
	.text-banner{
		color: #1d4293;
		font-size: 35px !important;
		text-align: center;
		margin-bottom: 20px;
		background-color: rgba(255, 255, 255, .6);
	}
	.iti{
		width: 100%;
	}
	.select2-container--default .select2-selection--multiple .select2-selection__choice{
		background-color: #103178 !important;
    	border: 1px solid #e94005 !important;
		color: #fff !important;
	}
	.select2-container--default .select2-selection--multiple .select2-selection__choice__remove{
		color: #fff !important;
	}
</style>



<div class="content-body">
	<!-- row -->
	<div class="container-fluid">
		<div class="form-head mb-4">
			<h2 class="text-black font-w600 mb-0">My Profile 
			<?php if($rsTelegramChk->UserId != '' && $rsTelegramChk->TelegramId != ''){?>	
				<a href="javascript:void(0);" class="btn btn-danger float-right" onclick="confirmDeleteTelegram()"> 
        	      <i class="fa fa-times" aria-hidden="true"></i> Disconnect from telegram</a>
			<? } ?>
			</h2>
		</div>
		<div class="row">
			<div class="col-lg-12">
				<div class="card">
					<div class="card-header">
						<h4 class="card-title">Edit Account Information</h4>
						<?
							if ($message != '')
								echo '<div class="alert alert-success mt-lg" id="contactSuccess"><strong>Success!</strong> '.$message.'</div>';
							if(trim($errorMsg) != '')
								echo '<div class="alert alert-danger mt-lg" id="contactError"><strong>Errors!<br /></strong> '.$errorMsg.'</div>';
							?>
					</div>
					<div class="card-body">
						<div class="basic-form">
							<form method="post" enctype="multipart/form-data">
								<div class="form-row">
									
									<div class="form-group col-md-4">
										<label><? echo $CDVAR24; ?> <span class="required">*</span></label>
                                        <input name="txtFName" id="txtFName" maxlength="20" placeholder="<? echo $CDVAR24; ?>" value="<? echo $firstName; ?>" type="text" class="form-control" required="required" readonly />
									</div>
									<div class="form-group col-md-4">
										<label class=""><? echo $CDVAR9; ?> <span class="required">*</span></label>
                                        <input type='text' id="txtLName" name="txtLName" maxlength="20" placeholder="<? echo $CDVAR9; ?>" value="<? echo $lastName; ?>" class="form-control" required="required" readonly />
									</div>
									<div class="form-group col-md-4">
										<label class="">Username/Email <span class="required">*</span></label>
                                        <input type='text' id="txtUserName" name="txtUserName" maxlength="20" placeholder="Username/Email" value="<? echo $userName; ?>" class="form-control" readonly />
									</div>
									<div class="form-group col-md-4">
										 <label class=""><? echo $CDVAR155; ?> <span class="required">*</span></label> <br/>
										 <input name="code" id="code" type="hidden" value="<? echo (isset($_POST['code']) ? $_POST['code'] : ''); ?>"/> 
										 <input name="iso2" id="iso2" type="hidden" value="<? echo (isset($_POST['iso2']) ? $_POST['iso2'] : ''); ?>"/> 
                                        <input name="txtPhone" id="txtPhone2" maxlength="50" placeholder="<? echo $CDVAR155; ?>" value="<?php echo $phone; ?>" type="text" class="form-control" required="required" />
										
										<? 
											$firstLetterCheck = substr($phone, 0, 1);
											if ($firstLetterCheck != '+') {	
												echo '<p class="blink_me" style=" color: red; margin-top: 22px; top: 21px; line-height: 20px; background: #ff000012; padding: 10px 16px; ">Please add Mobile number with proper country selection</p>';
											}
										?>

									</div>
									
									<!--
									<div class="form-group col-md-4">
                                        <label class="">Tron Wallet Address</label>
                                        <input name="txtTronAddress" placeholder="Enter Tron Wallet Address" value="<?php echo $tronAddress; ?>" type="text" class="form-control" required="required" />

										<span style="color:red;width: max-content;position: absolute;">Note: Please add your Tron wallet address and Private key to recieve amount directly in your wallet.</span>
                                    </div>
									
									<div class="form-group col-md-4">
                                        <label class="">Tron Wallet Key</label>
                                        <input name="txtTronKey" placeholder="Enter Tron Wallet Key" value="<?php echo $tronpKey; ?>" type="text" class="form-control" required="required" />
                                    </div>
									-->

								</div>
								<div class="form-row">
									<div class="customBgCss" style="margin-top: 12px;">
										<h4 class="card-title">SHIPPING DETAILS</h4>
									</div>
								</div>
								<div class="form-row">
									<div class="form-group col-md-6">
                                        <label class=""><? echo $CDVAR62; ?> <span class="required">*</span></label>
                                        <select name="countryId" id="countryId" class="form-control default-select" required="required">
		                                	<? FillCombo($countryId, 'SELECT CountryId AS Id, Country AS Value FROM tbl_gf_countries WHERE DisableCountry = 0 ORDER BY Country', $objDBCD14); ?>                                        
                                        </select>
                                    </div>	
                                    <div class="form-group col-md-6">
                                        <label class=""><? echo $CDVAR78; ?> <span class="required">*</span></label>
                                        <input name="txtAddress" placeholder="Complete Street Address" maxlength="255" value="<?php echo $address; ?>" type="text" class="form-control" required="required" />
                                    </div>	
								</div>
								
								<div class="form-row">
									<div class="form-group col-md-6">
                                        <label class="font-weight-normal"><? echo $CDVAR76; ?> <span class="required">*</span></label>
                                        <input name="txtState" maxlength="75" value="<?php echo $state; ?>" type="text" placeholder="<? echo $CDVAR76; ?>" class="form-control" required="required" />
                                    </div>	
                                    <div class="form-group col-md-6">
                                        <label class=""><? echo $CDVAR75; ?> <span class="required">*</span></label>
                                        <input name="txtCity" placeholder="<? echo $CDVAR75; ?>" maxlength="50" value="<?php echo $city; ?>" type="text" class="form-control" required="required" />
                                    </div>
								</div>
								
								<div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label class="font-weight-normal">Zip/Post Code <span class="required">*</span></label>
                                        <input name="txtZip" placeholder="Enter Zip/Post Code" maxlength="50" value="<?php echo $zip; ?>" type="text" class="form-control" required="required" />
                                    </div>	
								</div>
								<div class="form-row">
                                    <div class="form-group col-md-12" style="margin-bottom: 5px">
										<span style="color:red;">Note: Please add valid IP ( Ex: 39.12.123.10)</span>
									</div>
									<div class="form-group col-md-6">
                                        <label class="font-weight-normal">Login IP Range From <span class="required">*</span></label>
                                        <input name="ipFrom" placeholder="Enter IP" maxlength="50" value="<?php echo $ipFrom; ?>" type="text" class="form-control" />
                                    </div>	
                                    <div class="form-group col-md-6">
                                        <label class="font-weight-normal">Login IP Range To <span class="required">*</span></label>
                                        <input name="ipTo" placeholder="Enter IP" maxlength="50" value="<?php echo $ipTo; ?>" type="text" class="form-control"  />
                                    </div>	
								</div>
								<div class="form-row">
									
                                    <div class="form-group col-md-6">
                                       <label class="font-weight-normal" style="padding-top:30px;">Newsletter Subscription &nbsp;<br /></label>
										<div class="onoffswitch">
											<input type="checkbox" name="chkSubscribe" class="onoffswitch-checkbox" id="myonoffswitch1" tabindex="0" <? echo $subscribe == 1 ? 'checked' : '';?>>
											<label class="onoffswitch-label" for="myonoffswitch1">
												<span class="onoffswitch-inner"></span>
												<span class="onoffswitch-switch"></span>
											</label>
										</div>
										
                                    </div>
                                    <div class="form-group col-md-6">
                                       
										<label class="font-weight-normal" style="padding-top:30px;">Allow Country Restriction &nbsp;<br /></label>
										<div class="onoffswitch">
											<input type="checkbox" name="chkRestriction" class="onoffswitch-checkbox" id="myonoffswitch" tabindex="0" <? echo $restriction == 0 ? 'checked' : '';?>>
											<label class="onoffswitch-label" for="myonoffswitch">
												<span class="onoffswitch-inner"></span>
												<span class="onoffswitch-switch"></span>
											</label>
										</div>

                                    </div>
								</div>
								
								
								<div class="form-row" id="kyc">
									<div class="customBgCss">
										<h4 class="card-title">ID Verfication/KYC</h4>
									</div>
								</div>
								<div class="form-row">
									 <div class="form-group col-md-6">
										<label class="mb-1"><strong>Proof of Identity</strong></label>
										<div class="input-group mb-3">
											<select class="form-control" name="proofIdentType"> 
												<option value="">Select Proof of Identity</option>
												<option value="Passport" <? echo ($proofIdentType == 'Passport' ? 'selected' : ''); ?>>Passport</option>
												<option value="ID" <? echo ($proofIdentType == 'ID' ? 'selected' : ''); ?>>ID</option>
												<option value="Other" <? echo ($proofIdentType == 'Other' ? 'selected' : ''); ?>>Other</option>
											</select>
										</div>
									</div>
									<div class="form-group col-md-6">
										<label class="mb-1"><strong>Proof of Identity File (Only pdf format)</strong></label>
										<div class="input-group mt-3">
										  <input type="file" name="proofIdentFile" id="fileUpload" accept="pdf/*" >
										</div>
									</div>
								</div>
								<div class="form-row">
									 <div class="form-group col-md-6">
										<label class="mb-1"><strong>Proof of Address</strong></label>
										<div class="input-group mb-3">
											<select class="form-control" name="proofAddType"> 
												<option value="">Select Proof of Address</option>
												<option value="Bank Statement" <? echo ($proofAddType == 'Bank Statement' ? 'selected' : ''); ?>>Bank Statement</option>
												<option value="Utility Bill" <? echo ($proofAddType == 'Utility Bill' ? 'selected' : ''); ?>>Utility Bill</option>
												<option value="Other" <? echo ($proofAddType == 'Other' ? 'selected' : ''); ?>>Other</option>
											</select>
										</div>
									</div>
									<div class="form-group col-md-6">
										<label class="mb-1"><strong>Proof of Address File (Only pdf format)</strong></label>
										<div class="input-group mt-3">
											  <input type="file" name="proofAddFile" accept="pdf/*" >
										</div>
									</div>
								</div>
								
								
									<? 
								if(isset ($_SESSION['GSM_FUS_ECustomerId']) && $_SESSION['GSM_FUS_ECustomerId'] != '' && $isMerchant == 1 && $isDisableMerchantStore == 0){ ?>
								
									<div class="form-row" id="kyc">
										<div class="customBgCss">
											<h4 class="card-title">Store Timmings Information</h4>
										</div>
									</div>
									<div class="form-row">
										<div class="form-group col-md-12">
											<span style="color: red;">Note: Store name Example <b>Developer</b> so the link will be  <b><? echo $BASE_URL;?>web/developer </b></span>
											
											<? echo ($storeName ? '' : '<p style="color: #1eaae7;margin-top: 10px;background: #1eaae724; padding: 5px;"><b>Once Store Name is added, It can not be change.</b></p>'); ?>
										</div>
										
										
										<div class="msg_store" style="width: 100%;"></div>
										<div class="form-group col-md-4">
											
											<label>Branding Name <i class="fa fa-info-circle" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Branding name is your bussiness name, It will show on website with your services."></i></label>

											<input type="text" class="form-control" id="txtStoreBrandingName" name="txtStoreBrandingName" value="<? echo $storeBrandName; ?>" placeholder="Set your store brand name"/>	
										</div>

										<div class="form-group col-md-4">
											<label>Store Name  <i class="fa fa-info-circle" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Store name link by which your store link will open."></i> </label>	
											<input type="text" class="form-control" id="txtStoreName" name="txtStoreName" value="<? echo $storeName; ?>" placeholder="Set your store name"/>	
										</div>
										
										<div class="form-group col-md-4">
											<label>Store Open Name  <i class="fa fa-info-circle" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Store opening time, it will publish on your store link."></i>  </label>		
											<input class="form-control timepicker" name="txtStoreInfoStart" type="text" value="<? echo $start_time; ?>" placeholder="Click here to select opening time" />	
										</div>
										<div class="form-group col-md-4">
											<label>Store Close Name  <i class="fa fa-info-circle" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Store closing time, it will publish on your store link."></i> </label>	
											<input type="text" class="form-control timepicker" name="txtStoreInfoClose" value="<? echo $end_time; ?>" placeholder="Click here to select closing time" />	
										</div>
										
										<div class="form-group col-md-4">
											<label>WahtsApp  <i class="fa fa-info-circle" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="WhatsApp Number on which customer can reach you for any query, it will publish on your store link."></i> </label>	
											<input type="text" class="form-control" name="txtWhatsApp" value="<? echo $whatsApp; ?>" placeholder="Enter WhatsApp" />	
										</div>
										
										<div class="form-group col-md-4">
											<label>Telegram  <i class="fa fa-info-circle" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Telegram Name on which customer can reach you for any query, it will publish on your store link."></i></label>	
											<input type="text" class="form-control" name="txtTelegram" value="<? echo $telegram; ?>" placeholder="Enter Telegram" />	
										</div>

										<div class="form-group col-md-8">
											<div class="">
											<label>Store Logo</label>
												<div class="form-file">
													<input type="text" class="form-control" name="txtImage" class="form-file-input form-control">
													<span class="help-block text-danger"> Please add url of your image. It should be png or jpg format. <br/> Sample: <a class="help-block text-danger" href="https://sample-videos.com/img/Sample-png-image-200kb.png" target="_blank"> <strong> https://sample-videos.com/img/Sample-png-image-200kb.png </strong> </a> </span>
												</div>
											</div>
										</div>
										<div class="form-group col-md-8">
											<div class="">
												<div class="">
													<div class="sc-21989d75-2 kiLVkU FindLocator w-100">
														<label>Store Location <span class="help-block text-danger"> Click on below field to set the store location</span></label>
														
														<div data-test="search-box-component" class="sc-21989d75-1 gJwYAa form-control d-flex justify-content-start align-items-center">
														<img src="<?php echo @$BASE_URL.'template1/img/custom-location-pin.svg'?>" class="pin-img mr-2" alt="pin location">
														
														<input type="text" id="search-box-map-first" class="f-16 f-m-14" style="color: #B1B1B1;" placeholder="Click here to set location" autocomplete="off" value="<?php echo $location; ?>" name="storeLoc">
																								
														<input type="hidden" id="str_lat" name="str_lat">
														<input type="hidden" id="str_long" name="str_long">
														
														<div>
															<ul id="search-results"></ul>
														</div>
														
														<img data-testid="btn-locate-me" src="<?php echo @$BASE_URL.'template1/img/locate-mp.svg'?>" width="45" class="clickable" height="45"></div>
													</div>
												</div>
											</div>
										</div>
										<div class="col-sm-2">
											<?
											if($existingImage != '')
												echo '<p align="center" valign="middle"><img width="200" src="'.$BASE_URL.$UPLOAD_FOLDER.$THEME.'/'.$existingImage.'" /></p>';
											?>
										</div>
										
										
										<div class="form-group col-md-8">
											<div class="" id="countries">
											<label>Select Countries you want to provide services</label>
												<select name="countryProvidersId[]" id="countryProvidersId" class="form-control multi-select" required="required" multiple>
													<?
														while($rowCtr = $objDBCD14->fetchNextObject($rsCountries))
														{
															$selected = '';
															if(in_array($rowCtr->Id,$arraySelected)){
																$selected = 'selected';
															}
															echo '<option value="'.$rowCtr->Id.'" '.$selected.'>'.$rowCtr->Value.'</option>';
														}
													?>	                                    
												</select>
											</div>
										</div>


									</div>
								<? } ?>	
								
								</div>
								
								
								<p class="required mt-lg mb-none" style="color: red;">* Required Fields</p>
								<input type='hidden' name='csrfToken' value='<? echo($_SESSION['gsmfsnShop_CSRFToken']) ?>' />
								<input type="submit" class="btn btn-primary" value="Save" id="btnSubmit">
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<? include "template$THEME/shop-footer-client.php"; ?>
<? include "map-store-location.php"; ?>


<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/css/intlTelInput.css" />
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/js/intlTelInput-jquery.min.js"></script>

<link href="<? echo $BASE_URL; ?>template1/vendor/jquery-timepicker/mdtimepicker.css" rel="stylesheet" type="text/css">
<script src="<? echo $BASE_URL; ?>template1/vendor/jquery-timepicker/mdtimepicker.js"></script>

<script>
$(document).ready(function(){
	$('.timepicker').mdtimepicker(); //Initializes the time picker
});


$(function () {
	$('#txtPhone2').intlTelInput({
		separateDialCode: true,
		nationalMode:true,
		initialCountry: '<? echo (isset($_POST['iso2']) ? $_POST['iso2'] : 'us');?>',
	});
	$('#btnSubmit').on('click', function () {
		var code = $("#txtPhone2").intlTelInput("getSelectedCountryData").dialCode;
		var iso2 = $("#txtPhone2").intlTelInput("getSelectedCountryData").iso2;
		var phoneNumber = $('#txtPhone2').val();
		
		$('#code').val(code);
		$('#iso2').val(iso2);
		
		//alert('Country Code : ' + code + '\nPhone Number : ' + phoneNumber + '\nCountry Name : ' + name);
	});
});

/* var input = document.querySelector("#txtPhone2");
window.intlTelInput(input, {
	separateDialCode: true,
	nationalMode:true,
	initialCountry: '<? echo (isset($_POST['iso2']) ? $_POST['iso2'] : 'us');?>',
	customPlaceholder: function (
		selectedCountryPlaceholder,
		selectedCountryData
	) {
		alert('here 2');
		
		$('#code').val(selectedCountryData.dialCode);
		$('#iso2').val(selectedCountryData.iso2);
		return "e.g. " + selectedCountryPlaceholder;
	}
}); */



/* $("#txtPhone2").intlTelInput({
	initialCountry: '<? echo (isset($_POST['iso2']) ? $_POST['iso2'] : 'us');?>',
	separateDialCode: true,
}).on('countrychange', function (e, countryData) {
	alert('');
	
	$("#code").val(($("#txtPhone2").intlTelInput("getSelectedCountryData").dialCode));

}); */


//setup before functions
var typingTimer;                //timer identifier
var doneTypingInterval = 1000;  //time in ms, 5 second for example
var $input = $('#txtStoreName');

$input.on('keyup', function () {

var inputVal = $(this).val();
// Regular expression for allowed characters: alphabets, numbers, and "-"
var allowedChars = /^[a-zA-Z0-9-]*$/;

if (!allowedChars.test(inputVal)) {
	// If it contains invalid characters, remove them
	$(this).val(inputVal.replace(/[^a-zA-Z0-9-]/g, '')); // Remove spaces and other disallowed characters
} else {
	clearTimeout(typingTimer);
	typingTimer = setTimeout(doneTyping, doneTypingInterval);
}
});

//on keydown, clear the countdown 
$input.on('keydown', function () {
  clearTimeout(typingTimer);
});

//user is "finished typing," do something
function doneTyping () {
	
  //do something
	$.ajax({
		type: "POST",
		async: false,
		dataType: 'JSON',
		url: '<? echo $BASE_URL.'include/ajax/modules/search_store_name.php'?>',
		data: {text: $input.val() },
		success: function (response) {
			$('.msg_store').html(response.msg);
		}
	});
}
	
</script>


