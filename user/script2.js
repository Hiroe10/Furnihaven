jQuery(document).ready(function(){


    
    
    //reveal

    // var windowHeight = jQuery(window).height();
    // var windowsScrollPosTop = jQuery(window).scrollTop();
    // var windowScrollPosBottom = windowHeight + windowsScrollPosTop;

    // var navOffset = jQuery(".nav-menu").offset().top;

    // jQuery(".nav-menu").wrap('<div class="nav-placeholder"></div>');
    // jQuery(".nav-placeholder").height(jQuery(".nav-menu").outerHeight());
    
    

   
    jQuery(".myAcc-icon").click(function(){
        // jQuery(".popup").toggleClass("show").css('display','');
        jQuery(".popup").toggleClass("show").css('display', ''); 
        
    });
    
    
    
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


   
    
if ($(window).width() <= 768) {
    jQuery(".btnSearch").click(function(){
       
        jQuery("#form").slideToggle(400, function(){
            jQuery(this).toggleClass("form-toggle");
            
        });

        
           
        


    });
 }
 
 
});



function colorchange(){
            

   

    document.getElementById("furniture").style.color = "white";

    
}