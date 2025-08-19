<? 
	if($notOtherSite == 1){
		$rs = $objDBCD14->queryUniqueObject("SELECT A.PaymentStatus, A.PaymentMethod, A.Fee, A.ProductName, OrderPaymentId, Email,FirstName,LastName , OrderPrice, CustomerId, Amount, Flat, Currency, DATE(PaymentDtTm) AS PaymentDtTm, UnlockInvoiceId ,ShippingEmail,ShippingAddress,ShippingCity,ShippingCountry,ShippingPhoneNo,Vat , CreatedAt, DAY(CreatedAt) AS DPED, MONTHNAME(CreatedAt) AS MPED, YEAR(CreatedAt) AS YPED FROM tbl_gf_order_payments A WHERE OrderPaymentId = '$invId' AND PaymentStatus = 1");
	}
	else{
		$rs = $objDBCD14->queryUniqueObject("SELECT A.PaymentStatus, A.PaymentMethod, A.Fee, A.ProductName, OrderPaymentId, Email,FirstName,LastName , OrderPrice, CustomerId, Amount, Flat, Currency, DATE(PaymentDtTm) AS PaymentDtTm, UnlockInvoiceId ,ShippingEmail,ShippingAddress,ShippingCity,ShippingCountry,ShippingPhoneNo,Vat , CreatedAt, DAY(CreatedAt) AS DPED, MONTHNAME(CreatedAt) AS MPED, YEAR(CreatedAt) AS YPED FROM tbl_gf_order_payments A WHERE UnlockInvoiceId = '$invId' AND PaymentStatus = 1");
	}
		
	 
	 $invIdFutue = $rs->OrderPaymentId;
	 $paymentStatus = $rs->PaymentStatus;
	 $createdAt = $rs->CreatedAt;
	 
?>
<style>
.text-center{
	text-align: center;
}
.p_email{
display: none;
}
.pay-form {
	margin: 0 auto;
margin-top: 2%;
position: relative;
width: 100%;
height: 90%;
max-width: 590px;
padding: 30px;
border: 2px solid hsl(199deg 100% 43% / 15%);
border-radius: 20px;
background-color: #fff;
box-shadow: 0 -20px 60px 0 hsl(0deg 0% 86% / 30%);
}
.pay-h1 {
margin-top: 15px;
margin-bottom: 15px;
color: #000;
font-size: 28px;
line-height: 38px;
font-weight: 400;
text-align: center;
text-transform: none;
}
.merchant-card {
display: flex;
padding: 35px 30px;
flex-direction: column;
justify-content: flex-start;;
border: 1px hsla(0,0%,74.1%,.15);
border-radius: 0;
background-color: rgba(231,231,255,.3);
}
.touchless-button:hover {
background-color: #4b8df8ad;
color: #fff;
}
.touchless-button {
min-height: 40px;
margin-top: 20px;
border-radius: 30px;
background-color: #0098da;
transition: all .4s ease;
font-family: "Mamo Sans",sans-serif;
color: #fff;
font-size: 16px;
font-weight: 500;
text-align: center;
border: none;
}
.alert h2{
font-size: 25px;
margin: 10px
}
.imgBinance{
width: 190px;
}
.binanceDesc{
font-size: 18px;
}
.binanceBtn{
display: block;
text-align: center;
width: 100%;
}
.alignleft {
float: left;
font-size: 18px;
}
.alignright {
float: right;
}
.amountBinance{
color: #2cbb2a;
font-weight: 700;
font-size: 21px;
}
.imgBinanceLogo{
clear: both;
display: block;
margin: 0 auto;
}
@media (max-width: 768px) {
.pay-form , .merchant-card{
padding: 9px;
}
}
.product-view{
min-height: 260px !important;
}
.loader {
border: 16px solid #f3f3f3;
border-radius: 50%;
border-top: 16px solid #3498db;
width: 39px;
height: 40px;
left: 52%;
top: 33%;
-webkit-animation: spin 2s linear infinite; /* Safari */
animation: spin 2s linear infinite;
}
.loader_msg{
height: 40px;
left: 50%;
top: 48%;
position: absolute;
color: #000 !important;
font-size: 25px;
}
.imgBinance{
width: 190px;
}
.binanceDesc{
font-size: 18px;
}
.binanceBtn{
display: block;
text-align: center;
width: 100%;
}
.alignleft {
float: left;
font-size: 18px;
}
.invHeading{
	margin: 0px;
}
.alignright {
float: right;
}
.amountBinance{
color: #2cbb2a;
font-weight: 700;
font-size: 21px;
}
.imgBinanceLogo{
clear: both;
display: block;
margin: 0 auto;
}
/* Safari */
@-webkit-keyframes spin {
0% { -webkit-transform: rotate(0deg); }
100% { -webkit-transform: rotate(360deg); }
}
@keyframes spin {
0% { transform: rotate(0deg); }
100% { transform: rotate(360deg); }
}

