/*-----language-dropdown-start-------*/

$(document).ready(function(){
    $(".usertrgr").click(function(){
        $(".language-dropdown").toggleClass('show-userdropdown')  
      });
      $('body').click(function(evt){    
        if($(evt.target).closest('.usertrgr,.tpuser-sec').length)
        return;
        $(".language-dropdown").removeClass("show-userdropdown");
      });
   });

/*-----language-dropdown-end-------*/

/*---------sticky-start-----------*/

$(document).ready(function() {
  function checkScroll() {
    var scrollTop = $(window).scrollTop();
    if (scrollTop > 50) {
      $('body').addClass('scrolled');
    } else {
      $('body').removeClass('scrolled');
    }
  }
  $(window).on('scroll', function() {
    checkScroll();
  });
  checkScroll();
});

/*---------sticky-end-----------*/

$(document).ready(function () {
    $(document).on('click','.hamburger a',function(e){
        e.preventDefault();
        $('.navbar-comm').toggleClass('sidebar-is-open is-clicked');
        $('.middle-panel').toggleClass('nav-sidebar-is-open is-clicked');
        if(!$('.navbar-comm').hasClass('sidebar-is-open'))
        {
            $('#sidebarnav .nav-submenu.collapse').removeClass('show');

        }

    });

    $(document).on('click','#sidebarnav .subarrow',function(){

        $('#sidebarnav li').removeClass('menu-collapse-active').find('a').removeClass('active');
        if($(this).attr('aria-expanded') == 'true')
        {
            $(this).addClass('active').parent().addClass('menu-collapse-active');
        }

    });

    $('.navbar-comm').mouseenter(function() {
        if(!$('.navbar-comm').hasClass('is-clicked'))
        {
            $('.navbar-comm').addClass('sidebar-is-open');
            $('.middle-panel').addClass('nav-sidebar-is-open');
        }
    }).mouseleave(function() {
        if(!$('.navbar-comm').hasClass('is-clicked'))
        {
            $('.navbar-comm').removeClass('sidebar-is-open');
            $('.middle-panel').removeClass('nav-sidebar-is-open');
            
            setTimeout(() => {
                
                if(!$(this).hasClass('sidebar-is-open'))
                {
                    $('#sidebarnav .nav-submenu.collapse').removeClass('show');

                }
            }, 300);
        }
    });
});


