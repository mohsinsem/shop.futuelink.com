$(document).ready(function()
{
	function validate()
	{
		var errors = '';
		if ($("#typeId").val() == '0')
			errors += "- Please Select Payment Method Type<br />";
		if ($("#txtPM").val() == '')
			errors += "- "+BE_73+"<br />";
		if ($("#txtFee").val() == '')
			errors += "- "+BE_75+"<br />";
		if (!isFloat($("#txtFee").val()))
			errors += "- "+BE_76;
		if ($("#txtRFee").val() != '')
		{
			if (!isFloat($("#txtRFee").val()))
				errors += "- "+BE_76;
		}
		if ($("#txtSFee").val() != '')
		{
			if (!isFloat($("#txtSFee").val()))
				errors += "- Invalid Payment Fee For Shop";
		}
		if (errors=='')
			return true;
		else
		{
			showStickyErrorToast(errors, BE_ERR, 'error');
			return false;
		}
	}
	$("#typeId").change(function()
	{
		if($("#typeId").val() == '2')
			$("#dvMP").show();
		else
			$("#dvMP").hide();
	});
	$("#frm").submit(function(){
		return validate();
	});
});