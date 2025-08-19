$(document).ready(function()
{
	function validate()
	{
		var errors = '';
		if ($("#manufacturerId").val() == '0')
			errors += "- Please Select Manufacturer<br />";
		if (Trim($("#txtModel").val()) == '')
			errors += "- Please Enter Model<br />";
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
			$.post("include/ajax/modules/ajxmodel.php", 
			   {
				   model:$('#txtModel').val(), 
				   manufacturerId:$('#manufacturerId').val(), 
				   disable:disable,
				   purpose:'save',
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