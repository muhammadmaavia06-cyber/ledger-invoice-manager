<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Invoice;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $invoices = Invoice::where('user_id', $request->user()->id);

        return view('dashboard', [
            'collected' => (clone $invoices)->where('status', 'paid')->sum('total'),
            'outstanding' => (clone $invoices)->where('status', '!=', 'paid')->sum('total'),
            'overdue' => (clone $invoices)->where('status', '!=', 'paid')
                ->whereDate('due_on', '<', now())->sum('total'),
            'clients' => Client::where('user_id', $request->user()->id)->count(),
            'recent' => (clone $invoices)->with('client')->latest('issued_on')->take(5)->get(),
        ]);
    }
}
