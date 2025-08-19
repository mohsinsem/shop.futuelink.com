$(document).ready(function()
{
	$("#brandId").change(function()
	{
		$('#spnBrLoader').ajaxStart(function() {
			$(this).show();
		}).ajaxStop(function() {
			$(this).hide();
		});
		var URL = $("#baseURL").val()+"include/ajax/modules/ajximeiorder.php";
		$.post(URL, 
		   {
			   brandAPIId:$('#brandAPIId').val(), 
			   packId:$('#serviceId').val(),
			   brandId:$('#brandId').val(), 
			   purpose:'getMdls'
		   },
			function(response){
			if(response)
			{
				if(response != '')
				{
					$("#modelId").html(response);
					$("#dvModels").show();
				}
				else
				{
					$("#dvModels").hide();
				}
			}
		});	
	});
});

function calculateAmountPerQty()
{
	if ($("#ordrQty").val()=='' || !isDigit($("#ordrQty").val()) || parseFloat($("#ordrQty").val()) == 0)
	{
		$("#ordrQty").val('1');
	}
	$('#spnQtyLdr').show();
	var vPr = $('#pPrice').val();
	if(vPr != '')
	{
		var price = vPr * document.getElementById('ordrQty').value;
		$("#lblCustPrice").html('PRICE: '+$('#currSymbol').val() + ' ' + Round(price));
		$("#lblQtyPrice").html('<b>Your price per Item is '+$('#currSymbol').val() + vPr + '</b');
		$("#lblQtyPrice").show();
		$("#lblCustPrice").show();
	}
	$('#spnQtyLdr').hide();
}
function calculateAmountAsPerQty(obj)
{
	var QTY = 1;
	if($("#ddOrdrQty").val() > 0)
		QTY = $("#ddOrdrQty").val();
	$('#spnDDQtyLdr').show();
	var vPr = $('#pPrice').val();
	if(vPr != '')
	{
		var price = vPr * QTY;
		$("#lblCustPrice").html($('#currSymbol').val() + Round(price));
		$("#lblQtyPrice").html('Your price per Item is '+$('#currSymbol').val() + vPr);
		$("#lblQtyPrice").show();
		$("#lblCustPrice").show();
		$('#spnDDQtyLdr').hide();
		//$("#hdDDQty").val(QTY);
	}
}