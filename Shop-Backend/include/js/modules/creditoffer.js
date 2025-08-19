$(document).ready(function()
{
	function validate()
	{
		var errors = '';
		if ($("#txtOfferDesc").val() == '')
			errors += "- "+BE_27+"<br />";
		if ($("#txtCredits").val() == '')
			errors += "- "+BE_23+"<br />";
		if ($("#txtAmount").val() == '')
			errors += "- "+BE_28+"<br />";
		if(!isFloat($("#txtCredits").val()))
			errors += "- "+BE_24+"<br />";
		if(!isFloat($("#txtAmount").val()))
			errors += "- "+BE_29;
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
			$.post("include/ajax/modules/ajxcreditoffer.php", 
			   {
				   offerFor:$('input:radio[name=rdOfferFor]:checked').val(), 
				   credits:$('#txtCredits').val(), 
				   amount:$('#txtAmount').val(), 
				   offerDesc:$('#txtOfferDesc').val(), 
				   disableVal:disableVal, 
				   comments:$('#txtComments').val(), 
				   purpose:'save',
				   id:$('#id').val()
			   },
				function(response){
					if(response)
					{
						arrResponse = response.split('~');
						if(arrResponse[1] == 1)
						{
						   $('#txtCredits').val('');
						   $('#txtAmount').val('');
						   $('#txtOfferDesc').val('');
						   $('#txtComments').val('');
						   document.getElementById('disable').checked = false;
						}
						showStickyErrorToast(arrResponse[0], '', 'success');
					}
				});	
		}
	});
});