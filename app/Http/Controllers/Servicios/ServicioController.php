<?php

namespace App\Http\Controllers\Servicios;

use App\Models\Equipos\EquipoSucursal;
use App\Models\Servicios\Servicio;
use App\Http\Controllers\Controller;
use App\Models\Clientes\Cliente;
use App\Models\Clientes\Sucursal;
use App\Models\Equipos\Equipo;
use App\Models\Servicios\TipoServicio;
use App\Models\Tecnicos\Tecnico;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class ServicioController extends Controller
{
    // public function index()
    // {
    //     $servicios =  Servicio::orderBy('id_servicio', 'desc')->paginate(50);

    //     return view('servicios.index', compact('servicios'));
    // }

    public function index(Request $request)
{
    $query = Servicio::query()
    ->with(['equipo', 'cliente']);

    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('id_servicio', 'like', '%' . $search . '%')
              ->orWhere('folio', 'like', '%' . $search . '%')
              ->orWhere('fecha_servicio', 'like', '%' . $search . '%')
              ->orWhere('estado', 'like', '%' . $search . '%')
              ->orWhereHas('cliente', function($q) use ($search) {
                  $q->where('nombre', 'like', '%' . $search . '%');
              })
              ->orWhereHas('equipo', function($q) use ($search) {
                  $q->where('nombre', 'like', '%' . $search . '%')
                    ->orWhere('modelo', 'like', '%' . $search . '%')
                    ->orWhere('serie', 'like', '%' . $search . '%');
              });
        });
}

$servicios = $query->paginate(20);
return view('servicios.index', compact('servicios'));
}

    public function create()
{
    $equipos_sucursal = EquipoSucursal::all();
    $tecnicos = Tecnico::all();
    $tipos_servicio = TipoServicio::all();
    $clientes = Cliente::orderBy('nombre')->get();

    return view('servicios.create', compact('equipos_sucursal', 'tecnicos', 'tipos_servicio','clientes'));
}

    public function store(Request $request)
    {
        //dd($request->all());
        $request->validate([
           /*  'id_tecnico' => 'required',
            'id_tipo_servicio' => 'required', */
            'id_cliente' => 'required',
            'id_sucursal' => 'required',
            'id_equipo' => 'required',
            /* 'fecha_servicio' => 'required|date',
            'tipo' => 'required|string',
            'descripcion' => 'required|string',
            'detalle_trabajo' => 'nullable|string', */
            'folio' => 'required|string',
            'estado' => 'required|string',

        ]);

        Servicio::create($request->all());
        return redirect()->route(route: 'servicios.index')->with('success', 'Servicio agregado correctamente');

    }

    public function show($servicio)
    {
        $servicio = Servicio::where('id_servicio', $servicio)->first();
        $firma = User::where('id', Auth::id())->first();
        return view('servicios.show', compact('servicio','firma'));
    }

    public function edit($servicio)
{
    $servicio = Servicio::where('id_servicio', $servicio)->first();
    $tecnicos = Tecnico::all();
    $tipos_servicio = TipoServicio::all();
    $clientes = Cliente::orderBy('nombre')->get();
    $sucursales = Sucursal::where('id_cliente', $servicio->id_cliente)->get();
    $equipos = Equipo::where('id_sucursal', $servicio->id_sucursal)->get();

    return view('servicios.edit', compact('servicio',  'tecnicos', 'tipos_servicio', 'clientes', 'sucursales', 'equipos'));
}

    public function update(Request $request, $servicio)
    {
       // dd($servicio);
       try {
        $servicio = Servicio::where('id_servicio', $servicio)->firstOrFail();

        $request->validate([
            /* 'id_tecnico' => 'required',
            'id_tipo_servicio' => 'required', */
            'id_cliente' => 'required',
            'id_sucursal' => 'required',
            'id_equipo' => 'required',
           /*  'fecha_servicio' => 'required|date',
            'tipo' => 'required|string',
            'descripcion' => 'required|string',
            'detalle_trabajo' => 'nullable|string', */
            'folio' => 'required|numeric',
            'estado' => 'required|string',
        ]);


        $servicio->update($request->all());

        return redirect()->route('servicios.index')
            ->with('success', 'Servicio actualizado correctamente');

    } catch (\Exception $e) {
        return redirect()->back()
            ->withInput()
            ->with('error', 'Error al actualizar el servicio: ' . $e->getMessage());
    }
}

    public function destroy($id)
    {
        //dd($id);
        $servicio = Servicio::where('id_servicio', $id)->first();
        $servicio->delete();


        return response()->noContent();
    }

        public function pendientes()
    {
        $servicios = Servicio::where('estado', 'Pendiente')->get();
        return view('servicios.estados.pendientes', compact('servicios'));
    }

    public function completados()
    {
        $servicios = Servicio::where('estado', 'Completado')->get();
        return view('servicios.estados.completados', compact('servicios'));
    }

    public function cancelados()
    {
        $servicios = Servicio::where('estado', 'Cancelado')->get();
        return view('servicios.estados.cancelados', compact('servicios'));
    }

    public function enProceso()
    {
        $servicios = Servicio::where('estado', 'En Proceso')->get();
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
      //  dd($firma);
        $pdf = PDF::loadView('servicios.pdf', compact('servicio','firma'));
        return $pdf->download('servicio_' . $servicio->id_servicio . '.pdf');
        //return view('servicios.pdf', compact('servicio'));
    }




}
