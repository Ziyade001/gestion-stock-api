<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\StockOperation;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StockOperationsController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'type' => ['nullable', 'in:supply,sale,transfer'],
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $type = $validated['type'] ?? null;
        $search = trim($validated['search'] ?? '');

        $operations = StockOperation::query()
            ->with([
                'seller',
                'movements.store',
                'movements.article',
            ])
            ->when($type, function ($query, $type) {
                $query->where('type', $type);
            })
            ->when($search !== '', function ($query) use ($search) {
                $term = "%{$search}%";

                $query->where(function ($subQuery) use ($term) {
                    $subQuery
                        ->where('reason', 'like', $term)
                        ->orWhereHas('seller', function ($sellerQuery) use ($term) {
                            $sellerQuery
                                ->where('first_name', 'like', $term)
                                ->orWhere('last_name', 'like', $term)
                                ->orWhere('email', 'like', $term);
                        })
                        ->orWhereHas('movements', function ($movementQuery) use ($term) {
                            $movementQuery
                                ->whereHas('store', function ($storeQuery) use ($term) {
                                    $storeQuery->where('name', 'like', $term);
                                })
                                ->orWhereHas('article', function ($articleQuery) use ($term) {
                                    $articleQuery
                                        ->where('name', 'like', $term)
                                        ->orWhere('sku', 'like', $term);
                                });
                        });
                });
            })
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('manager.stock-operations.index', compact(
            'operations',
            'type',
            'search'
        ));
    }
}
