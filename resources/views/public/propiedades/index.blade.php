@extends('layouts.public')

@section('title', 'Catálogo de Propiedades | InmoVargas')

@section('content')
    <!-- Cabecera Pequeña -->
    <section class="relative pt-32 pb-12 bg-inmo-navy">
        <div class="relative z-10 text-center px-6 max-w-4xl mx-auto">
            <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-4 tracking-tight">
                Encuentra tu próximo hogar
            </h1>
            <p class="text-lg text-slate-300 font-light">Explora nuestro inventario completo en Caracas y La Guaira.</p>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-6 py-12 flex flex-col md:flex-row gap-8">

        <!-- Sidebar de Filtros (Izquierda) -->
        <aside class="w-full md:w-1/4">
            <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 sticky top-28">
                <h3 class="text-xl font-bold text-inmo-navy mb-6">Filtros Búsqueda</h3>

                <form action="{{ route('propiedades.index') }}" method="GET" class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Operación</label>
                        <select name="transaction_type" class="w-full bg-slate-50 text-slate-700 px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:border-inmo-blue focus:ring-1 focus:ring-inmo-blue appearance-none">
                            <option value="">Todas</option>
                            <option value="venta" request('transaction_type') == 'venta' ? 'selected' : ''>Venta</option>
                            <option value="alquiler" request('transaction_type') == 'alquiler' ? 'selected' : ''>Alquiler Fijo</option>
                            <option value="alquiler_vacacional" request('transaction_type') == 'alquiler_vacacional' ? 'selected' : ''>Vacacional</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Tipo de Inmueble</label>
                        <select name="property_type" class="w-full bg-slate-50 text-slate-700 px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:border-inmo-blue focus:ring-1 focus:ring-inmo-blue appearance-none">
                            <option value="">Cualquiera</option>
                            <option value="apartamento" request('property_type') == 'apartamento' ? 'selected' : ''>Apartamento</option>
                            <option value="casa" request('property_type') == 'casa' ? 'selected' : ''>Casa / Quinta</option>
                            <option value="local" request('property_type') == 'local' ? 'selected' : ''>Local Comercial</option>
                        </select>
                    </div>

                    <button type="submit" class="w-full bg-inmo-blue hover:bg-opacity-90 text-white font-bold py-3 px-6 rounded-xl transition-all shadow-md mt-4">
                        Aplicar Filtros
                    </button>
                </form>
            </div>
        </aside>

        <!-- Grid de Resultados (Derecha) -->
        <div class="w-full md:w-3/4">
            <div class="mb-6 text-slate-500 font-medium">
                Mostrando {{ $propiedades->count() }} resultados
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-8">
                @forelse($propiedades as$propiedad)
                    <!-- Tarjeta de Propiedad Dinámica -->
                    <div class="group bg-white rounded-[2rem] p-3 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 border border-slate-100 flex flex-col">
                        <div class="relative h-60 rounded-3xl overflow-hidden property-slider">

                            <!-- Bucle de Imágenes -->
                            @if($propiedad->images->count() > 0)
                                @foreach($propiedad->images as $index =>$image)
                                    <img src="{{ asset('storage/' . $image->image_url) }}" class="slide absolute inset-0 w-full h-full object-cover transition-opacity duration-500 {{ $index === 0 ? 'opacity-100' : 'opacity-0' }}">
                                @endforeach
                            @else
                                <!-- Placeholder si no hay fotos -->
                                <img src="https://via.placeholder.com/800x600?text=Sin+Imagen" class="slide absolute inset-0 w-full h-full object-cover opacity-100">
                            @endif

                            <div class="absolute top-4 left-4 z-10">
                                <span class="bg-inmo-navy text-white text-xs font-bold px-3 py-1.5 rounded-full shadow-md uppercase">
                                    {{ str_replace('_', ' ', $propiedad->transaction_type) }}
                                </span>
                            </div>

                            @if($propiedad->images->count() > 1)
                                <button class="absolute left-2 top-1/2 -translate-y-1/2 w-8 h-8 bg-white/70 backdrop-blur rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity z-10 hover:bg-white text-inmo-navy shadow" onclick="prevSlide(this)"><i class="fa-solid fa-chevron-left text-sm"></i></button>
                                <button class="absolute right-2 top-1/2 -translate-y-1/2 w-8 h-8 bg-white/70 backdrop-blur rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity z-10 hover:bg-white text-inmo-navy shadow" onclick="nextSlide(this)"><i class="fa-solid fa-chevron-right text-sm"></i></button>
                                <div class="absolute bottom-3 left-1/2 -translate-x-1/2 flex gap-1.5 z-10 dots-container"></div>
                            @endif
                        </div>

                        <div class="p-5 flex-grow flex flex-col justify-between">
                            <div>
                                <div class="text-2xl font-bold text-inmo-navy mb-1">
                                    ${{ number_format($propiedad->price, 0, ',', '.') }}
                                    @if($propiedad->price_note)
                                        <span class="text-xs font-normal text-slate-400 align-middle">{{ $propiedad->price_note }}</span>
                                    @endif
                                </div>
                                <h3 class="text-lg font-bold text-slate-800 leading-tight line-clamp-1">{{ $propiedad->title }}</h3>
                                <p class="text-slate-500 text-sm mt-2 line-clamp-1"><i class="fa-solid fa-location-dot text-inmo-blue mr-1"></i> {{ $propiedad->address }}</p>
                            </div>
                            <div class="flex items-center gap-4 text-sm font-semibold text-slate-600 bg-slate-50 p-3 rounded-2xl mt-4">
                                <span class="flex items-center gap-2"><i class="fa-solid fa-bed text-inmo-blue"></i> {{ $propiedad->bedrooms }} Habs</span>
                                <div class="w-px h-4 bg-slate-300"></div>
                                <span class="flex items-center gap-2"><i class="fa-solid fa-bath text-inmo-blue"></i> {{ $propiedad->bathrooms + 0 }} Baños</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-1 md:col-span-2 text-center py-12">
                        <i class="fa-regular fa-folder-open text-4xl text-slate-300 mb-4"></i>
                        <h4 class="text-xl font-bold text-slate-700">No encontramos propiedades</h4>
                        <p class="text-slate-500">Prueba ajustando los filtros de búsqueda.</p>
                    </div>
                @endforelse
            </div>

            <!-- Paginación de Laravel (Requiere publicar vistas de paginación para Tailwind) -->
            <div class="mt-12">
                {{ $propiedades->links() }}
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        // La lógica de Slider Interno se hereda del Layout, pero asegúrate de inicializar los dots aquí
        document.querySelectorAll('.property-slider').forEach(slider => {
            const slides = slider.querySelectorAll('.slide');
            const dotsContainer = slider.querySelector('.dots-container');
            if(dotsContainer) {
                slides.forEach((_, index) => {
                    const dot = document.createElement('div');
                    dot.className = `w-1.5 h-1.5 rounded-full transition-all duration-300 ${index === 0 ? 'bg-white w-3' : 'bg-white/50'}`;
                    dotsContainer.appendChild(dot);
                });
            }
        });
    </script>
@endpush
