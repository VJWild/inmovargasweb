<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'InmoVargas | Gestión Inmobiliaria')</title>

    <!-- Fuentes e Iconos -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <!-- Mantenemos Plus Jakarta para lectura larga y añadimos Outfit para la Navbar y Títulos -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Vite para compilar Tailwind CSS y app.js -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* Tipografía general */
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            overflow-x: hidden;
        }

        /* Tipografía exclusiva para la Navbar y elementos muy destacados */
        .font-display {
            font-family: 'Outfit', sans-serif;
        }

        /* Navbar Glassmorphism */
        .glass-pill {
            background: rgba(255, 255, 255, 0.75);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.6);
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
        }

        /* Marcador Animado (Línea Inferior) */
        #nav-marker {
            position: absolute;
            bottom: 0px;
            height: 3px;
            background-color: #2B88C4; /* InmoBlue */
            border-radius: 9999px;
            z-index: 10;
            transition: transform 0.35s cubic-bezier(0.4, 0, 0.2, 1), width 0.35s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.3s ease;
            opacity: 0;
            pointer-events: none;
        }
    </style>

    @stack('styles')
</head>
<body class="text-inmo-navy antialiased flex flex-col min-h-screen">

<!-- Navbar Píldora (Con tipografía Outfit y tracking más elegante) -->
<nav class="fixed w-full z-50 top-6 px-4 flex justify-center">
    <div class="glass-pill rounded-full px-2 py-1.5 flex items-center gap-2 relative shadow-2xl">

        <!-- Logo InmoVargas -->
        <a href="{{ route('inicio') }}" class="px-3 flex items-center z-10 transition-transform hover:scale-105">
            <img src="{{ Vite::asset('resources/img/logo-inmovargas.png') }}" alt="InmoVargas Logo" class="h-8 w-auto object-contain drop-shadow-sm">
        </a>

        <!-- Enlaces de Navegación -->
        <div class="relative hidden md:flex items-center gap-2 mx-4 h-full py-1.5 font-display tracking-wide" id="nav-links">
            <!-- Marcador de Línea -->
            <div id="nav-marker"></div>

            <a href="{{ route('inicio') }}" class="nav-item {{ request()->routeIs('inicio') ? 'is-active text-inmo-blue font-bold' : 'text-slate-600 font-semibold' }} px-4 py-2 text-[15px] transition-colors duration-300 hover:text-inmo-blue">Inicio</a>

            <a href="{{ route('propiedades.index') }}" class="nav-item {{ request()->routeIs('propiedades.*') ? 'is-active text-inmo-blue font-bold' : 'text-slate-600 font-semibold' }} px-4 py-2 text-[15px] transition-colors duration-300 hover:text-inmo-blue">Propiedades</a>

            <a href="{{ route('asesores') }}" class="nav-item {{ request()->routeIs('asesores') ? 'is-active text-inmo-blue font-bold' : 'text-slate-600 font-semibold' }} px-4 py-2 text-[15px] transition-colors duration-300 hover:text-inmo-blue">Asesores</a>

            <a href="{{ route('contacto') }}" class="nav-item {{ request()->routeIs('contacto') ? 'is-active text-inmo-blue font-bold' : 'text-slate-600 font-semibold' }} px-4 py-2 text-[15px] transition-colors duration-300 hover:text-inmo-blue">Contacto</a>
        </div>

        <!-- Botón Acceder -->
        <a href="{{ route('login') }}" class="ml-2 bg-inmo-navy text-white px-7 py-2.5 rounded-full text-sm font-display font-bold tracking-wide hover:bg-inmo-blue hover:shadow-[0_0_20px_rgba(43,136,196,0.3)] transition-all duration-300 shadow-md">
            Acceder
        </a>
    </div>
</nav>

<!-- Contenido Principal -->
<main class="flex-grow">
    @yield('content')
</main>

