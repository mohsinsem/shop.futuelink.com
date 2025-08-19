<?php if(!$_SESSION['GSM_FUS_UserId'] || $_SESSION['GSM_FUS_UserId'] == '') { ?>
		<script>document.location = "login.php?msg=1";</script>
<?php } ?>
