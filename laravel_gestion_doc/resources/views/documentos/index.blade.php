@extends('layouts.app')

@section('title', 'Mis documentos')

@section('content')
<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <span class="navbar-brand mb-0">Gestión Documentos Marca de Agua</span>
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
        <button class="btn btn-primary" disabled>Registrar documento</button>
    </div>

    <div class="alert alert-info">
        Autenticaciónok
    </div>
</div>

<div class="container mt-4">
    <table class="table table-striped">
    <thead>
        <tr>   
            <th>titulos 0</th> 
            <th>titulos 1</th> 
            <th>titulos 2</th> 
</tr>
    </thead> 
    <tbody>
       <tr>
       <td> datos  0 </td> 
       <td> datos  1 </td> 
       <td> datos   2</td> 
       </tr> 
</tbody>
    </table>
</div>
@endsection
