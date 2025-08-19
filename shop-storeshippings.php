<?php
require('include/php/startsession.php');
include 'header_includes.php';
include('include/php/checkshopexpiry.php');
include 'shop-header.php';

$isRetail = 0;
$customerId = $_SESSION['GSM_FUS_ECustomerId'];	
  
$rsDataStoreShippingMethods = $objDBCD14->query("SELECT * FROM `tbl_gf_shipping_method` WHERE CustomerId = '$customerId' ORDER BY MethodId DESC");
$countStoreShippings = $objDBCD14->numRows($rsDataStoreShippingMethods);

	
include "template$THEME/shop-storeshippings.php";
include 'footer.php';
?>