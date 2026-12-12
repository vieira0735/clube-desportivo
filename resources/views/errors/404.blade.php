@extends('layouts.app')

@section('titulo', 'Página não encontrada')

@section('conteudo')
    <h1>404</h1>
    <p>Essa página não existe. <a href="{{ route('jogadores.index') }}">Voltar aos jogadores</a></p>
@endsection
