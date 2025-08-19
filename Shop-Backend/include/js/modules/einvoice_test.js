$(document).ready(function()
{
	$("#btnSave").click(function(){
		$('#statusLoader').ajaxStart(function() {
			$(this).show();
		}).ajaxStop(function() {
			$(this).hide();
		});
		var transferCredits = notify = notificationType = transferUnlockCredits = addCredits = 0;
		if(document.getElementById('chkNotify').checked)
			notify = 1;
		if(document.getElementById('chkNotificationType2').checked)
			notificationType = 1;
		if(document.getElementById("chkTransfer")){
			if(document.getElementById('chkTransfer').checked)
				transferUnlockCredits = 1;
		}
		if(document.getElementById('chkAddCredits').checked)
			addCredits = 1;
			
		$.post("include/ajax/modules/ajxeinvoice_test.php", 
		   {
			   transactionId:$('#txtTransactionId').val(), 
			   pMethodId:$('#pMethodId').val(), 
			   pStatusId:$('#pStatusId').val(), 
			   comments:$('#txtComments').val(), 
			   notify:notify, 
			   notificationType:notificationType, 
			   transferUnlockCredits:transferUnlockCredits,
			   addCredits:addCredits,
			   purpose:'save',
			   id:$('#id').val()
		   },
			function(response){
				if(response)
				{
					showStickyErrorToast(response, '', 'success');
				}
			});	
	});
	$("#chkNotify").click(function()
	{
		if(document.getElementById('chkNotify').checked)
			$("#dvNType").show();
		else
			$("#dvNType").hide();
	});
	$("#lnkEmailInvoice").click(function()
	{
		if($("#txtEmail").val() == '')
		{
			showStickyErrorToast('Please enter Email Address', '', 'error');
		}
		else
		{
			$('#imgLdr').ajaxStart(function() {
				$(this).show();
			}).ajaxStop(function() {
				$(this).hide();
			});
			$.post("include/ajax/modules/ajxeinvoice.php", 
			   {
				   email:$('#txtEmail').val(), 
				   purpose:'emailinvoice',
				   id:$('#id').val()
			   },
				function(response){
					if(response)
					{
						showStickyErrorToast(response, '', 'success');
					}
				});	
		}
	});	
});