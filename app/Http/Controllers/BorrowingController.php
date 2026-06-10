<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Borrowing;
use App\Models\Borrower;
use App\Models\Item;

class BorrowingController extends Controller
{
    public function index()
    {
        $borrowings = Borrowing::with(['borrower', 'item'])->get();

        return view('borrowings.index', compact('borrowings'));
    }

    public function create()
    {
        $borrowers = Borrower::all();
        $items = Item::all();

        return view('borrowings.create', compact('borrowers', 'items'));
    }

    public function store(Request $request)
    {
        Borrowing::create([
            'borrower_id' => $request->borrower_id,
            'item_id' => $request->item_id,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'status' => $request->status,
        ]);

        return redirect()->route('borrowings.index');
    }

    public function edit(Borrowing $borrowing)
    {
        $borrowers = Borrower::all();
        $items = Item::all();

        return view('borrowings.edit', compact(
            'borrowing',
            'borrowers',
            'items'
        ));
    }

    public function update(Request $request, Borrowing $borrowing)
    {
        $borrowing->update([
            'borrower_id' => $request->borrower_id,
            'item_id' => $request->item_id,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'status' => $request->status,
        ]);

        return redirect()->route('borrowings.index');
    }

    public function destroy(Borrowing $borrowing)
    {
        $borrowing->delete();

        return redirect()->route('borrowings.index');
    }
}