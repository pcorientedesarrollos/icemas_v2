<?php

namespace App\Http\Controllers\Servicios;

use App\Http\Controllers\Controller;
use App\Models\Clientes\Cliente;
use App\Models\Clientes\Sucursal;
use App\Models\Equipos\Equipo;
use App\Models\Equipos\EquipoSucursal;
use App\Models\Servicios\Servicio;
use App\Models\Servicios\TipoServicio;
use App\Models\Tecnicos\Tecnico;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use App\Models\Equipos\Marca;
use App\Models\Equipos\TipoEquipo;

class ServicioController extends Controller
{

    public function index(Request $request)
    {
        // Si no hay parámetros en la URL, redirigir con valores por defecto
        if (!$request->hasAny(['busqueda', 'anio', 'mes', 'estado'])) {
            return redirect()->route('servicios.index', [
                'anio' => now()->year,
                'mes' => now()->month
            ]);
        }

        $query = Servicio::query()->with(['equipo', 'cliente', 'sucursal']);

        // Establecer valores por defecto para año y mes si no hay filtros
        $anio = $request->input('anio', now()->year);
        $mes = $request->input('mes', now()->month);

        // Si hay filtros aplicados
        $hasFilters = $request->hasAny(['busqueda', 'anio', 'mes', 'estado']);

        // Filtro de búsqueda unificada (Cliente, Folio, Equipo, No. Serie, Detalle)
        if ($request->filled('busqueda')) {
            $search = $request->busqueda;
            $query->where(function ($q) use ($search) {
                // Buscar en folio e ID
                $q->where('folio', 'like', '%'.$search.'%')
                  ->orWhere('id_servicio', 'like', '%'.$search.'%')
                  // Buscar en cliente
                  ->orWhereHas('cliente', function ($subQ) use ($search) {
                      $subQ->where('nombre', 'like', '%'.$search.'%');
                  })
                  // Buscar en equipo
                  ->orWhereHas('equipo', function ($subQ) use ($search) {
                      $subQ->where('nombre', 'like', '%'.$search.'%')
                           ->orWhere('serie', 'like', '%'.$search.'%');
                  })
                  // Buscar en detalle de trabajo
                  ->orWhere('detalle_trabajo', 'like', '%'.$search.'%')
                  ->orWhere('descripcion', 'like', '%'.$search.'%');
            });
        }

        // Filtro por año (aplicar por defecto el año actual)
        if ($anio) {
            $query->whereYear('fecha_servicio', $anio);
        }

        // Filtro por mes (aplicar por defecto el mes actual)
        if ($mes) {
            $query->whereMonth('fecha_servicio', $mes);
        }

        // Filtro por estado
        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        $query->orderBy('fecha_servicio', 'desc');
        $servicios = $query->paginate(25)->withQueryString();

        return view('servicios.index', compact('servicios'));
    }

    public function create()
    {
        $equipos_sucursal = EquipoSucursal::all();
        $tecnicos = Tecnico::all();
        $tipos_servicio = TipoServicio::all();
        $clientes = Cliente::orderBy('nombre')->get();
         $marcas = Marca::all();
        $tipos_equipo = TipoEquipo::all();
        return view('servicios.create', compact('equipos_sucursal', 'tecnicos', 'tipos_servicio', 'clientes', 'marcas', 'tipos_equipo'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_cliente' => 'required',
            'id_sucursal' => 'required',
            'id_equipo' => 'required',
            'descripcion' => 'required|string',
            'detalle_trabajo' => 'nullable|string',
            'folio' => 'required|string',
            'estado' => 'required|string',
        ]);

        // Crear un array con todos los datos del request
        $data = $request->all();

        // Agregar el ID del usuario autenticado al campo lastUser
        $data['lastUser_id'] = Auth::id();

        // Crear el servicio con todos los datos
        Servicio::create($data);

        return redirect()->route('servicios.index')->with('success', 'Servicio agregado correctamente');
    }

    public function show($servicio)
    {
        $servicio = Servicio::where('id_servicio', $servicio)->with(['equipo.marca', 'cliente', 'sucursal', 'tecnico', 'tipoServicio', 'fotos'])->first();
        $firma = User::where('id', Auth::id())->first();

        return view('servicios.show', compact('servicio', 'firma'));
    }

    public function edit($servicio)
    {
        $servicio = Servicio::where('id_servicio', $servicio)->with('lastModifiedBy')->first();
        $tecnicos = Tecnico::all();
        $tipos_servicio = TipoServicio::all();
        $clientes = Cliente::orderBy('nombre')->get();
        $sucursales = Sucursal::where('id_cliente', $servicio->id_cliente)->get();
        $equipos = Equipo::where('id_sucursal', $servicio->id_sucursal)->get();

        return view('servicios.edit', compact('servicio', 'tecnicos', 'tipos_servicio', 'clientes', 'sucursales', 'equipos'));
    }

    public function update(Request $request, $servicio)
    {
        try {
            $servicio = Servicio::where('id_servicio', $servicio)->firstOrFail();

            $request->validate([
                'id_cliente' => 'required',
                'id_sucursal' => 'required',
                'id_equipo' => 'required',
                'descripcion' => 'required|string',
                'detalle_trabajo' => 'nullable|string',
                'folio' => 'required|string',
                'estado' => 'required|string',
            ]);

            // Crear un array con todos los datos del request
            $data = $request->all();

            // Agregar el ID del usuario autenticado al campo lastUser
            $data['lastUser_id'] = Auth::id();

            // Actualizar el servicio
            $servicio->update($data);

            return redirect()->route('servicios.index')
                ->with('success', 'Servicio actualizado correctamente');

        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Error al actualizar el servicio: '.$e->getMessage());
        }
    }

