<nav class="site-navbar">
    <div class="navbar-inner">
        <a href="/" class="navbar-brand-wrap">
            <img src="{{ asset('images/Werta_Logo.png') }}" alt="Werta Logo" style="height: 90px; width: auto;">
            <span class="brand-title">
                <span class="brand-w">W</span><span class="brand-rest">ERTA</span>
            </span>
        </a>

        <ul class="nav-links">
            <li><a href="#">Home</a></li>
            <li><a href="#">Counselors</a></li>
            <li><a href="{{ url('/assessment') }}">Assessments</a></li>
            <li><a href="#">Articles</a></li>
            <li><a href="#">Guidance Center</a></li>
            <li><a href="#">About</a></li>
        </ul>

        <div class="nav-actions">
            <div class="account-dropdown">
                <button class="btn-account">
                    <i class="bi bi-person-circle"></i> Account <i class="bi bi-chevron-down" style="font-size:0.7rem;"></i>
                </button>
                <div class="account-dropdown-menu">
                    <div class="account-dropdown-menu-inner">
                        <a href="#"><i class="bi bi-box-arrow-in-right"></i> Sign In</a>
                        <hr class="divider">
                        <a href="#"><i class="bi bi-person-plus"></i> Register</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>
