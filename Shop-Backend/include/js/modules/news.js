$(document).ready(function()
{
	function validate()
	{
		var errors = '';
		if ($("#categoryId").val()=='0')
			errors += "- Please select Category<br />";
		if ($("#txtTitle1").val()=='')
			errors += "- "+BE_30+"<br />";
		if ($("#txtShortDesc").val()=='')
			errors += "- "+BE_31+"<br />";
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