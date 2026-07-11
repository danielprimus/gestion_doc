@extends('layouts.app')

@section('title', 'Mis documentos create')

@section('content')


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
        <form method="POST" action="{{ route('archivar.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre</label>
                <input type="text" class="form-control" id="nombre" name="nombre" value="{{old('nombre')}}" placeholder="Nombre del Contrato" required>
            </div>
            <div class="mb-3">
                <label for="nombre_archivo" class="form-label">Nombre del Archivo</label>
                <input type="text" class="form-control" id="nombre_archivo" name="nombre_archivo" value="{{old('nombre_archivo')}}"  placeholder="Nombre del archivo" required>
            </div>
             <div class="mb-3">
                            <label for="documento" class="form-label">Seleccionar Documento</label>
                            <input type="file" class="form-control" id="documento" name="documento" required  accept="application/pdf">
                        </div>
                         <div class="mb-3">
                            <label for="imagen" class="form-label">Seleccionar archivo</label>
                            <input type="file" class="form-control" id="imagen" name="imagen" required  accept="image/png,image/jpeg">
                        </div>
            <button type="submit" class="btn btn-primary">Agregar Timbre</button>
        </form>
    </div>
   </div>

@endsection