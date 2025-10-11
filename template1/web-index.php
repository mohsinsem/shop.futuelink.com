<? include "template$THEME/shop-front-web-header.php"; ?>

<!-- Latest compiled and minified CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/rateYo/2.3.2/jquery.rateyo.min.css">


<link rel="stylesheet" type="text/css" href="<?php echo @$BASE_URL; ?>vendor/jquery.microtip-master/jquery.microtip.css" />
<style>
	.microtip-tip.bg{
		color: rgb(255, 255, 255) !important;
		background: rgb(68, 68, 74) !important;
		line-height: 17px;
		text-align: left;
		top: -21px;
		z-index: 99999;
		padding: 5px;
	}
	
	.jq-ry-container{
		display: inline-block !important;
		right: 0px !important;
		float: right !important;
		z-index: 999999 !important;
	}
	.reviews-members{
		background: #f3eded0d;
		border: 1px solid #1d429317;
	}
	.media-body{
		padding-left: 10px;
	}
	.reviews-members-body p{
		color: #808080de;
		font-size: 14px;
		margin: 0px;
		overflow: hidden;
		display: -webkit-box;
		-webkit-line-clamp: 2;
		-webkit-box-orient: vertical;
	}
	.reviews-members.pt-2 {
		margin-top: 9px;
		padding: 8px;
	}
	.microtip-tip{
		bottom: -12px !important;
		left: 19px !important;
	}
	.product-details h3 div{
		min-width: 232px !important;
		display: block !important;
	}
	.microtip{
		display: block !important;
	}
	.divDescription p{
		font-size: 18px !important;
	}
	.item-name .f-15 strong div{
		display: inline-block !important;
	}
	span.text-primary.qtyAndTime{
		font-size: 12px;
		font-weight: 700;
	}
	.plus-button:hover , .minus-button:hover {
		color: #232323 !important;
	}
	.innerUl li{
		color: #3a72eb !important;
		border-bottom: 1px solid #aeaeae2e;
	}
	.innerUl{
		padding-left: 20px;
		max-height: 300px;
		overflow: auto;
	}
	.innerUl::-webkit-scrollbar {
		background: lightyellow;
		width: 6px;
	}
	.innerUl::-webkit-scrollbar-track {
		-webkit-box-shadow: inset 0 0 6px rgba(0,0,0,0.3);
		border-radius: 10px;
	}
	.innerUl::-webkit-scrollbar-thumb {
		border-radius: 10px;
		-webkit-box-shadow: inset 0 0 6px rgba(0,0,0,0.5);
	}
	span.servT {
		color: #0000008c;
		font-size: 13px;
		font-weight: 600;
	}
</style>

<!-- Latest compiled and minified JavaScript -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/rateYo/2.3.2/jquery.rateyo.min.js"></script>

