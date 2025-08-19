<?php
include 'header.php';
$merType = isset($_REQUEST['merType']) ? check_input($_REQUEST['merType'], $objDBCD14->dbh) : 0;
$txtDesc = isset($_REQUEST['txtDesc']) ? check_input($_REQUEST['txtDesc'], $objDBCD14->dbh) : 0;
$file = $bannerUrl = '';
require('include/php/filemanager.php');
$filemanager = new FileManager();

// Get Email template of spark whose Id is 53.
$arr = getEmailDetails($objDBCD14);
$emailTemplateDetails = list($subject, $contents, $sendCopy) = getEmailContents(53, $objDBCD14);
$arrSMTP = getSMTPDetails($objDBCD14);
$url = "https://" . $_SERVER['SERVER_NAME'];

$fromEmail = 'info@futuelink.com';

$rwLogo = $objDBCD14->queryUniqueObject("SELECT LogoPath FROM tbl_gf_logo WHERE DisableLogo = 0 AND LogoId = '4'");
$logoPath = $url."/uplds$THEME/".$rwLogo->LogoPath;
	
$message = $messageError = $bannerUrlStore = '';
$file = '';
$messageError = '';
$html = '';

$cat = isset($_REQUEST['catType']) ? check_input($_REQUEST['catType'], $objDBCD14->dbh) : 0;
$typeId = isset($_REQUEST['typeId']) ? check_input($_REQUEST['typeId'], $objDBCD14->dbh) : 0;
$txtDesc = isset($_REQUEST['txtDesc']) ? check_input($_REQUEST['txtDesc'], $objDBCD14->dbh) : 0;
$sendType = isset($_REQUEST['sendType']) ? check_input($_REQUEST['sendType'], $objDBCD14->dbh) : 0;
$scheduleDate = isset($_REQUEST['scheduleDate']) ? check_input($_REQUEST['scheduleDate'], $objDBCD14->dbh) : '';
$scheduleTime = isset($_REQUEST['scheduleTime']) ? check_input($_REQUEST['scheduleTime'], $objDBCD14->dbh) : '';
$mobType = isset($_REQUEST['mobType']) ? check_input($_REQUEST['mobType'], $objDBCD14->dbh) : '';
$numbers = isset($_REQUEST['txtEmails']) ? check_input($_REQUEST['txtEmails'], $objDBCD14->dbh) : '';

if($sendType == 1){
	$scheduleDate = '';
}
else{
	$scheduleDate = $scheduleDate . ' ' . $scheduleTime;
}


if (isset($_POST['catType']))
{	
	if($cat == 1){
		$groupIds = $_POST['groupIds'];
	}
	else{
		$groupIds[] = 4;
	}
	if($groupIds){
		
		$groupIdsDb = implode(',',$groupIds);
		
		if($scheduleDate == '' || $scheduleDate == '1970-01-01'){
			//$scheduleDate = date('Y-m-d h:i');
		}
		
		if($scheduleDate != ''){
			$scheduleDate = date('Y-m-d H:i',strtotime($scheduleDate));
		}
		
		$uniqueNo = generatePin(8);
		foreach($groupIds as $groupIdSingle){
			
			$totalRecords = 0;
			if($groupIdSingle == 1){
				
				$rsCustomers = $objDBCD14->query("SELECT CustomerId, UserName, CONCAT(A.FirstName, ' ', A.LastName) AS Name, MerchantAccount FROM tbl_gf_customers A WHERE CustomerId != '' AND MerchantAccount = 1 AND IsOtpVerified = 1 ORDER BY A.FirstName ASC");
				$totalRecords = $objDBCD14->numRows($rsCustomers);
			}
			else if($groupIdSingle == 2){
				
				$rsCustomers = $objDBCD14->query("SELECT OrderPaymentId, Email, PayerEmail, CONCAT(FirstName, ' ', LastName) AS Name FROM tbl_gf_order_payments WHERE PayerEmail NOT IN (SELECT UserName FROM tbl_gf_customers) Group BY ShippingPhoneNo ORDER BY `OrderPaymentId` DESC");
				$totalRecords = $objDBCD14->numRows($rsCustomers);
			}
			else if($groupIdSingle == 3){
				
				$rsCustomers = $objDBCD14->query("SELECT Email, CONCAT(FName, ' ', LName) AS Name FROM tbl_gf_subscriptions Group BY Email");
				$totalRecords = $objDBCD14->numRows($rsCustomers);
			}				
			
			$objDBCD14->execute("INSERT INTO tbl_gf_schedule_messages (GroupIds, Description, ScheduleDate,Type,TotalRecords,UniqueId,Category,Numbers,MobType) VALUES ('$groupIdSingle', '$txtDesc', '$scheduleDate','$typeId','$totalRecords','$uniqueNo','$cat','$numbers','$mobType')");
		}
		
		if($scheduleDate){
			$message = 'Message has been schedule successfully on date ' . date('M d Y h:i',strtotime($scheduleDate));
		}
		else{
			$message = 'Message has been sent';
		}	
	}
	else{
		$messageError = 'Please Select group to send message';
	}
}
else{
	//$messageError = 'Please Select Group';
}


