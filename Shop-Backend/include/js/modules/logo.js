$(document).ready(function()
{
	function validate()
	{
		var errors = '';
		if ($("#txtTitle").val()=='')
			errors += "- "+BE_40+"<br />";
		if ($("#id").val() == '0')
		{
			if ($("#txtLogo").val()=='')
				errors += "- "+BE_41;
		}
		if (errors=='')
			return true;
		else
		{
			showStickyErrorToast(errors, BE_ERR, 'error');
			return false;
		}
	}
	$("#frm").submit(function(){
		return validate();
	});
});