$(document).ready(function()
{
	$("#categoryId").change(function()
	{
		$('#imgSrvcLoader').ajaxStart(function() {
			$(this).show();
		}).ajaxStop(function() {
			$(this).hide();
		});
		$.post("include/ajax/modules/ajxgeneral.php", 
		   {
			   categoryId:$("#categoryId").val(), 
			   sc:$("#sc").val(), 
			   purpose:'getsrvcs'
		   },
			function(response){
				if(response)
				{
					$("#serviceId").html(response);
				}
			});	
	});
	
});
