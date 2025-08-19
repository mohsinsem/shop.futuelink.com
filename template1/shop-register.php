
<? include "template$THEME/shop-front-header.php"; ?>
<script src='https://www.google.com/recaptcha/api.js'></script>
<link rel="stylesheet" href="<? echo @$BASE_URL; ?>libraries/country_plugin/build/css/intlTelInput.css">

<style>		
	.user-access-page {
		padding: 50px 0px 50px 0px;
	}
	.main-container{
		padding-bottom: 30px;
	}
	body .theme-button{
		background: linear-gradient(120deg, #103178 0%, #103178 100%);
		width: 100%;
		line-height: 36px;
		border-radius: 6px;
		display: inline-block;
		position: relative;
		z-index: 99;
		color: #fff !important;
		text-align: center;
		text-transform: capitalize;
		padding: 0 30px;
		min-width: 160px;
		font-size: 1.33333em;
	}
	.user-access-page .main-container .login-form input{
		border: 1px solid #d3d5de !important;
	}
	.box .box-category {
		padding: 9px 13px;
	}
	.box-category ul {
		list-style: none;
		padding: 0px;
		margin: 0px;
		line-height: 2.6;
		font-size: 0.9286em;
	}
	.box .box-heading {
		background: #1d4293;
		border-bottom: 1px solid #ddd;
		font-size: 0.9286em;
		font-weight: 700;
		line-height: 1.4;
		padding: 4px 0px;
		margin: 0;
		text-transform: uppercase;
		position: relative;
		-webkit-transition: all 0.25s ease 0s;
		-moz-transition: all 0.25s ease 0s;
		transition: all 0.25s ease 0s;
		border-radius: 6px 6px 0 0;
		-webkit-border-radius: 6px 6px 0 0;
		-moz-border-radius: 6px 6px 0 0;
	}
	.inner-box {
		background: #fff;
		border: 1px solid #dee0e7;
		padding: 35px 29px;
		border-radius: 5px;
		border-top: 4px solid #1d4293;
		min-height: auto;
	}
	.forget-pass-link {
		font-size: 19px;
		color: #101530 !important;
		margin-top: 20px;
		transition: all 0.3s ease-in-out;
	}
	.iti{
		display: block !important;
	}
	
</style>	
    <div class="authincation h-100 main-page-wrapper user-access-page">
        <div class="container h-100 main-container">
            <div class="row justify-content-center h-100 align-items-center">
                <div class="col-md-10">
                    <div class="authincation-content ">
                        <div class="row no-gutters">
                            <div class="col-xl-12">
                                <div class="auth-form login-form inner-box">
									<?
									$settings = $objDBCD14->queryUniqueObject("SELECT Validation FROM tbl_gf_email_settings");
									if ($message != '')
										echo '<div class="alert alert-success mt-lg" id="contactSuccess"><strong>Success!</strong> '.$message.'</div>';
									if(trim($errorMsg) != '')
										echo '<div class="alert alert-danger mt-lg" id="contactError"><strong>Error! </strong>   '.$errorMsg.'</div>';
									if(isset($_REQUEST['errorMsg']) && $_REQUEST['errorMsg'] != '')
										echo '<div class="alert alert-danger mt-lg" id="contactError"><strong>Error! </strong>   '.$_REQUEST['errorMsg'].'</div>';
									?>
                                    <h4 class="text-center mb-4">I AM A NEW CUSTOMER - QUICK SIGNUP</h4>
                                   <form id="frmSignIn" method="post" enctype="multipart/form-data">
                                       
 									    <div class="row">
											<div class="form-group col-md-6">
												<label class="mb-1"><strong>E-mail Address*</strong></label>
												<input type="email" value="<? echo $email?>" name="txtEmail" class="form-control" required />
											</div>
											<div class="form-group col-md-6 ">
												<label class="mb-1"><strong>Password*</strong></label>    
												<input type="password" autocomplete="off" class="form-control" name="txtPassword" required />    
											</div>
                                        </div>
										
										<div class="row">
											<div class="form-group col-md-6 ">
												<label class="mb-1"><strong>Re-Enter Password*</strong></label>    
												<input type="password" autocomplete="off" name="txtRePassword" class="form-control" required />
											</div>
											<div class="form-group col-md-6 ">
												<label class="mb-1"><strong>First Name*</strong></label>
												<input type="text" class="form-control" name="txtFName" value="<? echo $firstName;?>" required />
											</div>
                                        </div>
										
										<div class="row">
											<div class="form-group col-md-6 ">
												<label class="mb-1"><strong>Last Name*</strong></label>
												<input type="text" name="txtLName" class="form-control" value="<? echo $lastName;?>" required />
											</div>
											<div class="form-group col-md-6 ">
												<label class="mb-1"><strong><? echo $CDVAR155; ?>*</strong></label>
												<input name="code" id="code" type="hidden" value="<? echo (isset($_POST['code']) ? $_POST['code'] : ''); ?>"/> 
												<input name="iso2" id="iso2" type="hidden" value="<? echo (isset($_POST['iso2']) ? $_POST['iso2'] : ''); ?>"/>      
												<input name="txtPhone" id="txtPhone" maxlength="50" type="number" value="<? echo $phone;?>" class="form-control" required="required" autocomplete="off" />      
											</div>
                                        </div>
										
										<div class="row">
											<div class="form-group  col-md-6 ">
												<label class="mb-1"><strong>Web Link*</strong></label>
												<input type="text" name="webLink" class="form-control" value="<? echo $webLink;?>" required />
											</div>
											<div class="form-group col-md-6 ">
												<label class="mb-1"><strong><? echo 'Country'; ?>*</strong></label>
												<div class="">
												  <select name="country" class="form-control" required>
														<option value="">Please Select Country</option>
														<? FillCombo($countryId, 'SELECT CountryId AS Id, Country AS Value FROM tbl_gf_countries WHERE DisableCountry = 0 ORDER BY Country', $objDBCD14); ?>
												  </select>
												</div>
										
											</div>
                                        </div>
										
										<div class="row">
											<div class="form-group  col-md-6 ">
												<label class="mb-1"><strong>City*</strong></label>
												<input type="text" name="txtCity" class="form-control" value="<? echo $city;?>" required />
											</div>
											<div class="form-group col-md-6 ">
												<label class="mb-1"><strong><? echo 'State'; ?>*</strong></label>
												<input name="txtState" id="txtState" maxlength="50" type="text" value="<? echo $state;?>" class="form-control" required="required" />      
											</div>
                                        </div>
										
										<div class="row">
											<div class="form-group  col-md-6 ">
												<label class="mb-1"><strong>Zip*</strong></label>
												<input type="text" name="txtZip" class="form-control" value="<? echo $zip;?>" required />
											</div>
											<div class="form-group col-md-6">
												<label class="mb-1"><strong>Address*</strong></label>
												<input type="text" name="txtAddress" class="form-control" value="<? echo $address;?>" required />
											</div>
                                        </div>
										
										
										<? if($settings->Validation == 1){ ?>
										<div class="row">
											 <div class="form-group col-md-6">
												<label class="mb-1"><strong>Proof of Identity <? echo ($settings->Validation == 1 ? '*' : ''); ?></strong></label>
												<div class="input-group mb-3">
													<select class="form-control" name="proofIdentType"  <? echo ($settings->Validation == 1 ? 'required' : ''); ?>> 
														<option value="">Select Proof of Identity</option>
														<option value="Passport">Passport</option>
														<option value="ID">ID</option>
														<option value="Other">Other</option>
													</select>
												</div>
											</div>
											<div class="form-group col-md-6">
												<label class="mb-1"><strong>Proof of Identity File (Only pdf format) <? echo ($settings->Validation == 1 ? '*' : ''); ?></strong></label>
												<div class="input-group mb-3">
													<div class="input-group-prepend">
													  <span class="input-group-text">Upload</span>
													</div>
													<div class="custom-file">
													  <input type="file" name="proofIdentFile" class="custom-file-input" accept="pdf/*"  <? echo ($settings->Validation == 1 ? 'required' : ''); ?>>
													  <label class="custom-file-label">Choose file</label>
													</div>
												</div>
											</div>
										</div>
										 <div class="row">
											 <div class="form-group col-md-6">
												<label class="mb-1"><strong>Proof of Address <? echo ($settings->Validation == 1 ? '*' : ''); ?></strong></label>
												<div class="input-group mb-3">
													<select class="form-control" name="proofAddType"  <? echo ($settings->Validation == 1 ? 'required' : ''); ?>> 
														<option value="">Select Proof of Address</option>
														<option value="Bank Statement">Bank Statement</option>
														<option value="Utility Bill">Utility Bill</option>
														<option value="Other">Other</option>
													</select>
												</div>
											</div>
											<div class="form-group col-md-6">
												<label class="mb-1"><strong>Proof of Address File (Only pdf format) <? echo ($settings->Validation == 1 ? '*' : ''); ?></strong></label>
												<div class="input-group mb-3">
													<div class="input-group-prepend">
													  <span class="input-group-text">Upload</span>
													</div>
													<div class="custom-file">
													  <input type="file" name="proofAddFile" class="custom-file-input" accept="pdf/*"  <? echo ($settings->Validation == 1 ? 'required' : ''); ?>>
													  <label class="custom-file-label">Choose file</label>
													</div>
												</div>
											</div>
										</div>
										<? 
										}
										if($_SERVER['HTTP_HOST'] != 'localhost') { ?>
										
											<div class="">
                                               <div class="form-group text-center" style=" margin: 0 auto; ">
                                                    <div class="col-md-4" style="padding-top:5px; margin: 0 auto; ">
                                                        <h3>
                                                            <?php
                                                                // init variables
                                                                $min_number = 1;
                                                                $max_number = 15;
                                                                
                                                                // generating random numbers
                                                                $random_number1 = mt_rand($min_number, $max_number);
                                                                $random_number2 = mt_rand($min_number, $max_number);
                                                                
                                                                echo $random_number1 . ' + ' . $random_number2 . ' = ';
                                                                $_SESSION['security_code'] = $random_number1 + $random_number2;
                                                            ?>
                                                        </h3>
                                                    </div>
                                                    <div class="col-md-4"  style=" margin: 0 auto; ">
                                                        <input type="text" id="security_code" required="required" name="security_code" class="form-control" placeholder="Please add sum of <? echo $random_number1 . ' + ' . $random_number2; ?>" maxlength="2" />
                                                    </div>
                                                </div>
                                            </div>
											
											<div class="row" style="margin: 12px;">
												<div class="form-group text-center" style=" margin: 0 auto; ">
												   <div class="g-recaptcha" data-sitekey="<? echo $GOOGLE_CAPTCHA_SITE_KEY;?>"></div>
												</div>
											</div>
										<? } ?>
										
                                        <div class="text-center">
											<input type="hidden" name="fc" value="<? echo $fc;?>" />
											<input type="submit" value="<? echo $CDVAR84; ?>" class="theme-button">
											<h4 class="text-center mt-3"><a class="forget-pass-link font-fix" href="<? echo $BASE_URL;?>shop/login">Click here for login</a></h4>
                               
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<? include "template$THEME/shop-front-footer.php"; ?>

	<!-- REQUIRED International numbering  -->
 	<script src="<?php echo @$BASE_URL.'template'.$THEME; ?>/vendor/intel-input/intlTelInput.min.js" ></script>
    <link rel="stylesheet" href="<?php echo @$BASE_URL.'template'.$THEME; ?>/vendor/intel-input/intlTelInput.min.css"  />
    <script src="<?php echo @$BASE_URL.'template'.$THEME; ?>/vendor/intel-input/utils.js"></script>
		
		<script>
			var input = document.querySelector("#txtPhone");
				window.intlTelInput(input, {
					separateDialCode: true,
					nationalMode:true,
					initialCountry: '<? echo (isset($_POST['iso2']) ? $_POST['iso2'] : 'us');?>',
					customPlaceholder: function (
						selectedCountryPlaceholder,
						selectedCountryData
					) {
						//alert(selectedCountryData.iso2);
						
						$('#code').val(selectedCountryData.dialCode);
						$('#iso2').val(selectedCountryData.iso2);
						return "e.g. " + selectedCountryPlaceholder;
					},
				});
		</script>
		