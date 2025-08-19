<? include "template$THEME/shop-header.php"; ?>
<link href="https://mophy.dexignzone.com/laravel/demo/css/style.css" rel="stylesheet" type="text/css"/>
<style>
   @media screen and (min-width: 992px) {
   .container-fluid-custom {
   padding: 10px 50px;
   }
   }
   .margin10{
   display: block;
   border: 1px solid #D6D6D6;
   display: inline-block;
   padding: 8px;
   min-height: 130px;
   }
   .feature-box-icon , .feature-box-info{
   display: inline-block;
   }
   .feature-box-info p{
   line-height: 1.3;
   }
   .feature-box-info h4{
   color: #1EAAE7;
   font-weight: 600;
   }
   .customBtn{
   padding: 5px;
   }
   .fa-truck , .fa-support , .fa-dollar{
	margin-right: 7px !important;
   }
</style>
<div class="container-fluid container-fluid-custom">
   <div class="page-titles">
      <h4>Checkout</h4>
      <ol class="breadcrumb">
         <li class="breadcrumb-item"><a href="javascript:void(0)"><? echo $prodName;?></a></li>
         <li class="breadcrumb-item active"><a href="javascript:void(0)">Checkout</a></li>
      </ol>
   </div>
   <div class="row" <? if(trim($EDIT_TXT) != '') echo str_replace('ANCHORLINK', '<a href="'.$BASE_URL.$BACKEND_FOLDER.'product.php?id='.$prodId.'&frmId=259&fTypeId=21" target="blank">Edit Product</a>', $EDIT_TXT); ?>>
      <div class="col-xl-12">
	   <form method="post" class="cart" action="<? echo $BASE_URL;?>shop-wallet-checkout.php">
         <div class="card">
            <div class="card-body">
               <div class="row">
                  <div class="col-lg-4 order-lg-2 mb-4">
                     <h4 class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-muted">Details</span>
                     </h4>
                     <ul class="list-group mb-3">
                        <li class="list-group-item d-flex justify-content-between lh-condensed">
                           <div>
                              <h6 class="my-0"><? echo $prodName;?></h6>
                              <small class="text-muted"><? echo $prodDesc;?></small>
                           </div>
                           <span class="text-muted">$<? echo $credits; ?></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between lh-condensed">
                           <div>
                              <h6 class="my-0">Payment Fee:</h6>
                           </div>
                           <span class="text-muted" style="font-size: 18px; color:RED" id="spnFee">$<? echo $fee; ?></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between lh-condensed">
                           <div>
                              <h6 class="my-0">Total Payable Amount:</h6>
                           </div>
                           <span class="text-muted" style="font-size: 18px; color:RED" id="spnFeeTotal">$<? echo $amount; ?></span>
                        </li>
                     </ul>
								 
                    
                        <input type="hidden" name="business" value="<? echo $userName_ENC;?>" />
                        <input type="hidden" name="invId" value="<? echo $invId_ENC;?>" />
                        <input type="hidden" name="credits" value="<? echo $credits_ENC;?>" />
                        <input type="hidden" id="hdAmnt" name="hdAmnt" value="<? echo $credits;?>" />
                        <input type="hidden" name="amount" value="<? echo $amount_ENC;?>" />
                        <input type="hidden" name="fee" value="<? echo $fee_ENC;?>" />
                        <input type="hidden" name="currency" value="<? echo $currency_ENC;?>" />
                        <input type="hidden" name="token" value="<? echo $token;?>" />
                        <input type="hidden" name="ak" value="<? echo $apiKey_ENC;?>" />
                        <input type="hidden" name="uName" value="<? echo $uName_ENC;?>" />
                        <input type="hidden" name="uEmail" value="<? echo $uEmail_ENC;?>" />
                    
					 <ul class="list-group mb-3">
						<li class="list-group-item d-flex justify-content-between lh-condensed" <? if(trim($EDIT_TXT) != '') echo str_replace('ANCHORLINK', '<a href="'.$BASE_URL.$BACKEND_FOLDER.'page.php?id=39&type=1&frmId=269&fTypeId=21" target="blank">Edit</a>', $EDIT_TXT); ?>>
							<div>
							  <h6 class="my-0"><i class="fa fa-dollar"></i><? echo $title2;?></h6>
							  <small class="text-muted"><? echo $text2;?></small>
							</div>
						 </li>
						 <li class="list-group-item d-flex justify-content-between lh-condensed" <? if(trim($EDIT_TXT) != '') echo str_replace('ANCHORLINK', '<a href="'.$BASE_URL.$BACKEND_FOLDER.'page.php?id=40&type=1&frmId=269&fTypeId=21" target="blank">Edit</a>', $EDIT_TXT); ?>>
							<div>
							  <h6 class="my-0"><i class="fa fa-support"></i><? echo $title3;?></h6>
							  <small class="text-muted"><? echo $text3;?></small>
							</div>
							
						 </li>
					 </ul>
                  </div>
                  <div class="col-lg-8 order-lg-1">
                     <h4 class="mb-3">Merchant Name: <? echo $merchantName;?></h4>
                     <h4 class="mb-3">Invoice Id: <? echo $invId;?></h4>
                     
					 <? $prodImg = $BASE_URL."images/ecomwallet.png";?>
						 <div>
							<img alt="" height="300" class="img-responsive" src="<? echo $prodImg;?>">
						 </div>
						 
                     <div class="row">
                        </div>
                        <hr class="mb-4">
                        <h4 class="mb-3">Payment Method</h4>
                        <div class="d-block my-3">
                           <?
                              $k = 0;
                              while($row = $objDBCD14->fetchNextObject($rsPMethods))
                              {
                                  // Ignore Final amount variable
								  $finalAmount = $row->ShopFee + $amount;
								  $percentage = $amount * ($row->ShopFee/100);
								  
								  $newAmount = $percentage+$amount;
                              ?>
                               <div class="custom-control custom-radio mb-2">
                                  <input id="<? echo stripslashes($row->PaymentMethod); ?>" onclick="calculateShipping();" name="pMethod" value="<? echo $row->PaymentMethodId; ?>" <? if($k == 0) echo 'checked'; ?> type="radio" class="custom-control-input paymentMethod" data-id="<? echo stripslashes($row->PaymentMethodId); ?>" data-fee="<? echo stripslashes($percentage); ?>" data-total="<? echo stripslashes($newAmount); ?>">
                                  <label class="custom-control-label" for="<? echo stripslashes($row->PaymentMethod); ?>"><? echo stripslashes($row->PaymentMethod); ?></label>
                               </div>
                           <? 
                               if($k == 0){
                                    echo '<script>document.getElementById("spnFee").innerHTML = "$'.$percentage.'";</script>';
    						        echo '<script>document.getElementById("spnFeeTotal").innerHTML = "$'.$newAmount.'";</script>';
                               }
                                
						   $k++;
                              }
                              ?>
                        </div>
                        <hr class="mb-4">
                        <button class="btn btn-primary btn-lg btn-block" type="submit">Continue to checkout</button>
                     
                  </div>
               </div>
            </div>
         </div>
		 </form>
      </div>
   </div>
</div>
<? include "template$THEME/shop-footer.php"; ?>
<script>
    $( ".paymentMethod" ).change(function() {
        
        var id = $(this).attr('data-id');
        var fee = $(this).attr('data-fee');
        var total = $(this).attr('data-total');
        
        document.getElementById("spnFee").innerHTML = '$'+fee;
        document.getElementById("spnFeeTotal").innerHTML = "$"+total;
    });
</script>