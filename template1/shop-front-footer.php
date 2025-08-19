<?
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
   
   //unset($_SESSION["CART_PRODUCTS"]);
   //unset($_SESSION["CART_TOTAL"]);
   
   $rowSettings = $objDBCD14->queryUniqueObject('SELECT Phone,Address,PhonePk,AddressPk,ContactUsEmail,JoinTelegramLink, FacebookPage, EnableTelegramSocialLink,Youtube,Linkedin,Twitter,Gmail,Pintrest FROM tbl_gf_email_settings WHERE Id = 1');
   if($rowSettings->EnableTelegramSocialLink == 1){
	   if($rowSettings->JoinTelegramLink != ''){
?>
	   
	<img style="display:none" src="<?php echo @$BASE_URL;?>images/new-icon.png" alt="Button" id="myBtn" class="GiftButton" />
	<div id="PopupBox" class="PopupBox">
		<div class="InnerPopUp">
			<img id="popuImg" class="popuImg" src="<? echo @$BASE_URL.$LOGO_PATH; ?>" />
			<p>For Any Kind Of Offers, Promotions & Services Update <br>Please Join Our TeleGram</p>
			<!--  <div class="BorderLine"></div> -->
			<a id="jonNowLink" href="<? echo $rowSettings->FacebookPage; ?>" class="GetItNow" target="_blank">Join Now</a>
			<a style="display:none" id="closePopUp" href="javascript:void(0);" class="closePopUp">X</a>
		</div>
	</div>
	<? } ?>
	<div class="float_btns">
		<ul>
			<? if($rowSettings->FacebookPage != ''){ ?>
				<li>
					<a href="#" class="spotify">
					<span style="padding-left: 0;top: -14px;left: -13px;">
						<div class="fb-like" data-href="" data-width="" data-layout="button" data-action="like" data-size="small" data-share="true"></div>
					</span><i class="fab fa-facebook-f"></i></a>
				</li>
			<? } ?>
			<? if($rowSettings->JoinTelegramLink != ''){ ?>
				<li>
					<a target="blank" href="<? echo $rowSettings->JoinTelegramLink; ?>" class="soundcloud"><span>Join Channel</span><i class="fab fa-telegram" aria-hidden="true"></i></a>
				</li>
			<? } ?>
		</ul>
	</div>	
<? } ?>


<!-- Modal -->
<div class="modal fade" id="addressesModal" tabindex="-1" role="dialog" aria-labelledby="addressesModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
	 <form id="shop_checkout_address" action="<? echo $BASE_URL; ?>shop-checkout.php" method="post" onsubmit="return false">
      <div class="modal-header">
        <h5 class="modal-title" id="addressesModalLabel">New shipping address</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="col-lg-12">
		   <div class="row">
			  <div class="col-md-6 mb-3">
				 <label for="txtFName">First name*</label>
				 <input type="text" class="form-control" id="txtFNameCh" name="txtFNameCh" placeholder="First Name" value="" required="">
				 <input type="hidden" class="form-control" id="shpType" name="shpType" value="add">
				  <div class="invalid-feedback">
					Valid first name is required.
				 </div>
			  </div>
			  <div class="col-md-6 mb-3">
				 <label for="txtLName">Last name*</label>
				 <input type="text" class="form-control" id="txtLNameCh" name="txtLNameCh" placeholder="Last Name" value="" required="">
				 <div class="invalid-feedback">
					Valid last name is required.
				 </div>
			  </div>
		   </div>
		   <div class="row">
			  <div class="col-md-6 mb-3">
				 <label for="txtMobile">Mobile no*</label>
				 <input type="text" class="form-control" id="txtMobileCh" name="txtMobileCh" value="" placeholder="Mobile no">
			  </div>
			  <div class="col-md-6 mb-3">
				 <label for="txtAddress">Address*</label>
				 <input type="text" class="form-control" id="txtAddressCh" name="txtAddressCh" value="" placeholder="1234 Main St" required="">
				 <div class="invalid-feedback">
					Please enter your shipping address.
				 </div>
			  </div>
		   </div>
		   <div class="row">
			  <div class="col-md-6 mb-3">
				 <label class="control-label">Country*</label>
				 <div class="controls">
					<select class="form-control" name="countryCh" id="countryVatCh">
					   <option value="">Please Select Country</option>
					   <? FillCombo('', 'SELECT ISO AS Id, Country AS Value FROM tbl_gf_countries WHERE DisableCountry = 0 ORDER BY Country', $objDBCD14); ?>
					</select>
				 </div>
			  </div>
			  <div class="col-md-6 mb-3">
				 <label for="address">City*</label>
				 <input type="text" class="form-control" name="txtCityCh" id="txtCityCh" value="" placeholder="City" required="">
			  </div>
		   </div>
		</div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Save Address</button>
      </div>
	  </form>
    </div>
  </div>
