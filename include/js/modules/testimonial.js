$(document).ready(function()
{
	function validate()
	{
		var errors = '';
		if ($("#txtName").val()=='')
			errors += "Please Enter Full Name.<br />";
		if ($("#txtReview").val()=='')
			errors += "Please enter your Review.<br />";
		if ($("#ct_captcha").val()=='')
			errors += "Please enter Security Code.<br />";
		if (errors=='')
			return true;
		else
		{
			$("#errors_div").html(errors);
			$("#errors_div").fadeIn("slow");
			return false;
		}
	}
	$("#contactform").submit(function(){
		return validate();
	});
});