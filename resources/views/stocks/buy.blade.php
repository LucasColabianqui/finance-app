@extends('layouts.app')

@section('title', 'Comprar Ações - Finance App')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="row">
            <div class="col-md-8">
                <x-card title="🛒 Comprar Ações">
                    <div class="alert alert-info">
                        <strong>💰 Saldo Disponível:</strong> 
                        R$ {{ number_format(Auth::user()->cash, 2, ',', '.') }}
                    </div>
                    
                    <x-stock-form 
                        :action="route('stocks.buy')" 
                        buttonText="Comprar Ações" 
                        :showQuantity="true" 
                    />
                    
                    <hr class="my-4">
                    
                    <div class="bg-warning bg-opacity-10 border border-warning rounded p-3">
                        <h6>⚠️ Atenção:</h6>
                        <ul class="mb-0 small">
                            <li>Certifique-se de que o código da ação está correto</li>
                            <li>A compra será feita pelo preço atual de mercado</li>
                            <li>Verifique se possui saldo suficiente</li>
                            <li>A operação não pode ser desfeita</li>
                        </ul>
                    </div>
                </x-card>
            </div>
            
            <div class="col-md-4">
                <x-card title="💡 Calculadora Rápida">
                    <div class="mb-3">
                        <label class="form-label">Preço por ação:</label>
                        <input type="number" id="calc-price" class="form-control" step="0.01" placeholder="R$ 0,00">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Quantidade:</label>
                        <input type="number" id="calc-qty" class="form-control" min="1" placeholder="0">
                    </div>
                    <div class="bg-light p-2 rounded">
                        <strong>Total: R$ <span id="calc-total">0,00</span></strong>
                    </div>
                </x-card>
                
                <div class="mt-3">
                    <x-card title="📈 Suas Ações">
                        @php
                            $portfolio = Auth::user()->portfolio()->where('quantity', '>', 0)->get();
                        @endphp
                        
                        @if($portfolio->count() > 0)
                            @foreach($portfolio as $stock)
                                <div class="d-flex justify-content-between align-items-center border-bottom py-1">
                                    <span>{{ $stock->symbol }}</span>
                                    <small class="text-muted">{{ $stock->quantity }} ações</small>
                                </div>
                            @endforeach
                        @else
                            <p class="text-muted mb-0">Você ainda não possui ações.</p>
                        @endif
                    </x-card>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Converter símbolo para maiúsculas
    document.getElementById('symbol').addEventListener('input', function(e) {
        e.target.value = e.target.value.toUpperCase();
    });
    
    // Calculadora
    function updateCalculator() {
        const price = parseFloat(document.getElementById('calc-price').value) || 0;
        const qty = parseInt(document.getElementById('calc-qty').value) || 0;
        const total = price * qty;
        document.getElementById('calc-total').textContent = total.toLocaleString('pt-BR', {minimumFractionDigits: 2});
    }
    
    document.getElementById('calc-price').addEventListener('input', updateCalculator);
    document.getElementById('calc-qty').addEventListener('input', updateCalculator);
</script>
@endsection