</div>

<div class="modal fade product_modal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title productName"></h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                </button>
            </div>
            <div class="modal-body productDetials" style="padding: 0px">
            </div>
        </div>
    </div>
</div>
<div class="alerts">
    <div class="alert sucess d-none">
        <span class="alert-icon"><i class="fa fa-check"></i>
        </span>
        <span class="alert-content">
            <span class="alert-close"><i class="fa fa-times"></i></span>
            <span class="alert-title"></span>
            <span class="alert-subtitle"><a href="shop/cart"> View details </a></span>
        </span>
    </div>
    <div class="alert request d-none">
        <span class="alert-icon"><i class="fa fa-exclamation"></i></span>
        <span class="alert-content">
            <span class="alert-close"><i class="fa fa-times"></i></span>
            <span class="alert-title">Request submitted</span>
            <span class="alert-subtitle">
                View details
                <ul class="little-list">
                    <li>New account has been created</li>
                    <li>New provider has been created</li>
                    <li>New provider has been created</li>
                    <li>New provider has been created</li>
                </ul>
            </span>
        </span>
    </div>
    <div class="alert wait d-none">
        <span class="alert-icon"><i class="far fa-clock"></i></span>
        <span class="alert-content">
            <span class="alert-close"><i class="fa fa-times"></i></span>
            <span class="alert-title">Wait a Moment</span>
            <span class="alert-subtitle">
                View details
                <ul class="little-list">
                    <li>New account has been created</li>
                    <li>New provider has been created</li>
                </ul>
            </span>
        </span>
    </div>
    <div class="alert failed d-none">
        <span class="alert-icon"><i class="fa fa-times"></i></span>
        <span class="alert-content">
            <span class="alert-close"><i class="fa fa-times"></i></span>
            <span class="alert-title">Failed</span>
            <span class="alert-subtitle">
                View details
                <ul class="little-list">
                    <li>New account has been created</li>
                    <li>New provider has been created</li>
                </ul>
            </span>
        </span>
    </div>
</div>
<!--**********************************
   Footer start
   ***********************************-->