$name = '';
$enabled = 0;
$review = '';
$custEmail = '';
$rating = 5;
$schId = isset($_REQUEST['schId']) ? check_input($_REQUEST['schId'], $objDBCD14->dbh) : 0;

$del = isset($_REQUEST['del']) ? 1 : 0;
if($del == '1')
{
	$schId = isset($_REQUEST['schId']) ? check_input($_REQUEST['schId'], $objDBCD14->dbh) : 0;
	$objDBCD14->query("DELETE FROM tbl_gf_schedule_messages WHERE UniqueId = '$schId'");
	$message = $BE_GNRL_12;
}

$rsSchedules = $objDBCD14->query("SELECT * , GROUP_CONCAT(GroupIds) as GroupIds FROM tbl_gf_schedule_messages WHERE IsSent = 0 GROUP BY UniqueId ORDER BY ScheduleDate ASC");
$schedules = $objDBCD14->numRows($rsSchedules);


$rsSchedulesDeliv = $objDBCD14->query("SELECT * , GROUP_CONCAT(GroupIds) as GroupIds FROM tbl_gf_schedule_messages WHERE IsSent = 1 GROUP BY UniqueId ORDER BY ScheduleDate ASC");
$schedulesDeliv = $objDBCD14->numRows($rsSchedulesDeliv);


include 'bckdmenu.php';
?>
<style>
.d-none{
	display: none !important;
}
</style>
<div class="row">
	<div class="col-md-12">
		<h3 class="page-title"><? echo 'Messages'; ?></h3>
	</div>
</div>

<div class="row">
	<div class="col-md-12">
		<? if($message != '')
			 echo '<div class="alert alert-success">'.$message.'</div>'; ?>	
		<? if($messageError != '')
			 echo '<div class="alert alert-danger">'.$messageError.'</div>'; ?>	
		 
		<div class="tabbable tabbable-custom boxless">
			<ul class="nav nav-tabs">
				<li class="active">
					<a href="#tab_99" data-toggle="tab"><? echo $BE_LBL_380; ?></a>
				</li>
				<li class="">
					<a href="#tab_100" data-toggle="tab">Schedules</a>
				</li>
				<li class="">
					<a href="#tab_101" data-toggle="tab">Delivered</a>
				</li>
			</ul>
			<div class="tab-content">
				<div class="tab-pane active" id="tab_99">
					<? include 'whatsapp_tab_form.php'; ?>
				</div>

				<div class="tab-pane" id="tab_100">
					<? include 'whatsapp_tab_schedules.php'; ?>
				</div>

				<div class="tab-pane" id="tab_101">
					<? include 'whatsapp_tab_delivered.php'; ?>
				</div>
			</div>
		</div>
	</div>
</div>

	
<?php include 'footer.php'; ?>
<script>

	$('.limitedEmails').fadeOut();
	$('.storeDiv').fadeOut();
	$('.serviceDiv').fadeOut();
	
	$('.typeId').change(function() {
		if (this.value == '1') {
			$('.storeDiv').fadeOut();
			$('.serviceDiv').fadeOut();
		}
		else if (this.value == '2') {
			$('.storeDiv').fadeIn();
			$('.serviceDiv').fadeOut();
		}
		else if (this.value == '3') {
			$('.storeDiv').fadeOut();
			$('.serviceDiv').fadeIn();
		}
	});
	
	$('.catType').change(function() {
		if (this.value == '2') {
			$('.groupsDiv').fadeOut();
			$('.limitedEmails').fadeIn();
		}
		else if (this.value == '1') {
			$('.groupsDiv').fadeIn();
			$('.limitedEmails').fadeOut();
		}
	});
	
	$('input[type=radio][name=merType]').change(function() {
		if (this.value == '1') {
			$("#customerIds > option").prop("selected","selected");
			$("#customerIds").trigger("change");
		}
		else if (this.value == '0') {
			$("#customerIds > option").removeAttr("selected");
			$("#customerIds").trigger("change");
		}
	});
	
	 $(".sendType").change(function() {
		 
	   if ($(this).val() == 0) {
		   $('.scheduleDate').removeClass('d-none');
	   }
	   else {
		   $('.scheduleDate').addClass('d-none');
	   }
   });
   
	 $(".sendType").change(function() {
		 
		   if ($(this).val() == 0) {
			   $('.scheduleDate').removeClass('d-none');
		   }
		   else {
			   $('.scheduleDate').addClass('d-none');
		   }
	   });
	
   $('#templateId').click(function (event) {
	
		var id = $(this).val();
		$.ajax({
			url: "include/ajax/modules/spark_template.php",
			type: "POST",
			data: {
				id:id
			},
			success: function (response) {
				$('.desc').html(response);
				//showStickyErrorToast(response, '', 'success');
			}
		});
	});

    $( function() {
		$( "#datepicker" ).datepicker({ dateFormat: 'yy-mm-dd' });
	  } );
   
</script>


<script type="text/javascript" src="../assets/plugins/ckeditor/ckeditor.js"></script>