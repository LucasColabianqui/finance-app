<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;
use App\Models\Transaction;
use App\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StockController extends Controller
{
    private $stockService;

    public function __construct(StockService $stockService)
    {
        $this->stockService = $stockService;
    }

    // CONSULTAR
    public function showConsult()
    {
        return view('stocks.consult');
    }

    public function consult(Request $request)
    {
        $request->validate([
            'symbol' => 'required|string|max:10|regex:/^[A-Z0-9]+$/'
        ], [
            'symbol.required' => 'O código da ação é obrigatório.',
            'symbol.regex' => 'O código deve conter apenas letras e números.',
        ]);

        $symbol = strtoupper($request->symbol);
        $result = $this->stockService->getStockPrice($symbol);

        if ($result['success']) {
            $message = "O valor atual da ação do(a) {$result['longName']} é de R$" . number_format($result['regularMarketPrice'], 2, ',', '.');
            return back()->with('success', $message);
        }

        return back()->with('error', 'Código não encontrado ou inválido.')->withInput();
    }

    // COMPRAR
    public function showBuy()
    {
        return view('stocks.buy');
    }

    public function buy(Request $request)
    {
        $request->validate([
            'symbol' => 'required|string|max:10|regex:/^[A-Z0-9]+$/',
            'quantity' => 'required|integer|min:1|max:10000'
        ], [
            'symbol.required' => 'O código da ação é obrigatório.',
            'symbol.regex' => 'O código deve conter apenas letras e números.',
            'quantity.required' => 'A quantidade é obrigatória.',
            'quantity.min' => 'Quantidade mínima é 1.',
            'quantity.max' => 'Quantidade máxima é 10.000 por operação.',
        ]);

        $symbol = strtoupper($request->symbol);
        $quantity = $request->quantity;
        $user = Auth::user();

        // Consultar preço atual
        $result = $this->stockService->getStockPrice($symbol);

        if (!$result['success']) {
            return back()->with('error', 'Código de ação não encontrado.')->withInput();
        }

        $price = $result['regularMarketPrice'];
        $totalCost = $price * $quantity;

        // Verificar se tem saldo suficiente
        if ($user->cash < $totalCost) {
            $needed = number_format($totalCost - $user->cash, 2, ',', '.');
            return back()->with('error', "Saldo insuficiente. Você precisa de mais R$ {$needed} para esta compra.")->withInput();
        }

        try {
            DB::transaction(function () use ($user, $symbol, $quantity, $price, $totalCost) {
                // Atualizar o caixa do usuário
                $user->cash -= $totalCost;
                $user->save();

                // Atualizar portfolio
                $portfolio = Portfolio::where('user_id', $user->id)
                                     ->where('symbol', $symbol)
                                     ->first();

                if ($portfolio) {
                    $portfolio->quantity += $quantity;
                    $portfolio->save();
                } else {
                    Portfolio::create([
                        'user_id' => $user->id,
                        'symbol' => $symbol,
                        'quantity' => $quantity
                    ]);
                }

                // Registrar transação
                Transaction::create([
                    'user_id' => $user->id,
                    'symbol' => $symbol,
                    'quantity' => $quantity,
                    'price' => $price
                ]);
            });

            $totalFormatted = number_format($totalCost, 2, ',', '.');
            return redirect()->route('stocks.portfolio')->with('success', "Compra realizada com sucesso! Total: R$ {$totalFormatted}");
            
        } catch (\Exception $e) {
            return back()->with('error', 'Erro interno. Tente novamente.')->withInput();
        }
    }

    // VENDER
    public function showSell()
    {
        $user = Auth::user();
        $portfolio = $user->portfolio()->where('quantity', '>', 0)->get();
        return view('stocks.sell', compact('portfolio'));
    }

    public function sell(Request $request)
    {
        $request->validate([
            'symbol' => 'required|string|max:10',
            'quantity' => 'required|integer|min:1'
        ], [
            'symbol.required' => 'Selecione uma ação.',
            'quantity.required' => 'A quantidade é obrigatória.',
            'quantity.min' => 'Quantidade mínima é 1.',
        ]);

        $symbol = strtoupper($request->symbol);
        $quantity = $request->quantity;
        $user = Auth::user();

        // Verificar se possui a ação
        $portfolio = Portfolio::where('user_id', $user->id)
                             ->where('symbol', $symbol)
                             ->first();

        if (!$portfolio) {
            return back()->with('error', 'Você não possui esta ação em sua carteira.')->withInput();
        }

        if ($portfolio->quantity < $quantity) {
            return back()->with('error', "Você possui apenas {$portfolio->quantity} ações do {$symbol}. Não é possível vender {$quantity} ações.")->withInput();
        }

        // Consultar preço atual
        $result = $this->stockService->getStockPrice($symbol);

        if (!$result['success']) {
            return back()->with('error', 'Erro ao consultar preço da ação. Tente novamente.')->withInput();
        }

        $price = $result['regularMarketPrice'];
        $totalValue = $price * $quantity;

        try {
            DB::transaction(function () use ($user, $portfolio, $symbol, $quantity, $price, $totalValue) {
                // Atualizar o caixa do usuário
                $user->cash += $totalValue;
                $user->save();

                // Atualizar portfolio
                $portfolio->quantity -= $quantity;
                if ($portfolio->quantity == 0) {
                    $portfolio->delete();
                } else {
                    $portfolio->save();
                }

                // Registrar transação (quantidade negativa para venda)
                Transaction::create([
                    'user_id' => $user->id,
                    'symbol' => $symbol,
                    'quantity' => -$quantity,
                    'price' => $price
                ]);
            });

            $totalFormatted = number_format($totalValue, 2, ',', '.');
            return redirect()->route('stocks.portfolio')->with('success', "Venda realizada com sucesso! Você recebeu R$ {$totalFormatted}");
            
        } catch (\Exception $e) {
            return back()->with('error', 'Erro interno. Tente novamente.')->withInput();
        }
    }

    // PORTFOLIO (resumo da carteira)
    public function portfolio()
    {
        $user = Auth::user();
        $portfolio = $user->portfolio()->where('quantity', '>', 0)->get();
        
        $portfolioData = [];
        $totalStocks = 0;

        foreach ($portfolio as $stock) {
            $result = $this->stockService->getStockPrice($stock->symbol);
            if ($result['success']) {
                $currentPrice = $result['regularMarketPrice'];
                $total = $currentPrice * $stock->quantity;
                $totalStocks += $total;

                $portfolioData[] = [
                    'symbol' => $stock->symbol,
                    'quantity' => $stock->quantity,
                    'currentPrice' => $currentPrice,
                    'total' => $total
                ];
            }
        }

        return view('stocks.portfolio', [
            'portfolio' => $portfolioData,
            'cash' => $user->cash,
            'totalStocks' => $totalStocks,
            'grandTotal' => $user->cash + $totalStocks
        ]);
    }

    // HISTÓRICO
    public function history()
    {
        $user = Auth::user();
        $transactions = $user->transactions()
                            ->orderBy('created_at', 'desc')
                            ->paginate(15);
        
        return view('stocks.history', compact('transactions'));
    }
}