<?php 
	require('include/php/startsession.php');
	include 'header_includes.php';
	include 'shop-header.php';
	
	$paymentId	= 233352;
	verifyMaxmindBkup($paymentId,$objDBCD14);
	
?>