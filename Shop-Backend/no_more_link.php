<?php
require('include/php/startsession.php');
include 'header_includes.php';
include 'shop-header.php';
?>
<style>
.swal2-popup{
	width: 400px !important;
	font-size: 16px !important; 
}
</style>
<link rel="shortcut icon" href="<?php echo @$BASE_URL.'template1/newTheme/images/favicon.png?v=1.4'; ?>" type="image/x-icon" />
<title>FutueLink</title>
<script src="https://code.jquery.com/jquery-2.2.4.min.js"integrity="sha256-BbhdlvQf/xTY9gja0Dq3HiwQF8LaCRTXxZKRutelT44="crossorigin="anonymous"></script> 
<link rel="stylesheet" href="https://mophy.dexignzone.com/laravel/demo/vendor/sweetalert2/dist/sweetalert2.min.css">	
<script src="https://mophy.dexignzone.com/laravel/demo/vendor/sweetalert2/dist/sweetalert2.min.js" type="text/javascript"></script>
<script src="https://mophy.dexignzone.com/laravel/demo/js/plugins-init/sweetalert.init.js" type="text/javascript"></script>

<script type="text/javascript">
	setTimeout(function(){ 
	<? if(isset($_GET['status']) && $_GET['status'] == 2){ ?>
		swal({
			title: 'Invoice Paid',
			text: '',
			html: 'This Invoice is Paid and, link is no more available',
			type: 'success'
		});
	<? }else if(isset($_GET['status']) && $_GET['status'] == 5){ ?>	
		swal({
			title: 'Invoice In Review',
			text: '',
			html: 'This Invoice is in Review and, link is no more available',
			type: 'success'
		}); 
	<? } ?>	
	}, 1000);
</script>	