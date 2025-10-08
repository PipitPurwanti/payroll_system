<link href="./css/navbar.css" rel="stylesheet">
<link href="{{ asset('css/profile.css') }}" rel="stylesheet">

<div class="content">
  <nav class="navbar">
    <div class="form-input">
      <input type="search" name="search" placeholder="Search........." aria-label="Search" />
      <button type="submit">
        <img src="{{ asset('images/search.png') }}" alt="Search" />
      </button>
    </div>

    <i class="bx bx-menu"></i>

    <a href="#" class="notification">
      <i class="bx bx-bell"></i>
      <span>12</span>
    </a>

    <a href="#">
      @include('auth.profile')
    </a>
  </nav>
</div>