<!-- BEGIN FOOTER -->
<div class="footer">
	<div class="footer-inner">
    	<? echo $COPY_RIGHTS; ?>
	</div>
	<div class="footer-tools">
		<span class="go-top">
			<i class="fa fa-angle-up"></i>
		</span>
	</div>
</div>
<!-- END FOOTER -->
<!-- BEGIN JAVASCRIPTS(Load javascripts at bottom, this will reduce page load time) -->
<!-- BEGIN CORE PLUGINS -->
<!--[if lt IE 9]>
<script src="../assets/plugins/respond.min.js"></script>
<script src="../assets/plugins/excanvas.min.js"></script> 
<![endif]-->
<script language="JavaScript" src="include/js/functions.js?v=<?=rand_string(5);?>" type="text/javascript"></script>
<!--<script language="JavaScript" src="js/jquery.js" type="text/javascript"></script>-->

<!--<script src="../assets/plugins/jquery-1.10.2.min.js" type="text/javascript"></script>-->
<!--<script src="../assets/plugins/jquery-migrate-1.2.1.min.js" type="text/javascript"></script>-->
<script src="../assets/plugins/bootstrap/js/bootstrap.min.js" type="text/javascript"></script>
<!--<script src="../assets/plugins/bootstrap/js/bootstrap2-typeahead.min.js" type="text/javascript"></script>-->
<script src="../assets/plugins/bootstrap-hover-dropdown/twitter-bootstrap-hover-dropdown.min.js" type="text/javascript"></script>
<script src="../assets/plugins/jquery-slimscroll/jquery.slimscroll.min.js" type="text/javascript"></script>
<script src="../assets/plugins/jquery.blockui.min.js" type="text/javascript"></script>
<script src="../assets/plugins/jquery.cokie.min.js" type="text/javascript"></script>

<?php
$currentFile = $_SERVER['SCRIPT_NAME']; // or $_SERVER['PHP_SELF']
$parts = explode('/', $currentFile);
$filename = end($parts);

if($filename != 'store_merchant_reports.php'){ ?>
	<script src="../assets/plugins/uniform/jquery.uniform.min.js" type="text/javascript"></script>
<?php } ?>

<!-- END CORE PLUGINS -->

<!-- BEGIN PAGE LEVEL PLUGINS -->
<script type="text/javascript" src="../assets/plugins/fuelux/js/spinner.min.js"></script>
<!--<script type="text/javascript" src="../assets/plugins/bootstrap-fileupload/bootstrap-fileupload.js"></script>-->
<!--<script type="text/javascript" src="../assets/plugins/bootstrap-wysihtml5/wysihtml5-0.3.0.js"></script>-->
<!--<script type="text/javascript" src="../assets/plugins/bootstrap-wysihtml5/bootstrap-wysihtml5.js"></script>-->
<script type="text/javascript" src="../assets/plugins/bootstrap-datepicker/js/bootstrap-datepicker.js"></script>
<script type="text/javascript" src="../assets/plugins/bootstrap-datetimepicker/js/bootstrap-datetimepicker.js"></script>
<!--<script type="text/javascript" src="../assets/plugins/clockface/js/clockface.js"></script>-->
<!--<script type="text/javascript" src="../assets/plugins/bootstrap-daterangepicker/moment.min.js"></script>-->
<!--<script type="text/javascript" src="../assets/plugins/bootstrap-daterangepicker/daterangepicker.js"></script>-->
<script type="text/javascript" src="../assets/plugins/bootstrap-colorpicker/js/bootstrap-colorpicker.js"></script>
<script type="text/javascript" src="../assets/plugins/bootstrap-timepicker/js/bootstrap-timepicker.js"></script>
<script type="text/javascript" src="../assets/plugins/jquery-inputmask/jquery.inputmask.bundle.min.js"></script>
<script type="text/javascript" src="../assets/plugins/jquery.input-ip-address-control-1.0.min.js"></script>
<script type="text/javascript" src="../assets/plugins/jquery-multi-select/js/jquery.multi-select.js"></script>
<script type="text/javascript" src="../assets/plugins/jquery-multi-select/js/jquery.quicksearch.js"></script>
<script src="../assets/plugins/jquery.pwstrength.bootstrap/src/pwstrength.js" type="text/javascript"></script>
<script src="../assets/plugins/jquery-tags-input/jquery.tagsinput.min.js" type="text/javascript"></script>
<!--<script src="../assets/plugins/bootstrap-markdown/js/bootstrap-markdown.js" type="text/javascript"></script>-->
<!--<script src="../assets/plugins/bootstrap-markdown/lib/markdown.js" type="text/javascript"></script>-->
<script src="../assets/plugins/bootstrap-maxlength/bootstrap-maxlength.min.js" type="text/javascript"></script>
<script src="../assets/plugins/bootstrap-touchspin/bootstrap.touchspin.js" type="text/javascript"></script>



<script src="../assets/plugins/bootstrap-switch/static/js/bootstrap-switch.min.js" type="text/javascript"></script>
<!-- END PAGE LEVEL PLUGINS -->

<script type="text/javascript" src="../assets/plugins/select2/select2.min.js"></script>



