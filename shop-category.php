<?php

// Not in use this.
exit;

require('include/php/startsession.php');
if($_SESSION['EMerchantAccount'] != '1')
{
	//echo "<script>window.location = '".$BASE_URL."shop/orders'</script>";
}
include 'header_includes.php';
include('include/php/checkshopexpiry.php');
include 'shop-header.php';

$userId = $_SESSION['GSM_FUS_ECustomerId'];

$rwCust = $objDBCD14->queryUniqueObject("SELECT StoreConcatLink,IsDisableMerchantStore,MerchantAccount FROM tbl_gf_customers WHERE CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."'");
$isMerchant = $rwCust->MerchantAccount;
$storeName = $rwCust->StoreConcatLink;
$isDisableMerchantStore = $rwCust->IsDisableMerchantStore;

$rs = $objDBCD14->query("SELECT CategoryId, Category, DisableCategory FROM tbl_gf_category WHERE ArchivedCategory = '0' AND IsMerchantPanelOnly = '$userId' ORDER BY OrderBy");
$totalRecords = $objDBCD14->numRows($rs);

include "template$THEME/shop-category.php";
include 'footer.php';
?>