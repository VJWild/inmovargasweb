@extends('layouts.public')

@section('title', 'Vive al estilo InmoVargas')

@push('styles')
    <style>
        /* Dinamismo Hero */
        .animate-gradient { background-size: 200% auto; animation: gradient-pan 3s linear infinite; }
        @keyframes gradient-pan { 0% { background-position: 0% center; } 100% { background-position: 200% center; } }

        /* Scroll Reveal */
        .scroll-element { opacity: 0; transform: translateY(40px) scale(0.98); transition: opacity 0.8s ease-out, transform 0.8s ease-out; will-change: opacity, transform; }
        .scroll-element.visible { opacity: 1; transform: translateY(0) scale(1); }

        /* Split Hover (Plataformas) */
        .split-container { display: flex; height: 450px; width: 100%; }
        .split-panel { flex: 1; transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1); position: relative; overflow: hidden; cursor: pointer; }
        .split-panel:hover { flex: 2; }
        @media (max-width: 768px) { .split-container { flex-direction: column; height: 600px; } }
    </style>
@endpush

@section('content')

    <!-- Hero Section -->
    <section id="inicio" class="relative h-screen flex items-center justify-center pt-10 scroll-element">
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=2000&q=80" alt="Fondo Inmueble" class="w-full h-full object-cover" />
            <div class="absolute inset-0 bg-gradient-to-b from-inmo-navy/80 via-inmo-navy/50 to-inmo-navy/90"></div>
        </div>

        <div class="relative z-10 text-center px-6 mt-16 max-w-4xl mx-auto">
            <h1 class="text-6xl md:text-8xl font-extrabold text-white mb-4 leading-tight tracking-tighter">
                VIVE AL ESTILO<br>
                <span class="animate-gradient text-transparent bg-clip-text bg-gradient-to-r from-inmo-blue via-blue-200 to-inmo-blue">
                    INMOVARGAS
                </span>
            </h1>
            <p class="text-lg md:text-2xl text-slate-200 font-light mt-6 backdrop-blur-sm bg-inmo-navy/40 inline-block px-6 py-2 rounded-full border border-white/10">
                La evolución del mercado inmobiliario en La Guaira.
            </p>
        </div>
    </section>

    <!-- Propiedades Exclusivas (Tarjetas Clickeables + Slider Independiente) -->
    <section id="propiedades" class="py-24 max-w-7xl mx-auto px-6">
        <div class="text-center mb-16 scroll-element">
            <h2 class="text-4xl font-extrabold text-inmo-navy">PROPIEDADES EXCLUSIVAS</h2>
            <div class="w-24 h-1.5 bg-inmo-blue mx-auto rounded-full mt-4"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 md:gap-10">

            <!-- Tarjeta 1 (Dinámica: Redirige a la ficha del inmueble) -->
            <div onclick="window.location.href='/propiedades/1'" class="scroll-element group bg-white rounded-[2.5rem] p-4 shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:shadow-[0_8px_30px_rgb(0,0,0,0.12)] hover:-translate-y-2 transition-all duration-300 border border-slate-100 flex flex-col cursor-pointer">
                <div class="relative h-72 rounded-[2rem] overflow-hidden property-slider">
                    <!-- Slider de Fotos -->
                    <img src="https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=800&q=80" class="slide absolute inset-0 w-full h-full object-cover transition-opacity duration-500 opacity-100">
                    <img src="https://images.unsplash.com/photo-1600607687920-4e2a09cf159d?auto=format&fit=crop&w=800&q=80" class="slide absolute inset-0 w-full h-full object-cover transition-opacity duration-500 opacity-0">

                    <!-- Badges Flotantes -->
                    <div class="absolute top-4 left-4 z-10">
                        <span class="bg-inmo-blue text-white text-xs font-extrabold px-4 py-2 rounded-full shadow-lg uppercase tracking-wider">VENTA</span>
                    </div>
                    <div class="absolute top-4 right-4 z-10">
                        <span class="bg-white/90 backdrop-blur-md text-inmo-navy font-black px-4 py-2 rounded-full shadow-lg text-sm">$149.000</span>
                    </div>

                    <!-- Controles del Slider (Con stopPropagation) -->
                    <button class="absolute left-2 top-1/2 -translate-y-1/2 w-10 h-10 bg-white/70 backdrop-blur rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity z-10 hover:bg-white text-inmo-navy shadow-md" onclick="prevSlide(event, this)">
                        <i class="fa-solid fa-chevron-left text-sm"></i>
                    </button>
                    <button class="absolute right-2 top-1/2 -translate-y-1/2 w-10 h-10 bg-white/70 backdrop-blur rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity z-10 hover:bg-white text-inmo-navy shadow-md" onclick="nextSlide(event, this)">
                        <i class="fa-solid fa-chevron-right text-sm"></i>
                    </button>
                    <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex gap-1.5 z-10 dots-container"></div>
                </div>

                <div class="pt-6 px-2 flex-grow flex flex-col justify-between">
                    <div>
                        <h3 class="text-xl font-extrabold text-inmo-navy leading-tight mb-2 line-clamp-1 group-hover:text-inmo-blue transition-colors">Quinta Potencial con Vista al Mar</h3>
                        <p class="text-slate-500 text-sm font-medium"><i class="fa-solid fa-location-dot text-inmo-blue mr-1.5"></i>Los Corales, Caraballeda</p>
                    </div>
                    <div class="flex items-center justify-between bg-slate-50 p-4 rounded-2xl mt-6 border border-slate-100/50">
                        <span class="flex items-center gap-2 text-slate-700 font-bold text-sm"><i class="fa-solid fa-bed text-inmo-blue text-lg"></i> 5 Habs</span>
                        <div class="w-px h-6 bg-slate-200"></div>
                        <span class="flex items-center gap-2 text-slate-700 font-bold text-sm"><i class="fa-solid fa-bath text-inmo-blue text-lg"></i> 5 Baños</span>
                    </div>
                </div>
            </div>

            <!-- Tarjeta 2 -->
            <div onclick="window.location.href='/propiedades/2'" class="scroll-element group bg-white rounded-[2.5rem] p-4 shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:shadow-[0_8px_30px_rgb(0,0,0,0.12)] hover:-translate-y-2 transition-all duration-300 border border-slate-100 flex flex-col cursor-pointer" style="transition-delay: 100ms;">
                <div class="relative h-72 rounded-[2rem] overflow-hidden property-slider">
                    <img src="https://images.unsplash.com/photo-1600607687920-4e2a09cf159d?auto=format&fit=crop&w=800&q=80" class="slide absolute inset-0 w-full h-full object-cover transition-opacity duration-500 opacity-100">
                    <img src="https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=800&q=80" class="slide absolute inset-0 w-full h-full object-cover transition-opacity duration-500 opacity-0">

                    <div class="absolute top-4 left-4 z-10">
                        <span class="bg-inmo-navy text-white text-xs font-extrabold px-4 py-2 rounded-full shadow-lg uppercase tracking-wider">ALQUILER</span>
                    </div>
                    <div class="absolute top-4 right-4 z-10">
                        <span class="bg-white/90 backdrop-blur-md text-inmo-navy font-black px-4 py-2 rounded-full shadow-lg text-sm">$500 <span class="text-xs font-semibold text-slate-400">/mes</span></span>
                    </div>

                    <button class="absolute left-2 top-1/2 -translate-y-1/2 w-10 h-10 bg-white/70 backdrop-blur rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity z-10 hover:bg-white text-inmo-navy shadow-md" onclick="prevSlide(event, this)"><i class="fa-solid fa-chevron-left text-sm"></i></button>
                    <button class="absolute right-2 top-1/2 -translate-y-1/2 w-10 h-10 bg-white/70 backdrop-blur rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity z-10 hover:bg-white text-inmo-navy shadow-md" onclick="nextSlide(event, this)"><i class="fa-solid fa-chevron-right text-sm"></i></button>
                    <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex gap-1.5 z-10 dots-container"></div>
                </div>

                <div class="pt-6 px-2 flex-grow flex flex-col justify-between">
                    <div>
                        <h3 class="text-xl font-extrabold text-inmo-navy leading-tight mb-2 line-clamp-1 group-hover:text-inmo-blue transition-colors">Relajante Apartamento de Lujo</h3>
                        <p class="text-slate-500 text-sm font-medium"><i class="fa-solid fa-location-dot text-inmo-blue mr-1.5"></i>Caribe, La Guaira</p>
                    </div>
                    <div class="flex items-center justify-between bg-slate-50 p-4 rounded-2xl mt-6 border border-slate-100/50">
                        <span class="flex items-center gap-2 text-slate-700 font-bold text-sm"><i class="fa-solid fa-bed text-inmo-blue text-lg"></i> 1 Hab</span>
                        <div class="w-px h-6 bg-slate-200"></div>
                        <span class="flex items-center gap-2 text-slate-700 font-bold text-sm"><i class="fa-solid fa-bath text-inmo-blue text-lg"></i> 1 Baño</span>
                    </div>
                </div>
            </div>

            <!-- Tarjeta 3 -->
            <div onclick="window.location.href='/propiedades/3'" class="scroll-element group bg-white rounded-[2.5rem] p-4 shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:shadow-[0_8px_30px_rgb(0,0,0,0.12)] hover:-translate-y-2 transition-all duration-300 border border-slate-100 flex flex-col cursor-pointer" style="transition-delay: 200ms;">
                <div class="relative h-72 rounded-[2rem] overflow-hidden property-slider">
                    <img src="https://images.unsplash.com/photo-1556912173-3bb406ef7e77?auto=format&fit=crop&w=800&q=80" class="slide absolute inset-0 w-full h-full object-cover transition-opacity duration-500 opacity-100">
                    <img src="https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=800&q=80" class="slide absolute inset-0 w-full h-full object-cover transition-opacity duration-500 opacity-0">

                    <div class="absolute top-4 left-4 z-10">
                        <span class="bg-inmo-gray text-white text-xs font-extrabold px-4 py-2 rounded-full shadow-lg uppercase tracking-wider">COMERCIAL</span>
                    </div>
                    <div class="absolute top-4 right-4 z-10">
                        <span class="bg-white/90 backdrop-blur-md text-inmo-navy font-black px-4 py-2 rounded-full shadow-lg text-sm">$1.400.000</span>
                    </div>

                    <button class="absolute left-2 top-1/2 -translate-y-1/2 w-10 h-10 bg-white/70 backdrop-blur rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity z-10 hover:bg-white text-inmo-navy shadow-md" onclick="prevSlide(event, this)"><i class="fa-solid fa-chevron-left text-sm"></i></button>
                    <button class="absolute right-2 top-1/2 -translate-y-1/2 w-10 h-10 bg-white/70 backdrop-blur rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity z-10 hover:bg-white text-inmo-navy shadow-md" onclick="nextSlide(event, this)"><i class="fa-solid fa-chevron-right text-sm"></i></button>
                    <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex gap-1.5 z-10 dots-container"></div>
                </div>

                <div class="pt-6 px-2 flex-grow flex flex-col justify-between">
                    <div>
                        <h3 class="text-xl font-extrabold text-inmo-navy leading-tight mb-2 line-clamp-1 group-hover:text-inmo-blue transition-colors">Fábrica de Hielo Operativa</h3>
                        <p class="text-slate-500 text-sm font-medium"><i class="fa-solid fa-location-dot text-inmo-blue mr-1.5"></i>Catia La Mar</p>
                    </div>
                    <div class="flex items-center justify-between bg-slate-50 p-4 rounded-2xl mt-6 border border-slate-100/50">
                        <span class="flex items-center gap-2 text-slate-700 font-bold text-sm"><i class="fa-solid fa-vector-square text-inmo-blue text-lg"></i> Local</span>
                        <div class="w-px h-6 bg-slate-200"></div>
                        <span class="flex items-center gap-2 text-slate-700 font-bold text-sm"><i class="fa-solid fa-bath text-inmo-blue text-lg"></i> 2 Baños</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ¿Qué tipo de propiedades buscas? (Rediseño Fotográfico) -->
    <section id="tipos" class="py-24 max-w-7xl mx-auto px-6 border-t border-slate-100">
        <div class="text-center mb-16 scroll-element">
            <h2 class="text-3xl font-bold text-inmo-navy">¿QUÉ TIPO DE PROPIEDAD BUSCAS?</h2>
            <div class="w-24 h-1.5 bg-inmo-blue mx-auto rounded-full mt-4"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

            <!-- Categoría 1: Casas -->
            <a href="https://wa.me/584242565541?text=Hola,%20vengo%20de%20la%20página%20web%20y%20estoy%20buscando%20comprar%20o%20alquilar%20una%20Casa." target="_blank" class="scroll-element group relative h-80 rounded-[2rem] overflow-hidden block shadow-lg">
                <img src="https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=800&q=80" class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                <div class="absolute inset-0 bg-gradient-to-t from-inmo-navy via-inmo-navy/40 to-transparent opacity-90 group-hover:opacity-100 transition-opacity duration-300"></div>
                <div class="absolute bottom-0 w-full p-6 flex flex-col justify-end h-full text-white">
                    <div class="w-14 h-14 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center text-white text-2xl mb-4 border border-white/20 group-hover:-translate-y-2 transition-transform duration-300">
                        <i class="fa-solid fa-house"></i>
                    </div>
                    <h3 class="font-bold text-2xl mb-1 group-hover:-translate-y-2 transition-transform duration-300">Casas</h3>
                    <div class="overflow-hidden">
                        <div class="mt-2 w-full bg-inmo-green text-white py-3 rounded-xl font-semibold flex items-center justify-center gap-2 opacity-0 translate-y-4 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-300 shadow-md">
                            <i class="fa-brands fa-whatsapp text-lg"></i> Contactar
                        </div>
                    </div>
                </div>
            </a>

            <!-- Categoría 2: Apartamentos -->
            <a href="https://wa.me/584242565541?text=Hola,%20vengo%20de%20la%20página%20web%20y%20estoy%20interesado(a)%20en%20buscar%20un%20Apartamento." target="_blank" class="scroll-element group relative h-80 rounded-[2rem] overflow-hidden block shadow-lg" style="transition-delay: 100ms;">
                <img src="https://images.unsplash.com/photo-1600607687920-4e2a09cf159d?auto=format&fit=crop&w=800&q=80" class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                <div class="absolute inset-0 bg-gradient-to-t from-inmo-navy via-inmo-navy/40 to-transparent opacity-90 group-hover:opacity-100 transition-opacity duration-300"></div>
                <div class="absolute bottom-0 w-full p-6 flex flex-col justify-end h-full text-white">
                    <div class="w-14 h-14 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center text-white text-2xl mb-4 border border-white/20 group-hover:-translate-y-2 transition-transform duration-300">
                        <i class="fa-regular fa-building"></i>
                    </div>
                    <h3 class="font-bold text-2xl mb-1 group-hover:-translate-y-2 transition-transform duration-300">Apartamentos</h3>
                    <div class="overflow-hidden">
                        <div class="mt-2 w-full bg-inmo-green text-white py-3 rounded-xl font-semibold flex items-center justify-center gap-2 opacity-0 translate-y-4 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-300 shadow-md">
                            <i class="fa-brands fa-whatsapp text-lg"></i> Contactar
                        </div>
                    </div>
                </div>
            </a>

            <!-- Categoría 3: Negocios -->
            <a href="https://wa.me/584242565541?text=Hola,%20vengo%20de%20la%20página%20web%20y%20estoy%20buscando%20un%20Local%20Comercial%20o%20Fondo%20de%20Comercio%20para%20mi%20negocio." target="_blank" class="scroll-element group relative h-80 rounded-[2rem] overflow-hidden block shadow-lg" style="transition-delay: 200ms;">
                <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=800&q=80" class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                <div class="absolute inset-0 bg-gradient-to-t from-inmo-navy via-inmo-navy/40 to-transparent opacity-90 group-hover:opacity-100 transition-opacity duration-300"></div>
                <div class="absolute bottom-0 w-full p-6 flex flex-col justify-end h-full text-white">
                    <div class="w-14 h-14 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center text-white text-2xl mb-4 border border-white/20 group-hover:-translate-y-2 transition-transform duration-300">
                        <i class="fa-solid fa-store"></i>
                    </div>
                    <h3 class="font-bold text-2xl mb-1 group-hover:-translate-y-2 transition-transform duration-300">Negocios</h3>
                    <div class="overflow-hidden">
                        <div class="mt-2 w-full bg-inmo-green text-white py-3 rounded-xl font-semibold flex items-center justify-center gap-2 opacity-0 translate-y-4 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-300 shadow-md">
                            <i class="fa-brands fa-whatsapp text-lg"></i> Contactar
                        </div>
                    </div>
                </div>
            </a>

            <!-- Categoría 4: Vacacional -->
            <a href="https://wa.me/584242565541?text=Hola,%20vengo%20de%20la%20página%20web%20y%20quisiera%20información%20sobre%20Alquileres%20Vacacionales." target="_blank" class="scroll-element group relative h-80 rounded-[2rem] overflow-hidden block shadow-lg" style="transition-delay: 300ms;">
                <img src="https://images.unsplash.com/photo-1499793983690-e29da59ef1c2?auto=format&fit=crop&w=800&q=80" class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                <div class="absolute inset-0 bg-gradient-to-t from-inmo-navy via-inmo-navy/40 to-transparent opacity-90 group-hover:opacity-100 transition-opacity duration-300"></div>
                <div class="absolute bottom-0 w-full p-6 flex flex-col justify-end h-full text-white">
                    <div class="w-14 h-14 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center text-white text-2xl mb-4 border border-white/20 group-hover:-translate-y-2 transition-transform duration-300">
                        <i class="fa-solid fa-umbrella-beach"></i>
                    </div>
                    <h3 class="font-bold text-2xl mb-1 group-hover:-translate-y-2 transition-transform duration-300">Vacacional</h3>
                    <div class="overflow-hidden">
                        <div class="mt-2 w-full bg-inmo-green text-white py-3 rounded-xl font-semibold flex items-center justify-center gap-2 opacity-0 translate-y-4 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-300 shadow-md">
                            <i class="fa-brands fa-whatsapp text-lg"></i> Contactar
                        </div>
                    </div>
                </div>
            </a>

        </div>
    </section>

    <!-- Instagram Section Rediseñada -->
    <section id="instagram" class="py-24 bg-inmo-navy overflow-hidden relative">
        <div class="absolute inset-0 opacity-10 bg-[url('https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=2000&q=80')] bg-cover bg-center"></div>
        <div class="max-w-7xl mx-auto px-6 relative z-10 scroll-element">
            <div class="flex flex-col lg:flex-row items-center gap-12 lg:gap-20">
                <div class="lg:w-1/2 text-center lg:text-left">
                    <h2 class="text-4xl md:text-5xl font-extrabold text-white mb-6 leading-tight">¿Quieres ver más?</h2>
                    <p class="text-xl text-slate-300 font-light mb-8">
                        Únete a nuestra comunidad en Instagram. Publicamos recorridos en video, nuevos ingresos diarios y los mejores consejos del mercado inmobiliario.
                    </p>

                    <div class="flex items-center justify-center lg:justify-start gap-4 mb-10">
                        <div class="w-16 h-16 rounded-full bg-gradient-to-tr from-yellow-400 via-red-500 to-fuchsia-600 p-1 shadow-lg">
                            <div class="bg-inmo-navy w-full h-full rounded-full flex items-center justify-center border-2 border-inmo-navy overflow-hidden">
                                <span class="font-bold text-sm text-white">INMO</span>
                            </div>
                        </div>
                        <div class="text-left">
                            <h3 class="font-bold text-xl text-white">@inmovargas.ve</h3>
                            <p class="text-inmo-blue font-semibold text-sm">Gestión Inmobiliaria</p>
                        </div>
                    </div>

                    <a href="https://www.instagram.com/inmovargas.ve/" target="_blank" class="inline-block bg-gradient-to-r from-fuchsia-600 to-pink-500 hover:from-fuchsia-500 hover:to-pink-400 text-white font-bold text-lg py-4 px-8 rounded-full transition-all shadow-lg hover:-translate-y-1">
                        <i class="fa-brands fa-instagram text-xl mr-2 align-middle"></i> Síguenos en Instagram
                    </a>
                </div>

                <div class="lg:w-1/2 grid grid-cols-2 gap-4 md:gap-6">
                    <div class="flex flex-col gap-4 md:gap-6 mt-12">
                        <a href="https://www.instagram.com/inmovargas.ve/" target="_blank" class="group relative rounded-3xl overflow-hidden shadow-xl border-2 border-white/10 aspect-[4/5] block">
                            <img src="https://images.unsplash.com/photo-1600607687920-4e2a09cf159d?auto=format&fit=crop&w=600&q=80" class="w-full h-full object-cover group-hover:scale-110 transition duration-700" alt="Propiedad InmoVargas">
                            <div class="absolute inset-0 bg-inmo-navy/40 opacity-0 group-hover:opacity-100 transition duration-500 flex items-center justify-center">
                                <i class="fa-brands fa-instagram text-white text-5xl drop-shadow-md"></i>
                            </div>
                        </a>
                        <a href="https://www.instagram.com/inmovargas.ve/" target="_blank" class="group relative rounded-3xl overflow-hidden shadow-xl border-2 border-white/10 aspect-[4/5] block">
                            <img src="https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=600&q=80" class="w-full h-full object-cover group-hover:scale-110 transition duration-700" alt="Propiedad InmoVargas">
                            <div class="absolute inset-0 bg-inmo-navy/40 opacity-0 group-hover:opacity-100 transition duration-500 flex items-center justify-center">
                                <i class="fa-brands fa-instagram text-white text-5xl drop-shadow-md"></i>
                            </div>
                        </a>
                    </div>

                    <div class="flex flex-col gap-4 md:gap-6">
                        <a href="https://www.instagram.com/inmovargas.ve/" target="_blank" class="group relative rounded-3xl overflow-hidden shadow-xl border-2 border-white/10 aspect-[4/5] block">
                            <img src="https://images.unsplash.com/photo-1600573472591-ee6b68d14c68?auto=format&fit=crop&w=600&q=80" class="w-full h-full object-cover group-hover:scale-110 transition duration-700" alt="Propiedad InmoVargas">
                            <div class="absolute inset-0 bg-inmo-navy/40 opacity-0 group-hover:opacity-100 transition duration-500 flex items-center justify-center">
                                <i class="fa-brands fa-instagram text-white text-5xl drop-shadow-md"></i>
                            </div>
                        </a>
                        <a href="https://www.instagram.com/inmovargas.ve/" target="_blank" class="group bg-white/5 backdrop-blur-sm rounded-3xl border border-white/10 flex items-center justify-center p-8 aspect-[4/5] shadow-xl hover:bg-white/10 transition block">
                            <div class="text-center transition group-hover:scale-110">
                                <i class="fa-brands fa-instagram text-pink-500 text-5xl mb-4 drop-shadow-lg"></i>
                                <p class="text-white font-bold text-2xl">Ver más</p>
                                <p class="text-slate-300 text-sm mt-2">Visita nuestro perfil</p>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Plataformas -->
    <section id="plataformas" class="scroll-element">
        <div class="text-center mb-16 mt-24 scroll-element">
            <h2 class="text-3xl font-bold text-inmo-navy">CONSIGUENOS EN</h2>
            <div class="w-24 h-1.5 bg-inmo-blue mx-auto rounded-full mt-4"></div>
        </div>

        <div class="split-container">
            <div class="split-panel bg-[#FFE600] flex flex-col items-center justify-center p-12 group">
                <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&w=800&q=60')] bg-cover bg-center opacity-10 group-hover:opacity-20 transition"></div>
                <div class="relative z-10 text-center">
                    <img src="https://http2.mlstatic.com/frontend-assets/ml-web-navigation/ui-navigation/5.21.22/mercadolibre/logo__large_plus.png" alt="Mercado Libre" class="h-12 md:h-16 mb-6 mx-auto drop-shadow-md">
                    <h3 class="text-2xl font-bold text-inmo-navy mb-4 opacity-0 group-hover:opacity-100 translate-y-4 group-hover:translate-y-0 transition-all duration-500">Perfil Verificado</h3>
                    <button class="bg-inmo-navy text-white px-8 py-3 rounded-full font-bold opacity-0 group-hover:opacity-100 translate-y-4 group-hover:translate-y-0 transition-all duration-500 delay-100 hover:scale-105 shadow-xl">
                        Ver Tienda Oficial
                    </button>
                </div>
            </div>

            <div class="split-panel bg-[#00A19B] flex flex-col items-center justify-center p-12 group">
                <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=800&q=60')] bg-cover bg-center opacity-10 group-hover:opacity-20 transition"></div>
                <div class="relative z-10 text-center">
                    <h2 class="text-5xl font-extrabold text-white tracking-tighter mb-6 drop-shadow-md">WASI<span class="text-inmo-navy">.</span></h2>
                    <h3 class="text-2xl font-bold text-white mb-4 opacity-0 group-hover:opacity-100 translate-y-4 group-hover:translate-y-0 transition-all duration-500">Red Inmobiliaria Global</h3>
                    <button class="bg-white text-[#00A19B] px-8 py-3 rounded-full font-bold opacity-0 group-hover:opacity-100 translate-y-4 group-hover:translate-y-0 transition-all duration-500 delay-100 hover:scale-105 shadow-xl">
                        Ver Portafolio Wasi
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Contacto Hero Fuerte -->
    <section id="cta" class="relative py-32 flex items-center justify-center text-center scroll-element">
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1556912172-45b7abe8b7e1?auto=format&fit=crop&w=2000&q=80" alt="Contacto InmoVargas" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-inmo-navy/85 backdrop-blur-sm"></div>
        </div>

        <div class="relative z-10 max-w-3xl px-6 text-white">
            <div class="text-inmo-blue text-3xl md:text-5xl font-extrabold mb-4 drop-shadow-lg tracking-widest">+58 (424) 2565541</div>
            <h2 class="text-4xl md:text-6xl font-bold mb-8 leading-tight">BUSQUEMOS JUNTOS EL LUGAR QUE MERECES</h2>
            <p class="text-xl md:text-2xl text-slate-300 font-light mb-10">¡No pierdas más tiempo buscando propiedades por tu cuenta. Contáctenos y te facilitaremos el proceso!</p>

            <a href="https://wa.me/584242565541" target="_blank" class="inline-block bg-inmo-green hover:opacity-90 text-white font-bold text-lg py-4 px-10 rounded-full transition-all shadow-[0_0_40px_rgba(132,204,22,0.4)] hover:shadow-[0_0_60px_rgba(132,204,22,0.6)] hover:-translate-y-1">
                INICIAR CHAT AHORA
            </a>
        </div>
    </section>

    <!-- Video Embebido -->
    <section class="bg-inmo-navy py-24 border-t border-inmo-blue">
        <div class="max-w-5xl mx-auto px-6 scroll-element">
            <div class="aspect-video w-full rounded-3xl overflow-hidden shadow-2xl border border-white/20 bg-slate-800 flex items-center justify-center relative">
                <i class="fa-solid fa-play text-6xl text-white/50 hover:text-white cursor-pointer transition-colors hover:scale-110 z-10"></i>
                <div class="absolute inset-0 bg-gradient-to-tr from-inmo-blue/40 to-inmo-navy/40"></div>
            </div>
            <p class="text-center text-slate-400 mt-6 font-medium tracking-wide">Descubre nuestro método de trabajo en 2 minutos.</p>
        </div>
    </section>

