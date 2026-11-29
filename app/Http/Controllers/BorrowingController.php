<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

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
            'items' => 'required|array|min:1',
            'items.*.book_id' => 'required|distinct|exists:books,id',
            'items.*.jumlah' => 'required|integer|min:1',
        ], [
            'member_id.required' => 'Anggota wajib dipilih.',
            'member_id.exists' => 'Anggota yang dipilih tidak tersedia.',
            'items.required' => 'Minimal satu buku harus dipilih.',
            'items.min' => 'Minimal satu buku harus dipilih.',
            'items.*.book_id.required' => 'Buku wajib dipilih.',
            'items.*.book_id.distinct' => 'Buku yang sama tidak boleh dipilih lebih dari sekali.',
            'items.*.book_id.exists' => 'Buku yang dipilih tidak tersedia.',
            'items.*.jumlah.required' => 'Jumlah wajib diisi.',
            'items.*.jumlah.integer' => 'Jumlah harus berupa angka bulat.',
            'items.*.jumlah.min' => 'Jumlah minimal 1.',
        ]);

        DB::transaction(function () use ($validated) {
            $ids = collect($validated['items'])->pluck('book_id');
            $books = Book::whereIn('id', $ids)->lockForUpdate()->get()->keyBy('id');

            // Periksa stok semua buku dulu, sebelum ada data yang disimpan
            foreach ($validated['items'] as $index => $item) {
                $book = $books[$item['book_id']];

                if ($book->stok < $item['jumlah']) {
                    throw ValidationException::withMessages([
                        "items.$index.jumlah" => "Stok buku \"{$book->judul}\" tidak mencukupi (tersisa {$book->stok}).",
                    ]);
                }
            }

            $borrowing = Borrowing::create([
                'user_id' => auth()->id(),
                'member_id' => $validated['member_id'],
                'tanggal_pinjam' => now()->toDateString(),
                'jatuh_tempo' => now()->addDays(7)->toDateString(),
                'status' => 'borrowed',
            ]);

            foreach ($validated['items'] as $item) {
                $borrowing->details()->create([
                    'book_id' => $item['book_id'],
                    'jumlah' => $item['jumlah'],
                ]);

                $books[$item['book_id']]->decrement('stok', $item['jumlah']);
            }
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