@extends('layouts.app')

@section('title', 'Histórico - Finance App')

@section('content')
<div class="row">
    <div class="col-12">
        <x-card title="📋 Histórico de Transações">
            @if($transactions->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-primary">
                            <tr>
                                <th>Símbolo</th>
                                <th>Quantidade</th>
                                <th>Preço</th>
                                <th>Tipo</th>
                                <th>Total</th>
                                <th>Transacionado em</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transactions as $transaction)
                                <tr>
                                    <td><strong>{{ $transaction->symbol }}</strong></td>
                                    <td class="{{ $transaction->quantity > 0 ? 'text-success' : 'text-danger' }}">
                                        {{ $transaction->quantity > 0 ? '+' : '' }}{{ $transaction->quantity }}
                                    </td>
                                    <td>R$ {{ number_format($transaction->price, 2, ',', '.') }}</td>
                                    <td>
                                        @if($transaction->quantity > 0)
                                            <span class="badge bg-success">✅ Compra</span>
                                        @else
                                            <span class="badge bg-danger">💸 Venda</span>
                                        @endif
                                    </td>
                                    <td class="{{ $transaction->quantity > 0 ? 'text-danger' : 'text-success' }}">
                                        {{ $transaction->quantity > 0 ? '-' : '+' }}R$ 
                                        {{ number_format(abs($transaction->quantity) * $transaction->price, 2, ',', '.') }}
                                    </td>
                                    <td>
                                        {{ $transaction->created_at->format('d/m/Y H:i:s') }}
                                        <br>
                                        <small class="text-muted">
                                            {{ $transaction->created_at->diffForHumans() }}
                                        </small>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <div class="mt-4 d-flex justify-content-center">
                    {{ $transactions->links() }}
                </div>
                
                <div class="row mt-4">
                    <div class="col-md-4">
                        <div class="card bg-success bg-opacity-10 border-success">
                            <div class="card-body text-center">
                                <h6>Compras Realizadas</h6>
                                <h4 class="text-success">
                                    {{ $transactions->where('quantity', '>', 0)->count() }}
                                </h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-danger bg-opacity-10 border-danger">
                            <div class="card-body text-center">
                                <h6>Vendas Realizadas</h6>
                                <h4 class="text-danger">
                                    {{ $transactions->where('quantity', '<', 0)->count() }}
                                </h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-info bg-opacity-10 border-info">
                            <div class="card-body text-center">
                                <h6>Total de Operações</h6>
                                <h4 class="text-info">{{ $transactions->count() }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="text-center py-5">
                    <div class="display-1">📋</div>
                    <h4>Nenhuma transação encontrada</h4>
                    <p class="text-muted">Suas operações de compra e venda aparecerão aqui.</p>
                    <div class="d-flex gap-2 justify-content-center">
                        <a href="{{ route('stocks.consult') }}" class="btn btn-outline-primary">
                            🔍 Consultar Ações
                        </a>
                        <a href="{{ route('stocks.buy') }}" class="btn btn-primary">
                            🛒 Fazer Primeira Compra
                        </a>
                    </div>
                </div>
            @endif
        </x-card>
    </div>
</div>
@endsection