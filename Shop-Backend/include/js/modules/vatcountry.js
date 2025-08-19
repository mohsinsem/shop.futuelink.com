$(document).ready(function()
{
	function validate()
	{
		var errors = '';
		if (Trim($("#txtCountry").val()) == '')
			errors = "-Please Select Country<br />";
		if(Trim($("#txtVat").val()) != '')
		{
			if (!isFloat($("#txtVat").val()))
				errors += "- Invalid value Vat Amount<br />";
		}
		if (errors=='')
			return true;
		else
		{
			showStickyErrorToast(errors, BE_ERR, 'error');
			return false;
		}
	}
	$("#btnSave1").click(function()
	{
		if(validate())
		{
			saveData(0);
		}
	});
	function saveData(i)
	{
		$('#dvLoader').ajaxStart(function() {
			$(this).show();
		}).ajaxStop(function() {
			$(this).hide();
		});
		
		$.post("include/ajax/modules/ajxvatcountry.php", 
		   {
			   country:$('#txtCountry').val(), 
			   vat:$('#txtVat').val(),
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
						   $("#txtVat").val('');
						}
						showStickyErrorToast(arrResponse[0], '', 'success');
						setTimeout(function(){ window.location.href = 'vatcountries.php?frmId=277&fTypeId=21'; }, 3000);
					}
					if(i == '1')
						window.location.href = 'vatcountries.php?frmId=277&fTypeId=21';
				}
			});			
	}
});
function showHideAmnt(i)
{
	if(i == '0')
	{
		$('#dvAmount').hide();
		$("#txtVat").val('');
	}
	else
		$('#dvAmount').show();
}