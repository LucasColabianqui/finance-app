@extends('layouts.app')

@section('title', 'Finance App - Bem-vindo')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="jumbotron bg-primary text-white p-5 rounded">
            <h1 class="display-4">Bem-vindo ao Finance App!</h1>
            <p class="lead">Sua plataforma para investir em ações da B3 de forma simples e segura.</p>
            <hr class="my-4" style="border-color: rgba(255,255,255,0.3);">
            <p>Comece agora mesmo com R$ 5.000,00 para investir!</p>
            <div class="d-flex gap-3">
                <a class="btn btn-light btn-lg" href="{{ route('register') }}">Criar Conta</a>
                <a class="btn btn-outline-light btn-lg" href="{{ route('login') }}">Fazer Login</a>
            </div>
        </div>
        
        <div class="row mt-5">
            <div class="col-md-4 mb-3">
                <x-card title="🔍 Consultar">
                    Consulte cotações em tempo real das ações listadas na B3.
                </x-card>
            </div>
            <div class="col-md-4 mb-3">
                <x-card title="💰 Comprar & Vender">
                    Realize operações de compra e venda de ações de forma rápida.
                </x-card>
            </div>
            <div class="col-md-4 mb-3">
                <x-card title="📊 Acompanhar">
                    Monitore seu portfolio e histórico de transações.
                </x-card>
            </div>
        </div>
    </div>
</div>
@endsection