// When the document is ready set up our sortable with it's inherant function(s)
$(document).ready(function() {
	$("#categoryId").change(function()
	{
		$('#ldrCategory').ajaxStart(function() {
			$(this).show();
		}).ajaxStop(function() {
			$(this).hide();
		});
		$.post("include/ajax/modules/ajxpackage.php", 
		   {
			   categoryId:$("#categoryId").val(), 
			   purpose:'getModels'
		   },
			function(response){
				if(response)
				{
					if(response != '')
						$("#ddModelId").html('<option value="0" selected>Choose a Model</option>'+response);
					else
						$("#ddModelId").html('<option value="0" selected>Choose a Model</option>');
				}
			});	
	});
	$("#frm").submit(function(){
		return validate();
	});
	function validate()
	{
		var errors = '';
		if ($("#categoryId").val()=='0')
			errors += "- Please Select Manufacturer<br />";
		if ($("#ddModelId").val()=='0')
			errors += "- Please Select Model<br />";
		if ($("#ddCountryId").val()=='0')
			errors += "- Please Select Country<br />";
		if (errors=='')
		{
			return true;
		}
		else
		{
			showStickyErrorToast(errors, BE_ERR, 'error');
			return false;
		}
	}
});