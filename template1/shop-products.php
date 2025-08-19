<? include "template$THEME/shop-front-header.php"; ?>
<!--product page content start-->
<style>
    .sidebar .filter_list li, .sidebar .filter_list li a {
        list-style: none !important;
        text-decoration: none !important;
        line-height: 25px;
        font-weight: 600;
        word-break: break-all;
        color: #103178;
        font-family: var(--primary);
        font-size: 12px;
        padding: 4px 0px;
    }
    .hover_card .card p{
        margin-bottom: 0px !important;
    }
    .wrapper .card-body{
        padding: 10px 0px !important;
    }
	#ribbon{
		left: -2px !important;
	}
	
	.navbar-nav2 li:hover > ul.dropdown-menu {
		display: block;
	}
	
	.dropdown-submenu {
		position:relative;
	}
	.dropdown-submenu .active{
		background-color: transparent !important;
	}
	.dropdown-submenu>.dropdown-menu {
		top:0;
		left:100%;
		margin-top:-6px;
		padding: 0px 10px;
		background-color: #fff !important;
	}

	/* rotate caret on hover */
	.dropdown-menu > li > a:hover:after {
		text-decoration: underline;
		transform: rotate(-90deg);
	} 


</style>
<div class="container">
    <section class="pt-md-5 pt-4 pb-5">
        <div class="row flex-column-reverse flex-md-row">
            <div class="col-md-4 col-lg-3 col-xl-3 pl-lg-0 pr-lg-0">
                <div class="sidebar">
                    <div class="card-body">
                        <div class="flex flex-column mb-5 mt-4 faq-section">
                            <div class="row">
                                <div class="col-md-12">
                                    <div id="accordion">
                                        <div class="card filter">
                                            <div class="card-header border-0" id="heading-1">
                                                <h5 class="mb-0"> <a role="button" data-toggle="collapse"
                                                        href="#collapse-1" aria-expanded="false"
                                                        aria-controls="collapse-1"> Services categories </a>
                                                    <div class="border_blue"></div>
                                                </h5>
                                            </div>
                                            <div id="collapse-1" class="collapse collapse_card show"
                                                data-parent="#accordion" aria-labelledby="heading-1">
                                                <div class="card-body pt-0">
                                                    <ul class="filter_list pl-0 navbar-nav2" id="accordion-inner">
                                                        <?php															
														if(isset($catID)){												
															$catID = ($catID ? $catID : '');												
														}															
														else{																		$catID = '';															
														}																
														
														$rsHomeCatProds = getMenuCategoriesWithBrands($objDBCD14);															
														while($row = $objDBCD14->fetchNextObject($rsHomeCatProds)){ 
															
															$rsCats1 = $count = '';
															$rsCats1 = $objDBCD14->query("SELECT * FROM tbl_gf_category_brands WHERE CatId = " . $row->CategoryId . " ORDER BY BrandName ASC");
															$count = $objDBCD14->numRows($rsCats1);
														?>
                                                        <li class="dropdown-submenu"> <a class="<? echo ($id == $row->CategoryId ? 'active' : '' ); ?> dropdown-item <? echo ($count > 0 ? 'dropdown-toggle' : ''); ?>" href="<? echo $BASE_URL; ?>shop/<? echo ($isPromotion == 1 ? 'category_promotions' : 'category'); ?>/<? echo $row->CategoryId; ?>">
                                                                <? echo $row->Category;?>
                                                            </a>
															<? if($count > 0){ ?>
																
																<ul class="dropdown-menu">
																	<? 
																		while($row2 = $objDBCD14->fetchNextObject($rsCats1))
																		{
																			echo '<li><a class="dropdown-item" href="'.$BASE_URL.'shop/category/'.$row2->CatId.'/'.$row2->BrandId.'">'.$row2->BrandName.'</a></li>';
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
                                        <div class="card mt-5 filter">
                                            <div class="card-header" id="heading-2">
                                                <h5 class="mb-0"> <a class="collapsed" role="button"
                                                        data-toggle="collapse" href="#collapse-2" aria-expanded="false"
                                                        aria-controls="collapse-2"> Filter by price </a>
                                                    <div class="border_blue"></div>
                                                </h5>
                                            </div>
                                            <div id="collapse-2" class="collapse collapse_card show"
                                                data-parent="#accordion" aria-labelledby="heading-2">
                                                <div class="card-body">
                                                    <div class="price-range-slider">
                                                        <div id="slider-range" class="range-bar"></div> <button
                                                            class="btn mt-3 btn-blue-50 btn-md text-uppercase">Filter</button>
                                                        <p> <span class="range-value"> Price: <input type="text"
                                                                    id="amount" readonly> </span> </p>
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
            </div>
            <div class="col-md-8 col-lg-9 col-xl-9 mt-md-4 mt-0">
                <div class="inner_panel card-body">
                    <div class="row borderd-bottom ml-0 mr-0 pb-3 mb-3 align-items-center">
                        <div class="col-md-6 pl-lg-0">
                            <h2 class="text-dark font-weight-normal-50 font-25 mb-md-2 mb-4" style="text-align: left; ">
                                <? echo ($id ? $catName : 'All Services'); ?>
                            </h2>
                        </div>
                    </div>
                    <div class="row wrapper">
                        <?            
						$PROD_COUNTER = 0;            
						foreach ($ARR_PRODS_FTRD as $prod){            	
							$qty = 1; 
							$image = $prod['Image'];
							
                            $link = $BASE_URL.'web/'.$prod['StoreConcatLink'].'/'.$prod['Slug'];

							if(isset($_SESSION["CART_PRODUCTS"][$prod['ID']]["productQty"])){            		
							$qty = $_SESSION["CART_PRODUCTS"][$prod['ID']]["productQty"];            	}            ?> 
								 <div class="col-md-4">
									<div id="product-front">
										<div id="ribbon">
									  Special Offer
									  </div>
										<div class="product-image zoomWrapper">
											<img class="img-fluid img-responsive" src="<? echo $image; ?>" alt="" />
										</div>
										<div class="stats">        	
											<div class="stats-container">
												<div class="">
													
													<div class="col-md-12">
														<p class="product_title"><? echo $prod['Name']; ?></p>
														<p class="owner_name sparkle u-hover--sparkle">Listed by: <? echo ucwords($prod['CustomerName']); ?></p>
																			  
													</div>
													<div class="col-md-12">
														<div class="ratingsDiv">
															<div id="rateYoBest<? echo $prod['ID']; ?>"></div>					  
															<span class="float-right"> $<? echo number_format($prod['Price'],2); ?> </span>					  
														</div>                         
													</div>                         
												</div>

												<div class="cvp">
                                                    <!--

                                                    // This logic was To Add to cart from store main page 

													<a href="javascript:void(0)" class="btn showModalProductDetailsMainSite px-auto main_btn_m hvr-underline-from-left_m" data-id="<? echo $prod['ID']; ?>" data-store="<? echo $prod['StoreId']; ?>">ADD TO CART</a>
                                                    -->

                                                    <a href="<?php echo $link; ?>" class="btn px-auto main_btn_m hvr-underline-from-left_m" data-id="<? echo $prod['ID']; ?>" data-store="<? echo $prod['StoreId']; ?>">ADD TO CART</a>
												</div>
										  
											</div>                         
										</div>
									</div>
								  </div>
								  
								   <script>
										$("#rateYoBest<? echo $prod['ID']; ?>").rateYo({
											starWidth:"20px",
											rating:<? echo $prod['Rate']; ?>
										});
										$("#rateYoBest<? echo $prod['ID']; ?>").rateYo('option', 'readOnly', true);
								   </script>
							<? }  												
						
						if(count($ARR_PRODS_FTRD) == 0){							echo '<div class="col-12 mt-lg-4 text-center"><h5 style=" border: 1px solid #aeaeae; padding: 5px; color: #786f6f; font-size: 18px;">No Services found</h5></div>';						}						?>
                        <div class="col-12 mt-lg-4 mt-2">
                            <nav class="pagination">
                                <ul>
                                    <?										$html = '';									for($page = 1; $page<= $number_of_page; $page++) {  										$active = '';										if(isset($_GET['page'])){											if(($page == $_GET['page']) || ($_GET['page'] == '' && $page == 1)){												$active = 'active';												}										}																				$html.= '<li class="'.$active.'"><a href = "'.$BASE_URL.'shop/products?page=' . $page . '">' . $page . ' </a></li>'; 									} 									echo $html;																		?>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<!--**********************************   Content body end   ***********************************-->
<? include "template$THEME/shop-front-footer.php"; ?>
<script>
function sortProducts() {
    window.location.href = '<? echo $BASE_URL;?>shop/products?id=<? echo $id?>&ob=' + document.getElementById('ob')
        .value;
}
function setRecords() {
    window.location.href = '<? echo $BASE_URL;?>shop/products?id=<? echo $id?>&ob=' + document.getElementById('ob')
        .value + '&records=' + document.getElementById('records').value;
}
</script>