<!-- resources/views/navbar.blade.php -->
<link rel="stylesheet" href="{{ asset('css/profile.css') }}">

<div class="dropdown">
    <div class="dropbtn">
        @if (Auth::check())
            <img src="{{ auth()->user()->userProfile ? asset('storage/userprofiles/' . auth()->user()->userProfile) : asset('images/default-profile.png') }}" alt="Profile Photo" class="profile-photo">
        @else
            <img src="{{ asset('images/default-profile.png') }}" alt="Default Profile Photo" class="profile-photo">
        @endif
    </div>

    <div class="dropdown-content">
        @if(Auth::check())
            <a href="#">{{ Auth::user()->name }}</a>
            <a href="#">{{ Auth::user()->email }}</a>
            <a href="{{ route('profile.edit') }}">Update Profile</a>
            <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit" style="background: none; border: none; color: inherit; cursor: pointer;">Logout</button>
            </form>
        @else
            <a href="{{ route('login') }}">Login</a>
        @endif
    </div>
</div>