$(document).ready(function()
{
	$("#btnSave").click(function(){
		$('#statusLoader').ajaxStart(function() {
			$(this).show();
		}).ajaxStop(function() {
			$(this).hide();
		});
		var transferCredits = notify = notificationType = transferUnlockCredits = addCredits =  chkSkip = chkVerified = chargeBackFeeAllow = chargeBackFee = 0;
		if(document.getElementById('feeCrdType2').checked)
			chargeBackFeeAllow = 1;
		if(document.getElementById('chkNotify').checked)
			notify = 1;
		if(document.getElementById('chkNotificationType2').checked)
			notificationType = 1;
		if(document.getElementById('chkSkip').checked)
			chkSkip = 1;
		if(document.getElementById('chkVerified').checked)
			chkVerified = 1;
		if(document.getElementById("chkTransfer") !== 'undefined'  && document.getElementById("chkTransfer") !== null ){
			//alert(document.getElementById("chkTransfer"));
			if(document.getElementById('chkTransfer').checked)
				transferUnlockCredits = 1;
		}
		if(document.getElementById("chkAddCredits") !== 'undefined'  && document.getElementById("chkAddCredits") !== null ){
			//alert(document.getElementById("chkTransfer"));
			if(document.getElementById('chkAddCredits').checked)
				addCredits = 1;
		}	
		$.post("include/ajax/modules/ajxeinvoice.php", 
		   {
			   transactionId:$('#txtTransactionId').val(), 
			   pMethodId:$('#pMethodId').val(), 
			   pStatusId:$('#pStatusId').val(), 
			   comments:$('#txtComments').val(), 
			   chargeBackFee:$('#txtFee').val(), 
			   chargeBackComments:$('#txtChargeBackComments').val(), 
			   notify:notify, 
			   chargeBackFeeAllow:chargeBackFeeAllow, 
			   notificationType:notificationType, 
			   transferUnlockCredits:transferUnlockCredits,
			   addCredits:addCredits,
			   chkSkip:chkSkip,
			   chkVerified:chkVerified,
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

$('.fraudEmail').click(function (event) {
	
	var id = $(this).attr('data-id');
    if (confirm('Are you sure you want to add in fraud email?')) {
        $.ajax({
            url: "include/ajax/modules/fraud_email.php",
            type: "POST",
            data: {
                id:id
            },
            success: function (response) {
                showStickyErrorToast(response, '', 'success');
            }
        });
    }
});

$('.generateTransId').click(function (event) {
	
	var transid = Math.floor(100000 + Math.random() * 900000) + '-' + Math.floor(100000 + Math.random() * 900000) + '-SYS';
	$('#txtTransactionId').val(transid);
});