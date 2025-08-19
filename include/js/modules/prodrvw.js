$(document).ready(function()
{
	function validate()
	{
		var errors = '';
		if ($("#txtName").val() == '')
			errors += "- Please Enter Your Name<br />";
		if ($("#txtEmail").val() == '')
			errors += "- Please Enter Your Email Address<br />";
		if ($("#txtReview").val() == '')
			errors += "- Please Enter Your Review<br />";
		if ($("#id").val() <= 0)
			errors += "- Invalid Product";
		if (errors=='')
			return true;
		else
		{
			$("#rvwmError").html(errors);
			$("#rvwmError").show();
			return false;
		}
	}
	$("#btnSave").click(function(){
		if(validate())
		{			
			$("#ldr").show();
			$.post("include/ajax/modules/ajxprodrvw.php", 
			   {
				   purpose:'save', 
				   name:$('#txtName').val(), 
				   email:$('#txtEmail').val(), 
				   rating:$('#rating').val(), 
				   review:$('#txtReview').val(), 
				   id:$('#id').val()
				}, 
				function(response){
					if(response)
					{
						$("#ldr").hide();
						$('#txtName').val('');
						$('#txtEmail').val('');
						$('#txtReview').val('');
						$("#rvwSuccess").html(response);
						$("#rvwSuccess").show();
					}
				});	
		}
	});
});