<ul class="navbar-nav ms-auto">

  <li class="nav-item">
    <a class="nav-link" href="/dashboard">Dashboard</a>
  </li>

  <li class="nav-item">
    <a class="nav-link" href="/absensi">Absensi</a>
  </li>

  <li class="nav-item">
    <form action="{{ route('logout') }}" method="POST">
      @csrf
      <button class="btn btn-danger btn-sm ms-2">Logout</button>
    </form>
  </li>

</ul>
