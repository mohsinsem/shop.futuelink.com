<? include "template$THEME/shop-front-header.php"; 
   if(isset($_GET['unset'])){
   	$ipAddress = $_SERVER['REMOTE_ADDR'];
   	unset($_SESSION['IPCountry_'.$ipAddress]);
   
   }
   
   ?>
<link
   rel="stylesheet"
   href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css"
   />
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
   .advImage{
   width: 100%;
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
       font-size: 15px;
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
   /* .nearestShow  .slick-track{
   display: contents;
   } */
   .zoomWrapper{
   min-height: 155px;
   }
   .wrapper .price{
   font-weight: 600;
   font-size: 17px;
   /* text-shadow: 2px 2px 4px rgba(0,0,0,0.3); */
   }
   .cartDiv {
   background: #dee2e694;
   width: 46px;
   height: 33px;
   display: flex !important;
   justify-content: center !important;
   align-items: center !important;
   border-radius: 6px;
   }
   .price-cart-box {
   display: flex;
   justify-content: space-between;
   align-items: center;
   /* background: #efefef; */
   /* border: 1px solid #ddd; */
   padding: 4px 10px;
   border-radius: 6px;
   max-width: 100%;
   margin-top: 10px;
   }
   #product-front img{
   object-fit: contain !important;
   width: 95%;
   }
   .cart-icon {
   font-size: 20px;
   color: #1d4293;
   cursor: pointer;
   transition: color 0.3s ease, transform 0.2s ease;
   }
   .cart-icon:hover {
   color: #16357a; /* darker blue on hover */
   transform: scale(1.2);
   }
   .jq-ry-container>.jq-ry-group-wrapper>.jq-ry-group>svg{
   width: 13px;
   height: 12px
   }
   p.owner_name{
   font-size: 12px;
   display: inline-block;
   float: right;
   background: transparent!important;
   margin: 5px 0px 0px 0px;
   }
   p.product_title {
   display: -webkit-box;
   -webkit-line-clamp: 2;
   -webkit-box-orient: vertical;
   overflow: hidden;
   text-overflow: ellipsis;
   margin-bottom: 5px;
   }
   .ratingsDiv span{
   display: block;
   width: 100%;
   } 
   div#product-front{
   margin-bottom: 50px;
   }
   .col-5th {
   flex: 0 0 20%;
   max-width: 20%;
   padding: 0px 14px;
   }
   .jq-ry-container>.jq-ry-group-wrapper>.jq-ry-group>svg {
   width: 11px;
   height: 12px;
   }
   .jq-ry-container {
   padding: 0px;
   width: 70px !important;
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
	.col-5th {
			flex: 0 0 33.3333%;
			max-width: 33.3333%;
		}
   }

	/* Mobile (below 768px) — show 1 column */
	@media (max-width: 767px) {
		.col-5th {
			flex: 0 0 100%;
			max-width: 100%;
		}
		.view-all{
		margin-top: 20px;
		}
		.main-slider .slick-slide .slide-image{
			margin-top: 10px;
			margin-bottom: 15px;
			height: 160px !important;
		}
		.side-images img{
			/* margin-top: 10px;	 */
		}
		.slick-list.draggable {
			width: 100%;
			display: block;
		}
		.pt-50 {
			padding-top: 5px;
		}
		.heading-title{
			font-size: 16px !important;
			margin-bottom: 30px !important;
		}
		.main_btn_m{
			margin-bottom: 22px !important;
		}
		.inner_panel .wrapper {
			padding: 10px 0px !important;
			width: 100%;
			/* text-align: center; */
			margin: 0 auto;
		}
	}

   .main-slider {
   position: relative;
   width: 100%;
   height: 100%; /* Full-screen height */
   overflow: hidden;
   }
   .main-slider .slick-slide {
   position: relative;
   height: 100vh; /* Full-screen height */
   display: flex;
   align-items: center;
   justify-content: center;
   border-radius: 20px;
   }
   .main-slider .slick-slide .slide-image {
   /* position: absolute; */
   /* top: 0;
   left: 0; */
   width: 100%;             /* full width */
   height: 510px;           /* decent fixed height */
   object-fit: cover;       /* crop nicely instead of stretching */
   /* border-radius: 8px; */
   background-size: cover;
   background-position: center;
   background-repeat: no-repeat;
   border-radius: 20px;
   }
   .slick-slide::before {
   content: "";
   position: absolute;
   top: 0;
   left: 0;
   width: 100%;
   height: 100%;
   /* background: rgba(0, 0, 0, 0.7); */ /* Overlay with transparency */
   z-index: 2;
   }
   .slider-content {
   position: absolute;
   top: 50%;
   left: 50%;
   transform: translate(-50%, -50%);
   text-align: center;
   z-index: 3; /* Above overlay */
   color: #fff;
   }
   .slider-content h1 {
   font-family: "Playfair Display", serif;
   text-transform: capitalize;
   font-size: 3rem;
   margin-bottom: 1rem;
   }
   .slider-content p {
   font-size: 1.3rem;
   margin-bottom: 2rem;
   }
   .slider-content a {
   padding: 10px 20px;
   background: #ff6500;
   color: #fff;
   text-decoration: none;
   font-size: 1.2rem;
   border-radius: 5px;
   transition: 0.3s ease;
   }
   .slider-content a:hover {
   background: #ff4500;
   }
   .slick-dots {
   position: absolute;
   bottom: 30px; /* Position dots above the bottom */
   left: 50%;
   transform: translateX(-50%);
   display: flex;
   /* display: none !important; */
   justify-content: center;
   gap: 1rem;
   z-index: 3; /* Float above the slider */
   }
   .slick-dots li button {
   width: 20px; /* Smaller size for a cleaner look */
   height: 20px;
   background-color: rgba(255, 255, 255, 0.8); /* Transparent white */
   border-radius: 50%;
   border: none;
   cursor: pointer;
   display: flex;
   justify-content: center;
   align-items: center;
   transition: transform 0.3s ease, background-color 0.3s ease;
   }
   .slick-dots li button:hover {
   background-color: rgba(255, 255, 255, 1); /* Full white on hover */
   transform: scale(1.2); /* Slight zoom effect */
   }
   .slick-dots li.slick-active button {
   background-color: #ff6500;
   color: #ffffff;
   transform: scale(1.4); /* Enlarge active dot */
   }
   /* .side-images img {
   width: -webkit-fill-available;
   margin-bottom: 10px;
   border-radius: 12px;
   } */
   /* .side-images {
   display: flex;
   flex-direction: column;
   gap: 10px; 
   height: 500px;
   } */
   .header .item{
   height: 100% !important;
   }	
   .side-images img {
   width: 100%;              /* take full width of container */
   height: 160px;            /* set fixed height (adjust as needed) */
   object-fit: cover;        /* crop nicely without distortion */
   border-radius: 10px;      /* optional rounded corners */
   box-shadow: 0 4px 10px #21252952; /* optional shadow */
   border-radius: 15px;
   margin-bottom: 15px;
   }
   .side-images img::after {
   content: "";
   position: absolute;
   top: 0;
   left: 0;
   width: 100%;
   height: 100%;
   background: linear-gradient(
   rgba(255, 255, 255, 0.5), /* light shade at top */
   rgba(255, 255, 255, 0)    /* fade out */
   );
   pointer-events: none; /* allow clicks to pass */
   }
   .main-slider .slick-prev, 
   .main-slider .slick-next {
   position: absolute;
   top: 50%;
   transform: translateY(-50%);
   z-index: 1000;
   width: 45px;
   height: 45px;
   border-radius: 50%;
   border: none;
   background: linear-gradient(135deg, #ffffff, #f1f1f1);
   color: #333;
   font-size: 20px;
   font-weight: bold;
   display: flex;
   align-items: center;
   justify-content: center;
   cursor: pointer;
   box-shadow: 0 4px 12px rgba(0,0,0,0.15);
   transition: all 0.3s ease;
   opacity: 0;
   }
   .main-slider:hover .slick-prev,
   .main-slider:hover .slick-next {
   opacity: 1 !important;
   }
   /* hover effect */
   .main-slider .slick-prev:hover,
   .main-slider .slick-next:hover {
   background: linear-gradient(135deg, #ffda79, #ffc107);
   color: #fff;
   transform: translateY(-50%) scale(1.1);
   box-shadow: 0 6px 16px rgba(0,0,0,0.25);
   /* opacity: 1 !important; */
   }
   /* left button */
   .main-slider .slick-prev {
   left: 20px;
   }
   /* right button */
   .main-slider .slick-next {
   right: 20px;
   }
   .inner_panel {
   border: 1px solid #aeaeae4f;
   padding: 0px !important;
   margin-bottom: 45px;
   }
   .heading-title {
   color: #1d4293 !important;
   text-align: left;
   padding: 10px 20px;
   border-radius: 6px;
   font-size: 20px !important;
   text-shadow: 1px 1px 1px rgb(0 0 0 / 17%);
   text-shadow: 1px 1px 4px rgb(0 0 0 / 14%);
   text-transform: uppercase;
   letter-spacing: 2px;
   /* box-shadow: 0 2px 6px rgb(254 199 57) !important; */
   width: 100% !important;
   background: #c8cbcf38;
   }
   .inner_panel .wrapper{
   padding: 10px 20px;
   }
   .view-all{
   float: right;
   font-size: 13px;
   padding: 2px 10px !important;
   font-weight: 600;
   }
</style>
<section>
   <div class="outer header position-relative">
      <div class="container-fluid container-fluid-custom my-4">
         <div class="row">
            <!-- Left Slider -->
            <div class="col-md-8">
               <section class="main-slider">
                  <!-- item one -->
                  <div class="item">
                     <div class="slide-image" style="
                        background-image: url('<?php echo @$BASE_URL.'template1/img/home/banner1.png'?>');
                        "></div>
                     <div class="slider-content">
                        <!-- <h1>Welcome to Deluxe Room</h1>
                           <p>Experience the comfort and luxury.</p>
                           <a href="#book-now">Book Now</a> -->
                     </div>
                  </div>
                  <!-- item two -->
                  <div class="item">
                     <div class="slide-image" style="
                        background-image: url('<?php echo @$BASE_URL.'template1/img/home/banner2.png'?>');
                        "></div>
                     <div class="slider-content">
                        <!-- <h1>hotel grand sultan</h1>
                           <p>
                           	Lorem ipsum dolor sit, amet consectetur adipisicing elit. Voluptate
                           	voluptatem consequatur voluptatibus.
                           </p>
                           <a href="#book-now">Book Now</a> -->
                     </div>
                  </div>
                  <!-- item two -->
                  <div class="item">
                     <div class="slide-image" style="
                        background-image: url('<?php echo @$BASE_URL.'template1/img/home/banner3.png'?>');
                        "></div>
                     <div class="slider-content">
                        <!-- <h1>hotel grand sultan</h1>
                           <p>
                           	Lorem ipsum dolor sit, amet consectetur adipisicing elit. Voluptate
                           	voluptatem consequatur voluptatibus.
                           </p>
                           <a href="#book-now">Book Now</a> -->
                     </div>
                  </div>
               </section>
            </div>
            <? 
               $thumb1 = 'https://www.talkwhy.com';
               $thumb2 = 'https://ladgerz.com';
               $thumb3 = 'https://staging.stayyin.com';
               ?>
            <!-- Right Images -->
            <div class="col-md-4 side-images">
               <img src="<?php echo @$BASE_URL.'template1/img/home/thumb1.png'?>" alt="Talk why" 
                  onclick="window.open('<? echo $thumb1; ?>', '_blank');" style="cursor: pointer;">
               <img src="<?php echo @$BASE_URL.'template1/img/home/thumb2.png'?>" alt="Ladgerz" 
                  onclick="window.open('<? echo $thumb2; ?>', '_blank');" style="cursor: pointer;">
               <img src="<?php echo @$BASE_URL.'template1/img/home/thumb3.png'?>" alt="StayInn" 
                  onclick="window.open('<? echo $thumb3; ?>', '_blank');" style="cursor: pointer;">
            </div>
         </div>
      </div>
      <!-- <div class="container-fluid pd-0">
         <header class="banner banner-container">
         	<img src="<?php echo @$BASE_URL.'template1/img/banner1.png'?>" alt="Banner Image" class="banner-image img-fluid">
         
         	<div class="text-input">
         		<div id="latitudeAndLongitude"></div>
         		<div class="sc-21989d75-2 kiLVkU FindLocator w-100">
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
         
         </div> -->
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
<div class="container-fluid container-fluid-custom">
   <!--Deal on Play section start-->
   <section>
      <div class="row mt-lg-4 pt-2" style="display: none;">
         <?
            if($countTopNews != 0)
            {
            	while($row = $objDBCD14->fetchNextObject($rsNewsTop))
            	{
            	?>
         <!-- <div class="col-md-12 col-lg-4 col-sm-12">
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
            </div> -->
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
      <div class="inner_panel borderd-bottom ml-0 mr-0 mb-3 align-items-center nearestShow <? echo ($showNearest == true ? '' : 'd-none'); ?>"  id="nearest_stores">
         <div class="">
            <div class="">
               <h2 class="text-dark font-weight-normal-50 font-25 mb-md-2 mb-4 heading-title">
                  <? 
				  	$viewAll = $BASE_URL.'shop/stores/nearest';
                     echo '<i class="fa fa-tags" style=" font-size: 15px; margin-left: 10px; "></i> Nearest Stores'; ?>
					 <a class="btn btn-sm btn-primary view-all" href="<? echo $viewAll; ?>"> View All </a>
               </h2>
               <span class="line"></span>
            </div>
         </div>

		 
      <div class="nearestShow <? echo ($showNearest == true ? '' : 'd-none'); ?>">
         <div class="wrapper">
            <div class="carousel">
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
                        <img  class="img-fluid img-responsive" src="<? echo $image; ?>" alt="" />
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
      </div>
	  
      </div>
      <!-- Worldwide-->
      <div class="inner_panel borderd-bottom ml-0 mr-0 mb-3 align-items-center mt-5"  id="new_arival">
         <div class="">
            <div class="">
               <h2 class="text-dark font-weight-normal-50 font-25 mb-md-2 mb-4 heading-title">
                  <? 
				  	$viewAll = $BASE_URL.'shop/stores/worldwide';
                     echo '<i class="fa fa-tags" style=" font-size: 15px; margin-left: 10px; "></i> Worldwide Stores'; ?>
					 <a class="btn btn-sm btn-primary view-all" href="<? echo $viewAll; ?>"> View All </a>
               </h2>
               <span class="line"></span>
            </div>
         </div>
         <div class="wrapper">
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
                        <img  class="img-fluid img-responsive" src="<? echo $image; ?>" alt="" />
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
         </div>
      </div>
   </section>
   <!--Featured Products section start-->
   <section class="wrapper" id="best_seller">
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
      <div class="inner_panel card-body mt-5" style="padding-top: 0px !important;">
         <div class="">
            <div class="">
               <h2 class="text-dark font-weight-normal-50 font-25 mb-md-2 mb-4 heading-title">
                  <? 
                     echo '<i class="fa fa-tags" style=" font-size: 15px; margin-left: 10px; "></i> Best Seller'; ?>
               </h2>
               <span class="line"></span>
            </div>
         </div>
         <div class="row featured_card wrapper">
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
            <div class="col-5th">
               <div id="product-front">
                  <!-- <div id="ribbon1">
                     Best Seller
                     </div> -->
                  <div class="product-image zoomWrapper">
                     <img class="img-fluid img-responsive" src="<? echo $image; ?>" alt="" />
                  </div>
                  <div class="stats">
                     <div class="stats-container">
                        <div class="">
                           <div class="col-md-12">
                              <p class="product_title"><? echo $prod['Name']; ?></p>
                              <!-- <p class="owner_name sparkle u-hover--sparkle">Listed by: <? echo ucwords($prod['CustomerName']); ?></p> -->
                              <div class="ratingsDiv">
                                 <div id="rateYoBest<? echo $prod['ID']; ?>"></div>
                                 <p class="owner_name sparkle u-hover--sparkle">By: <? echo ucwords($prod['CustomerName']); ?></p>
                              </div>
                              <div class="price-cart-box">
                                 <div class="ratingsDiv">
                                    <div class="pricesDiv">
                                       <!-- <div id="rateYoBest<? echo $prod['ID']; ?>"></div>					   -->
                                       <span class="float-left"> $<? echo number_format($prod['Price'],2); ?> </span>					  
                                       <!-- <span class="float-left">PKR <? echo number_format($amountCnvtPk,2); ?> </span>					  
                                          <span class="float-left">AED <? echo number_format($amountCnvtAed,2); ?> </span>					   -->
                                    </div>
                                 </div>
                                 <div class="cartDiv">
                                    <a href="<? echo $link; ?>" target="_blank" class="" data-id="<? echo $prod['ID']; ?>" data-store="<? echo $prod['StoreId']; ?>">
                                    <i class="fa fa-shopping-cart cart-icon"></i>
                                    </a>
                                 </div>
                              </div>
                           </div>
                           <!-- <div class="col-md-12">
                              </div>                          -->
                        </div>
                        <div class="cvp">
                           <!--
                              // This logic was To Add to cart from store main page 
                              
                              <a href="javascript:void(0)" class="btn showModalProductDetailsMainSite px-auto main_btn_m hvr-underline-from-left_m" data-id="<? echo $prod['ID']; ?>" data-store="<? echo $prod['StoreId']; ?>">ADD TO CART</a>
                              -->
                           <!-- <a href="<?php echo $link; ?>" class="btn px-auto main_btn_m hvr-underline-from-left_m" data-id="<? echo $prod['ID']; ?>" data-store="<? echo $prod['StoreId']; ?>">ADD TO CART</a> -->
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
      </div>
   </section>
   <section>
      <? 
         foreach ($productsByCategory as $key=>$ARR_PRODS_FTRD){ 
                
            $parts = explode('|', $key);
            // Check if index 1 exists to avoid undefined offset error
            if (isset($parts[1])) {
               $heading = $parts[1];
            } else {
               $heading = '';
            }
            if (isset($parts[0])) {
               $brandId = $parts[0];
            }
         
         $ctId = isset($ARR_PRODS_FTRD[0]['CategoryId']) ? $ARR_PRODS_FTRD[0]['CategoryId'] : '';
         $viewAll = $BASE_URL.'shop/category/'.$ctId.'?filterIds='.$brandId;
            ?>
      <div class="inner_panel card-body" style="padding-top: 0px;"  id="brandIdDiv_<? echo $brandId; ?>">
         <div class="">
            <div class="">
               <h2 class="text-dark font-weight-normal-50 font-25 mb-md-2 mb-4 heading-title">
                  <? 
                     echo '<i class="fa fa-tags" style=" font-size: 15px; margin-left: 10px; "></i> ' .  $heading; ?>
                  <a class="btn btn-sm btn-primary view-all" href="<? echo $viewAll; ?>"> View All </a>
               </h2>
               <span class="line"></span>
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
            <div class="col-5th custom-pd-service">
               <div id="product-front">
                  <!-- <div id="ribbon">
                     Special Offer
                     </div> -->
                  <div class="product-image zoomWrapper">
                     <img class="img-fluid img-responsive" src="<? echo $image; ?>" alt="" />
                  </div>
                  <div class="stats">
                     <div class="stats-container">
                        <div class="">
                           <div class="col-md-12">
                              <p class="product_title"><? echo $prod['Name']; ?></p>
                              <div class="ratingsDiv">
                                 <div id="rateYoBest<? echo $prod['ID']; ?>"></div>
                                 <p class="owner_name sparkle u-hover--sparkle">By: <? echo ucwords($prod['CustomerName']); ?></p>
                              </div>
                              <div class="price-cart-box">
                                 <span class="price"> $<? echo number_format($prod['Price'],2); ?> </span>
                                 <div class="cartDiv">
                                    <a href="<? echo $link; ?>" target="_blank" class="" data-id="<? echo $prod['ID']; ?>" data-store="<? echo $prod['StoreId']; ?>">
                                    <i class="fa fa-shopping-cart cart-icon"></i>
                                    </a>
                                 </div>
                              </div>
                           </div>
                        </div>
                        <div class="cvp">
                           <!--
                              // This logic was To Add to cart from store main page 
                              
                              <a href="javascript:void(0)" class="btn showModalProductDetailsMainSite px-auto main_btn_m hvr-underline-from-left_m" data-id="<? echo $prod['ID']; ?>" data-store="<? echo $prod['StoreId']; ?>">ADD TO CART</a>
                              -->
                           <!-- <a href="<?php echo $link; ?>" class="btn px-auto main_btn_m hvr-underline-from-left_m" data-id="<? echo $prod['ID']; ?>" data-store="<? echo $prod['StoreId']; ?>">ADD TO CART</a> -->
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
               ?>
         </div>
      </div>
      <? } 					
         ?>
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
<script src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
<script>
   $(".main-slider").slick({
       autoplay: true,
       autoplaySpeed: 4000,
       lazyLoad: "progressive",
       speed: 600,
       arrows: true,
       dots: false,
       prevArrow: `
           <button type="button" class="slick-prev">
           <svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true" width="30" height="30" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round">
               <path d="M15 6l-6 6l6 6"></path>
           </svg>
           </button>
       `,
       nextArrow: `
           <button type="button" class="slick-next">
           <svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true" width="30" height="30" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round">
               <path d="M9 6l6 6l-6 6"></path>
           </svg>
           </button>
       `,
       cssEase: "cubic-bezier(0.87, 0.03, 0.41, 0.9)",
       responsive: [
           { breakpoint: 768, settings: { dots: false } } // Optional: Disable dots on small screens
       ]
   });
   
</script>
<?php include "map.php";?>