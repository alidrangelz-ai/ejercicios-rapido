// index.blade.php
@extends('plantilla')
@section('title', 'Estudiantes')
@section('content')
    <a href="/students/create">Nuevo</a>
    <ul>@foreach($students as $s) <li>{{$s->name}}</li> @endforeach</ul>
@endsection

// create.blade.php
<form action="/students" method="POST">@csrf
    <input name="name" placeholder="Nombre">
    <input name="email" placeholder="Email">
    <button>Guardar</button>
</form>