    public function destroy($id)
    {
        $servicio = Servicio::where('id_servicio', $id)->first();
        $servicio->delete();

        return response()->noContent();
    }

    public function pendientes()
    {
        $servicios = Servicio::where('estado', 'Pendiente')->orderBy('id_servicio', 'desc')->get();

        return view('servicios.estados.pendientes', compact('servicios'));
    }

    public function completados(Request $request)
    {
        $query = Servicio::where('estado', 'Completado')
            ->with(['equipo', 'cliente']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('folio', 'like', '%'.$search.'%')
                    ->orWhereHas('cliente', function ($q) use ($search) {
                        $q->where('nombre', 'like', '%'.$search.'%');
                    })
                    ->orWhereHas('equipo', function ($q) use ($search) {
                        $q->where('nombre', 'like', '%'.$search.'%')
                            ->orWhere('modelo', 'like', '%'.$search.'%')
                            ->orWhere('serie', 'like', '%'.$search.'%');
                    });
            });
        }

        $query->orderBy('fecha_servicio', 'desc');

        $servicios = $query->paginate(25);

        return view('servicios.estados.completados', compact('servicios'));
    }

    public function cancelados()
    {
        $servicios = Servicio::where('estado', 'Cancelado')->orderBy('id_servicio', 'desc')->get();

        return view('servicios.estados.cancelados', compact('servicios'));
    }

    public function enProceso()
    {
        $servicios = Servicio::where('estado', 'En Proceso')->orderBy('id_servicio', 'desc')->get();

        return view('servicios.estados.en-proceso', compact('servicios'));
    }

    public function createFromEquipo($id)
    {
        $equipo = Equipo::with(['cliente', 'sucursal'])->findOrFail($id);
        $tecnicos = Tecnico::all();
        $tiposServicio = TipoServicio::all();

        return view('equipos.servicios.create', compact('equipo', 'tecnicos', 'tiposServicio'));
    }

    public function generatePDF($id)
    {
        $servicio = Servicio::findOrFail($id);
        $firma = User::where('id', Auth::id())->first();
        $pdf = PDF::loadView('servicios.pdf', compact('servicio', 'firma'));

        // Si se solicita descarga, descargar; si no, mostrar en navegador
        if (request()->has('download')) {
            return $pdf->download('servicio_'.$servicio->folio.'.pdf');
        }

        return $pdf->stream('servicio_'.$servicio->folio.'.pdf');
    }

    public function showSignaturePad($id)
    {
        $servicio = Servicio::findOrFail($id);

        return view('servicios.firma', compact('servicio'));
    }

    public function saveSignature(Request $request, $id)
    {
        try {
            Log::info('Iniciando guardado de firma para servicio: '.$id);

            $request->validate([
                'signature' => 'required|string',
            ]);

            $servicio = Servicio::findOrFail($id);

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
            $filename = 'firma_servicio_'.$id.'_'.time().'.png';

            // Asegurar que el directorio existe
            $path = storage_path('app/public/firmas');
            if (! File::exists($path)) {
                File::makeDirectory($path, 0775, true);
            }

            // Guardar el archivo
            if (! File::put($path.'/'.$filename, $signatureData)) {
                throw new \Exception('Error al guardar el archivo de firma');
            }

            // Actualizar el registro del servicio
            $servicio->firma = $filename;
            $servicio->save();

            Log::info('Firma guardada exitosamente: '.$filename);

            return response()->json([
                'success' => true,
                'message' => 'Firma guardada correctamente',
                'filename' => $filename,
            ]);

        } catch (\Exception $e) {
            Log::error('Error al guardar la firma: '.$e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Error al guardar la firma: '.$e->getMessage(),
            ], 500);
        }
    }

    public function autocompleteId(Request $request)
    {
        $term = $request->get('term');
        $ids = Servicio::where('id_servicio', 'LIKE', '%'.$term.'%')
            ->orWhere('folio', 'LIKE', '%'.$term.'%')
            ->select('id_servicio', 'folio')
            ->take(10)
            ->get()
            ->map(function ($servicio) {
                return $servicio->id_servicio.' - '.$servicio->folio;
            });

        return response()->json($ids);
    }

    public function autocompleteCliente(Request $request)
    {
        $term = $request->get('term');
        $clientes = Servicio::with('cliente')
            ->whereHas('cliente', function ($query) use ($term) {
                $query->where('nombre', 'LIKE', '%'.$term.'%');
            })
            ->get()
            ->pluck('cliente.nombre')
            ->unique()
            ->values();

        return response()->json($clientes);
    }

    public function autocompleteEquipo(Request $request)
    {
        $term = $request->get('term');
        $equipos = Servicio::with('equipo')
            ->whereHas('equipo', function ($query) use ($term) {
                $query->where('nombre', 'LIKE', '%'.$term.'%');
            })
            ->get()
            ->pluck('equipo.nombre')
            ->unique()
            ->values();

        return response()->json($equipos);
    }

    public function autocompleteSerie(Request $request)
    {
        $term = $request->get('term');
        $series = Servicio::with('equipo')
            ->whereHas('equipo', function ($query) use ($term) {
                $query->where('serie', 'LIKE', '%'.$term.'%');
            })
            ->get()
            ->pluck('equipo.serie')
            ->unique()
            ->values();

        return response()->json($series);
    }

    public function autocompleteDetalle(Request $request)
    {
        $term = $request->get('term');
        $detalles = Servicio::where('detalle_trabajo', 'LIKE', '%'.$term.'%')
            ->pluck('detalle_trabajo')
            ->unique()
            ->values();

        return response()->json($detalles);
    }
}
