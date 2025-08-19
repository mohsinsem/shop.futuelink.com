<? include "template$THEME/shop-front-header.php"; 

$isLoginDisable = 0;
$checkIp = ipBlocked($objDBCD14);   
if($checkIp == true){
	$isLoginDisable = 1;	
}
?>
<script src='https://www.google.com/recaptcha/api.js'></script>
<style>		
	.user-access-page {
		padding: 50px 0px 50px 0px;
	}
	.main-container{
		padding-bottom: 30px;
	}
	body .theme-button{
		background: linear-gradient(120deg, #103178 0%, #103178 100%);
	}
	.user-access-page .main-container .login-form input{
		border: 1px solid #d3d5de !important;
	}
	.user-access-page .main-container .login-form input{
		height: 45px !important;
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
	
	.fb {
	  background-color: #3B5998;
	  color: white;
	}
	
	.fb:hover {
	  background-color: #3b5998cc;
	  color: white !important;
	}

	.google {
	  background-color: #dd4b39;
	  color: white;
	}
	.google:hover  {
	  background-color: #dd4b39d4;
	  color: white !important;
	}
	.col{
		margin-top: 30px;
	}
	.iti {
		width: 100%;
		margin-bottom: 20px;
	}
	#country{
		margin-bottom: 20px;
	}
</style>	
	<div class="container main-page-wrapper user-access-page">
		<?
		
		$rsSetings = $objDBCD14->queryUniqueObject("SELECT CanLoginFrmFb, CanLoginFrmGoogle FROM tbl_gf_email_settings");
		
		$LOGO_PATH = '';
		$FAV_ICO = '';

		$rSetLogo = $objDBCD14->query("SELECT LogoId, LogoPath FROM tbl_gf_logo WHERE DisableLogo = 0 AND LogoId IN (4)");
		while($rw = $objDBCD14->fetchNextObject($rSetLogo))
		{
			if (isset($rw->LogoPath) && $rw->LogoPath != '')
			{
				if($rw->LogoId == '4')
					$LOGO_PATH = "uplds$THEME/".$rw->LogoPath;
			}
		}
		?>

		<div class="main-container row">
			<? if(isset($_REQUEST['show_fb_popup']) && $_REQUEST['show_fb_popup'] == 1){ ?>
				<div class="col-md-6 offset-3">
					<div class="inner-box">
						<? 
							if ($message != '')
								echo '<div class="alert alert-success mt-lg" id="contactSuccess"><strong>Success!</strong> '.$message.'</div>';
							if (isset($_REQUEST['successMsg']) && $_REQUEST['successMsg'] != '')
								echo '<div class="alert alert-success mt-lg" id="contactSuccess"><strong>Success!</strong> '.$_REQUEST['successMsg'].'</div>';
							if (isset($_REQUEST['login_msg']) && $_REQUEST['login_msg'] != '')
								echo '<div class="alert alert-success mt-lg" id="contactSuccess"><strong>Success!</strong> If you already have an account, please login to proceed your order. If you dnt have an account please register. </div>';
							if(trim($errorMsg) != '')
								echo '<div class="alert alert-danger mt-lg" id="contactError"><strong>Error! </strong>   '.$errorMsg.'</div>';
							if(isset($_REQUEST['errorMsg']) && $_REQUEST['errorMsg'] != '')
								echo '<div class="alert alert-danger mt-lg" id="contactError"><strong>Error! </strong>   '.$_REQUEST['errorMsg'].'</div>';
						?>
						<div class="alert alert-info">Please fill the below important fields to process. </div>
						<form id="frmSignUp" method="post" action="<? echo $BASE_URL;?>shop-login.php?show_fb_popup=1" class="login-form" autocomplete="off">
							<input name="txtPhoneFb" id="txtPhone" maxlength="50" type="number" value="<? echo $phone;?>"  placeholder="Mobile no" class="form-control" required="required" autocomplete="off" />   
							  <select name="countryFb" id="country" class="form-control" required>
									<option value="">Please Select Country</option>
									<? FillCombo($countryId, 'SELECT CountryId AS Id, Country AS Value FROM tbl_gf_countries WHERE DisableCountry = 0 ORDER BY Country', $objDBCD14); ?>
							  </select>
							<? if($_SERVER['HTTP_HOST'] != 'localhost') { ?>
								<div class="form-group text-center">
								   <div class="g-recaptcha" style=" text-align: center; margin: 8px 20%; /* width: 100%; */ " data-sitekey="<? echo $GOOGLE_CAPTCHA_SITE_KEY;?>"></div>
								</div>
							<? } ?>
							<button class="theme-button"><span></span>Login</button>
						</form>
					</div>
				</div>
			<? }else{ ?>
			<div class="col-md-6">
				<div class="inner-box">
					
					<?
				if($isLoginDisable == 0){	
					if ($message != '')
						echo '<div class="alert alert-success mt-lg" id="contactSuccess"><strong>Success!</strong> '.$message.'</div>';
					if (isset($_REQUEST['successMsg']) && $_REQUEST['successMsg'] != '')
						echo '<div class="alert alert-success mt-lg" id="contactSuccess"><strong>Success!</strong> '.$_REQUEST['successMsg'].'</div>';
					if (isset($_REQUEST['login_msg']) && $_REQUEST['login_msg'] != '')
						echo '<div class="alert alert-success mt-lg" id="contactSuccess"><strong>Success!</strong> If you already have an account, please login to proceed your order. If you dnt have an account please register. </div>';
					if(trim($errorMsg) != '')
						echo '<div class="alert alert-danger mt-lg" id="contactError"><strong>Error! </strong>   '.$errorMsg.'</div>';
					if(isset($_REQUEST['errorMsg']) && $_REQUEST['errorMsg'] != '')
						echo '<div class="alert alert-danger mt-lg" id="contactError"><strong>Error! </strong>   '.$_REQUEST['errorMsg'].'</div>';
				}	
					?>
					<h2>Welcome Back</h2>
					
					<?php if($isLoginDisable == 1){
							echo '<div class="alert alert-danger mt-lg" id="contactError"><strong>Error! </strong>Your IP is Blocked, Please contact admin to unblock.</div>';
					}else{ ?>
					<form id="frmSignUp" method="post" action="<? echo $BASE_URL;?>shop-login.php" class="login-form" autocomplete="off">
						<input type="hidden" name="fc" value="<? echo $fc;?>" />
						<input type="email" name="txtUserName" value="<?php if($usrNm != '') echo $usrNm;?>"  placeholder="E-mail Address">
						<!--
						<input type="password" autocomplete="off" name="txtPassword" value="<?php if($usrPwd != '') echo $usrPwd;?>" placeholder="Password">
						-->
						<? if($_SERVER['HTTP_HOST'] != 'localhost') { ?>
							<div class="form-group text-center">
							   <div class="g-recaptcha" style=" text-align: center; margin: 8px 20%; /* width: 100%; */ " data-sitekey="<? echo $GOOGLE_CAPTCHA_SITE_KEY;?>"></div>
							</div>
						<? } ?>
						<button class="theme-button"><span></span>Login</button>
					</form>
					<div class="text-center" style="margin-top: 20px;">
						<a href="<? echo $BASE_URL;?>shop/forgotpassword" class="forget-pass-link font-fix">Forgot your password?</a>
					</div>
					
					<div class="col text-center">
					<? if($rsSetings->CanLoginFrmFb == 1){ ?>
						<a href="<? echo $facebook_login_url; ?>" class="fb btn">
						  <i class="fab fa-facebook-f"></i> Login with Facebook
						 </a>
					<? }
					if($rsSetings->CanLoginFrmGoogle == 1){ ?>	 
						<a href="#" class="google btn"><i class="fab fa-google fa-fw">
						  </i> Login with Google+
						</a>
					<? } ?>	
					
					</div>
					  
					<? } ?>
				</div> <!-- /.inner-box -->
			</div>
			<div class="col-md-6">
				<div class="inner-box">
					<h2>New Customer</h2>
					<p>Register Account</p>
					<p>By creating an account you will be able to shop faster, be up to date on an order's status, and keep track of the orders you have previously made.</p>
					<div class="text-center">
						<a href="<? echo $BASE_URL;?>shop/register" class="theme-button">Register</a>
					</div>
				</div> <!-- /.inner-box -->
			</div>
			<? } ?>
		</div> 
		
		 <!--Blog Section start-->
    <section>
        <div class="row borderd-bottom ml-0 mr-0 mb-5 mt-5">
            <div class="col-md-6 pl-lg-0">
                <h2 class="text-blue font-weight-normal-50 pb-2 text-capitilize">Latest Form Blog</h2>
            </div>
        </div>
        
        <div class=" mt-5 mb-5 carousel_slider">
            <div class="mb-4 mr-3">
                <div class="card border-0 bg_blog">
                    <div>
                        <img src="<?php echo @$BASE_URL.'template1/newTheme/shop_assets/images'; ?>/layer_38.png" class="w-100" alt="">
                        <div class="date">
                            <p><span class="font-weight-bold">07</span> May</p>
                        </div>
                    </div>
                    <div class="bg-light p-3">
                        <div class="row">
                            <div class="col-6">
                                <p class="comments"><i class="fas fa-user font-12"></i> By Admin</p>
                            </div>
                            <div class="col-6 text-right">
                                <p class="comments">
                                    <span>
                                        <i class="far fa-comment-alt"></i> (15)
                                    </span>
                                    <span class="pl-2">
                                        <i class="far fa-heart"></i> (225)
                                    </span>
                                </p>
                            </div>
                        </div>
                        <h5>How to Improve Your Sales Volume</h5>
                        <p class="text-secondary font-14">Lorem ipsum dolor sit amet, consectetur adipisic ing elit,
                            sed
                            copy 2</p>
                        <button class="btn">Continue Reading</button>
                    </div>
                </div>
            </div>
            <div class="mb-4 mr-3">
                <div class="card border-0 bg_blog">
                    <div>
                        <img src="<?php echo @$BASE_URL.'template1/newTheme/shop_assets/images'; ?>/layer_39.png" class="w-100" alt="">
                        <div class="date">
                            <p> <span class="font-weight-bold">07</span> May</p>
                        </div>
                    </div>
                    <div class="bg-light p-3">
                        <div class="row">
                            <div class="col-6">
                                <p class="comments"><i class="fas fa-user font-12"></i> By Admin</p>
                            </div>
                            <div class="col-6 text-right">
                                <p class="comments">
                                    <span>
                                        <i class="far fa-comment-alt"></i> (15)
                                    </span>
                                    <span class="pl-2">
                                        <i class="far fa-heart"></i> (225)
                                    </span>
                                </p>
                            </div>
                        </div>
                        <h5>Top 10 Marketing for Improving Sales</h5>
                        <p class="text-secondary font-14">Lorem ipsum dolor sit amet, consectetur adipisic ing elit,
                            sed
                            copy 2</p>
                        <button class="btn">Continue Reading</button>
                    </div>
                </div>
            </div>
            <div class="mb-4 mr-3">
                <div class="card border-0 bg_blog">
                    <div>
                        <img src="<?php echo @$BASE_URL.'template1/newTheme/shop_assets/images'; ?>/layer_40.png" class="w-100" alt="">
                        <div class="date">
                            <p><span class="font-weight-bold">07</span> May</p>
                        </div>
                    </div>
                    <div class="bg-light p-3">
                        <div class="row">
                            <div class="col-6">
                                <p class="comments"><i class="fas fa-user font-12"></i> By Admin</p>
                            </div>
                            <div class="col-6 text-right">
                                <p class="comments">
                                    <span>
                                        <i class="far fa-comment-alt"></i> (15)
                                    </span>
                                    <span class="pl-2">
                                        <i class="far fa-heart"></i> (225)
                                    </span>
                                </p>
                            </div>
                        </div>
                        <h5>Best Social Media Marketing..</h5>
                        <p class="text-secondary font-14">Lorem ipsum dolor sit amet, consectetur adipisic ing elit,
                            sed
                            copy 2</p>
                        <button class="btn">Continue Reading</button>
                    </div>
                </div>
            </div>
            <div class="mb-4 mr-3">
                <div class="card border-0 bg_blog">
                    <div>
                        <img src="<?php echo @$BASE_URL.'template1/newTheme/shop_assets/images'; ?>/layer_40.png" class="w-100" alt="">
                        <div class="date">
                            <p><span class="font-weight-bold">07</span> May</p>
                        </div>
                    </div>
                    <div class="bg-light p-3">
                        <div class="row">
                            <div class="col-6">
                                <p class="comments"><i class="fas fa-user font-12"></i> By Admin</p>
                            </div>
                            <div class="col-6 text-right">
                                <p class="comments">
                                    <span>
                                        <i class="far fa-comment-alt"></i> (15)
                                    </span>
                                    <span class="pl-2">
                                        <i class="far fa-heart"></i> (225)
                                    </span>
                                </p>
                            </div>
                        </div>
                        <h5>Best Social Media Marketing..</h5>
                        <p class="text-secondary font-14">Lorem ipsum dolor sit amet, consectetur adipisic ing elit,
                            sed
                            copy 2</p>
                        <button class="btn">Continue Reading</button>
                    </div>
                </div>
            </div>
        </div>
    </section>
	</div> 

<? include "template$THEME/shop-front-footer.php"; ?>


<? if(isset($_REQUEST['show_fb_popup']) && $_REQUEST['show_fb_popup'] == 1){ ?>
<!-- REQUIRED CDN  -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"
integrity="sha512-DNeDhsl+FWnx5B1EQzsayHMyP6Xl/Mg+vcnFPXGNjUZrW28hQaa1+A4qL9M+AiOMmkAhKAWYHh1a+t6qxthzUw=="
crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.min.css"
integrity="sha512-yye/u0ehQsrVrfSd6biT17t39Rg9kNc+vENcCXZuMz2a+LWFGvXUnYuWUW6pbfYj1jcBb/C39UZw2ciQvwDDvg=="
crossorigin="anonymous" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js"
integrity="sha512-BNZ1x39RMH+UYylOW419beaGO0wqdSkO7pi1rYDYco9OL3uvXaC/GTqA5O4CVK2j4K9ZkoDNSSHVkEQKkgwdiw=="
crossorigin="anonymous"></script>

<script>
	var input = document.querySelector("#txtPhone");
	window.intlTelInput(input, {
		separateDialCode: true,
		nationalMode:true,
		customPlaceholder: function (
			selectedCountryPlaceholder,
			selectedCountryData
		) {
			$('#code').val(selectedCountryData.dialCode);
			return "e.g. " + selectedCountryPlaceholder;
		},
	});
</script>
<? } ?>