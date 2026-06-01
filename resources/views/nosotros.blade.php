@extends('layouts.app')
@section('titulo', 'Nosotros')
@section('contenido')
<h2>Nosotros</h2>
<p>los programadores que hicieron esta pagina son :</p>
@isset($nombre)
<p><strong>nombre:</strong> {{ $nombre }}</p>
@endisset