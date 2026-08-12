<nav class="navbar navbar-header navbar-header-transparent navbar-expand-lg border-bottom">
    <div class="container-fluid">
        <!-- Live Clock Display -->
        <div class="d-none d-lg-flex flex-column justify-content-center me-4 mt-1">
            <div class="text-muted fw-bold mb-1" style="font-size: 0.85rem;">
                <i class="fas fa-calendar-alt me-1"></i><span id="liveDateDisplay"></span>
            </div>
            <div class="text-primary fw-bolder" style="font-size: 1.6rem; line-height: 1; margin-top: -3px;">
                <i class="far fa-clock me-1" style="font-size: 1.2rem;"></i><span id="liveTimeDisplay"></span>
            </div>
        </div>

        <ul class="navbar-nav topbar-nav ms-md-auto align-items-center">
            <li class="nav-item topbar-user dropdown hidden-caret">
                <a class="dropdown-toggle profile-pic" data-bs-toggle="dropdown" href="#" aria-expanded="false">
                    <div class="avatar-sm">
                        <img src="assets/img/profile.jpg" alt="..." class="avatar-img rounded-circle" />
                    </div>
                    <span class="profile-username">
                        <span class="op-7">Halo,</span>
                        <span class="fw-bold"><?= htmlspecialchars($_SESSION['user_name'] ?? 'User') ?></span>
                    </span>
                </a>
                <ul class="dropdown-menu dropdown-user animated fadeIn">
                    <div class="dropdown-user-scroll scrollbar-outer">
                        <li>
                            <div class="user-box">
                                <div class="avatar-sm">
                                    <img src="assets/img/profile.jpg" alt="image profile" class="avatar-img rounded-circle" />
                                </div>
                                <div class="u-text">
                                    <h4><?= htmlspecialchars($_SESSION['user_name'] ?? 'User') ?></h4>
                                    <p class="text-muted"><?= htmlspecialchars($_SESSION['user_username'] ?? '') ?> (<?= htmlspecialchars($_SESSION['user_role'] ?? 'user') ?>)</p>
                                </div>
                            </div>
                        </li>
                        <li>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item text-danger" href="javascript:void(0)" id="logoutBtn">
                                <i class="fas fa-sign-out-alt me-2"></i> Logout
                            </a>
                        </li>
                    </div>
                </ul>
            </li>
        </ul>
    </div>
</nav>

<script>
    function updateClockDisplay() {
        const now = new Date();
        const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        
        const dayName = days[now.getDay()];
        const day = String(now.getDate()).padStart(2, '0');
        const monthName = months[now.getMonth()];
        const year = now.getFullYear();
        
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        const seconds = String(now.getSeconds()).padStart(2, '0');
        
        const dateElem = document.getElementById('liveDateDisplay');
        const timeElem = document.getElementById('liveTimeDisplay');
        
        if(dateElem) {
            dateElem.textContent = `${dayName}, ${day} ${monthName} ${year}`;
        }
        if(timeElem) {
            timeElem.textContent = `${hours}:${minutes}:${seconds}`;
        }
    }
    
    updateClockDisplay();
    setInterval(updateClockDisplay, 1000);
</script>
