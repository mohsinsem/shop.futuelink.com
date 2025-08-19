$(document).ready(function()
{
	function validate()
	{
		var errors = '';
		if ($("#txtFile").val()=='')
			errors += "- "+BE_56+"<br />";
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