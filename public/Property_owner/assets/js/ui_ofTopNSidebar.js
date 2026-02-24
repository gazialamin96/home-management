// public/property_owner/assets/js/ui.js
// Clean & Stable Argon-like sidebar interactions

(function(){
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {

    const body = document.body;
    const sidebar = document.getElementById('poSidebar');
    const overlay = document.getElementById('poOverlay');
    const toggleSide = document.getElementById('poSidebarToggle');
    const toggleTop  = document.getElementById('poSidebarToggleTop');
    const navScrollEl = sidebar ? sidebar.querySelector('.ad-nav') : null;

    if (!sidebar) return;

    const MOBILE_BP = 992;
    const isMobile = () => window.innerWidth < MOBILE_BP;
    const isCollapsedDesktop = () =>
      !isMobile() && body.classList.contains('po-sidebar-collapsed');

    /* =====================================================
       MOBILE OPEN / CLOSE
    ====================================================== */

    function openMobile(){
      body.classList.add('po-sidebar-open');
      if (overlay) overlay.hidden = false;
      if (toggleSide) toggleSide.setAttribute('aria-expanded','true');
    }

    function closeMobile(){
      body.classList.remove('po-sidebar-open');
      if (overlay) overlay.hidden = true;
      if (toggleSide) toggleSide.setAttribute('aria-expanded','false');
    }

    function toggleMobile(){
      body.classList.contains('po-sidebar-open')
        ? closeMobile()
        : openMobile();
    }

    /* =====================================================
       DESKTOP COLLAPSE
    ====================================================== */

    function toggleDesktopCollapse(){
      const collapsed = body.classList.toggle('po-sidebar-collapsed');

      if (toggleSide) {
        toggleSide.setAttribute('aria-expanded', String(!collapsed));
      }

      try {
        localStorage.setItem('adSidebarCollapsed', collapsed ? '1' : '0');
      } catch (e) {}
    }

    function attachToggle(btn){
      if (!btn) return;
      btn.addEventListener('click', function(){
        isMobile() ? toggleMobile() : toggleDesktopCollapse();
      });
    }

    attachToggle(toggleSide);
    attachToggle(toggleTop);

    if (overlay) {
      overlay.addEventListener('click', function(){
        if (isMobile()) closeMobile();
      });
    }

    /* =====================================================
       SUBMENU (ACCORDION MODE)
    ====================================================== */

    const submenuToggles = sidebar.querySelectorAll('.ad-submenu__toggle');

    function setSubmenuOpen(toggleEl, open){
      const li = toggleEl.closest('.has-submenu');
      if (!li) return;

      li.classList.toggle('is-open', open);
      toggleEl.setAttribute('aria-expanded', String(open));
    }

    submenuToggles.forEach(function(btn){

      btn.addEventListener('click', function(e){

        e.preventDefault();

        const li = btn.closest('.has-submenu');
        const isOpen = li.classList.contains('is-open');

        /* COLLAPSED DESKTOP → FLYOUT MODE */
        if (isCollapsedDesktop()) {

          if (li.classList.contains('is-flyout-open')) {
            li.classList.remove('is-flyout-open');
          } else {
            sidebar.querySelectorAll('.has-submenu')
              .forEach(el => el.classList.remove('is-flyout-open'));
            li.classList.add('is-flyout-open');
          }

          return;
        }

        /* NORMAL ACCORDION MODE */
        if (isOpen) {

          // Close current
          setSubmenuOpen(btn, false);

        } else {

          // Close others
          sidebar.querySelectorAll('.has-submenu').forEach(function(item){
            item.classList.remove('is-open');
            const t = item.querySelector('.ad-submenu__toggle');
            if (t) t.setAttribute('aria-expanded','false');
          });

          // Open clicked
          setSubmenuOpen(btn, true);
        }

      });

    });

    /* =====================================================
       FLYOUT POSITIONING (Collapsed Mode)
    ====================================================== */

    const submenuParents = sidebar.querySelectorAll('.has-submenu');

    function positionFlyout(li, submenu){
      if (!submenu || !navScrollEl) return;

      const navRect = navScrollEl.getBoundingClientRect();
      const liRect  = li.getBoundingClientRect();

      let top = (liRect.top - navRect.top) + navScrollEl.scrollTop;
      submenu.style.top = `${top}px`;
    }

    submenuParents.forEach(function(li){

      const submenu = li.querySelector('.ad-submenu');
      if (!submenu) return;

      li.addEventListener('mouseenter', function(){
        if (isCollapsedDesktop()) {
          li.classList.add('is-flyout-open');
          positionFlyout(li, submenu);
        }
      });

    });

    /* =====================================================
       WINDOW RESIZE
    ====================================================== */

    window.addEventListener('resize', function(){
      if (!isMobile()) closeMobile();
      submenuParents.forEach(li =>
        li.classList.remove('is-flyout-open')
      );
    });

    /* =====================================================
       RESTORE COLLAPSE STATE
    ====================================================== */

    try {
      if (!isMobile() &&
          localStorage.getItem('adSidebarCollapsed') === '1') {
        body.classList.add('po-sidebar-collapsed');
        if (toggleSide) toggleSide.setAttribute('aria-expanded','false');
      }
    } catch (e) {}

  });

})();