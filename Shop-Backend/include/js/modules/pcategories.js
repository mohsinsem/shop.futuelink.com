// When the document is ready set up our sortable with it's inherant function(s)
$(document).ready(function() {
	var HW = $('#hw').val();
$("#sortableLst").sortable({
	handle : '.handle',
	update : function () {
	var order = $('#sortableLst').sortable('serialize');
	$("#dvMsg").show();
	$("#dvMsg").load("include/ajax/modules/process-sortable.php?i=5&"+order);
	}
});
});