@endsection

@push('scripts')
    <script>
        document.querySelectorAll('.property-slider').forEach(slider => {
            const slides = slider.querySelectorAll('.slide');
            const dotsContainer = slider.querySelector('.dots-container');

            slides.forEach((_, index) => {
                const dot = document.createElement('div');
                dot.className = `w-1.5 h-1.5 rounded-full transition-all duration-300 ${index === 0 ? 'bg-inmo-navy w-3' : 'bg-slate-300'}`;
                dotsContainer.appendChild(dot);
            });
        });

        function changeSlide(button, direction) {
            const slider = button.closest('.property-slider');
            const slides = slider.querySelectorAll('.slide');
            const dots = slider.querySelectorAll('.dots-container div');

            let currentIndex = Array.from(slides).findIndex(s => s.style.opacity !== '0' && !s.classList.contains('opacity-0'));
            if(currentIndex === -1) currentIndex = 0;

            slides[currentIndex].classList.remove('opacity-100');
            slides[currentIndex].classList.add('opacity-0');
            dots[currentIndex].classList.remove('w-3', 'bg-inmo-navy');
            dots[currentIndex].classList.add('bg-slate-300');

            let nextIndex = currentIndex + direction;
            if (nextIndex >= slides.length) nextIndex = 0;
            if (nextIndex < 0) nextIndex = slides.length - 1;

            slides[nextIndex].classList.remove('opacity-0');
            slides[nextIndex].classList.add('opacity-100');
            dots[nextIndex].classList.remove('bg-slate-300');
            dots[nextIndex].classList.add('w-3', 'bg-inmo-navy');
        }

        function nextSlide(button) { changeSlide(button, 1); }
        function prevSlide(button) { changeSlide(button, -1); }
    </script>
@endpush
