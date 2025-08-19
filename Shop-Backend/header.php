<?
error_reporting(0);
@require('include/php/startsession.php');
@header('X-Frame-Options: DENY');
// **PREVENTING SESSION HIJACKING**
// Prevents javascript XSS attacks aimed to steal the session ID
@ini_set('session.cookie_httponly', 1);

// **PREVENTING SESSION FIXATION**
// Session ID cannot be passed through URLs
@ini_set('session.use_only_cookies', 1);

// Uses a secure connection (HTTPS) if possible
@ini_set('session.cookie_secure', 1);
@header('P3P: CP="CAO PSA OUR"');
require("include/php/checkexpiry.php");
include('../include/php/config.php');
include('include/php/config.php');

include_once('include/php/functions.php');
include("include/php/db_c_n_f_g.php");
include("include/php/cd14db.class.php");
$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
@set_time_limit(0);
$CURRENT_PAGE = basename ($_SERVER['PHP_SELF']);
$QUERY_STRING = $_SERVER['QUERY_STRING'];


							
if (strstr($CURRENT_PAGE, '?'))
{
	$currPageArr = explode ('?', $CURRENT_PAGE);
	$CURRENT_PAGE = $currPageArr[0];
}
/****************************************CHECK IP***********************************************/
if($_SERVER['HTTP_HOST'] != 'localhost' && $CURRENT_PAGE != 'allowips.php')
{
	createIPHtaccess($objDBCD14);
}
/****************************************CHECK IP***********************************************/

