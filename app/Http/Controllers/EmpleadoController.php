<?php
namespace App\Http\Controllers;
use App\Models\Empleado;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class EmpleadoController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->buscar;
        $codigo = $request->codigo;

        $empleados = Empleado::query()
            ->when($buscar, function ($query) use ($buscar) {
                $query->where(function ($q) use ($buscar) {
                    $q->where('nombre', 'like', "%{$buscar}%")
                        ->orWhere('apellido', 'like', "%{$buscar}%")
                        ->orWhere('cedula', 'like', "%{$buscar}%")
                        ->orWhere('email', 'like', "%{$buscar}%");
                });
            })
            ->when($codigo, function ($query) use ($codigo) {
                $query->where('id', $codigo);
            })
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('empleados.index', compact('empleados'));
    }

    public function create()
    {
        $provincias = DB::table('provincia')
            ->orderBy('nombre_provincia')
            ->get();

        return view('empleados.create', compact('provincias'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'apellido' => ['required', 'string', 'max:255'],
            'estado' => ['nullable', Rule::in(['Activo', 'Inactivo'])],
            'cedula' => ['required', 'string', 'max:30', 'unique:empleados,cedula'],
            'fecha_nacimiento' => ['required', 'date'],
            'email' => ['required', 'email', 'max:255', 'unique:empleados,email'],
            'provincia' => ['required', 'string'],
            'observacion' => ['nullable', 'string'],
            'fotografia' => ['nullable', 'image', 'max:2048'],
            'fecha_ingreso' => ['required', 'date'],
            'cargo' => ['required', 'string', 'max:255'],
            'departamento' => ['required', 'string', 'max:255'],
            'sueldo' => ['required', 'numeric', 'min:0'],
            'jornada_parcial' => ['required', Rule::in(['Si', 'No'])],
            'observacion_laboral' => ['nullable', 'string'],
        ]);

        $provinciaId = DB::table('provincia')
            ->where('nombre_provincia', $validated['provincia'])
            ->value('id');

        $fotografiaPath = null;
        if ($request->hasFile('fotografia')) {
            $fotografiaPath = $request->file('fotografia')->store('empleados', 'public');
        }

        $observaciones = trim((string) ($validated['observacion'] ?? ''));
        if (!empty($validated['observacion_laboral'])) {
            $observaciones = trim($observaciones . "\nObs. laboral: " . $validated['observacion_laboral']);
        }

        Empleado::create([
            'nombre' => $validated['nombre'],
            'apellido' => $validated['apellido'],
            'estado' => $validated['estado'] ?? 'Activo',
            'cedula' => $validated['cedula'],
            'fecha_nacimiento' => $validated['fecha_nacimiento'],
            'email' => $validated['email'],
            'observacion' => $observaciones !== '' ? $observaciones : null,
            'fotografia' => $fotografiaPath,
            'fecha_ingreso' => $validated['fecha_ingreso'],
            'cargo' => $validated['cargo'],
            'departamento' => $validated['departamento'],
            'provincia_id' => $provinciaId,
            'sueldo' => $validated['sueldo'],
            'jornada_parcial' => $validated['jornada_parcial'],
        ]);

        return redirect()->route('empleados.index')->with('ok', 'Empleado guardado correctamente.');
    }

    public function edit($id)
    {
        $empleado = Empleado::findOrFail($id);
        return view('empleados.edit', compact('empleado'));
    }

    public function update(Request $request, $id)
    {
        $empleado = Empleado::findOrFail($id);

        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'apellido' => ['required', 'string', 'max:255'],
            'estado' => ['nullable', Rule::in(['Activo', 'Inactivo'])],
            'cedula' => ['required', 'string', 'max:30', Rule::unique('empleados', 'cedula')->ignore($empleado->id)],
            'fecha_nacimiento' => ['required', 'date'],
            'email' => ['required', 'email', 'max:255', Rule::unique('empleados', 'email')->ignore($empleado->id)],
            'provincia' => ['required', 'string'],
            'observacion' => ['nullable', 'string'],
            'fotografia' => ['nullable', 'image', 'max:2048'],
            'fecha_ingreso' => ['required', 'date'],
            'cargo' => ['required', 'string', 'max:255'],
            'departamento' => ['required', 'string', 'max:255'],
            'sueldo' => ['required', 'numeric', 'min:0'],
            'jornada_parcial' => ['required', Rule::in(['Si', 'No'])],
            'observacion_laboral' => ['nullable', 'string'],
        ]);

        $provinciaId = DB::table('provincia')
            ->where('nombre_provincia', $validated['provincia'])
            ->value('id');

        $observaciones = trim((string) ($validated['observacion'] ?? ''));
        if (!empty($validated['observacion_laboral'])) {
            $observaciones = trim($observaciones . "\nObs. laboral: " . $validated['observacion_laboral']);
        }

        $data = [
            'nombre' => $validated['nombre'],
            'apellido' => $validated['apellido'],
            'estado' => $validated['estado'] ?? 'Activo',
            'cedula' => $validated['cedula'],
            'fecha_nacimiento' => $validated['fecha_nacimiento'],
            'email' => $validated['email'],
            'observacion' => $observaciones !== '' ? $observaciones : null,
            'fecha_ingreso' => $validated['fecha_ingreso'],
            'cargo' => $validated['cargo'],
            'departamento' => $validated['departamento'],
            'provincia_id' => $provinciaId,
            'sueldo' => $validated['sueldo'],
            'jornada_parcial' => $validated['jornada_parcial'],
        ];

        if ($request->hasFile('fotografia')) {
            $data['fotografia'] = $request->file('fotografia')->store('empleados', 'public');
        }

        $empleado->update($data);

        return redirect()->route('empleados.index');
    }

    public function destroy($id)
    {
        Empleado::destroy($id);
        return back();
    }

    public function reporte(Request $request)
{
    $camposPermitidos = [
        'nombre' => 'empleados.nombre',
        'apellido' => 'empleados.apellido',
        'cedula' => 'empleados.cedula',
        'email' => 'empleados.email',
        'cargo' => 'empleados.cargo',
        'sueldo' => 'empleados.sueldo',
        'fecha_ingreso' => 'empleados.fecha_ingreso',
        'fecha_nacimiento' => 'empleados.fecha_nacimiento',
    ];
    $campoInput = $request->orden ?? 'nombre';
    $campo = $camposPermitidos[$campoInput] ?? 'empleados.nombre';
    $tipo = $request->tipo ?? 'asc';
    $tipo = in_array(strtolower($tipo), ['asc', 'desc'], true) ? strtolower($tipo) : 'asc';

    $empleados = Empleado::query()
        ->leftJoin('provincia', 'empleados.provincia_id', '=', 'provincia.id')
        ->select('empleados.*', 'provincia.nombre_provincia as provincia')
        ->orderBy($campo, $tipo)
        ->get();

    return view('empleados.reporte', compact('empleados'));
}
}
