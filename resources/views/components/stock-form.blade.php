@props(['action', 'method' => 'POST', 'buttonText', 'showQuantity' => true, 'stocks' => null])

<form action="{{ $action }}" method="POST">
    @csrf
    @if($method !== 'POST')
        @method($method)
    @endif
    
    <div class="mb-3">
        @if($stocks)
            <label for="symbol" class="form-label">Selecione a Ação:</label>
            <select name="symbol" id="symbol" class="form-select @error('symbol') is-invalid @enderror" required>
                <option value="">Selecione uma ação</option>
                @foreach($stocks as $stock)
                    <option value="{{ $stock->symbol }}">
                        {{ $stock->symbol }} ({{ $stock->quantity }} ações)
                    </option>
                @endforeach
            </select>
        @else
            <label for="symbol" class="form-label">Código da Ação:</label>
            <input type="text" name="symbol" id="symbol" 
                   class="form-control @error('symbol') is-invalid @enderror" 
                   placeholder="Ex: BBAS3" 
                   value="{{ old('symbol') }}" 
                   style="text-transform: uppercase;" required>
        @endif
        @error('symbol')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    @if($showQuantity)
        <div class="mb-3">
            <label for="quantity" class="form-label">Quantidade:</label>
            <input type="number" name="quantity" id="quantity" 
                   class="form-control @error('quantity') is-invalid @enderror" 
                   min="1" value="{{ old('quantity') }}" required>
            @error('quantity')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    @endif

    <button type="submit" class="btn btn-primary">{{ $buttonText }}</button>
</form>