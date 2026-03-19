<!-- Overlay -->
<div class="overlay" id="overlay" onclick="closeSidebar()"></div>
<!-- ======= LAYOUT (below navbar) ======= -->

<!-- SIDEBAR -->
<aside class="sidebar" id="sidebar">

    <!-- Search — visible only on mobile/responsive -->
    <div class="sidebar-search">
        <div class="sidebar-search-inner">
            <i class="fa-solid fa-magnifying-glass" style="color:rgba(255,255,255,0.45); font-size:12px;"></i>
            <input type="text" placeholder="Search patients, doctors..." />
            <button class="sidebar-search-btn"><i class="fa-solid fa-magnifying-glass"></i></button>
        </div>
    </div>

    <nav class="sidebar-nav">

        <div class="nav-label">Main Menu</div>

        <div class="nav-item">
            <button class="nav-btn active open" onclick="toggleMenu(this, 'menu-dashboard')">
                <span class="n-icon"><i class="fa-solid fa-chart-pie"></i></span>
                Dashboard
                <i class="fa-solid fa-chevron-right n-arrow"></i>
            </button>
            <div class="sub-menu open" id="menu-dashboard">
                <button class="sub-opt">Overview</button>
                <button class="sub-opt">staff</button>
                <button class="sub-opt">Reports</button>
            </div>
        </div>

        <div class="nav-item">
            <button class="nav-btn" onclick="toggleMenu(this, 'menu-doctors')">
                <span class="n-icon"><i class="fa-solid fa-user-doctor"></i></span>
                Doctors
                <i class="fa-solid fa-chevron-right n-arrow"></i>
            </button>
            <div class="sub-menu" id="menu-doctors">
                <button class="sub-opt">All Doctors</button>
                <button class="sub-opt">Schedules</button>
                <button class="sub-opt">Specialties</button>
            </div>
        </div>

        <div class="nav-item">
            <button class="nav-btn" onclick="toggleMenu(this, 'menu-patients')">
                <span class="n-icon"><i class="fa-solid fa-hospital-user"></i></span>
                Patients
                <span class="n-badge">24</span>
            </button>
            <div class="sub-menu" id="menu-patients">
                <button class="sub-opt">All Patients</button>
                <button class="sub-opt">Register Patient</button>
                <button class="sub-opt">Medical Records</button>
                <button class="sub-opt">Appointments</button>
            </div>
        </div>

        <div class="nav-item">
            <button class="nav-btn" onclick="toggleMenu(this, 'menu-favs')">
                <span class="n-icon"><i class="fa-solid fa-heart"></i></span>
                Favorites
                <i class="fa-solid fa-chevron-right n-arrow"></i>
            </button>
            <div class="sub-menu" id="menu-favs">
                <button class="sub-opt">Saved Patients</button>
                <button class="sub-opt">Saved Reports</button>
                <button class="sub-opt">Quick Access</button>
            </div>
        </div>

        <div class="nav-label">System</div>

        <div class="nav-item">
            <button class="nav-btn" onclick="toggleMenu(this, 'menu-settings')">
                <span class="n-icon"><i class="fa-solid fa-gear"></i></span>
                Settings
                <i class="fa-solid fa-chevron-right n-arrow"></i>
            </button>
            <div class="sub-menu" id="menu-settings">
                <button class="sub-opt">Profile</button>
                <button class="sub-opt">Notifications</button>
                <button class="sub-opt">Security</button>
            </div>
        </div>

    </nav>

    <div class="sidebar-bottom">
        <button class="logout-btn">
            <span class="n-icon"><i class="fa-solid fa-right-from-bracket"></i></span>
            Logout
        </button>
    </div>
</aside>