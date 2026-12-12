<?php

namespace App\Http\Controllers\Web;

use App\Enums\StockOperationType;
use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Seller;
use App\Models\Stock;
use App\Models\StockOperation;
use App\Services\SaleService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SellerSalesController extends Controller
{
    /**
     * Récupérer le vendeur connecté et vérifier son compte.
     */
    private function currentSeller(Request $request): Seller
    {
        $seller = $request->user()
            ->seller()
            ->with('store')
            ->firstOrFail();

        abort_unless($seller->is_active, 403);
        abort_unless($seller->store, 404);

        return $seller;
    }

    /**
     * Afficher le formulaire de vente.
     */
    public function create(Request $request)
    {
        $seller = $this->currentSeller($request);

        $stocks = Stock::with('article')
            ->where('store_id', $seller->store_id)
            ->where('quantity', '>', 0)
            ->orderBy('quantity')
            ->get();

        return view('seller.sales.create', compact(
            'seller',
            'stocks'
        ));
    }

    /**
     * Enregistrer une vente.
     */
    public function store(Request $request, SaleService $saleService)
    {
        $seller = $this->currentSeller($request);

        $validated = $request->validate([
            'article_id' => [
                'required',
                'integer',
                Rule::exists('stocks', 'article_id')
                    ->where(fn ($query) => $query
                        ->where('store_id', $seller->store_id)
                        ->where('quantity', '>', 0)),
            ],
            'quantity' => [
                'required',
                'integer',
                'min:1',
            ],
            'reason' => [
                'nullable',
                'string',
            ],
        ]);

        $article = Article::findOrFail($validated['article_id']);

        // La logique métier existante est réutilisée.
        $saleService->execute(
            $seller->store,
            $article,
            $seller,
            (int) $validated['quantity'],
            $validated['reason'] ?? null
        );

        return redirect()
            ->route('seller.sales.index')
            ->with('success', 'La vente a été enregistrée avec succès.');
    }

    /**
     * Afficher l'historique des ventes du vendeur connecté.
     */
    public function index(Request $request)
    {
        $seller = $this->currentSeller($request);

        $sales = StockOperation::with([
            'movements.store',
            'movements.article',
        ])
            ->where('seller_id', $seller->id)
            ->where('type', StockOperationType::SALE->value)
            ->latest()
            ->paginate(10);

        return view('seller.sales.index', compact(
            'seller',
            'sales'
        ));
    }
}
