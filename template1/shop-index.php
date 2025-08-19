<? include "template$THEME/shop-front-header.php"; 

if(isset($_GET['unset'])){
	$ipAddress = $_SERVER['REMOTE_ADDR'];
	unset($_SESSION['IPCountry_'.$ipAddress]);

}

?>
<!--Home page content start-->
<style>
	body{
		overflow-x: hidden;
	}	
    .hover_card .card p{
        margin-bottom: 0px !important;
    }
    .wrapper .card-body{
        padding: 10px 0px !important;
    }
    .pt-100{
        padding-top: 100px !important;
    }
	.advImage:hover{
		cursor: pointer;
	}
	.advImage:hover{
		
	}
	.c-preview:hover {
		 background-position: 100% 100%;
	}
	.product_title{
		display: -webkit-box;
		-webkit-line-clamp: 2;
		-webkit-box-orient: vertical;
		overflow: hidden;
		text-overflow: ellipsis;
	}
	.product_title_store{
		font-weight: 700;
		font-size: 14px;
		line-height: 18px;
		color: #1d4293;
	}
	a.btn.add-item.d-flex.justify-content-center.align-items-center.viewIcon {
		float: right;
		color: #f44336;
		border: 1px solid;
		padding: 3px 5px;
	}
	.text {
		position: absolute;
		z-index: 999;
		left: 13%;
		right: 0;
		top: 60px;
		/* text-align: center; */
		width: 55%;
		color: #fff;
	}
	.text h1 {
		font-size: 23px;
		text-align: left;
	}
	a.btn.font-14.btn-black-custom {
		background: #000;
		color: #fff;
		border-radius: 50px;
		padding: 5px 16px;
		text-align: left;
		font-weight: 600;
	}
	span.storeDesc {
		color: #808080b0;
		display: block;
	}
	.banner-container {
		position: relative;
		width: 100%;
	}
	.banner-image {
		width: 100%;
		height: auto;
	}
	.text-input {
		position: absolute;
		top: 40%;
		left: 50%;
		transform: translate(-50%, -50%);
		padding: 10px;
		border-radius: 5px;
		display: flex;
		width: 50%;
	}
	#search-box-map-first{
		width: 100%;
		border: none !important;
		-webkit-box-pack: justify;
		border-radius: 8px;
		height: 51px;
		font-size: 17px;
	}
	.pd-0{
		padding: 0;
	}
	#search-box-map-first:focus {
		outline: none;
	}
	.gJwYAa{
		padding: 26px 10px;
		border-radius: 10px;
	}
	.kAZMlj{
		background: #1d4293;
		color: #fff;
		width: 102px;
		margin-left: 16px;
		box-shadow: none;
		font-size: 14px;
		display: inline-block;
		font-weight: 400;
		text-align: center;
		vertical-align: middle;
		touch-action: manipulation;
		cursor: pointer;
		border: 1px solid transparent;
		white-space: nowrap;
		padding: 6px 12px;
		line-height: 1.42857;
		border-radius: 4px;
		height: 52px;
		margin-top: 5% !important;
		font-weight: 600;
	}
	.gJwYAa img {
		width: 24px;
		height: 24px;
	}
	.text-banner{
		color: #1d4293;
		font-size: 35px !important;
		text-align: center;
		margin-bottom: 20px;
		background-color: rgba(255, 255, 255, .6);
	}
	.pt-50{
		padding-top: 50px;
	}
	
	#search-results{
		background-color: #fff;
		position: absolute!important;
		z-index: 1000;
		border-radius: 2px;
		border-top: 1px solid #d9d9d9;
		box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3);
		-moz-box-sizing: border-box;
		-webkit-box-sizing: border-box;
		box-sizing: border-box;
		overflow: hidden;
		left: 14px;
		width: 82%;
		top: 90%;
		list-style: none;
		padding: 0px 10px;
		border-color: rgb(206, 212, 218);
		border-width: 0px 1px 1px;
		box-shadow: rgba(0, 0, 0, 0.1) 1px 1px 5px 0px;
		border-bottom-left-radius: 8px;
		border-bottom-right-radius: 8px;
		max-height: 285px;
		overflow-y: auto;
	}
	#search-results li:before{
		content:"";
		padding:1px 1px 1px 0;
		height:22px;
		text-align:right;
		display:inline-block;
		width: 24px;
		background: url("<?php echo @$BASE_URL; ?>img/custom-location-pin.svg") no-repeat center right !important;
		
	}
	#search-results li:first-child {
		margin-top: 10px;
	}
	
	#search-results .f-14{
		margin-left: 7%;
		font-size: 16px;
		display: inline-block;
		margin-left: 10px;
		width: 85%;
	}
	
	#search-results .dark-gray{
		color: rgb(114, 114, 114) !important;
		font-size: 13px;
		margin-left: 6.5%;
		margin-top: -7px;
		width: 85%;
	}
	#search-results li {
		margin-bottom: 3px;
		padding: 2px 0px 5px 3px;
		border-bottom: 1px solid #aeaeae73;
	}
	ul#search-results li:hover {
		background-color: rgb(229, 229, 229);
		cursor: pointer;
	}
	.controls{
		margin-bottom: 10px;
		border: 1px solid transparent;
		border-radius: 2px 0 0 2px;
		box-sizing: border-box;
		-moz-box-sizing: border-box;
		/* height: 32px; */
		outline: none;
		box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3);
		width: 100%;
	}
	#locationDetails img{
		width: 20px;
	}
	#locationDetails{
		font-size: 17px;
		margin: 0px;
	}
	.pac-container{
		 z-index: 99999999999999999999;
	}
	.gmnoprint{
		display: none !important;
	}
	#searchInput{
		left: 0px !important;
	}
	#map-helper-tooltip {
		position: absolute;
		z-index: 999999;
		color: rgb(255, 255, 255);
		visibility: visible;
		opacity: 1;
		transition: visibility 0s linear 0s, opacity 300ms ease 0s;
		transform: translate(-50%, 0px);
		margin-left: auto;
		margin-right: auto;
		left: 50%;
		top: 55%;
		width: 60%;
		min-width: 275px;
		background: rgb(20, 30, 115);
		border-radius: 2px;
		box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 6px 0px, rgba(0, 0, 0, 0.12) 0px 0px 4px 0px;
		text-align: center !important;
	}
	.arrow_box::before {
		border-color: rgba(0, 0, 0, 0);
		border-width: 16px;
		margin-left: -16px;
	}
	.arrow_box::after {
		border-color: rgba(187, 61, 36, 0) rgba(187, 61, 36, 0) rgb(20, 30, 115);
		border-width: 10px;
		margin-left: -10px;
	}
	.arrow_box::after, .arrow_box::before {
		bottom: 100%;
		left: 50%;
		border: solid transparent;
		content: " ";
		height: 0px;
		width: 0px;
		position: absolute;
		pointer-events: none;
	}
	a.text-center.nearest-locations {
		text-align: center;
		display: block;
		font-size: 20px;
		color: #ffffff;
		margin-bottom: 15px;
		background: #f44336b0;
		margin: 17px auto;
		/* float: none; */
		/* display: block; */
		width: 239px;
		font-weight: 600;
		padding: 4px 6px 7px 5px;
		border-radius: 10px;
	}
	.ratingsDiv .float-right{
		clear: both;
    	display: block;
	}
	.nearestShow  .slick-track{
		display: contents;
	}
	.zoomWrapper{
		min-height: 155px;
	}
	@media only screen and (max-width: 600px) {
		.text-input{
			width: 100% !important;
			top: 50% !important;
		}
		.text-banner{
			font-size: 18px !important;
		}
		.banner-image{
			height: 174px;
		}
	}

	
	@media only screen and (min-width: 768px) and (max-width: 1024px)  {
		
		.advImageBanner{
			width: 100%;
   			height: 275px;
			margin-top: 15px;
		}
		.text{
			width: 42%;
		}
		.text-input{
			width: 85%;
			top: 50%;
		}
		.text-banner{
			font-size: 30px !important;
		}
	}