<div class="container-fluid containerBorder">
	
   <section class="pb-5">
      <div class="row flex-column-reverse flex-md-row">
         <div class="col-md-4 col-lg-3 col-xl-2">
            <div class="sidebar my-sticky-element catSide">
               <div class="card-body">
                  <div class="flex flex-column mb-5 mt-4 faq-section">
                     <div class="row">
                        <div class="col-md-12">
                           <div id="accordion">
                              <div class="card filter">
                                 <div class="card-header border-0" id="heading-1">
                                    <h5 class="mb-0">
                                       <a role="button"> Categories </a>
                                       <div class="border_blue"></div>
                                    </h5>
                                 </div>
                                 <div id="collapse-1" class="collapse collapse_card show"
                                    data-parent="#accordion" aria-labelledby="heading-1">
                                    <div class="card-body pt-0">
                                       <ul class="filter_list pl-0 animated bounceInDown" id="accordion-inner">
											 <?
											 if(isset($catID) && $catID != ''){														
                                             	$catID = ($catID ? $catID : '');										
                                             }															
                                             else{																
                                             	$catID = '';															
                                             }
											 ?>
										  <li> <a class="<? echo ($catID == '' ? 'active' : '' ); ?>"
                                             href="<? echo str_replace('?','',$planURL); ?>">
												All
                                             </a> 
                                          </li>
										  
                                          <?php	
                                             
                                             $rsHomeCatProds = getMenuCategories($objDBCD14,$storeId,1);															
                                             while($row = $objDBCD14->fetchNextObject($rsHomeCatProds)){ 
													$rsCats1 = $count = '';
													$rsCats1 = $objDBCD14->query("SELECT * FROM tbl_gf_category_brands WHERE CatId = " . $row->CategoryId . " ORDER BY BrandName ASC");
													$count = $objDBCD14->numRows($rsCats1);
													
													$link = str_replace('?','',$planURL).'?ct_id='.$row->CategoryId;
													if($count > 0){
														$link = 'javascript:void(0)';
													}
													
											 ?>
												  <li class="<? echo 'CategoryClass'.$row->CategoryId .' '. ($count > 0 ? 'sub-menu' : ''); ?>"> 
												  
												  <a class="<? echo ($catID == $row->CategoryId ? 'active' : '' ); ?>"
													 href="<? echo $link; ?>">
													 <? echo $row->Category;?>
													 
													 <? if($count > 0){ ?>
														<div class='fa fa-caret-down right'></div>
													 <? } ?>
													 </a> 
														<? if($count > 0){ ?>
														<ul class="innerUl">
															<?  
																$row->Category = str_replace('&','|',$row->Category);
																echo '<li><a class="" href="'.str_replace('?','',$planURL).'?ct_id='.str_replace(' ','-',$row->Category).'">All</a></li>';
																
																while($row2 = $objDBCD14->fetchNextObject($rsCats1))
																{
																	$selectInnerLi = '';
																	if($brandID != '' && str_replace('-',' ',$brandID) == $row2->BrandName){
																		$selectInnerLi = 'active';
																		
																		echo '<script>$(".CategoryClass'.$row->CategoryId.'").removeClass("sub-menu");</script>';
																	}
																	
																	
																	$brandLink = str_replace('?','',$planURL).'?ct_id='.str_replace(' ','-',$row->Category).'&b_id='.str_replace(' ','-',$row2->BrandName);
																	
																	echo '<li><a class="'.$selectInnerLi.'" href="'.$brandLink.'">'.$row2->BrandName.'</a></li>';
																}
															?>
														</ul>
														
													<? } ?>
												  </li>
											  <? } ?>
                                       </ul>
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <div class="col-md-6 col-lg-6 col-xl-6 mt-md-4 mt-0">
         	<div class="row">
					<div class="col-12 col-md-12">
						<div class="user-name-box">
							<div class="image-box">
								<img class="w-100" src="<? echo $BASE_URL; ?>img/un.png">
							</div>
							<div class="user-name-detail">
								<h5>Mr. <? echo ucwords($storeName); ?> <div id="rateYo" style="margin: 0px !important; float: none !important; top: 0px !important;"></div> 
								<? if($average > 0){ ?>
									(<? echo number_format($average,1); ?>)
								<? } ?>
								</h5>
								<p class="mb-0"><b>Status:</b> <? echo ($isOnline == 1 ? 'Online' : 'Offline'); ?></p>
								
								<div class="card-image d-flex" style=" margin-top: 7px; ">
									
									<img src="<? echo $BASE_URL; ?>template1/newTheme/shop_assets/images/visa.png" alt="" class="mt-2 mt-md-0">
									<img src="<? echo $BASE_URL; ?>template1/newTheme/shop_assets/images/master_card.png" alt="" class="mt-2 mt-md-0">
									<img src="<? echo $BASE_URL; ?>template1/newTheme/shop_assets/images/paypal.png" alt="" class="mt-2 mt-md-0">
									<img src="<? echo $BASE_URL; ?>template1/newTheme/shop_assets/images/american_express.png" alt="" class="mt-2 mt-md-0">
									<img src="<? echo $BASE_URL; ?>template1/newTheme/shop_assets/images/maestro.png" alt="" class="mt-2 mt-md-0">
									<img src="<? echo $BASE_URL; ?>template1/newTheme/shop_assets/images/discover.png" alt="" class="mt-2 mt-md-0">
									
								</div>
								
							</div>
						</div>
					</div>
				</div>
				<ul class="nav nav-tabs custom-nav-tabs" role="tablist">
					<li class="nav-item">
						<a class="nav-link active" data-toggle="tab" href="#tabs-1" role="tab"><i class="fas fa-bars"></i> Products</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" data-toggle="tab" href="#tabs-2" role="tab"><i class="fas fa-comments"></i> Reviews</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" data-toggle="tab" href="#tabs-3" role="tab"><i class="fas fa-info-circle"></i> Info</a>
					</li>
				</ul><!-- Tab panes -->
				<div class="tab-content">
					<div class="tab-pane active" id="tabs-1" role="tabpanel">
						<div class="px-0 py-2 b-t px-m-0">
		               <input type="text" class="form-control mt-3 mb-3" name="txtStoreProdSearch" value="<? echo isset($_POST['txtStoreProdSearch']) ? $_POST['txtStoreProdSearch'] : ''; ?>" id="txtStoreProdSearch" placeholder="Search By Service Name...">

							   <input type="hidden" class="form-control mt-3 mb-3" name="txtCustomerId" value="<? echo $customerId; ?>" id="txtCustomerId" placeholder="">

							   <input type="hidden" class="form-control mt-3 mb-3" name="txtCatId" value="<? echo isset($_REQUEST['ct_id']) ? $_REQUEST['ct_id'] : ''; ?>" id="txtCatId" placeholder="">

							   <input type="hidden" class="form-control mt-3 mb-3" name="txtBrandId" value="<? echo isset($_REQUEST['b_id']) ? $_REQUEST['b_id'] : ''; ?>" id="txtBrandId" placeholder="">
							   			   
							 <div class="storeProducts">  
				              <?
								$rwCurr = $objDBCD14->queryUniqueObject("SELECT ConversionRate FROM tbl_gf_currency WHERE Currency = 'AED'");
								
								$rwCurrPk = $objDBCD14->queryUniqueObject("SELECT ConversionRate FROM tbl_gf_currency WHERE Currency = 'PKR'");
								
								$i = 0;
								if($countStoreTotalServices > 0 && $isDisableMerchantStore == 0){
								while($row = $objDBCD14->fetchNextObject($rsDataStoreServices))
								{ 
									$hideAddToCart = false;

									if(isset($_SESSION['GSM_FUS_ECustomerId']) && ($row->CustId == $_SESSION['GSM_FUS_ECustomerId'])){
										$hideAddToCart = true;
									}
									
									$amountCnvtAED = roundMe_2Digits($row->Price * $rwCurr->ConversionRate);
									$amountCnvtPk = roundMe_2Digits($row->Price * $rwCurrPk->ConversionRate);
									
									$image = $BASE_URL.$UPLOAD_FOLDER.$THEME.'/'.$defaultImg;
									if(str_replace(' ','',$row->Pic)){
										$image = $BASE_URL.$UPLOAD_FOLDER.$THEME.'/'.$row->Pic;	
									}
									
									$htmlIcon = $icon = '';
									if($row->MinQty > 1){
										//$htmlIcon.='<span class="text-primary qtyAndTime"> Qty: (' . $row->MinQty .'-' . $row->MaxQty.'). </span>';
									}
									if($row->DeliveryTime != ''){
										$htmlIcon.='<span class="text-primary qtyAndTime"> Delivery Time: ' . $row->DeliveryTime .'</span>';
									}
									
									if($htmlIcon != ''){
										$icon = $htmlIcon;
									}
								?>
				               <div class="menu-itemstyles__MenuItemContainer-sc-wyx6cl-0 iTRDZL d-flex py-2 clickable">
				                  <div class="img d-flex justify-content-center align-items-center mr-2 b-a">
				                     <div class="lazyImagestyles__LazyContainer-sc-cl9o9m-2 frAsUK">
				                        <div class="lazyImagestyles__FadeContainer-sc-cl9o9m-1 hIekte d-flex justify-content-center align-items-center w-100">
				                           <div style="transition: opacity 500ms ease-in-out 0s; opacity: 1; display: inline-block;"><img src="<? echo $image; ?>"  data-zoom-image="<? echo $image; ?>" class="zoomImg" height="58" alt="<? echo $row->ServiceTitle; ?>"></div>
				                        </div>
				                     </div>
				                  </div>
				                  <div class="item-name">
				                     <div class="f-15"><strong style="font-weight: 500; margin-bottom: 10px;"><? echo $row->ServiceTitle; ?></strong> <br/>
										<? echo $icon; ?>
										
										<span class="servT">Service Type: <? echo ($row->ServiceType == 1 ? 'Digital' : 'Physical'); ?></span>
									 </div>
				                     <div class="f-12 description"><? echo strip_tags($row->ShortDetails); ?></div>
				                  </div>
				                  <div class="text-right price-rating">
				                     <div class="price">
				                        <div class=""><span class="currency-symbol "><? echo number_format($row->Price,2); ?> USD</span>									
											
											<div class="otherCurr">
											
												<p class="currency ">
													<? echo number_format($amountCnvtAED,2) .' AED'; ?>
												</p>
												
												<p class="currency ">
													<? echo number_format($amountCnvtPk,2) .' PKR'; ?>
												</p>
												
											</div>
										</div>
										
										<div class="align-self-end">
											
											<a href="javascript:void(0)" style="background: #43c9db;" class="btn add-item d-flex justify-content-center align-items-center storeProductCopy" data-title="<? echo $row->ServiceTitle; ?>" data-id="<? echo $row->Id;?>" data-slug="<? echo $row->Slug;?>">
												<i class="fa fa-copy" ></i>
											</a>
										</div>

											
				                  <div class="align-self-end ml-1 ml-m-0">
								  		
										<a href="javascript:void(0)" class="btn add-item d-flex justify-content-center align-items-center storeProductView" data-title="<? echo $row->ServiceTitle; ?>" data-id="<? echo $row->Id;?>" data-slug="<? echo $row->Slug;?>">
											<i class="fas fa-eye text-center"></i>
											<span>view</span>
										</a>
								  </div>
								  
				                  <div class="align-self-end ml-1 ml-m-0">
									
									<!-- //($row->FieldsCount == 0 ? 'addToCartBtnStore' : 'showModalProductDetailsStore') -->
									
									<a href="javascript:void(0)" class="showModalProductDetailsStore"  data-title="<? echo $row->ServiceTitle; ?>" data-id="<? echo $row->Id;?>">
								  
				                     <button class="btn add-item d-flex justify-content-center align-items-center">
				                        <span class="btn-icon">
				                           <svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="plus" class="svg-inline--fa fa-plus fa-w-14 " role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
				                              <path fill="currentColor" d="M416 208H272V64c0-17.67-14.33-32-32-32h-32c-17.67 0-32 14.33-32 32v144H32c-17.67 0-32 14.33-32 32v32c0 17.67 14.33 32 32 32h144v144c0 17.67 14.33 32 32 32h32c17.67 0 32-14.33 32-32V304h144c17.67 0 32-14.33 32-32v-32c0-17.67-14.33-32-32-32z"></path>
				                           </svg>
				                        </span>
				                        <span class="btn-text f-10">Add</span>
				                     </button>
				                  </a>
				                  </div>
				                     </div>
				                  </div>
				               </div>
								<? }  
								
								} 
								else{
									if($isDisableMerchantStore == 1){
										echo '<p class="alert alert-primary text-center" style="padding: 5px;">Store is Disable</p>'; 
									}	
									else{
										echo '<p class="alert alert-primary text-center" style="padding: 5px;">No Services found</p>'; 
									}
								} 
								
								
								?>
								
							 </div>
								
							 <? 
								echo (($countStoreTotalServicesAll > 10) ? '<div id="loadMore" style=""><a href="javascript:void(0);" class="loadMore">Load More</a></div>' : '');
							 ?>	

							  <input type="hidden" id="row" value="0">
							  <input type="hidden" id="postCount" value="<?php echo $countStoreTotalServicesAll; ?>">
		            </div>
					</div>
					<div class="tab-pane" id="tabs-2" role="tabpanel">
						<div class="bg-white rounded shadow-sm p-4 mb-4 restaurant-detailed-ratings-and-reviews">
						   
						    <?
							
							$i = 0;
							if($countReviews > 0){
							while($row = $objDBCD14->fetchNextObject($rsReviews))
							{ 
								
							?>
								
							   <div class="reviews-members pt-2">
								  <div class="media">
									 <a href="#"><img style=" width: 65px; " src="<? echo $BASE_URL; ?>img/un.png"></a>
									 <div class="media-body">
										<div class="reviews-members-header">
										   <h6 class="mb-1"><? echo $row->Name; ?></h6>
										   <span class="text-gray">
											
											<? 
											if($row->CreatedAt !='' && $row->CreatedAt != '0000-00-00 00:00:00'){
												echo date('D, d M Y',strtotime($row->CreatedAt)); 
											} 
											?> 
											<div id="rateYo<? echo $row->Id; ?>"></div></span>
										   
										</div>
										<div class="reviews-members-body">
										   <p><? echo $row->Comments; ?></p>
										</div>
									 </div>
								  </div>
							   </div>
							   
							   <script>
									$("#rateYo<? echo $row->Id; ?>").rateYo({
										starWidth:"20px",
										rating:<? echo $row->Rate; ?>
									});
									$("#rateYo<? echo $row->Id; ?>").rateYo('option', 'readOnly', true);
							   </script>
							   
							<? } } ?>
						   <hr>
						</div>
					</div>
					<div class="tab-pane" id="tabs-3" role="tabpanel">
						<p class="alert alert-info" style="margin-top: 20px;"><? echo $storeInfo; ?></p>
					</div>
				</div>
            
         </div>
         <div class="col-md-4 col-lg-3 col-xl-4">
            <div class="my-sticky-element cartSide">
               <div class="shopping-cart" id="">
					
					<div class="title f-20 f-500 pa-2">Your Cart</div>
						 
						 <ul class="products cart_html">
							
							<?
							
							$htmlCart = '';
							$totalItems = isset($_SESSION["CART_PRODUCTS_STORE".$storeId]) ? count($_SESSION["CART_PRODUCTS_STORE".$storeId]) : array();	
							
							$total = 0;
							$cartItems = 0;
							if($totalItems > 0 && isset($_SESSION["CART_PRODUCTS_STORE".$storeId]))
							{
								foreach ($_SESSION["CART_PRODUCTS_STORE".$storeId] as $cartItem)
								{
									
									$image = $BASE_URL.$UPLOAD_FOLDER.$THEME.'/'.$defaultImg;
									if(str_replace(' ','',$cartItem['productPic'])){
										$image = $BASE_URL.$UPLOAD_FOLDER.$THEME.'/'.$cartItem['productPic'];	
									}
									
									$fieldsHtml = '';
									$icon = '';
									
									if(isset($cartItem['custom_fields'.$storeId.'_'.$cartItem['Id']])){
										
										foreach($cartItem['custom_fields'.$storeId.'_'.$cartItem['Id']] as $key=>$single){
											$fieldsHtml .= ucwords(str_replace('_',' ',$key)).': ' . $single . '<br>';
										}
									}
									
									if($fieldsHtml){
										$icon = '<i class="fa fa-info-circle microtip" title="'.$fieldsHtml.'"></i>';
									}
									
									$priceTag = $cartItem['productPrice'] . ' * ' . $cartItem['productQty'] . ' = ' . number_format($cartItem['productPrice'] * $cartItem['productQty'],2);
									
									$htmlCart.= '<li class="product pCart_'.$cartItem['Id'].'" id="pCart_'.$cartItem['Id'].'">
									<a href="" class="product-link">
										<span class="product-image">
											<img src="'.$image.'" alt="'.$cartItem['ServiceTitle'].'">
										</span>
										<span class="product-details">
											<h3>'.$cartItem['ServiceTitle']. ' '. $icon . ' </h3>
											
											<span class="qty-price">
												<span class="qty">
													<form action="#" name="qty-form" id="qty-form-1" onsubmit="return false">
														
														<button class="minus-button cartQtyMinus" data-id="'.$cartItem['Id'].'" data-type=1 data-store="'.$storeId.'" id="minus-button-1">-</button>
														
														<input type="number" data-type=1 id="qty-input-3" class="qty-input" step="1" min="1" max="1000" name="qty-input-'.$cartItem['Id'].'" value="'.$cartItem['productQty'].'" pattern="[0-9]*" title="Quantity" inputmode="numeric">
														
														<button class="plus-button cartQtyPlus" data-id="'.$cartItem['Id'].'" data-store="'.$storeId.'" id="plus-button-1">+</button>
														<input type="hidden" name="item-price" id="item-price-3" value="5">
													</form>
												</span>
												<span class="price productPrice">'.$priceTag.'</span>
											</span>
										</span>
									</a>
									<a href="javascript:void(0);" data-id="'.$cartItem['Id'].'" data-title="'.$cartItem['ServiceTitle'].'" onclick="return confirm("Are you sure you want to remove this item?")" title="Remove Item from cart" class="remove-button text-danger removeCartAjxStore">
										<i class="fas fa-times"></i>
									</a>
								</li>';	
								
								} }
								
								echo $htmlCart;
								?>	
						 
						 </ul>
					 <? //echo ($daysLeft <= 0 ? 'disableCheckout' : ($totalItems < 1 ? 'noStoreItemsInCart' : 'checkoutProcessStore')); ?>
					
					
					<? 
						$class = '';
						$text = 'Your Cart is empty';
						if(isset($_SESSION["CART_PRODUCTS_STORE".$storeId]) && !empty($_SESSION["CART_PRODUCTS_STORE".$storeId])){ 
						
							$class = 'd-none';
							$text = 'Proceed to checkout';
						} 
						if($isDisableMerchantStore == 1){
							$text = 'Store Disabled';
						}
					?> 
						 <div class="cart-image text-center <? echo $class; ?>">
							<img src="<? echo $BASE_URL; ?>uplds1/products/sliderimgs/1-1.png" style="max-width: 120px;" class="mb-3">
						 </div>
					
					 <? //echo ($daysLeft <= 0 ? 'disableCheckout' : ''); ?>
					 
					 <div class="d-flex">
						<a href="javascript:void(0)" data-url="<? echo str_replace('/storecheckout','',str_replace('?','',$planURL)); ?>" data-id="<?php echo $storeId; ?>" class="<? echo ($isDisableMerchantStore == 1 ? '' : 'checkOut'); ?>  nav-link btn btn-signup btn-warning w-100">
							<? echo $text; ?>
						</a>
					 </div>
               </div>
               <!--end shopping-cart -->
            </div>
            <!--end container -->
         </div>
      </div>
   </section>
