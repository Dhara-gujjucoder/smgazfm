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


/*--------left-sidebar-panel-mobile-show hide-start-----------*/

// $(document).ready(function () {
//     $(document).on('click','#sidebarnav .subarrow',function(){
//         $('#sidebarnav li').removeClass('menu-collapse-active').find('a').removeClass('active');
//         if($(this).attr('aria-expanded') == 'true')
//         {
//             $(this).addClass('active').parent().addClass('menu-collapse-active');
//         }
//     });
// });

/*--------left-sidebar-panel-mobile-show hide-end-----------*/

/*-------left-panel-bottom-user-profile-logout-start-------*/

$(document).ready(function() {
  $(".userinfo-dots a").click(function() {
    $('.userprofile-logout').slideToggle(300);
  });
  $('body').click(function(evt){    
    if($(evt.target).closest('.userinfo-dots a, .userprofile-logout').length)
    return;
    $('.userprofile-logout').slideUp(300);
  });
});

/*-------left-panel-bottom-user-profile-logout-end-------*/


/* ------notifaction-dropdown-header-start----  */

$(document).ready(function() {
  $(".h-notification a").click(function() {
      $('.notification-box').slideToggle(300);
  });
  $('body').click(function(evt) {
      if ($(evt.target).closest('.h-notification a, .notification-box').length)
          return;
      $('.notification-box').slideUp(300);
  });
});

/* ------notifaction-dropdown-header-end----  */


/* ------header-profile-dropdown-start----  */

$(document).ready(function() {
  $(".header-pro-photo a").click(function() {
      $('.header-pro-log').slideToggle(300);
  });
  $('body').click(function(evt) {
      if ($(evt.target).closest('.header-pro-photo a, .header-pro-log').length)
          return;
      $('.header-pro-log').slideUp(300);
  });
});

/* ------header-profile-dropdown-start----  */



// $(".report-selectbox").click(function(){
//   $(".select2-container--default").addClass("select-box-border");

// });


/* ==========================================================================
   Collapsible sidebar — icon rail + hover flyout submenus.
   Styles live at the end of css/new-common.css (Collapsible sidebar section).
   The <html class="sidebar-compact"> class is applied before first paint by
   the inline script in each layout's <head>; this only toggles and animates it.
   ========================================================================== */
(function () {
    'use strict';

    var STORAGE_KEY = 'asarcoSidebarCompact';
    var ROW = ':scope > a, :scope > button.subarrow';

    /* grace period so a flyout survives the pointer crossing a hairline gap */
    var CLOSE_DELAY = 180;

    function isDesktop() {
        return window.matchMedia('(min-width: 1200px)').matches;
    }

    function isCompact() {
        return document.documentElement.classList.contains('sidebar-compact');
    }

    document.addEventListener('DOMContentLoaded', function () {

        var toggle = document.querySelector('.sidebar-collapse-toggle');
        var rail = document.querySelector('.staff-leftbar-panel .sidebar-scroll');
        var items = document.querySelectorAll('#sidebarnav > li, .ft-bot-navbar > ul > li');
        var closeTimer = null;

        if (!items.length) {
            return;
        }

        /* mark parents so CSS can square off the label pill against its panel */
        Array.prototype.forEach.call(items, function (li) {
            if (li.querySelector(':scope > .nav-submenu')) {
                li.classList.add('has-submenu');
            }
        });

        function syncToggle() {
            if (toggle) {
                toggle.setAttribute('aria-expanded', isCompact() ? 'false' : 'true');
            }
        }
        syncToggle();

        /* ---------------- collapse / expand ---------------- */
        if (toggle) {
            toggle.addEventListener('click', function () {
                document.documentElement.classList.toggle('sidebar-compact');
                clearHover();
                syncToggle();
                try {
                    localStorage.setItem(STORAGE_KEY, isCompact() ? '1' : '0');
                } catch (e) {}
            });
        }

        /* ---------------- hover flyout ---------------- */
        function clearHover() {
            window.clearTimeout(closeTimer);
            Array.prototype.forEach.call(items, function (li) {
                li.classList.remove('hover-open');
            });
        }

        function place(li) {
            var row = li.querySelector(ROW);
            if (!row) {
                return;
            }

            var rect = row.getBoundingClientRect();
            li.style.setProperty('--fly-top', rect.top + 'px');
            li.style.setProperty('--fly-h', rect.height + 'px');
            li.style.setProperty('--fly-sub-top', (rect.top + rect.height) + 'px');

            var sub = li.querySelector(':scope > .nav-submenu');
            if (!sub) {
                return;
            }

            /* a long submenu must not run off the bottom of the viewport */
            requestAnimationFrame(function () {
                var top = rect.top + rect.height;
                var overflow = (top + sub.getBoundingClientRect().height) - (window.innerHeight - 12);
                if (overflow > 0) {
                    li.style.setProperty('--fly-sub-top', Math.max(12, top - overflow) + 'px');
                }
            });
        }

        Array.prototype.forEach.call(items, function (li) {
            li.addEventListener('mouseenter', function () {
                if (!isDesktop() || !isCompact()) {
                    return;
                }
                clearHover();
                place(li);
                li.classList.add('hover-open');
            });

            /* the pill and panel are children of this <li>, so moving onto them
               does not fire mouseleave — this only runs when the pointer really
               has left the whole flyout */
            li.addEventListener('mouseleave', function () {
                window.clearTimeout(closeTimer);
                closeTimer = window.setTimeout(function () {
                    li.classList.remove('hover-open');
                }, CLOSE_DELAY);
            });
        });

        /* keep an open flyout glued to its icon while the rail scrolls */
        if (rail) {
            rail.addEventListener('scroll', function () {
                var open = document.querySelector('#sidebarnav > li.hover-open, .ft-bot-navbar > ul > li.hover-open');
                if (open) {
                    place(open);
                }
            });
        }

        /* Bootstrap's collapse would otherwise expand a submenu inside the rail */
        document.querySelectorAll('#sidebarnav > li > .subarrow').forEach(function (row) {
            row.addEventListener('click', function (event) {
                if (isDesktop() && isCompact()) {
                    event.preventDefault();
                    event.stopPropagation();
                }
            }, true);
        });

        window.addEventListener('resize', clearHover);
    });
})();



