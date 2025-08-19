$(document).ready(function()
{
	calculateShipping();
});
function calculateShipping()
{
	$('#dvSMLdr').ajaxStart(function() {
		$('#dvSMLdr').show();
	}).ajaxStop(function() {
		$('#dvSMLdr').hide();
	});
 	var sMId = $("input[name='shippingMethod']:checked").val();
	
	if (!$("input[name='shippingMethod']:checked").val())
	{
	 	sMId = 0
	}
	var pMId = 0;
	if (!$("input[name='pMethod']:checked").val())
	{
	 	pMId = 0
	}
	else
	{
		pMId = $("input[name='pMethod']:checked").val();
	}
	
	
	
	  if(pMId == 41){
		$('.currency_binance').fadeIn();
	  }
	  else{
		$('.currency_binance').fadeOut();
	  }
	
	var AJXURL = $('#baseURL').val()+"include/ajax/modules/ajxshipping.php";
	$.post(AJXURL, 
	   {
		   amount:$('#hdAmnt').val(), 
		   pMId:pMId, 
		   purpose:'shipping'
	   },
		function(response){
		if(response)
		{
			var arr = response.split("|");
			var PAYMENT_FEE = arr[1];
			var FLAT = arr[2];
			var msg = arr[5];
			var cartAmount = $('#hdAmnt').val();
			//var vat = $('#hdVat').val();
			var vat = arr[6];
			//========================= PAYMENT FEE ==============================//
			var percentAmnt = 0;
			if(PAYMENT_FEE > 0)
				percentAmnt = cartAmount * (PAYMENT_FEE/100);

			var orderAmount = parseFloat(cartAmount) + parseFloat(percentAmnt) + parseFloat(vat) + parseFloat(FLAT);
			
			var feeWithHtml = '(' + PAYMENT_FEE+ '% + ' + FLAT + ' + ' + vat + ')';
			var roundedPerAmount = Round(percentAmnt);
			var printFee = parseFloat(percentAmnt) + parseFloat(FLAT);
			$('#spnFee').html('$' + feeWithHtml);
			$('#spnVat').html('$' + vat);
			
			var roundedAmount = Round(orderAmount);
			$('#spnTotal').html('Total Payable Amount: $'+roundedAmount);
			$('#spnFeeTotal').html('$'+roundedAmount);
			
			if(typeof msg === 'undefined' || msg == '') {
				$('#msg_error').html('');
				$('#error_div').hide();
				$('.checkout').fadeIn();
				
			}
			else{
				$('#error_div').fadeIn();
				$('#msg_error').html(msg);
				$('.checkout').fadeOut();
			}
		}
	});			
}