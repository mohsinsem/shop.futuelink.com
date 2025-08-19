$(document).ready(function()
{
	function validate()
	{
		var errors = '';
		if($('input:radio[name=rdMySelf]:checked').val() == '0')
		{
			if ($("#txtUsers").val()=='')
				errors = "- Please Enter User(s)<br />";
		}
		if ($("#txtMsg").val()=='')
			errors += "- Message can not be empty!<br />";
		if (errors=='')
			return true;
		else
		{
			showStickyErrorToast(errors, BE_ERR, 'error');
			return false;
		}
	}
	$("input[name='rdMySelf']").change(function()
	{
		var mySelf = $('input:radio[name=rdMySelf]:checked').val();
		if(mySelf == '0')
		{
			$("#dvUserTypes").show();
			$("#dvUsers").show();
		}
		else if(mySelf == '1')
		{
			$("#dvUserTypes").hide();
			$("#dvUsers").hide();
		}
	});

	$("#btnTask").click(function()
	{
		if(validate())
		{
			$('#syncLoader').ajaxStart(function() {
				$(this).show();
			}).ajaxStop(function() {
				$(this).hide();
			});
			$.post("include/ajax/modules/ajxtask.php", 
			   {
				   purpose:'add',
				   categoryId:$('#categoryId').val(),
				   mySelf:$('input:radio[name=rdMySelf]:checked').val(),
				   userType:$('input:radio[name=rdUserType]:checked').val(),
				   lock:$('input:radio[name=rdLock]:checked').val(),
				   users:$('#txtUsers').val(),
				   msg:$('#txtMsg').val()
			   },
				function(response)
				{
					if(response)
						showStickyErrorToast(response, '', 'success');
				});	
		}
	});
});