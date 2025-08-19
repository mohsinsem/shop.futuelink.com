$(document).ready(function() {
$("#sortableLst").sortable({
	update : function () {
	var order = $('#sortableLst').sortable('serialize');
	$("#dvMsg").show();
	$("#dvMsg").load("include/ajax/modules/process-sortable.php?i=10&sc="+$('#sc').val()+"&"+order);
	}
});
});