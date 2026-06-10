<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Borrower;

class BorrowerController extends Controller
{
    public function index()
    {
        $borrowers = Borrower::all();
        return view('borrowers.index', compact('borrowers'));
    }

    public function create()
    {
        return view('borrowers.create');
    }

    public function store(Request $request)
    {
        Borrower::create([
            'nama' => $request->nama,
            'kelas' => $request->kelas,
            'no_hp' => $request->no_hp
        ]);

        return redirect()->route('borrowers.index');
    }

    public function edit(Borrower $borrower)
    {
        return view('borrowers.edit', compact('borrower'));
    }

    public function update(Request $request, Borrower $borrower)
    {
        $borrower->update([
            'nama' => $request->nama,
            'kelas' => $request->kelas,
            'no_hp' => $request->no_hp
        ]);

        return redirect()->route('borrowers.index');
    }

    public function destroy(Borrower $borrower)
    {
        $borrower->delete();

        return redirect()->route('borrowers.index');
    }
}