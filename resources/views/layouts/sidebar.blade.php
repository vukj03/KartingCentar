
<nav class="bg-white border-end shadow-sm" style="width: 220px; min-height: 100vh;">
    <div class="p-4">
        <h4 class="text-primary fw-bold mb-4">Cunha</h4>
        <ul class="nav flex-column">
            <li class="nav-item mb-2">
                <a href="{{ route('dashboard') }}" class="nav-link text-dark">🏠 Dashboard</a>
            </li>
            <li class="nav-item mb-2">
                <a href="{{ route('product-list') }}" class="nav-link text-dark">🛠 Usluge</a>
            </li>
            <li class="nav-item mb-2">
                <a href="{{ route('rezervacija.forma') }}" class="nav-link text-dark">📅 Rezervacija</a>
            </li>

            @auth
                

                <li class="nav-item mb-2">
                    <a href="{{ route('profile.edit') }}" class="nav-link text-dark">👤 Moj profil</a>
                </li>
                <li>
                    @auth
                        @if(Auth::user()->role_id === 1)
                            <li class="nav-item mb-2">
                                <a href="{{ route('users') }}" class="nav-link text-dark">👥 Korisnici</a>
                            </li>
                        @endif
                    @endauth
                </li>
                <li class="nav-item mb-2">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="nav-link text-danger bg-transparent border-0 p-0">🚪 Odjava</button>
                    </form>
                </li>
            @endauth
            
        </ul>
    </div>
</nav>