<!-- BEGIN PAGE LEVEL SCRIPTS -->
<script src="../assets/scripts/app.js" type="text/javascript"></script>
<script src="../assets/scripts/index.js" type="text/javascript"></script>
<script src="../assets/scripts/tasks.js" type="text/javascript"></script>
<script src="../assets/plugins/bootstrap-toastr/toastr.min.js"></script>
<script src="../assets/scripts/ui-toastr.js"></script>

<script src="../template1/js/bootstrap-notify.min.js" ></script>
<!-- Pusher -->
<script src="https://js.pusher.com/4.0/pusher.min.js"></script>
	
<?php

	$_SESSION['time_tracking_status'] = 1;

	$timeTrackingStatus = $_SESSION['time_tracking_status'];
	$user_id			=  $_SESSION['PMNT_WB_BckId'];

?>
<script>

    var timeTrackingStatus = '<?php echo $timeTrackingStatus; ?>';
    var user_id = '<?php echo $user_id; ?>';
	
    if(user_id != '' && timeTrackingStatus != ''|| timeTrackingStatus == 0){
        sessionStorage.setItem('user_id',user_id);
        sessionStorage.setItem('timeTrackingStatus',timeTrackingStatus);
    }
    $(document).ready(function() {

        var timerInterval;
        var startTime;
        var stopTime;
        // Store the start time in a session storage

        // Start the timer
        function startTimer() {
            startTime = new Date();
            if (!sessionStorage.getItem('startTime')) {
                sessionStorage.setItem('startTime', startTime.toISOString());
            }
            timerInterval = setInterval(updateTimer, 1000);
        }

        // Stop the timer and send the stop time
        function stopTimer() {
            stopTime = new Date();
            clearInterval(timerInterval);
            if(sessionStorage.getItem('startTime') != ''){
                startTime=sessionStorage.getItem('startTime');
            }
            $.ajax({
                type: "POST",
                url: "include/ajax/modules/timetrack.php",
                data: {
                    requestType: "stop",
                    // startTime: startTime.toISOString(),
                    startTime: startTime,
                    stopTime: stopTime.toISOString()
                },
                success: function(response) {
                    console.log("Timer stopped.");
                    sessionStorage.removeItem('startTime');
                    sessionStorage.removeItem('user_id');
                    sessionStorage.removeItem('timeTrackingStatus');
                }
            });
        }

        // Update the timer display
        function updateTimer() {
            var currentTime = new Date();
            var elapsedTime = Math.floor((currentTime - startTime) / 1000);
            var minutes = Math.floor(elapsedTime / 60);
            var seconds = elapsedTime % 60;

            //$("#timer").text("Time Elapsed: " + minutes + " minutes " + seconds + " seconds");

            // Stop the timer after 5 minutes of inactivity
            if (elapsedTime >= 300) {
                stopTimer();
            }
        }
        if(sessionStorage.getItem('timeTrackingStatus') != '' && sessionStorage.getItem('timeTrackingStatus')  == 1){
        // Start the timer when the page is loaded
        startTimer();

        // Reset the timer when the user performs any activity on the page
        $(document).on("mousemove keydown", function() {
            clearInterval(timerInterval);
            startTimer();
        });
        }
        if(sessionStorage.getItem('timeTrackingStatus') != '' && sessionStorage.getItem('timeTrackingStatus')  == 0 && sessionStorage.getItem('user_id') != ''){
            stopTimer();
        }
    });
</script>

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
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootbox.js/4.4.0/bootbox.min.js"></script>

<!-- END PAGE LEVEL SCRIPTS -->
<script>

var url = "<?php echo $actual_link = "https://$_SERVER[HTTP_HOST]"; ?>";
var link = 'include/ajax/modules/generate_token.php';
function connectTelegram() {
	
	$.post(link, function(token){
		bootbox.alert({
			title: "Connect Telegram",
			message: token,
		});
	});
	return false;
}

jQuery(document).ready(function() {       
   // initiate layout and plugins
   App.init();
   UIToastr.init();

/*   Index.init();
   Index.initJQVMAP(); // init index page's custom scripts
   Index.initCalendar(); // init index page's custom scripts
   Index.initCharts(); // init index page's custom scripts
   Index.initChat();
   Index.initMiniCharts();
   Index.initDashboardDaterange();
   Index.initIntro();
   Tasks.initDashboardWidget();*/
});
function showStickyErrorToast(message, title, type) {
	toastr.options = {
	  "closeButton": true,
	  "debug": false,
	  "positionClass": "toast-top-right",
	  "onclick": null,
	  "showDuration": "1000",
	  "hideDuration": "1000",
	  "timeOut": "5000",
	  "extendedTimeOut": "1000",
	  "showEasing": "swing",
	  "hideEasing": "linear",
	  "showMethod": "fadeIn",
	  "hideMethod": "fadeOut"
	};
	
	var $toast = toastr[type](message, title); // Wire up an event handler to a button in the toast, if it exists
	$toastlast = $toast;
}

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

	
	
</script>


</body>
<!-- END BODY -->
</html>
<? $objDBCD14->close(); ?>