</style>

<section>
    <div class="outer header position-relative">
		<div class="container-fluid pd-0">
			<header class="banner banner-container">
				<img src="<?php echo @$BASE_URL.'template1/img/banner1.png'?>" alt="Banner Image" class="banner-image img-fluid">

				<div class="text-input">
					<div id="latitudeAndLongitude"></div>
					<?php //echo @$BASE_URL.'shop/stores/nearest'; ?>
					<div class="sc-21989d75-2 kiLVkU FindLocator w-100">
					<!-- <a href="javascript:void(0)" class="text-center nearest-locations">Get Nearest Stores</a> -->
						<h2 class="text-center text-banner">Place your order in <?php echo getIPDetails(); ?></h2>
						<div data-test="search-box-component" class="sc-21989d75-1 gJwYAa form-control d-flex justify-content-start align-items-center">
							<img src="<?php echo @$BASE_URL.'template1/img/custom-location-pin.svg'?>" class="pin-img mr-2" alt="pin location">
							
							<input type="text" id="search-box-map-first" class="f-16 f-m-14" value="" placeholder="Search for area, street name, landmark..." autocomplete="off">
							
							<div>
								<ul id="search-results"></ul>
							</div>
							
							<img onclick="getLocation()" data-testid="btn-locate-me" src="<?php echo @$BASE_URL.'template1/img/locate-mp.svg'?>" width="45" class="clickable" height="45"></div>
					</div>
					<button class="sc-21989d75-3 kAZMlj btn" data-testid="letsgo-btn">Let's go</button>
				</div>
			</header>
			
		</div>

		<!-- 
        <div id="big" class="owl-carousel owl-theme">
		 <?php                        
			$sections = '';                        
			if($countBanner != 0){                       	
				while($row = $objDBCD14->fetchNextObject($rsBanners)){					
					$img = "$UPLOAD_FOLDER$THEME/".$row->BannerPath;	                        	
			?>  
				<div class="item">
					<? if(trim($EDIT_TXT) != '') echo str_replace('ANCHORLINK', '<a class="editLink" href="'.$BASE_URL.$BACKEND_FOLDER.'banner.php?id='.$row->BannerId.'&type=1&frmId=268&fTypeId=21" target="blank"><i class="fa fa-edit"></i></a>', $EDIT_TXT); ?>
					<img src="<? echo $img; ?>" alt="images not found" >
					<div class="cover">
						<div class=""></div>
					</div>
				</div>
			<? } } ?>
        </div>
        <div class="container d-md-block d-none">
            <div class="row">
                <div class="col-lg-9 col-md-12  m-auto">
                    <div id="thumbs" class="owl-carousel owl-theme gsm_main">
						<?php                        
							$sections = ''; 
							$k = 0;		      
							$last = $countBanner2;	
							while($row = $objDBCD14->fetchNextObject($rsBanners2)){ 
							
							switch(($k + 1) % $last) { // array indexes are 0-based so add 1
								case 0 :
									$class = 'gsm_heading item abc mr-2';
									break;
								case 1 :
									$class = 'gsm_heading item abcds ml-2';
									break;
								default :
									$class = 'gsm_heading item';
							}	
						?> 
							<div class="<? echo $class; ?>">
								<? echo $row->BannerTitle; ?>
							</div>
						<? $k++; } ?>						
                      	
                    </div>
                </div>
            </div>
        </div>
		-->

    </div>

	<!--
    <div class="container-fluid shadow">
        <div class="row">
            <div class="col-md-11 m-auto py-2 products_sliderss visibility">
                <div class="slider position-relative">
				<?php                        
				while($row = $objDBCD14->fetchNextObject($rsProdCats2)){                        	
					$img = "$UPLOAD_FOLDER$THEME/".$row->Picture;
				?>  
                    <div>
                        <div class="text-center p-2">
							<? if(trim($EDIT_TXT) != '') echo str_replace('ANCHORLINK', '<a class="editLink" href="'.$BASE_URL.$BACKEND_FOLDER.'category.php?id='.$row->CategoryId.'&Frm=2&frmId=257&fTypeId=23" target="blank"><i class="fa fa-edit"></i></a>', $EDIT_TXT); ?>
							<a style="color: #54575b;" href="<? echo $BASE_URL; ?>shop/category/<? echo $row->CategoryId; ?>">	
								<img src="<?php echo $img; ?>" alt="" class="">
								<? echo $row->Category; ?>
							</a>	
                        </div>
                    </div>
				<? } ?>  
                </div>
            </div>
        </div>
    </div>
	-->

