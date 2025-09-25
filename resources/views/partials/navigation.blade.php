<nav class="bg-gradient-to-r from-blue-600 to-blue-800 shadow-lg fixed w-full z-20 top-0 left-0 backdrop-blur-sm">
    <div class="container mx-auto px-4 py-3 flex justify-between items-center">
        <!-- Logo -->
        <a href="/" class="text-xl font-bold text-white hover:text-blue-200 transition-all duration-300 transform hover:scale-105 flex items-center space-x-2">
            <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20"><path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01-.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0zM6 18a1 1 0 001-1v-2.065a8.935 8.935 0 00-2-.712V17a1 1 0 001 1z"/></svg>
            <span>IFRAN</span>
        </a>

        <!-- Menu principal -->
        <div class="hidden md:flex items-center space-x-6">
            @auth
                {{-- ENSEIGNANT --}}
                @if(isset($user) && method_exists($user, 'isEnseignant') && $user->isEnseignant())
                    <a href="{{ route('enseignant.emploi-du-temps') }}" class="text-white hover:text-blue-200">Mon emploi du temps</a>
                    <a href="{{ route('enseignant.presences') }}" class="text-white hover:text-blue-200">Présences</a>
                @endif

                {{-- COORDINATEUR --}}
                @if(isset($user) && method_exists($user, 'isCoordinateur') && $user->isCoordinateur())
                    <a href="{{ route('coordinateur.emplois') }}" class="text-white hover:text-blue-200">Gérer les emplois</a>
                    <a href="{{ route('coordinateur.mes-classes') }}" class="text-white hover:text-blue-200">Mes classes</a>
                @endif

                {{-- ÉTUDIANT --}}
                @if(isset($user) && method_exists($user, 'isEtudiant') && $user->isEtudiant())
                    <a href="{{ route('etudiant.dashboard') }}" class="text-white hover:text-blue-200">Tableau de bord</a>
                    <a href="{{ route('etudiant.absences') }}" class="text-white hover:text-blue-200">Mes présences</a>
                @endif

                {{-- PARENT --}}
                @if(isset($user) && method_exists($user, 'isParent') && $user->isParent())
                    <a href="{{ route('parent.enfants') }}" class="text-white hover:text-blue-200">Mes enfants</a>
                @endif
            @endauth
        </div>

        <!-- Profil / Connexion rapide -->
        <div class="flex items-center space-x-4">
            @auth
                <div class="flex items-center space-x-2">
                    <div class="w-2 h-2 bg-green-400 rounded-full"></div>
                    <i class="fas fa-user-check text-white text-sm"></i>
                </div>
                <div class="relative group">
                    <div class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center text-white">
                        <i class="fa fa-lock" aria-hidden="true"></i>
                    </div>
                    <div class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all">
                        <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Profil</a>
                        <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Paramètres</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">Déconnexion</button>
                        </form>
                    </div>
                </div>
            @endauth

            @guest
                <a href="{{ route('login') }}" class="px-3 py-1 rounded bg-white/10 text-white hover:bg-white/20">Connexion</a>
            @endguest
        </div>
    </div>
</nav>

