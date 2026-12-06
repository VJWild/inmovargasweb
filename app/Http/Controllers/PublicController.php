<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\User;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function inicio()
    {
        // Traemos las últimas 6 propiedades destacadas
        $destacadas = Property::with('images')->latest()->take(6)->get();
        // Traemos a los asesores activos para el slider
        $asesores = User::where('role', 'asesor')->where('is_active', true)->get();

        return view('public.inicio', compact('destacadas', 'asesores'));
    }

    public function propiedades(Request $request)
    {
        $query = Property::with('images')->where('status', 'disponible');

        // Lógica simple de filtros (si el usuario busca por tipo o transacción)
        if ($request->filled('transaction_type')) {
            $query->where('transaction_type', $request->transaction_type);
        }
        if ($request->filled('property_type')) {
            $query->where('property_type', $request->property_type);
        }

        // Paginamos de 12 en 12
        $propiedades = $query->latest()->paginate(12);

        return view('public.propiedades.index', compact('propiedades'));
    }

    public function remodelaciones()
    {
        return view('public.remodelaciones');
    }

    public function inmotips()
    {
        return view('public.inmotips');
    }

    public function asesores()
    {
        $asesores = User::where('role', 'asesor')->where('is_active', true)->get();
        return view('public.asesores', compact('asesores'));
    }

    public function contacto()
    {
        return view('public.contacto');
    }

    public function show($id)
    {
        // Intenta buscar la propiedad real en la base de datos
        $propiedad = Property::with(['images', 'user'])->find($id);

        // Si no la encuentra (porque la BDD está vacía), inyectamos datos de prueba para el diseño
        if (!$propiedad) {
            $propiedad = (object)[
                'id' => $id,
                'title' => 'Espectacular Quinta con Vista al Mar',
                'transaction_type' => 'venta',
                'property_type' => 'casa',
                'price' => 149000,
                'price_note' => 'Negociable',
                'bedrooms' => 5,
                'bathrooms' => 5.5,
                'total_area' => 450,
                'description' => 'Exclusiva propiedad ubicada en una de las mejores zonas de Caraballeda. Cuenta con acabados de lujo en mármol, amplios ventanales panorámicos que permiten iluminación natural durante todo el día. El área social externa incluye piscina de agua salada, parrillera y un jardín de fácil mantenimiento. Perfecta como vivienda principal o inversión vacacional.',
                'other_features' => 'Tanque subterráneo de 20.000 lts, planta eléctrica 100%, cerco eléctrico perimetral, estacionamiento para 4 vehículos techados y cuarto de servicio independiente.',
                'address' => 'Los Corales, Caraballeda',
                'latitude' => 10.612,
                'longitude' => -66.865,
                'images' => collect([
                    (object)['image_url' => 'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=1200&q=80', 'is_mock' => true],
                    (object)['image_url' => 'https://images.unsplash.com/photo-1600607687920-4e2a09cf159d?auto=format&fit=crop&w=1200&q=80', 'is_mock' => true],
                    (object)['image_url' => 'https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?auto=format&fit=crop&w=1200&q=80', 'is_mock' => true],
                    (object)['image_url' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1200&q=80', 'is_mock' => true],
                ]),
                'user' => (object)[
                    'full_name' => 'Carlos Vargas',
                    'role' => 'Director Comercial',
                    'phone' => '584242565541',
                    'avatar' => 'https://randomuser.me/api/portraits/men/32.jpg',
                    'medals' => [
                        ['title' => 'Top Ventas 2026', 'icon' => 'fa-solid fa-trophy']
                    ]
                ]
            ];
        }

        return view('public.propiedades.show', compact('propiedad'));
    }

}
