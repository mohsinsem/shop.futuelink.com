 $(document).ready(function() {    

    $(window).scroll(function() {
		if ($(this).scrollTop() > 100) {
			$('.menu').addClass('navbar-fixed-top');
            $('.page-header').addClass('margin-top-fixed');
		} else {
			$('.menu').removeClass('navbar-fixed-top');
            $('.page-header').removeClass('margin-top-fixed');
		}
	});
    
    $('.input-search').focus(function(){
        $(this).css({'width':'200px'});
    });
    
    $("body").click(function(e) {
        var target = $(e.target);
        if(!target.is('.input-search')) {
            $('.input-search').css({'width':'15px'});
        }
    });
    
    $('.more-filter').click(function(e){        
        $('.more-filter').css({'display':'block'}); 
   }); 
   
      
    $('.navbar-inner #navigationmenu').each(function(){      
       $(this).parent('.nav').append($(this).html());
       $('.navbar-inner .nav').fadeIn();           
       $(this).remove();    
    });
    
    $('.rightbar #navigationmenu').parent('.nav').html($('.rightbar #navigationmenu').html());  	     
   
    $('#login_forms input[name="username"],#login_forms input[name="password"],#loginbut').click(function(e){          
        e.preventDefault();
        return false;
    });
        
	$(".compare").hover(function() {
		$(".compare_item", this).fadeTo("fast", 1.0);
	}, function() {
		$(".compare_item", this).fadeTo("fast", 0);
	});
    
	$(".sidebar li.clicktoslide").click(function() {	   
		$(this).find('ul:first').slideToggle('fast');        
	});
    
    $(".login-link").click(function() {
        $(this).parent('#login-dp').toggleClass('openf');
        $(this).parent('#login-dp').toggleClass('open');                        
	});
    
    
    $(".display-block").hover(function() {
		$(this).find('.service-info').fadeIn('fast');
	}, function() {
		$(this).find('.service-info').fadeOut('fast');
	});
    
    $("a[data-target*='modal']").click(function(ev) {
		var cur = $(this).attr('data-target');        
		ev.preventDefault();
		var target = $(this).attr("href");                       
        getContect('#tab',target,cur+" .modal-body",true,'#loader');               		       
	}); 
    
    
    $("[data-toggle='tooltip']").tooltip(); 
                
    //$(".controls :checkbox").not('.controls.checkbtn-false :checkbox').iButton();     
    

    //designFilefield();
    
    if($('.sidebar').height()>$('.body-content').height()){
        $('.body-content').css({'min-height':$('.sidebar').height()-20+'px'});    
    }
    


    $('li:last-child').addClass('last');              
    $("#catloglist li:last-child,.cart #catloglist li:last-child").addClass("last");
    $("#catloglist li:last-child,.cart #catloglist li:last-child").after('<div class="clear"></div>');
   
    $(".cart #catloglist .selectedgroup").parents().slideDown('fast');
    $("#catloglist .selectedgroup").parents('li').addClass('active_li');
    $("#catloglist .selectedgroup").parents('li').children('a').addClass('selectedtext');               
    $(".cart #catloglist li").click(function(){        
     if($(this).find('ul:first').length>0){            
        $(this).addClass("active_li");            
        $(this).find('ul:first').slideDown('fast');                
        $(this).nextAll().find('ul:first').slideUp('fast');                           
        $(this).prevAll().find('ul:first').slideUp('fast');
        $(this).nextAll().removeClass('active_li');
        $(this).prevAll().removeClass('active_li');
      }                                                                                                                           
    }); 
    
    
    $('.accordion-toggle').click(function(){
       $(this).find('i').toggleClass('icon-chevron-up'); 
    });   
});


function expandall(){
    $('#catloglist li .icon-plus-sign').each(function(){
        $(this).parent().find('ul').slideDown();
        $(this).toggleClass('icon-minus-sign');               
    });
}

function collapseall(){
    $('#catloglist li .icon-plus-sign').each(function(){
        $(this).parent().find('ul').slideUp();
        $(this).toggleClass('icon-minus-sign');                
    });
}

function SelectChildren(element) {
	if ($("#" + element).is(':checked')) {
		$("." + element).attr('checked', true);
	} else {
		$("." + element).attr('checked', false);
	}
}(function($) {
	$.fn.extend({
		searchFromList: function(options) {
			var defaults = {
				searchBox: '#searchlistbox',
				searchObj: '.searchme'
			};
			var options = $.extend(defaults, options);
			this.each(function() {
				var o = options;
				var obj = $(this);
				$(o.searchBox).keyup(function() {
					searchWord = $(this).val();
					if (searchWord.length >= 1) {
						$(o.searchObj, obj).each(function() {
							text = $(this).text();
							if (text.match(RegExp(searchWord, 'i'))) {
								$(this).parents('tr,li,.knw-block').css('display', '');
							} else {
								$(this).parents('tr,li,.knw-block').css('display', 'none');
							}
						});
					} else {
						$('tr,li,.knw-block', obj).css('display', '');
					}
				});
			});
		}
	});
})(jQuery);


function designFilefield(){
   $('input[type="file"]').each(function(){         
        $(this).replaceWith("<div id='mybutton'> <input type='file' id='myfile' name='"+$(this).attr('name')+"'> <span> Click to select file for upload</span></div>");                     
   });       
}

function makeLogin2(){
     document.onkeyup=function(ev) {
      if(ev.which==13){
        SubmitForm('#loginbut','login.php?action=clientlogin','#login_forms','.alert-login','true','#loader');
      } 
    }
}

function setNext(){
    $('#setpassword').focus();
}

function openLogin(){
     $('#login-dp .dropdown-menu').show();                  
}