#time_left{
font-size: 2em;
font-weight: 600;
text-shadow: 0 0 20px #48c8ff;
margin-bottom: 20px;
}
#time_left div {
	display: inline-block;
	margin: 3px;
}
.swal2-popup{
	width: 400px !important;
	font-size: 16px !important; 
}
.swal2-content p {
	margin: 2px;
}
</style>
<link rel="shortcut icon" href="<?php echo @$BASE_URL.'template1/newTheme/images/favicon.png?v=1.4'; ?>" type="image/x-icon" />
<title>FutueLink</title>
	<div class="container containerCustom pay-form-wrap pay-form">
	  <div class="col-sm-12">
		<h2 class="text-center invHeading">Invoice# <? echo $invId; ?></h2>
		 <div id="textbox">
			<p class="alignleft">Payment Amount</p>
			<p class="alignright amountBinance">US$ <? echo $amount; ?></p>
		 </div>
		 <hr style="display: block; width: 100%;" />
		 <div class="text-center">
			<h3 class="binanceDesc" style=" margin-bottom: 3px; color: #ef2222;">Unpaid Invoice will be expire in</h3>
			<div id="time_left" class="amountBinance"> </div>
			<img class="imgBinanceLogo text-center" src="<?php echo @$BASE_URL;?>images_pr/BinancePay.png" />
			<h3 class="binanceDesc">Open the Binance app and scan the QR Code</h3>
			<img class="imgBinance text-center" src="<? echo @$BASE_URL.$pngAbsoluteFilePath; ?>" />
			<button type="button" class="touchless-button binanceBtn">After pay click here</button>
			<? if($itsOrder == 1){ ?>
				<!-- <h4 class="text-center mt-3"><a class="forget-pass-link font-fix" href="<? echo @$BASE_URL;?>order_details.php?id=<? echo $orderNoAtMerchant; ?>">Back</a></h4> -->
			<? }else{ if(!isset($isHideLink)){ ?>
				<!--<h4 class="text-center mt-3"><a class="forget-pass-link font-fix" href="<? echo @$BASE_URL;?>invoice.php?id=<? echo $invId; ?>">Back</a></h4>-->
			<? } } ?>
		 </div>
	  </div>
   </div>
   
<script src="https://code.jquery.com/jquery-2.2.4.min.js"integrity="sha256-BbhdlvQf/xTY9gja0Dq3HiwQF8LaCRTXxZKRutelT44="crossorigin="anonymous"></script> 
<link rel="stylesheet" href="https://mophy.dexignzone.com/laravel/demo/vendor/sweetalert2/dist/sweetalert2.min.css">	
<script src="https://mophy.dexignzone.com/laravel/demo/vendor/sweetalert2/dist/sweetalert2.min.js" type="text/javascript"></script>
<script src="https://mophy.dexignzone.com/laravel/demo/js/plugins-init/sweetalert.init.js" type="text/javascript"></script>
		
<? 
if(isset($rs)){ ?>
<script type="text/javascript">
		
       function updateTimer() {
		future = Date.parse("<? echo date("M d, Y H:i:s", strtotime('+6 hours', strtotime($createdAt)));?>");
		now = new Date();
		diff = future - now;

		days = Math.floor(diff / (1000 * 60 * 60 * 24));
		hours = Math.floor(diff / (1000 * 60 * 60));
		mins = Math.floor(diff / (1000 * 60));
		secs = Math.floor(diff / 1000);

		d = days;
		h = hours - days * 24;
		m = mins - hours * 60;
		s = secs - mins * 60;
		
		if(mins < 0){
			document.getElementById("time_left")
			.innerHTML = '<div>Expired</div>';
			$('#time_left').css('color','red');
			$('.binanceBtn').fadeOut();
			
			<? if($paymentStatus == 1){ ?>
			
			$.ajax({
				url : '<? echo $BASE_URL; ?>inv_status_change.php',
				type : 'POST',
				data : {
					'invId' : <? echo $invIdFutue; ?>
				},
				dataType:'json',
				success : function(data) {              
					//alert('Data: '+data);
				},
				error : function(request,error)
				{
					//alert("Request: "+JSON.stringify(request));
				}
			});
			<? } ?>
		}
		else{
			document.getElementById("time_left")
			.innerHTML =
			'<div>' + m + '<span> min</span></div>' +
			'<div>' + s + '<span> sec</span></div>';
		}
		
	}
	setInterval('updateTimer()', 1000);
	
	$('.binanceBtn').click(function(){
		$.ajax
		({ 
			url : '<? echo $BASE_URL; ?>inv_status_change.php',
			data: {"invId": <? echo $invIdFutue; ?> , "type": 'checkStatus'},
			type: 'post',
			dataType:'json',
			success: function(data)
			{
				swal({
					title: 'Invoice Details',
					text: '',
					html: data.html,
					type: data.type
				});
				if(data.paymentStatus == 2){
					setTimeout(function(){ $(location).attr('href', data.url); }, 3000);
				}
				
			}
		});
	});
	
	<? if($paymentStatus == 1){ ?>
		setInterval(function()
		{ 
			$.ajax
			({ 
				url : '<? echo $BASE_URL; ?>inv_status_change.php',
				data: {"invId": <? echo $invIdFutue; ?> , "type": 'checkStatus'},
				type: 'post',
				dataType:'json',
				async: false,
				success: function(data)
				{
					if(data.paymentStatus == 2){
						swal({
							title: 'Invoice Paid',
							text: '',
							html: 'This Invoice is Paid and, link is no more available',
							type: 'success'
						});
						if(data.url != ''){
							setTimeout(function(){ $(location).attr('href', data.url); }, 3000);
						}
						else{
							setTimeout(function(){ $(location).attr('href', '<? echo $BASE_URL.'no_more_link.php?status=2'; ?>'); }, 3000);
						}
					}
					else if(data.paymentStatus == 5){
						swal({
							title: 'Invoice In Review',
							text: '',
							html: 'This Invoice is in Review and, link is no more available',
							type: 'success'
						});
						if(data.url != ''){
							setTimeout(function(){ $(location).attr('href', data.url); }, 3000);
						}
						else{
							setTimeout(function(){ $(location).attr('href', '<? echo $BASE_URL.'no_more_link.php?status=5'; ?>'); }, 3000);
						}
					}
				}
			});
		}, 5000);//time in milliseconds 
	<? } ?>
</script>
<?	} ?>	