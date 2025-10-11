<?php 
   require('include/php/startsession.php');
   include 'header_includes.php';
   include 'shop-header.php';
   
   if (isset($_POST['id'])) {

   $id = isset($_REQUEST['id']) ? $purifier->purify(check_input($_REQUEST['id'], $objDBCD14->dbh)) : 0;
   
   // $storeId will deal as store Id
  

   $storeId = isset($_REQUEST['storeId']) ? $purifier->purify(check_input($_REQUEST['storeId'], $objDBCD14->dbh)) : 0;
   $title_detail = $img_detail = $desc_detail = $imgURL = $thisProdURL = '';
   $rating = '5';
      $images = array();
  
   if (is_numeric($id) && is_int((int)$id)) {

		$rs_detail = $objDBCD14->queryUniqueObject("SELECT S.Id as 'ServiceStatusId' , S.ServiceStatus, A.* FROM tbl_gf_store_services A, tbl_gf_store_services_cat B , tbl_gf_store_services_status S WHERE A.Id = B.StoreServiceId AND A.Status = S.Id AND IsDisabled = 0 AND Status = 2 AND A.Id = '$id' GROUP BY  A.Id ORDER BY A.Id");
   }
   else{

		$rs_detail = $objDBCD14->queryUniqueObject("SELECT S.Id as 'ServiceStatusId' , S.ServiceStatus, A.* FROM tbl_gf_store_services A, tbl_gf_store_services_cat B , tbl_gf_store_services_status S WHERE A.Id = B.StoreServiceId AND A.Status = S.Id AND IsDisabled = 0 AND Status = 2 AND A.Slug = '$id' GROUP BY  A.Id ORDER BY A.Id");
   }
  
   //A.CustId = '$customerId' AND   
   
   $rowSettings = $objDBCD14->queryUniqueObject('SELECT StoreDefaultImage FROM tbl_gf_email_settings WHERE Id = 1');
   $defaultImg = $rowSettings->StoreDefaultImage;

   if (isset($rs_detail->ServiceTitle) && $rs_detail->ServiceTitle != '')
   {
    	$storeId = $rs_detail->CustId;
    	$minQty = $rs_detail->MinQty;
    	$maxQty = $rs_detail->MaxQty;
    	$prodId = $rs_detail->Id;
    	$delTime = $rs_detail->DeliveryTime;
    	$prodName = stripslashes($rs_detail->ServiceTitle);
		$prodDesc =  stripslashes($rs_detail->Description);
	    $shortDesc = stripslashes($rs_detail->ShortDetails);
		$prodPrice = roundMe($rs_detail->Price);
    	$apiId = $rs_detail->APIId;
    	$apiServiceId = $rs_detail->APIServiceId;
		$serviceType = $rs_detail->ServiceType;		
		
		$prodImg = $BASE_URL.$UPLOAD_FOLDER.$THEME.'/'.$defaultImg;
		if(str_replace(' ','',$rs_detail->Pic)){
			$prodImg = $BASE_URL.$UPLOAD_FOLDER.$THEME.'/'.$rs_detail->Pic;	
		}
		
		$rsFields = $objDBCD14->query("SELECT A.* FROM tbl_gf_custom_store_fields A WHERE StoreServiceId = '$prodId' AND ParentId = 0 ORDER BY Id ASC");
		$totalFields = $objDBCD14->numRows($rsFields);
		
		
		$rsAvg = $objDBCD14->queryUniqueObject("SELECT AVG(Rate) as 'Average' FROM tbl_gf_customer_reviews cr 
		LEFT JOIN tbl_gf_store_orders so on cr.OrderId = so.Id 
		LEFT JOIN tbl_gf_order_payments op on op.OrderPaymentId = cr.InvoiceId 
		LEFT JOIN tbl_gf_store_order_items oi on oi.OrderId = so.Id 
		WHERE Type = 2 AND oi.ServiceId = '$id'");
		
		$average = ($rsAvg->Average ? $rsAvg->Average : '0');
   }
   
   
   ?>
<style>
.modalContainer .product_detail .showimg{
	height: auto;
}
.product_detail .form-control{
	width: 100%;
	max-width: 100%;
	text-align: left !important;
}

.modelBtns #qty-input-3 {
	max-width: 70px;
    height: 30px;
}
.modelBtns .cartQtyMinus , .modelBtns .cartQtyPlus {
    width: 30px;
    height: 30px;
    border-radius: 3px;
    border: 1px solid #cdcdd1;
    background: #f0f0f9;
    color: #75757a;
    font-size: 18px;
    text-align: center;
    line-height: 0px;
    transition: all 0.3s linear;
}
.divDescription{
	padding: 20px 30px;
	margin-top: 20px;
}
.productName{
	opacity: 0;
}
.heading-title {
    color: #fff !important;
    text-align: left;
    padding: 5px 20px;
    border-radius: 6px;
    font-size: 20px !important;
    text-shadow: 1px 1px 1px rgb(0 0 0 / 17%);
    text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.3);
    text-transform: uppercase;
    letter-spacing: 2px;
    /* box-shadow: 0 2px 6px rgb(254 199 57) !important; */
    width: fit-content !important;
    background: #1d4293;
}
</style>
<form method="post" class="cart cartWeb" action="" onsubmit="return false">
<div class="container modalContainer">
    <section class="wrapper product_detail pt-2 pb-2">
        <div class="row">
            <div class="col-lg-5 col-md-12 col-12 col-xl-5">
                <div class="">
                    <? 
					
					$qty = ($minQty > 1 ? $minQty : 1);
					if(isset($_SESSION["CART_PRODUCTS_STORE".$storeId][$prodId]["productQty"])){
						$qty = $_SESSION["CART_PRODUCTS_STORE".$storeId][$prodId]["productQty"];
						
					}
				   
					if($prodImg != ''){
					?>
						<div class="text-center">
							<img class="" style=" width: 100%; min-height: 170px; max-height: 220px; max-width: 250px;" src="<? echo $prodImg; ?>" alt="" />
						</div>
					<? } ?>
				</div>
            </div>
            <div class="col-lg-7 col-md-12 col-12 col-xl-7 mt-lg-0 mt-4">
                <div>
                    
					<h1  class="text-blue font-weight-normal pricing position-relative font-family" style="font-size: 1.7rem; font-weight: 500 !important;     text-shadow: 1px 1px 1px rgb(24 56 125);"> <? echo $prodName; ?></h1>
					<span class="text-info" style="color: #23232399 !important; background: #aeaeae1a; padding: 4px 10px;"><strong><? echo $serviceType == 1 ? 'Digital' : 'Physical'; ?> </strong></span>

					<div class="ratings mt-2">
                        <div id="rateYoPopUp" style="margin: 0px !important; float: none !important; top: 0px !important;"></div> 
                    </div>
					

                    <h3 class="text-blue font-weight-normal pricing position-relative font-family mt-3" style="font-size: 1.4rem; font-weight: 500 !important;">Price: <? echo $_SESSION['CurrencySymbol'].''.$prodPrice; ?> 
					</h3>

					<? if($minQty > 0 && $maxQty > 0){ ?>
						<span class="text-danger delTime" style="color: #23232399 !important; background: #aeaeae1a;">Quantity: (<? echo ($minQty .' - ' . $maxQty)?>)</span>
					<? } ?>
					
					
					<? if($delTime != ''){ ?>
						<span class="" style="color: #23232399; font-weight: 500; background: #aeaeae1a; padding: 4px 10px;"><i class="fa fa-truck"></i> Delivery Time: <? echo $delTime; ?></span>
					<? } ?>
					
						
					<!-- <div class="divDescription">	
						<? echo $prodDesc; ?>
                    </div> -->
					
				   <div class="mt-3"></div>

				  <input type="hidden" name="id" value="<? echo $prodId; ?>" />
				  <input type="hidden" name="storeId" value="<? echo $storeId; ?>" />
                  <div class="row">
                     <?
                        $i = 1;
                        while($row = $objDBCD14->fetchNextObject($rsFields)) { ?>
						 <div class="col-md-6">
							<label style="font-size: 16px;"><? echo $row->FieldName; ?>: *</label>
							
							<? if($row->FieldType == 'text') { ?>
							
								<input type='text' name="<? echo strtolower(str_replace(' ','_',$row->FieldName)); ?>" maxlength="100" class="form-control" required="required" value="<? echo (!empty($_SESSION['CART_PRODUCTS_STORE'.$storeId][$prodId]['custom_fields'.$storeId.'_'.$prodId][strtolower(str_replace(' ','_',$row->FieldName))]) != '' ? $_SESSION['CART_PRODUCTS_STORE'.$storeId][$prodId]['custom_fields'.$storeId.'_'.$prodId][strtolower(str_replace(' ','_',$row->FieldName))] : ''); ?>" />
							
							<? } else if($row->FieldType == 'textarea') { ?>
								<textarea  name="<? echo strtolower(str_replace(' ','_',$row->FieldName)); ?>" class="form-control" ></textarea>
							<? } ?>
							
						 </div>
						<? } ?>
                  </div>
                    <div class="product-container mt-3">
                        <div class="modelBtns qty">
                            <? 
								echo '<form action="#" name="qty-form" id="qty-form-1" onsubmit="return false">
									
									<button class="minus-button cartQtyMinus" data-id="'.$prodId.'" data-type=1 data-store="'.$storeId.'" id="minus-button-1">-</button>
									
									<input type="number" data-type=1 id="qty-input-3" class="qty-input" step="1" min="1" max="1000" name="txtQty" value="'.$qty.'" pattern="[0-9]*" title="Quantity" inputmode="numeric">
									
									<button class="plus-button cartQtyPlus" data-id="'.$prodId.'" data-store="'.$storeId.'" id="plus-button-1">+</button>
									<input type="hidden" name="item-price" id="item-price-3" value="5">
									
								</form>
							</span>
						</span>';
						?>		
                            <span class="pl-3 font-family font-14">
                                <span style="color: #127620"
                                    class="font-family font-weight-normal-50 pl-md-3 pl-0 d-md-inline d-block">In
                                    stock
                                </span>
                            </span>
                        </div>
                    </div>
                    <div class="mt-4 cart_button">
                        <button class="btn text-uppercase bag <? echo ($totalFields > 0 ? 'addToCartBtnFormStore' : 'addToCartBtnFormStore'); ?>" data-title="<? echo $prodName; ?>" data-id="<? echo $prodId;?>" ><i class="fas fa-shopping-bag pr-2"></i> Add to
                            cart</button>
                        <button class="btn text-uppercase wishlist"><i class="far fa-heart pr-2"></i> Save for
                            later</button>
                    </div>
                </div>
            </div>

			<?php
				$cleanDesc = trim(strip_tags($prodDesc));

				if (!empty($cleanDesc)) {
					echo '<div class="col-lg-12 col-md-12 col-12 col-xl-12 mt-lg-0 mt-4">
							<div class="divDescription">    
								<h1 class="text-dark font-weight-normal-50 font-25 mb-md-2 mb-4 heading-title" style="font-size: 20px !important;">Description</h1>'
								. $prodDesc .
						'</div>
						</div>';
				}
			?>
        </div>
    </section>
</div>
</form>
<?php } ?>

 <script>
	$("#rateYoPopUp").rateYo({
		starWidth:"20px",
		rating:<? echo $average; ?>
	});
	$("#rateYoPopUp").rateYo('option', 'readOnly', true);
</script>