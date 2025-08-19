<?php if(!$_SESSION['SupplierId'] || $_SESSION['SupplierId'] == '') { ?>
		<script>document.location = "supplier.php?msg=1";</script>
<?php } ?>
