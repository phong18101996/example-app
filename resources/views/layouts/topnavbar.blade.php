<div class="iq-top-navbar">
    <div class="iq-navbar-custom">
        <div class="nav-item nav-icon dropdown caption-content">
            <a href="#" class="search-toggle dropdown-toggle d-flex align-items-center justify-end"
                id="dropdownMenuButton4" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <img src="{{ $user->avatar_url ?? '../assets/images/user/1.jpg' }}" class="img-fluid rounded-circle w-10 h-10" alt="user">
                <div class="caption ml-3">
                    <h6 class="mb-0 line-height">{{ $user->name }}<i class="las la-angle-down ml-2"></i></h6>
                </div>
            </a>
            <ul class="dropdown-menu dropdown-menu-right border-none" aria-labelledby="dropdownMenuButton">
                <li class="dropdown-item d-flex svg-icon">
                    <a href="#">My Profile</a>
                </li>
                <li class="dropdown-item d-flex svg-icon border-top">
                   
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-link p-0 m-0">Logout</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</div>
