@extends('layouts.app')

@section('title', 'Mis documentos')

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
        <a href="{{ url('/documentos/create') }}" ><button class="btn btn-primary">Registrar documento <i class="bi bi-plus-lg"></i> </button></a> 

    </div>

@if (session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
</div>

<div class="container mt-4">
    <table class="table table-striped">
    <thead>
        <tr>   
            <th>Nombre</th> 
            <th>Nombre del Archivo</th> 
            <th>Tamaño</th> 
            <th>Estado</th> 
            <th>Acciones</th> 
</tr>
    </thead> 
    <tbody>
      
        @forelse($documentos as $doc)
         <tr>
           <td>  {{ $doc->nombre }}</td>
           <td>  {{ $doc->nombre_archivo }}</td>
           <td>  {{ number_format($doc->tamano / 1024, 1) }} KB</td>
           <td>  {{ $doc->estado }}</td>
           <td> 
            
           <div class="d-flex justify-content-center">
           <a href="{{ route('documentos.descargar', $doc->id) }}" title="descargar pdf" ><button class="btn btn-sm btn-primary m-1">PDF <i class="bi bi-download"></i></button> </a>

            <form method="POST" action="{{ route('documentos.destroy', $doc->id) }}"
                onsubmit="return confirm('¿Eliminar el documento {{ $doc->nombre }}?')">
                @csrf
                @method('DELETE')
                <button type="submit" title="Eliminar" class="btn btn-sm btn-danger m-1">Eliminar <i class="bi bi-trash"></i></button>
            </form>
            <div>
            </td>
           </tr> 
           @empty   
                <tr>
                    <td colspan="5" class="text-center text-muted">
                        No hay documentos registrados.
                    </td>
                </tr>
            @endforelse
      
</tbody>
    </table>
    <div class="mt-4">
        {{ $documentos->links() }}
    </div>
</div>



@endsection
