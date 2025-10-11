<? include "template$THEME/shop-front-header.php"; ?>
<!--product page content start-->
<style>
   .sidebar.sticky {
   position: fixed;
   /* top: 0; */
   /* left: 0; */
   box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
   /* background: #f8f8f8; */
   margin-top: -4%;
   }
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
   top: 0.5% !important;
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
   .col-5th {
   flex: 0 0 20%;
   max-width: 20%;
   padding: 0px 14px;
   }
   .container-custom{
   max-width: 1340px;
   }
   .zoomWrapper{
   padding: 0px;
       border: unset !important;
   }
   #product-front img{
   padding: 0px 10px;
   width: 100%;
   object-fit: contain;
   border-radius: 7%;
   height: 150px;
   margin-top: 10px;
   margin-bottom: 10px;
   }
   p.product_title{
   display: -webkit-box;
   -webkit-line-clamp: 2;
   -webkit-box-orient: vertical;
   overflow: hidden;
   text-overflow: ellipsis;
   margin-bottom: 5px;
   }
   li.category-item.active > a {
   color: #fec739;
   font-weight: 500;
   }
   .categories-bar {
   /* border: 1px solid #2125295c;
   border-radius: 6px;
   background: #1d42930d !important; */

   max-height: 520px;   /* limit height */
   overflow-y: auto;    /* enable vertical scroll */
   overflow-x: hidden;  /* prevent horizontal scroll */
   scrollbar-width: thin;        /* Firefox */
   scrollbar-color: #ccc #f8f9fa; /* Firefox */
   }
   .categories-list {
   display: flex;
   gap: 20px;
   flex-wrap: wrap; /* wrap on small screens */
   padding: 6px;
   }
   .category-item {
   position: relative;
   }
   .category-item > a {
   text-decoration: none;
   color: #0d3b8c;
   font-weight: 500;
   padding: 5px 12px;
   display: block;
   transition: color 0.2s, background 0.2s;
   }
   .category-item > a:hover {
    color: #fff;
    background: #1d4293c4;
    border-radius: 4px;
    box-shadow: 0 4px 10px rgba(29, 66, 147, 0.3);
   /* transform: translateX(5px); */
   }
   .submenu {
   display: none;
   position: absolute;
   top: 100%;
   left: 0;
   background: #fff;
   min-width: 180px;
   border: 1px solid #ddd;
   padding: 8px 0;
   z-index: 1000;
   box-shadow: 0 2px 6px rgba(0,0,0,0.1);
   }
   .submenu li {
   /* padding: 5px 15px; */
   border-bottom: 1px solid #aeaeae87;
   }
   .submenu li a {
      text-decoration: none;
      color: #333;
      font-size: 14px;
      display: block;
      padding: 8px 0px 8px 15px;
   }
   .submenu li a:hover {
      color: #fff;
      background: #1d4293c4;
      box-shadow: 0 4px 10px rgba(29, 66, 147, 0.3);
      transform: translateX(5px);
   }
   .category-item:hover .submenu {
   display: block;
   }
   .categories-bar.sticky {
   position: fixed;
   /* top: 11%;
   left: 0;
   box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1) !important;
   background: #000000b5 !important;
   margin-top: 0% !important;
   width: 100%;
   z-index: 1;
   border: 1px solid #aba596; */
   width: 310px;
   /* z-index: -1; */
   }
   .sticky .category-item > a{
   color: #fff !important;
   }
   .submenu {
   max-height: 450px;   /* limit height */
   overflow-y: auto;    /* enable vertical scroll */
   overflow-x: hidden;  /* prevent horizontal scroll */
   scrollbar-width: thin;        /* Firefox */
   scrollbar-color: #ccc #f8f9fa; /* Firefox */
   }
   /* For Webkit (Chrome, Edge, Safari) */
   .submenu::-webkit-scrollbar {
   width: 6px;
   }
   .submenu::-webkit-scrollbar-track {
   background: #f8f9fa;
   }
   .submenu::-webkit-scrollbar-thumb {
   background-color: #ccc;
   border-radius: 10px;
   }
   .heading-title{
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
   .jq-ry-container>.jq-ry-group-wrapper>.jq-ry-group>svg{
      width: 11px;
      height: 12px
   }
   p.owner_name{
      font-size: 14px;
      display: inline-block;
      float: right;
      background: transparent!important;
   }
   .jq-ry-container{
      padding: 0px;
      width: 70px !important;
   }
   div#product-front{
      margin-bottom: 20px;
      box-shadow: 1px 1px 9px 1px #bdb5b5a3 !important;
          border-radius: 8px;
   }
   .stats-container{
      min-height: 120px;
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
    max-width: 250px;
    margin-top: 10px;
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


   /* Card styling */
.card {
  border: 1px solid #e0e0e0;
  border-radius: 12px;
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
}

/* Title */
.card-title {
  font-size: 1.1rem;
  font-weight: 600;
  color: #333;
  border-bottom: 1px solid #f0f0f0;
  padding-bottom: 8px;
  margin-bottom: 15px;
}

/* Labels */
.form-label {
  font-size: 0.9rem;
  font-weight: 500;
  color: #555;
}

/* Input box */
.form-control {
  border-radius: 8px;
  border: 1px solid #ccc;
  box-shadow: none;
  transition: all 0.3s ease;
}
.form-control:focus {
  border-color: #1d4293; /* match your blue theme */
  box-shadow: 0 0 5px rgba(29, 66, 147, 0.3);
}
.card-header, .card-body{
   padding: 1.25rem !important;
}
/* Checkbox */
.form-check {
  margin-bottom: 8px;
}
.form-check-input {
  cursor: pointer;
  accent-color: #33333369; /* blue check color */
}
.form-check-label {
   font-size: 16px;
    color: #333333b3;
    cursor: pointer;
    transition: color 0.2s;
    margin-top: 3px;
}
.form-check-label:hover {
      color: #fec739;
}

/* Section headings (like Types) */
h6 {
  font-size: 0.95rem;
  font-weight: 600;
  color: #222;
  margin-top: 15px;
  margin-bottom: 10px;
}


.form-check {
    display: flex;
    align-items: center;
    margin-bottom: 10px;
    cursor: pointer;
}

.form-check-input {
    appearance: none;              /* remove default browser style */
    width: 18px;
    height: 18px;
    border: 2px solid #1d4293;     /* blue theme border */
    border-radius: 4px;            /* square with slight rounding */
    margin-right: 8px;
    position: relative;
    cursor: pointer;
    transition: all 0.2s ease-in-out;
}

.form-check-input:checked {
    /* background-color: #1d4293; */
    border-color: #1d4293;
}

.form-check-input:checked::after {
   content: "✔";
    color: #fff;
    font-size: 11px;
    position: absolute;
    top: -3px;
    left: 0px;
}

.form-check-label {
    font-size: 15px;
    color: #333;
    cursor: pointer;
    transition: color 0.2s;
}

.form-check-label:hover {
    color: #1d4293;                /* highlight label on hover */
}

.custom-pd-service{
   padding: 3px 10px;
}
#sectionDiv{
   min-height: 700px;
}
.inner_panel{
   border: 1px solid #aeaeae4f;
   padding: 0px !important;
   margin-bottom: 45px;
}
.row.wrapper{
   padding: 10px 20px;
   
}
/* ✅ iPad / Tablet (between 768px and 1024px wide) */
      @media only screen and (min-width: 768px) and (max-width: 1024px) {
         /* .card{
            border: 1px solid #ffffff;
         } */
            .categories-bar.sticky{
                   width: 245px;
            }
      }
   /* Tablet (3 per row) */
   @media (max-width: 992px) {
   .col-5th {
   flex: 0 0 33.33%;
   max-width: 33.33%;
   }
   .categories-bar {
      max-height: 320px;
      margin-bottom: 50px;
      border: 1px solid #aeaeae5c;
      border-radius: 14px;
   }
   .categories-bar.sticky{
      position: unset;
   }
   .form-check {
      display: inline-block;
      align-items: center;
      margin-bottom: 10px;
      cursor: pointer;
      min-width: 32%;
   }
   }
   /* Mobile (1 per row) */
   @media (max-width: 576px) {
   .col-5th {
   flex: 0 0 100%;
   max-width: 100%;
   }
   .price-cart-box{
      width: 100%;
      max-width: 100%;
   }
   }
   /* Target exactly 2560x1440 screens */
   @media screen and (width: 2560px) and (height: 1440px) {
   .categories-bar.sticky {
   top: 5%;
   }
   }
