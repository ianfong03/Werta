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
            <div class="lang-switch">
                <a href="{{ route('lang.switch', 'en') }}" class="{{ app()->getLocale() === 'en' ? 'is-active' : '' }}">EN</a>
                <span>|</span>
                <a href="{{ route('lang.switch', 'ms') }}" class="{{ app()->getLocale() === 'ms' ? 'is-active' : '' }}">BM</a>
            </div>
            <div class="account-dropdown">
                <button class="btn-account">
                    <i class="bi bi-person-circle"></i> Account <i class="bi bi-chevron-down" style="font-size:0.7rem;"></i>
                </button>
                <div class="account-dropdown-menu">
                    <div class="account-dropdown-menu-inner">
                        @auth
                            <div style="padding: 0.75rem 1.2rem; border-bottom: 1px solid rgba(123,107,53,0.12);">
                                <p style="font-size:0.78rem; font-weight:700; color:var(--muted); margin:0 0 2px; text-transform:uppercase; letter-spacing:1px;">Signed in as</p>
                                <p style="font-size:0.9rem; font-weight:600; color:var(--dark); margin:0; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; max-width:160px;">{{ Auth::user()->name }}</p>
                            </div>
                            <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                                @csrf
                                <button type="submit" style="display:flex;align-items:center;gap:10px;padding:0.75rem 1.2rem;font-size:0.9rem;font-weight:600;color:var(--dark);background:none;border:none;width:100%;cursor:pointer;transition:background 0.15s;font-family:'Lato',sans-serif;">
                                    <i class="bi bi-box-arrow-right" style="font-size:1rem;color:var(--gold);"></i> Sign Out
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}"><i class="bi bi-box-arrow-in-right"></i> Sign In</a>
                            <hr class="divider">
                            <a href="{{ route('register') }}"><i class="bi bi-person-plus"></i> Register</a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>
