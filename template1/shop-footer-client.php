<?
	$_SESSION['client_last_visited_'.$_SESSION['GSM_FUS_ECustomerId']] = $_SERVER['REQUEST_URI'];
	
	$rsTckts = $objDBCD14->query("SELECT Count(TicketId) as 'unSeenCount', ReadByClient, IsNotification, TicketNo, TicketId, Name, F.UserName, CONCAT(F.FirstName, ' ', F.LastName) AS ClientName, A.StatusId, Message, Subject, DtTm, A.IP, TcktStatus, ByAdmin FROM tbl_gf_tckt_status B, tbl_gf_tickets A LEFT JOIN tbl_gf_customers F ON (A.UserId = F.CustomerId) WHERE A.StatusId = B.TcktStatusId AND A.UserId = '".$_SESSION['GSM_FUS_ECustomerId']."' AND ReadByClient = 0  AND Aid = 1 GROUP BY TicketNo ORDER BY TicketId DESC LIMIT 60");
	$totalReplies = $objDBCD14->numRows($rsTckts);
?>

<div class="modal fade bd-example-modal-md" tabindex="-1" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-md">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" style="height: 20px;">
				</h5>
				<button type="button" class="close" data-dismiss="modal"><span>&times;</span>
				</button>
			</div>
			<div class="modal-body" style="min-height:200px">
				<!-- TESTIMONIALS -->
				<section class="testimonials">
					<div class="container">

					  <div class="row">
						<div class="col-sm-12">
							<h2 class="text-center">Notifications Details</h2>
						  <div id="customers-testimonials" class="owl-carousel">
							<!--TESTIMONIAL 1 -->
							<? 
							if($totalReplies > 0){
								while($row = $objDBCD14->fetchNextObject($rsTckts)){ 
								$dtTm = explode(' ', $row->DtTm); ?>
									<div class="item itemNotification">
									  <? 
										echo $html = '<div class="shadow-effect">
												<img class="img-circle" src="'.@$BASE_URL.$LOGO_PATH.'" alt="">
												<p>'.strip_tags($row->Message).'</p>
											  </div>
											<div class="testimonial-name">'.$row->Subject.'</div>';
									  ?>
									</div>
									
							<? } } ?>		
							<!--END OF TESTIMONIAL 1 -->
						  </div>
						</div>
					  </div>
					  </div>
					</section>
					<!-- END OF TESTIMONIALS -->
			</div>
			<div class="modal-footer">
				<a href="javascript:void(0);" style=" background: #ffc000; color: #000; border: 1px solid #ffc000 !important" class="readMsg text-center btn btn-primary">I understand</a>
			</div>
		</div>
	</div>
