<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Destino;
use App\Models\LogAdmin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DestinoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Destino::query();

        // Búsqueda
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nombre', 'like', "%{$search}%")
                  ->orWhere('pais', 'like', "%{$search}%")
                  ->orWhere('categoria', 'like', "%{$search}%");
            });
        }

        // Filtro por estado
        if ($request->has('estado')) {
            $query->where('estado', $request->estado);
        }

        $destinos = $query->withCount('reservas')->orderBy('created_at', 'desc')->paginate(10);

        return view('admin.destinos.index', compact('destinos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.destinos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'pais' => 'required|string|max:255',
            'categoria' => 'nullable|string|max:255',
            'descripcion' => 'required|string',
            'precio' => 'required|numeric|min:0',
            'puntuacion' => 'nullable|numeric|min:0|max:5',
            'imagen_principal' => 'nullable|image|max:2048',
            'estado' => 'required|boolean',
        ]);

        if ($request->hasFile('imagen_principal')) {
            $validated['imagen_principal'] = $request->file('imagen_principal')->store('destinos', 'public');
        }

        $destino = Destino::create($validated);

        // Registrar log
        $this->registrarLog('create', "Creó el destino: {$destino->nombre}");

        return redirect()->route('admin.destinos.index')
                        ->with('success', 'Destino creado exitosamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(Destino $destino)
    {
        $destino->load(['fotos', 'reservas.usuario', 'viajes']);
        return view('admin.destinos.show', compact('destino'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Destino $destino)
    {
        return view('admin.destinos.edit', compact('destino'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Destino $destino)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'pais' => 'required|string|max:255',
            'categoria' => 'nullable|string|max:255',
            'descripcion' => 'required|string',
            'precio' => 'required|numeric|min:0',
            'puntuacion' => 'nullable|numeric|min:0|max:5',
            'imagen_principal' => 'nullable|image|max:2048',
            'estado' => 'required|boolean',
        ]);

        if ($request->hasFile('imagen_principal')) {
            // Eliminar imagen anterior
            if ($destino->imagen_principal) {
                Storage::disk('public')->delete($destino->imagen_principal);
            }
            $validated['imagen_principal'] = $request->file('imagen_principal')->store('destinos', 'public');
        }

        $destino->update($validated);

        // Registrar log
        $this->registrarLog('update', "Actualizó el destino: {$destino->nombre}");

        return redirect()->route('admin.destinos.index')
                        ->with('success', 'Destino actualizado exitosamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Destino $destino)
    {
        $nombre = $destino->nombre;

        // Eliminar imagen
        if ($destino->imagen_principal) {
            Storage::disk('public')->delete($destino->imagen_principal);
        }

        $destino->delete();

        // Registrar log
        $this->registrarLog('delete', "Eliminó el destino: {$nombre}");

        return redirect()->route('admin.destinos.index')
                        ->with('success', 'Destino eliminado exitosamente');
    }

    /**
     * Registrar log de administrador
     */
    private function registrarLog($accion, $descripcion)
    {
        LogAdmin::create([
            'admin_id' => Auth::id(),
            'accion' => $accion,
            'descripcion' => $descripcion,
            'ip' => request()->ip(),
        ]);
    }
}
