<?php
namespace App\Http\Controllers\Servicios;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Servicios\FotoServicio;
use App\Models\Servicios\Servicio;

class FotoServicioController extends Controller
{
    public function index($id)
    {
        $servicio = Servicio::findOrFail($id);
        $fotos = $servicio->fotos;
        return view('servicios.fotos.index', compact('servicio', 'fotos'));
    }

    public function create($id)
    {
        $servicio = Servicio::findOrFail($id);
        return view('servicios.fotos.create', compact('servicio'));
    }

    public function store(Request $request, $id)
{
    try {
        $request->validate([
            'imagen' => 'required|image|mimes:jpeg,png,jpg,gif',
        ]);

        $path = $request->file('imagen')->store('fotos_servicio', 'public');

        $foto = FotoServicio::create([
            'id_servicio' => $id,
            'imagen' => $path,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Foto subida exitosamente',
            'redirect' => route('fotos_servicio.index', $id)
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error al subir la foto: ' . $e->getMessage()
        ], 500);
    }
}
    public function storeHold(Request $request, $id)
    {
        $request->validate([
            'imagen' => 'required|image|mimes:jpeg,png,jpg,gif',
        ]);

/*         $path = $request->file('imagen')->store('public/fotos_servicio'); */
        $path = $request->file('imagen')->store('fotos_servicio', 'public');


        FotoServicio::create([
            'id_servicio' => $id,
            'imagen' => $path,
        ]);

        return redirect()->route('fotos_servicio.index', $id)->with('success', 'Foto subida exitosamente.');
    }

    public function destroy($id)
    {
        $foto = FotoServicio::findOrFail($id);
        Storage::delete($foto->imagen);
        $foto->delete();

        return redirect()->back()->with('success', 'Foto eliminada exitosamente.');
    }
}