<!--Footer start-->
<footer class="bg_primary footerWeb">
    <div class="container">
        <div class="row d-lg-flex d-md-none d-flex pt-5 pb-4">
            <div class="col-md-6 col-lg-4 col-xl-4 col-12">
                <h5 class="text-heading font-weight-normal-50">Have any Question?</h5>
                <ul class="pl-0 ml-0 shipping d-block pt-3">
                    <li class="ml-md-0 ml-2">
                        <i class="fas fa-phone-volume text-heading mt-n3 text-rotate"></i>
                        <span class="text-heading">Phone <? if(trim($EDIT_TXT) != '') echo str_replace('ANCHORLINK', '<a class="editLink editLinkPhoneNo" href="'.$BASE_URL.$BACKEND_FOLDER.'settings.php?frmId=57&fTypeId=13" target="blank"><i class="fa fa-edit"></i></a>', $EDIT_TXT); ?><br />
                            <a href="tel:<? echo $rowSettings->Phone; ?>" class="mt-3">
                            <? echo $rowSettings->Phone;

                            if($rowSettings->PhonePk){
                                echo '<br/>' . $rowSettings->PhonePk;
                            }
                            ?></a>
                        </span>
                    </li>
                    <li class="mt-4">
                        <i class="fas fa-map-marked-alt text-heading mt-n5"></i>
                        <span class="text-heading">Address <? if(trim($EDIT_TXT) != '') echo str_replace('ANCHORLINK', '<a class="editLink editLinkPhoneNo" href="'.$BASE_URL.$BACKEND_FOLDER.'settings.php?frmId=57&fTypeId=13" target="blank"><i class="fa fa-edit"></i></a>', $EDIT_TXT); ?> <br />
                            <a href="https://maps.google.com/maps?q=" target="_blank" class="mt-3"> <? echo $rowSettings->Address; 
                            if($rowSettings->AddressPk){
                                echo '<br/> <br/>' . $rowSettings->AddressPk;
                            }
                            ?></a>
                        </span>
                    </li>
                    <li class="mt-4">
                        <i class="fas fa-envelope-open-text text-heading mt-n4"></i>
                        <span class="text-heading">Email <? if(trim($EDIT_TXT) != '') echo str_replace('ANCHORLINK', '<a class="editLink editLinkPhoneNo" href="'.$BASE_URL.$BACKEND_FOLDER.'settings.php?frmId=57&fTypeId=13" target="blank"><i class="fa fa-edit"></i></a>', $EDIT_TXT); ?> <br />
                            <a href="mailto:<? echo $rowSettings->ContactUsEmail; ?>" class="mt-3"><? echo $rowSettings->ContactUsEmail; ?></a>
                        </span>
                    </li>
                </ul>
            </div>
            <div class="col-md-6 col-lg-4 col-xl-4 col-12">
                <h5 class="text-heading font-weight-normal-50">Explore More</h5>
                <div class="footer_explore pt-2 row">
					<div class="col-xl-3 col-lg-3 col-md-4 col-sm-4 col-12 pt-md-1 pt-0">
						<ul>
							<li class="">
								<a class="" href="<?php echo @$BASE_URL; ?>">Home</a>
							</li>
							<li class="">
								<a class="" href="<?php echo @$BASE_URL; ?>shop/products">Products</a>
							</li>
							<li class="">
								<a class="" href="<?php echo @$BASE_URL; ?>shop/blogs">Blogs</a>
							</li>
                            <li class="">
								<a class="" href="<?php echo @$BASE_URL; ?>shop/faqs">Faqs</a>
							</li>
							<li class="">
								<? if(isset($_SESSION['GSM_FUS_ECustomerId'])){ ?>	
									<a class="" href="<?php echo @$BASE_URL; ?>shop/orders">Wallet </a>
								<?php }else{ ?>
									<a class="" href="<?php echo @$BASE_URL; ?>shop/login">Wallet</a>
								<?php } ?>	
							</li>
						</ul>
					</div>
					<div class="col-xl-5 col-lg-5 col-md-4 col-sm-4 col-12 pt-md-1 pt-0">
						<ul>
							<? echo $strFtrLnks;?>
						</ul>
					</div>
					<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12 pt-md-1 pt-0">
						<ul>
							<? echo $strFtrLnks2;?>
						</ul>
					</div>
					<!--
                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12 pt-md-1 pt-0">
                        <ul>
                            <li><a href="<?php echo @$BASE_URL; ?>shop"> Home</a></li>
                            <li class="active"><a href="<?php echo @$BASE_URL; ?>shop/pages/4"> About Us</a></li>
                            <li><a href="<?php echo @$BASE_URL; ?>shop/products"> All Products</a></li>
                            <li><a href="<?php echo @$BASE_URL; ?>shop/blogs"> Blogs </a></li>
                            <li><a href="<?php echo @$BASE_URL; ?>contactus.php"> Contact Us</a></li>
                        </ul>
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12 pt-md-1 pt-0">
                        <ul>
                            <li><a href="#"> Loaction</a></li>
                            <li><a href="#"> Clients</a></li>
                            <li><a href="#"> Help</a></li>
                            <li><a href="#"> Contact</a></li>
                        </ul>
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-12 pt-md-1 pt-0">
                        <ul>
                            <li><a href="<?php echo @$BASE_URL; ?>shop/pages/36"> privacy Policy</a></li>
                            <li><a href="<?php echo @$BASE_URL; ?>shop/pages/48"> Terms of use</a></li>
                            <li><a href="<?php echo @$BASE_URL; ?>shop/pages/48"> Support</a></li>
                        </ul>
                    </div>
					-->
					
                </div>
            </div>
            <div class="col-md-6 col-lg-4 col-xl-4 col-12">
                <h5 class="text-heading font-weight-normal-50 mt-md-0 mt-4">Subscribe to notifications</h5>
                <div class="pt-3 footer_subscribe">
                    <p class=" mb-0 text-gray-50 font-14">
                        Get order updates, tips about the latest 
						discounts, coupons and more!
                    </p>
                    <div class="footer_search_box">
                        <input type="text" class="" placeholder="Email address" />
                        <button class="subscribe_button">
                            <i class="fas fa-paper-plane" style="font-size: 23px"></></i>
                        </button>
                    </div>
                    <ul class="pl-0 ml-0 d-flex footer_socail_icons justify-content-center justify-content-lg-start">
                        <? if($rowSettings->Twitter != ''){ ?>
						<li>
							<a href="<? echo $rowSettings->Twitter; ?>" target="_blank">
								<i class="fab fa-twitter"></i>
							</a>
						</li>
						
						<? } if($rowSettings->FacebookPage != ''){ ?>
                        <li>
							<a href="<? echo $rowSettings->FacebookPage; ?>" target="_blank">
								<i class="fab fa-facebook-square"></i>
							</a>	
                        </li>
						
						<? } if($rowSettings->Linkedin != ''){ ?>
                        <li>
							<a href="<? echo $rowSettings->Linkedin; ?>" target="_blank">
								<i class="fab fa-linkedin-in"></i>
							</a>
						</li>
						
						<? } if($rowSettings->Gmail != ''){ ?>
                        <!--
						<li>
							<a href="<? //echo $rowSettings->Gmail; ?>" target="_blank">
								<i class="fab fa-google-plus-g"></i>
							</a>
						</li>
						-->
						<? } if($rowSettings->Pintrest != ''){ ?>
                        <li>
							<a href="<? echo $rowSettings->Pintrest; ?>" target="_blank">
								<i class="fab fa-pinterest-p"></i>
							</a>
						</li>
						
						<? } if($rowSettings->Youtube != ''){ ?>
                        <li>
							<a href="<? echo $rowSettings->Youtube; ?>" target="_blank">
								<i class="fas fa-play"></i>
							</a>
						</li>
						<? } ?>
                    </ul>
					<? if(trim($EDIT_TXT) != '') echo str_replace('ANCHORLINK', '<a style="color: #fff; width: 60px;" class="" href="'.$BASE_URL.$BACKEND_FOLDER.'settings.php?frmId=57&fTypeId=13#tab_15" target="blank"><i class="fa fa-edit"></i> Edit Links</a>', $EDIT_TXT); ?>
                </div>
            </div>
        </div>
        <div class="row d-lg-none d-md-flex d-none pt-5 pb-4">
            <div class="col-6">
                <div class="row">
                    <div class="col-lg-6 col-lg-4 col-xl-4 col-12">
                        <h5 class="text-heading font-weight-normal-50">Have any Question?</h5>
                        <ul class="pl-0 ml-0 shipping d-block pt-3">
                            <li class="ml-md-0 ml-2">
                                <i class="fas fa-phone-volume text-heading mt-n3 text-rotate"></i>
                                <span class="text-heading">Phone <br />
                                    <a href="tel:+(971) 566 297 999" class="mt-3">+(971) 566 297 999</a>
                                </span>
                            </li>
                            <li class="mt-4">
                                <i class="fas fa-map-marked-alt text-heading mt-n5"></i>
                                <span class="text-heading">Address <br />
                                    <a href="https://maps.google.com/maps?q=" target="_blank" class="mt-3"> Office #
                                        C1
                                        -514
                                        D P.o Box 40395 Arab Emaeites</a>
                                </span>
                            </li>
                            <li class="mt-4">
                                <i class="fas fa-envelope-open-text text-heading mt-n4"></i>
                                <span class="text-heading">Email <br />
                                    <a href="mailto:info@futuelink.com" class="mt-3">info@futuelink.com</a>
                                </span>
                            </li>
                        </ul>
                    </div>
                    <div class="col-lg-6 col-lg-4 col-xl-4 col-12">
                        <h5 class="text-heading font-weight-normal-50 mt-md-0 mt-4">Subscribe Now</h5>
                        <div class="pt-3 footer_subscribe">
                            <p class=" mb-0 text-gray-50 font-14">
                                There are many variations of passages of lorem ipsum available, but the majority
                                have
                                suffered
                                alteration in some form by injected.
                            </p>
                            <div class="footer_search_box">
                                <input type="text" class="" placeholder="Email address" />
                                <button class="subscribe_button">
                                    <i class="fas fa-paper-plane" style="font-size: 23px"></i>
                                </button>
                            </div>
                            <ul
                                class="pl-0 ml-0 d-flex footer_socail_icons justify-content-center justify-content-lg-start">
                                <li>
                                    <i class="fab fa-twitter"></i>
                                </li>
                                <li>
                                    <i class="fab fa-facebook-square"></i>
                                </li>
                                <li>
                                    <i class="fab fa-linkedin-in"></i>
                                </li>
                                <li>
                                    <i class="fab fa-google-plus-g"></i>
                                </li>
                                <li>
                                    <i class="fab fa-pinterest-p"></i>
                                </li>
                                <li>
                                    <i class="fas fa-play"></i>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6">
                <h5 class="text-heading font-weight-normal-50">Explore More</h5>
                <div class="footer_explore_12 pt-2 row">
                    <div class="col-12 pt-md-1 pt-0">
                        <ul>
                            <li><a href=""> Home</a></li>
                            <li class="active"><a href=""> About Us</a></li>
                            <li><a href=""> Features</a></li>
                            <li><a href=""> Blog</a></li>
                            <li><a href=""> Contact Us</a></li>
                        </ul>
                    </div>
                    <div class="col-12 pt-md-1 pt-0">
                        <ul>
                            <li><a href=""> Location</a></li>
                            <li><a href=""> Clients</a></li>
                            <li><a href=""> Help</a></li>
                            <li><a href=""> Contact</a></li>
                        </ul>
                    </div>
                    <div class="col-12 pt-md-1 pt-0">
                        <ul>
                            <li><a href=""> privacy Policy</a></li>
                            <li><a href=""> Terms of use</a></li>
                            <li><a href=""> Support</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="dropdown-divider"></div>
        <div class="row pt-4 pb-4 align-items-center footer_section_copyright">
            <div class="col-md-5 pr-md-0 text-md-left text-center">
                <p class="mb-0 text-light font-14">© Copyright FutueLink <? echo date('Y'); ?> | All Rights Reserved.</p>
            </div>
            <div class="col-md-7 mt-4 mt-md-0 text-md-right text-center pl-0 pr-0 pl-md-2 pr-md-2">
                <img src="<?php echo @$BASE_URL.'template1/newTheme/shop_assets/'; ?>images/visa.png" alt=""
                    class="mt-2 mt-md-0" />
                <img src="<?php echo @$BASE_URL.'template1/newTheme/shop_assets/'; ?>images/master_card.png" alt=""
                    class="mt-2 mt-md-0" />
                <img src="<?php echo @$BASE_URL.'template1/newTheme/shop_assets/'; ?>images/paypal.png" alt=""
                    class="mt-2 mt-md-0" />
                <img src="<?php echo @$BASE_URL.'template1/newTheme/shop_assets/'; ?>images/american_express.png" alt=""
                    class="mt-2 mt-md-0" />
                <img src="<?php echo @$BASE_URL.'template1/newTheme/shop_assets/'; ?>images/maestro.png" alt=""
                    class="mt-2 mt-md-0" />
                <img src="<?php echo @$BASE_URL.'template1/newTheme/shop_assets/'; ?>images/discover.png" alt=""
                    class="mt-2 mt-md-0" />
            </div>
        </div>
    </div>
