<div class="max-lg:collapse bg-base-200 shadow-sm w-full rounded-md">
  <input id="navbar-1-toggle" class="peer hidden" type="checkbox" />
  <label for="navbar-1-toggle" class="fixed inset-0 hidden max-lg:peer-checked:block"></label>
  <div class="collapse-title navbar">
    <div class="navbar-start">
      <label for="navbar-1-toggle" class="btn btn-ghost lg:hidden">
        <svg aria-label="Menu" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h8m-8 6h16" /></svg>
      </label>
      <a href="{{ route('home') }}" class="btn btn-ghost text-xl">Blog</a>
    </div>
    <div class="navbar-center hidden lg:flex">
      <ul class="menu menu-horizontal px-1">
        <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'menu-active' : '' }}">Avaleht</a></li>
        <li><a href="{{ route('buttons') }}" class="{{ request()->routeIs('buttons') ? 'menu-active' : '' }}">Buttons</a></li>
        @auth
        <li>
          <details>
            <summary class="{{ request()->routeIs('admin.posts.*') ? 'menu-active' : '' }}">Haldus</summary>
            <ul class="p-2 bg-base-100 w-40 z-1">
              <li><a href="{{ route('admin.posts.index') }}" class="{{ request()->routeIs('admin.posts.index') ? 'menu-active' : '' }}">Postitused</a></li>
              <li><a href="{{ route('admin.posts.create') }}" class="{{ request()->routeIs('admin.posts.create') ? 'menu-active' : '' }}">Uus postitus</a></li>
            </ul>
          </details>
        </li>
        <li><a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'menu-active' : '' }}">Dashboard</a></li>
        <li><a href="{{ route('profile.edit') }}" class="{{ request()->routeIs('profile.*') ? 'menu-active' : '' }}">Profiil</a></li>
        <li>
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-ghost">Logi välja</button>
          </form>
        </li>
        @endauth
        @guest
        <li><a href="{{ route('login') }}" class="{{ request()->routeIs('login') ? 'menu-active' : '' }}">Logi sisse</a></li>
        <li><a href="{{ route('register') }}" class="{{ request()->routeIs('register') ? 'menu-active' : '' }}">Registreeru</a></li>
        @endguest
      </ul>
    </div>
  </div>

  <div class="collapse-content lg:hidden z-1">
    <ul class="menu">
      <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'menu-active' : '' }}">Avaleht</a></li>
      <li><a href="{{ route('buttons') }}" class="{{ request()->routeIs('buttons') ? 'menu-active' : '' }}">Buttons</a></li>
      @auth
      <li>
        <details>
          <summary class="{{ request()->routeIs('admin.posts.*') ? 'menu-active' : '' }}">Haldus</summary>
        <ul>
            <li><a href="{{ route('admin.posts.index') }}" class="{{ request()->routeIs('admin.posts.index') ? 'menu-active' : '' }}">Postitused</a></li>
            <li><a href="{{ route('admin.posts.create') }}" class="{{ request()->routeIs('admin.posts.create') ? 'menu-active' : '' }}">Uus postitus</a></li>
        </ul>
        </details>
      </li>
      <li><a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'menu-active' : '' }}">Dashboard</a></li>
      <li><a href="{{ route('profile.edit') }}" class="{{ request()->routeIs('profile.*') ? 'menu-active' : '' }}">Profiil</a></li>
      <li>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="btn btn-ghost">Logi välja</button>
        </form>
      </li>
      @endauth
      @guest
      <li><a href="{{ route('login') }}" class="{{ request()->routeIs('login') ? 'menu-active' : '' }}">Logi sisse</a></li>
      <li><a href="{{ route('register') }}" class="{{ request()->routeIs('register') ? 'menu-active' : '' }}">Registreeru</a></li>
      @endguest
    </ul>
  </div>
</div>
