<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Waste;
use App\Models\Transaction;
use Illuminate\Http\Request;

class BankSampahController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'customers' => Customer::latest()->get(),
            'wastes' => Waste::latest()->get(),
            'transactions' => Transaction::with(['customer', 'waste'])
                ->latest()->get(),
            'totalCustomers' => Customer::count(),
            'totalTransactions' => Transaction::count(),
            'totalWeight' => Transaction::sum('weight'),
            'totalMoney' => Transaction::sum('total'),
        ]);
    }

    public function storeCustomer(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string',
        ]);

        Customer::create($data);

        return back()->with('success', 'Nasabah berhasil ditambahkan!');
    }

    public function deleteCustomer($id)
    {
        Customer::findOrFail($id)->delete();

        return back()->with('success', 'Nasabah berhasil dihapus!');
    }

    public function storeWaste(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'price_per_kg' => 'required|numeric|min:0',
        ]);

        Waste::create($data);

        return back()->with('success', 'Jenis sampah berhasil ditambahkan!');
    }

    public function deleteWaste($id)
    {
        Waste::findOrFail($id)->delete();

        return back()->with('success', 'Jenis sampah berhasil dihapus!');
    }

    public function storeTransaction(Request $request)
    {
        $data = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'waste_id' => 'required|exists:wastes,id',
            'weight' => 'required|numeric|gt:0',
        ]);

        $waste = Waste::findOrFail($data['waste_id']);

        $data['price_per_kg'] = $waste->price_per_kg;
        $data['total'] = $data['weight'] * $waste->price_per_kg;

        Transaction::create($data);

        return back()->with('success', 'Transaksi berhasil disimpan!');
    }

    public function deleteTransaction($id)
    {
        Transaction::findOrFail($id)->delete();

        return back()->with('success', 'Transaksi berhasil dihapus!');
    }
}