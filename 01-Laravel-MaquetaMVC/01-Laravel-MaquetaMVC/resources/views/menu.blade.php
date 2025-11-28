<div class="menu-note">
  Este es el menú, contemple 5 items que usted desee
</div>
<nav class="menu-list">
  {{-- Usaremos rutas simples por ahora --}}

  <a href="{{ route('dashboard') }}" class="menu-item active">
    </i> Dashboard
  </a>

  <a href="{{ route('posts') }}" class="menu-item">
    <i class="fas fa-file-alt"></i> Posts
  </a>

  <a href="{{ route('media') }}" class="menu-item">
    <i class="fas fa-photo-video"></i> Media
  </a>

  <a href="{{ route('pages') }}" class="menu-item">
    <i class="fas fa-book"></i> Pages
  </a>

  <a href="{{ route('settings') }}" class="menu-item">
    <i class="fas fa-cog"></i> Settings
  </a>
</nav>