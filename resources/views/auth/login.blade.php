@extends('layouts.app')

@section('title', 'Login - Finance App')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <x-card title="Fazer Login">
            <form method="POST" action="{{ route('login') }}">
                @csrf
                
                <div class="mb-3">
                    <label for="email" class="form-label">Email:</label>
                    <input type="email" name="email" id="email" 
                           class="form-control @error('email') is-invalid @enderror" 
                           value="{{ old('email') }}" required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Senha:</label>
                    <input type="password" name="password" id="password" 
                           class="form-control @error('password') is-invalid @enderror" required>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-success btn-lg">Entrar</button>
                </div>
            </form>
            
            <hr>
            <p class="text-center mb-0">
                Não tem uma conta? <a href="{{ route('register') }}">Registrar-se</a>
            </p>
        </x-card>
    </div>
</div>
@endsection