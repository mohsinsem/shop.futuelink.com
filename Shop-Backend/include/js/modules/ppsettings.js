$(document).ready(function()
{
	function validate()
	{
		var errors = '';
		if ($("#txtAccount").val()=='')
			errors += "- "+BE_33+"<br />";
		if ($("#txtMassAccount").val()=='')
			errors += "- "+BE_34+"<br />";
		if ($("#txtCurrency").val()=='')
			errors += "- "+BE_35+"<br />";
		if ($("#txtCurrSymbol").val()=='')
			errors += "- "+BE_36+"<br />";
		if ($("#txtWebsite").val()=='')
			errors += "- "+BE_37+"<br />";
		if (errors=='')
			return true;
		else
		{
			showStickyErrorToast("<b>"+BE_ERR+":</b><br />"+errors);
			return false;
		}
	}
	$("#frm").submit(function(){
		return validate();
	});
});
