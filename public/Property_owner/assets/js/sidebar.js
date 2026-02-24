// Argon-like sidebar/topbar interactions for FA v5
(function(){
  'use strict';

  const body = document.body;
  const sidebar = document.getElementById('poSidebar');
  const overlay = document.getElementById('poOverlay');
  const toggleSide = document.getElementById('poSidebarToggle');
  const toggleTop = document.getElementById('poSidebarToggleTop');
  const navScrollEl = sidebar ? sidebar.querySelector('.ad-nav') : null;

  const MOBILE_BP = 992;

  function isMobile(){ return window.innerWidth < MOBILE_BP; }
  function isCollapsedDesktop(){ return !isMobile() && body.classList.contains('po-sidebar-collapsed'); }

  function openMobile(){
    body.classList.add('po-sidebar-open');
    if(overlay){ overlay.hidden = false; overlay.setAttribute('aria-hidden','false'); }
    if(toggleSide) toggleSide.setAttribute('aria-expanded','true');
  }
  function closeMobile(){
    body.classList.remove('po-sidebar-open');
    if(overlay){
      overlay.setAttribute('aria-hidden','true');
      setTimeout(()=>{ overlay.hidden = true; }, 220);
    }
    if(toggleSide) toggleSide.setAttribute('aria-expanded','false');
  }
  function toggleMobile(){
    if(body.classList.contains('po-sidebar-open')) closeMobile(); else openMobile();
  }

  function toggleDesktopCollapse(){
    const collapsed = body.classList.toggle('po-sidebar-collapsed');
    if(toggleSide) toggleSide.setAttribute('aria-expanded', String(!collapsed));
    try{ localStorage.setItem('adSidebarCollapsed', collapsed ? '1' : '0'); }catch(e){}
  }

  function attachToggle(btn){
    if(!btn) return;
    btn.addEventListener('click', ()=>{ isMobile() ? toggleMobile() : toggleDesktopCollapse(); });
  }
  attachToggle(toggleSide);
  attachToggle(toggleTop);

  // Overlay click closes on mobile
  if(overlay){
    overlay.addEventListener('click', ()=>{ if(isMobile()) closeMobile(); });
  }

  // ESC closes mobile
  document.addEventListener('keydown', (e)=>{
    if(e.key === 'Escape' && isMobile() && body.classList.contains('po-sidebar-open')){
      closeMobile(); toggleSide && toggleSide.focus();
    }
  });

  // Accordion submenu (expanded desktop & mobile)
  const submenuToggles = sidebar ? sidebar.querySelectorAll('.ad-submenu__toggle') : [];
  function setSubmenuOpen(toggleEl, open){
    const li = toggleEl.closest('.has-submenu');
    const submenu = li ? li.querySelector('.ad-submenu') : null;
    if(!li || !submenu) return;
    li.classList.toggle('is-open', open);
    toggleEl.setAttribute('aria-expanded', String(open));
  }
  submenuToggles.forEach((btn)=>{
    btn.addEventListener('click', (e)=>{
      if(!isCollapsedDesktop()){
        e.preventDefault();
        const isOpen = btn.getAttribute('aria-expanded') === 'true';
        setSubmenuOpen(btn, !isOpen);
      }
    });
    btn.addEventListener('keydown', (e)=>{
      if(isCollapsedDesktop()) return;
      if(e.key === 'ArrowRight'){ setSubmenuOpen(btn, true); }
      if(e.key === 'ArrowLeft' || e.key === 'Escape'){ setSubmenuOpen(btn, false); }
    });
  });

  // Collapsed desktop: fly-out submenu
  const submenuParents = sidebar ? sidebar.querySelectorAll('.has-submenu') : [];

  function positionFlyout(li, submenu){
    if(!sidebar || !submenu || !navScrollEl) return;

    const navRect = navScrollEl.getBoundingClientRect();
    const liRect  = li.getBoundingClientRect();
    let top = (liRect.top - navRect.top) + navScrollEl.scrollTop;

    const viewportH = window.innerHeight;
    const submenuH  = submenu.offsetHeight || 0;
    const maxTop = Math.max(0, navScrollEl.scrollTop + (viewportH - 16) - submenuH);
    if(top > maxTop) top = maxTop;
    if(top < navScrollEl.scrollTop + 8) top = navScrollEl.scrollTop + 8;

    submenu.style.top = `${top}px`;
  }

  function openFlyout(li){
    const submenu = li.querySelector('.ad-submenu');
    if(!submenu) return;
    li.classList.add('is-flyout-open');
    requestAnimationFrame(()=> positionFlyout(li, submenu));
  }
  function closeFlyout(li){ li.classList.remove('is-flyout-open'); }

  submenuParents.forEach((li)=>{
    const toggle = li.querySelector('.ad-submenu__toggle');
    const submenu = li.querySelector('.ad-submenu');
    if(!toggle || !submenu) return;

    li.addEventListener('mouseenter', ()=>{ if(isCollapsedDesktop()) openFlyout(li); });
    li.addEventListener('mouseleave', ()=>{ if(isCollapsedDesktop()) closeFlyout(li); });

    toggle.addEventListener('focus', ()=>{ if(isCollapsedDesktop()) openFlyout(li); });
    submenu.addEventListener('focusin', ()=>{ if(isCollapsedDesktop()) openFlyout(li); });
    li.addEventListener('focusout', (e)=>{
      if(!isCollapsedDesktop()) return;
      const rel = e.relatedTarget;
      if(!li.contains(rel)) closeFlyout(li);
    });

    toggle.addEventListener('click', (e)=>{
      if(isCollapsedDesktop()){
        e.preventDefault();
        if(li.classList.contains('is-flyout-open')) closeFlyout(li);
        else{
          submenuParents.forEach((sib)=>{ if(sib !== li) sib.classList.remove('is-flyout-open'); });
          openFlyout(li);
        }
      }
    });

    toggle.addEventListener('keydown', (e)=>{
      if(!isCollapsedDesktop()) return;
      if(e.key === 'ArrowRight') openFlyout(li);
      if(e.key === 'ArrowLeft' || e.key === 'Escape'){ closeFlyout(li); toggle.focus(); }
    });
  });

  // Keep flyout aligned while scrolling the sidebar pane
  if(navScrollEl){
    navScrollEl.addEventListener('scroll', ()=>{
      if(!isCollapsedDesktop()) return;
      submenuParents.forEach((li)=>{
        if(li.classList.contains('is-flyout-open')){
          const sm = li.querySelector('.ad-submenu');
          positionFlyout(li, sm);
        }
      });
    }, { passive:true });
  }

  // Window resize: ensure overlay closed and flyouts reset
  window.addEventListener('resize', ()=>{
    if(!isMobile()) closeMobile();
    if(!isCollapsedDesktop()){
      submenuParents.forEach((li)=> li.classList.remove('is-flyout-open'));
    }
  });

  // Init: restore collapsed preference and auto-expand if active inside submenu
  document.addEventListener('DOMContentLoaded', ()=>{
    try{
      if(!isMobile() && localStorage.getItem('adSidebarCollapsed') === '1'){
        body.classList.add('po-sidebar-collapsed');
        toggleSide && toggleSide.setAttribute('aria-expanded','false');
      }
    }catch(e){}

    const activeInSub = sidebar && sidebar.querySelector('.ad-submenu__link.is-active');
    if(activeInSub){
      const parentToggle = activeInSub.closest('.has-submenu')?.querySelector('.ad-submenu__toggle');
      if(parentToggle) setSubmenuOpen(parentToggle, true);
    }
  });
})();