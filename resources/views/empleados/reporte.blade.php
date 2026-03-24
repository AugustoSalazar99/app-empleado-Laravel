<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    .page-shell {
        position: relative;
        min-height: 100vh;
        overflow: hidden;
        background: #f8f9fa;
        padding: 16px 10px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .page-shell .container {
        margin: 0;
    }

    .form-card {
        position: relative;
        z-index: 2;
        background: rgba(255, 255, 255, 0.92);
        border: 1px solid rgba(255, 255, 255, 0.55);
        backdrop-filter: blur(4px);
        border-radius: 1rem;
    }

    .blur-orb {
        position: absolute;
        border-radius: 50%;
        filter: blur(70px);
        opacity: 0.32;
        pointer-events: none;
        display: none;
    }

    .orb-a {
        width: 340px;
        height: 340px;
        background: #063e7e;
        top: -80px;
        left: -70px;
    }

    .orb-b {
        width: 320px;
        height: 320px;
        background: #c4b5fd;
        right: -90px;
        top: 22%;
    }

    .orb-c {
        width: 360px;
        height: 360px;
        background: #fdba74;
        bottom: -140px;
        left: 35%;
    }

    .title-box {
        background: #cbcbcb;
        border-radius: 0.75rem;
        color: #1c1c1d;
        text-align: center;
        font-weight: 700;
        padding: 10px 12px;
    }

    .title-boxnew {
        background: #d9f2ff;
        color: #0b5ed7;
        text-align: center;
        font-weight: 700;
        padding: 10px 12px;
        border-radius: 0.75rem;
    }

    .table-empleados {
        margin-bottom: 0;
    }

    .table-empleados thead th {
        background: #5e95c4;
        color: #fff;
        text-transform: uppercase;
        font-size: 0.68rem;
        border-color: #6ea2ce;
        white-space: nowrap;
    }

    .table-empleados tbody td {
        font-size: 0.73rem;
        white-space: nowrap;
    }
</style>

<div class="page-shell">
    <div class="blur-orb orb-a"></div>
    <div class="blur-orb orb-b"></div>
    <div class="blur-orb orb-c"></div>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-10 col-xl-9">
                <div class="mb-3">
                    <div class="title-box mb-2">Modulo de Empleados</div>
                    <div class="title-boxnew text-uppercase">Reporte Empleado</div>
                </div>
                <div class="form-card shadow-lg p-3 p-md-4">
                    <div class="d-flex justify-content-end mb-3">
                        <a class="btn btn-secondary" href="{{ route('empleados.index') }}">Volver</a>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-sm table-empleados align-middle">
                            <thead>
                                <tr>
                                    <th>NOMBRE</th>
                                    <th>APELLIDO</th>
                                    <th>ESTADO</th>
                                    <th>CÉDULA</th>
                                    <th>PROVINCIA</th>
                                    <th>FEC. NAC.</th>
                                    <th>EMAIL</th>
                                    <th>OBSERVACIÓN</th>
                                    <th>CARGO</th>
                                    <th>DEPARTAMENTO</th>
                                    <th>FEC. ING.</th>
                                    <th>SUELDO</th>
                                    <th>JORNADA LABORAL</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($empleados as $e)
                                    <tr>
                                        <td>{{ $e->nombre }}</td>
                                        <td>{{ $e->apellido }}</td>
                                        <td>{{ $e->estado ?? 'Activo' }}</td>
                                        <td>{{ $e->cedula ?? 'N/D' }}</td>
                                        <td>{{ $e->provincia ?? ($e->provincia_id ?? 'N/D') }}</td>
                                        <td>{{ $e->fecha_nacimiento ? \Carbon\Carbon::parse($e->fecha_nacimiento)->format('d/m/Y') : 'N/D' }}</td>
                                        <td>{{ $e->email }}</td>
                                        <td>{{ $e->observacion ?? 'N/D' }}</td>
                                        <td>{{ $e->cargo ?? 'N/D' }}</td>
                                        <td>{{ $e->departamento ?? 'N/D' }}</td>
                                        <td>{{ $e->fecha_ingreso ? \Carbon\Carbon::parse($e->fecha_ingreso)->format('d/m/Y') : 'N/D' }}</td>
                                        <td>{{ is_numeric($e->sueldo ?? null) ? number_format((float) $e->sueldo, 2) : ($e->sueldo ?? 'N/D') }}</td>
                                        <td>{{ $e->jornada_parcial ?? 'No' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="13" class="text-center py-3">No hay empleados para mostrar.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>