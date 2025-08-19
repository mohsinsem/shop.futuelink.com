$(document).ready(function()
{
	function validate()
	{
		var errors = '';
		if ($("#txtTerms").val()=='')
			errors += "- "+BE_55;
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