</div>

<a href="javascript:void(0)" id="assignClassBtn" class="storeProductView" ></a>

<!--**********************************
   Content body end
   ***********************************-->
<? include "template$THEME/shop-front-footer.php"; 

//$storeUrl = (empty($_SERVER['HTTPS']) ? 'http' : 'https') . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";


$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https://' : 'http://';
$host = $_SERVER['HTTP_HOST'];
$uri = $_SERVER['REQUEST_URI'];

// Remove query string parameters, if any
$uriWithoutQueryString = strtok($uri, '?');

// Construct the final URL
$storeUrl = $protocol . $host . $uriWithoutQueryString;


$currentUrl = $_SERVER['REQUEST_URI'];
// Parse the URL
$urlComponents = parse_url($currentUrl);

// Extract path segments
$pathSegments = explode('/', trim($urlComponents['path'], '/'));

$slug = isset($pathSegments[2]) ? $pathSegments[2] : '';

if($slug){
	$currentUrl = $_SERVER['REQUEST_URI'];

	// Get the URL without the last segment
	$storeUrl = $BASE_URL . rtrim(dirname($currentUrl), '/');
	$storeUrl = str_replace('//web','/web',$storeUrl);
}




?>

<script type="text/javascript" src="<?php echo @$BASE_URL; ?>vendor/jquery.microtip-master/jquery.microtip.js"></script>
<script src='<?php echo @$BASE_URL.'template1/newTheme/js/jquery.elevatezoom.js'; ?>' ></script>
<script>
	$('.sub-menu ul').hide();
	$(".sub-menu a").click(function () {
		$(this).parent(".sub-menu").children("ul").slideToggle("100");
		$(this).find(".right").toggleClass("fa-caret-up fa-caret-down");
	});
	$(".microtip").microtip({
	  bg: true, // Set to false to remove .bg class, gradient background, rounded corners and dropdown
	  attr: 'title', // The tooltip text will be read from this attribute
	  position: 'top', // Set to 'top' to position the tooltip above the element
	  textColor: '', // Override the default text color (specified in CSS file)
	  offset: 8 // Amount in pixels tooltip should be offset from the element
	});
	
	$("#rateYo").rateYo({
		starWidth:"20px",
		rating:<? echo $average; ?>
	});
	$("#rateYo").rateYo('option', 'readOnly', true);

	var storeUrl = '<?php echo $storeUrl?>';
	//alert(storeUrl);

