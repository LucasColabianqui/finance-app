@extends('layouts.app')

@section('title', 'Consultar Ações - Finance App')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <x-card title="🔍 Consultar Cotação de Ações">
            <p class="text-muted">Digite o código da ação para consultar o preço atual na B3.</p>
            
            <x-stock-form 
                :action="route('stocks.consult')" 
                buttonText="Consultar Cotação" 
                :showQuantity="false" 
            />
            
            <hr class="my-4">
            
            <div class="bg-light p-3 rounded">
                <h6>💡 Dicas:</h6>
                <ul class="mb-0">
                    <li>Use códigos como: BBAS3, PETR4, VALE3, ITUB4</li>
                    <li>Os preços são atualizados em tempo real</li>
                    <li>Todos os códigos devem ter no máximo 6 caracteres</li>
                </ul>
            </div>
        </x-card>
        
        <div class="mt-4">
            <x-card title="📊 Ações Populares">
                <div class="row">
                    <div class="col-md-3 mb-2">
                        <button class="btn btn-outline-primary btn-sm w-100" onclick="document.getElementById('symbol').value='BBAS3'">
                            BBAS3 - Banco do Brasil
                        </button>
                    </div>
                    <div class="col-md-3 mb-2">
                        <button class="btn btn-outline-primary btn-sm w-100" onclick="document.getElementById('symbol').value='PETR4'">
                            PETR4 - Petrobras
                        </button>
                    </div>
                    <div class="col-md-3 mb-2">
                        <button class="btn btn-outline-primary btn-sm w-100" onclick="document.getElementById('symbol').value='VALE3'">
                            VALE3 - Vale
                        </button>
                    </div>
                    <div class="col-md-3 mb-2">
                        <button class="btn btn-outline-primary btn-sm w-100" onclick="document.getElementById('symbol').value='ITUB4'">
                            ITUB4 - Itaú
                        </button>
                    </div>
                </div>
            </x-card>
        </div>
    </div>
</div>

<script>
    // Converter para maiúsculas automaticamente
    document.getElementById('symbol').addEventListener('input', function(e) {
        e.target.value = e.target.value.toUpperCase();
    });
</script>
@endsection