<?php

namespace App\Http\Controllers;

use App\Models\ProductActivity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductActivityController extends Controller
{
    public function index(Request $request): View
    {
        $activities = ProductActivity::query()
            ->with('product:id,name')
            ->when($request->filled('event'), fn (Builder $query): Builder => $query->where('event', $request->query('event')))
            ->latest()
            ->paginate(25)
            ->withQueryString();

        return view('admin.activities.index', compact('activities'));
    }
}
