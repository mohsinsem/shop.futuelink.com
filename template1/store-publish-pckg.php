<? include "template$THEME/shop-header-client.php"; ?>
<!--**********************************
	Content body start
***********************************-->
<link rel="stylesheet" href="template1/css/lightbox.css">
<style>
.loaderAdv{
	margin-left: 14px;
    position: absolute;
}
.desc {
    margin-bottom: 32px;
    text-align: left;
}
.table-buy > a {
  color: #e95846;
  text-decoration: none;
}

.pricing-table-title {
  text-transform: uppercase;
  font-weight: 700;
  font-size: 2.6em;
  color: #FFF;
  margin-top: 15px;
  text-align: left;
  margin-bottom: 25px;
  text-shadow: 0 1px 1px rgba(0,0,0,0.4);
}

.pricing-table-title a {
  font-size: 0.6em;
}

.clearfix:after {
  content: '';
  display: block;
  height: 0;
  width: 0;
  clear: both;
}
/** ========================
 * Contenedor
 ============================*/
.pricing-wrapper {
  width: 100%;
  margin: 4px auto 0;
  padding: 0px 17px;
}

.pricing-table {
  margin: 0 10px;
  text-align: center;
   width: 100%;
  float: left;
  -webkit-transition: all 0.25s ease;
  -o-transition: all 0.25s ease;
  transition: all 0.25s ease;
}

.pricing-table:hover {
  -webkit-transform: scale(1.06);
  -ms-transform: scale(1.06);
  -o-transform: scale(1.06);
  transform: scale(1.06);
}

.pricing-title {
	color: #565252;
	background: #e95846;
	padding: 10px 0;
	font-size: 1.1em;
  text-transform: uppercase;
}

.pricing-table.recommended .pricing-title {
  background: #fff;
}

.pricing-table.recommended .pricing-action {
  background: #2db3cb;
}

.pricing-table .price {
      background: #f9f9f9;
    color: #403e3d;
    font-size: 1.2em;
    font-weight: 700;
    padding: 8px 0;
    text-shadow: 0 1px 1px rgb(0 0 0 / 40%);
}

.pricing-table .price sup {
  font-size: 0.4em;
  position: relative;
  left: 5px;
}

.pricing-table > ul {
  background: #FFF;
  color: #403d3a;
  list-style-type: none;	
  }

.pricing-table > ul li {
  font-size: 16px;
  font-weight: 700;
  padding: 12px 8px;
}

.pricing-table > ul li:before {
  content: "\f00c";
  font-family: 'FontAwesome';
  color: #3fab91;
  display: inline-block;
  position: relative;
  right: 5px;
  font-size: 16px;
} 

.pricing-table > ul li span {
  font-weight: 400;
}

.pricing-table > ul li span.unlimited {
  color: #FFF;
  background: #e95846;
  font-size: 0.9em;
  padding: 5px 7px;
  display: inline-block;
  -webkit-border-radius: 38px;
  -moz-border-radius: 38px;
  border-radius: 38px;
}
.buyNow{
	background-color: #103178;
    padding: 8px 14px;
    color: #ffcc01;
    font-weight: 700;
    font-size: 15px;
    margin-top: 15px;
    margin: 0 auto;
    text-align: center;
    float: none;
    display: block;
    width: 200px;
    border-radius: 20px;
	bottom: -20px;
    left: 30%;
	position: absolute;
	
}

.buyNow:hover{
	color: #fff;
	background: #1eaae7;
	transition-delay: 0.2s;
}
.pricing-table > ul li:nth-child(2n) {
  background: #F0F0F0;
}

.table-buy {
  background: #FFF;
  padding: 15px;
  text-align: left;
  overflow: hidden;
}

.table-buy p {
  float: left;
  color: #37353a;
  font-weight: 700;
  font-size: 2.4em;
}

.table-buy p sup {
  font-size: 0.5em;
  position: relative;
  left: 5px;
}

.table-buy .pricing-action {
  float: right;
  color: #FFF;
  background: #e95846;
  padding: 10px 16px;
  -webkit-border-radius: 2px;
  -moz-border-radius: 2px;
  border-radius: 2px;
  font-weight: 700;
  font-size: 1.4em;
  text-shadow: 0 1px 1px rgba(0,0,0,0.4);
  -webkit-transition: all 0.25s ease;
  -o-transition: all 0.25s ease;
  transition: all 0.25s ease;
}

