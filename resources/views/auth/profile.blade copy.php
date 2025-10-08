{{-- 
<div class="navbar"> --}}

    <div class="dropdown">
        <div class="dropbtn">{{ Auth::check() ? Auth::user()->name : 'Foto Profile' }}
            <i class="fa fa-caret-down"></i>
        </div>
        <div class="dropdown-content">
            @if(Auth::check())
                <a href="#">{{ Auth::user()->name }}</a>
                <a href="#">{{ Auth::user()->email }}</a>
                <a href="{{ route('profile.edit') }}">Update Profile</a>
            @else
                <a href="{{ route('login') }}">Login</a>
            @endif
        </div>
    </div>
    {{-- </div> --}}
    