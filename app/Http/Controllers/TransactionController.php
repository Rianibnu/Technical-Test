<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\Master;
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::orderBy('created_at', 'desc')->get();
        return Inertia::render('transaction/index', [
            'transactions' => $transactions
        ]);
    }

    public function create()
    {
        $masters = Master::where('stock', '>', 0)->get();
        return Inertia::render('transaction/create', [
            'masters' => $masters
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.master_id' => 'required|exists:masters,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric|min:0',
        ]);

        try {
            DB::beginTransaction();

            $total_amount = 0;
            foreach ($request->items as $item) {
                $total_amount += ($item['quantity'] * $item['price']);
            }

            $transaction = Transaction::create([
                'invoice_number' => 'INV/' . date('Y/m/d') . '/' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT),
                'total_amount' => $total_amount,
            ]);

            foreach ($request->items as $item) {
                $subtotal = $item['quantity'] * $item['price'];

                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'master_id' => $item['master_id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'subtotal' => $subtotal,
                ]);

                $master = Master::find($item['master_id']);
                if ($master->stock < $item['quantity']) {
                    throw new \Exception("Stok {$master->product_name} tidak mencukupi.");
                }
                $master->decrement('stock', $item['quantity']);
            }

            DB::commit();

            return redirect()->route('transactions.index');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Gagal menyimpan transaksi: ' . $e->getMessage()]);
        }
    }

    public function show($id)
    {
        $transaction = Transaction::with('details.master')->findOrFail($id);
        return Inertia::render('transaction/show', [
            'transaction' => $transaction
        ]);
    }
}
