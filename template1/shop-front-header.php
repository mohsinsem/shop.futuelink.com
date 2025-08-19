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
	if(basename($_SERVER['PHP_SELF']) == 'shop-login.php' || basename($_SERVER['PHP_SELF']) == 'shop-forgotpassword.php' || basename($_SERVER['PHP_SELF']) == 'shop-login-password.php'){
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
		padding: 10px 0px;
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
    <!--first menu start-->
    <div class="bg-green shadow">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-3 mr-auto col-6 pl-0">
                    <a href="<? echo $BASE_URL;?>">
                        <img src="<?php echo @$BASE_URL.$LOGO_PATH; ?>" alt="" class="logo">
                    </a>
                </div>
                <div class="col-lg-6 col-md-9 pl-lg-0 pr-lg-0 d-md-inline-block d-none">
                    <form action="<?php echo @$BASE_URL; ?>shop/products" method="post" id="searchForm">
                        <div class="search">
                            <select class="form-control float-left w-30" name="catID">
                                <option value="">All</option>
                                <?php
								if(isset($catID)){
									$catID = ($catID ? $catID : '');
								}
								else{
									$catID = '';
								}
									
								$rsHomeCatProds = getMenuCategories($objDBCD14);
								while($row = $objDBCD14->fetchNextObject($rsHomeCatProds)){ ?>
                                <option value="<? echo $row->CategoryId;?>" <? echo ($catID==$row->CategoryId ?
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
                    <ul class="pl-0 ml-0 shipping">
                        <li class="d-lg-flex d-none">
                            <img src="<?php echo @$BASE_URL.'template1/newTheme/shop_assets/'; ?>images/truck.png"
                                height="30" alt="">
                            <span>Free<br /> Shipping </span>
                        </li>
                        <li>
                            <img src="<?php echo @$BASE_URL.'template1/newTheme/shop_assets/'; ?>images/support.png"
                                alt="">
                            <span>
                                <a href="#" title="What's app">
                                    <? echo $rowSettings->Phone; 
                                        if($rowSettings->PhonePk){
                                            echo '<br/>' . $rowSettings->PhonePk;
                                        }
                                    ?>
                                </a> 
								<? if(trim($EDIT_TXT) != '') echo str_replace('ANCHORLINK', '<a class="editLink editLinkPhoneNo" href="'.$BASE_URL.$BACKEND_FOLDER.'settings.php?frmId=57&fTypeId=13" target="blank"><i class="fa fa-edit"></i></a>', $EDIT_TXT); ?>
								<!-- +971566297999 -->
                            </span>
                        </li>
                    </ul>
                </div>
                <div class="col-2 ml-auto d-md-none d-inline-block">
                    <i class="fas fa-search search_icon search-icon"></i>
                    <i class="fas fa-times search_icon close-icon"></i>
                </div>
                <div class="col-12">
                    <div class="search_bar_show">
                        <select class="form-control mt-3" name="catID">
                            <option value="">All</option>
                            <?php
								if(isset($catID)){
									$catID = ($catID ? $catID : '');
								}
								else{
									$catID = '';
								}
									
								$rsHomeCatProds = getMenuCategories($objDBCD14);
								while($row = $objDBCD14->fetchNextObject($rsHomeCatProds)){ ?>
                            <option value="<? echo $row->CategoryId;?>" <? echo ($catID==$row->CategoryId ? 'selected' :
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
        <div class="container">
            <nav class="navbar navbar-expand-xl navbar-light px-0">
                <ul class="header_nav  pl-0 d-flex mb-0">
                    <li class="listing_drop dropdown  d-flex align-items-center pr-xl-0 pr-5">
                        <div class="listing_dropdown">
                            <span class="listing shadow">
                                <i class="fas fa-list"></i>
                            </span>
                        </div>
                        <div class="list_open shadow">
                            <div class="card-body pt-0 pb-0 pr-0">
                                <ul class="filter_list pl-0" id="accordion-inner">
                                    <?php
										if(isset($catID)){
											$catID = ($catID ? $catID : '');
										}
										else{
											$catID = '';
										}
											
										$rsHomeCatProds = getMenuCategories($objDBCD14);
										while($row = $objDBCD14->fetchNextObject($rsHomeCatProds)){ ?>
                                    <li>
                                        <a href="<? echo $BASE_URL; ?>shop/category/<? echo $row->CategoryId; ?>">
                                            <? echo $row->Category;?>
                                        </a>
                                    </li>
                                    <? } ?>
                                </ul>
                            </div>
                        </div>
                        <div class="pl-2 listing_dropdown">
                            <span class="text-white">Shop By</span>
                            <a class="dropdown-toggle d-block" href="#">
                                Categories
                            </a>
                        </div>
                    </li>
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
                <div class="ml-auto">
                    <a class="cart-button d-md-none d-flex float-left" href="<?php echo $storeLink; ?>">
                        <div class="position-relative">
                            <i class="fas fa-shopping-cart text-white font-15"></i>
                            <span class="cart_add vincent_cart_item_counter">
                            <? echo isset($_SESSION["CART_PRODUCTS_STORE".$storeId]) ? count($_SESSION["CART_PRODUCTS_STORE".$storeId]) : '0'; ?>
                            </span>
                        </div>
                    </a>
                    <a href="#" class="login login_dropdown_open d-md-none d-inline">
                        <i class="far fa-user"></i>
                    </a>
                    <ul class="header_nav shadow login_open mb-0">
                        <li class="d-flex align-items-center">
                            <div class="card-body p-0">
                                <ul class="filter_list pl-0" id="accordion-inner">
                                    <!--<li>-->
                                    <!--    <a href="<?php echo @$BASE_URL; ?>shop/login">Login</a>-->
                                    <!--</li>-->
                                    <!--<li>-->
                                    <!--    <a href="<?php echo @$BASE_URL; ?>shop/register">Sign Up</a>-->
                                    <!--</li>-->
                                    <?if(isset($_SESSION['GSM_FUS_ECustomerId'])){ ?>
                                    <li><a class="nav-link" href="<? echo $BASE_URL;?>shop/account">My Profile</a></li>
                                    <li><a class="nav-link" href="<? echo $BASE_URL;?>shop/orders">Dashboard</a></li>
                                    <li><a class="nav-link" href="<? echo $BASE_URL;?>shop/invoices">Invoices</a></li>
                                    <li><a class="nav-link" href="<? echo $BASE_URL;?>shop/history">Order History</a></li>
                                    <li><a class="nav-link" href="<? echo $BASE_URL;?>shop/signout">Sign Out</a></li>
                                    <?php }else{ ?>
            								
            								<? if($rowSettings->Registeration == 1){ ?>
            									<li><a class="nav-link" href="<?php echo @$BASE_URL; ?>shop/register">Signup</a></li>
            								<? } ?>
            							<li><a class="nav-link" href="<?php echo @$BASE_URL; ?>shop/login">login</a></li>
                                    <?php }?>
                                </ul>
                            </div>
                        </li>
                    </ul>
                    <ul class="header_nav shadow cart_open mb-0">
                        <li class="d-flex align-items-center">
                            <div class="card-body pt-0 pb-0">
                                <ul class="filter_list pl-0" id="accordion-inner">
                                    <li>
                                        <a href="#">Appliances</a>
                                    </li>
                                    <li>
                                        <a href="#">Bags</a>
                                    </li>
                                    <li>
                                        <a href="#">Electronic</a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    </ul>
                </div>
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
                <button class="navbar-toggler border-light ml-md-4 ml-3" type="button" data-toggle="collapse"
                    data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                    aria-label="Toggle navigation">
                    <span class="fas fa-bars text-light"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav m-auto pt-lg-0 pt-3 pl-lg-5">
                        
						<li class="nav-item">
							<a class="nav-link <? echo $activeLinkHome; ?>" href="<?php echo @$BASE_URL; ?>">Home</a>
						</li>
						<li class="nav-item">
							<a class="nav-link <? echo $activeLinkProducts; ?>" href="<?php echo @$BASE_URL; ?>shop/products">Products</a>
						</li>
						<li class="nav-item">
							<a class="nav-link <? echo $activeLinkBlogs; ?>" href="<?php echo @$BASE_URL; ?>shop/blogs">Blogs</a>
						</li>
						<li class="nav-item">
							<? if(isset($_SESSION['GSM_FUS_ECustomerId'])){ ?>	
								<a class="nav-link" href="<?php echo @$BASE_URL; ?>shop/orders">Wallet </a>
							<?php }else{ ?>
								<a class="nav-link" href="<?php echo @$BASE_URL; ?>shop/login">Wallet</a>
							<?php } ?>	
                        </li>
						
						<? echo $strHeaderLnks; ?>
						
                        
                    </ul>
                </div>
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