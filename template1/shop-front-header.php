<?
   if(ipBlocked($objDBCD14) && $CURRENT_PAGE != 'autherror.php')
   	echo "<script>window.location = 'shop/autherror'</script>";
   
      $LOGO_PATH = '';
      $FAV_ICO = '';
      $rSetLogo = $objDBCD14->query("SELECT LogoId, LogoPath FROM tbl_gf_logo WHERE DisableLogo = 0 AND LogoId IN (5, 7)");
      while($rw = $objDBCD14->fetchNextObject($rSetLogo))
      {
      	if (isset($rw->LogoPath) && $rw->LogoPath != '')
      	{
      		if($rw->LogoId == '5')
      			$LOGO_PATH = "uplds$THEME/".$rw->LogoPath;
      		if($rw->LogoId == '7')
      			$FAV_ICO = "uplds$THEME/".$rw->LogoPath;
      	}
      }
      if(isset($_SESSION['IsAdmin'])){
   		$EDIT_TXT = 'ANCHORLINK';
   	}
      //unset($_SESSION["CART_PRODUCTS_MAINWEB"]);
      //unset($_SESSION["CART_TOTAL"]);
      
      
      $rowSettings = $objDBCD14->queryUniqueObject('SELECT Phone,PhonePk,Address,AddressPk,FromEmail,JoinTelegramLink, FacebookPage, EnableTelegramSocialLink,Registeration,MaintainanceMode FROM tbl_gf_email_settings WHERE Id = 1');
   
   	if($rowSettings->MaintainanceMode == 1){
   		include '../maintainancemode.php';
   		exit;
   	}
   ?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <title><?php echo $SITE_TITLE; ?></title>
      <meta name="keywords" content="<? echo $META_KW_CONTENTS != '' ? $META_KW_CONTENTS : $META_KW_CNTNTS; ?>" />
      <meta name="description"
         content="<? echo $META_DESC_CONTENTS != '' ? $META_DESC_CONTENTS : $META_DESC_CNTNTS; ?>" />
      <link rel="canonical" href="<? echo $CURRENT_PAGE;?>" />
      <link rel="shortcut icon" href="<?php echo @$BASE_URL.'template1/newTheme/images/favicon.png?v=1.4'; ?>" type="image/x-icon" />
      <link rel="canonical" href="<? echo $COMPLETE_URL;?>" />
      <!-- Mobile Metas -->
      <? 
         if(basename($_SERVER['PHP_SELF']) == 'shop-login.php' || basename($_SERVER['PHP_SELF']) == 'shop-forgotpassword.php' || basename($_SERVER['PHP_SELF']) == 'shop-login-password.php' || basename($_SERVER['PHP_SELF']) == 'retail-checkout.php' || basename($_SERVER['PHP_SELF']) == 'retail-checkout-password.php' || basename($_SERVER['PHP_SELF']) == 'retail-checkout-register.php'){
         ?>
      <link rel="stylesheet" type="text/css" href="<? echo $BASE_URL;?>template1/newTheme/shop_assets/css/stylelogin.css">
      <!-- responsive style sheet -->
      <link rel="stylesheet" type="text/css" href="<? echo $BASE_URL;?>template1/newTheme/shop_assets/css/responsive.css">
      <? } ?>
      <meta name="viewport" content="width=device-width, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no">
      <link rel="stylesheet" href="<?php echo @$BASE_URL.'template1/newTheme/shop_assets/newHtml/'; ?>css/bootstrap.min.css">
      <!--font-awesome css cdn-->
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
      <!--custom stylesheet cdn-->
      <link rel="stylesheet" href="<?php echo @$BASE_URL.'template1/newTheme/shop_assets/'; ?>css/style.css?v=9.1">
      <!--animation css cdn-->
      <link rel="stylesheet" href="<?php echo @$BASE_URL.'template1/newTheme/shop_assets/newHtml/'; ?>css/animate.min.css">
      <!--owl theme slider css cdn-->
      <link rel="stylesheet"
         href="<?php echo @$BASE_URL.'template1/newTheme/shop_assets/newHtml/'; ?>css/owl.theme.default.min.css">
      <!--owl carousel slider css cdn-->
      <link rel="stylesheet" href="<?php echo @$BASE_URL.'template1/newTheme/shop_assets/newHtml/'; ?>css/owl.carousel.min.css">
      <!--slick slider cdn-->
      <link rel="stylesheet" href="<?php echo @$BASE_URL.'template1/newTheme/shop_assets/newHtml/'; ?>css/slick.min.css">
      <!--jquery ui slider css-->
      <link rel="stylesheet" href="<?php echo @$BASE_URL.'template1/newTheme/shop_assets/newHtml/'; ?>css/jquery-ui.css">
      <!--jquery cdn-->
      <script src="<?php echo @$BASE_URL.'template1/newTheme/shop_assets/newHtml/'; ?>js/jquery.min.js"></script>
      <link rel="stylesheet" href="<?php echo @$BASE_URL.'template1/newTheme/shop_assets/newHtml/'; ?>css/sweetalert2.min.css">
      <!-- animate css  -->
      <link rel="stylesheet" type="text/css" href="<?php echo @$BASE_URL.'template1/newTheme/css/animate.min.css'; ?>">
      <script language="javascript" src="<? echo $BASE_URL;?>include/js/promotimer.js?v=XnFYWz0pbL"></script>
      <link rel="stylesheet" href="<?php echo @$BASE_URL.'template1/newTheme/shop_assets/newHtml/'; ?>css/swiper.min.css">
      <link rel="stylesheet" href="<?php echo @$BASE_URL.'template1/newTheme/shop_assets/newHtml/'; ?>css/easyzoom.css">
      <!-- Latest compiled and minified CSS -->
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/rateYo/2.3.2/jquery.rateyo.min.css">
      <!-- Latest compiled and minified JavaScript -->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/rateYo/2.3.2/jquery.rateyo.min.js"></script>
      <link rel="stylesheet" href="<?php echo @$BASE_URL; ?>template1/newTheme/shop_assets/newHtml/css/easyzoom.css">
      <style type="text/css">
         .swal2-container{
         z-index: 99999999;
         }
         .modal{
         z-index: 999999;
         }
         .close :hover{
         color: #000;
         }
         .modal-body{
         max-height: calc(100vh - 130px);
         overflow-y: auto;
         }
         .visibility{
         visibility: hidden;
         }
         .qty form{
         display: flex !important;
         }
         .d-none {
         display: none;
         }
         .vHidden {
         visibility: hidden;
         }
         .searchFormBtn {
         cursor: pointer;
         }
         .btn-signup {
         border: 1px solid;
         }
         .btn-signup:hover {
         background: #ffd249;
         color: #1d4293 !important;
         }
         .btn-primary {
         color: #fff;
         background-color: #1d4293;
         border-color: #1d4293;
         }
         #snackbar p:before {
         text-align: center;
         border: 3px solid rgba(255, 255, 255, 1);
         margin-top: -17px;
         top: 50%;
         left: 20px;
         width: 30px;
         content: '\2713';
         font-size: 20px;
         color: rgba(255, 255, 255, 1);
         position: absolute;
         height: 30px;
         line-height: 25px;
         border-radius: 50%;
         text-shadow: 1px 1px 1px rgba(0, 0, 0, 0.1);
         box-shadow: 1px 1px 1px rgba(0, 0, 0, 0.1);
         }
         #ajxMsg {
         margin: 0 auto;
         padding-left: 15px;
         }
         #snackbar {
         visibility: hidden;
         min-width: 400px;
         /* margin-left: -125px; */
         background-color: #333;
         color: #fff;
         text-align: center;
         border-radius: 2px;
         padding: 16px;
         position: fixed;
         z-index: 1;
         left: 65%;
         bottom: 30px;
         font-size: 17px;
         border-radius: 12px;
         box-shadow: 0 10px 15px rgb(0 0 0 / 65%);
         transition: opacity 300ms ease-in;
         padding: 18px 20px;
         margin: 0 0 15px;
         display: flex;
         align-items: center;
         }
         .bg-green {
         background-color: #103178 !important;
         padding: 20px 0px;
         }
         #snackbar.show {
         visibility: visible;
         -webkit-animation: fadein 0.5s, fadeout 0.5s 2.5s;
         animation: fadein 0.5s, fadeout 0.5s 2.5s;
         right: 0%;
         top: 0%;
         width: auto;
         height: 60px;
         z-index: 9;
         /* font-size: revert; */
         /* float: right; */
         position: fixed;
         background: #7eca1d;
         z-index: 999999999999;
         }
         @-webkit-keyframes fadein {
         from {
         bottom: 0;
         opacity: 0;
         }
         to {
         bottom: 30px;
         opacity: 1;
         }
         }
         @keyframes fadein {
         from {
         bottom: 0;
         opacity: 0;
         }
         to {
         bottom: 30px;
         opacity: 1;
         }
         }
         @-webkit-keyframes fadeout {
         from {
         bottom: 30px;
         opacity: 1;
         }
         to {
         bottom: 0;
         opacity: 0;
         }
         }
         @keyframes fadeout {
         from {
         bottom: 30px;
         opacity: 1;
         }
         to {
         bottom: 0;
         opacity: 0;
         }
         }
         .arrvial_items li a {
         color: #103178;
         }
         <!-- body {
            -webkit-transition: background-color 1s;
            transition: background-color 1s;
            }
            body.loading {
            background: #efefef url('<? echo $BASE_URL;?>images_pr/loader.gif') no-repeat 49% 1%;
            -webkit-transition: background-color 0;
            transition: background-color 0;
            opacity: 0;
            -webkit-transition: opacity 0;
            transition: opacity 0;
            } -->
         .offer p{
         height: auto !important;
         }
         .editLink{
         display: block;
         font-weight: 600;
         border: 1px solid #649ddb;
         padding: 0px 4px;
         z-index: 999;
         position: absolute;
         background: #fff;
         color: #007bff !important;
         width: 25px !important;
         height: 25px !important;
         }
         .editLinkPhoneNo{
         display: inline-block !important;
         }
         .editLink .fa{
         font-size: 18px !important;
         }
         .shipping .editLink{
         margin-left: 10px;
         }
         .hover_card .editLink{
         right: 0%;
         }
         .bg_product a , .bg_product_1 a {
         background-color: #103178 !important;
         color: white;
         padding: 0.375rem 1.75rem !important;
         }
         .bg_product a:hover , .bg_product_1 a:hover  {
         color: white !important;
         }
         .gallery-thumbs{
         margin-top: 10px;
         }
         ul.equal-width {
         display: flex;
         padding: 0;
         margin: 0;
         list-style: none;
         gap: 5px;
         }
         ul.equal-width > li {
         flex: 1; /* all li take equal width */
         text-align: center; /* optional */
         padding: 2px 0px;
         /* min-width: 139px; */
         margin: 0 auto;
         float: none;
         display: block !important;
         }
         .main_btn_m{
            padding: 10px;
         }
         .bg-light-green{
            padding: 1px 0px;
         }
          ul.equal-width > li a{
            font-weight: 400;
            color: #fff;
            padding: 3px;
          }
          ul.equal-width > li a:hover{
            color: #fec739;
          }
          ul.equal-width > li > a.active{
            color: #fec739 !important;
            font-weight: 600 !important;
          }
         .container-fluid-custom{
         width: 90%;
         }
         img.advImage.advImageBanner {
            width: 100%;
            border-radius: 10px;
        }
         .header_nav li .dropdown-toggle{
         font-size: 15px;
         color: #fff !important;
         }
         .list_open .filter_list li{
         border-bottom: 1px solid #aeaeae;
         text-align: left;
         padding: 2px;
         }
         .header_nav .filter_list li a{
         font-size: 12px;
         padding: 4px 15px;
         }
         .header_nav .filter_list{
         max-height: 500px;   /* set height limit */
         overflow-y: auto;    /* enable vertical scroll */
         overflow-x: hidden;  /* hide horizontal scroll */
         width: 200px;
         }
         .listing_drop.dropdown:first-child > a::after {
         content: none !important; /* remove the ::after */
         }
         /* For WebKit browsers (Chrome, Edge, Safari) */
         .header_nav .filter_list::-webkit-scrollbar {
         width: 6px;             /* thin scrollbar */
         }
         .header_nav .filter_list::-webkit-scrollbar-track {
         background: transparent; /* no background track */
         }
         .header_nav .filter_list::-webkit-scrollbar-thumb {
         background-color: #999;  /* scrollbar color */
         border-radius: 4px;      /* rounded edges */
         }
         .header_nav .filter_list::-webkit-scrollbar-thumb:hover {
         background-color: #555;  /* darker on hover */
         }
         /* For Firefox */
         .header_nav .filter_list {
         scrollbar-width: thin;        /* thin scrollbar */
         scrollbar-color: #999 transparent; /* thumb + track */
         }
         .header_nav .filter_list .dropdown-item:focus, .dropdown-item:hover{
         font-weight: 700 !important;
         background: transparent;
         }
         .logo{
            width: 155px;
         }
         .shipping li span{
            font-size: 13px;
         }

         .mobileUl li a {
            color: #fec739 !important;
            width: 80px;
            /* margin-top: -19px; */
            font-weight: 700;
            padding: 0px;
            text-align: center;
         }
         .cvp{
            position: relative;
            z-index: 99999;
         }
         @media (max-width: 767px) {
            .logo {
               width: 108px !important;
            }
            .search_icon{
               margin-top: 20px;
            }

               .navbar {
               overflow: hidden;        /* Hide overflowing part */
               white-space: nowrap;     /* Keep list in one line */
               position: relative;
               /* background: #fff; */
               }

               .navbar ul {
               display: inline-block;
               padding: 0;
               margin: 0;
               list-style: none;
               animation: marquee 15s linear infinite; /* Adjust speed */
               }

               .navbar ul li {
               display: inline-block;
               padding: 0 20px;
               }

               .heading-title{
                      font-size: 18px !important;
               }
               /* Marquee animation */
               @keyframes marquee {
               0% {
                  transform: translateX(100%);
               }
               100% {
                  transform: translateX(-100%);
               }
            }
         }

         @media (min-width: 995px) and (max-width: 1315px) {
            /* Your CSS for this screen range */
            .price-cart-box {
               margin-top: 26px !important;
            }
         }

         /* ✅ iPad / Tablet (between 768px and 1024px wide) */
         @media only screen and (min-width: 768px) and (max-width: 1024px) {
            /* Your iPad-specific styles go here */
               .navbar {
               overflow: hidden;        /* Hide overflowing part */
               white-space: nowrap;     /* Keep list in one line */
               position: relative;
               /* background: #fff; */
               }
               ul.equal-width > li{
                  padding: 2px 20px;
               }
               .navbar .cart.form-inline ul{
                  width: 100%;
                  margin-right: 20px;
               }
               .navbar ul.header_nav {
               display: inline-block;
               padding: 0;
               margin: 0;
               list-style: none;
               animation: marquee 25s linear infinite; /* Adjust speed */
               }
              
               .navbar ul li {
                  display: inline-block;
                  padding: 0 20px;
               }

               .cartDiv{
                   width: 36px !important;
                   height: 29px !important;
                   display: inline-block !important;
                   float: right !important;
               }
               .price-cart-box{
                  width: 100%;
                  max-width: 100%;
               }
               .col-lg-7.col-md-9.pl-lg-0.pr-lg-0.d-md-inline-block.d-none{
                  margin-right: 5%;
               }
               .main-slider .slick-slide .slide-image{
                  height: 350px !important;
               }
               .side-images img{
                  height: 106px !important;
               }
               .main_btn_m{
                  padding: 6px;
               }
               .hvr-underline-from-left_m{
                  top: -2px;
               }
               span.storeDesc{
                  font-size: 13px;
               }
               .wrapper .slick-slide {
                  margin: 4px;
               }
               .inner_panel .wrapper {
                  padding: 10px 2px !important;
               }
                /* Marquee animation */
               @keyframes marquee {
                  0% {
                     transform: translateX(100%);
                  }
                  100% {
                     transform: translateX(-100%);
                  }
               }
         }
      </style>
      <?
         if($rowSettings->EnableTelegramSocialLink == 1){
         ?>	
      <!-- Facebook Pixel Code -->
      <script>
         !function(f,b,e,v,n,t,s)
         {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
         n.callMethod.apply(n,arguments):n.queue.push(arguments)};
         if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
         n.queue=[];t=b.createElement(e);t.async=!0;
         t.src=v;s=b.getElementsByTagName(e)[0];
         s.parentNode.insertBefore(t,s)}(window, document,'script',
         'https://connect.facebook.net/en_US/fbevents.js');
         fbq('init', '357877774780164');
         fbq('track', 'PageView');
      </script>
      <noscript><img height="1" width="1" style="display:none"
         src="https://www.facebook.com/tr?id=357877774780164&ev=PageView&noscript=1"
         /></noscript>
      <!-- End Facebook Pixel Code -->
      <div id="fb-root"></div>
      <script async defer crossorigin="anonymous" src="https://connect.facebook.net/en_US/sdk.js#xfbml=1&version=v8.0" nonce="WTtAoKgv"></script>
      <?  }
         $rowAna = $objDBCD14->queryUniqueObject('SELECT * FROM tbl_gf_analytics WHERE Id = 1');
         if($rowAna->DisableCode == 0){
         	echo $rowAna->Code;
         }
         
         if($_SERVER['SERVER_NAME'] == 'shop.futuelink.com'){
         ?>	
      <meta name="facebook-domain-verification" content="x14slf8u1sumkjmla9iogk0uhkfkrj" />
      <? } ?>
   </head>
   <header>
      <div class="ring d-none">Loading
         <span></span>
      </div>

      <? 
        // Get full current URL
        $currentUrl = "http://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";

        // Extract path (everything after domain)
        $path = parse_url($currentUrl, PHP_URL_PATH);

        // Break into parts
        $parts = explode('/', trim($path, '/'));

        // Get 3rd segment (index starts at 0)
        $catId = isset($parts[2]) ? $parts[2] : null;

      ?>
      <!--first menu start-->
      <div class="bg-green shadow">
         <div class="container-fluid container-fluid-custom">
            <div class="row align-items-center">
               <div class="col-md-2 mr-auto col-6 pl-0">
                  <a href="<? echo $BASE_URL;?>">
                  <img src="<?php echo @$BASE_URL.$LOGO_PATH; ?>" alt="" class="logo">
                  </a>
               </div>
               <div class="col-lg-7 col-md-9 pl-lg-0 pr-lg-0 d-md-inline-block d-none">
                  <form action="<?php echo @$BASE_URL; ?>shop/products" method="post" id="searchForm">
                     <div class="search">
                        <select class="form-control float-left w-30" name="catID">
                           <option value="">All</option>
                           <?php	
                              $rsHomeCatProds = getMenuCategories($objDBCD14);
                              while($row = $objDBCD14->fetchNextObject($rsHomeCatProds)){ ?>
                           <option value="<? echo $row->CategoryId;?>" <? echo ($catId==$row->CategoryId ?
                              'selected' : ''); ?> >
                              <? echo $row->Category;?>
                           </option>
                           <? } ?>
                        </select>
                        <span class="borderd-left mx-2"></span>
                        <input type="text" class="search-box" name="txtGlblSearch"
                           value="<? echo isset($_POST['txtGlblSearch']) ? $_POST['txtGlblSearch'] : ''; ?>"
                           id="txtGlblSearch" placeholder="Search By Product Name...">
                        <input type="submit" class="vHidden">
                        <i class="fas fa-search pr-3 searchFormBtn"></i>
                     </div>
                     <div class="clear"></div>
                  </form>
               </div>
               <div class="col-md-3 pr-lg-0 d-lg-inline-block d-none">
                  <div class="form-inline cart d-xl-block d-none">
                    <ul class="d-flex justify-content-end mb-0 pl-0 mt-3 mt-md-0">
                        <? 
							if(isset($_SESSION['GSM_FUS_ECustomerId'])){ ?>
                        <li class="dropdown">
                            <? echo $_SESSION['EFName']; ?> <br />
                            <a class="dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown"
                                aria-haspopup="true" aria-expanded="false">
                                My Account
                            </a>
                            <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                                <a class="dropdown-item" href="<? echo $BASE_URL;?>shop/account">My Profile</a>
                                <a class="dropdown-item" href="<? echo $BASE_URL;?>shop/orders">Dashboard</a>
                                <a class="dropdown-item" href="<? echo $BASE_URL;?>shop/invoices">Invoices</a>
                                <a class="dropdown-item" href="<? echo $BASE_URL;?>shop/history">Order History</a>
                                <a class="dropdown-item" href="<? echo $BASE_URL;?>shop/signout">Sign Out</a>
                            </div>
                        </li>
                        <?php }else{ ?>
								<? if($rowSettings->Registeration == 1){ ?>
									<li><a class="nav-link heading_login" href="<?php echo @$BASE_URL; ?>shop/register"><i class="fas fa-user-plus"></i> Sign
                                up </a></li>
								<? } ?>
								
								<li><a class="nav-link heading_login" href="<?php echo @$BASE_URL; ?>shop/login"><i class="fas fa-sign-in-alt"></i> Login</a></li>
                        <?php }?>
                        <li class=" pl-lg-4 ml-2 pl-3 mt-2">
                            <a class="cart-button d-md-inline d-none" href="<?php echo $storeLink; ?>">
                                <div class="position-relative">
                                    <i class="fas fa-shopping-cart text-white font-30"></i>
                                    <span class="cart_add vincent_cart_item_counter">
                                    <? echo isset($_SESSION["CART_PRODUCTS_STORE".$storeId]) ? count($_SESSION["CART_PRODUCTS_STORE".$storeId]) : '0'; ?>
                                    </span>
                                </div>
                            </a>
                            <!-- <div class="position-relative">
                                <img src="<?php echo @$BASE_URL.'template1/newTheme/shop_assets/'; ?>images/shape_197.png"
                                    alt="">
                                <span class="cart_add vincent_cart_item_counter">
                                    <? echo isset($_SESSION["CART_PRODUCTS_MAINWEB"]) ? count($_SESSION["CART_PRODUCTS_MAINWEB"]) : '0'; ?>
                                </span>
                            </div>
                            <div class="pl-3">
                                <a href="<?php echo @$BASE_URL; ?>shop/cart"> <span class="text-white">My Cart</span>
                                </a>
                                <a class="dropdown-toggle d-block" href="#" id="navbarDropdown" role="button"
                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <span class="carPrice">
                                        <? echo $totalCart = isset($_SESSION["CART_TOTAL"]) ? '$'.$_SESSION["CART_TOTAL"] : '$0.00'; ?>
                                    </span>
                                </a>
                                <div class="dropdown-menu cart_html dropdown-menu-right" style="min-width: 23rem !important;" aria-labelledby="navbarDropdown">
                                    <?php
										$totalItems = isset($_SESSION["CART_PRODUCTS_MAINWEB"]) ? count($_SESSION["CART_PRODUCTS_MAINWEB"]) : array();	
										$total = 0;
										$cartItems = 0;
										if($totalItems > 0 && isset($_SESSION["CART_PRODUCTS_MAINWEB"]))
										{
											
											foreach ($_SESSION["CART_PRODUCTS_MAINWEB"] as $cartItem)
											{
												$subtotal = roundMe($cartItem['productPrice'] * $cartItem['productQty']);
												$total = ($total + $subtotal);
												$cartItems += $cartItem['productQty'];
												include 'item_options.php';
												if($cartItem['SEOURLName'] != '')
													$prodURL = 'shop/product/'.$cartItem['SEOURLName'];
												else
													$prodURL = "shop-product.php?id=".$cartItem['productId'];
											?>
												<a class="dropdown-item float-left font-14"  style="width: 85% !important" href="<? echo $BASE_URL.$prodURL;?>">
												   <img src="<? echo $BASE_URL.$cartItem['productPic'];?>" alt="" height="20px" width="20px" class="mr-2"> <? echo $cartItem['ServiceTitle'];?> 
												</a>
												<a href="<? echo $BASE_URL;?>removefromcart.php?type=1&id=<? echo $cartItem['productId'];?>"  onclick="return confirm('Are you sure you want to remove this item?')" title="Remove Item from cart"  class="float-right font-14 ml-2 mt-1" style="width: 10% !important; color: #103178 !important">
													<i class="far fa-trash-alt"></i>
												</a>
                                    <? } } 
										else{
											echo '<a class="dropdown-item" href="#">No products in cart</a>';
										}
										?>
                                </div>
                            </div> -->
                        </li>
                    </ul>
                </div>
               </div>
                
               <div class="col-2 ml-auto d-md-none d-inline-block">
                  <i class="fas fa-search search_icon search-icon"></i>
                  <i class="fas fa-times search_icon close-icon"></i>


                   <ul class="d-flex justify-content-end mb-0 pl-0 mt-3 mt-md-0 mobileUl">
                        <? 
							if(isset($_SESSION['GSM_FUS_ECustomerId'])){ ?>
                        <li class="dropdown">
                            <? echo $_SESSION['EFName']; ?> <br />
                            <a class="dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown"
                                aria-haspopup="true" aria-expanded="false">
                                My Account
                            </a>
                            <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                                <a class="dropdown-item" href="<? echo $BASE_URL;?>shop/account">My Profile</a>
                                <a class="dropdown-item" href="<? echo $BASE_URL;?>shop/orders">Dashboard</a>
                                <a class="dropdown-item" href="<? echo $BASE_URL;?>shop/invoices">Invoices</a>
                                <a class="dropdown-item" href="<? echo $BASE_URL;?>shop/history">Order History</a>
                                <a class="dropdown-item" href="<? echo $BASE_URL;?>shop/signout">Sign Out</a>
                            </div>
                        </li>
                        <?php }else{ ?>
								<? if($rowSettings->Registeration == 1){ ?>
									<li><a class="nav-link heading_login" href="<?php echo @$BASE_URL; ?>shop/register"> Sign
                                up </a></li>
								<? } ?>
								
								<li><a class="nav-link heading_login" href="<?php echo @$BASE_URL; ?>shop/login"> Login</a></li>
                        <?php }?>
                        <li class=" pl-lg-4 ml-2 pl-3 mt-2">
                            <a class="cart-button d-md-inline d-none" href="<?php echo $storeLink; ?>">
                                <div class="position-relative">
                                    <i class="fas fa-shopping-cart text-white font-30"></i>
                                    <span class="cart_add vincent_cart_item_counter">
                                    <? echo isset($_SESSION["CART_PRODUCTS_STORE".$storeId]) ? count($_SESSION["CART_PRODUCTS_STORE".$storeId]) : '0'; ?>
                                    </span>
                                </div>
                            </a>
                            <!-- <div class="position-relative">
                                <img src="<?php echo @$BASE_URL.'template1/newTheme/shop_assets/'; ?>images/shape_197.png"
                                    alt="">
                                <span class="cart_add vincent_cart_item_counter">
                                    <? echo isset($_SESSION["CART_PRODUCTS_MAINWEB"]) ? count($_SESSION["CART_PRODUCTS_MAINWEB"]) : '0'; ?>
                                </span>
                            </div>
                            <div class="pl-3">
                                <a href="<?php echo @$BASE_URL; ?>shop/cart"> <span class="text-white">My Cart</span>
                                </a>
                                <a class="dropdown-toggle d-block" href="#" id="navbarDropdown" role="button"
                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <span class="carPrice">
                                        <? echo $totalCart = isset($_SESSION["CART_TOTAL"]) ? '$'.$_SESSION["CART_TOTAL"] : '$0.00'; ?>
                                    </span>
                                </a>
                                <div class="dropdown-menu cart_html dropdown-menu-right" style="min-width: 23rem !important;" aria-labelledby="navbarDropdown">
                                    <?php
										$totalItems = isset($_SESSION["CART_PRODUCTS_MAINWEB"]) ? count($_SESSION["CART_PRODUCTS_MAINWEB"]) : array();	
										$total = 0;
										$cartItems = 0;
										if($totalItems > 0 && isset($_SESSION["CART_PRODUCTS_MAINWEB"]))
										{
											
											foreach ($_SESSION["CART_PRODUCTS_MAINWEB"] as $cartItem)
											{
												$subtotal = roundMe($cartItem['productPrice'] * $cartItem['productQty']);
												$total = ($total + $subtotal);
												$cartItems += $cartItem['productQty'];
												include 'item_options.php';
												if($cartItem['SEOURLName'] != '')
													$prodURL = 'shop/product/'.$cartItem['SEOURLName'];
												else
													$prodURL = "shop-product.php?id=".$cartItem['productId'];
											?>
												<a class="dropdown-item float-left font-14"  style="width: 85% !important" href="<? echo $BASE_URL.$prodURL;?>">
												   <img src="<? echo $BASE_URL.$cartItem['productPic'];?>" alt="" height="20px" width="20px" class="mr-2"> <? echo $cartItem['ServiceTitle'];?> 
												</a>
												<a href="<? echo $BASE_URL;?>removefromcart.php?type=1&id=<? echo $cartItem['productId'];?>"  onclick="return confirm('Are you sure you want to remove this item?')" title="Remove Item from cart"  class="float-right font-14 ml-2 mt-1" style="width: 10% !important; color: #103178 !important">
													<i class="far fa-trash-alt"></i>
												</a>
                                    <? } } 
										else{
											echo '<a class="dropdown-item" href="#">No products in cart</a>';
										}
										?>
                                </div>
                            </div> -->
                        </li>
                    </ul>
               </div>
               <div class="col-12">
                  <div class="search_bar_show">
                     <select class="form-control mt-3" name="catID">
                        <option value="">All</option>
                        <?php	
                           $rsHomeCatProds = getMenuCategories($objDBCD14);
                           while($row = $objDBCD14->fetchNextObject($rsHomeCatProds)){ ?>
                        <option value="<? echo $row->CategoryId;?>" <? echo ($catId==$row->CategoryId ? 'selected' :
                           ''); ?> >
                           <? echo $row->Category;?>
                        </option>
                        <? } ?>
                     </select>
                     <input type="text" class="form-control mt-3" name="txtGlblSearch"
                        value="<? echo isset($_POST['txtGlblSearch']) ? $_POST['txtGlblSearch'] : ''; ?>"
                        id="txtGlblSearch" placeholder="Search By Product Name...">
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!--second menu start-->
      <div class="bg-light-green">
         <div class="container-fluid container-fluid-custom">
            <nav class="navbar navbar-expand-xl navbar-light px-0 d-block">
               <ul class="header_nav  pl-0 d-flex mb-0 equal-width">
                     <?php 
                        $rsHomeCatProds = getMenuCategoriesWithBrands($objDBCD14);															
                        while($row = $objDBCD14->fetchNextObject($rsHomeCatProds)){ 
                            
                            $rsCats1 = $count = '';
                            $rsCats1 = $objDBCD14->query("SELECT * FROM tbl_gf_category_brands WHERE CatId = " . $row->CategoryId . " ORDER BY BrandName ASC");
                            $count = $objDBCD14->numRows($rsCats1);
                        ?>

                        <li class="nav-item">    
                            <a class="nav-link <? echo $catId == $row->CategoryId ? 'active' : ''?>" href="<?php echo @$BASE_URL; ?>shop/category/<? echo $row->CategoryId; ?>"> <? echo $row->Category; ?> </a>
                        </li>

                  <? } ?>
               </ul>

               <?php 
                  $storeId = '';
                  $storeLink = $BASE_URL.'login';
                  
                  if(isset($_SESSION['storeId'])){
                      $storeId = $_SESSION['storeId'];
                  
                      $customerInfo = $objDBCD14->queryUniqueObject("SELECT StoreConcatLink,CustomerId,CONCAT(`FirstName`, ' ', `LastName`) as StoreName, IsOnline, StoreInfoStartTime,StoreInfoEndTime,WhatsApp,Telegram,IsDisableMerchantStore FROM tbl_gf_customers WHERE CustomerId = '".$storeId."' ");
                      
                      $storeLink = $BASE_URL.'web/'.$customerInfo->StoreConcatLink;
                  }
                  $totalItems = isset($_SESSION["CART_PRODUCTS_STORE".$storeId]) ? count($_SESSION["CART_PRODUCTS_STORE".$storeId]) : array();
                  
                  ?>
               <div class="form-inline cart d-xl-none d-md-flex d-none">
                  <ul class="d-flex justify-content-end mb-0 pl-0 mt-3 mt-md-0">
                     <? 
                        if(isset($_SESSION['GSM_FUS_ECustomerId'])){ ?>
                     <li class="dropdown">
                        <? echo $_SESSION['EFName']; ?> <br />
                        <a class="dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown"
                           aria-haspopup="true" aria-expanded="false">
                        My Account
                        </a>
                        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
                           <a class="dropdown-item" href="<? echo $BASE_URL;?>shop/account">My Profile</a>
                           <a class="dropdown-item" href="<? echo $BASE_URL;?>shop/orders">Dashboard</a>
                           <a class="dropdown-item" href="<? echo $BASE_URL;?>shop/invoices">Invoices</a>
                           <a class="dropdown-item" href="<? echo $BASE_URL;?>shop/history">Order History</a>
                           <a class="dropdown-item" href="<? echo $BASE_URL;?>shop/signout">Sign Out</a>
                        </div>
                     </li>
                     <?php }else{ ?>
                     <? if($rowSettings->Registeration == 1){ ?>
                     <li><a class="nav-link" href="<?php echo @$BASE_URL; ?>shop/register">Signup</a></li>
                     <? } ?>
                     <li><a class="nav-link" href="<?php echo @$BASE_URL; ?>shop/login">login</a></li>
                     <?php }?>
                     <li class="pl-lg-4 ml-2 pl-3 mt-2">
                        <a class="cart-button d-md-inline d-none" href="<?php echo $storeLink; ?>">
                           <div class="position-relative">
                              <i class="fas fa-shopping-cart text-white font-30"></i>
                              <span class="cart_add vincent_cart_item_counter">
                              <? echo isset($_SESSION["CART_PRODUCTS_STORE".$storeId]) ? count($_SESSION["CART_PRODUCTS_STORE".$storeId]) : '0'; ?>
                              </span>
                           </div>
                        </a>
                        <!-- <div class="position-relative">
                           <img src="<?php echo @$BASE_URL.'template1/newTheme/shop_assets/'; ?>images/shape_197.png"
                               alt="">
                           <span class="cart_add vincent_cart_item_counter">
                               <? echo isset($_SESSION["CART_PRODUCTS_MAINWEB"]) ? count($_SESSION["CART_PRODUCTS_MAINWEB"]) : '0'; ?>
                           </span>
                           </div> -->
                        <div class="pl-3">
                           <!-- <a href="<?php echo @$BASE_URL; ?>shop/cart"> <span class="text-white">My Cart</span>
                              </a>
                              <a class="dropdown-toggle d-block" href="#" id="navbarDropdown" role="button"
                                  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                  <span class="carPrice">
                                      <? echo $totalCart = isset($_SESSION["CART_TOTAL"]) ? '$'.$_SESSION["CART_TOTAL"] : '$0.00'; ?>
                                  </span>
                              </a>
                              <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
                                  <?php
                                 $totalItems = isset($_SESSION["CART_PRODUCTS_MAINWEB"]) ? count($_SESSION["CART_PRODUCTS_MAINWEB"]) : array();	
                                 $total = 0;
                                 $cartItems = 0;
                                 if($totalItems > 0 && isset($_SESSION["CART_PRODUCTS_MAINWEB"]))
                                 {
                                 	
                                 	foreach ($_SESSION["CART_PRODUCTS_MAINWEB"] as $cartItem)
                                 	{
                                 		$subtotal = roundMe($cartItem['productPrice'] * $cartItem['productQty']);
                                 		$total = ($total + $subtotal);
                                 		$cartItems += $cartItem['productQty'];
                                 	?>
                                  <a class="dropdown-item float-left font-14"  style="width: 85% !important" href="<? echo $BASE_URL.$prodURL;?>">
                                     <img src="<? echo $BASE_URL.$cartItem['productPic'];?>" alt="" height="20px" width="20px" class="mr-2"> <? echo $cartItem['ServiceTitle'];?> 
                                  </a>
                                  <a href="<? echo $BASE_URL;?>removefromcart.php?type=1&id=<? echo $cartItem['productId'];?>"  onclick="return confirm('Are you sure you want to remove this item?')" title="Remove Item from cart"  class="float-right font-14 ml-2 mt-1" style="width: 10% !important; color: #103178 !important">
                                      <i class="far fa-trash-alt"></i>
                                  </a>
                                  <? } } 
                                 else{
                                 	echo '<a class="dropdown-item" href="#">No products in cart</a>';
                                 }
                                 ?>
                              </div> -->
                        </div>
                     </li>
                  </ul>
               </div>
            </nav>
         </div>
      </div>
   </header>
   <!--sidebar start-->
   <aside id="sidebar-cart">
      <main>
         <a href="#" class="close-button text-white borderd">
         <i class="fas fa-times"></i>
         </a>
         <h2>Shopping Cart</h2>
         <ul class="products cart_html">
            <?php
               $rowSettings = $objDBCD14->queryUniqueObject('SELECT StoreDefaultImage FROM tbl_gf_email_settings WHERE Id = 1');
               $defaultImg = $rowSettings->StoreDefaultImage;
               
                        $totalItems = isset($_SESSION["CART_PRODUCTS_MAINWEB"]) ? count($_SESSION["CART_PRODUCTS_MAINWEB"]) : array();	
                        $total = 0;
                        $cartItems = 0;
                        if($totalItems > 0 && isset($_SESSION["CART_PRODUCTS_MAINWEB"]))
                        {
                            foreach ($_SESSION["CART_PRODUCTS_MAINWEB"] as $cartItem)
                            {
                                $image = $BASE_URL.$UPLOAD_FOLDER.$THEME.'/'.$defaultImg;
               		if(str_replace(' ','',$cartItem['productPic'])){
               			$image = $BASE_URL.$UPLOAD_FOLDER.$THEME.'/'.$cartItem['productPic'];	
               		}
               		
               		$fieldsHtml = '';
               		$icon = '';
               		
               		if(isset($cartItem['custom_fields_'.$cartItem['Id']])){
               			
               			foreach($cartItem['custom_fields_'.$cartItem['Id']] as $key=>$single){
               				$fieldsHtml .= ucwords(str_replace('_',' ',$key)).': ' . $single . '<br>';
               			}
               		}
               		
               		if($fieldsHtml){
               			$icon = '<i class="fa fa-info-circle microtip" title="'.$fieldsHtml.'"></i>';
               		}
               		
               		$priceTag = $cartItem['productPrice'] . ' * ' . $cartItem['productQty'] . ' = ' . number_format($cartItem['productPrice'] * $cartItem['productQty'],2);
               		$total+= $cartItem['productPrice']*$cartItem['productQty'];
               		
                            ?>
            <li class="product" id="p_<? echo $cartItem['Id']; ?>">
               <a href="javascript:void(0);" class="product-link">
                  <span class="product-image">
                  <img src="<? echo $image;?>" alt="<? echo $cartItem['ServiceTitle'];?>">
                  </span>
                  <span class="product-details">
                     <h3><? echo $cartItem['ServiceTitle'];?> </h3>
                     <span class="qty-price">
                        <span class="qty">
                           <form action="#" name="qty-form" id="qty-form-1" onsubmit="return false">
                              <button class="minus-button cartQtyMinus" data-id="<? echo $cartItem['Id']; ?>" id="minus-button-1">-</button>
                              <input type="number" id="qty-input-3" class="qty-input" step="1" min="1" max="1000" name="qty-input-<? echo $cartItem['Id']; ?>" value="<? echo $cartItem['productQty']; ?>" pattern="[0-9]*" title="Quantity" inputmode="numeric">
                              <button class="plus-button cartQtyPlus" data-id="<? echo $cartItem['Id']; ?>" id="plus-button-1">+</button>
                              <input type="hidden" name="item-price" id="item-price-3" value="<? echo $cartItem['productPrice'];?>">
                           </form>
                        </span>
                        <span class="price productPrice">$<? echo number_format($cartItem['productPrice'],2);?></span>
                     </span>
                  </span>
               </a>
               <a href="javascript:void(0);" data-id="<? echo $cartItem['Id']; ?>" data-title="<? echo $cartItem['ServiceTitle']; ?>" onclick="return confirm('Are you sure you want to remove this item?')" title="Remove Item from cart" class="remove-button text-danger removeCartAjx">
               <i class="fas fa-times"></i>
               </a>
            </li>
            <? } } 
               else{
               	echo '<li><a class="product-link noProducts" style=" color: #fff; text-align: center; display: block; border: 1px solid; margin-top: 13px; " href="javascript:void(0)"><span class="product-details">No products in cart</span></a></li>';
               }
               ?>
         </ul>
         <div class="totals">
            <div class="subtotal">
               <span class="label">Subtotal:</span> <span class="amount carPrice">$<? echo number_format($total,2); ?></span>
            </div>
            <!-- <div class="shipping">
               <span class="label">Shipping:</span> <span class="amount">$7.95</span>
               </div>
               <div class="tax">
               <span class="label">Tax:</span> <span class="amount">$71.95</span>
               </div> -->
         </div>
         <div class="action-buttons">
            <a class="nav-link btn btn-signup btn-warning w-100 checkoutProcess" href="javascript:void(0)">Go To Checkout</a>
         </div>
      </main>
   </aside>
   <!--sidebar ends here-->
   <body class="">
      <div id="snackbar">
         <p id="ajxMsg"></p>
      </div>