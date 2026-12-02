@extends('layouts.app')

@section('title', 'Vender Ações - Finance App')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        @if($portfolio->count() > 0)
            <x-card title="💸 Vender Ações">
                <div class="alert alert-success">
                    <strong>💰 Saldo Atual:</strong> 
                    R$ {{ number_format(Auth::user()->cash, 2, ',', '.') }}
                </div>
                
                <x-stock-form 
                    :action="route('stocks.sell')" 
                    buttonText="Vender Ações" 
                    :showQuantity="true" 
                    :stocks="$portfolio"
                />
                
                <hr class="my-4">
                
                <div class="bg-danger bg-opacity-10 border border-danger rounded p-3">
                    <h6>⚠️ Importante:</h6>
                    <ul class="mb-0 small">
                        <li>Você só pode vender ações que possui</li>
                        <li>A venda será feita pelo preço atual de mercado</li>
                        <li>Não é possível vender mais ações do que possui</li>
                        <li>O dinheiro será creditado imediatamente</li>
                    </ul>
                </div>
            </x-card>
            
            <div class="mt-4">
                <x-card title="📊 Suas Ações Disponíveis">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Código</th>
                                    <th>Quantidade</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($portfolio as $stock)
                                    <tr>
                                        <td><strong>{{ $stock->symbol }}</strong></td>
                                        <td>{{ $stock->quantity }} ações</td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-danger" 
                                                    onclick="selectStock('{{ $stock->symbol }}', {{ $stock->quantity }})">
                                                Selecionar para Venda
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </x-card>
            </div>
        @else
            <x-card title="💸 Vender Ações">
                <div class="text-center py-5">
                    <div class="display-1">📭</div>
                    <h4>Você não possui ações para vender</h4>
                    <p class="text-muted">Que tal comprar algumas ações primeiro?</p>
                    <a href="{{ route('stocks.buy') }}" class="btn btn-primary">
                        🛒 Comprar Ações
                    </a>
                </div>
            </x-card>
        @endif
    </div>
</div>

<script>
    function selectStock(symbol, maxQuantity) {
        document.getElementById('symbol').value = symbol;
        document.getElementById('quantity').setAttribute('max', maxQuantity);
        document.getElementById('quantity').focus();
        
        // Atualizar placeholder
        document.getElementById('quantity').placeholder = `Máximo: ${maxQuantity}`;
    }
</script>
@endsection