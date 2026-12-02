<nav class="navbar navbar-expand-lg navbar-dark bg-success">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">Finance App</a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <div class="navbar-nav me-auto">
                <a class="nav-link" href="{{ route('stocks.consult') }}">Consultar</a>
                <a class="nav-link" href="{{ route('stocks.buy') }}">Comprar</a>
                <a class="nav-link" href="{{ route('stocks.sell') }}">Vender</a>
                <a class="nav-link" href="{{ route('stocks.history') }}">Histórico</a>
            </div>
            
            <div class="navbar-nav">
                <span class="navbar-text me-3">
                    Olá, {{ Auth::user()->name }}! | Saldo: R$ {{ number_format(Auth::user()->cash, 2, ',', '.') }}
                </span>
                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                </form>
            </div>
        </div>
    </div>
</nav>