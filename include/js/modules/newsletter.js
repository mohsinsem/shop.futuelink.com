$(document).ready(function()
{
	function subscribe(i)
	{
		if(i == 0)
		{
			var objLdr = $('#fLdrNL');
			var objError = $("#newsletterError");
			var objSuccess = $("#newsletterSuccess");
			var email = $("#txtNLEmail").val();
		}
		else if(i == 1)
		{
			var objLdr = $('#fLdrNLH');
			var objError = $("#newsletterErrorH");
			var objSuccess = $("#newsletterSuccessH");
			var email = $("#txtNLEmailH").val();
		}
		if(validate(email, i))
		{
			objLdr.show();
			$.post("include/ajax/modules/ajxnewsletter.php", 
			   {
				   email:email, 
				   type:$("#nlType").val(), 
				   purpose:'newsltr'
			   },
				function(response){
					if(response)
					{
						var arr  = response.split('~');
						if(arr[1] == '0')
						{
							objError.html(arr[0]);
							objError.show();
							objSuccess.html('');
							objSuccess.hide();
						}
						else
						{
							objSuccess.html('<strong>Success!</strong> '+arr[0]);
							objSuccess.show();
							objError.html('');
							objError.hide();
						}
						objLdr.hide();
					}
				});	
		}
	}
	function validate(email, i)
	{
		if(i == 0)
			var obj = $("#newsletterError");
		else
			var obj = $("#newsletterErrorH");
		var errors = '';
		errors = checkEmailAjx(email);
		if (errors=='')
			return true;
		else
		{
			obj.html(errors);
			obj.show();
			return false;
		}
	}
	$("#btnFNL").click(function(){
		subscribe(0);
	});
	$("#btnHNL").click(function(){
		subscribe(1);
	});
});