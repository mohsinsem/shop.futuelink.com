<?
	error_reporting(0);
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
   
   $rwCust = $objDBCD14->queryUniqueObject("SELECT StoreConcatLink,FirstName,LastName,UserLoginSession , Balance , AllowWithDraw , AllowWithDrawUsd, AllowTrading, AllowBackend, CustomerId , CONCAT(FirstName, ' ', LastName) AS Name, AllowPayFromUrl, MerchantAccount, ProofIdentFile,ProofAddFile,IsManualFiles,IsDisableMerchantStore FROM tbl_gf_customers WHERE CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."'");
   $balance = '';
   
   $storeName = $rwCust->StoreConcatLink;
   $isDisableMerchantStore = $rwCust->IsDisableMerchantStore;
   $fullNameLink = $rwCust->StoreConcatLink;
   $fullNameLink = str_replace(' ','-',strtolower($fullNameLink));
   if($rwCust->Balance != '')
   {
   	$ARR_KEYS = getDataEncKeys($objDBCD14);
   	$balance = '<b>$'.roundMe(decryptFormData($rwCust->Balance, $ARR_KEYS[0], $ARR_KEYS[1])).'</b>';
   }
   $current_file_name = basename($_SERVER['PHP_SELF']);
   
   $rsTckts = $objDBCD14->query("SELECT Count(TicketId) as 'unSeenCount', ReadByClient, IsNotification, TicketNo, TicketId, Name, F.UserName, CONCAT(F.FirstName, ' ', F.LastName) AS ClientName, A.StatusId, Message, Subject, DtTm, A.IP, TcktStatus, ByAdmin FROM tbl_gf_tckt_status B, tbl_gf_tickets A LEFT JOIN tbl_gf_customers F ON (A.UserId = F.CustomerId) WHERE A.StatusId = B.TcktStatusId AND A.UserId = '".$_SESSION['GSM_FUS_ECustomerId']."' AND ReadByClient = 0  AND Aid = 1 GROUP BY TicketNo ORDER BY TicketId DESC LIMIT 8");
   $totalReplies = $objDBCD14->numRows($rsTckts);
   
   $rsTcktsTotal = $objDBCD14->queryUniqueObject("SELECT Count(TicketId) as 'totalUnSeen', Name, F.UserName, CONCAT(F.FirstName, ' ', F.LastName) AS ClientName, A.StatusId, Message, DtTm, A.IP, TcktStatus, ByAdmin FROM tbl_gf_tckt_status B, tbl_gf_tickets A LEFT JOIN tbl_gf_customers F ON (A.UserId = F.CustomerId) WHERE A.StatusId = B.TcktStatusId AND A.UserId = '".$_SESSION['GSM_FUS_ECustomerId']."' AND A.ReadByClient = 0  AND Aid = 1 ORDER BY TicketId");
   $status = $objDBCD14->query("SELECT * FROM tbl_gf_payment_status");
   
   $verified = 0;
   //Check if files submited
   
   $rsUnReadMsgsTotal = $objDBCD14->queryUniqueObject("SELECT  Count(DISTINCT(order_id)) as 'totalUnRead'  FROM `tbl_gf_messages` WHERE incoming_msg_id = '".$_SESSION['GSM_FUS_ECustomerId']."' AND is_read_inc = 0 ORDER BY msg_id DESC");
    
   //$rsUnReadMsgsList = $objDBCD14->query("SELECT * FROM `tbl_gf_messages` WHERE incoming_msg_id = '".$_SESSION['GSM_FUS_ECustomerId']."' AND is_read_inc = 0 GROUP BY order_id ORDER BY msg_id DESC");
    
   $rsUnReadMsgsList = $objDBCD14->query("SELECT * FROM tbl_gf_messages WHERE msg_id IN ( SELECT MAX(msg_id) FROM tbl_gf_messages  WHERE incoming_msg_id = '".$_SESSION['GSM_FUS_ECustomerId']."' AND is_read_inc = 0 GROUP BY order_id ) ORDER BY msg_id DESC ;");
   $totalUnReadMsgs = $objDBCD14->numRows($rsUnReadMsgsList);
   
   if($rwCust->ProofIdentFile == '' || $rwCust->ProofAddFile == ''){
   	
   	// check if admin Manually allow
   	if($rwCust->IsManualFiles == 1){
   		$verified = 1;
   	}
   }
   else if($rwCust->ProofIdentFile != '' || $rwCust->ProofAddFile != ''){
   	$verified = 2;
   	// check if admin Manually allow
   	if($rwCust->IsManualFiles == 1){
   		$verified = 1;
   	}
   }
   
   // Check if user IP is blocked then redirect to home pageSubmenu
   
   $checkIp = ipBlocked($objDBCD14);
   $email = isset($_SESSION['EUserName']) ? $_SESSION['EUserName'] : '';
   
   if($checkIp == true || checkFraudEmail($email,$objDBCD14) != 1){	

	unset($_SESSION['UserLoginSession']);   
	unset($_SESSION['GSM_FUS_ECustomerId']);
	unset($_SESSION['EFName']);
	unset($_SESSION['ELName']);	
	unset($_SESSION['EUserName']);
	unset($_SESSION['EUserPriceGroupId']);
	unset($_SESSION['EUserPhone']);
	unset($_SESSION['EUserAddr']);
	unset($_SESSION['EUserState']);
	unset($_SESSION['EUserCity']);
	unset($_SESSION['EUserZip']);

	// This is for Admin
	unset($_SESSION['LANGUAGE_BE']);
	unset($_SESSION['PMNT_WB_BckId']);
	unset($_SESSION['AdminName']);
	unset($_SESSION['AdminUserName']);	
	unset($_SESSION['AdminLoginId']);
	unset($_SESSION['AdminLogo']);
	unset($_SESSION['AdminRoleId']);
	unset($_SESSION['gsmfsnAdmn_CSRFToken']);
	unset($_SESSION['LOCAL_LANGUAGE']);
	unset($_SESSION['LOCAL_LANG_NAME']);
	unset($_SESSION['IsAdmin']);
	
	$errorMsg = '';
	if(checkFraudEmail($email,$objDBCD14) != 1){
		$errorMsg .= 'Auto logout due to this email ('.$email.') was found to be fraudulent & blocked.';
	}
	if($checkIp == true){
		$errorMsg .= 'Auto logout because you were found to be fraudulent & blocked.';
	}
	
	echo "<script>window.location = '".$BASE_URL."shop/login?errorMsg=".$errorMsg."'</script>";
   }
   if(isset($_SESSION['UserLoginSession']) && ($rwCust->UserLoginSession != $_SESSION['UserLoginSession'])){
		
		unset($_SESSION['UserLoginSession']);   
		unset($_SESSION['GSM_FUS_ECustomerId']);
		unset($_SESSION['EFName']);
		unset($_SESSION['ELName']);	
		unset($_SESSION['EUserName']);
		unset($_SESSION['EUserPriceGroupId']);
		unset($_SESSION['EUserPhone']);
		unset($_SESSION['EUserAddr']);
		unset($_SESSION['EUserState']);
		unset($_SESSION['EUserCity']);
		unset($_SESSION['EUserZip']);

		// This is for Admin
		unset($_SESSION['LANGUAGE_BE']);
		unset($_SESSION['PMNT_WB_BckId']);
		unset($_SESSION['AdminName']);
		unset($_SESSION['AdminUserName']);	
		unset($_SESSION['AdminLoginId']);
		unset($_SESSION['AdminLogo']);
		unset($_SESSION['AdminRoleId']);
		unset($_SESSION['gsmfsnAdmn_CSRFToken']);
		unset($_SESSION['LOCAL_LANGUAGE']);
		unset($_SESSION['LOCAL_LANG_NAME']);
		unset($_SESSION['IsAdmin']);
		$errorMsg .= 'Auto logout because you can only log in from 1 browser at a time.';
		echo "<script>window.location = '".$BASE_URL."shop/login?errorMsg=".$errorMsg."'</script>";
	}
   ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>
        <?php echo $SITE_TITLE; ?>
    </title>
    <meta name="keywords" content="<? echo $META_KW_CONTENTS != '' ? $META_KW_CONTENTS : $META_KW_CNTNTS; ?>" />
    <meta name="description"
        content="<? echo $META_DESC_CONTENTS != '' ? $META_DESC_CONTENTS : $META_DESC_CNTNTS; ?>" />
    <link rel="canonical" href="<? echo $CURRENT_PAGE;?>" />
    <link rel="shortcut icon" href="<?php echo @$BASE_URL.'template1/newTheme/images/favicon.png?v=1.4'; ?>"
        type="image/x-icon" />
    <link rel="canonical" href="<? echo $COMPLETE_URL;?>" />
    <!-- Mobile Metas -->
    <meta name="viewport" content="width=device-width, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <link href="<? echo $BASE_URL;?>template1/newTheme/vendor/jqvmap/css/jqvmap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<? echo $BASE_URL;?>template1/newTheme/vendor/chartist/css/chartist.min.css">
    <!-- Vectormap -->
    <link href="<? echo $BASE_URL;?>template1/newTheme/vendor/jqvmap/css/jqvmap.min.css" rel="stylesheet">
    <link href="<? echo $BASE_URL;?>template1/newTheme/vendor/bootstrap-select/dist/css/bootstrap-select.min.css"
        rel="stylesheet">
    <link href="<? echo $BASE_URL;?>template1/newTheme/css/style.css" rel="stylesheet">
    <link href="<? echo $BASE_URL;?>template1/newTheme/css/style_custom_client.css?v=1.6" rel="stylesheet">
    <link href="<? echo $BASE_URL;?>template1/newTheme/vendor/owl-carousel/owl.carousel.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="<? echo $BASE_URL;?>css_pr/jquery.fancybox.css?v=2.1.5"
        media="screen" />
    <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="<? echo $BASE_URL;?>template1/newTheme/vendor/select2/css/select2.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-notify/0.2.0/css/bootstrap-notify.css">
    <style>
    .nav-header .brand-title {
        max-width: -webkit-fill-available !important;
    }
    .header-right .header-profile>a.nav-link .header-info {
        padding-right: 8px;
    }
    .header-right .header-profile img {
        width: 20px !important;
        height: 20px !important;
    }
    .header-profile>.dropdown-menu {
        top: 71% !important;
    }
	.blink_me {
	  animation: blinker 1s linear infinite;
	}
	.blink_me2 {
	  animation: blinker 3s linear infinite;
	}
    .header-right .notification_dropdown .nav-link{
        padding-right: 0;
        padding-left: 0;
    }
    .weather-detail a{
        background: transparent !important;
        color: #1EAAE7;
        border: none;
    }
    .weather-detail a:hover{
        background: #1EAAE7 !important;
    }
    .weather-detail .checkAdminLogin {
        background: transparent !important;
        color: #a938d0;
        border: none;
    }
    .weather-detail .checkAdminLogin i{
        color: #a938d0;
    }
    .weather-detail .checkAdminLogin:hover{
        background: #a938d0 !important;
        color: #fff;
    }
    .weather-detail .checkAdminLogin:hover i{
        color: #fff;
    }

	@keyframes blinker {
	  50% {
		opacity: 0;
	  }
	}
	
	[data-header-position="fixed"] .content-body {
		padding-top: 4.5rem;
	}
    </style>
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script>
    $(document).ready(function() {
        $(".sidebarCollapse").on("click", function() {
            $("#sidebar").toggleClass("active", 400);
            $(".collapse").removeClass("show");
            $(".content-body").toggleClass("active1");
            $(".header").toggleClass("active2");
        });
        if($(window).innerWidth() <= 769) {
            $("#sidebar").addClass("active", 300);
            $(".content-body").addClass("active1");
            $(".header").addClass("active2");
        } else {
            $("#sidebar").removeClass("active");
            $(".content-body").removeClass("active1");
            $(".header").removeClass("active2");
        }
        $("#sidebar.active .list-unstyled.components i").click(function(){
            $("#sidebar").removeClass("active"); 
        });
    });
    </script>
	
	<!-- Pusher -->
	<script src="https://js.pusher.com/4.0/pusher.min.js"></script>
	<!-- Bootstrap Notify - Optional -->
	
</head>
<body>
    <!--*******************
         Preloader start
         ********************-->
    <div id="preloader">
        <div class="sk-three-bounce">
            <div class="sk-child sk-bounce1"></div>
            <div class="sk-child sk-bounce2"></div>
            <div class="sk-child sk-bounce3"></div>
        </div>
    </div>
    <? 
         $rowUser = $objDBCD14->queryUniqueObject("SELECT CustomerId,GoogleAuth, GAuthSecret,AllowTrading,MerchantAccount,IsReqMerchant,Phone FROM tbl_gf_customers WHERE CustomerId = " . $_SESSION['GSM_FUS_ECustomerId']);
         
		 $isMerchant = $rowUser->MerchantAccount;
		 $isReqMerchant = $rowUser->IsReqMerchant;
         $googleAuth = 1;
         if($rowUser->GoogleAuth == 0 && strlen($rowUser->GAuthSecret) < 1){
         	$googleAuth = 0;
         }
         $firstLetterCheck = substr($rowUser->Phone, 0, 1);
		 
		 $showMobPopup = 0;
		 if ($firstLetterCheck != '+') {	
			$showMobPopup = 1;
		 }
		 
         ?>
    <!--*******************
         Preloader end
         ********************-->
    <!--**********************************
         Main wrapper start
         ***********************************-->
    <div id="main-wrapper">
        <!--**********************************
         Nav header start
         ***********************************-->
        <!--**********************************
         Nav header end
         ***********************************-->
        <!--**********************************
         Header start
         ***********************************-->
        <div class="header">
            <? if($googleAuth != 1){ ?>
					<!--
					<div class="col-md-12 securityMsg">Two-Factor Authentication security app that can protect your accounts. 
						<a class="text-center" style=" padding: 3px 10px !important; margin: 2px 0px; color: #1EAAE7;" href="<? //echo $BASE_URL;?>loginsecurity.php">Click here</a> 
					</div>
					-->
            <? } ?>
			
			 
											 
            <div class="header-content">
                <nav class="navbar navbar-expand">
                    <div class="collapse navbar-collapse justify-content-between">
                        <div class="header-left mt-2" style="align-items: baseline !important;">
                            <button type="button" id="sidebarCollapse" class="btn btn-primary sidebarCollapse">
                                <i class="fas fa-align-left"></i>
                            </button>
							
                        </div>
                        <ul class="navbar-nav header-right">
                            <li class="nav-item">
                                <div class="d-flex weather-detail"> 
									<?
										$shopLink = '';
										if(isset ($_SESSION['GSM_FUS_ECustomerId']) && $_SESSION['GSM_FUS_ECustomerId'] != '' && $isMerchant == 1 && $isDisableMerchantStore == 0 && $storeName != ''){
											echo '<a href="'.@$BASE_URL.'web/'.$fullNameLink.'" target="_blank" class="btn btn-primary" style="top: 2px; margin-right: 10px;"><i class="fas fa-store" style="font-size: 20px;"></i> Store</a>';
										}
										if(isset ($_SESSION['GSM_FUS_ECustomerId']) && $_SESSION['GSM_FUS_ECustomerId'] != '') { 
											if($rwCust->AllowBackend == 1){
												echo '<a href="javascript:void(0)" class="btn btn-primary checkAdminLogin" style="top: 2px;"><i class="fas fa-user-tie user_icon" style="font-size: 20px; margin-right:0;"></i>  Admin</a>';
											}
										}
									?>
                                </div>
                            </li>
                            <li class="nav-item">
                                <div class="d-flex weather-detail"> <span>
                                        <? echo $balance != '' ? ''.$balance : '$0';?>
                                    </span>
                                </div>
                            </li>
                            <li class="nav-item dropdown notification_dropdown">
                                <? if(isset($_SESSION["CART_PRODUCTS"])){ ?>
                                <a href="<?php echo @$BASE_URL; ?>shop/cart">
                                    <img class=""
                                        src="<?php echo @$BASE_URL; ?>/template1/newTheme/images/icon_cart.png"
                                        style=" width: 20px; ">
                                    <span class="badge light text-white bg-primary rounded-circle"
                                        style=" top: -10px; position: relative; left: -5px; height: 19px; width: 18px; /* line-height: 18px; */ text-align: center; padding: 0px; ">
                                        <? echo count($_SESSION["CART_PRODUCTS"]); ?>
                                    </span>
                                </a>
                                <? } ?>
								
								
                                <a class="nav-link  ai-icon" href="javascript:void(0)" role="button"
                                    data-toggle="dropdown">
                                    <svg width="28" height="28" viewBox="0 0 28 28" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                            d="M12.6001 4.3008V1.4C12.6001 0.627199 13.2273 0 14.0001 0C14.7715 0 15.4001 0.627199 15.4001 1.4V4.3008C17.4805 4.6004 19.4251 5.56639 20.9287 7.06999C22.7669 8.90819 23.8001 11.4016 23.8001 14V19.2696L24.9327 21.5348C25.4745 22.6198 25.4171 23.9078 24.7787 24.9396C24.1417 25.9714 23.0147 26.6 21.8023 26.6H15.4001C15.4001 27.3728 14.7715 28 14.0001 28C13.2273 28 12.6001 27.3728 12.6001 26.6H6.19791C4.98411 26.6 3.85714 25.9714 3.22014 24.9396C2.58174 23.9078 2.52433 22.6198 3.06753 21.5348L4.20011 19.2696V14C4.20011 11.4016 5.23194 8.90819 7.07013 7.06999C8.57513 5.56639 10.5183 4.6004 12.6001 4.3008ZM14.0001 6.99998C12.1423 6.99998 10.3629 7.73779 9.04973 9.05099C7.73653 10.3628 7.00011 12.1436 7.00011 14V19.6C7.00011 19.817 6.94833 20.0312 6.85173 20.2258C6.85173 20.2258 6.22871 21.4718 5.57072 22.7864C5.46292 23.0034 5.47412 23.2624 5.60152 23.4682C5.72892 23.674 5.95431 23.8 6.19791 23.8H21.8023C22.0445 23.8 22.2699 23.674 22.3973 23.4682C22.5247 23.2624 22.5359 23.0034 22.4281 22.7864C21.7701 21.4718 21.1471 20.2258 21.1471 20.2258C21.0505 20.0312 21.0001 19.817 21.0001 19.6V14C21.0001 12.1436 20.2623 10.3628 18.9491 9.05099C17.6359 7.73779 15.8565 6.99998 14.0001 6.99998Z"
                                            fill="#3E4954" />
                                    </svg>
                                    <span
                                        style=" top: -10px; position: relative; left: -5px; height: 20px; width: 21px; text-align: center; padding: 0px; "
                                        class="badge light text-white bg-danger rounded-circle countNotification">
                                        <? echo $rsTcktsTotal->totalUnSeen; ?>
                                    </span>
                                </a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <div id="DZ_W_Notification1"
                                        class="widget-media dz-scroll p-3 height380 <? echo 'heightZeroNot'.$totalReplies; ?>">
                                        <? if($totalReplies > 0){ ?>
                                        <a class="clear_all" href="<? echo $BASE_URL.'notifications.php'; ?>">Clear All
                                            <i class="ti-arrow-right"></i></a>
                                        <? }else{ ?>
                                        <a class="clear_all" href="<? echo $BASE_URL.'notifications.php'; ?>">All
                                            Notifications <i class="ti-arrow-right"></i></a>
                                        <? } ?>
                                        <ul class="timeline">
                                            <? 
                                    if($totalReplies > 0){
                                    	while($row = $objDBCD14->fetchNextObject($rsTckts)){ 
                                    	$dtTm = explode(' ', $row->DtTm); ?>
                                            <li id="notificationId<? echo $row->TicketId; ?>">
                                                <div class="timeline-panel">
                                                    <div class="media mr-2">
                                                        <img alt="image"
                                                            src="<? echo $BASE_URL; ?>template1/newTheme/images/favicon.png?v=1.4">
                                                    </div>
                                                    <?php
													if($row->IsNotification == 1){ ?>
                                                    <a href="javascript:void(0);" class="showSlider"
                                                        data-id="<? echo $row->TicketId; ?>">
                                                        <div class="media-body">
                                                            <h6 class="mb-1 descText">
                                                                <? echo strip_tags($row->Message); ?>
                                                            </h6>
                                                            <small class="d-block">
                                                                <? echo date('d M Y, h:i a', strtotime($row->DtTm)); ?>
                                                            </small>
                                                        </div>
                                                    </a>
                                                    <? }else{ ?>
                                                    <a href="/ticketdtls.php?id=<? echo $row->TicketId; ?>">
                                                        <div class="media-body">
                                                            <h6 class="mb-1">
                                                                <? echo strip_tags($row->Message); ?>
                                                            </h6>
                                                            <small class="d-block">
                                                                <? echo date('d M Y, h:i a', strtotime($row->DtTm)); ?>
                                                            </small>
                                                        </div>
                                                    </a>
                                                    <?php } ?>
                                                </div>
                                            </li>
                                            <?php } } ?>
                                        </ul>
                                    </div>
                                    <? if($totalReplies > 0){ ?>
                                    <a class="all-notification" href="<? echo $BASE_URL.'notifications.php'; ?>">See all
                                        notifications <i class="ti-arrow-right"></i></a>
                                    <? }else{ ?>
                                    <a class="all-notification" href="javascript:void(0)">No new notifications </a>
                                    <? }?>
                                </div>
                            </li>
                            <li class="nav-item dropdown notification_dropdown">
                                
                                <a class="nav-link  ai-icon" href="javascript:void(0)" role="button"
                                    data-toggle="dropdown">
                                    <img width="21" alt="image" src="<? echo $BASE_URL; ?>template1/img/msgs.jpg">
                                    <span
                                        style=" top: -10px; position: relative; left: -5px; height: 20px; width: 21px; text-align: center; padding: 0px; "
                                        class="badge light text-white bg-danger rounded-circle countNotification">
                                        <? echo ($rsUnReadMsgsTotal->totalUnRead ? $rsUnReadMsgsTotal->totalUnRead : 0); ?>
                                    </span>
                                </a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <div id="DZ_W_Notification1"
                                        class="widget-media dz-scroll p-3 height380 <? echo 'heightZeroNot'.$totalReplies; ?>">
                                        
										<ul class="timeline">
											 <? 
												if($rsUnReadMsgsTotal->totalUnRead > 0){
													while($row = $objDBCD14->fetchNextObject($rsUnReadMsgsList)){ 
														//$dtTm = date('Y-m-d h i a',strtotime($row->created_at)); ?>
                                            <li id="msgId<? echo $row->msg_id ; ?>">
                                                <div class="timeline-panel">
                                                    <div class="media mr-2">
                                                        <img alt="image"
                                                            src="<? echo $BASE_URL; ?>template1/newTheme/images/favicon.png?v=1.4">
                                                    </div>
   <a href="javascript:void(0);" class="checkWhoPlaceOrder" data-id="<? echo $row->msg_id; ?>" data-order="<? echo $row->order_id; ?>" data-type="<? echo $row->type; ?>">
                                                        <div class="media-body">
															<small class="d-block" style="margin-bottom: 4px;">
                                                               Order# <strong><? echo $row->order_id; ?></strong>
                                                            </small>
                                                            <h6 class="mb-1 descText">
                                                                <? echo strip_tags($row->msg); ?>
                                                            </h6>
                                                            <small class="d-block">
                                                                <? echo date('d M Y, h:i a', strtotime($row->created_at)); ?>
                                                            </small>
                                                        </div>
                                                    </a>
                                                </div>
                                            </li>
                                            <?php } } ?>
                                        </ul>
                                    </div>
                                    <? if($rsUnReadMsgsTotal->totalUnRead <= 0){ ?>
                                    <a class="all-notification" href="javascript:void(0)">No new messages </a>
                                    <? }?>
                                </div>
                            </li>
                            <li class="nav-item dropdown notification_dropdown" style="display: none;">
                                <a class="nav-link bell bell-link" href="javascript:void(0)">
                                    <svg width="28" height="28" viewBox="0 0 28 28" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                            d="M25.6666 8.16666C25.6666 5.5895 23.5771 3.5 21 3.5C17.1161 3.5 10.8838 3.5 6.99998 3.5C4.42281 3.5 2.33331 5.5895 2.33331 8.16666V23.3333C2.33331 23.8058 2.61798 24.2305 3.05315 24.4113C3.48948 24.5922 3.99115 24.4918 4.32481 24.1582C4.32481 24.1582 6.59281 21.8902 7.96714 20.517C8.40464 20.0795 8.99733 19.8333 9.61683 19.8333H21C23.5771 19.8333 25.6666 17.7438 25.6666 15.1667V8.16666ZM23.3333 8.16666C23.3333 6.87866 22.2891 5.83333 21 5.83333C17.1161 5.83333 10.8838 5.83333 6.99998 5.83333C5.71198 5.83333 4.66665 6.87866 4.66665 8.16666V20.517L6.31631 18.8673C7.19132 17.9923 8.37899 17.5 9.61683 17.5H21C22.2891 17.5 23.3333 16.4558 23.3333 15.1667V8.16666ZM8.16665 15.1667H17.5C18.144 15.1667 18.6666 14.644 18.6666 14C18.6666 13.356 18.144 12.8333 17.5 12.8333H8.16665C7.52265 12.8333 6.99998 13.356 6.99998 14C6.99998 14.644 7.52265 15.1667 8.16665 15.1667ZM8.16665 10.5H19.8333C20.4773 10.5 21 9.97733 21 9.33333C21 8.68933 20.4773 8.16666 19.8333 8.16666H8.16665C7.52265 8.16666 6.99998 8.68933 6.99998 9.33333C6.99998 9.97733 7.52265 10.5 8.16665 10.5Z"
                                            fill="#3E4954" />
                                    </svg>
                                    <span class="badge light text-white bg-primary rounded-circle">5</span>
                                </a>
                            </li>
                            <li class="nav-item dropdown header-profile">
                                <a class="nav-link" href="javascript:void(0)" role="button" data-toggle="dropdown">
                                    <div class="header-info">
                                        <? 
                                 if(isset ($_SESSION['GSM_FUS_ECustomerId']) && $_SESSION['GSM_FUS_ECustomerId'] != '') { 
								 ?>
                                        <span class="text-black"><strong>
                                                <? 
												
												$words = explode(" ", $_SESSION['EFName']);
												$acronym = "";

												foreach ($words as $w) {
												  $acronym .= $w[0];
												}

												echo ucwords($_SESSION['EFName']); ?>
                                            </strong></span>
                                       
                                        <? } ?>
                                    </div>
                                    <img src="https://cdn-icons-png.flaticon.com/128/32/32195.png" width="10" alt="" />
                                </a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a href="javascript:void(0)" class="dropdown-item ai-icon">
								 
								  <p class="fs-14 mb-2 text-center">
									<? echo ($isMerchant == 1 ? 'Merchant' : 'Customer'); ?>
								</p>
								
								 <? 
									
								  if($isMerchant == 1){
									  if($verified == 0){
										echo '<span class="alert-danger" style="text-align: center; width: 100%; display: block;" >Account Not Verified</span>';
									  }
									  else if($verified == 1){
										echo '<span class="alert-success" style="text-align: center; width: 100%; display: block;">Account Verified</span>';
									  }
									  else{
										echo '<span class="alert-warning" style="text-align: center; width: 100%; display: block;">Account Pending</span>';
									  }
								  }
								  else{
									  if($isReqMerchant == 1){
										  echo '<a href="javascript:void(0)" class="alert-warning" style="text-align: center; width: 100%; display: block;">Approval in process</a>';
									  }
									  else if($isReqMerchant == 2){
										  echo '<a href="javascript:void(0)" class="alert-danger" style="text-align: center; width: 100%; display: block;">Request Rejected</a>';
									  }
									  else{
										  echo '<a href="javascript:void(0)" class="alert-primary applyForSales" data-id="1" style="text-align: center; width: 100%; display: block;">Apply for sales</a>';
									  }
									   
								  }
                              ?>
                           </a>
                                    <a href="<? echo $BASE_URL.'shop/account'; ?>" class="dropdown-item ai-icon">
                                        <svg id="icon-user1" xmlns="http://www.w3.org/2000/svg" class="text-primary"
                                            width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                            <circle cx="12" cy="7" r="4"></circle>
                                        </svg>
                                        <span class="ml-2">Profile </span>
                                    </a>
                                    <a href="<? echo $BASE_URL.'shop/invoices'; ?>" class="dropdown-item ai-icon">
                                        <svg id="icon-inbox" xmlns="http://www.w3.org/2000/svg" class="text-success"
                                            width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path
                                                d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z">
                                            </path>
                                            <polyline points="22,6 12,13 2,6"></polyline>
                                        </svg>
                                        <span class="ml-2">My Invoices</span>
                                    </a>
                                    <a href="<? echo $BASE_URL.'shop/history'; ?>" class="dropdown-item ai-icon">
                                        <svg id="icon-inbox" xmlns="http://www.w3.org/2000/svg" class="text-primary"
                                            width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path
                                                d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z">
                                            </path>
                                            <polyline points="22,6 12,13 2,6"></polyline>
                                        </svg>
                                        <span class="ml-2">Order History </span>
                                    </a>
                                    <a href="<? echo $BASE_URL.'loginsecurity.php'; ?>" class="dropdown-item ai-icon">
                                        <svg id="icon-user1" xmlns="http://www.w3.org/2000/svg" class="text-success"
                                            width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                            <circle cx="12" cy="7" r="4"></circle>
                                        </svg>
                                        <span class="ml-2">Login Security
											
											 <? if($googleAuth != 1){ ?>
												<span style=" top: -10px; position: relative; left: -5px; height: 20px; width: 21px; text-align: center; padding: 0px; " class="badge light text-white bg-danger rounded-circle countNotification blink_me">
													<i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
												</span>
											 <? } ?>
											
										</span>
                                    </a>
                                    <a href="<? echo $BASE_URL.'shop/signout'; ?>" class="dropdown-item ai-icon">
                                        <svg id="icon-logout" xmlns="http://www.w3.org/2000/svg" class="text-danger"
                                            width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                                            <polyline points="16 17 21 12 16 7"></polyline>
                                            <line x1="21" y1="12" x2="9" y2="12"></line>
                                        </svg>
                                        <span class="ml-2">Logout</span>
                                    </a>
                                </div>
                            </li>
                        </ul>
                    </div>
                </nav>
            </div>
        </div>
        <!--**********************************
         Header end ti-comment-alt
         ***********************************-->
        <!--**********************************
         Sidebar start
         ***********************************-->
        <nav id="sidebar">
            <div class="sidebar-header">
                <div class="pt-3">
					<button type="button" id="sidebarCollapse" class="btn btn-outline-danger d-md-none d-block sidebarCollapse" style="float: right; margin-top: -35px;">
                        <i class="fas fa-times"></i>
                    </button>
                    <a href="<? echo $BASE_URL;?>shop" class="brand-logo" data-toggle="tooltip" data-placement="right"
                        title="Go To Shop">
                        <img class="brand-title w-100" src="<?php echo @$BASE_URL.$LOGO_PATH; ?>">
                    </a>
                </div>
            </div>
            <ul class="list-unstyled components">
                <li <? if($CURRENT_PAGE=='shop-orders.php' ) echo 'class="mm-active"' ;?>>
                    <a href="<? echo $BASE_URL;?>shop/orders"> <i class="fas fa-home"></i> <span
                            class="nav-text">Dashboard</span> </a>
                </li>

                <?php 
                if(isset ($_SESSION['GSM_FUS_ECustomerId']) && $_SESSION['GSM_FUS_ECustomerId'] != '' && $isMerchant == 1 && $isDisableMerchantStore == 0){ ?>
				<li>
                    <a href="#homeSubmenuRtlServices" data-toggle="collapse" data-target="#homeSubmenuRtlServices" aria-expanded="<? if($CURRENT_PAGE=='shop-rtlservices.php' || $CURRENT_PAGE=='shop-rtladd.php' || $CURRENT_PAGE=='shop-rtlhistory.php' || $CURRENT_PAGE=='shop-accepted-rtlhistory.php' || $CURRENT_PAGE=='shop-process-rtlhistory.php' || $CURRENT_PAGE=='store_order_process.php') echo 'true' ;?>"
                        class="dropdown-toggle"> <i class="fas fa-wallet"></i> <span class="nav-text">Store Services</span>
                    </a>
					
				<ul class="collapse list-unstyled <? if($CURRENT_PAGE=='shop-rtlservices.php' || $CURRENT_PAGE=='shop-rtladd.php' || $CURRENT_PAGE=='shop-rtlhistory.php' || $CURRENT_PAGE=='shop-accepted-rtlhistory.php' || $CURRENT_PAGE=='shop-process-rtlhistory.php' || $CURRENT_PAGE=='store_order_process.php'  || $CURRENT_PAGE=='store_order_accepted.php'  || $CURRENT_PAGE=='shop-storehistory.php' || $CURRENT_PAGE=='shop-category.php' || $CURRENT_PAGE=='shop-addcategory.php') echo 'show' ;?>" id="homeSubmenuRtlServices">
						
                        <li <? if($CURRENT_PAGE=='shop-rtlservices.php' || $CURRENT_PAGE=='shop-rtladd.php' ) echo 'class="mm-active"' ;?> ><a href="<? echo $BASE_URL;?>shop-rtlservices.php">Store Services</a></li>
                       
                        <li <? if($CURRENT_PAGE=='shop-rtlhistory.php' || $CURRENT_PAGE=='store_order_process.php' ) echo 'class="mm-active"' ;?> ><a href="<? echo $BASE_URL;?>shop-rtlhistory.php">Store Orders</a></li>
						
                        <li <? if($CURRENT_PAGE=='shop-storehistory.php' ) echo 'class="mm-active"' ;?> ><a href="<? echo $BASE_URL;?>shop-storehistory.php">Store Orders History</a></li>
						
                        <li <? if($CURRENT_PAGE=='shop-storeshippings.php' ) echo 'class="mm-active"' ;?> ><a href="<? echo $BASE_URL;?>shop-storeshippings.php">Store Shipping Methods</a></li>
                      
                    </ul>
                </li>

				<? } ?>
                

                <li>
                    <a href="#homeSubmenu" data-toggle="collapse" data-target="#homeSubmenu" aria-expanded="<? if($CURRENT_PAGE=='buycredits.php' || $CURRENT_PAGE=='transfercredits.php'  || $CURRENT_PAGE=='shop-invoices.php'  || $CURRENT_PAGE=='shop-statement.php' || $CURRENT_PAGE=='shop-history.php' || $CURRENT_PAGE=='order_details.php' || $CURRENT_PAGE=='shop-withdrawal.php'  || $CURRENT_PAGE=='withdraw.php' || $CURRENT_PAGE=='shop-packages.php' || $CURRENT_PAGE=='package.php'  || $CURRENT_PAGE=='shop-storeorders.php' ) echo 'true' ;?>"
                        class="dropdown-toggle"> <i class="fas fa-wallet"></i> <span class="nav-text">My Wallet</span>
                    </a>
					
                    <ul class="collapse list-unstyled <? if($CURRENT_PAGE=='buycredits.php' || $CURRENT_PAGE=='transfercredits.php'  || $CURRENT_PAGE=='shop-invoices.php'  || $CURRENT_PAGE=='shop-statement.php' || $CURRENT_PAGE=='shop-history.php' || $CURRENT_PAGE=='order_details.php' || $CURRENT_PAGE=='shop-withdrawal.php' || $CURRENT_PAGE=='withdraw.php'  || $CURRENT_PAGE=='shop-packages.php'  || $CURRENT_PAGE=='package.php' ) echo 'show' ;?>" id="homeSubmenu">
					
                        <li <? if($CURRENT_PAGE=='buycredits.php' ) echo 'class="mm-active"' ;?> ><a
                                href="<? echo $BASE_URL;?>buycredits.php">Add Funds</a></li>
                        <li <? if($CURRENT_PAGE=='transfercredits.php' ) echo 'class="mm-active"' ;?> ><a
                                href="<? echo $BASE_URL;?>transfercredits.php">Transfer Funds</a></li>
                        <li <? if($CURRENT_PAGE=='shop-invoices.php' || $CURRENT_PAGE=='invoice.php' )
                            echo 'class="mm-active"' ;?> ><a href="<? echo $BASE_URL;?>shop/invoices">My Invoices</a>
                        </li>
                        <li <? if($CURRENT_PAGE=='shop-statement.php' ) echo 'class="mm-active"' ;?> ><a
                                href="<? echo $BASE_URL;?>shop/statement">My Statement</a></li>
                     
                        <li <? if($CURRENT_PAGE=='shop-history.php' || $CURRENT_PAGE=='order_details.php' )
                            echo 'class="mm-active"' ;?> ><a href="<? echo $BASE_URL;?>shop/history">Orders History</a>
                        </li>
						
                        <li <? if($CURRENT_PAGE=='shop-packages.php' || $CURRENT_PAGE=='package.php' ) echo 'class="mm-active"' ;?>><a href="<? echo $BASE_URL;?>shop/packages">Buy Package</a></li>
						
						
                        <li <? if($CURRENT_PAGE=='shop-packagehistory.php' ) echo 'class="mm-active"' ;?>><a href="<? echo $BASE_URL;?>shop/packagehistory">Package History</a></li>

                        <? if($rwCust->AllowWithDrawUsd == 1){ ?>
                        <li <? if($CURRENT_PAGE=='withdrawusd.php' ) echo 'class="mm-active"' ;?>><a href="<? echo $BASE_URL;?>withdrawusd.php">USD Pay Out Amount</a></li>
                        <? } ?>


                        <? if($rwCust->AllowWithDraw == 1){ ?>
                        <li <? if($CURRENT_PAGE=='withdraw.php' ) echo 'class="mm-active"' ;?>><a href="<? echo $BASE_URL;?>withdraw.php">Pay Out Amount</a></li>
                        <li <? if($CURRENT_PAGE=='shop-withdrawal.php' ) echo 'class="mm-active"' ;?> ><a
                                href="<? echo $BASE_URL;?>shop/withdrawal">Pay Out Requests</a></li>
                        <? } ?>
                    </ul>
                </li>
                
                <? if($rwCust->MerchantAccount == 1){ ?>
                <li <? if($CURRENT_PAGE=='shop-generate_invoice.php' ) echo 'class="mm-active"' ;?>>
                    <a href="<? echo $BASE_URL;?>shop/generate_invoice"> <i class="flaticon-381-networking"></i> <span
                            class="nav-text">Collect Payment</span> </a>
                </li>
                <li <? if($CURRENT_PAGE=='shop-paymentlink.php' ) echo 'class="mm-active"' ;?>>
                    <a href="<? echo $BASE_URL;?>shop/paymentlink"> <i style=" font-weight: 700; "
                            class="flaticon-381-link"></i> <span class="nav-text">Payment Link</span> </a>
                </li>
				
				<? if(isset ($_SESSION['GSM_FUS_ECustomerId']) && $_SESSION['GSM_FUS_ECustomerId'] != '' && $isMerchant == 1){ ?>
					<li <? if($CURRENT_PAGE=='shop-sale.php' ) echo 'class="mm-active"' ;?> >
						<a href="<? echo $BASE_URL;?>shop/sale"> <i style=" font-weight: 700; "
								class="flaticon-381-link"></i> <span class="nav-text">Sale Report</span> </a>
					</li>

                        
                    <li <? if($CURRENT_PAGE=='reminders.php' ) echo 'class="mm-active"' ;?>>
                        <a href="<? echo $BASE_URL;?>reminders.php"> <i class="fas fa-calendar"></i> <span class="nav-text">WhatsApp/ Mobile Text</span> </a>
                    </li>
				<? } 
				
				?>

                
				
                <li <? if($CURRENT_PAGE=='store-publish-pckg.php' ) echo 'class="mm-active"' ;?>>
                    <a href="<? echo $BASE_URL;?>store-publish-pckg.php"> <i style=" font-weight: 700; "
                            class="fas fa-money-bill-alt"></i> <span class="nav-text">Boost Sales</span> </a>
                </li>
                

				<li>
                    <a href="#homeSubmenuServices" data-toggle="collapse" data-target="#homeSubmenuServices" aria-expanded="<? if($CURRENT_PAGE=='shop-precodes.php' || $CURRENT_PAGE=='single-merchant-product.php' || $CURRENT_PAGE=='services_history.php') echo 'true' ;?>"
                        class="dropdown-toggle"> <i class="fas fa-wallet"></i> <span class="nav-text">Virtual Services</span>
                    </a>
					
                    <ul class="collapse list-unstyled <? if($CURRENT_PAGE=='shop-precodes.php' || $CURRENT_PAGE=='single-merchant-product.php' || $CURRENT_PAGE=='services_history.php') echo 'show' ;?>" id="homeSubmenuServices">
					
                        <li <? if($CURRENT_PAGE=='shop-precodes.php' || $CURRENT_PAGE=='single-merchant-product.php' ) echo 'class="mm-active"' ;?> ><a
                                href="<? echo $BASE_URL;?>shop/precodes">Order Now</a></li>
                        
						<!--
						<li <? if($CURRENT_PAGE=='services_history.php' ) echo 'class="mm-active"' ;?> ><a
                                href="<? echo $BASE_URL;?>services_history.php">Services History</a></li>
                        -->
                    </ul>
                </li>
				
                <? } ?>
                
                <li>
                    <a href="#pageSubmenu" data-toggle="collapse" aria-expanded="<? if($CURRENT_PAGE=='shop-account.php' || $CURRENT_PAGE=='shop-password.php'   || $CURRENT_PAGE=='loginsecurity.php' || $CURRENT_PAGE=='loginlogs.php'  || $CURRENT_PAGE=='shop-apikey.php'  ) echo 'true' ;?>" class="dropdown-toggle"> <i
                            class="far fa-user"></i> <span class="nav-text">My Account</span> </a>
                    
					<ul class="collapse list-unstyled <? if($CURRENT_PAGE=='shop-account.php' || $CURRENT_PAGE=='shop-password.php'   || $CURRENT_PAGE=='loginsecurity.php' || $CURRENT_PAGE=='loginlogs.php'  ) echo 'show' ;?>" id="pageSubmenu">
                        <li><a <? if($CURRENT_PAGE=='shop-account.php' ) echo 'class="mm-active"' ;?> href="
                                <? echo $BASE_URL;?>shop/account">My Profile
                            </a></li>
							
						 <? if($rwCust->MerchantAccount == 1){ ?>
							<li <? if($CURRENT_PAGE=='shop-apikey.php' ) echo 'class="mm-active"' ;?>>
								<a href="<? echo $BASE_URL;?>shop-apikey.php">Api Key</a>
							</li>	
						 <?php } ?>
                        <li><a <? if($CURRENT_PAGE=='shop-password.php' ) echo 'class="mm-active"' ;?> href="
                                <? echo $BASE_URL;?>shop/password">Change Password
                            </a></li>
                        <li><a <? if($CURRENT_PAGE=='loginsecurity.php' ) echo 'class="mm-active"' ;?> href="
                                <? echo $BASE_URL;?>loginsecurity.php">Login Security
                            </a></li>
                        <li><a <? if($CURRENT_PAGE=='loginlogs.php' ) echo 'class="mm-active"' ;?> href="
                                <? echo $BASE_URL;?>loginlogs.php">Login Logs
                            </a></li>
                    </ul>
                </li>
                <? if($rwCust->AllowTrading == 1){ ?>
                <li>
                    <a href="#pageSubmenu1" data-toggle="collapse" aria-expanded="<? if($CURRENT_PAGE=='trading.php' ||$CURRENT_PAGE=='trading_details.php' ) echo 'true'; ?>" class="dropdown-toggle"> <i
                            class="fas fa-chart-bar"></i> <span class="nav-text">Trading</span> </a>
                    <ul class="collapse list-unstyled <? if($CURRENT_PAGE=='trading.php' ||$CURRENT_PAGE=='trading_details.php' ) echo 'show'; ?>" id="pageSubmenu1">
                        <? 
                        $rsData = $objDBCD14->query("SELECT * FROM tbl_gf_tradings WHERE Status = 0 AND CategoryId = 0 ORDER BY TradingId DESC");
                        $count = $objDBCD14->numRows($rsData);
                        if($count != 0)
                        	{
                        	$i = 0;
                        	while($row = $objDBCD14->fetchNextObject($rsData))
                        	{
                        ?>
                        <li>
                            <a href="<? echo $BASE_URL;?>trading_details.php?id=<? echo stripslashes($row->TradingId);?>">
                                <? echo stripslashes($row->Title);?>
                                <? if($row->TradingId == 1){ ?>
                                <!--<sup class="tag alert-sucess"  style="background: green; color: #fff; padding: 3px;">Signal</sup>-->
                                <? } ?>
                            </a>
                        </li>
                        <? 
                        $i++;
                        }
                        }
                        ?>
                        <? 
                        $rsData = $objDBCD14->query("SELECT * FROM tbl_gf_tradings as t LEFT JOIN tbl_gf_news_cat ct ON t.CategoryId = ct.CategoryId WHERE t.TradingId != 0 AND ct.IsNews = 0 GROUP BY t.CategoryId ORDER BY t.TradingId DESC");
                        $count = $objDBCD14->numRows($rsData);
                        if($count != 0)
                        	{
                        	$i = 0;
                        	while($row = $objDBCD14->fetchNextObject($rsData))
                        	{
                        ?>
                        <? if($row->Category){ ?>
                        <li><a
                                href="<? echo $BASE_URL;?>trading_details.php?cat_id=<? echo stripslashes($row->CategoryId);?>">
                                <? echo stripslashes($row->Category);?>
                            </a>
                        </li>
                        <? } ?>
                        <? 
                        $i++;
                        }
                        }
                        ?>
                    </ul>
                </li>
                <? } ?>
                <li <? if($CURRENT_PAGE=='ticketdtls.php' || $CURRENT_PAGE=='ticket.php' ) echo 'class="ticketsmm-active"' ;?> >
                    <a href="#pageSubmenu2" data-toggle="collapse" aria-expanded="<? if($CURRENT_PAGE=='ticketdtls.php'  || $CURRENT_PAGE=='ticket.php' ) echo 'true' ;?>" class="dropdown-toggle"> <i
                            class="fas fa-headset"></i> <span class="nav-text">Support</span> </a>
                    <ul class="collapse list-unstyled <? if($CURRENT_PAGE=='ticketdtls.php' || $CURRENT_PAGE=='ticket.php'  ) echo 'show' ?>" id="pageSubmenu2">
                        <li <? if($CURRENT_PAGE=='ticketdtls.php' ) echo 'class="mm-active"' ;?>><a
                                href="<? echo $BASE_URL;?>tickets.php">My Tickets</a></li>
                        <li <? if($CURRENT_PAGE=='ticket.php' ) echo 'class="mm-active"' ;?>><a href="<? echo $BASE_URL;?>ticket.php?dId=9">Submit Ticket/ Contact Us</a></li>
                    </ul>
                </li>
            </ul>
        </nav>
        <!--<div class="deznav">-->
        <!--   <div class="deznav-scroll">-->
        <!--      <ul class="metismenu" id="menu">-->
        <!--      </ul>-->
        <!--   </div>-->
        <!--</div>-->
        <!--**********************************
         Sidebar end
         ***********************************-->