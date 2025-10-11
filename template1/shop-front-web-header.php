<?

//error_reporting(0);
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
   //unset($_SESSION["CART_PRODUCTS"]);
   //unset($_SESSION["CART_TOTAL"]);
   
   
   $rowSettings = $objDBCD14->queryUniqueObject('SELECT Phone,Address,FromEmail,JoinTelegramLink, FacebookPage, EnableTelegramSocialLink,Registeration,MaintainanceMode,DefaultServicesAdd FROM tbl_gf_email_settings WHERE Id = 1');

	if($rowSettings->MaintainanceMode == 1){
		include '../maintainancemode.php';
		exit;
	}
	
	
	//$storeId = 2713;
$average = 0;	
$isDisableMerchantStore = 1;	
$storeId = '';	
$full_link = $_SERVER['REQUEST_URI'];

/* $planURL = '';
if (strpos($full_link, 'ct_id') !== false) {
   $planURL =  strip_param_from_url($full_link, 'ct_id' );
}
if (strpos($planURL, 'b_id') !== false) {
	echo 'here';
	exit;
	
   $planURL =  strip_param_from_url($planURL, 'b_id' );
}
else{
	$planURL =  $full_link;
} */

$planURL = trim(strtok($full_link, '?'));	
//$planURL = 'localhost/web/super-admin_admin';
$full_link_exploded = explode('/',$planURL);

