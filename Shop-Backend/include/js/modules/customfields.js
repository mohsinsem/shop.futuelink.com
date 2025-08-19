// When the document is ready set up our sortable with it's inherant function(s)
$(document).ready(function() {
	var sc = $('#sc').val();
$("#sortableLst").sortable({
	update : function () {
	var order = $('#sortableLst').sortable('serialize');
	$("#dvMsg").show();
	$("#dvMsg").load("include/ajax/modules/process-sortable.php?i=9&sc="+sc+"&"+order);
	}
});
});