</script>

<?php if(isset($slug) && $slug != '' && !isset($_GET['ct_id'])){ 
	
	$rs_detail = $objDBCD14->queryUniqueObject("SELECT S.Id as 'ServiceStatusId' , S.ServiceStatus, A.* FROM tbl_gf_store_services A, tbl_gf_store_services_cat B , tbl_gf_store_services_status S WHERE A.Id = B.StoreServiceId AND A.Status = S.Id AND IsDisabled = 0 AND Status = 2 AND A.Slug = '$slug' GROUP BY  A.Id ORDER BY A.Id");

	?>
	<script>
		$('#assignClassBtn').attr('data-id', '<?php echo $slug; ?>');
		$('#assignClassBtn').attr('data-title', '<?php echo $rs_detail->ServiceTitle; ?>');

		setTimeout(function () {
            // Code to be executed after the delay
            $('#assignClassBtn').trigger('click');

			var currentUrl = window.location.href;

			// Split the URL into segments
			var segments = currentUrl.split('/');

			// Remove the last segment
			segments.pop();

			// Construct the updated URL
			var updatedUrl = segments.join('/');

			// Redirect to the updated URL (or use history.replaceState to update without redirect)
			//window.location.href = updatedUrl;

			// Display the updated URL (for demonstration purposes)
			//console.log('Updated URL:', updatedUrl);

			history.replaceState({}, '', updatedUrl);


        }, 1000); // 2000 milliseconds = 2 seconds

	</script>
<?php } ?>	

<script src='<?php echo @$BASE_URL.'template1/newTheme/shop_assets/js/web.js?v=1.1'; ?>' ></script>