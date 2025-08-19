$(document).ready(function()
{
	function validate()
	{
		var errors = '';
		if ($("#txtARole").val()=='')
			errors += "- "+BE_91+"<br />";
		if (errors == '')
			return true;
		else
		{
			showStickyErrorToast(errors, BE_ERR, 'error');
			return false;
		}
	}
	$("#frmARole").submit(function(){
		return validate();
	});
});