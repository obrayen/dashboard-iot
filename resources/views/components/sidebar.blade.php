<aside class="sidebar">
    <!-- Logo -->
    <div class="sidebar-logo">
        <div class="sidebar-logo-img">DA</div>
        <span class="sidebar-logo-text">Dashboard Ali</span>
    </div>
    
    <!-- Navigation -->
    <nav>
        <ul class="nav-list">
            <li class="nav-item">
                <a href="/dashboard" class="nav-link" data-match="/dashboard">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect x="3" y="3" width="8" height="8" fill="currentColor" rx="2" />
                        <rect x="13" y="3" width="8" height="8" fill="currentColor" rx="2" opacity="0.9" />
                        <rect x="3" y="13" width="8" height="8" fill="currentColor" rx="2" opacity="0.7" />
                        <rect x="13" y="13" width="8" height="8" fill="currentColor" rx="2" opacity="0.5" />
                    </svg>
                    Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a href="/device" class="nav-link" data-match="/device">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M6 7h12v10H6z" fill="currentColor" opacity="0.95" />
                        <path d="M9 10h6v4H9z" fill="white" opacity="0.9" />
                    </svg>
                    Device
                </a>
            </li>
            <li class="nav-item">
                <a href="/sensor" class="nav-link" data-match="/sensor">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="12" cy="10" r="4" fill="currentColor" />
                        <path d="M4 20c2-3 6-4 8-4s6 1 8 4" fill="currentColor" opacity="0.9" />
                    </svg>
                    Sensor
                </a>
            </li>
        </ul>
    </nav>
    
    <div class="nav-login">
        <form action="/logout" method="POST" class="logout-form">
            @csrf
                <button type="submit" class="logout-btn">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M16 13v-2H8V8l-5 4 5 4v-3h8z" fill="currentColor" />
                </svg>
                Logout
            </button>
        </form>
    </div>
</aside>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        // 1. Ambil path URL saat ini (contoh: "/dashboard" atau "/device")
        const currentPath = window.location.pathname;
        
        // 2. Pilih semua link navigasi
        const navLinks = document.querySelectorAll('.nav-link');
        
        // 3. Loop dan cocokkan dengan atribut data-match
        navLinks.forEach(link => {
            const matchPath = link.getAttribute('data-match');
            
            // Jika URL cocok, tambahkan class 'active'
            if (matchPath && currentPath.startsWith(matchPath)) {
                link.classList.add('active');
            }
        });
    });
</script>