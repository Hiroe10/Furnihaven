jQuery(document).ready(function(){


    jQuery(".nav-menu").addClass("fixed");
    jQuery(".menu-trigger").click(function(){
        jQuery(this).toggleClass("change");
        jQuery(".nav-menu").slideToggle(400, function(){
            
            jQuery(this).toggleClass("nav-expanded").css('display', '')
           
        });
        jQuery("#form").css('display','none')
        
            
        
    });

    jQuery(".myAcc-icon").click(function(){
        // jQuery(".popup").toggleClass("show").css('display','');
        jQuery(".popup").toggleClass("show").css('display', ''); 
        
    });
    
    
    //reveal

    // var windowHeight = jQuery(window).height();
    // var windowsScrollPosTop = jQuery(window).scrollTop();
    // var windowScrollPosBottom = windowHeight + windowsScrollPosTop;

    // var navOffset = jQuery(".nav-menu").offset().top;

    // jQuery(".nav-menu").wrap('<div class="nav-placeholder"></div>');
    // jQuery(".nav-placeholder").height(jQuery(".nav-menu").outerHeight());
    
    

   

    
    
    // jQuery(window).scroll(function(){
    //     var scrollPos = jQuery(window).scrollTop();
    //     var temp = scrollPos;
    //     if (scrollPos >= navOffset) {
    //         // jQuery(".nav-menu").addClass("fixed");
    //         jQuery(".nav-menu").css('display','none');

    //     }
       
    //      else {
    //         // jQuery(".nav-menu").removeClass("fixed");
    //         jQuery(".nav-menu").css('display','flex');
           
    //     }
    //     windowHeight = jQuery(window).height();
    //     windowsScrollPosTop = jQuery(window).scrollTop();
    //     windowScrollPosBottom = windowHeight + windowsScrollPosTop;
    // });

    // Store the last scroll position
var lastScrollTop = 0;
var navOffset = jQuery(".nav-menu").offset().top;

// Wrap the nav-menu and set placeholder height
jQuery(".nav-menu").wrap('<div class="nav-placeholder"></div>');
jQuery(".nav-placeholder").height(jQuery(".nav-menu").outerHeight());



   
    
if ($(window).width() <= 768) {
    jQuery(".btnSearch").click(function(){
        jQuery(".menu-trigger").removeClass("change");
        jQuery("#form").slideToggle(400, function(){
            jQuery(this).toggleClass("form-toggle");
            
        });

        
            jQuery(".nav-menu").removeClass("nav-expanded").css('display', '')
        


    });
 }
 else{
    jQuery(window).scroll(function () {
        var scrollPos = jQuery(window).scrollTop();
    
        if (scrollPos > lastScrollTop && scrollPos >= navOffset) {
            // Scrolling down
            jQuery(".nav-menu").css('display', 'none');
        } else {
            // Scrolling up
            jQuery(".nav-menu").css('display', 'flex');
        }
    
        // Update last scroll position
        lastScrollTop = scrollPos;
    });
 }
 
});



function colorchange(){
            

   

    document.getElementById("furniture").style.color = "white";

    
}