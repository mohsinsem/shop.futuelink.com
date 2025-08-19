$(document).ready(function() {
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
		if ($("#countryId").val()=='0')
			errors += "- Please Select Country<br />";
		if ($("#carrierId").val()=='0')
			errors += "- Please Select Carrier<br />";
		if ($("#apiId").val()=='0')
			errors += "- Please Select API";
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