<!-- Footer Corporativo -->
<!-- ... (El bloque footer se mantiene idéntico al anterior) ... -->
<footer class="bg-inmo-navy text-white pt-20 pb-10 border-t-4 border-inmo-blue mt-auto">
    <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-3 gap-12 mb-16 scroll-element">
        <div>
            <div class="mb-6">
                <div class="text-3xl font-display font-bold tracking-tight text-white">
                    INMO<span class="text-inmo-gray">VARGAS</span>
                </div>
            </div>
            <p class="text-slate-300 mb-6 font-light leading-relaxed">
                Somos tu aliado estratégico en La Guaira y Caracas. Elevamos el estándar del mercado inmobiliario conectando personas con espacios extraordinarios.
            </p>
            <div class="flex gap-4">
                <a href="https://www.instagram.com/inmovargas.ve/" target="_blank" class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center hover:bg-inmo-blue transition"><i class="fa-brands fa-instagram text-lg"></i></a>
                <a href="#" class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center hover:bg-inmo-blue transition"><i class="fa-brands fa-facebook-f text-lg"></i></a>
                <a href="#" class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center hover:bg-inmo-blue transition"><i class="fa-brands fa-youtube text-lg"></i></a>
            </div>
        </div>

        <div>
            <h4 class="text-lg font-display font-bold mb-6 text-slate-200">Accesos Rápidos</h4>
            <ul class="space-y-3 text-slate-300">
                <li><a href="#" class="hover:text-inmo-blue transition flex items-center gap-2"><i class="fa-solid fa-angle-right text-xs"></i> Propiedades en Venta</a></li>
                <li><a href="#" class="hover:text-inmo-blue transition flex items-center gap-2"><i class="fa-solid fa-angle-right text-xs"></i> Alquileres Fijos</a></li>
                <li><a href="#" class="hover:text-inmo-blue transition flex items-center gap-2"><i class="fa-solid fa-angle-right text-xs"></i> Alquileres Vacacionales</a></li>
                <li><a href="{{ route('remodelaciones') }}" class="hover:text-inmo-blue transition flex items-center gap-2"><i class="fa-solid fa-angle-right text-xs"></i> Servicios de Remodelación</a></li>
            </ul>
            <div class="mt-8 space-y-3 text-slate-300">
                <p><i class="fa-solid fa-phone text-inmo-blue mr-2"></i> +58 (424) 2565541</p>
                <p><i class="fa-solid fa-envelope text-inmo-blue mr-2"></i> info@inmovargas.com</p>
            </div>
        </div>

        <div class="h-64 rounded-2xl overflow-hidden bg-slate-800 border border-white/10 shadow-lg relative">
            <iframe src="https://maps.google.com/maps?q=10.6104167,-66.8651389&t=m&z=17&output=embed&iwloc=near" width="100%" height="100%" frameborder="0" style="border:0;" allowfullscreen="" aria-hidden="false" tabindex="0"></iframe>
        </div>
    </div>

    <div class="border-t border-white/10 text-center pt-8 text-slate-400 text-sm">
        <p>&copy; {{ date('Y') }} INMOVARGAS. Todos los derechos reservados. RIF: J-500780826.</p>
    </div>
</footer>

<!-- Lógica de Interfaz Global Limpia -->
<script>
    document.addEventListener("DOMContentLoaded", function() {

        // Lógica del Marcador
        const navContainer = document.getElementById('nav-links');
        const links = document.querySelectorAll('.nav-item');
        const marker = document.getElementById('nav-marker');
        const activeLink = document.querySelector('.nav-item.is-active');

        function setMarker(element) {
            if (!element || !marker) return;
            marker.style.opacity = '1';
            marker.style.width = `${element.offsetWidth}px`;
            marker.style.transform = `translateX(${element.offsetLeft}px)`;
        }

        setTimeout(() => {
            if (activeLink) setMarker(activeLink);
        }, 100);

        links.forEach(link => {
            link.addEventListener('mouseenter', (e) => {
                setMarker(e.target);
            });
        });

        if(navContainer) {
            navContainer.addEventListener('mouseleave', () => {
                if (activeLink) {
                    setMarker(activeLink);
                } else {
                    marker.style.opacity = '0';
                }
            });
        }

        window.addEventListener('resize', () => {
            if (activeLink && !navContainer.matches(':hover')) {
                setMarker(activeLink);
            }
        });

        // Scroll Reveal
        const elementObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                } else {
                    entry.target.classList.remove('visible');
                }
            });
        }, {
            threshold: 0.15,
            rootMargin: "0px 0px -50px 0px"
        });

        document.querySelectorAll('.scroll-element').forEach(el => elementObserver.observe(el));
    });
</script>

@stack('scripts')
</body>
</html>
