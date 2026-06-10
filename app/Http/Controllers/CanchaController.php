<?php

namespace App\Http\Controllers;

use App\Models\Cancha;
use Illuminate\Http\Request;

class CanchaController extends Controller
{
    /**
     * Mostrar la lista de canchas con filtros
     */
    public function index(Request $request)
    {
        $query = Cancha::query();

        // Filtro por búsqueda de texto
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%");
        }

        // Filtro por tipo de deporte
        if ($request->filled('sport_type')) {
            $query->where('sport_type', $request->input('sport_type'));
        }

        // Filtro por tipo de grass
        if ($request->filled('grass_type')) {
            $query->where('grass_type', $request->input('grass_type'));
        }

        // Filtro por disponibilidad
        if ($request->filled('availability')) {
            $query->where('availability_status', $request->input('availability'));
        }

        // Filtro por rango de precios
        if ($request->filled('price_min') && $request->filled('price_max')) {
            $minPrice = (float) $request->input('price_min');
            $maxPrice = (float) $request->input('price_max');
            $query->whereBetween('price_per_hour', [$minPrice, $maxPrice]);
        }

        // Filtro por servicios
        if ($request->filled('services')) {
            $services = $request->input('services');
            
            if (in_array('illumination', $services)) {
                $query->where('has_lighting', true);
            }
            if (in_array('dressing_rooms', $services)) {
                $query->where('has_dressing_rooms', true);
            }
            if (in_array('parking', $services)) {
                $query->where('has_parking', true);
            }
            if (in_array('stands', $services)) {
                $query->where('has_stands', true);
            }
        }

        // Ordenamiento
        $sortBy = $request->input('sort_by', 'name');
        $sortOrder = $request->input('sort_order', 'asc');
        
        if (in_array($sortBy, ['name', 'price_per_hour', 'rating', 'distance'])) {
            $query->orderBy($sortBy, $sortOrder);
        }

        // Paginación
        $canchas = $query->paginate(12);

        // Obtener filtros disponibles para el formulario
        $sports = Cancha::distinct()->pluck('sport_type');
        $grassTypes = Cancha::distinct()->pluck('grass_type');
        $priceRange = Cancha::selectRaw('MIN(price_per_hour) as min, MAX(price_per_hour) as max')->first();

        return view('canchas.index', [
            'canchas' => $canchas,
            'sports' => $sports,
            'grassTypes' => $grassTypes,
            'priceRange' => $priceRange,
            'filters' => $request->all(),
        ]);
    }

    /**
     * Mostrar una cancha específica
     */
    public function show(Cancha $cancha)
    {
        return view('canchas.show', compact('cancha'));
    }

    /**
     * API para búsqueda en tiempo real
     */
    public function search(Request $request)
    {
        $query = Cancha::query();

        if ($request->filled('q')) {
            $search = $request->input('q');
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%");
        }

        if ($request->filled('sport_type')) {
            $query->where('sport_type', $request->input('sport_type'));
        }

        if ($request->filled('availability')) {
            $query->where('availability_status', $request->input('availability'));
        }

        $canchas = $query->limit(10)->get();

        return response()->json($canchas);
    }
}
