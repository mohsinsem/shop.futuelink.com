$(document).ready(function()
{
	function validate()
	{
		var errors = '';
		if ($("#categoryId").val() == '0')
			errors += "- Please select Manufacturer<br />";
		if ($("#modelId").val() == '0')
			errors += "- Please Select Model<br />";
		if ($("#countryId").val() == '0')
			errors += "- Please Select Country<br />";
		if ($("#serviceId").val() == '0')
			errors += "- Please Select Carrier<br />";
		if (errors=='')
			return true;
		else
		{
			$("#oFrmError").html(errors);
			$("#oFrmError").show();
			return false;
		}
	}
	$("#oFrm").submit(function(){
		return validate();
	});
	$("#categoryId").change(function()
	{
		$('#ldrCategory').show();
		var URL = $("#baseURL").val()+"include/ajax/modules/ajxofrm.php";
		$.post(URL, 
		   {
			   categoryId:$("#categoryId").val(), 
			   purpose:'models'
		   },
			function(response){
				if(response)
				{
					if(response != '')
						$("#modelId").html('<option value="0" selected>Choose a Model</option>'+response);
					else
						$("#modelId").html('<option value="0" selected>Choose a Model</option>');
					$('#ldrCategory').hide();
				}
			});	
	});
	$("#countryId").change(function()
	{
		$('#ldrCntry').show();
		var URL = $("#baseURL").val()+"include/ajax/modules/ajxofrm.php";
		$.post(URL, 
		   {
			   categoryId:$('#categoryId').val(), 
			   modelId:$('#modelId').val(),
			   countryId:$('#countryId').val(), 
			   purpose:'carriers'
		   },
			function(response){
			if(response)
			{
				if(response != '')
					$("#serviceId").html('<option value="" selected>Please Select Carrier</option>'+response);
				else
					$("#serviceId").html('<option value="0" selected>Please Select Carrier</option>');
				$('#ldrCntry').hide();
			}
		});	
	});
});