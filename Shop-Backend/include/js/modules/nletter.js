$(document).ready(function()
{
	function validate()
	{
		var errors = '';
		if ($("#ltrId").val()=='0')
			errors += "- Please Select Newsletter<br />";
		if (errors=='')
			return true;
		else
		{
			showStickyErrorToast(errors, BE_ERR, 'error');
			return false;
		}
	}

	$("#btnSave").click(function(){
	if(validate())
	{
		$('#statusLoader').ajaxStart(function() {
		$(this).show();
		}).ajaxStop(function() {
			$(this).hide();
		});
		$.post("include/ajax/modules/ajxnletter.php", 
		   {
			   ltrId:$('#ltrId').val(), 
			   planId:$('#planId').val(),
			   purpose:'snl'
		   },
			function(response){
				if(response)
				{
					arrResponse = response.split('~');
					if(arrResponse[1] == '1')
						showStickyErrorToast(arrResponse[0], '', 'success');
					else if(arrResponse[1] == '0')
						showStickyErrorToast(arrResponse[0], '', 'error');
				}
			});	
		}
	});
});