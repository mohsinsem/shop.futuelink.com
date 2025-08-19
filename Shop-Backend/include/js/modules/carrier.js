$(document).ready(function()
{
	function validate()
	{
		var errors = '';
		if ($("#countryId").val() == '0')
			errors += "- Please Select Country<br />";
		if ($("#txtCarrier").val() == '')
			errors += "- Please Enter Carrier<br />";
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
			var disable = 0;
			if(document.getElementById('disable').checked)
				disable = 1;
			$.post("include/ajax/modules/ajxcarrier.php", 
			   {
				   carrier:$('#txtCarrier').val(), 
				   purpose:'save',
				   countryId:$('#countryId').val(), 
				   disable:disable,
				   id:$('#id').val()
			   },
				function(response){
					if(response)
					{
						showStickyErrorToast(response, '', 'success');
					}
				});	
		}
	});
});