$rsStngs = $objDBCD14->queryUniqueObject('SELECT isv, Retail, Theme, SiteURL, CanAddNewAPI, Phone, IMEIServices, FileServices, ServerServices, ServicePriceEmails, EncKeyPwd,
					EncKeyLen, AdminTitle, Copyrights,MaintainanceMode FROM tbl_gf_email_settings WHERE Id = 1');
if($rsStngs->isv == '0')
	header('Location: invalidsite.php');
$RETAIL_SECTION = $rsStngs->Retail;
$API_KEY_ENCRYPT_PWD = $rsStngs->EncKeyPwd;
$API_KEY_ENCRYPT_LEN = $rsStngs->EncKeyLen;
$THEME = $rsStngs->Theme;
$SITE_URL = $rsStngs->SiteURL;
$CAN_ADD_NEW_API = $rsStngs->CanAddNewAPI;
$PHONE_ADMIN = $rsStngs->Phone;
$SHOW_IMEI_SERVICES = $rsStngs->IMEIServices;
$SHOW_FILE_SERVICES = $rsStngs->FileServices;
$SHOW_SERVER_SERVICES = $rsStngs->ServerServices;
$SEND_PRICE_EMAILS = $rsStngs->ServicePriceEmails;
$ADMIN_HTML_TITLE = stripslashes($rsStngs->AdminTitle);
$COPY_RIGHTS = stripslashes($rsStngs->Copyrights);
$maintainanceMode = stripslashes($rsStngs->MaintainanceMode);

$TICKETS = array();
$row = $objDBCD14->queryUniqueObject("SELECT SUM( IF( StatusId = '1', 1, 0 ) ) AS `NEW`, SUM( IF( StatusId = '2', 1, 0 ) ) AS `CLOSED`,	
				SUM( IF( StatusId = '3', 1, 0 ) ) AS `ANSWERED`, SUM( IF( StatusId = '4', 1, 0 ) ) AS `CUSTOMERREPLIED`, SUM( IF( StatusId = '5', 1, 0 ) ) AS `WAITING` 
				FROM tbl_gf_tickets WHERE AId = 0");
$totalTickets = 0;
if(isset($row->NEW))
{
	$TICKETS[0] = $row->NEW;
	$TICKETS[1] = $row->CLOSED;
	$TICKETS[2] = $row->ANSWERED;
	$TICKETS[3] = $row->CUSTOMERREPLIED;
	$TICKETS[4] = $row->WAITING;
	$totalTickets = $TICKETS[0] + $TICKETS[1] + $TICKETS[2] + $TICKETS[3];
}

include_once 'formsmgmt.php';
?>
<!DOCTYPE html>
<!--[if IE 8]> <html lang="en" class="ie8 no-js"> <![endif]-->
<!--[if IE 9]> <html lang="en" class="ie9 no-js"> <![endif]-->
<!--[if !IE]><!-->
<html lang="en" class="no-js">
<!--<![endif]-->
<!-- BEGIN HEAD -->
<head>
<? include ('switchlanguage.php'); ?>
<meta charset="utf-8"/>
<title><? echo $ADMIN_HTML_TITLE; ?></title>
<link rel="shortcut icon" href="<?php echo '../template1/newTheme/images/favicon.png?v=1.4'; ?>" type="image/x-icon" />
<!--
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<meta content="" name="description"/>
<meta content="" name="author"/>-->
<meta name="MobileOptimized" content="320">
<? include 'styles.php'; ?>
<link rel="stylesheet" type="text/css" href="css/autocomplete.css" />
<script type="text/javascript" src="js/script.js"></script>
<? if($CURRENT_PAGE != 'dashboard.php' && $CURRENT_PAGE != 'settings.php') { ?>
	<script type="text/javascript">
        $(document).ready(function() {
            $('.fancybox').fancybox();
        });
    </script>
    <style type="text/css">
        .fancybox-custom .fancybox-skin {
            box-shadow: 0 0 50px #222;
        }
    </style>
<? } 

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

$rsNotesHeader = $objDBCD14->query("SELECT * FROM tbl_gf_notes WHERE IsArchieve = 0 AND ReminderDate = '".date('Y-m-d')."' ORDER BY Id DESC");
$countNotes = $objDBCD14->numRows($rsNotesHeader);

?>
</head>
<body class="page-header-fixed">
<div class="header navbar navbar-inverse navbar-fixed-top">
	<div class="header-inner">
		<a class="navbar-brand" href="dashboard.php?frmId=1">
		<img src="<?php echo "https://" . $_SERVER['SERVER_NAME'].'/'.$LOGO_PATH; ?>" alt="logo" class="img-responsive" width="130" height="14" />
		</a>
		
		<a href="javascript:;" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
		<img src="../assets/img/menu-toggler.png" alt=""/>
		</a>
		
			
		<ul class="nav navbar-nav pull-right">
			<!-- BEGIN LANGUAGE DROPDOWN -->
			<!--
			<li class="mMode" style=" margin-top: 8px; color: #fff; margin-right: 12px; font-weight: 900; /* background: #aeae; */ ">
				<label>Maintainance Mode</label>
				<div class="make-switch switch-small" data-on-label="ON" data-off-label="OFF">
				<input type="checkbox" name="chkMaintMode" id="chkMaintMode" <?php //echo $maintainanceMode == 1 ? 'checked' : '';?> class="toggle"/>
				</a>
			</li>
			-->
			
			<li class="dropdown hidden-sm hidden-xs nav-link bell bell-link" style="width: 52px;">
				<a href="javascript:void(0)" class="dropdown-toggle" >
					<i class="fa fa-comments"></i>
					<span class="badge badge-danger <?php echo ($countNotes > 0 ? 'blink_me' : ''); ?>" style="right: auto !important;">
						<? echo isset($countNotes) ? $countNotes : 0; ?>
					</span>
				</a>
			</li>
			
			<? 
				$rsUnReadMsgsTotal = $objDBCD14->queryUniqueObject("SELECT  Count(DISTINCT(order_id)) as 'totalUnRead'  FROM `tbl_gf_messages` WHERE incoming_msg_id = '".$_SESSION['GSM_FUS_ECustomerId']."' AND is_read_inc = 0 AND type !=2 ORDER BY msg_id DESC");
    
				   //$rsUnReadMsgsList = $objDBCD14->query("SELECT * FROM `tbl_gf_messages` WHERE incoming_msg_id = '".$_SESSION['GSM_FUS_ECustomerId']."' AND is_read_inc = 0 GROUP BY order_id ORDER BY msg_id DESC");
					
				   $rsUnReadMsgsList = $objDBCD14->query("SELECT * FROM tbl_gf_messages WHERE msg_id IN ( SELECT MAX(msg_id) FROM tbl_gf_messages  WHERE incoming_msg_id = '".$_SESSION['GSM_FUS_ECustomerId']."' AND is_read_inc = 0 AND type !=2  GROUP BY order_id ) ORDER BY msg_id DESC ;");
				   $totalUnReadMsgs = $objDBCD14->numRows($rsUnReadMsgsList);
				   
			?>

			<li class="" style="margin-right: 10px;">
				
				
				<a class="nav-link  ai-icon" href="javascript:void(0)" role="button"
					data-toggle="dropdown">
					<i class="fa fa-envelope" aria-hidden="true"></i>
					<span
						style=" top: -10px; position: relative; left: -5px;  text-align: center;     height: 18px; padding: 3px 6px 3px 6px;"
						class="badge badge-danger  countNotification">
						<? echo ($rsUnReadMsgsTotal->totalUnRead ? $rsUnReadMsgsTotal->totalUnRead : 0); ?>
					</span>
				</a>
				<div class="dropdown-menu dropdown-menu-msgs dropdown-menu-right">
					<div id="DZ_W_Notification1" class="widget-media dz-scroll p-3 height380 <? echo 'heightZeroNot'.$totalReplies; ?>">
					
					<ul class="timeline">
						 <? 
							if($rsUnReadMsgsTotal->totalUnRead > 0){
								while($row = $objDBCD14->fetchNextObject($rsUnReadMsgsList)){ 
									//$dtTm = date('Y-m-d h i a',strtotime($row->created_at)); ?>
						<li id="msgId<? echo $row->msg_id ; ?>">
							<div class="timeline-panel">
								<div class="media mr-2">
									<img alt="image"
										src="<? echo 'https://'.$_SERVER['SERVER_NAME']; ?>/template1/newTheme/images/favicon.png?v=1.4">
								</div>
<a href="order_chat.php?id=<? echo $row->order_id; ?>&type=1" class="checkWhoPlaceOrder" data-id="<? echo $row->msg_id; ?>" data-order="<? echo $row->order_id; ?>" data-type="<? echo $row->type; ?>">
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
			
			<!-- END LANGUAGE DROPDOWN -->
			<li class="dropdown user" style=" width: 60px;">
				<a href="#" class="dropdown-toggle" data-toggle="dropdown" data-hover="dropdown" data-close-others="true">
				<img alt="" src="../assets/img/photo.jpg"/>
				<i class="fa fa-angle-down"></i>
				</a>
				<ul class="dropdown-menu">
					<li>
						<a href="changepassword.php"><i class="fa fa-user"></i> <? echo $BE_PWD_HEADING; ?></a>
					</li>
					<!--
					<li>
						<a href="refreshapiorders.php"><i class="fa fa-refresh"></i> Refresh API Orders</a>
					</li>
					-->
					<li>
						<a href="../" target="_blank"><i class="fa fa-windows"></i> <? echo $BE_LBL_587; ?></a>
					</li>
					<li>
						<a href="javascript:;" id="trigger_fullscreen"><i class="fa fa-move"></i> <? echo $BE_LBL_588; ?></a>
					</li>
                    <?
                    if($showSettingsInHdr == true)
					{
                        echo '<li><a href="settings.php?frmId=57&fTypeId=13"><i class="fa fa-lock"></i>'.$BE_MR_HD_8.'</a></li>';
					}
					?>
					<li class="divider"></li>
					<li>
						<a href="signout.php"><i class="fa fa-key"></i> <? echo $BE_LBL_66; ?></a>
					</li>
				</ul>
			</li>
		</ul>
		
		<?php 
			
			$concatRole = '';
			if($_SESSION['AdminRoleId'] > 0){
				$concatRole = ' AND RoleId = ' . $_SESSION['AdminRoleId'];
			}
			$rsFormsEcomm = $objDBCD14->queryUniqueObject("SELECT A.FormTypeId, HiddenForm, FormType, A.FormId, Form, FormURL, IsNew, Class, InHeader FROM tbl_gf_forms A, tbl_gf_form_type B,
			tbl_gf_roles_forms C WHERE A.FormTypeId = B.FormTypeId AND A.FormId = C.FormId   AND A.Status = 0 AND `FormType` = 'Orders'  ORDER BY FTOrderBy, FormId");
			
			$rsFormsStoreOrders = $objDBCD14->queryUniqueObject("SELECT A.FormTypeId, HiddenForm, FormType, A.FormId, Form, FormURL, IsNew, Class, InHeader FROM tbl_gf_forms A, tbl_gf_form_type B,
			tbl_gf_roles_forms C WHERE A.FormTypeId = B.FormTypeId AND A.FormId = C.FormId ".$concatRole."  AND A.Status = 0 AND `FormType` = 'Services Orders' ORDER BY FTOrderBy, FormId");
			
			$rsFormsStoreServices = $objDBCD14->queryUniqueObject("SELECT A.FormTypeId, HiddenForm, FormType, A.FormId, Form, FormURL, IsNew, Class, InHeader FROM tbl_gf_forms A, tbl_gf_form_type B,
			tbl_gf_roles_forms C WHERE A.FormTypeId = B.FormTypeId AND A.FormId = C.FormId ".$concatRole."  AND A.Status = 0 AND `FormType` = 'Store Services' ORDER BY FTOrderBy, FormId");
			
			
		?>
		<div class="hor-menu" style="float: left;">
		<ul class="nav navbar-nav">
		
			<?php if(isset($rsFormsEcomm->FormTypeId)){ 
					if(InStr($rsFormsEcomm->FormURL, '?'))
						$formURL = $rsFormsEcomm->FormURL.'&frmId='.$rsFormsEcomm->FormId.'&fTypeId='.$rsFormsEcomm->FormTypeId;
					else
						$formURL = $rsFormsEcomm->FormURL.'?frmId='.$rsFormsEcomm->FormId.'&fTypeId='.$rsFormsEcomm->FormTypeId;
			
			?>
				<li class="">
					<a data-toggle="dropdown" data-hover="dropdown" data-close-others="true" class="dropdown-toggle" href="javascript:;">
					<span class="selected"></span>Ecommerce <i class="fa fa-angle-down"></i></a>
					<ul class="dropdown-menu">
						<li style="width:240px;">
							<a href="<?php echo $formURL.'&statusId=1'; ?>">New Orders</a>
						</li>
						<li style="width:240px;">
							<a href="<?php echo $formURL.'&statusId=4'; ?>">Accepted Orders</a>
						</li>
						<li style="width:240px;">
							<a href="<?php echo $formURL; ?>">Orders History</a>
						</li>
					</ul>
				</li>	
			<?php } ?>
			
			<?php if(isset($rsFormsStoreOrders->FormTypeId)){ 
					if(InStr($rsFormsStoreOrders->FormURL, '?'))
						$formURL = $rsFormsStoreOrders->FormURL.'&frmId='.$rsFormsStoreOrders->FormId.'&fTypeId='.$rsFormsStoreOrders->FormTypeId;
					else
						$formURL = $rsFormsStoreOrders->FormURL.'?frmId='.$rsFormsStoreOrders->FormId.'&fTypeId='.$rsFormsStoreOrders->FormTypeId;
			?>
			
			<li class="">
				<a data-toggle="dropdown" data-hover="dropdown" data-close-others="true" class="dropdown-toggle" href="javascript:;">
				<span class="selected"></span>Services Orders <i class="fa fa-angle-down"></i></a>
				<ul class="dropdown-menu">
					<!--
					<li style="width:240px;">
						<a href="<?php echo $formURL.'&statusId=5' ; ?>">New Orders</a>
					</li>
					<li style="width:240px;">
						<a href="<?php echo $formURL.'&statusId=4' ; ?>">In-Process Orders</a>
					</li>
					<li style="width:240px;">
						<a href="eorder_service_process.php?statusId=4&searchType=1">Accepted Orders</a>
					</li>-->

					
					<li style="width:240px;">
						<a href="eorder_service_history.php?status=1&frmId=265&amp;fTypeId=22">Recieved Orders</a>
					</li>

					
					<li style="width:240px;">
						<a href="eorder_service_history.php?status=4&frmId=265&amp;fTypeId=22">In-process Orders</a>
					</li>

	
					<li style="width:240px;">
						<a href="eorder_service_history.php?status=2&frmId=265&amp;fTypeId=22">Completed Orders</a>
					</li>

					<li style="width:240px;">
						<a href="eorder_service_history.php?frmId=265&amp;fTypeId=22">Orders History</a>
					</li>
				</ul>
			</li>
			<?php } ?>
			
			<?php if(isset($rsFormsStoreServices->FormTypeId)){ 
					if(InStr($rsFormsStoreServices->FormURL, '?'))
						$formURL = $rsFormsStoreServices->FormURL.'&frmId='.$rsFormsStoreServices->FormId.'&fTypeId='.$rsFormsStoreServices->FormTypeId;
					else
						$formURL = $rsFormsStoreServices->FormURL.'?frmId='.$rsFormsStoreServices->FormId.'&fTypeId='.$rsFormsStoreServices->FormTypeId;
			?>

			<li class="">
				<a data-toggle="dropdown" data-hover="dropdown" data-close-others="true" class="dropdown-toggle" href="javascript:;">
				<span class="selected"></span>Store Services <i class="fa fa-angle-down"></i></a>
				<ul class="dropdown-menu">
					<li style="width:240px;">
						<a href="<?php echo $formURL; ?>">All Store Services</a>
					</li>
					<!--
					<li style="width:240px;">
						<a href="eorder_service_history.php?frmId=265&amp;fTypeId=22">Orders History</a>
					</li>
					-->
				</ul>
			</li>
			
			
			<li>
				<a href="store_merchant_reports.php?frmId=378&fTypeId=15">Stores</a>
			</li>

			
			<?php } ?>
			
			<? if($showTicketInHdr == true) { ?>
                    <li class="dropdown hidden-sm hidden-xs" id="header_notification_bar">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" data-hover="dropdown" data-close-others="true">
                        <i class="fa fa-warning"></i>
                        <span class="badge" style="right: auto !important;">
                            <? echo isset($TICKETS[0]) ? $TICKETS[0] : 0; ?>
                        </span>
                        </a>
                        <ul class="dropdown-menu extended notification">
                            <li>
                                <ul class="dropdown-menu-list scroller" style="height: 145px;">
                                    <li>
                                        <a href="tickets.php?sId=1&frmId=52&fTypeId=12">
                                        <span class="label label-sm label-icon label-info">
                                            <i class="fa fa-bullhorn"></i>
                                        </span>
                                          New Tickets:
                                        <span class="time">
                                            <? echo isset($TICKETS[0]) ? $TICKETS[0] : 0; ?>
                                        </span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="tickets.php?sId=5&frmId=52&fTypeId=12">
                                        <span class="label label-sm label-icon label-success">
                                            <i class="fa fa-plus"></i>
                                        </span>
                                        Waiting: 
                                        <span class="time">
                                            <? echo isset($TICKETS[4]) ? $TICKETS[4] : 0; ?>
                                        </span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="tickets.php?sId=3&frmId=52&fTypeId=12">
                                        <span class="label label-sm label-icon label-success">
                                            <i class="fa fa-plus"></i>
                                        </span>
                                        Answered By Admin: 
                                        <span class="time">
                                            <? echo isset($TICKETS[2]) ? $TICKETS[2] : 0; ?>
                                        </span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="tickets.php?sId=4&frmId=52&fTypeId=12">
                                        <span class="label label-sm label-icon label-danger">
                                            <i class="fa fa-bolt"></i>
                                        </span>
                                         Replied By Customers: 
                                        <span class="time">
                                            <? echo isset($TICKETS[3]) ? $TICKETS[3] : 0; ?>
                                        </span>
                                        </a>
                                    </li>
                                    <!--
									<li>
                                        <a href="tickets.php?sId=2&frmId=52&fTypeId=12">
                                        <span class="label label-sm label-icon label-warning">
                                            <i class="fa fa-bell-o"></i>
                                        </span>
                                          Tickets Closed: 
                                        <span class="time">
                                            <? //echo isset($TICKETS[1]) ? $TICKETS[1] : 0; ?>
                                        </span>
                                        </a>
                                    </li>
									-->
                                </ul>
                            </li>
                            <li class="external">
                                <a href="tickets.php?frmId=52&fTypeId=12">See all tickets (<? echo $totalTickets; ?>)<i class="m-icon-swapright"></i></a>
                            </li>
                        </ul>
                    </li>
					<li id="timer" style="color: #fff;">
					
						
					</li>
                <? } ?>
				<!--
				<li>
					<a href="javascript:;" onclick="return connectTelegram();" class="btn btn-info float-right" style=" padding: 4px 8px; color: #fff; margin-top: 5px; border-radius: 1px !important;  background: #26a69a !important; margin-left: 20px;" > <span class="fs-14" >
					<img style=" width: 40px; border-radius: 50%; " src="../template1/img/telegram_logo.png"></img>
						Connect Telegram</span></a>
				</li>	
				-->
			<!--	
			<li>
				<a class="nav-link bell bell-link" href="javascript:void(0)">
					<i class="fa fa-comments" aria-hidden="true"></i>
					<span class="badge light text-white bg-primary rounded-circle">5</span>
				</a>
			
			</li>
			-->	
		</ul>
		
		</div>
		
	</div>
</div>
<!-- END HEADER -->


<!--**********************************
	Chat box start
***********************************-->
<div class="chatbox">
	<div class="custom-tab-1">
		<ul class="nav nav-tabs">
			<li class="nav-item">
				<a class="nav-link active" data-toggle="tab" href="#notes">Todays Notes <i class="fa fa-times chatbox-close" style=" float: right; color: #fff !important; font-size: 18px; opacity: 1; float: right; left: 8px;"></i> </a> 
			</li>
		</ul>
		<div class="tab-content">
			<div class="tab-pane active show" id="notes" role="tabpanel">
				<div class="card mb-sm-3 mb-md-0 note_card">
					<div class="card-header chat-list-header text-center">
						<div>
							<p class="mb-0">
								<a href="javascript:void(0)" data-toggle="modal" data-target="#myModalNotes" class="btn green" style=" padding: 3px 7px; ">Add New Notes</a>
							</p>
						</div>
						<a href="notes.php#all_notes" style="font-weight: 700;">
							Show all
						</a>
					</div>
					<div class="card-body contacts_body p-0 dz-scroll" id="DZ_W_Contacts_Body2">
						<ul class="contacts ulNotes">
						<?
						if($countNotes != 0)
						{
							$i = 1;
							while($row = $objDBCD14->fetchNextObject($rsNotesHeader))
							{
								
								$htmlBtn = '<a href="javascript:void(0)" class="btn '.($row->IsArchieve == 1 ? 'warning' : 'green').' btn-xs">'.($row->IsArchieve == 1 ? 'Archieve' : 'Pending').'</a>';
								
							?>
							<li class="active singleNote" data-id="<? echo $row->Id; ?>">
								<div class="d-flex bd-highlight">
									<div class="user_info">
										<span><? echo stripslashes($i). '. '.stripslashes($row->Title);?></span>
										<p><? echo stripslashes($row->Description);?></p>
										<p class="btn default" style=" padding: 4px; width: 100px; margin-top: 5px; "><? echo date('d M Y',strtotime($row->ReminderDate));?></p>
									</div>
								</div>
							</li>
						 <? $i++;
								}
							} ?>	
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<!--**********************************
	Chat box End
***********************************-->

<div class="clearfix"></div>

<!-- Modal -->
<div id="myModalNotes" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Notes</h4>
      </div>
      <div class="modal-body">
			<form action="notes_action.php" class="horizontal-form" method="post" id="form_notes">
			<div class="" style="background-color: #fff;">
				<div class="" id="tab_0">
					
					<div class="clearfix"></div>
					<div class="form-group">
						<label class="col-md-3 control-label"  style=""><? echo $BE_MR_26; ?>:*</label>
						<div class="col-md-9">
							<input type="text" class="form-control" placeholder="Enter Title" maxlength="100" name="txtTitle" id="txtTitle" value="<? echo($title);?>" />
							<input type="hidden" class="form-control" placeholder="" maxlength="100" name="isAjax" id="isAjax" value="1" />
						</div>
					</div>
					
					<div class="clearfix"></div>
				   
					 <div class="form-group" style="margin-top: 10px;">
						<label class="control-label col-md-3"><? echo 'Details'; ?>:</label>
						<div class="col-md-9">
							<textarea class="form-control" name="txtDescription" rows="4"><? echo $desc; ?></textarea>
						</div>
					</div>
					
					
					<div class="clearfix"></div>

					<div class="form-group"  style="margin-top: 12px; padding: 5px; ">
						<label class="col-md-3 control-label" style="margin-top: 20px;"><? echo 'Schedule Date'; ?>:* </label>
						<div class="col-md-9" style="margin-top: 20px;">
							<input class="form-control datepickerHeader" autocomplete="off" type="text" name="scheduleDate" id="scheduleDate" value="<? echo $scheduleDate; ?>">
						</div>
					</div>
					
					
				</div>
			</div>
			
      </div>
      <div class="modal-footer" style="margin-top: 53px;">
	  <span id="notes_msg" style=" font-size: large; float: left; "></span>
	  <button type="submit" <?php if($IS_DEMO) echo 'disabled="disabled"';?> class="btn green"><? echo $BE_LBL_72; ?></button>
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>
</form>
  </div>
</div>

<!-- Modal -->
<div id="myModalNotesEdit" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Notes</h4>
      </div>
      <div class="modal-body">
			<form action="notes_action.php" class="horizontal-form" method="post" id="form_notes_edit">
			<div class="" style="background-color: #fff;">
				<div class="" id="tab_0">
					
					<div class="clearfix"></div>
					<div class="form-group">
						<label class="col-md-3 control-label"  style=""><? echo $BE_MR_26; ?>:*</label>
						<div class="col-md-9">
							<input type="text" class="form-control" placeholder="Enter Title" maxlength="100" name="txtTitleEdit" id="txtTitleEdit" value="<? echo($title);?>" />
							<input type="hidden" class="form-control" placeholder="" maxlength="100" name="idHiddenEdit" id="idHiddenEdit" value="" />
						</div>
					</div>
					
					<div class="clearfix"></div>
				   
					 <div class="form-group" style="margin-top: 10px;">
						<label class="control-label col-md-3"><? echo 'Details'; ?>:</label>
						<div class="col-md-9">
							<textarea class="form-control" name="txtDescriptionEdit" id="txtDescriptionEdit" rows="4"><? echo $desc; ?></textarea>
						</div>
					</div>
					
					
					<div class="clearfix"></div>

					<div class="form-group"  style="margin-top: 12px; padding: 5px; ">
						<label class="col-md-3 control-label" style="margin-top: 20px;"><? echo 'Schedule Date'; ?>:* </label>
						<div class="col-md-9" style="margin-top: 20px;">
							<input class="form-control datepickerHeader" type="text" name="scheduleDateEdit" id="scheduleDateEdit" value="<? echo $scheduleDate; ?>">
						</div>
					</div>
					
					
				</div>
			</div>
			
      </div>
      <div class="modal-footer" style="margin-top: 53px;">
	  <span id="notes_msg_edit" style=" font-size: large; float: left; "></span>
	  <button type="submit" <?php if($IS_DEMO) echo 'disabled="disabled"';?> class="btn green"><? echo $BE_LBL_72; ?></button>
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>
</form>
  </div>
</div>


<script src="../libraries/jquery-validation-1.19.1/dist/jquery.validate.js"></script>
<link rel="stylesheet" href="//code.jquery.com/ui/1.13.0/themes/base/jquery-ui.css">

<script>
	
$(document).ready(function () {
	$(".bell-link").on("click", function() {
		$(".chatbox").addClass("active")
	});
	$(".chatbox-close").on("click", function() {
		$(".chatbox").removeClass("active")
	});
	
	$(document).on('click','.singleNote',function (){
		var id = $(this).attr('data-id');
		$.ajax({
			type: "POST",
			async: false,
			url: 'notes_action.php',
			data: {idDetails: id},
			dataType: "JSON",
			success: function (result) {
				$('#myModalNotesEdit').modal('show');
				$('#idHiddenEdit').val(result.details.Id);
				$('#txtTitleEdit').val(result.details.Title);
				$('#scheduleDateEdit').val(result.details.ReminderDate);
				$('#txtDescriptionEdit').html(result.details.Description);
			}
		});
	});
	
	
  $( function() {
    $( ".datepickerHeader" ).datepicker({ dateFormat: 'yy-mm-dd' });
  } );
  
});
  
  
  
$('#form_notes').validate({
	rules: {
		txtTitle: {
			required: true
		},
		scheduleDate: "required"
	},
	messages: {
		txtTitle: {
			required: "<span class='error_msg'>Please enter title</span>"
		},
		scheduleDate: "<span class='error_msg'>Please select date</span>"
	},
    submitHandler: function(form) {
        $.ajax({
            url: form.action,
            type: form.method,
            data: $(form).serialize(),
            dataType: 'JSON',
            success: function(response) {
				$('#notes_msg').html(response.message);
				$('.ulNotes').html(response.htmlNotes);
				if(response.status == 1){
					$('#form_notes')[0].reset();
					setTimeout(function() { 
						$('#notes_msg').html('');
					}, 2000);
				}
            }            
        });
    }
});

$('#form_notes_edit').validate({
	rules: {
		txtTitleEdit: {
			required: true
		},
		scheduleDateEdit: "required"
	},
	messages: {
		txtTitleEdit: {
			required: "<span class='error_msg'>Please enter title</span>"
		},
		scheduleDateEdit: "<span class='error_msg'>Please select date</span>"
	},
    submitHandler: function(form) {
        $.ajax({
            url: form.action,
            type: form.method,
            data: $(form).serialize(),
            dataType: 'JSON',
            success: function(response) {
				$('#notes_msg_edit').html(response.message);
				$('.ulNotes').html(response.htmlNotes);
				if(response.status == 1){
					setTimeout(function() { 
						$('#notes_msg_edit').html('');
						$('#myModalNotesEdit').modal('hide');					
					}, 2000);
				}
				
				$('#rowTitle'+response.id).html(response.rowTitle);
				$('#rowDesc'+response.id).html(response.rowDesc);
				$('#rowDate'+response.id).html(response.rowDate);
            }            
        });
    }
});

</script>