$countStoreTotalServices = 0;
if(isset($full_link_exploded[2])){
	$storeCodeConcat = str_replace('?','',$full_link_exploded[2]);
	
	/* $merchantNameExploded = explode('_',$merchantName);
	
	$firstNameMerchant = $lastNameMerchant = '';
	if(isset($merchantNameExploded[0])){
		$firstNameMerchant = str_replace('-',' ',$merchantNameExploded[0]);
	}
	if(isset($merchantNameExploded[1])){
		$lastNameMerchant = str_replace('?','',$merchantNameExploded[1]);
	}
	if(isset($merchantNameExploded[2])){
		$storeCodeConcat = str_replace('?','',$merchantNameExploded[2]);
	} */
	
	// Get Merchant ID according to above 2 variables.
	
	
	$customerInfo = $objDBCD14->queryUniqueObject("SELECT CustomerId,CONCAT(`FirstName`, ' ', `LastName`) as StoreName, IsOnline, StoreInfoStartTime,StoreInfoEndTime,WhatsApp,Telegram,IsDisableMerchantStore FROM tbl_gf_customers WHERE StoreConcatLink = '".$storeCodeConcat."' ");
	
	$storeName = '';
	$isOnline = 0;
	if(isset($customerInfo->CustomerId)){
		
		$customerId = $storeId = $_SESSION['storeId'] = $customerInfo->CustomerId;
		$storeName = $customerInfo->StoreName;
		$isOnline = $customerInfo->IsOnline;
		$isDisableMerchantStore = $customerInfo->IsDisableMerchantStore;
		$storeInfo = '';
		
		if(isset($customerInfo->StoreInfoStartTime) && $customerInfo->StoreInfoStartTime != ''){
			$storeInfo .= 'Open Time: ' . $customerInfo->StoreInfoStartTime;
		}
		
		if(isset($customerInfo->StoreInfoEndTime) && $customerInfo->StoreInfoEndTime != ''){
			$storeInfo .= ' - Close Time: ' . $customerInfo->StoreInfoEndTime . '<br><br>';
		}
		if(isset($customerInfo->WhatsApp) && $customerInfo->WhatsApp != ''){
			$storeInfo .= 'WhatsApp: <a href="https://wa.me/'.$customerInfo->WhatsApp.'" target="_blank">' . $customerInfo->WhatsApp . ' <img width="30" src="'.@$BASE_URL.'template1/img/wtsapp.webp'.'" alt="" class="logo"> </a> <br>';
		}
		if(isset($customerInfo->Telegram) && $customerInfo->Telegram != ''){
			$storeInfo .= 'Telegram:  <a href="https://t.me/'.$customerInfo->Telegram.'" target="_blank">' . $customerInfo->Telegram . ' <img width="30" src="'.@$BASE_URL.'template1/img/telegram.png'.'" alt="" class="logo"></a>';
		}
		
		$rowUserCurrentPackage = $objDBCD14->queryUniqueObject("SELECT tbl_gf_users_packages_prices.* , tbl_gf_plans_packages_prices.Days, tbl_gf_plans_packages_prices.Title,NoOfServices FROM tbl_gf_users_packages_prices LEFT JOIN tbl_gf_plans_packages_prices on tbl_gf_users_packages_prices.PackageId = tbl_gf_plans_packages_prices.Id WHERE tbl_gf_users_packages_prices.IsStore = 1 AND tbl_gf_users_packages_prices.CustId = " . $customerId . " ORDER BY Id DESC");
		
		$daysLeft = 0;
		if($rowUserCurrentPackage){
				
			$dt1 = strtotime(date('Y-m-d')); //Enter your first date
			$dt2 = strtotime(date('Y-m-d',strtotime($rowUserCurrentPackage->CreatedAt))); //Enter your second date
			$daysLeft =  $rowUserCurrentPackage->Days - abs(($dt1 - $dt2) / (60 * 60 * 24));
			
			//$daysLeft = 0;
		}
		
		$limit = 10;
		if($daysLeft <= 0){
			$limit = $rowSettings->DefaultServicesAdd;
		}
		$queryConcat = '';
		if(isset($_GET['ct_id'])){
			
			$catID = str_replace('|','&',$catID);
			
			$rowCat = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_category WHERE Category = '".str_replace('-',' ',$catID)."' ");
			if(isset($rowCat->CategoryId)){
				$queryConcat = ' AND B.CategoryId = ' . str_replace('-',' ',$rowCat->CategoryId);
			}	
		}
		if(isset($_GET['b_id'])){
			$rowBrand = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_category_brands WHERE BrandName = '".str_replace('-',' ',$brandID)."' ");
			if(isset($rowBrand->BrandId)){
				$queryConcat = ' AND B.BrandId = ' . str_replace('-',' ',$rowBrand->BrandId);
			}
		}
		$rsDataStoreServices = $objDBCD14->query("SELECT (SELECT count(*) FROM `tbl_gf_custom_store_fields` as PF WHERE `PF`.`StoreServiceId` = A.Id) AS `FieldsCount`,S.Id as 'ServiceStatusId' , S.ServiceStatus, A.* FROM tbl_gf_store_services A, tbl_gf_store_services_cat B , tbl_gf_store_services_status S WHERE A.Id = B.StoreServiceId AND A.Status = S.Id AND A.CustId = '$customerId' $queryConcat AND IsDisabled = 0 AND Status = 2 AND A.Price > 0  GROUP BY  A.Id ORDER BY A.SortOrder ASC LIMIT " . $limit);
		$countStoreTotalServices = $objDBCD14->numRows($rsDataStoreServices);
		
		
		$rsDataStoreServicesAll = $objDBCD14->query("SELECT S.Id as 'ServiceStatusId' , S.ServiceStatus, A.* FROM tbl_gf_store_services A, tbl_gf_store_services_cat B , tbl_gf_store_services_status S WHERE A.Id = B.StoreServiceId AND A.Status = S.Id AND A.CustId = '$customerId' $queryConcat AND IsDisabled = 0 AND Status = 2 GROUP BY  A.Id ORDER BY A.Id ");
		$countStoreTotalServicesAll = $objDBCD14->numRows($rsDataStoreServicesAll);
		
		
				
		$rsReviews = $objDBCD14->query("select *
		from(
		SELECT cr.Id, cr.Name, cr.Rate, cr.Comments, cr.CreatedAt FROM `tbl_gf_customer_reviews` as cr JOIN tbl_gf_order_payments as op on cr.InvoiceId = op.OrderPaymentId WHERE op.CustomerId = '".$storeId."' AND OrderId = 0 AND Type = 0
		UNION ALL
		SELECT cr.Id, cr.Name, cr.Rate, cr.Comments, cr.CreatedAt FROM tbl_gf_store_orders so 
		LEFT JOIN tbl_gf_customer_reviews cr on cr.OrderId = so.Id 
		WHERE so.StoreId = '".$storeId."' AND OrderId > 0 AND Type = 2) a ORDER BY a.Id DESC LIMIT 15");
		$countReviews = $objDBCD14->numRows($rsReviews);	 
			 
		$rsAvg = $objDBCD14->queryUniqueObject('
		select *
		from(SELECT AVG(Rate) as "Average" FROM `tbl_gf_customer_reviews` as cr JOIN tbl_gf_order_payments as op on cr.InvoiceId = op.OrderPaymentId WHERE (op.CustomerId = "'.$storeId.'" || op.RecieverId = "'.$storeId.'") AND OrderId = 0 AND Type = 0
		UNION ALL
		SELECT AVG(Rate) as "Average" FROM tbl_gf_store_orders so 
		LEFT JOIN tbl_gf_customer_reviews cr on cr.OrderId = so.Id 
		WHERE so.StoreId = "'.$storeId.'" AND OrderId > 0 AND Type = 2) a ');
		
		$average = ($rsAvg->Average ? $rsAvg->Average : '0');


		
	}
	else{
		$url = getBaseUrl();
		echo "<script>window.location = '" . $url . "'</script>";
	}
	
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
	if(basename($_SERVER['PHP_SELF']) == 'shop-login.php' || basename($_SERVER['PHP_SELF']) == 'shop-forgotpassword.php'){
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
    <link rel="stylesheet" href="<?php echo @$BASE_URL.'template1/newTheme/shop_assets/'; ?>css/style.css">
	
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
	<link rel="stylesheet" href="<?php echo @$BASE_URL.'template1/newTheme/shop_assets/'; ?>css/style_web.css?v=1.9">
    <style type="text/css">
		#loadMore a {
			background: #1d4293;
			border-radius: 3px;
			color: white;
			display: inline-block;
			padding: 5px 30px;
			transition: all 0.25s ease-out;
			-webkit-font-smoothing: antialiased;
		}
		#loadMore a:hover {
			background-color: #021737;
		}
		div#loadMore {
			text-align: center;
			margin-top: 14px;
		}
		.bgChange{
			background-color: #cccccc;
		}
		.disableItem{
			border: 1px solid #1d429373;
			background-color: #cccccc63;
			color: #1d4293;
			pointer-events: none;
			margin-bottom: 7px;
			margin-top: 5px;
		}
		.iTRDZL .add-item{
			margin-right: -3px;
		}

        ul.equal-width {
         display: flex;
         padding: 0;
         margin: 0;
         list-style: none;
         gap: 5px;
         width: 100%;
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
          .logo {
                width: 155px;
                padding: 8px 0px;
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
<?  } ?>	
	<script>
		var isRedirect = 0;
		var isDisable = '<? echo $isDisableMerchantStore; ?>';
		var storeUrl = '<? echo str_replace('/storecheckout','',$planURL); ?>';
		var daysLeft = '<? echo $daysLeft; ?>';
		var get_store_product = '<?php echo @$BASE_URL; ?>include/ajax/modules/get_store_product_filters.php';
	</script>
	
	
	<?php 
		$rowAna = $objDBCD14->queryUniqueObject('SELECT * FROM tbl_gf_analytics WHERE Id = 1');
		if($rowAna->DisableCode == 0){
			echo $rowAna->Code;
		}
	?>
</head>
<header>
    <!--first menu start-->
    <div class="bg-green shadow">
        <div class="container-fluid container-fluid-custom">
            <div class="row align-items-center">
                <div class="col-md-2 mr-auto col-6 pl-0">
                    <a href="<? echo str_replace('/storecheckout','',$planURL);?>">
                        <img src="<?php echo @$BASE_URL.$LOGO_PATH; ?>" alt="" class="logo">
                    </a>
                </div>
                <div class="col-lg-7 col-md-9 pl-lg-0 pr-lg-0 d-md-inline-block d-none">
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
									
								$rsHomeCatProds = getMenuCategories($objDBCD14,$_SESSION['GSM_FUS_ECustomerId']);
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
                    <!-- <ul class="pl-0 ml-0 shipping">
                        <li class="d-lg-flex d-none">
                            <img src="<?php echo @$BASE_URL.'template1/newTheme/shop_assets/'; ?>images/truck.png"
                                height="30" alt="">
                            <span>Free<br /> Shipping </span>
                        </li>
                        <li>
                            <img src="<?php echo @$BASE_URL.'template1/newTheme/shop_assets/'; ?>images/support.png"
                                alt="">
                            <span>
                                <a href="#" title="What's app"><? echo $rowSettings->Phone; ?></a> 
								<? if(trim($EDIT_TXT) != '') echo str_replace('ANCHORLINK', '<a class="editLink editLinkPhoneNo" href="'.$BASE_URL.$BACKEND_FOLDER.'settings.php?frmId=57&fTypeId=13" target="blank"><i class="fa fa-edit"></i></a>', $EDIT_TXT); ?>
								
                            </span>
                        </li>
                    </ul> -->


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
                            <?php }
                            
                            $totalItems = isset($_SESSION["CART_PRODUCTS_STORE".$storeId]) ? count($_SESSION["CART_PRODUCTS_STORE".$storeId]) : array();
                            ?>
                            <li class=" pl-lg-4 ml-2 pl-3 mt-2">
                                <a class="d-md-inline d-none <? echo ($totalItems < 1 ? 'noStoreItemsInCart' : 'checkoutProcessStore'); ?>" href="javascript:void(0)">
                                    <div class="position-relative">
                                        <i class="fas fa-shopping-cart text-white font-30"></i>
                                        <span class="cart_add vincent_cart_item_counter">
                                            <? echo isset($_SESSION["CART_PRODUCTS_STORE".$storeId]) ? count($_SESSION["CART_PRODUCTS_STORE".$storeId]) : '0'; ?>
                                        </span>
                                    </div>
                                </a>
                            </li>
                        </ul>
                    </div>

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
        <div class="container-fluid container-fluid-custom">
            <nav class="navbar navbar-expand-xl navbar-light px-0">
                <!-- <ul class="header_nav  pl-0 d-flex mb-0">
                    <li class="listing_drop dropdown  d-flex align-items-center pr-xl-0 pr-5">
                        
                        <div class="pl-2 listing_dropdown">
                            <span class="text-white">
								<a href="<? echo str_replace('/storecheckout','',$planURL);?>">
								   <div class="rest-logo-bg mr-4 mr-m-2">
								   <img style="width:40px; border: 1px solid #fec739;" src="<?php echo @$BASE_URL.'img/um.png';  ?>" alt="Mr. <? echo $storeName;  ?>">
									<h4 style="color: #fff; display: inline-block; font-size: 19px; margin-left: 3px;" class="f-24 f-m-15 media-heading f-400 mb-0 storeName">Mr. <? echo $storeName;  ?><br></h4>
								   </div>
								</a>
							</span>
                        </div>
                    </li>
                </ul> -->
                <?php 

                if(isset($_SESSION['storeId'])){
                    $storeId = $_SESSION['storeId'];
                }
                $totalItems = isset($_SESSION["CART_PRODUCTS_STORE".$storeId]) ? count($_SESSION["CART_PRODUCTS_STORE".$storeId]) : array();
                ?>
                <div class="ml-auto">
                    <a class="cart-button d-md-none d-flex float-left" href="#">
                        <div class="position-relative">
                            <i class="fas fa-shopping-cart text-white font-15"></i>
                            <span class="cart_add vincent_cart_item_counter  <? echo ($totalItems < 1 ? 'noStoreItemsInCart' : 'checkoutProcessStore'); ?>" href="javascript:void(0)">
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
                    </ul>
                </div>
                <button class="navbar-toggler border-light ml-md-4 ml-3" type="button" data-toggle="collapse"
                    data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                    aria-label="Toggle navigation">
                    <span class="fas fa-bars text-light"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- <ul class="navbar-nav pt-lg-0 pt-3"> 
                        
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
						
						<? //echo $strHeaderLnks; ?>
						
                        
                    </ul> -->

                    <ul class="header_nav  pl-0 d-flex mb-0 equal-width">
                        <?php 
                            $rsHomeCatProds = getMenuCategoriesWithBrands($objDBCD14);															
                            while($row = $objDBCD14->fetchNextObject($rsHomeCatProds)){ 
                                
                                $rsCats1 = $count = '';
                                $rsCats1 = $objDBCD14->query("SELECT * FROM tbl_gf_category_brands WHERE CatId = " . $row->CategoryId . " ORDER BY BrandName ASC");
                                $count = $objDBCD14->numRows($rsCats1);

                                $link = '?ct_id='.str_replace(' ','-',$row->Category);
                            ?>

                            <li class="nav-item">    
                                <a class="nav-link <? echo $catId == $row->CategoryId ? 'active' : ''?>" href="<?php echo $link; ?>"> <? echo $row->Category; ?> </a>
                            </li>

                    <? } ?>
                </ul>
                
                </div>
                <!-- <div class="form-inline cart d-xl-block d-none">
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
                        <?php }
						
						$totalItems = isset($_SESSION["CART_PRODUCTS_STORE".$storeId]) ? count($_SESSION["CART_PRODUCTS_STORE".$storeId]) : array();
						?>
                        <li class=" pl-lg-4 ml-2 pl-3 mt-2">
                            <a class="d-md-inline d-none <? echo ($totalItems < 1 ? 'noStoreItemsInCart' : 'checkoutProcessStore'); ?>" href="javascript:void(0)">
                                <div class="position-relative">
                                    <i class="fas fa-shopping-cart text-white font-30"></i>
                                    <span class="cart_add vincent_cart_item_counter">
                                        <? echo isset($_SESSION["CART_PRODUCTS_STORE".$storeId]) ? count($_SESSION["CART_PRODUCTS_STORE".$storeId]) : '0'; ?>
                                    </span>
                                </div>
                            </a>
                        </li>
                    </ul>
                </div> -->
            </nav>
        </div>
    </div>
</header>
<!--sidebar ends here-->
<body class="">
<script>
	//$("body").addClass("loading");
</script>
    
<div id="snackbar">
	<p id="ajxMsg"></p>
</div>

<div class="ring d-none">Loading
  <span></span>
</div>
