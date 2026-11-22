<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BorrowingController extends Controller
{
    public function index()
    {
        $borrowings = Borrowing::with(['member', 'user', 'details.book'])
            ->latest()
            ->get();

        return view('borrowings.index', compact('borrowings'));
    }

    public function create()
    {
        $members = Member::orderBy('nama')->get();
        $books = Book::where('stok', '>', 0)->orderBy('judul')->get();

        return view('borrowings.create', compact('members', 'books'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'book_id' => 'required|exists:books,id',
            'jumlah' => 'required|integer|min:1',
        ], [
            'member_id.required' => 'Anggota wajib dipilih.',
            'member_id.exists' => 'Anggota yang dipilih tidak tersedia.',
            'book_id.required' => 'Buku wajib dipilih.',
            'book_id.exists' => 'Buku yang dipilih tidak tersedia.',
            'jumlah.required' => 'Jumlah wajib diisi.',
            'jumlah.integer' => 'Jumlah harus berupa angka bulat.',
            'jumlah.min' => 'Jumlah minimal 1.',
        ]);

        $book = Book::findOrFail($validated['book_id']);

        if ($book->stok < 1) {
            return back()
                ->withErrors(['book_id' => 'Stok buku habis, buku tidak dapat dipinjam.'])
                ->withInput();
        }

        if ($book->stok < $validated['jumlah']) {
            return back()
                ->withErrors(['jumlah' => 'Stok buku tidak mencukupi.'])
                ->withInput();
        }

        DB::transaction(function () use ($validated, $book) {
            $borrowing = Borrowing::create([
                'user_id' => auth()->id(),
                'member_id' => $validated['member_id'],
                'tanggal_pinjam' => now()->toDateString(),
                'jatuh_tempo' => now()->addDays(7)->toDateString(),
                'status' => 'borrowed',
            ]);

            $borrowing->details()->create([
                'book_id' => $book->id,
                'jumlah' => $validated['jumlah'],
            ]);

            $book->decrement('stok', $validated['jumlah']);
        });

        return redirect()
            ->route('borrowings.index')
            ->with('success', 'Peminjaman berhasil disimpan.');
    }

    public function returnBook(Borrowing $borrowing)
    {
        if ($borrowing->status !== 'borrowed') {
            return redirect()
                ->route('borrowings.index')
                ->with('error', 'Transaksi ini sudah dikembalikan.');
        }

        DB::transaction(function () use ($borrowing) {
            $borrowing->update([
                'tanggal_kembali' => now()->toDateString(),
                'status' => 'returned',
            ]);

            foreach ($borrowing->details as $detail) {
                $detail->book->increment('stok', $detail->jumlah);
            }
        });

        return redirect()
            ->route('borrowings.index')
            ->with('success', 'Buku berhasil dikembalikan.');
    }
}