</section>


<div class="container">
    <!--Deal on Play section start-->
    <section>
        <div class="row mt-lg-4 pt-2">
		<?
		if($countTopNews != 0)
		{
			while($row = $objDBCD14->fetchNextObject($rsNewsTop))
			{
			?>
            <div class="col-md-12 col-lg-4 col-sm-12">
                <div class="">
					<? if(isset($row->Thumb) && $row->Thumb != ''){ 
						$imageAdv = $row->Thumb;
						$storeLink = $row->Url;
					?>
					<a class="c-preview" href="<? echo $storeLink; ?>">
						<img src="<?php echo @$BASE_URL.'uplds1/thumbs/'.$imageAdv; ?>" class="advImage advImageBanner" />
					</a>
						
					<? } ?>
					
					<div class="text"  id="nearest_loc_stores">
						<h1><? echo stripslashes($row->Title);?></h1>
						<p><? echo stripslashes($row->ShortDesc);?></p>
						<?php if($storeLink){ ?>
							<a class="btn font-14 btn-black-custom" href="<? echo $storeLink; ?>">Shop Now</a>
						<?php } ?>
					</div>

				</div>
            </div>
		<?php } } ?>
<!-- 
		<div class="col-md-12 col-lg-12 col-xl-12 col-sm-12 col-12" id="nearest_loc_stores">
		</div>	 -->
		<!--
            <div class="col-md-4 col-lg-4 col-xl-4 mt-md-0 mt-3 col-sm-12 col-12" >
                <div class="py-3 px-4">
                    <? if(isset($pckgBanners[2]) && isset($pckgBanners[2]->ThumbImg) && $pckgBanners[2]->ThumbImg != ''){ 
						$imageAdv = $pckgBanners[2]->ThumbImg;
						$storeLink = $pckgBanners[2]->StoreConcatLink;
						?>
						<a class="c-preview" href="<? echo $BASE_URL.'web/'.$storeLink; ?>">
							<img src="<?php echo @$BASE_URL.'uplds1/'.$imageAdv; ?>" class="advImage" />
						</a>
					<? }else{ ?>
						<img src="<?php echo @$BASE_URL.'template1/newTheme/shop_assets/images/Categories Green.png'; ?>" />
					<? } ?>
					
                </div>
            </div>
            <div class="col-md-4 col-lg-4 col-xl-4 mt-md-0 mt-3 col-sm-12 col-12">
                <div class="py-3 px-4">
					 <? if(isset($pckgBanners[3]) && isset($pckgBanners[3]->ThumbImg) && $pckgBanners[3]->ThumbImg != ''){ 
						$imageAdv = $pckgBanners[3]->ThumbImg;
						$storeLink = $pckgBanners[3]->StoreConcatLink;
						?>
						<a class="c-preview" href="<? echo $BASE_URL.'web/'.$storeLink; ?>">
							<img src="<?php echo @$BASE_URL.'uplds1/'.$imageAdv; ?>" class="advImage" />
						</a>
					<? }else{ ?>
						<img src="<?php echo @$BASE_URL.'template1/newTheme/shop_assets/images/Categories Pink.png'; ?>" />
					<? } ?>
                </div>
            </div>
		-->	
        </div>
    </section>
    

    <!--Best Seller items section start-->
    <section class="wrapper pt-50">
		<div class="row borderd-bottom ml-0 mr-0 mb-3 align-items-center">
            <div class="col-md-6 pl-lg-0">
                <h2 class="text-blue font-weight-normal-50"></h2>
            </div>
            <div class="col-md-6 text-md-right text-left pr-lg-0">
                <ul class="pl-0 arrvial_items d-flex align-items-center h-100 justify-content-md-end justify-content-start">
                    <li class="nearestShow <? echo ($showNearest == true ? '' : 'd-none'); ?>"><a href="#nearest_stores"> Nearest Stores </a></li>
                    <li><a href="#new_arival"> Worldwide Stores </a></li>
                    <li><a href="#best_seller">Best seller</a></li>
                </ul>
            </div>
        </div>

		<!-- Nearest -->				
		<div class="row borderd-bottom ml-0 mr-0 mb-3 align-items-center nearestShow <? echo ($showNearest == true ? '' : 'd-none'); ?>"  id="nearest_stores">
            <div class="col-md-6 pl-lg-0">
                <h2 class="text-blue font-weight-normal-50">Nearest Stores</h2>
            </div>
            <div class="col-md-6 text-md-right text-left pr-lg-0">
            </div>
        </div>
        <div class="nearestShow <? echo ($showNearest == true ? '' : 'd-none'); ?>">
			<div class="row">
			
			<?         
			$PROD_COUNTER = 0;            
			foreach ($rsStoresNearest as $singleStore){            	
				$qty = 1; 
				if($singleStore['StoreLogo'] != ''){
					$image = $BASE_URL.'uplds1/'.$singleStore['StoreLogo'];
				}
				else{
					$image = $BASE_URL.'uplds1/no-image.webp';
				}
						?> 
					<div class="col-md-4 col-lg-3 col-sm-6">
						<div id="product-front">
							<div class="product-image zoomWrapper">
								<div class="lazyImagestyles__LazyContainer-sc-cl9o9m-2 frAsUK">
									<div class="lazyImagestyles__FadeContainer-sc-cl9o9m-1 hIekte d-flex justify-content-center align-items-center w-100">
									<div style="transition: opacity 500ms ease-in-out 0s; opacity: 1; display: inline-block;">
											<img src="<? echo $image; ?>"  data-zoom-image="<? echo $image; ?>" class="zoomImg img-fluid img-responsive" alt="<? echo $singleStore['Name']; ?>" style="max-height: 130px !important; width: 100%;  object-fit: contain;">
										</div>
									</div>
								</div>
								
								<!--<img  class="img-fluid img-responsive" src="<? echo $image; ?>" alt="" />-->
							</div>
							<div class="stats">        	
								<div class="stats-container">
									<div class="">
										<div class="col-md-12">
											<p class="product_title_store">
											<? echo $singleStore['Name'] ? ucwords($singleStore['Name']) : $singleStore['CustomerName']; ?>
		
												<div class="ratingsDiv">
													<div id="rateYoStoresNearest<? echo $singleStore['CustomerId']; ?>"></div>				  				  
												</div>    											
										
											</p>	
				
											<span class="storeDesc"> 
												Open Time: <? echo $singleStore['StoreInfoStartTime']; ?>
											</span>	
											<span class="storeDesc">			  
												Close Time: <? echo $singleStore['StoreInfoEndTime']; ?>
											</span>	

											<span class="storeDesc">
												Distance: <? echo $singleStore['distance']; ?> KM
											</span>
										</div>                        
									</div> 

									<div class="cvp">
										<a href="<?php echo $BASE_URL.'web/'.$singleStore['StoreConcatLink']; ?>" class="btn px-auto main_btn_m hvr-underline-from-left_m" data-id="<? echo $singleStore['ID']; ?>" data-store="<? echo $singleStore['CustomerId']; ?>">Go to Store</a>
									</div>
									
								</div>                         
							</div>
						</div>
					</div>
					
			<? } ?>
			</div>
        </div>


		<!-- Worldwide-->
        <div class="row borderd-bottom ml-0 mr-0 mb-3 align-items-center"  id="new_arival">
            <div class="col-md-6 pl-lg-0">
                <h2 class="text-blue font-weight-normal-50">Worldwide Stores</h2>
            </div>
            <div class="col-md-6 text-md-right text-left pr-lg-0">
            </div>
        </div>
        <div class="carousel">
		
		<?            
		$PROD_COUNTER = 0;            
		foreach ($rsStores as $singleStore){            	
			$qty = 1; 
			if($singleStore['StoreLogo'] != ''){
				$image = $BASE_URL.'uplds1/'.$singleStore['StoreLogo'];
			}
			else{
				$image = $BASE_URL.'uplds1/no-image.webp';
			}
           	        ?> 
				<div class="col-md-4 col-lg-3 col-sm-6">
					<div id="product-front">
						<div class="product-image zoomWrapper">
							<div class="lazyImagestyles__LazyContainer-sc-cl9o9m-2 frAsUK">
								<div class="lazyImagestyles__FadeContainer-sc-cl9o9m-1 hIekte d-flex justify-content-center align-items-center w-100">
								   <div style="transition: opacity 500ms ease-in-out 0s; opacity: 1; display: inline-block; min-height: 160px;">
								  		 <img src="<? echo $image; ?>"  data-zoom-image="<? echo $image; ?>" class="zoomImg img-fluid img-responsive" alt="<? echo $singleStore['Name']; ?>" style="max-height: 130px !important; width: 100%;  object-fit: contain; vertical-align: middle;" >
									</div>
								</div>
							</div>
							 
							<!--<img  class="img-fluid img-responsive" src="<? echo $image; ?>" alt="" />-->
						</div>
						<div class="stats">        	
							<div class="stats-container">
								<div class="">
									<div class="col-md-12">
										<p class="product_title_store">
										<? echo $singleStore['Name'] ? ucwords($singleStore['Name']) : $singleStore['CustomerName']; ?>
	
											<div class="ratingsDiv">
												<div id="rateYoStores<? echo $singleStore['CustomerId']; ?>"></div>				  				  
											</div>    											
									
										</p>	

										<span class="storeDesc"> 
											Open Time: <? echo $singleStore['StoreInfoStartTime']; ?>
										</span>	
										<span class="storeDesc">			  
											Close Time: <? echo $singleStore['StoreInfoEndTime']; ?>
										</span>	
									</div>                        
								</div> 

								<div class="cvp">
									<a href="<?php echo $BASE_URL.'web/'.$singleStore['StoreConcatLink']; ?>" class="btn px-auto main_btn_m hvr-underline-from-left_m" data-id="<? echo $singleStore['ID']; ?>" data-store="<? echo $singleStore['CustomerId']; ?>">Go to Store</a>
								</div>
								
							</div>                         
						</div>
					</div>
				  </div>
				
		<? } ?>
        </div>
    </section>
	
    <!--Featured Products section start-->
    <section class="wrapper pt-5" id="best_seller">
        <div>
            <? if(isset($rsNewsBannerOne->Id)){ 
				$imageAdv = $rsNewsBannerOne->Thumb;
				$storeLink = $rsNewsBannerOne->Url;
			?>
			<a class="c-preview" href="<? echo $storeLink; ?>">
				<img src="<?php echo @$BASE_URL.'uplds1/thumbs/'.$imageAdv; ?>" class="advImage" />
			</a>
			<? } ?>
        </div>
        <div class="row borderd-bottom ml-0 mr-0 pt-5 mb-3 align-items-center">
            <div class="col-md-6 pl-lg-0">
                <h2 class="text-blue font-weight-normal-50">Best Seller</h2>
            </div>
            <div class="col-md-6 text-md-right text-left pr-lg-0">
            </div>
        </div>
        <div class="row featured_card">
		<?            
		$PROD_COUNTER = 0;    
		
		$rwCurrPk = $objDBCD14->queryUniqueObject("SELECT ConversionRate FROM tbl_gf_currency WHERE Currency = 'PKR'");
		$rwCurrAed = $objDBCD14->queryUniqueObject("SELECT ConversionRate FROM tbl_gf_currency WHERE Currency = 'AED'");

		foreach ($ARR_PRODS_BEST_SELLER as $prod){            	
			$qty = 1; 
			$image = $prod['Image'];
					
			if(isset($_SESSION["CART_PRODUCTS"][$prod['ID']]["productQty"])){            		
				$qty = $_SESSION["CART_PRODUCTS"][$prod['ID']]["productQty"];            	
			}            
			
			$link = $BASE_URL.'web/'.$prod['StoreConcatLink'].'/'.$prod['Slug'];

			$amountCnvtPk = roundMe_2Digits($prod['Price'] * $rwCurrPk->ConversionRate);
			$amountCnvtAed = roundMe_2Digits($prod['Price'] * $rwCurrAed->ConversionRate);
			?> 
				 <div class="col-md-4 col-lg-3 col-sm-6">
					<div id="product-front">
						<div id="ribbon">
						  Best Seller
						  </div>
						  
						<div class="product-image zoomWrapper">
							<a href="javascript:void(0)" class="btn add-item d-flex justify-content-center align-items-center showModalProductDetailsMainSite viewIcon"  data-id="<? echo $prod['ID']; ?>" data-store="<? echo $prod['StoreId']; ?>">
								<i class="fas fa-eye text-center"></i>
								<!--<span>View</span>-->
							</a>
							<div class="lazyImagestyles__LazyContainer-sc-cl9o9m-2 frAsUK">
								<div class="lazyImagestyles__FadeContainer-sc-cl9o9m-1 hIekte d-flex justify-content-center align-items-center w-100">
								   <div style="transition: opacity 500ms ease-in-out 0s; opacity: 1; display: inline-block;"><img src="<? echo $image; ?>"  data-zoom-image="<? echo $image; ?>" class="zoomImg img-fluid img-responsive" alt="<? echo $prod['ServiceTitle']; ?>"></div>
								</div>
							</div>
							 
							<!--<img  class="img-fluid img-responsive" src="<? echo $image; ?>" alt="" />-->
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
											<div class="pricesDiv">
												<div id="rateYoBest<? echo $prod['ID']; ?>"></div>					  
												<span class="float-right"> $<? echo number_format($prod['Price'],2); ?> </span>					  
												<span class="float-right">PKR <? echo number_format($amountCnvtPk,2); ?> </span>					  
												<span class="float-right">AED <? echo number_format($amountCnvtAed,2); ?> </span>					  
											</div>                         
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
            <? } ?>
        </div>
    </section>
    <!--Deal of the Day Section start-->
    <section>
        <div class="row borderd-bottom ml-0 mr-0 mb-5 pt-5">
            <div class="col-md-6 pl-lg-0">
                <h2 class="text-blue font-weight-normal-50 pb-2 text-capitilize">Deal of the day</h2>
            </div>
        </div>
        <div class="row">
					
		<?
		if($countTopBottom != 0)
		{
			while($row = $objDBCD14->fetchNextObject($rsNewsBottom))
			{
				$imageAdv = $row->Thumb;
				$storeLink = $row->Url;
						
			?>
				<div class="col-md-6 col-lg-6 col-xl-6 col-12 mb-5">
					<div class="bg_product d-none d-lg-block" style="background: url('<?php echo @$BASE_URL.'uplds1/thumbs/'.$imageAdv; ?>'), #fff1e3;">
						<div>
							<h2><? echo stripslashes($row->Title);?></h2>
							<p><? echo stripslashes($row->ShortDesc);?></p>
							<?php if($storeLink){ ?>
								<a class="btn font-14" href="<? echo $storeLink; ?>">Shop Now</a>
							<?php } ?>
						</div>
					</div>
				</div>
			<?php } } ?>	
		
        
            <div class="col-12">
                <? if(isset($rsNewsBannerSecond->Id)){ 
					$imageAdv = $rsNewsBannerSecond->Thumb;
					$storeLink = $rsNewsBannerSecond->Url;
				?>
				<a class="c-preview" href="<? echo $storeLink; ?>">
					<img src="<?php echo @$BASE_URL.'uplds1/thumbs/'.$imageAdv; ?>" class="advImage" />
				</a>
				<? } ?>
            </div>
        </div>
    </section>
	<?
	if($countBlogs != 0)
	{ 
	?>
    <!--Blog Section start-->
    <section>
        <div class="row borderd-bottom ml-0 mr-0 mb-5 mt-5">
            <div class="col-md-6 pl-lg-0">
                <h2 class="text-blue font-weight-normal-50 pb-2 text-capitilize">Latest Form Blog</h2>
            </div>
        </div>
        
        <div class=" mt-5 mb-5 carousel_slider">
		<?
		if($countBlogs != 0)
		{
			while($row = $objDBCD14->fetchNextObject($rsBlogs))
			{
				$addDtTm = explode(' ', $row->AddedAt);
				
				if($row->SEOURLName != '')
					$link = 'blog/'.$row->SEOURLName;
				else
					$link = "shop-newsdtl.php?id=".$row->NewsId;
			?>
            <div class="mb-4 mr-3">
                <div class="card border-0 bg_blog">
                    <div>
						<? if(trim($EDIT_TXT) != '') echo str_replace('ANCHORLINK', '<a class="editLink" href="'.$BASE_URL.$BACKEND_FOLDER.'news.php?id='.$row->NewsId.'&type=1&frmId=271&fTypeId=14" target="blank"><i class="fa fa-edit"></i></a>', $EDIT_TXT); ?>
                        <img src="<?php echo $BASE_URL."uplds1/".$row->NewsImage; ?>" class="w-100" alt="">
                        <div class="date">
                            <p><span class="font-weight-bold"><? echo date('d',strtotime($row->AddedAt)); ?></span> <? echo date('M',strtotime($row->AddedAt)); ?></p>
                        </div>
                    </div>
                    <div class="bg-light p-3">
                        <div class="row">
                            <div class="col-6">
                                <p class="comments"><i class="fas fa-user font-12"></i> <? echo stripslashes($row->Category); ?></p>
                            </div>
                            <div class="col-6 text-right">
                                <p class="comments">
                                    <span>
                                        <i class="far fa-comment-alt"></i> (15)
                                    </span>
                                    <span class="pl-2">
                                        <i class="far fa-heart"></i> (225)
                                    </span>
                                </p>
                            </div>
                        </div>
                        <h5><? echo stripslashes($row->NewsTitle);?></h5>
						<p class="text-secondary font-14"><? echo stripslashes($row->ShortDescription);?></p>
						<button class="btn"><a style="color: #fff;" href="<? echo $link; ?>">Continue Reading</a></button>
						<? if($row->ImageURL){ ?>
							<button class="btn"><a style="color: #fff;" target="_blank" href="<? echo $row->ImageURL; ?>">Youtube Link</a></button>
						<? } ?>
                    </div>
                </div>
            </div>
		<? } } ?>	
        </div>
    </section>
	<? } ?>	