.table-buy .pricing-action:hover {
  background: #cf4f3e;
}

.recommended .table-buy .pricing-action:hover {
  background: #228799;  
}
.recommended{
	margin-bottom: 45px;
	border: 2px solid #7e7e7e;
	border-style: dotted;
}
.price button.btn.btn-primary {
    width: 181px;
    border-radius: 3px;
    font-weight: 600;
    font-size: 19px;
    padding: 3px;
    margin: -10px;
}
label.radio-inline {
    margin: 33px 10px 0px;
}
input[type="radio"] {
    margin-right: 6px;
}
/** ================
 * Responsive
 ===================*/
 @media only screen and (min-width: 768px) and (max-width: 959px) {
  .pricing-wrapper {
    width: 768px;
  }

  .pricing-table {
    width: 236px;
  }
  
  .pricing-table > ul li {
    font-size: 1.3em;
  }

 }
.recommended img {
    width: 200px;
    margin: 30px;
}
.container-fluid{
	background: #fff;
}
.details {
    padding: 17px;
    border: 1px solid #aeaeae;
    margin-bottom: 40px;
    box-shadow: 2px 2px 15px 2px #bdb5b5;
}
.help {
    position: fixed;
    margin-bottom: auto;
	width: 18%;
}
.help .help-menu>ul {
    padding: 20px 10px 20px 20px;
    border-left: 5px solid #103178;
    background: rgba(238,238,238,.45);
}
.help .help-menu>ul>li {
    font-size: 16px;
    font-weight: bold;
    text-decoration: none;
    padding-left: 12px;
    position: relative;
	margin-bottom: 30px;
    border-bottom: 1px solid #aeaeae;
}
.details img.w-100 {
    height: 330px;
}
.details h2 {
    margin-top: 10px;
}
.help .help-menu>ul>li>a {
    margin-bottom: 5px;
    display: inline-block;
}
.help .help-menu>ul>li.active a{
	color: #1EAAE7 !important;
}
#portfolio .block .recent-work-pic ul li {
    margin-bottom: 30px;
    position: relative;
	display: inline-block;
	width: 47%;
	padding-bottom: 25px;
	padding: 0px;
    margin: 12px;
	background: #efefef;
}
.example-image-link img.img-responsive {
    width: 100%;
}
#portfolio .block .recent-work-pic ul li .overlay {
    position: absolute;
    background: rgb(30 170 231 / 65%);
    transition: 0.3s;
    text-align: center;
    opacity: 0;
	width: 100%;
	position: absolute;
    left: 0px;
    top: 0px;
    right: 0px;
    bottom: 0px;
}
#portfolio .block .recent-work-pic ul li .overlay h3 {
    bottom: 30%;
    left: 50%;
    opacity: 0;
    text-transform: uppercase;
    font-weight: 400;
    width: 100%;
    transition: 0.3s;
    position: absolute;
    transition-delay: 0.1s;
    transform: translateX(-50%);
}
#portfolio .block .recent-work-pic ul li .overlay i {
    top: 30%;
    opacity: 0;
    left: 50%;
    font-size: 32px;
    transition: 0.3s;
    transition-delay: 0s;
    position: absolute;
    transform: translate(-50%, 50%);
}
.fa fa-plus:before {
    content: "\f489";
}

#portfolio .block .recent-work-mixMenu {
  padding-bottom: 40px;
  text-align: center;
}
#portfolio .block .recent-work-mixMenu ul li {
  display: inline-block;
  padding: 0;
}
#portfolio .block .recent-work-mixMenu ul li button {
  background: none;
  border: 0;
  font-size: 15px;
  color: #474747;
  margin: 0 20px;
  transition: 0.2s;
  text-transform: uppercase;
}
#portfolio .block .recent-work-mixMenu ul li button:hover {
  color: #80d6a3;
}
#portfolio .block .recent-work-mixMenu ul li button:focus {
  outline: 0;
}
#portfolio .block .recent-work-mixMenu ul li .active {
  color: #80d6a3;
}
#portfolio .block .recent-work-pic ul li {
  margin-bottom: 55px;
  position: relative;
}
#portfolio .block .recent-work-pic ul li:hover .overlay {
  opacity: 1;
}
#portfolio .block .recent-work-pic ul li:hover .overlay i {
  top: 40%;
  opacity: 1;
}
#portfolio .block .recent-work-pic ul li:hover .overlay h3 {
  bottom: 50%;
  opacity: 1;
}

