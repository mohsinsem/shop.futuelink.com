$(document).ready(function()
{
	function validate()
	{
		var errors = '';
/*		if ($("#packageId").val() == '0')
			errors += "- "+BE_9+"<br />";
		if ($("#txtReplySep").val() == '')
			errors += "- Please Enter Value For Reply Separated By<br />";*/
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