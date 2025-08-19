<? include "template$THEME/shop-header-client.php"; ?>
<!--**********************************
	Content body start
***********************************-->
<link href="vendor/daterangepicker/daterangepicker.css" rel="stylesheet">

<link rel="stylesheet" href="template1/css/lightbox.css">
<link rel="stylesheet" href="vendor/jquery-date-range-picker-master/dist/daterangepicker.min.css"/>

<style>
.example-image-link img.img-responsive {
    width: 100%;
}
.example-image-link:hover .overlay {
    opacity: 1;
}
.overlay {
    position: absolute;
    background-color: rgb(30 170 231 / 32%) !important;;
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
.overlay h3 {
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
.overlay i {
    top: 30%;
    opacity: 0;
    left: 50%;
    font-size: 32px;
    transition: 0.3s;
    transition-delay: 0s;
    position: absolute;
    transform: translate(-50%, 50%);
}
body.loading .overlay{
	opacity: 1;
}
.fa fa-plus:before {
    content: "\f489";
}
.price{
	background: #1eaae7;
	width: 120px;
	display: block;
	text-align: center;
	margin: 12px auto;
	padding: 6px;
	color: #fff;
	font-weight: 600;
}
.Featured_ItemsNew{
	padding: 0px;
	margin-top: 20px;
}
.Featured_ItemsNew .brooker_detail_box {
    border: 1px solid #c8cacf;
    box-shadow: inset 0 0 0 0 #7e7e7e, 0 0px 4px 0 #7e7e7e;
}
.brooker_detail_box {
    padding: 10px;
    /* border: 1px solid #dadada; */
    border-radius: 2px;
    margin-bottom: 20px;
    position: relative;
    overflow: hidden;
    box-shadow: 0 0 0 0 rgb(0 0 0 / 10%), 0 0px 5px 0 rgb(0 0 0 / 10%);
    background: #fff;
}
.listing-badges {
    position: absolute;
    top: 0;
    z-index: 10;
    right: 0;
    width: 100%;
    display: block;
    font-size: 15px;
    padding: 0;
    overflow: hidden;
    height: 100px;
}
.listing-badges .featured {
    float: left;
    transform: rotate(-45deg);
    left: -67px;
    top: 17px;
    position: relative;
    text-align: center;
    width: 200px;
    font-size: 11px;
    margin: 0;
    padding: 7px 10px;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-weight: 400;
    color: #fff;
    box-shadow: 1px 2px 3px 0 rgb(2 0 0 / 20%);
    background: #ff7600;
    font-family: 'Roboto', sans-serif;
}
.tag-for {
    right: 15px;
    margin-top: 15px;
    z-index: 0;
    letter-spacing: 1px;
    background-color: rgba(0, 0, 0, 0.5);
    padding: 7px 12px 5px 12px;
    border-radius: 2px;
    text-transform: uppercase;
    font-size: 11px;
    font-weight: 400;
    color: #fff;
    position: absolute;
    font-family: 'Roboto', sans-serif;
}
.tag-for img{
	height: 144px;
    width: 100%;
}
.brooker_detail_inner {
    min-height: 70px;
}
.broker_head {
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.broker_head h4 {
    font-size: 18px;
    font-weight: bold;
}
.broker_head h4 a {
    color: #0071c2;
}
p.lastUpdate {
    font-size: 12px;
    font-weight: 600 !important;
    color: #9c9c9c;
    padding: 0px;
    margin: 0px;
    text-transform: initial !important;
}
.broker_head .agent_property_price {
    color: #44a0ff;
    margin-left: 2px;
}
.broker_head h4 {
    font-size: 18px;
    font-weight: bold;
}
sup {
    font-size: 14px !important;
}
.adp p{
	line-height: 1.3;
    color: #857575;
}
.adp ul li {
    font-size: 12px;
    font-weight: bold;
    margin: -9px 9px 4px 3px;
    text-align: center;
    color: #1eaae7;
}
.adp ul {
    display: flex;
    justify-content: space-between;
	justify-content: flex-start !important;
}
.table-bordered th, .table-bordered td {
    border: 1px solid #EEEEEE;
    padding: 0px;
	text-align: center;
}

.img-fluid{
	margin-top: 14px;
}
.adp button{
	border-radius: 3px;
	color: #fff;
	background: #027ad6;
	font: 700 24px sans-serif;
	font-size: 12px;
    font-weight: 600;
    padding: 5px 13px;
    border: 0px;
}
.rate {
    height: 37px;
}
.rate:not(:checked) > input {
    position:absolute;
    top:-9999px;
}
.rate:not(:checked) > label {
    width:1em;
    overflow:hidden;
    white-space:nowrap;
    cursor:pointer;
    font-size:26px;
    color:#ffd21f;
}
.rate:not(:checked) > label:before {
    content: '★ ';
}
.rate > input:checked ~ label {
    color: #ffc700;    
}
.rate:not(:checked) > label:hover,
.rate:not(:checked) > label:hover ~ label {
    color: #ffd21f;  
}
.rate > input:checked + label:hover,
.rate > input:checked + label:hover ~ label,
.rate > input:checked ~ label:hover,
.rate > input:checked ~ label:hover ~ label,
.rate > label:hover ~ input:checked ~ label {
    color: #ffd21f;
}

.checkbox-inline, .radio-inline {
    position: relative;
    display: inline-block;
    padding-left: 20px;
    margin-bottom: 0;
    font-weight: 400;
    vertical-align: middle;
    cursor: pointer;
	margin-top: 11px;
    font-weight: 500;
}

input[type="radio"], input[type="checkbox"]{
	margin-right: 6px;
}

.cart-summary {
    margin-top: 1rem;
    margin-bottom: 2.5rem;
    padding: 1.4rem 1.8rem 2.2rem;
    border: 1px solid #b9b6b6;
    background: #fbfbfb;
}
.cart-summary h3 {
    margin-bottom: 0.8rem;
    font-size: 1.4rem;
    font-weight: 600;
}
.cart-summary h4 {
    margin-bottom: 0;
    border-top: 1px solid #ccc;
    font-size: 1.2rem;
    font-weight: 600;
}
table.table-totals {
    border-top: 1px solid #ccc;
	margin-bottom: 0px;
}
.checkout-methods .alert{
	margin-bottom: 12px;
	font-weight: 600;
	padding: 4px;
    text-align: center;
}
.bannerCharges{
	margin-top: 15px;
}
.table {
    width: 100%;
    margin-bottom: 1rem;
    background-color: transparent;
}
.table.table-totals tr {
    border: 0;
}
.table.table-totals tfoot {
    border-top: 1px solid #ccc;
    font-size: 1.2rem;
    font-weight: 700;
    color: #000000b8;
}
.checkout-methods .btn {
    letter-spacing: 0;
}
.purchase {
    border-color: #103178;
    background-color: #103178;
    color: #fff;
    box-shadow: none;
	border-radius: 0px;
	padding: 8px 0px !important;
	font-size: 16px !important;
	margin-top: 20px;
}
.table.table-totals tbody tr:first-child td {
    padding-top: .6rem;
}
.table.table-totals tr th:last-child, .table.table-totals tr td:last-child {
    text-align: right;
}
.table.table-totals tr th, .table.table-totals tr td {
    padding: 0.6rem 0;
    border: 0;
}
.cart-summary h4 a {
    display: block;
    position: relative;
    padding: 1rem 2rem 1rem 0;
	transition: all .3s;
    color: #000;
    text-decoration: none;
}
.table.table-totals tfoot tr td {
    padding-top: 0.3rem;
    padding-bottom: 0.4rem;
}

.table.table-totals tr th, .table.table-totals tr td {
    padding: 0.6rem 0;
    border: 0;
}
.daterangepicker.ltr.show-calendar.opensright{
	width: 48% !important;
	top: 222.188px !important;
}
.daterangepicker .drp-calendar{
	width: 397px !important;
	max-width: inherit !important;
}
.picker{
	opacity: 0;
    height: 1px;
    position: absolute;
    top: 0px;
}
select.form-control{
	border: 1px solid #8a8a8a9e !important;
}
.prices-table > thead > tr > th , .prices-table > tbody > tr > td{
	border: 1px solid #00000047;
	padding: 5px;
}
.two-months{
	top: 20% !important;
    position: absolute !important;
    left: 17% !important;
	width: 50% !important;
}
.date-picker-wrapper .month-wrapper{
	width: 100% !important;
}
.date-picker-wrapper .month-wrapper table.month2 , .date-picker-wrapper .month-wrapper table.month1{
	width: 47% !important;
}
.date-picker-wrapper .month-wrapper table td, .date-picker-wrapper .month-wrapper table th{
	box-sizing: border-box !important;
    cursor: pointer !important;
    text-align: center !important;
    position: relative !important;
    background: rgb(255, 255, 255) !important;
    border: 1px solid #ddd5d5 !important;
    color: rgb(34, 34, 34) !important;
    /* padding: 0px !important; */
	height: 54px;
    width: 30px;
}
.date-picker-wrapper .month-wrapper{
	border: 1px solid #fff !important;
}
.date-picker-wrapper .month-element {
    display: inline-block;
    vertical-align: middle;
    color: inherit !important;
    font-size: 1.3em !important;
    font-weight: inherit !important;
    line-height: inherit !important;
    margin: 0px !important;
    padding: 0px !important;
}
.date-picker-wrapper .gap .gap-lines{
	background: #fff !important;
}
.date-picker-wrapper table .caption .next, .date-picker-wrapper table .caption .prev{
	font-weight: 700;
    font-size: large;
}
.date-picker-wrapper table .caption>th:first-of-type, .date-picker-wrapper table .caption>th:last-of-type{
	background: #1031782b !important;
}
.date-picker-wrapper .month-wrapper table .day.checked {
    background-color: #103178cf;
    color: #fff !important;
}
.overlay{
	display: none;
	position: fixed;
	width: 100%;
	height: 100%;
	top: 0;
	left: 0;
	z-index: 999;
	background: rgba(255,255,255,0.8) url("<? echo $BASE_URL; ?>img/FutuelinkFinalRoundLoader.gif") center no-repeat;
}

/* Turn off scrollbar when body element has the loading class */
body.loading{
	overflow: hidden;   
}
/* Make spinner image visible when body element has the loading class */
body.loading .overlay{
	display: block;
	z-index: 99999;
}
.modal-dialog{
	max-width: 640px;
}

</style>


<div class="overlay"></div>
<!--**********************************
	Content body start
***********************************-->
<div class="content-body">
	<div class="container-fluid">
		
	   <div class="row">
			<div class="col-lg-12">
				<form action="" method="GET" name="filter" id="filter">
				<div class="row">
					<div class="col-md-12">
						<? echo $datesMsg; ?>
						
						<a href="javascript:void(0);" class="applyBtn"></a>
					</div>
					<div class="col-md-8">
						<h2 class="text-black font-w600 mb-0 ml-20 fs-28">Boost Your Sales <? echo $pckgDetails->Name; ?></h2>
						<p class="ml-20">Adevertise Services at Home Banners</p>
					</div>
					<div class="col-md-4">
						<div class="form-control--select-inline">
							<label>Select Advertisement</label>
						   <select class="form-control pckg_id" name="id" id="id">
							  <!--<option value=""> All </option>-->
							  <option value="1" <? echo ($id == 1 ? 'selected' : ''); ?> >Advertisement 1  </option>
							  <option value="2" <? echo ($id == 2 ? 'selected' : ''); ?> >Advertisement 2  </option>
							  <option value="3" <? echo ($id == 3 ? 'selected' : ''); ?> >Advertisement 3  </option>
							  <option value="4" <? echo ($id == 4 ? 'selected' : ''); ?> >Advertisement 4  </option>
							  <option value="5" <? echo ($id == 5 ? 'selected' : ''); ?> >Advertisement 5  </option>
							  <option value="6" <? echo ($id == 6 ? 'selected' : ''); ?> >Advertisement 6  </option>
							  <option value="7" <? echo ($id == 7 ? 'selected' : ''); ?> >Advertisement 7  </option>
						   </select>
						</div>
					</div>
				</div>
				</form>
				
			</div>
		</div>
		
			
		<div class="row row-sparse">
			<div class="col-lg-8 padding-right-lg">
				<div class="" id="form_daterangepicker_2_modal">
					<input type="text" class="form-control picker" placeholder="" />
				</div>	
			</div><!-- End .col-lg-8 -->

			<div class="col-lg-4">
				<div class="cart-summary">
					<h3>Summary</h3>

					
					<table class="table table-totals">
						<tbody>
							<tr>
								<td>Subtotal</td>
								<td class="subTotal">$0.00</td>
							</tr>

							<tr>
								<td>Banner Price</td>
								<td class="bannerPrice">$0.00</td>
							</tr>
							
							<tr>
								<td>Discount</td>
								<td class="discount">$0.00</td>
							</tr>
						</tbody>
						<tfoot>
							<tr>
								<td>Order Total</td>
								<td class="grandTotal">$0.00</td>
							</tr>
						</tfoot>
					</table>

					<div class="checkout-methods">
						<div class="alert alert-primary">
							<span class="">
								Note: Do you want us to create banner for you? There are saparate charges for it. <br/>
								<input type="radio" class="bannerCharges" name="banner" value="0" checked> No
								<input type="radio" class="bannerCharges" name="banner" value="1"> Yes 
							</span>
						</div>	
						<a href="javascript:void(0);" class="btn btn-block btn-sm btn-primary purchase">Buy Now</a>
						
					</div><!-- End .checkout-methods -->
				</div><!-- End .cart-summary -->
			</div><!-- End .col-lg-4 -->
		</div>
		
		<div class="col-12 Featured_ItemsNew">
		
		<?
		$i = 0;
		while($row = $objDBCD14->fetchNextObject($records))
		{ 
			$queryPckgs = "SELECT * FROM tbl_gf_store_home_packages_listing WHERE PckgId = '$row->PId' ORDER BY Month ASC";
			$recordsPckgs = $objDBCD14->query($queryPckgs);
	
			$queryPckgsTd = "SELECT * FROM tbl_gf_store_home_packages_listing WHERE PckgId = '$row->PId' ORDER BY Month ASC";
			$recordsPckgsTd = $objDBCD14->query($queryPckgsTd);
	
		?>
			
		   <div class="brooker_detail_box ">
			  <div class="row">
				 <div class="col-md-3 col-sm-12">
					<div class="brooker_detail_img">
					   <a href="" class="img-fluid">
						 
						  <img src="<? echo $BASE_URL.'uplds1/'.$row->ThumbImg; ?>" class="img-fluid" alt="">
					   </a>
					</div>
				 </div>
				 <div class="col-md-9 col-sm-12">
					<div class="brooker_detail">
					   <div class="brooker_detail_inner">
						  <div class="broker_head">
							 <h4 class="agent_property_head">
								<a href="" title="Rent house 1" data-id="35">
								<? echo $row->Name; ?> 
								</a>
									<div class="rate">
										<input type="radio" id="star5" name="rate" value="5" checked />
										<label for="star5" title="text">5 stars</label>
										<input type="radio" id="star4" name="rate" value="4" checked />
										<label for="star4" title="text">4 stars</label>
										<input type="radio" id="star3" name="rate" value="3" checked />
										<label for="star3" title="text">3 stars</label>
										<input type="radio" id="star2" name="rate" value="2" checked />
										<label for="star2" title="text">2 stars</label>
										<input type="radio" id="star1" name="rate" value="1" checked />
										<label for="star1" title="text">1 star</label>
									</div>
							 </h4>
							 <h4 class="agent_property_price">
								<sup>$</sup><? echo $row->PerDayPrice; ?><span>/Day </span>
							 </h4>
						  </div>
					   </div>
					   <div class="row no-gutters align-items-center">
						  <div class="col-12 col-sm-12 mb-2 mb-sm-0">
							 <div class="adp">
								<p><? echo $row->Description; ?></p>
								
								<p style="color: #000; font-weight: 700; margin-top: 22px;">Discounted Ofers</p>
								<table class="table table-bordered prices-table">
									<thead>
										<? while($rowPckg = $objDBCD14->fetchNextObject($recordsPckgs)){ ?>
											<th> <? echo $rowPckg->Month; ?> Month </th>
										<? } ?>	
									</thead>
									<tbody>
										<? while($rowPckg = $objDBCD14->fetchNextObject($recordsPckgsTd)){ ?>
											<td> <? echo $rowPckg->Price; ?>%</td>
										<? } ?>	
									</tbody>
								</table>
								
							 </div>
						
						  </div>
					   </div>
					</div>
				 </div>
			  </div>
		   </div>
		<? } ?>   
		</div>
	</div>
</div>



<!-- Modal -->
<div class="modal fade" id="paymentModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-md" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Advertisement Purchase</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
		<div class="col-xl-12 col-xxl-12 col-md-12 text-center">
			<div class="row html">
				
			</div>
			<input type="hidden" value="" id="hidden_banner" name="hidden_banner">
			<input type="hidden" value="<? echo isset($_GET['id']) ? $_GET['id'] : ''; ?>" id="hidden_pckgid" name="hidden_pckgid">
			<input type="hidden" value="" id="hidden_pckgmonth" name="hidden_pckgmonth">
			<input type="hidden" value="" id="hidden_start_date" name="hidden_start_date">
			<input type="hidden" value="" id="hidden_end_date" name="hidden_end_date">
			
		</div>
      </div>
      <div class="modal-footer">
		<div class="col-xl-12 col-xxl-12 col-md-12 text-center">
			<button type="button" class="btn btn-primary purchasePckg">Yes, Purchase Now</button>
		</div>
      </div>
    </div>
  </div>
</div>

<? include "template$THEME/shop-footer-client.php"; ?>

<!--
<script src="vendor/daterangepicker/js/jquery.js"></script>
<script src="vendor/daterangepicker/js/plugins.js"></script>

<script src="vendor/daterangepicker/moment/moment.min.js"></script>
<script src="vendor/daterangepicker/daterangepicker.js"></script>
-->


<script>
	

$(document).on('click','.purchase',function (){
	
	//alert('Hi');
	$("body").addClass("loading");	
	var pckgId = $('#hidden_pckgid').val();
	var startDate = $('#hidden_start_date').val(); 
	var endDate = $('#hidden_end_date').val();
	var bannerYes = $('#hidden_banner').val();
	
	$.ajax({
		url: url+"/include/ajax/modules/homepackage.php",
		type: "post",
		dataType: "JSON",
		data: {pckgId:pckgId, startDate:startDate, endDate:endDate, bannerYes:bannerYes,type:'check_fairs'},
		success: function (response) {
			
			$("body").removeClass("loading");
			if(response.status == 0){
				swal(
					"Error!",
					response.message,
					"error"
				)
			}
			else{
				$('.html').html(response.htmlMsg);
				$('#paymentModal').modal('show');
				
			}
			
		},
		error: function(jqXHR, textStatus, errorThrown) {
		   console.log(textStatus, errorThrown);
		}
	});
});
</script>
<script src="vendor/daterangepicker/moment/moment.min.js" type="text/javascript"></script>
<script src="vendor/jquery-date-range-picker-master/src/jquery.daterangepicker.js"></script>
<script src="vendor/jquery-date-range-picker-master/demo.js"></script>

<script>

var disabledDates = [
	<? 
	
	foreach($usedDatesArray as $single){ 
		echo '"'.$single.'",';
	}	
	?>
	
];

$('#form_daterangepicker_2_modal').dateRangePicker({
	autoClose: false,
	language:'en',
	inline:true,
	alwaysOpen:true,
	format: 'YYYY-MM-DD',
	locale: {
        format: 'YYYY-MM-DD'
    },
	time: {
		enabled: false
	},
	beforeShowDay: function(t)
	{
		var dateChange = moment(t).format('Y-MM-DD');
		//alert(dateChange);
		
		var valid = disabledDates.indexOf(dateChange) == -1;  //disable saturday and sunday
		var _class = '';
		var _tooltip = valid ? '' : 'Already Booked';
		return [valid,_class,_tooltip];
	}
}).bind('datepicker-change',function(event,obj)
{
	/* This event will be triggered when second date is selected */
	
	$('#hidden_start_date').val(obj.date1);
	$('#hidden_end_date').val(obj.date2);
	
	setTimeout(function(){ 
		$('.applyBtn').trigger('click');
	}, 1000);
	
});

/* jQuery(document).ready(function () {
	
	$('#form_daterangepicker_2_modal_ignore').daterangepicker({
		timePicker: false,
		autoClose: false,
		monthSelect: true,
		inline:true,
		container: '#form_daterangepicker_2_modal_ignore',
		alwaysOpen:true,
		hoveringTooltip: function(days, startTime, hoveringTime)
		{
			return days > 1 ? days + ' ' + lang('days') : '';
		},
		time: {
			enabled: false
		},
		startDate: moment().startOf('hour'),
		endDate: moment().startOf('hour').add(32, 'hour'),
		locale: {
			format: 'YYYY-MM-DD hh:mm A'
		}
	}, function (start, end) {
		$("#form_daterangepicker_2_modal_ignore .form-control").val(start.format("YYYY-MM-DD hh:mm A") + " - " + end.format("YYYY-MM-DD hh:mm A"));
	}).bind('datepicker-change',function(event,obj)
	{
		
	});
}); */

var url = "<?php echo $actual_link = "https://$_SERVER[HTTP_HOST]"; ?>";


$(document).on('click','.bannerCharges',function (){	
	//$('.loaderAdv').fadeOut();
	var banner = $(this).val();
	
	$('#hidden_banner').val(banner);
	setTimeout(function(){ 
		$('.applyBtn').trigger('click');
	}, 1000);

	
});

$(document).on('change','.pckg_id',function (){	
	//$('.loaderAdv').fadeOut();
	var p_id = $(this).val();
	
	$('#hidden_pckgid').val(p_id);
	setTimeout(function(){ 
		$('.applyBtn').trigger('click');
	}, 1000);

	
});


$(document).on('click','.applyBtn',function (){
	
	//alert('Hi');
	$("body").addClass("loading");	
	var pckgId = $('#hidden_pckgid').val();
	var startDate = $('#hidden_start_date').val(); 
	var endDate = $('#hidden_end_date').val();
	var bannerYes = $('#hidden_banner').val();
	
	$.ajax({
		url: url+"/include/ajax/modules/homepackage.php",
		type: "post",
		dataType: "JSON",
		data: {pckgId:pckgId, startDate:startDate, endDate:endDate, bannerYes:bannerYes,type:'check_fairs'},
		success: function (response) {
			$('.subTotal').html(response.subTotal);
			$('.bannerPrice').html(response.bannerPrice);
			$('.discount').html(response.discount);
			$('.grandTotal').html(response.grandTotal);
			$('.brooker_detail_box').html(response.html);
			
			setTimeout(function(){ 
				$("body").removeClass("loading"); 
			}, 1500);
		},
		error: function(jqXHR, textStatus, errorThrown) {
		   console.log(textStatus, errorThrown);
		}
	});
});
 
 
$(document).on('click','.purchasePckg',function (){
	
	$('.purchasePckg').prop('disabled', true);	
	$("body").addClass("loading");	
	
	var pckgId = $('#hidden_pckgid').val();
	var startDate = $('#hidden_start_date').val(); 
	var endDate = $('#hidden_end_date').val();
	var bannerYes = $('#hidden_banner').val();
	
	$('.response_adv').html('');
	$('.response_adv').fadeOut();
	
	$.ajax({
		url: url+"/include/ajax/modules/homepackage.php",
		type: "post",
		dataType: "JSON",
		data: {pckgId:pckgId, startDate:startDate, endDate:endDate, bannerYes:bannerYes,type:'purchase'},
		success: function (response) {
			
			setTimeout(function(){ 
				$("body").removeClass("loading"); 
				$('#paymentModal').modal('hide');
			}, 1500);
			
			//$('.loaderAdv').fadeOut();
			//$('.response_adv').fadeIn();
			//$('.response_adv').html(response.message);
			if(response.status == 0){
				//$('.response_adv').addClass('alert alert-danger');
				swal(
				"Error!",
				response.message,
				"error"
				)
			}
			else{
				//$('.response_adv').addClass('alert alert-success');
				swal(
				"Success!",
				response.message,
				"success"
				)
			}
			
		},
		error: function(jqXHR, textStatus, errorThrown) {
		   console.log(textStatus, errorThrown);
		}
	});
});
	
</script>
<script src="/template1/js/lightbox.js"></script>