</div>

<? foreach ($ARR_PRODS_SALE as $prod){ ?>
<script>
	$("#rateYoCarousel<? echo $prod['ID']; ?>").rateYo({
		starWidth:"20px",
		rating:<? echo $prod['Rate']; ?>
	});
	$("#rateYoCarousel<? echo $prod['ID']; ?>").rateYo('option', 'readOnly', true);
</script>
<?	} ?>

<? foreach ($rsStores as $singleStore){  ?>
<script>
	$("#rateYoStores<? echo $singleStore['CustomerId']; ?>").rateYo({
		starWidth:"20px",
		rating:<? echo $singleStore['Rate']; ?>
	});
	$("#rateYoStores<? echo $singleStore['CustomerId']; ?>").rateYo('option', 'readOnly', true);
</script>
<?	} ?>

<? foreach ($rsStoresNearest as $singleStore){  ?>
<script>
	$("#rateYoStoresNearest<? echo $singleStore['CustomerId']; ?>").rateYo({
		starWidth:"20px",
		rating:<? echo $singleStore['Rate']; ?>
	});
	$("#rateYoStoresNearest<? echo $singleStore['CustomerId']; ?>").rateYo('option', 'readOnly', true);
</script>
<?	} ?>
	
<!--**********************************
   Content body end
   ***********************************-->
<? include "template$THEME/shop-front-footer.php"; ?>

<script src="https://polyfill.io/v3/polyfill.min.js?features=default"></script>
<script type="text/javascript" src="<?php echo @$BASE_URL; ?>vendor/jquery.microtip-master/jquery.microtip.js"></script>
<script src='<?php echo @$BASE_URL.'template1/newTheme/js/jquery.elevatezoom.js'; ?>' ></script>
<script>
	
	$(".microtip").microtip({
	  bg: true, // Set to false to remove .bg class, gradient background, rounded corners and dropdown
	  attr: 'title', // The tooltip text will be read from this attribute
	  position: 'top', // Set to 'top' to position the tooltip above the element
	  textColor: '', // Override the default text color (specified in CSS file)
	  offset: 8 // Amount in pixels tooltip should be offset from the element
	});
	
	setTimeout(function(){ 
		$(".zoomImg").elevateZoom({easing : true});
	}, 1500);
</script>


<?php include "map.php";?>
