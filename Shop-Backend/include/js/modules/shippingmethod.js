$(document).ready(function()
{
	function validate()
	{
		var errors = '';
		if (Trim($("#txtMethod").val()) == '')
			errors = "-Please Enter Shipping Method<br />";
		if (Trim($("#txtDT").val()) == '')
			errors = "-Please Enter Delivery Time<br />";
		if (Trim($("#txtAmount").val()) == '')
			errors += "-Please Enter Shipping Amount<br />";
		if(Trim($("#txtAmount").val()) != '')
		{
			if (!isFloat($("#txtAmount").val()))
				errors += "- Invalid value of Shipping Amount<br />";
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
		var disable = 0;
		if(document.getElementById('rdDisable1').checked)
			disable = 1;			
		$.post("include/ajax/modules/ajxshippingcountry.php", 
		   {
			   method:$('#txtMethod').val(), 
			   dT:$('#txtDT').val(), 
			   amount:$('#txtAmount').val(), 
			   disable:disable, 
			   purpose:'save_method',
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
						   $('#txtMethod').val('');
						   $('#txtDT').val('');
						   $("#txtAmount").val('');
						}
						showStickyErrorToast(arrResponse[0], '', 'success');
					}
					if(i == '1')
						window.location.href = 'shippingcountries.php?frmId=277&fTypeId=21&msg=1';
				}
			});			
	}
});