.advDetails {
    padding: 19px 4px 20px 20px;
    color: #103178;
    font-weight: 600;
}
.advDetails p{
	line-height: 1.5;
	margin: 10px 0px 20px 0px;
}
#portfolio .block .recent-work-pic ul li .overlay h3,
#portfolio .block .recent-work-pic ul li .overlay i {
  color: #fff;
  
}
#portfolio .block .recent-work-pic ul li .overlay h3 {
  bottom: 30%;
  left: 50%;
  opacity: 0;
  text-transform: uppercase;
  font-weight: 400;
  width: 100%;
  transition: 0.3s;
  position: absolute;
  transition-delay: 0.1s;
  transform: translateX(-50%);
}
#portfolio .block .recent-work-pic ul li .overlay i {
  top: 30%;
  opacity: 0;
  left: 50%;
  font-size: 32px;
  transition: 0.3s;
  transition-delay: 0s;
  position: absolute;
  transform: translate(-50%, 50%);
}
#portfolio .block .recent-work-pic ul li .overlay .overlay-content {
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
}
.content-body .container {
    margin-top: 0px;
}
.ml-20{
	margin-left: 15px;
}
.fs-28{
	font-size: 28px;
}
.advDetails h1{
	font-size: 25px;
    margin-top: 12px;
    font-weight: 600;
}
 @media only screen and (max-width: 767px) {
  .pricing-wrapper {
    width: 420px;
  }

  .pricing-table {
    display: block;
    float: none;
    margin: 0 0 20px 0;
    width: 100%;
  }
 }

@media only screen and (max-width: 479px) {
  .pricing-wrapper {
    width: 300px;
  }
} 

.mix h3{
	font-weight: bold;
    text-align: center;
    margin: 10px 10px 21px 10px;
    color: #103178;
}
.mix li:hover{
	background: rgb(30 170 231 / 65%);
}
</style>
<div class="content-body">
	<!-- row -->
	<div class="container-fluid">
		<div class="form-head mb-4">
			<h2 class="text-black font-w600 mb-0">
				<? echo $pckgDetailsCustomer; ?>
			</h2>
			
			
		</div>
		<div class="row">
			<section id="portfolio">
			<div class="container">
				<div class="row">
					<div class="col-md-12">
						<h2 class="text-black font-w600 mb-0 ml-20 fs-28">Boost Your Sales</h2>
						<p class="ml-20">Tagline Adevertise Services at Home Banners</p>
						<div class="block">
							<div class="recent-work-pic">
								<ul id="mixed-items">
								
								<?
								while($row = $objDBCD14->fetchNextObject($orderPckgs))
									{ 
									
									// Get First Pckg Price
									
									$rowFirstPckg = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_store_home_packages_listing WHERE Month = 1 AND PckgId = " . $row->Id . " ORDER BY Id ASC" );	
								?>
														
									<li class="mix category-1 col-md-6 col-xs-6" data-my-order="<? echo $row->Id; ?>">
										<h3><? echo $row->Name; ?></h3>
										<a class="example-image-link" href="<? echo $BASE_URL.'uplds1/'.$row->PopUpImg; ?>" data-lightbox="example-set">
											<img class="img-responsive" src="<? echo $BASE_URL.'uplds1/'.$row->ThumbImg; ?>" alt="">
											
											<div class="overlay">
												<i class="fa fa-plus"></i>
											</div>
										</a>	
										<div class="advDetails">
											<p><? echo $row->Description; ?></p>
										</div>
											
										<a href="<? echo $BASE_URL.'advertisement.php?id=' . $row->Id ?>" data-id="<? echo $row->Id; ?>" data-price="<? echo number_format($rowFirstPckg->Price,2); ?>"  data-title="<? echo $row->Name; ?>" class="buyNow"><i class="fa fa-shopping-cart"></i> Buy Now</a>
									</li>
									
								<? } ?>	
								
								</ul>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
		</div>
	</div>
