$(document).ready(function()
{
	function validate()
	{
		var errors = '';
		if (Trim($("#txtCountry").val()) == '')
			errors = "-Please Enter Country Name<br />";
		if(Trim($("#txtAmount").val()) != '')
		{
			if (!isFloat($("#txtAmount").val()))
				errors += "- Invalid value of Minimum Free Shipping Amount<br />";
		}
		if (errors=='')
			return true;
		else
		{
			showStickyErrorToast(errors, BE_ERR, 'error');
			return false;
		}
	}
	$("#btnSave").click(function()
	{
		if(validate())
		{
			saveData(0);
		}
	});
	$("#btnSave1").click(function()
	{
		if(validate())
		{
			saveData(01);
		}
	});
	function saveData(i)
	{
		$('#dvLoader').ajaxStart(function() {
			$(this).show();
		}).ajaxStop(function() {
			$(this).hide();
		});
		var freeShipping = 0;
		var disable = 0;
		if(document.getElementById('rdFreeShipping1').checked)
			freeShipping = 1;
		if(document.getElementById('rdCountry1').checked)
			disable = 1;
			
		$.post("include/ajax/modules/ajxshippingcountry.php", 
		   {
			   country:$('#txtCountry').val(), 
			   freeShipping:freeShipping, 
			   amount:$('#txtAmount').val(), 
			   disable:disable, 
			   purpose:'save',
			   id:$('#id').val()
		   },
			function(response){
				if(response)
				{
					if(i == '0')
					{
						arrResponse = response.split('~');
						if(arrResponse[1] == 1)
						{
						   $('#txtCountry').val('');
						   $("#txtAmount").val('');
						}
						showStickyErrorToast(arrResponse[0], '', 'success');
					}
					if(i == '1')
						window.location.href = 'shippingcountries.php?frmId=277&fTypeId=21';
				}
			});			
	}
});
function showHideAmnt(i)
{
	if(i == '0')
	{
		$('#dvAmount').hide();
		$("#txtAmount").val('');
	}
	else
		$('#dvAmount').show();
}