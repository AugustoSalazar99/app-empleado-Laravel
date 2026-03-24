<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

@php
    $mostrarLaborales = old('cargo') || old('sueldo') || old('fecha_ingreso') || old('jornada_parcial') || old('observacion_laboral') || old('estado');
@endphp

<style>
    .page-shell {
        position: relative;
        min-height: 100vh;
        overflow: hidden;
        background: #f8f9fa;
        padding: 8px 10px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .page-shell .container {
        margin: 0;
    }

    .form-card {
        max-height: calc(100vh - 16px);
        overflow: hidden;
    }

    .form-card .row.g-3 {
        --bs-gutter-y: 0.5rem;
        --bs-gutter-x: 0.75rem;
    }

    .form-card .form-label {
        margin-bottom: 0.2rem;
        font-size: 0.9rem;
    }

    .form-card .form-control,
    .form-card .form-select,
    .form-card .btn {
        padding-top: 0.35rem;
        padding-bottom: 0.35rem;
        font-size: 0.9rem;
    }

    .photo-preview {
        width: 120px;
        height: 120px;
    }

    @media (max-height: 820px) {
        .form-card {
            max-height: calc(100vh - 8px);
        }

        .title-box,
        .title-boxnew {
            padding: 6px 10px;
            font-size: 0.9rem;
        }

        .mb-3 {
            margin-bottom: 0.5rem !important;
        }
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

    .form-card {
        position: relative;
        z-index: 2;
        background: rgba(255, 255, 255, 0.92);
        border: 1px solid rgba(255, 255, 255, 0.55);
        backdrop-filter: blur(4px);
        border-radius: 1rem;
    }

    .step-badge {
        display: inline-block;
        font-size: 0.8rem;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        background: #fd0d45;
        color: #fff;
        border-radius: 999px;
        padding: 4px 10px;
        margin-bottom: 10px;
    }

    .nav-tabs .nav-link {
        color: #495057;
        border-color: transparent;
    }

    .nav-tabs .nav-link.active,
    .nav-tabs .nav-item.show .nav-link {
        color: #2901bd;
       
        
    }

    .photo-preview {
        width: 150px;
        height: 150px;
        object-fit: cover;
        border-radius: 50% !important;
        border: 3px solid #ffffff;
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.12);
        background: #f1f5f9;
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
                    <div class="title-boxnew text-uppercase">Crear Empleado Nuevo</div>
                </div>

                <div class="form-card shadow-lg p-3 p-md-4 p-lg-5">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <strong>Revisa los campos:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('empleados.store') }}" enctype="multipart/form-data">
                        @csrf

                        <ul class="nav nav-tabs mb-3" id="empleadoTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button
                                    class="nav-link {{ $mostrarLaborales ? '' : 'active' }}"
                                    id="personales-tab"
                                    data-bs-toggle="tab"
                                    data-bs-target="#personales-pane"
                                    type="button"
                                    role="tab"
                                    aria-controls="personales-pane"
                                    aria-selected="{{ $mostrarLaborales ? 'false' : 'true' }}"
                                >
                                    Datos Personales
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button
                                    class="nav-link {{ $mostrarLaborales ? 'active' : '' }}"
                                    id="laborales-tab"
                                    data-bs-toggle="tab"
                                    data-bs-target="#laborales-pane"
                                    type="button"
                                    role="tab"
                                    aria-controls="laborales-pane"
                                    aria-selected="{{ $mostrarLaborales ? 'true' : 'false' }}"
                                >
                                    Datos Laborales
                                </button>
                            </li>
                        </ul>

                        <div class="tab-content" id="empleadoTabsContent">
                        <div
                            class="tab-pane fade {{ $mostrarLaborales ? '' : 'show active' }}"
                            id="personales-pane"
                            role="tabpanel"
                            aria-labelledby="personales-tab"
                            tabindex="0"
                        >
                           
                            <div class="row g-3">
                                <div class="col-12 col-md-6">
                                    <label for="nombre" class="form-label">Nombres</label>
                                    <input id="nombre" type="text" name="nombre" class="form-control" value="{{ old('nombre') }}">
                                </div>

                                <div class="col-12 col-md-6">
                                    <label for="apellido" class="form-label">Apellidos</label>
                                    <input id="apellido" type="text" name="apellido" class="form-control" value="{{ old('apellido') }}">
                                </div>

                                <div class="col-12 col-md-6">
                                    <label for="cedula" class="form-label">Cedula</label>
                                    <input id="cedula" type="text" name="cedula" class="form-control" value="{{ old('cedula') }}">
                                </div>

                                <div class="col-12 col-md-6">
                                    <label for="provincia" class="form-label">Provincia</label>
                                    <select id="provincia" name="provincia" class="form-select">
                                        <option value="">Escoja una provincia ...</option>
                                        @foreach ($provincias as $provincia)
                                            <option value="{{ $provincia->nombre_provincia }}" {{ old('provincia') == $provincia->nombre_provincia ? 'selected' : '' }}>
                                                {{ $provincia->nombre_provincia }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-12 col-md-6">
                                    <label for="fecha_nacimiento" class="form-label">Fecha de Nacimiento</label>
                                    <input id="fecha_nacimiento" type="date" name="fecha_nacimiento" class="form-control" value="{{ old('fecha_nacimiento') }}">
                                </div>

                                <div class="col-12 col-md-6">
                                    
                                    <label for="email" class="form-label" >Email</label>
        
                                    <input id="email" type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="correo-personal@email.com">
                                    
                                </div>

                                <div class="col-12 col-md-6">
                                    <label for="observacion" class="form-label" >Observaciones</label>
                                    <textarea id="observacion" name="observacion" rows="3" class="form-control"  placeholder="Comentario u observacion referente a la ficha laboral">{{ old('observacion') }}</textarea>
                                </div>

                                <div class="col-12 col-md-6">
                                    <label for="fotografia" class="form-label">Fotografia</label>
                                    <div class="d-flex align-items-center gap-3 flex-wrap">
                                        <img
                                            id="foto-preview"
                                            class="photo-preview"
                                            src="https://cdn.pixabay.com/photo/2015/10/05/22/37/blank-profile-picture-973460_1280.png"
                                            alt="Vista previa de fotografia"
                                        >
                                        <input id="fotografia" type="file" name="fotografia" class="d-none" accept="image/*">
                                        <button id="btn-cargar-archivo" type="button" class="btn btn-primary">Cargar imagen</button>
                                    </div>
                                </div>
                            </div>

                            <div class="d-grid d-md-flex justify-content-md-center gap-2 mt-4">
                                <button id="btn-continuar" type="button" class="btn btn-primary">Continuar</button>
                                <button type="button" class="btn btn-warning" onclick="window.location.href='{{ route('empleados.reporte') }}'">Reporte</button>
                                <button type="button" class="btn btn-danger" onclick="window.location.href='{{ route('empleados.index') }}'">Salir</button>
                            </div>
                        </div>

                        <div
                            class="tab-pane fade {{ $mostrarLaborales ? 'show active' : '' }}"
                            id="laborales-pane"
                            role="tabpanel"
                            aria-labelledby="laborales-tab"
                            tabindex="0"
                        >
                        
    

                            <div class="row g-3">
                                  <div class="col-12 col-md-6">
                                    <label for="fecha_ingreso" class="form-label">Fecha de Ingreso</label>
                                    <input id="fecha_ingreso" type="date" name="fecha_ingreso" class="form-control" value="{{ old('fecha_ingreso') }}">
                                </div>
                                
                                <div class="col-12 col-md-6">
                                    <label for="cargo" class="form-label">Cargo</label>
                                    <input id="cargo" type="text" name="cargo" class="form-control" value="{{ old('cargo') }}">
                                </div>

                                <div class="col-12 col-md-6">
                                    <label for="departamento" class="form-label">Departamento</label>
                                    <input id="departamento" type="text" name="departamento" class="form-control" value="{{ old('departamento') }}">
                                </div>

                                <div class="col-12 col-md-6">
                                    <label for="estado" class="form-label">Estado</label>
                                    <select id="estado" name="estado" class="form-select">
                                        <option value="Activo" {{ old('estado', 'Activo') === 'Activo' ? 'selected' : '' }}>Activo</option>
                                        <option value="Inactivo" {{ old('estado') === 'Inactivo' ? 'selected' : '' }}>Inactivo</option>
                                    </select>
                                </div>

                                 <div class="col-12 col-md-6">
                                    <label for="provincia" class="form-label">Provincia</label>
                                    <select id="provincia" name="provincia" class="form-select">
                                        <option value="">Escoja una provincia ...</option>
                                        @foreach ($provincias as $provincia)
                                            <option value="{{ $provincia->nombre_provincia }}" {{ old('provincia') == $provincia->nombre_provincia ? 'selected' : '' }}>
                                                {{ $provincia->nombre_provincia }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-12 col-md-6">
                                    <label for="sueldo" class="form-label">Sueldo</label>
                                    <div class="input-group">
                                        <input id="sueldo" type="text" name="sueldo" class="form-control" value="{{ old('sueldo') }}" placeholder="530.00">
                                        <span class="input-group-text">USD</span>
                                    </div>
                                </div>

                                <div class="col-12 col-md-6">
                                    <label class="form-label d-block">Jornada Laboral</label>
                                    <div class="form-check form-check-inline">
                                        <input
                                            class="form-check-input"
                                            type="radio"
                                            name="jornada_parcial"
                                            id="jornada_parcial_si"
                                            value="Si"
                                            {{ old('jornada_parcial', 'No') === 'Si' ? 'checked' : '' }}
                                        >
                                        <label class="form-check-label" for="jornada_parcial_si">Si</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input
                                            class="form-check-input"
                                            type="radio"
                                            name="jornada_parcial"
                                            id="jornada_parcial_no"
                                            value="No"
                                            {{ old('jornada_parcial', 'No') === 'No' ? 'checked' : '' }}
                                        >
                                        <label class="form-check-label" for="jornada_parcial_no">No</label>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <label for="observacion_laboral" class="form-label">Observaciones: </label>
                                    <textarea
                                        id="observacion_laboral"
                                        name="observacion_laboral"
                                        rows="3"
                                        class="form-control"
                                        placeholder="Comentario u observación referente a LA FICHA LABORAL"
                                    >{{ old('observacion_laboral') }}</textarea>
                                </div>
                    


                              
                            </div>

                            <div class="d-grid d-md-flex justify-content-md-center gap-2 mt-4">
                                <button id="btn-regresar" type="button" class="btn btn-secondary">Regresar</button>
                                <button type="submit" class="btn btn-success">Guardar</button>
                                <button type="button" class="btn btn-warning" onclick="window.location.href='{{ route('empleados.reporte') }}'">Reporte</button>
                                <button type="button" class="btn btn-danger" onclick="window.location.href='{{ route('empleados.index') }}'">Salir</button>
                            </div>
                        </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const btnContinuar = document.getElementById('btn-continuar');
    const btnRegresar = document.getElementById('btn-regresar');
    const btnCargarArchivo = document.getElementById('btn-cargar-archivo');
    const personalesTabEl = document.getElementById('personales-tab');
    const laboralesTabEl = document.getElementById('laborales-tab');
    const inputFotografia = document.getElementById('fotografia');
    const fotoPreview = document.getElementById('foto-preview');

    const personalesTab = personalesTabEl ? new bootstrap.Tab(personalesTabEl) : null;
    const laboralesTab = laboralesTabEl ? new bootstrap.Tab(laboralesTabEl) : null;

    if (btnContinuar) {
        btnContinuar.addEventListener('click', function () {
            if (laboralesTab) {
                laboralesTab.show();
            }
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    if (btnRegresar) {
        btnRegresar.addEventListener('click', function () {
            if (personalesTab) {
                personalesTab.show();
            }
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    if (btnCargarArchivo && inputFotografia) {
        btnCargarArchivo.addEventListener('click', function () {
            inputFotografia.click();
        });
    }

    if (inputFotografia && fotoPreview) {
        inputFotografia.addEventListener('change', function (event) {
            const file = event.target.files && event.target.files[0];

            if (!file || !file.type.startsWith('image/')) {
                fotoPreview.src = 'https://dummyimage.com/300x300/e2e8f0/64748b&text=Foto';
                return;
            }

            const imageUrl = URL.createObjectURL(file);
            fotoPreview.src = imageUrl;
            fotoPreview.onload = function () {
                URL.revokeObjectURL(imageUrl);
            };
        });
    }
</script>