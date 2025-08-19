$(document).ready(function()
{
	function validate()
	{
		var errors = '';
		if ($("#txtQuestion").val()=='')
			errors += "- "+BE_45+"<br />";
		if ($("#txtAnswer").val()=='')
			errors += "- "+BE_46+"<br />";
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
