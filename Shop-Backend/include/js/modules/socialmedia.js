$(document).ready(function()
{
	function validate()
	{
		var errors = '';
		if ($("#txtTitle").val()=='')
			errors += "- "+BE_40+"<br />";
		if ($("#id").val()=='0')
		{
			if ($("#txtImage").val()=='')
				errors += "- "+BE_80+"<br />";
		}
		if ($("#txtURL").val()=='')
			errors += "- "+BE_62+"<br />";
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