</footer>
<script>
	var site_url = '<? echo $BASE_URL; ?>';
	function notify(){
		if (Notification.permission !== "granted") {
			Notification.requestPermission();
		}
	}
	notify();

    $('.nearest-locations').click(function(){
        //alert('Hi');
        $('body').addClass('bodyOpacity');
        $('.ring').removeClass('d-none');

        $.ajax
        ({ 
            url: site_url+'include/ajax/modules/nearest-locations.php',
            type: 'post',
            dataType: 'json',
            success: function(result)
            {
                $('body').removeClass('bodyOpacity');
                $('.ring').addClass('d-none');

                if(result.status == 0){
                    swal({
					  buttons: false,
					  title:'No any stores near your location',
					  html: result.msg,
					  timer: 4000,
					  closeOnConfirm: false
					});
                }
                else{
                    
                    setTimeout(function() { 
                        window.location.href = "<? echo $BASE_URL; ?>#nearest_loc_stores";
                    }, 2000);

                    //$(".carousel").slick();
                }
            }
        });
    });
</script>
<script src="<?php echo @$BASE_URL.'template1/newTheme/shop_assets/newHtml/'; ?>js/easyzoom.js"></script>
<script src="<?php echo @$BASE_URL.'template1/newTheme/shop_assets/newHtml/'; ?>js/swiper.min.js"></script>
<!--Slick Slider js cdn-->
<script src="<?php echo @$BASE_URL.'template1/newTheme/shop_assets/newHtml/'; ?>js/slick.min.js"></script>
<!--Owl Carousel Slider js cdn -->
<script src="<?php echo @$BASE_URL.'template1/newTheme/shop_assets/newHtml/'; ?>js/owl.carousel.min.js"></script>
<!--Bootstrap js cdn-->
<script src="<?php echo @$BASE_URL.'template1/newTheme/shop_assets/newHtml/'; ?>js/popper.min.js"></script>
<script src="<?php echo @$BASE_URL.'template1/newTheme/shop_assets/newHtml/'; ?>js/bootstrap.min.js"></script>
<!--jquery ui slider-->
<script src="<?php echo @$BASE_URL.'template1/newTheme/shop_assets/newHtml/'; ?>js/jquery-ui.min.js"></script>
<script src="<?php echo @$BASE_URL.'template1/newTheme/shop_assets/'; ?>js/zoom-image.js"></script>
<script src="<?php echo @$BASE_URL.'template1/newTheme/shop_assets/'; ?>js/main.js"></script>
<!--custom Js-->
<script src="<?php echo @$BASE_URL.'template1/newTheme/shop_assets/'; ?>js/custom.js"></script>
<script language="javascript" src="<? echo $BASE_URL;?>include/js/functions.js?v=<? echo rand_string(5);?>"></script>
<script src="<?php echo @$BASE_URL.'template1/newTheme/shop_assets/newHtml/'; ?>js/sweetalert2.min.js"type="text/javascript"></script>
<script type="text/javascript" src="<? echo $BASE_URL;?>js/jquery.fancybox.js?v=2.1.5"></script>
<script type="text/javascript" src="<? echo $BASE_URL;?>template1/js/custom.js?v=3.4"></script>
<div class="overlay"></div>
</body>
</html>