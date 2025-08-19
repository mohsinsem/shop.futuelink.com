$(document).ready(function()
{
	function validate()
	{
		var errors = '';
		if ($("#txtValueToSend").val()=='')
			errors += "- "+BE_53+"<br />";
		if ($("#txtValueToShow").val()=='')
			errors += "- "+BE_54;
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
			var disableVal = 0;
			if(document.getElementById('disable').checked)
				disableVal = 1;
			$.post("include/ajax/modules/ajxservicetbllst.php", 
				   {purpose:'add', 
				   valueToSend:$('#txtValueToSend').val(), 
				   valueToShow:$('#txtValueToShow').val(), 
				   disableVal:disableVal, 
				   comments:$('#txtComments').val(), 
				   id:$('#id').val(), 
				   tblName:$('#tblName').val()}, 
				function(response){
					if(response)
					{
						arrResponse = response.split('~');
						if(arrResponse[1] == 1)
						{
							$('#txtValueToSend').val('');
							$('#txtValueToShow').val('');
							$('#txtComments').val('');
						}
						showStickyErrorToast(arrResponse[0], '', 'success');
					}
				});	
		}
	});
});