</div>
		
        <!--**********************************
            Footer start
        ***********************************-->
        <div class="footer">
            <div class="copyright">
            </div>
        </div>
        <!--**********************************
            Footer end
        ***********************************-->

		<!--**********************************
           Support ticket button start
        ***********************************-->

        <!--**********************************
           Support ticket button end
        ***********************************-->


    </div>
    <!--**********************************
        Main wrapper end
    ***********************************-->

    <!--**********************************
        Scripts
    ***********************************-->
    <!-- Required vendors -->
    <script src="<? echo $BASE_URL;?>template1/newTheme/vendor/global/global.min.js"></script>
	<script src="<? echo $BASE_URL;?>template1/newTheme/vendor/bootstrap-select/dist/js/bootstrap-select.min.js"></script>
	<script src="<? echo $BASE_URL;?>template1/newTheme/vendor/chart.js/Chart.bundle.min.js"></script>
    <script src="<? echo $BASE_URL;?>template1/newTheme/js/custom.min.js"></script>
	<script src="<? echo $BASE_URL;?>template1/newTheme/js/deznav-init.js"></script>
	<script src="<? echo $BASE_URL;?>template1/newTheme/vendor/owl-carousel/owl.carousel.js"></script>		
	<script language="javascript" src="<? echo $BASE_URL;?>include/js/functions.js?v=<? echo rand_string(5);?>"></script>
	<!-- Chart piety plugin files -->
    <script src="<? echo $BASE_URL;?>template1/newTheme/vendor/peity/jquery.peity.min.js"></script>
	
	<!-- Apex Chart 
	<script src="<? //echo $BASE_URL;?>template1/newTheme/vendor/apexchart/apexchart.js"></script>
	-->
	<!-- Dashboard 
	<script src="<? //echo $BASE_URL;?>template1/newTheme/js/dashboard/dashboard-1.js"></script>
	-->
	<script src="<? echo $BASE_URL;?>template1/newTheme/js/dashboard/my-wallet.js"></script>
	<script type="text/javascript" src="<? echo $BASE_URL;?>js/jquery.fancybox.js?v=2.1.5"></script>
	<script type="text/javascript" src="<? echo $BASE_URL;?>template1/js/custom.js?v=2.1.6"></script>
	<script src="<? echo $BASE_URL;?>libraries/jquery-validation-1.19.1/dist/jquery.validate.js"></script>
	<script src="<? echo $BASE_URL;?>libraries/jquery.number.js"></script>
	<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
	
	<script src="<? echo $BASE_URL;?>template1/js/bootstrap-notify.min.js" ></script>
	
	<script>
		$(document).ready(function() {
		$('[data-toggle="tooltip"]').tooltip();
		});
	</script>
	
	<? if(isset($_REQUEST['popup']) && $_REQUEST['popup'] == 1){ 
		$link = $BASE_URL.'shop/account';
		?>
		<link rel="stylesheet" href="<? echo $BASE_URL;?>template1/vendor/sweetalert2/dist/sweetalert2.min.css">	
		<script src="<? echo $BASE_URL;?>template1/vendor/sweetalert2/dist/sweetalert2.min.js" type="text/javascript"></script>
		<script>
			swal({
				title: 'Complete your profile',
				text: "",
				type: "success"
			}).then(function() {
				window.location = "<? echo $link; ?>";
			});
		</script>
	<? } ?>
	
	<? if(isset($showMobPopup) && $showMobPopup == 1 && basename($_SERVER["SCRIPT_FILENAME"], '.php') != 'shop-account'){ 
		$link = $BASE_URL.'shop/account';
		?>
		<link rel="stylesheet" href="<? echo $BASE_URL;?>template1/vendor/sweetalert2/dist/sweetalert2.min.css">	
		<script src="<? echo $BASE_URL;?>template1/vendor/sweetalert2/dist/sweetalert2.min.js" type="text/javascript"></script>
		<script>
			swal({
				title: 'Please Fill your mobile number with country selection.',
				text: "",
				type: "success"
			}).then(function() {
				window.location = "<? echo $link; ?>";
			});
		</script>
	<? } ?>

	<script>
		
		// Enable pusher logging - don't include this in production
		Pusher.logToConsole = true;

		var pusher = new Pusher('480f877bb240a3294831', {
		  cluster: 'ap4',
		  encrypted: true
		});
		
		
		var channel = pusher.subscribe('my-channel');
		channel.bind('facebook-chat-<? echo $_SESSION['GSM_FUS_ECustomerId']; ?>', function(data) {
			//alert(data.message);
			$.notify({
				// options
				icon: 'glyphicon glyphicon-warning-sign',
				title: 'New Message for Order # '+data.order_id+' <br/>',
				message:   ' ' + data.message 
			},{
				// settings
				element: 'body',
				position: null,
				type: "success",
				icon:"bell",
				blur: 0.2, 
				delay: 0,
				allow_dismiss: true,
				newest_on_top: false,
				showProgressbar: false,
				placement: {
					from: "top",
					align: "right"
				},
				offset: 20,
				spacing: 10,
				z_index: 99999999,
				delay: 5000,
				timer: 10000,
				url_target: '_blank',
				mouse_over: null,
				animate: {
					enter: 'animated fadeInDown',
					exit: 'animated fadeOutUp'
				},
				onShow: null,
				onShown: null,
				onClose: null,
				onClosed: null,
				icon_type: 'class',
				template: '<div data-notify="container" class="col-xs-11 col-sm-4 alert alert-{0}" role="alert">' +
					'<button type="button" aria-hidden="true" class="close" data-notify="dismiss">×</button>' +
					'<span data-notify="icon"></span> ' +
					'<span data-notify="title">{1}</span> ' +
					'<span data-notify="message">{2}</span>' +
					'<div class="progress" data-notify="progressbar"></div>' +
				'</div>' 
			});
		});
	</script>
	
	<script>
	
		$(document).ready(function($) {
			"use strict";
			//  TESTIMONIALS CAROUSEL HOOK
			$('#customers-testimonials').owlCarousel({
				loop: true,
				center: true,
				items: 1,
				margin: 0,
				autoplay: false,
				dots:false,
				autoplayTimeout: 8500,
				smartSpeed: 450,
				navText: ['<a class="prev_slide showSlider" href="javascript:void(0)"><i class="ti-arrow-left"></i></a>','<a class="next_slide showSlider" href="javascript:void(0)"><i class="ti-arrow-right"></i></a>'],
				responsive: {
				  0: {
					items: 1
				  },
				  768: {
					items: 1
				  },
				  1170: {
					items: 1
				  }
				}
			});
		});
		
	  $( function() {
		$( ".datepicker" ).datepicker({ dateFormat: 'yy-mm-dd' });
	  } );
	</script>
	<script type="text/javascript">
		<? if (isset($_SERVER) && isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD']=='POST'){ ?>
			$(document).ready(function () {
				$(document).on("keydown", function(e) {
					e = e || window.event;
					if (e.ctrlKey) {
						var c = e.which || e.keyCode;
						if (c == 82) {
							 e.preventDefault();
							e.stopPropagation();
						}
					}
				});
			});
		<? } ?>

		var site_url = '<? echo $BASE_URL; ?>';
		
		$(document).ready(function() {
			$('#txtCredits').keyup(function () { 
				this.value = this.value.replace(/[^0-9\.]/g,'');
			});
			/*
			 *  Simple image gallery. Uses default settings
			 */
			$('.fancybox').fancybox();
			/*
			 *  Different effects
			 */
		});
	</script>
	<script>
		function carouselReview(){
			/*  testimonial one function by = owl.carousel.js */
			/*  testimonial one function by = owl.carousel.js */
			jQuery('.testimonial-one').owlCarousel({
				loop:true,
				margin:10,
				nav:false,
				center:true,
				dots: false,
				navText: ['<i class="fa fa-caret-left"></i>', '<i class="fa fa-caret-right"></i>'],
				responsive:{
					0:{
						items:2
					},
					400:{
						items:3
					},	
					700:{
						items:5
					},	
					991:{
						items:6
					},			
					
					1200:{
						items:4
					},
					1600:{
						items:5
					}
				}
			})	
		}
		
		jQuery(window).on('load',function(){
			setTimeout(function(){
				carouselReview();
			}, 1000); 
		});
	</script>
	
	<link rel="stylesheet" href="<? echo $BASE_URL;?>template1/vendor/sweetalert2/dist/sweetalert2.min.css">	
	
	<!-- Commenting this because its not working with ajax call -->
	<!-- <script src="<? echo $BASE_URL;?>template1/vendor/sweetalert2/dist/sweetalert2.min.js" type="text/javascript"></script> -->

	<script src=" https://cdn.jsdelivr.net/npm/sweetalert2@11.10.0/dist/sweetalert2.all.min.js "></script>

	<script src="<? echo $BASE_URL;?>template1/newTheme/vendor/select2/js/select2.full.min.js"></script>
    <script src="<? echo $BASE_URL;?>template1/newTheme/js/plugins-init/select2-init.js"></script>

	<script>
		
		function confirmDeleteTelegram() {

			Swal.fire({
			title: "Are you sure you want to de-activate Telegram?",
			type: "warning",
			showCancelButton: true,
			confirmButtonColor: "#DD6B55",
			confirmButtonText: "Yes, de-activate it!",
			closeOnConfirm: false
			}).then((result) => {
			if (result.isConfirmed){
				$.ajax({
				url: "<?php echo $BASE_URL; ?>include/ajax/modules/ajxremovetelegram.php",
				type: "POST",
				dataType: "html",
				success: function (data) {
					
					Swal.fire({
					title: "Done!",
					text: "Telegram has been succesfully removed!",
					icon: "success"
					});

					setTimeout(function() {
					location.reload();
					}, 3000);
				}
				});
			}
			});

			}
