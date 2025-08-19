<?php if(!$_SESSION['GSM_FUS_ECustomerId'] || $_SESSION['GSM_FUS_ECustomerId'] == '') { ?>
		<script>document.location = "<? echo $BASE_URL;?>shop/login?msg=1";</script>
<?php } ?>
