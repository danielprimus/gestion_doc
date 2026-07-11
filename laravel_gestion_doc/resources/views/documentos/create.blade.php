@extends('layouts.app')

@section('title', 'Mis documentos create')

@section('content')

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
    <span class="navbar-brand mb-0">
       <i class="bi bi-droplet-half"></i> Gestión Documentos Marca de Agua
        </span>
        <div class="d-flex align-items-center">
            <span class="navbar-text text-light me-3">{{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm">Salir</button>
            </form>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Mis documentos</h1>
        {{-- El boton de registrar se conectará--}}
        <a href="{{ url('/documentos') }}" ><button class="btn btn-primary">Volver</button></a> 
    </div>

</div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

   <div class="container">
    <div class="align-center">
        <form method="POST" action="{{ route('documentos.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre</label>
                <input type="text" class="form-control" id="nombre" name="nombre" value="{{old('nombre')}}" placeholder="Nombre del Contrato" required>
            </div>
             <div class="mb-3">
                            <label for="documento" class="form-label">Seleccionar Documento</label>
                            <input type="file" class="form-control" id="documento" name="documento" required  accept="application/pdf">
                        </div>
                         <div class="mb-3">
                            <label for="imagen" class="form-label">Seleccionar archivo</label>
                            <input type="file" class="form-control" id="imagen" name="imagen" required  accept="image/png,image/jpeg">
                        </div>
            <button type="submit" class="btn btn-primary mt-4">Agregar Timbre  <i class="bi bi-droplet-half"></i></button>
        </form>
    </div>
   </div>

@endsection