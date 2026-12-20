<nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #542c13;" data-bs-theme="light">
  <div class="container-fluid">
    <a class="navbar-brand" href="/mushrooms">Mushrooms</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="/mushrooms">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{ route('mushroomdle.index') }}">Mushroomdle</a>
        </li>
        @auth
          @if (auth()->user()->isAdmin())
            <li class="nav-item">
              <a class="nav-link" href="{{ route('mushrooms.createform') }}">Add mushroom</a>
            </li>
          @endif
        @endauth
        <!-- <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Dropdown
          </a>
          <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
            <li><a class="dropdown-item" href="#">Action</a></li>
            <li><a class="dropdown-item" href="#">Another action</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="#">Something else here</a></li>
          </ul>
        </li> -->

      </ul>
      <ul class="navbar-nav">
        @guest
          <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Register</a></li>
        @else
          <li class="nav-item">
            <span class="nav-link text-white">
              {{ auth()->user()->name }}
              @if (auth()->user()->isAdmin())
                <span class="badge ms-1" style="background-color: #cea36f;">Admin</span>
              @endif
            </span>
          </li>
          <li class="nav-item">
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button type="submit" class="btn btn-link nav-link">Logout</button>
            </form>
          </li>
        @endguest
      </ul>
    </div>
  </div>
</nav>