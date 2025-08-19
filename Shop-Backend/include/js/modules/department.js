$(document).ready(function()
{
	function validate()
	{
		var errors = '';
		if ($("#txtDept").val()=='')
			errors += "- Please enter Department'";
		if ($("#txtEmail").val()=='')
			errors += "- Please enter Email'";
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
			$.post("include/ajax/modules/ajxdepartment.php", 
			   {
				   purpose:'save', 
				   dept:$('#txtDept').val(), 
				   email:$('#txtEmail').val(), 
				   desc:$('#txtDesc').val(), 
				   disableVal:disableVal, 
				   id:$('#id').val()
				}, 
				function(response){
					if(response)
					{
						arrResponse = response.split('~');
						if(arrResponse[1] == 1)
						{
							$('#txtDept').val('');
							$('#txtEmail').val('');
							$('#txtDesc').val('');
						}
						$('#txtDept').focus();
						showStickyErrorToast(arrResponse[0], '', 'success');
					}
				});	
		}
	});
});