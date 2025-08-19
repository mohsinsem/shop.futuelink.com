$(document).ready(function()
{
	function validate()
	{
		var errors = '';
		if ($("#txtGroupTitle").val()=='')
			errors += "- Please enter Group<br />";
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