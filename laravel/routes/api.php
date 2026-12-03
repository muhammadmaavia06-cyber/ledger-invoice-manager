<?php

use App\Models\Client;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/clients', fn (Request $request) => $request->user()->clients()->withSum('invoices', 'total')->get());
    Route::get('/invoices', fn (Request $request) => $request->user()->invoices()->with('client', 'items')->latest()->get());
    Route::get('/invoices/{invoice}', function (Request $request, Invoice $invoice) {
        abort_unless($invoice->user_id === $request->user()->id, 403);

        return $invoice->load('client', 'items');
    });
});
