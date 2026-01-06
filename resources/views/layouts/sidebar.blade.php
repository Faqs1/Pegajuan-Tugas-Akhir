<!-- resources/views/components/sidebar.blade.php -->
<div class="sidebar">
    <div class="logo-details">
        <i class='bx bxs-user'></i>
        <span class="logo_name">{{ Auth::user()->name }}</span>
    </div>
    <ul class="nav-links">
        <li>
            <a href="{{ route('home') }}">
                <i class='bx bxs-home'></i>
                <span class="link_name">Dashboard</span>
            </a>
        </li>

        <!-- Role-specific links -->
        @if(auth()->user()->role === 'admin' || auth()->user()->role === 'dosen')
            <li>
                <a href="{{ route('dosen.list') }}">
                    <i class='bx bxs-user-voice'></i>
                    <span class="link_name">Daftar Dosen</span>
                </a>
            </li>
        @endif

        @if(auth()->user()->role === 'mahasiswa')
            <li>
                <a href="{{ route('mahasiswa.profile') }}">
                    <i class='bx bxs-user-circle'></i>
                    <span class="link_name">Profil</span>
                </a>
            </li>
        @endif

        <li>
            <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class='bx bxs-log-out-circle'></i>
                <span class="link_name">Logout</span>
            </a>
        </li>
    </ul>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>
</div>

<!-- Profile Details -->
<div class="profile-details">
    <img src="https://via.placeholder.com/52" alt="Profile">
    <div class="profile_content">
        <div class="profile_name">{{ Auth::user()->name }}</div>
        <div class="job">{{ Auth::user()->role }}</div>
    </div>
</div>

<script>
    let arrow = document.querySelectorAll(".arrow");
    for (var i = 0; i < arrow.length; i++) {
        arrow[i].addEventListener("click", (e) => {
            let arrowParent = e.target.parentElement.parentElement;
            arrowParent.classList.toggle("showMenu");
        });
    }

    let sidebar = document.querySelector(".sidebar");
    let sidebarBtn = document.querySelector(".bx-menu");
    sidebarBtn.addEventListener("click", () => {
        sidebar.classList.toggle("close");
    });
</script>




{{-- <!-- resources/views/components/sidebar.blade.php -->
<aside id="sidebar" class="sidebar {{ Auth::check() ? 'open' : '' }}">
    <div class="logo-details">
        <i class='bx bxs-graduation'></i>
        <span class="logo_name">{{ config('app.name', 'Capstone') }}</span>
    </div>

    <ul class="nav-links">
        <!-- Dashboard -->
        <li>
            <a href="{{ route('dashboard') }}">
                <i class='bx bx-home-alt'></i>
                <span class="link_name">Dashboard</span>
            </a>
        </li>

        <!-- Mahasiswa: Register, View -->
        @can('manage-students')
            <li>
                <a href="{{ route('mahasiswa.create') }}">
                    <i class='bx bx-user-check'></i>
                    <span class="link_name">Kelola Mahasiswa</span>
                </a>
            </li>
        @endcan

        <!-- Dosen: View, Add -->
        @can('manage-dosens')
            <li>
                <a href="{{ route('dosen.index') }}">
                    <i class='bx bx-book'></i>
                    <span class="link_name">Kelola Dosen</span>
                </a>
            </li>
        @endcan

        <!-- Admin: Role Management -->
        @can('manage-admin')
            <li>
                <a href="{{ route('admin.roles') }}">
                    <i class='bx bx-lock-alt'></i>
                    <span class="link_name">Kelola Hak Akses</span>
                </a>
            </li>
        @endcan

        <!-- Logout -->
        <li class="logout">
            <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class='bx bx-log-out'></i>
                <span class="link_name">Logout</span>
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
            </form>
        </li>
    </ul>
</aside>

<script>
    document.querySelectorAll(".arrow").forEach(arrow => {
        arrow.addEventListener("click", (e) => {
            let arrowParent = e.target.closest(".nav-links li");
            arrowParent.classList.toggle("showMenu");
        });
    });

    document.querySelector(".bx-menu").addEventListener("click", () => {
        document.getElementById("sidebar").classList.toggle("close");
    });
</script> --}}
