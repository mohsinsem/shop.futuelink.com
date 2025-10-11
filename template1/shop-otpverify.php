
<? include "template$THEME/shop-front-header.php"; ?>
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
								  <div class="row">
										<div class="form-group col-md-8 offset-2">
										
									<?
									if ($message != '')
										echo '<div class="alert alert-success mt-lg" id="contactSuccess"><strong>Success!</strong> '.$message.'</div>';
									if(trim($errorMsg) != ''){
										
										echo '<div class="alert alert-danger mt-lg" id="contactError"><strong>Error! </strong>   '.$errorMsg.'</div>';
									}
									?>
									</div>
								</div>
								<? if ($message == '' && trim($errorMsg) == ''){		
									?>
                                    <h4 class="text-center mb-4">Please Type OTP CODE sent on your number.
									</h4>
                                   <form id="frmSignIn" method="post" enctype="multipart/form-data">
                                       
 									    <div class="row">
											<div class="form-group col-md-8 offset-2">
											
											<p style="font-weight: 600;" class="alert alert-warning text-center mb-4">Please type code carefully, its a 1 time code offer. wrong code will ask again registration. </p>
													
												<label class="mb-1"><strong>OTP Code*</strong></label>
												<input type="text" value="<? echo $code; ?>" name="txtCode" class="form-control" required />
												<input type="hidden" value="<? echo $rtch; ?>" name="rtch" class="form-control" required />
												
												 <div class="text-center" style="margin-top: 20px">
											
													<input type="submit" value="Verify OTP" class="theme-button">
													<h4 class="text-center mt-3"></h4>
									   
												</div>
											</div>
                                        </div>
                                    </form>
								<? } ?>	
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<? include "template$THEME/shop-front-footer.php"; ?>

		