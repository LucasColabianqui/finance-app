@extends('layouts.app')

@section('title', 'Dashboard - Finance App')

@section('content')
<div class="row">
    <div class="col-12">
        <h2>Dashboard</h2>
        <p class="lead">Bem-vindo de volta, {{ Auth::user()->name }}!</p>
    </div>
</div>

<div class="row">
    <div class="col-md-3 mb-4">
        <x-card title="💰 Saldo em Caixa">
            <h3 class="text-success">R$ {{ number_format(Auth::user()->cash, 2, ',', '.') }}</h3>
            <small class="text-muted">Disponível para investir</small>
        </x-card>
    </div>
    
    <div class="col-md-3 mb-4">
        <x-card title="📊 Ações na Carteira">
            @php
                $portfolioCount = Auth::user()->portfolio()->where('quantity', '>', 0)->count();
            @endphp
            <h3 class="text-info">{{ $portfolioCount }}</h3>
            <small class="text-muted">Diferentes ativos</small>
        </x-card>
    </div>
    
    <div class="col-md-3 mb-4">
        <x-card title="📈 Transações">
            @php
                $transactionsCount = Auth::user()->transactions()->count();
            @endphp
            <h3 class="text-warning">{{ $transactionsCount }}</h3>
            <small class="text-muted">Total de operações</small>
        </x-card>
    </div>
    
    <div class="col-md-3 mb-4">
        <a href="{{ route('stocks.portfolio') }}" class="text-decoration-none">
            <x-card title="🎯 Ver Portfolio">
                <p class="mb-0">Clique para ver o resumo completo da sua carteira</p>
            </x-card>
        </a>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12">
        <x-card title="🚀 Ações Rápidas">
            <div class="row text-center">
                <div class="col-md-2 mb-3">
                    <a href="{{ route('stocks.consult') }}" class="btn btn-outline-primary btn-lg w-100">
                        🔍<br>Consultar
                    </a>
                </div>
                <div class="col-md-2 mb-3">
                    <a href="{{ route('stocks.buy') }}" class="btn btn-outline-success btn-lg w-100">
                        🛒<br>Comprar
                    </a>
                </div>
                <div class="col-md-2 mb-3">
                    <a href="{{ route('stocks.sell') }}" class="btn btn-outline-danger btn-lg w-100">
                        💸<br>Vender
                    </a>
                </div>
                <div class="col-md-2 mb-3">
                    <a href="{{ route('stocks.portfolio') }}" class="btn btn-outline-info btn-lg w-100">
                        📊<br>Portfolio
                    </a>
                </div>
                <div class="col-md-2 mb-3">
                    <a href="{{ route('stocks.history') }}" class="btn btn-outline-warning btn-lg w-100">
                        📋<br>Histórico
                    </a>
                </div>
            </div>
        </x-card>
    </div>
</div>
@endsection