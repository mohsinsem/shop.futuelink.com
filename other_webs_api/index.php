<form name="frmMyOrder" id="frmMyOrder" action="https://shop.futuelink.com/shop-product-pv.php" method="post">
<input type="hidden" name="business" value="otherwebstest@test.com">
<input type="hidden" name="ak" value="X8M9-E8Y0-J0P2-Y2I6-U5C0">
<input type="hidden" name="invId" value="<?php echo time(); ?>">
<input type="hidden" name="amount" value="5.00">
<input type="hidden" name="uEmail" value="otherwebstest@test.com">
<input type="hidden" name="uName" value="developer">
<input type="hidden" name="currency" value="USD">
<input type="hidden" name="cancelurl" value="">
<input type="hidden" name="successurl" value="">
<input type="hidden" name="token" value="<?php echo date('ymdhis'); ?>">
<input type="hidden" name="futuelink" value="1">
<input type="submit" class="btn btn-success  btn-primary paymentbtn paymentbtn" value="Pay Now">
</form>

