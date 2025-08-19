(function($){
	$.fn.extend({        
		searchService: function(options) {
			var defaults = {
				searchBox: '#searchlistbox',
				searchObj: '.searchme'                                  
			}; 
										   
			var options = $.extend(defaults, options);
		   this.each(function() {            
				var o =options;             
				var obj = $(this);                                                                                       
				  $(o.searchBox).keyup(function(){                             
					searchWord = $(this).val(); 
					if (searchWord.length >= 1) {                        
						$(o.searchObj,obj).each(function() {                            
							text = $(this).text();                                                        
							if (text.match(RegExp(searchWord, 'i'))) {
								$(this).parents('tr,li').css({'display':'table-row'}).addClass('block');
								expandall();                                                                      
							}
							else{
								$(this).parents('tr,li').css({'display':'none'}).removeClass('block');                                        
							}
						});
					}else{
						$('tr,li',obj).css({'display':'table-row'}).addClass('block');       
					}
					
					$('.accordion-group').not('.except').each(function(){
					   if($(this).find('.block').length=='0'){                                  
						  $(this).css({'display':'none'});  
					   }
					   else{
						   $(this).css({'display':'block'});  
					   } 
					})
				});                                                
			});
		}
	});
})(jQuery);

$(document).ready(function(){   
   $('.accordion').searchService({searchBox:'#searchservicebox'});               
});

function expandall(){
   $('.accordion-body').addClass('in');
}
function collapseall(){
	$('.accordion-body').removeClass('in');            
}