</script>

<!-- check store informations -->



<?php if($_SESSION['GSM_FUS_ECustomerId'] || $_SESSION['GSM_FUS_ECustomerId'] != '') { 
	// Check call is needed to send for countries.

		$currentFileName = basename ($_SERVER['PHP_SELF']);

		$rowCustomer = $objDBCD14->queryUniqueObject("SELECT MerchantAccount,StoreConcatLink,IsDisableMerchantStore,IsSentStoreLinkEmail,CustomerId, StoreLocation, UserName, FirstName, LastName, AllowProfileChanges, WebLink,StoreBrandName FROM tbl_gf_customers WHERE CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."' && IsDisableMerchantStore = 0");
		if (isset($rowCustomer->UserName) && $rowCustomer->UserName != '' && $currentFileName != 'shop-account.php'){

			// check if Store is allowed if yes then check locations
						
			$rsCountriesPr 		= $objDBCD14->query('SELECT * FROM tbl_gf_country_services_provider WHERE CustId = ' . $_SESSION['GSM_FUS_ECustomerId']);
			$countCountriesPr 	= $objDBCD14->numRows($rsCountriesPr);
			$arraySelected 		= array();

			if($countCountriesPr > 0){
				while($rowCtr = $objDBCD14->fetchNextObject($rsCountriesPr)){
					$arraySelected[] = $rowCtr->CtryId;
				}
			}
			if(empty($arraySelected)){
				$link = $BASE_URL.'shop/account#countries';
	?>

		<script>
			Swal.fire({
				title: 'Dear <? echo $rowCustomer->FirstName . ' ' . $rowCustomer->LastName; ?>',
				html: "As part of our ongoing efforts to ensure the better services of our platform, we are requesting that you update the country locations associated with your account. </br> </br>  This will help us provide better service and comply with international regulations. Please go to your account and add countries where you want to provide services.",
				type: "success",
				confirmButtonText: 'Go to profile'
			}).then(function() {
				window.location = "<? echo $link; ?>";
			});
		</script>

		
<? } } }  ?>

</body>
</html>