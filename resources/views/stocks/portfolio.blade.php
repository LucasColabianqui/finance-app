@extends('layouts.app')

@section('title', 'Portfolio - Finance App')

@section('content')
<div class="row">
    <div class="col-12">
        <x-card title="📊 Resumo da Carteira">
            @if(count($portfolio) > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-primary">
                            <tr>
                                <th>Código</th>
                                <th>Quantidade</th>
                                <th>Preço Atual</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($portfolio as $stock)
                                <tr>
                                    <td><strong>{{ $stock['symbol'] }}</strong></td>
                                    <td>{{ $stock['quantity'] }} ações</td>
                                    <td>R$ {{ number_format($stock['currentPrice'], 2, ',', '.') }}</td>
                                    <td class="text-success">
                                        <strong>R$ {{ number_format($stock['total'], 2, ',', '.') }}</strong>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <td colspan="3"><strong>Valor em Ações:</strong></td>
                                <td class="text-success">
                                    <strong>R$ {{ number_format($totalStocks, 2, ',', '.') }}</strong>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="3"><strong>Valor em Caixa:</strong></td>
                                <td class="text-info">
                                    <strong>R$ {{ number_format($cash, 2, ',', '.') }}</strong>
                                </td>
                            </tr>
                            <tr class="table-success">
                                <td colspan="3"><strong>TOTAL GERAL:</strong></td>
                                <td>
                                    <strong class="fs-5">R$ {{ number_format($grandTotal, 2, ',', '.') }}</strong>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                
                <div class="row mt-4">
                    <div class="col-md-6">
                        <div class="card bg-success bg-opacity-10 border-success">
                            <div class="card-body text-center">
                                <h5>💰 Patrimônio Total</h5>
                                <h3 class="text-success">R$ {{ number_format($grandTotal, 2, ',', '.') }}</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card bg-info bg-opacity-10 border-info">
                            <div class="card-body text-center">
                                <h5>📈 Diversificação</h5>
                                <h3 class="text-info">{{ count($portfolio) }} {{ count($portfolio) == 1 ? 'ativo' : 'ativos' }}</h3>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="text-center py-5">
                    <div class="display-1">📈</div>
                    <h4>Sua carteira está vazia</h4>
                    <p class="text-muted">Comece a investir e construa seu patrimônio!</p>
                    <div class="d-flex gap-2 justify-content-center">
                        <a href="{{ route('stocks.consult') }}" class="btn btn-outline-primary">
                            🔍 Consultar Ações
                        </a>
                        <a href="{{ route('stocks.buy') }}" class="btn btn-primary">
                            🛒 Comprar Ações
                        </a>
                    </div>
                </div>
            @endif
        </x-card>
    </div>
</div>
@endsection