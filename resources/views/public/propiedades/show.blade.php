@extends('layouts.public')

@section('title', $propiedad->title . ' | InmoVargas')

@push('styles')
    <style>
        /* Ocultar barra de scroll para el carrusel horizontal manteniendo la funcionalidad */
        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }
        .scrollbar-hide {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
@endpush

@section('content')

    <!-- Inicializamos Alpine.js en el contenedor principal para controlar la galería -->
    @php
        $firstImage = isset($propiedad->images[0]->is_mock) ? $propiedad->images[0]->image_url : asset('storage/' . $propiedad->images[0]->image_url);
    @endphp

    <div x-data="{
        mainImage: '{{ $firstImage }}',
        lightboxOpen: false,
        images: [
            @foreach($propiedad->images as $img)
                '{{ isset($img->is_mock) ? $img->image_url : asset('storage/' . $img->image_url) }}',
            @endforeach
        ],
        get currentIndex() {
            return this.images.indexOf(this.mainImage);
        },
        openLightbox(img) {
            this.mainImage = img;
            this.lightboxOpen = true;
            document.body.style.overflow = 'hidden'; // Bloquea el scroll del fondo
        },
        closeLightbox() {
            this.lightboxOpen = false;
            document.body.style.overflow = 'auto'; // Restaura el scroll
        },
        next() {
            let idx = (this.currentIndex + 1) % this.images.length;
            this.mainImage = this.images[idx];
        },
        prev() {
            let idx = (this.currentIndex === 0) ? this.images.length - 1 : this.currentIndex - 1;
            this.mainImage = this.images[idx];
        }
    }">

        <!-- Breadcrumb -->
        <div class="bg-inmo-navy pt-32 pb-8">
            <div class="max-w-7xl mx-auto px-6 text-sm text-slate-300 font-medium">
                <a href="{{ route('inicio') }}" class="hover:text-white transition">Inicio</a>
                <span class="mx-2">/</span>
                <a href="{{ route('propiedades.index') }}" class="hover:text-white transition">Propiedades</a>
                <span class="mx-2">/</span>
                <span class="text-white">{{ $propiedad->title }}</span>
            </div>
        </div>

        <!-- Galería de Fotos Desplegadas en Horizontal -->
        <section class="w-full pt-8 pb-4">
            <div class="flex overflow-x-auto gap-4 snap-x snap-mandatory px-6 pb-6 scrollbar-hide">
                <template x-for="(img, index) in images" :key="index">
                    <div @click="openLightbox(img)" class="snap-center shrink-0 w-[85vw] md:w-[60vw] lg:w-[45vw] h-[350px] md:h-[450px] relative rounded-[2rem] overflow-hidden cursor-pointer group shadow-[0_8px_30px_rgb(0,0,0,0.08)]">
                        <img :src="img" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" alt="Propiedad">

                        <!-- Overlay e Icono para indicar que se puede ampliar -->
                        <div class="absolute inset-0 bg-inmo-navy/0 group-hover:bg-inmo-navy/20 transition-colors duration-300 flex items-center justify-center">
                            <div class="bg-black/50 backdrop-blur-md text-white rounded-full w-16 h-16 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-300 scale-90 group-hover:scale-100 shadow-xl border border-white/20">
                                <i class="fa-solid fa-expand text-2xl"></i>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
            <!-- Indicador visual de scroll -->
            <p class="text-center text-xs font-bold text-slate-400 uppercase tracking-widest"><i class="fa-solid fa-arrows-left-right mr-2"></i> Desliza para ver más fotos</p>
        </section>

        <!-- Contenedor Principal a Dos Columnas (Información y Captador) -->
        <section class="max-w-7xl mx-auto px-6 py-12 flex flex-col lg:flex-row gap-12">

            <!-- Columna Izquierda (Detalles de la Propiedad) -->
            <div class="w-full lg:w-2/3">

                <!-- Etiquetas Reubicadas, Título y Dirección -->
                <div class="mb-10">
                    <div class="flex flex-wrap items-center gap-3 mb-5">
                        <span class="bg-inmo-navy text-white text-[11px] font-black px-4 py-1.5 rounded-full uppercase tracking-widest shadow-sm">
                            {{ str_replace('_', ' ', $propiedad->transaction_type) }}
                        </span>
                        <span class="bg-inmo-green/10 text-inmo-green border border-inmo-green/20 text-[11px] font-black px-4 py-1.5 rounded-full uppercase tracking-widest shadow-sm">
                            DISPONIBLE
                        </span>
                    </div>

                    <h1 class="text-3xl md:text-5xl font-display font-bold text-inmo-navy mb-4 leading-tight">{{ $propiedad->title }}</h1>
                    <p class="text-lg text-slate-500 mb-8"><i class="fa-solid fa-location-dot text-inmo-blue mr-2"></i> {{ $propiedad->address }}</p>

                    <!-- Resumen de Características (Alineación Perfecta) -->
                    <div class="flex items-center justify-between bg-white p-6 md:p-8 rounded-[2rem] border border-slate-100 shadow-[0_8px_30px_rgb(0,0,0,0.04)] mb-12">
                        <!-- Habitaciones -->
                        <div class="flex flex-col lg:flex-row items-center gap-3 w-1/3 justify-center text-center lg:text-left">
                            <div class="w-12 h-12 md:w-14 md:h-14 rounded-full bg-inmo-blue/10 flex items-center justify-center text-inmo-blue text-xl md:text-2xl shrink-0"><i class="fa-solid fa-bed"></i></div>
                            <div class="flex flex-col justify-center">
                                <p class="text-[10px] md:text-xs text-slate-400 font-bold uppercase tracking-wider mb-1 leading-none">Habitaciones</p>
                                <p class="text-lg md:text-xl font-bold text-inmo-navy leading-none mt-1">{{ $propiedad->bedrooms }}</p>
                            </div>
                        </div>

                        <div class="w-px h-12 bg-slate-200"></div>

                        <!-- Baños -->
                        <div class="flex flex-col lg:flex-row items-center gap-3 w-1/3 justify-center text-center lg:text-left">
                            <div class="w-12 h-12 md:w-14 md:h-14 rounded-full bg-inmo-blue/10 flex items-center justify-center text-inmo-blue text-xl md:text-2xl shrink-0"><i class="fa-solid fa-bath"></i></div>
                            <div class="flex flex-col justify-center">
                                <p class="text-[10px] md:text-xs text-slate-400 font-bold uppercase tracking-wider mb-1 leading-none">Baños</p>
                                <p class="text-lg md:text-xl font-bold text-inmo-navy leading-none mt-1">{{ $propiedad->bathrooms + 0 }}</p>
                            </div>
                        </div>

                        <div class="w-px h-12 bg-slate-200"></div>

                        <!-- Área Total -->
                        <div class="flex flex-col lg:flex-row items-center gap-3 w-1/3 justify-center text-center lg:text-left">
                            <div class="w-12 h-12 md:w-14 md:h-14 rounded-full bg-inmo-blue/10 flex items-center justify-center text-inmo-blue text-xl md:text-2xl shrink-0"><i class="fa-solid fa-ruler-combined"></i></div>
                            <div class="flex flex-col justify-center">
                                <p class="text-[10px] md:text-xs text-slate-400 font-bold uppercase tracking-wider mb-1 leading-none">Área Total</p>
                                <p class="text-lg md:text-xl font-bold text-inmo-navy leading-none mt-1">{{ $propiedad->total_area }} m²</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Descripción -->
                <div class="mb-10">
                    <h3 class="text-2xl font-display font-bold text-inmo-navy mb-4">Descripción de la Propiedad</h3>
                    <div class="text-slate-600 leading-relaxed space-y-4">
                        {!! nl2br(e($propiedad->description)) !!}
                    </div>
                </div>

                <!-- Características Adicionales -->
                @if($propiedad->other_features)
                    <div class="mb-10">
                        <h3 class="text-2xl font-display font-bold text-inmo-navy mb-4">Atributos Extra</h3>
                        <div class="bg-inmo-blue/5 border border-inmo-blue/10 rounded-2xl p-6">
                            <p class="text-slate-700 leading-relaxed">
                                {!! nl2br(e($propiedad->other_features)) !!}
                            </p>
                        </div>
                    </div>
                @endif

            </div>

            <!-- Columna Derecha (Tarjeta Sticky del Asesor y Precio) -->
            <div class="w-full lg:w-1/3">
                <div class="sticky top-28 bg-white rounded-[2rem] shadow-[0_4px_25px_rgb(0,0,0,0.06)] border border-slate-100 p-6">

                    <!-- Precio -->
                    <div class="text-left mb-6">
                        <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-1">Precio</p>
                        <h2 class="text-4xl font-display font-black text-inmo-navy break-words">
                            ${{ number_format($propiedad->price, 0, ',', '.') }}
                        </h2>
                        @if($propiedad->price_note)
                            <p class="text-inmo-blue font-semibold text-xs mt-1">{{ $propiedad->price_note }}</p>
                        @endif
                    </div>

                    <hr class="border-slate-100 mb-6">

                    <!-- Datos del Captador Compactos -->
                    <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-3">Captador</p>

                    <!-- Enlace al Perfil del Asesor (Clickeable y sutil) -->
                    <a href="#" class="flex items-center gap-3 mb-6 group transition-all duration-300 bg-slate-50 p-3 rounded-2xl hover:bg-inmo-blue/5 border border-slate-100 hover:border-inmo-blue/20">
                        <div class="relative w-12 h-12 rounded-full border-2 border-white shadow-sm overflow-hidden shrink-0">
                            <img src="{{ $propiedad->user->avatar ?? 'https://ui-avatars.com/api/?name='.urlencode($propiedad->user->full_name) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        </div>
                        <div class="overflow-hidden">
                            <h4 class="text-base font-bold text-inmo-navy group-hover:text-inmo-blue transition-colors duration-300 truncate">{{ $propiedad->user->full_name }}</h4>
                            <p class="text-inmo-blue text-[11px] mt-0.5 font-semibold group-hover:underline">Ver perfil <i class="fa-solid fa-arrow-right text-[9px] ml-0.5"></i></p>
                        </div>
                    </a>

                    <!-- CTA WhatsApp Dinámico -->
                    @php
                        $mensajeWa = "Hola " . $propiedad->user->full_name . ", vengo de la web de InmoVargas y estoy interesado en la propiedad: " . $propiedad->title . " (Ref: " . $propiedad->id . "). ¿Me podrías dar más información?";
                        $urlWa = "https://wa.me/" . $propiedad->user->phone . "?text=" . urlencode($mensajeWa);
                    @endphp

                    <a href="{{ $urlWa }}" target="_blank" class="w-full bg-inmo-green hover:opacity-90 text-white font-bold py-3.5 rounded-xl transition-all shadow-[0_0_15px_rgba(132,204,22,0.3)] hover:shadow-[0_0_20px_rgba(132,204,22,0.5)] flex justify-center items-center gap-2 text-base">
                        <i class="fa-brands fa-whatsapp text-xl"></i> Contactar
                    </a>

                    <p class="text-center text-[11px] text-slate-400 mt-3">Responderemos al instante.</p>
                </div>
            </div>

        </section>

        <!-- LIGHTBOX (MODAL) PANTALLA COMPLETA (TELEPORTADO AL BODY PARA EVITAR CONFLICTOS) -->
        <template x-teleport="body">
            <div x-show="lightboxOpen"
                 style="display: none; z-index: 999999; background-color: rgba(0, 0, 0, 0.85); backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px);"
                 class="fixed inset-0 flex flex-col justify-center items-center"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0">

                <!-- Capa invisible para cerrar al hacer clic afuera de la imagen -->
                <div @click="closeLightbox()" class="absolute inset-0 cursor-zoom-out" style="z-index: 100000;"></div>

                <!-- Botón Cerrar Superior "X" -->
                <button @click="closeLightbox()" style="z-index: 100001;" class="absolute top-6 right-6 lg:top-10 lg:right-10 w-12 h-12 bg-white/10 hover:bg-white/30 backdrop-blur-md rounded-full flex items-center justify-center text-white transition-all text-2xl focus:outline-none shadow-[0_0_15px_rgba(0,0,0,0.5)] border border-white/20">
                    <i class="fa-solid fa-xmark"></i>
                </button>

                <!-- Contenedor Central de Imagen -->
                <div style="z-index: 100001;" class="relative w-full max-w-6xl px-4 md:px-16 flex items-center justify-center h-[85vh] pointer-events-none">

                    <!-- Imagen centrada -->
                    <img :src="mainImage" @click.stop="" class="max-w-full max-h-full object-contain shadow-2xl pointer-events-auto rounded-xl ring-1 ring-white/10">

                    <!-- Flechas Navegación -->
                    <div x-show="images.length > 1" class="pointer-events-auto">
                        <button @click.stop="prev()" class="absolute left-4 lg:left-0 top-1/2 -translate-y-1/2 w-14 h-14 bg-white/10 hover:bg-white/30 backdrop-blur-md text-white rounded-full flex items-center justify-center transition-all focus:outline-none ring-1 ring-white/20 shadow-lg">
                            <i class="fa-solid fa-chevron-left text-xl"></i>
                        </button>
                        <button @click.stop="next()" class="absolute right-4 lg:right-0 top-1/2 -translate-y-1/2 w-14 h-14 bg-white/10 hover:bg-white/30 backdrop-blur-md text-white rounded-full flex items-center justify-center transition-all focus:outline-none ring-1 ring-white/20 shadow-lg">
                            <i class="fa-solid fa-chevron-right text-xl"></i>
                        </button>
                    </div>
                </div>

                <!-- Contador Abajo -->
                <div style="z-index: 100001;" class="text-white mt-6 font-medium tracking-widest text-sm bg-black/60 px-5 py-2 rounded-full backdrop-blur-md border border-white/10">
                    <span x-text="currentIndex + 1"></span> / <span x-text="images.length"></span>
                </div>

                <!-- Eventos de Teclado -->
                <div @keydown.window.escape="closeLightbox()"
                     @keydown.window.arrow-right="if(lightboxOpen) next()"
                     @keydown.window.arrow-left="if(lightboxOpen) prev()"></div>
            </div>
        </template>

    </div> <!-- Fin del x-data principal de Alpine -->

@endsection
