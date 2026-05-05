<header class="site-header">
    <nav class="nav-shell" aria-label="Primary navigation">
        <a class="brand" href="{{ route('home') }}">
            <span>MM</span>
            Mariki Msaki
        </a>
        <div class="nav-links">
            <a class="{{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif>Home</a>
            <a class="{{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}" @if(request()->routeIs('about')) aria-current="page" @endif>About</a>
            <a class="{{ request()->routeIs('projects') ? 'active' : '' }}" href="{{ route('projects') }}" @if(request()->routeIs('projects')) aria-current="page" @endif>Projects</a>
            <a class="{{ request()->routeIs('blog') ? 'active' : '' }}" href="{{ route('blog') }}" @if(request()->routeIs('blog')) aria-current="page" @endif>Blog</a>
            <a class="nav-cta {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}" @if(request()->routeIs('contact')) aria-current="page" @endif>Contact</a>
        </div>
    </nav>
</header>
