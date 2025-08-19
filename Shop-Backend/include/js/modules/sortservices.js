$(document).ready(function() {
	$("#categoryId").change(function()
	{
		$('#ldrCategory').ajaxStart(function() {
			$(this).show();
		}).ajaxStop(function() {
			$(this).hide();
		});
		$.post("include/ajax/modules/ajxrservice.php", 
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
	$("#countryId").change(function()
	{
		$('#ldrCountry').ajaxStart(function() {
			$(this).show();
		}).ajaxStop(function() {
			$(this).hide();
		});
		$.post("include/ajax/modules/ajxrservice.php", 
		   {
			   countryId:$("#countryId").val(), 
			   purpose:'getCarriers'
		   },
			function(response){
				if(response)
				{
					if(response != '')
						$("#carrierId").html('<option value="0" selected>Choose a Carrier</option>'+response);
					else
						$("#carrierId").html('<option value="0" selected>Choose a Carrier</option>');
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
	$("#sortableLst").sortable({
		update : function () {
		var order = $('#sortableLst').sortable('serialize');
		$("#dvMsg").show();
		$("#dvMsg").load("include/ajax/modules/process-sortable.php?i=4&"+order);
		}
	});
});