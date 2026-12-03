<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $invoices = Invoice::with('client')
            ->where('user_id', $request->user()->id)
            ->latest('issued_on')
            ->paginate(15);

        return view('invoices.index', compact('invoices'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'client_id' => ['required', Rule::exists('clients', 'id')->where('user_id', $request->user()->id)],
            'issued_on' => ['required', 'date'],
            'due_on' => ['required', 'date', 'after_or_equal:issued_on'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.description' => ['required', 'string', 'max:255'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.rate' => ['required', 'numeric', 'min:0'],
        ]);

        $invoice = DB::transaction(function () use ($data, $request) {
            $invoice = Invoice::create([
                'user_id' => $request->user()->id,
                'client_id' => $data['client_id'],
                'number' => 'INV-' . now()->format('Y') . '-' . str_pad((string) (Invoice::count() + 1), 3, '0', STR_PAD_LEFT),
                'issued_on' => $data['issued_on'],
                'due_on' => $data['due_on'],
                'status' => 'unpaid',
                'total' => 0,
            ]);

            $invoice->items()->createMany($data['items']);
            $invoice->load('items');
            $invoice->recalculateTotal();

            return $invoice;
        });

        return redirect()->route('invoices.show', $invoice)->with('status', 'Invoice created.');
    }

    public function show(Request $request, Invoice $invoice)
    {
        abort_unless($invoice->user_id === $request->user()->id, 403);

        $invoice->load('client', 'items');

        return view('invoices.show', compact('invoice'));
    }

    public function markPaid(Request $request, Invoice $invoice)
    {
        abort_unless($invoice->user_id === $request->user()->id, 403);

        $invoice->update(['status' => 'paid']);

        return back()->with('status', 'Invoice marked as paid.');
    }
}
