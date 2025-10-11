$(document).ready(function()
{
	$("#btnVC").click(function()
	{
		$('#vcLoader').ajaxStart(function() {
			$(this).show();
		}).ajaxStop(function() {
			$(this).hide();
		});
		$.post("include/ajax/modules/ajxapi.php", 
		   {
			   purpose:'vc',
		   },
			function(response)
			{
				if(response)
				{
					$('#dvMsg').html(response);
					$('#dvMsg').show();
				}
			});	
	});
	$("#btnIMEISync").click(function()
	{
		$('#syncLoader').ajaxStart(function() {
			$(this).show();
		}).ajaxStop(function() {
			$(this).hide();
		});

		$.post("include/ajax/modules/ajxapi.php", 
		   {
			   purpose:'syncIMEI'
		   },
			function(response)
			{
				if(response)
				{
					$('#dvMsg').html(response);
					$('#dvMsg').show();
				}
			});	
	});
	$("#btnServerSync").click(function()
	{
		$('#syncLoader').ajaxStart(function() {
			$('#syncLoader').show();
		}).ajaxStop(function() {
			$('#syncLoader').hide();
		});
		$.post("include/ajax/modules/ajxapi.php", 
		   {
			   purpose:'syncSS'
		   },
			function(response)
			{
				if(response)
				{
					$('#dvMsg').html(response);
					$('#dvMsg').show();
				}
			});	

	});
});