<?php
namespace App\Http\Controllers\Tecnicos;

use App\Http\Controllers\Controller;
use App\Models\Tecnicos\Tecnico;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;


class TecnicoController extends Controller
{
    public function index()
    {
        $tecnicos = Tecnico::all();
        return view('tecnicos.index', compact('tecnicos'));
    }

    public function create()
    {
        return view('tecnicos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required',
            'telefono' => 'required',
            'email' => 'required|email|unique:tecnicos',
            'especialidad' => 'required',
            'activo' => 'required|boolean'
        ]);

        Tecnico::create($request->all());
        return redirect()->route('tecnicos.index')->with('success', 'Técnico creado exitosamente');
    }

    public function show(Tecnico $tecnico)
    {
        $tecnico->load(['servicios' => function($query) {
            $query->orderBy('fecha_servicio', 'desc');
        }]);

        return view('tecnicos.show', compact('tecnico'));
    }

    public function edit(Tecnico $tecnico)
    {
        return view('tecnicos.edit', compact('tecnico'));
    }

    public function update(Request $request, Tecnico $tecnico)
    {
        $request->validate([
            'nombre' => 'required',
            'telefono' => 'required',
            'email' => 'required|email|unique:tecnicos,email,'.$tecnico->id_tecnico.',id_tecnico',
            'especialidad' => 'required',
            'activo' => 'required|boolean'
        ]);

        $tecnico->update($request->all());
        return redirect()->route('tecnicos.index')->with('success', 'Técnico actualizado exitosamente');
    }

    public function destroy(Tecnico $tecnico)
    {
        // Verificar si el técnico tiene servicios asociados
        if ($tecnico->servicios()->exists()) {
            return redirect()->route('tecnicos.index')
                ->with('toast_error', 'No se puede eliminar el técnico porque tiene servicios asociados');
        }
        $tecnico->delete();
        // return redirect()->route('tecnicos.index')->with('success', 'Técnico eliminado exitosamente');
        return redirect()->route('tecnicos.index')
        ->with('toast_success', 'Técnico eliminado exitosamente');
    }

    public function showSignaturePad($id)
{
    $tecnico = Tecnico::findOrFail($id);
    return view('tecnicos.firma', compact('tecnico'));
}

public function saveSignature(Request $request, $id)
{
    try {
        Log::info('Iniciando guardado de firma para técnico: ' . $id);
        
        $request->validate([
            'signature' => 'required|string',
        ]);

        $tecnico = Tecnico::findOrFail($id);
        
        // Decodificar la imagen base64
        $signature = $request->input('signature');
        
        // Verificar que la cadena base64 es válida
        if (strpos($signature, 'data:image/png;base64,') === false) {
            throw new \Exception('Formato de firma inválido');
        }

        // Limpiar la cadena base64
        $signature = str_replace('data:image/png;base64,', '', $signature);
        $signature = str_replace(' ', '+', $signature);
        
        // Decodificar la imagen
        $signatureData = base64_decode($signature);
        
        if ($signatureData === false) {
            throw new \Exception('Error al decodificar la firma');
        }

        // Crear nombre del archivo
        $filename = 'firma_tecnico_' . $id . '_' . time() . '.png';
        
        // Asegurar que el directorio existe
        $path = storage_path('app/public/firmas_tecnicos');
        if (!File::exists($path)) {
            File::makeDirectory($path, 0775, true);
        }

        // Guardar el archivo
        if (!File::put($path . '/' . $filename, $signatureData)) {
            throw new \Exception('Error al guardar el archivo de firma');
        }

        // Actualizar el registro del técnico
        $tecnico->firma = $filename;
        $tecnico->save();

        Log::info('Firma guardada exitosamente: ' . $filename);

        return response()->json([
            'success' => true,
            'message' => 'Firma guardada correctamente',
            'filename' => $filename
        ]);

    } catch (\Exception $e) {
        Log::error('Error al guardar la firma: ' . $e->getMessage());
        
        return response()->json([
            'success' => false,
            'message' => 'Error al guardar la firma: ' . $e->getMessage()
        ], 500);
    }
}
}
