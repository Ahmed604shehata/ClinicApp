  let sidebarOpen = true;

  function toggleSidebar() {
    sidebarOpen = !sidebarOpen;
    if (sidebarOpen) openSidebar(); else closeSidebar();
  }

  function openSidebar() {
    sidebarOpen = true;
    document.getElementById('sidebar').classList.remove('closed');
    document.getElementById('mainWrap').classList.remove('expanded');
    if (window.innerWidth <= 800) document.getElementById('overlay').classList.add('show');
  }

  function closeSidebar() {
    sidebarOpen = false;
    document.getElementById('sidebar').classList.add('closed');
    document.getElementById('mainWrap').classList.add('expanded');
    document.getElementById('overlay').classList.remove('show');
  }

  function toggleMenu(btn, menuId) {
    const menu = document.getElementById(menuId);
    const isOpen = menu.classList.contains('open');

    document.querySelectorAll('.nav-btn').forEach(b => b.classList.remove('active', 'open'));
    document.querySelectorAll('.sub-menu').forEach(m => m.classList.remove('open'));

    btn.classList.add('active');
    if (!isOpen) {
      btn.classList.add('open');
      menu.classList.add('open');
    }
  }

  function toggleNotif(e) {
    e.stopPropagation();
    document.getElementById('notifPanel').classList.toggle('show');
  }

  document.addEventListener('click', function(e) {
    const panel = document.getElementById('notifPanel');
    const btn = document.getElementById('notifBtn');
    if (panel.classList.contains('show') && !panel.contains(e.target) && !btn.contains(e.target)) {
      panel.classList.remove('show');
    }
  });

  // Auto-close on small screens
  if (window.innerWidth <= 800) closeSidebar();