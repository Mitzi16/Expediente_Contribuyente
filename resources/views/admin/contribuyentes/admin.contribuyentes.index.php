@extends('layouts.app')

@section('content')
    <h1>Listado de Contribuyentes</h1>

    <table>
        <thead>
            <tr>
                <th>Nombre del negocio</th>
                <th>RFC</th>
                <th>Propietario</th>
                <th>Código</th>
            </tr>
        </thead>
        <tbody>
            @foreach($contribuyentes as $c)
                <tr>S
                    <td>{{ $c->nombre_negocio }}</td>
                    <td>{{ $c->rfc }}</td>
                    <td>{{ $c->propietario }}</td>
                    <td>{{ $c->codigo }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $contribuyentes->links() }}
@endsection