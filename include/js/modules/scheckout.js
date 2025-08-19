$(document).ready(function()
{
	calculateShipping();
	function validate()
	{
		var errors = '';
		if (Trim($("#txtFName").val())=='')
			errors += "- Please Enter First Name<br />";
		if (Trim($("#txtLName").val())=='')
			errors += "- Please Enter Last Name<br />";
		if (Trim($("#txtMobile").val())=='')
			errors += "- Please Enter Mobile No.<br />";
		if (Trim($("#txtAddress").val())=='')
			errors += "- Please Enter Street Address<br />";
		if (Trim($("#txtState").val())=='')
			errors += "- Please Enter State<br />";
		if (Trim($("#txtCity").val())=='')
			errors += "- Please Enter City<br />";
		if (Trim($("#txtZip").val())=='')
			errors += "- Please Enter Zip/Postal Code<br />";
		if ($("#countryId").val()=='0')
			errors += "- Please Select Country<br />";
//		if(!document.getElementById('chkTerms').checked)
	//		errors += "- Please Enter First Name<br />";
		if (errors=='')
			return true;
		else
		{
			$("#oFrmError").html("<b>Errors:</b><br />"+errors);
			$("#oFrmError").fadeIn("slow");
			return false;
		}
	}
	$("#countryId").change(function()
	{
		var sMId = $("input[name='shippingMethod']:checked"). val();
		if(sMId > 0)
			calculateShipping();
	});
	$("#frm").submit(function()
	{
		if($('input:radio[name=rdAddNewShipping]:checked').val() == '0')
			return validate();
		else
			return true;
	});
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
	var pMTId = 0;
	if (!$("input[name='pMethod']:checked").val())
	{
	 	pMId = 0
	}
	else
	{
		var arr = $("input[name='pMethod']:checked").val().split('|');
		pMId = arr[1];
		pMTId = arr[0];
	}
	if(pMTId == '14')
	{
		$('#dvBilling').show();
	}
	else
	{
		$('#dvBilling').hide();
	}
	
	var AJXURL = $('#baseURL').val()+"include/ajax/modules/ajxshipping.php";
	$.post(AJXURL, 
	   {
		   countryId:$('#countryId').val(), 
		   amount:$('#hdAmnt').val(), 
		   sMId:sMId, 
		   pMId:pMId, 
		   purpose:'shipping'
	   },
		function(response){
			if(response)
			{
				var arr = response.split("|");
				var SHIPPING = arr[0];
				var PAYMENT_FEE = arr[1];
				var cartAmount = $('#hdAmnt').val();

				var newAmount = parseFloat(cartAmount) + parseFloat(SHIPPING);
				var printShipping = '';
				if(SHIPPING == '0.00')
					printShipping = 'FREE SHIPPING';
				else
					printShipping = $('#hdCurr').val()+SHIPPING;

				$('#tdShipping').html('<span class="text-primary"><b>'+printShipping+'</b></span>');
				$('#tdShippingCart').html('<span class="text-primary"><b>'+printShipping+'</b></span>');

				//========================= PAYMENT FEE ==============================//
				var percentAmnt = 0;
				if(PAYMENT_FEE > 0)
					percentAmnt = newAmount * (PAYMENT_FEE/100);
	
				var orderAmount = newAmount + percentAmnt;

				var roundedPerAmount = Round(percentAmnt);
				var printFee = $('#hdCurr').val() + roundedPerAmount;

				$('#tdPFee').html('<span class="text-primary"><b>'+printFee+'</b></span>');
				$('#tdPFeeCart').html('<span class="text-primary"><b>'+printFee+'</b></span>');

				var roundedAmount = Round(orderAmount);
				$('#tdOrderTotal').html('<span class="amount"><b>'+$('#hdCurr').val()+roundedAmount+'</b></span>');
				
				$('#tdAmountCart').html('<span class="amount"><b>'+$('#hdCurr').val()+roundedAmount+'</b></span>');
				
				
			}
		});			
}
function newShippingAddress(i)
{
	if(i == '1')
		$('#dvNewShipping').show();
	else
		$('#dvNewShipping').hide();
		
}