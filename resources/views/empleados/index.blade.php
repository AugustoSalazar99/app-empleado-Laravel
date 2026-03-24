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

    .table-empleados thead th {
        background: #5e95c4;
        color: #fff;
        text-transform: uppercase;
        font-size: 0.72rem;
        border-color: #6ea2ce;
        white-space: nowrap;
    }

    .table-empleados tbody td {
        font-size: 0.85rem;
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
                </div>

                <div class="form-card shadow-lg p-3 p-md-4">
                    <form class="row g-2 mb-3" method="GET">
                        <div class="col-12 col-md-5">
                            <input type="text" name="buscar" class="form-control" placeholder="Buscar por nombre o apellido" value="{{ request('buscar') }}">
                        </div>
                        <div class="col-12 col-md-4">
                            <input type="text" name="codigo" class="form-control" placeholder="Código" value="{{ request('codigo') }}">
                        </div>
                        <div class="col-12 col-md-3 d-grid">
                            <button type="submit" class="btn btn-primary">Buscar</button>
                        </div>
                    </form>


                    <div class="table-responsive">
                        <table class="table table-bordered table-sm table-empleados align-middle mb-3">
                            <thead>
                                <tr>
                                    <th>Nombre</th>
                                    <th>Código</th>
                                    <th>Estado</th>
                                    
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($empleados as $e)
                                    <tr>
                                        <td>{{ $e->nombre }} {{ $e->apellido }}</td>
                                        <td>{{ $e->id }}</td>
                                        <td>{{ $e->estado }}</td>
                                        
                                    </tr>
                                @empty
                                    <tr>
                                            <td colspan="7" class="text-center py-3">No hay empleados para mostrar.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="d-flex flex-wrap gap-2 mb-3 justify-content-md-center">
                        <a class="btn btn-success" href="{{ route('empleados.create') }}">Crear</a>
                        <a class="btn btn-warning" href="{{ route('empleados.reporte') }}"> Reporte</a>
                        <a class="btn btn-danger" href="{{ route('empleados.index') }}">Salir</a>
                    </div>

                    <div>
                        {{ $empleados->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>