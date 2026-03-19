<!-- ======= NAVBAR ======= -->
<header class="navbar">
    <a class="navbar-logo" href="#">
        <div class="logo-icon"><i class="fa-solid fa-stethoscope"></i></div>
        <div class="logo-text">MediCare<small>Health Portal</small></div>
    </a>

    <button class="toggle-btn" id="toggleBtn" onclick="toggleSidebar()" title="Toggle Sidebar">
        <i class="fa-solid fa-bars"></i>
    </button>

    <div class="nav-divider"></div>

    <div class="search-box">
        <i class="fa-solid fa-magnifying-glass" style="color:var(--gray-text); font-size:12px;"></i>
        <input type="text" placeholder="Search patients, doctors..." />
        <button class="search-btn"><i class="fa-solid fa-magnifying-glass"></i></button>
    </div>

    <div class="navbar-right">
        <button class="icon-btn" title="Messages">
            <i class="fa-regular fa-comment-dots"></i>
            <span class="notif-dot"></span>
        </button>

        <button class="icon-btn" id="notifBtn" title="Notifications" onclick="toggleNotif(event)">
            <i class="fa-regular fa-bell"></i>
            <span class="notif-count">3</span>
        </button>

        <div class="nav-divider"></div>

        <div class="user-chip">
            <div class="user-avatar">DR</div>
            <div class="user-info">
                <div class="name">Dr. Rania</div>
                <div class="role">Admin</div>
            </div>
            <i class="fa-solid fa-chevron-down" style="font-size:9px; color:var(--gray-text); margin-left:2px;"></i>
        </div>
    </div>
</header>