</div>
<!--**********************************
	Content body end
***********************************-->

<!-- Modal -->
<div class="modal fade" id="paymentModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
			<div class="col-xl-12 col-xxl-12 col-md-12 text-center">
				<div class="desc"></div>
				<div class="price"></div>
				<input type="hidden" value="" id="hidden_pckgid" name="hidden_pckgid">
				<input type="hidden" value="" id="hidden_pckgmonth" name="hidden_pckgmonth">
				
				<div class="radioBtns">
					<label class="radio-inline">
					  <input type="radio" class="pckgMonth firstPckg" name="pckgMonth" value="1" checked> 1 Month
					</label>
					<label class="radio-inline">
					  <input type="radio" class="pckgMonth" name="pckgMonth" value="3">3 Month
					</label>
					<label class="radio-inline">
					  <input type="radio" class="pckgMonth" name="pckgMonth" value="6">6 Month
					</label>
					<label class="radio-inline">
					  <input type="radio" class="pckgMonth" name="pckgMonth" value="12">12 Month
					</label>
				</div>
			</div>
      </div>
      <div class="modal-footer">
		<div class="col-xl-12 col-xxl-12 col-md-12 text-center">
			<button type="button" class="btn btn-primary purchasePckg">Purchase</button>
			<img src="<? echo $BASE_URL.'template1/img/loading2.gif'; ?>" class="loaderAdv" />
			
			<p class="response_adv"></p>
		</div>
      </div>
    </div>
  </div>
</div>

<? include "template$THEME/shop-footer-client.php"; ?>
<script>
	var url = "<?php echo $actual_link = "https://$_SERVER[HTTP_HOST]"; ?>";
	
	/* $('.buyNow').on('click', function() {
		
		$('.loaderAdv').fadeOut();
		var id = $(this).attr('data-id');
		var title = $(this).attr('data-title');
		var price = $(this).attr('data-price');
		var desc = $(this).attr('data-desc');
		
		$('#paymentModal').modal('show');
		
		
		$('#hidden_pckgid').val(id);
		$('#exampleModalLabel').html(title);
		$('.price').html('<button type="button" class="btn btn-primary">'+price+'$</button>');
		$('.purchasePckg').prop('disabled', false);
		$('.firstPckg').trigger('click');
		
		
	}); */

	$(document).on('click','.pckgMonth',function (){
		
		$('.loaderAdv').fadeIn();	
		var pckgId = $('#hidden_pckgid').val();
		var pckgMonth = $(this).val();
		$('#hidden_pckgmonth').val(pckgMonth);
		$.ajax({
			url: url+"/include/ajax/modules/homepackage.php",
			type: "post",
			dataType: "JSON",
			data: {pckgId:pckgId, pckgMonth:pckgMonth,type:'details'},
			success: function (response) {
				$('.loaderAdv').fadeOut();
				$('.price').html('<button type="button" class="btn btn-primary">'+response.price+'$</button>');
				$('.desc').html(response.desc);
			},
			error: function(jqXHR, textStatus, errorThrown) {
			   console.log(textStatus, errorThrown);
			}
		});
	});
	$(document).on('click','.purchasePckg',function (){
		
		$('.purchasePckg').prop('disabled', true);	
		$('.loaderAdv').fadeIn();	
		var pckgId = $('#hidden_pckgid').val();
		var pckgMonth = $('#hidden_pckgmonth').val();
		
		$.ajax({
			url: url+"/include/ajax/modules/homepackage.php",
			type: "post",
			dataType: "JSON",
			data: {pckgId:pckgId, pckgMonth:pckgMonth,type:'purchase'},
			success: function (response) {
				
				$('.loaderAdv').fadeOut();
				$('.response_adv').html(response.message);
				if(response.status == 0){
					$('.response_adv').addClass('alert alert-danger');
				}
				else{
					$('.response_adv').addClass('alert alert-success');
				}
				
				setTimeout(function() {
					$('.purchasePckg').prop('disabled',false);	
					$('.response_adv').html();
					$('#paymentModal').modal('hide');
				}, 10000);
			},
			error: function(jqXHR, textStatus, errorThrown) {
			   console.log(textStatus, errorThrown);
			}
		});
	});
	
</script>
<script src="/template1/js/lightbox.js"></script>