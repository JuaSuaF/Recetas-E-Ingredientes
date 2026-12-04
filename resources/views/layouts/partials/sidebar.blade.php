<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Logotipo o Enlace Principal -->
    <a href="{{ Route::has('home') ? route('home') : '#' }}" class="brand-link text-center">
        <span class="brand-text font-weight-bold">Recetas App</span>
    </a>

    <div class="sidebar">
        <!-- Usuario Logueado -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex align-items-center">
            <div class="image">
                @php
    $userPhoto = Auth::user()->avatar ?? null;
    $userPhotoPath = $userPhoto ? 'uploads/users/' . $userPhoto : '';
@endphp
@if (!empty($userPhoto) && file_exists(public_path($userPhotoPath)))
    <img class="img-circle elevation-2" src="{{ asset($userPhotoPath) }}" alt="{{ Auth::user()->name ?? 'Usuario' }}">
@else
    <img class="img-circle elevation-2" src="{{ asset('backend/dist/img/user2-160x160.jpg') }}" alt="User Image">
@endif
            </div>
            <div class="info">
                <a href="#" class="d-block">{{ Auth::user()->name ?? 'Juan José' }}</a>
            </div>
        </div>

        <!-- Menú de Navegación Lateral -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                
                <!-- Panel de Control / Home -->
                <li class="nav-item">
                    <a href="{{ Route::has('home') ? route('home') : '#' }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Panel de Control</p>
                    </a>
                </li>

                <!-- Módulo de Recetas -->
                <li class="nav-item">
                    <a href="{{ Route::has('recipes.index') ? route('recipes.index') : '#' }}" class="nav-link {{ request()->routeIs('recipes.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-utensils"></i>
                        <p>Recetas</p>
                    </a>
                </li>

                <!-- Módulo de Ingredientes -->
                <li class="nav-item">
                    <a href="{{ Route::has('ingredients.index') ? route('ingredients.index') : '#' }}" class="nav-link {{ request()->routeIs('ingredients.*') ? 'active' : '' }}">
                        <p>Ingredientes</p>
                    </a>
                </li>

            </ul>
        </nav>
    </div>
</aside>