</style>
<div class="container container-custom">
   <!-- <div class="categories-bar bg-white shadow-sm">
      <ul class="categories-list list-unstyled d-flex justify-content-center mb-0">
         <?php															
           
            $rsHomeCatProds = getMenuCategoriesWithBrands($objDBCD14);															
            while($row = $objDBCD14->fetchNextObject($rsHomeCatProds)){ 
                
                $rsCats1 = $count = '';
                $rsCats1 = $objDBCD14->query("SELECT * FROM tbl_gf_category_brands WHERE CatId = " . $row->CategoryId . " ORDER BY BrandName ASC");
                $count = $objDBCD14->numRows($rsCats1);
            ?>
         <li class="category-item <? echo ($id == $row->CategoryId ? 'active' : '' ); ?>">
            <a href="<? echo $BASE_URL; ?>shop/<? echo ($isPromotion == 1 ? 'category_promotions' : 'category'); ?>/<? echo $row->CategoryId; ?>">  <? echo $row->Category;?> <i class="fa fa-chevron-down ms-1"></i></a>
            <? if($count > 0){ ?>
            <ul class="submenu list-unstyled">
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
   </div> -->

   <? 
      if($catId == ''){
         $catId = 4;
      }
      $rsCats1 = $count = '';
      $rsCats1 = $objDBCD14->query("SELECT * FROM tbl_gf_category_brands WHERE CatId = " . $catId . " ORDER BY BrandName ASC");
      $count = $objDBCD14->numRows($rsCats1);
   
   ?>
   <section class="pt-md-1 pb-5 mt-4" id="sectionDiv">
      <div class="row">
         
         <div class="col-md-12 col-lg-3 col-md-3">
            <div class="categories-bar">
                  <div class="card shadow-sm mb-3">
                     <div class="card-body">
                        <h5 class="card-title mb-3">Filters</h5>

                        <!-- Search -->
                        <div class="mb-3">
                           <label for="search" class="form-label">Search</label>
                           <input type="text" class="form-control" id="search" placeholder="Search">
                        </div>

                        <!-- Types -->
                        <h6 class="mb-2">Brands</h6>

                        <? 
                           while($row2 = $objDBCD14->fetchNextObject($rsCats1))
                           { ?>
                              <div class="form-check">
                                 <input class="form-check-input" value="<? echo $row2->BrandId; ?>" type="checkbox" id="brandFilter<? echo $row2->BrandId; ?>">
                                 <label class="form-check-label" for="brandFilter<? echo $row2->BrandId; ?>">
                                 <? echo $row2->BrandName; ?>
                                 </label>
                              </div>
                              
                        <?   } ?>

                        <div class="form-check" style="opacity: 0;">
                           <input class="form-check-input" value="" type="checkbox" id="brandFilter0">
                        </div>
                        
                     </div>
                  </div>
            </div>
         </div>

         <div class="col-md-12 col-lg-9 col-xl-9 mt-md-2 mt-0" id="mainDiv">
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

                  ?>
            <div class="inner_panel card-body" style="padding-top: 0px;"  id="brandIdDiv_<? echo $brandId; ?>">
               <div class="">
                  <div class="">
                     <h2 class="text-dark font-weight-normal-50 font-25 mb-md-2 mb-4 heading-title">
                        <? 
                        echo '<i class="fa fa-tags" style=" font-size: 15px; margin-left: 10px; "></i> ' .  $heading; ?>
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

                  <div class="col-lg-3 col-md-4 col-sm-12 col-12 custom-pd-service">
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
                     if(count($productsByCategory) == 0){							echo '<div class="col-12 mt-lg-4 text-center"><h5 style=" border: 1px solid #aeaeae; padding: 5px; color: #786f6f; font-size: 18px;">No Services found</h5></div>';						}						?>
                  <!-- <div class="col-12 mt-lg-4 mt-2">
                     <nav class="pagination">
                         <ul>
                             <?										$html = '';									for($page = 1; $page<= $number_of_page; $page++) {  										$active = '';										if(isset($_GET['page'])){											if(($page == $_GET['page']) || ($_GET['page'] == '' && $page == 1)){												$active = 'active';												}										}																				$html.= '<li class="'.$active.'"><a href = "'.$BASE_URL.'shop/products?page=' . $page . '">' . $page . ' </a></li>'; 									} 									echo $html;																		?>
                         </ul>
                     </nav>
                     </div> -->
               </div>
            </div>
            <? } 
            
               if(count($productsByCategory) == 0){							
                echo '<div class="col-12 mt-lg-4 text-center"><h5 style=" border: 1px solid #aeaeae; padding: 5px; color: #786f6f; font-size: 18px;">No Services found</h5></div>';	
        		}					
            ?>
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
   
   $(window).on("scroll", function () {
       if ($(this).scrollTop() > 100) { // scroll position (px)
           $(".categories-bar").addClass("sticky");
       } else {
           $(".categories-bar").removeClass("sticky");
       }
   });

   $(document).on("change", ".form-check-input", function () {

      let $this = $(this);  // jQuery object of the checkbox

      if ($this.is(":checked")) {
         console.log("Checked →", $this.val());
         var sectionId = 'brandIdDiv_'+$this.val();
         // 👉 Do something when checked
      } else {
         console.log("Unchecked →", $this.val());
         // 👉 Do something when unchecked
         var sectionId = 'mainDiv';
      }
      
      $('body').addClass('bodyOpacity');
		$('.ring').removeClass('d-none');

      // Get all selected checkbox IDs
      var selectedIds = $(".form-check-input:checked").map(function () {
         return this.id.replace("brandFilter", ""); // extract numeric ID only
      }).get();

      // Join into a comma-separated string
      var filterIds = selectedIds.join("-");

      // Build new URL with query param
      var url = new URL(window.location.href);
      if (filterIds) {
         url.searchParams.set("filterIds", filterIds);
      } else {
         url.searchParams.delete("filterIds"); // remove if empty
      }

      setTimeout(function(){ 
         $('body').removeClass('bodyOpacity');
		   $('.ring').addClass('d-none');

         scrollToSection(sectionId)
      }, 1000);

      //alert(selectedIds);

      if (!selectedIds || selectedIds.length === 0) {
        // If no filters selected → show all
        $("[id^=brandIdDiv_]").show();
        return;
      }

      // Update the URL without reloading
      window.history.pushState({}, "", url);

      // Hide all brand divs
      $("[id^=brandIdDiv_]").hide();
      //$(".inner_panel").show();
      
      // Show only the ones matching selected IDs
      selectedIds.forEach(function (id) {
         $("#brandIdDiv_" + id).show();
      });
      
      console.log("Selected IDs:", filterIds);
   });


   $("#search").on("keyup", function () {
    let value = $(this).val().toLowerCase();

    $("label.form-check-label").each(function () {
        let labelText = $(this).text().toLowerCase();

        if (labelText.indexOf(value) !== -1) {
            $(this).closest(".form-check").show(); // show parent div/row
        } else {
            $(this).closest(".form-check").hide(); // hide parent div/row
        }
    });

});

function scrollToSection(id) {
   let headerHeight = $(".navbar, .header").outerHeight() || 80; // adjust if you know header height
   $('html, body').animate({
      scrollTop: $("#" + id).offset().top - headerHeight - 40 // -10 for a little gap
   }, 800);
}


$(document).ready(function () {
    // Get URL parameters
    const urlParams = new URLSearchParams(window.location.search);
    let filterIds = urlParams.get("filterIds");

    if (filterIds) {
        // Split by "-" into array
        let ids = filterIds.split("-");

        // Loop through and check the matching checkboxes
        ids.forEach(function (id) {
            $(`.form-check-input[value="${id}"]`).prop("checked", true);
        });
        
        setTimeout(function(){ 
           $("#brandFilter0").trigger("click");
         }, 1000); 
    }
});

$(window).on("scroll", function () {
  // Only apply for desktop (≥ 992px width, Bootstrap breakpoint)
  if ($(window).width() >= 992) {
    let lastPanel = $(".inner_panel").last();
    if (lastPanel.length) {
      let stopPoint = lastPanel.offset().top - $(window).height();
      let scrollTop = $(window).scrollTop();

      if (scrollTop >= stopPoint) {
        // Disable sticky
        $(".sticky").css("position", "relative");
      } else {
        // Re-enable sticky
        $(".sticky").css("position", "fixed");
      }
    }
  } else {
    // Always reset on mobile/tablet
    $(".sticky").css("position", "relative");
  }
});
</script>