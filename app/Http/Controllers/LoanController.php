<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Loan;
use App\Models\Member;
use App\Models\Book;
use Carbon\Carbon;

class LoanController extends Controller
{
    public function index()
    {
        $loans = Loan::with(['member', 'user', 'loanItems.book'])->paginate(10);

        return view('loans.index', compact('loans'));
    }

    public function create()
    {
        $members = Member::all();
        $books = Book::all();

        return view('loans.create', compact('members', 'books'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id' => 'required|integer|exists:members,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'nullable|date|after_or_equal:tanggal_pinjam',
            'book_ids' => 'required|array|min:1',
            'book_ids.*' => 'integer|exists:books,id',
        ]);

        // Otomatis set tenggat 7 hari dari tanggal_pinjam
        $tenggat7Hari = Carbon::parse($validated['tanggal_pinjam'])->addDays(7)->toDateString();

        $loan = Loan::create([
            'member_id' => $validated['member_id'],
            'user_id' => auth()->id(),
            'tanggal_pinjam' => $validated['tanggal_pinjam'],
            'tanggal_kembali' => $validated['tanggal_kembali'] ?? $tenggat7Hari,
            'due_date' => $tenggat7Hari,
            'status' => 'dipinjam',
        ]);

        foreach ($validated['book_ids'] as $bookId) {
            $loan->loanItems()->create(['book_id' => $bookId]);
        }

        return redirect()->route('loans.index')
            ->with('success', 'Transaksi peminjaman berhasil dibuat (Tenggat 7 hari: ' . $tenggat7Hari . ').');
    }

    public function show(string $id)
    {
        $loan = Loan::with(['member', 'user', 'loanItems.book'])->findOrFail($id);

        return view('loans.show', compact('loan'));
    }

    public function edit(string $id)
    {
        $loan = Loan::with(['member', 'user', 'loanItems.book'])->findOrFail($id);

        return view('loans.edit', compact('loan'));
    }

    public function update(Request $request, string $id)
    {
        $loan = Loan::findOrFail($id);

        $validated = $request->validate([
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
            'status' => 'required|in:dipinjam,dikembalikan,terlambat',
        ], [
            'tanggal_kembali.required' => 'Tanggal kembali wajib diisi.',
            'tanggal_kembali.after_or_equal' => 'Tanggal kembali tidak boleh sebelum tanggal pinjam.',
        ]);

        $loan->update($validated);

        return redirect()->route('loans.index')
            ->with('success', 'Transaksi peminjaman berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $loan = Loan::findOrFail($id);
        $loan->loanItems()->delete();
        $loan->delete();

        return redirect()->route('loans.index')
            ->with('success', 'Transaksi peminjaman berhasil dihapus.');
    }

    public function kembalikan(Request $request, string $id)
    {
        $loan = Loan::with('member')->findOrFail($id);

        // Cek apakah melewati tenggat 7 hari dari tanggal_pinjam
        $batasKembali = Carbon::parse($loan->due_date ?? Carbon::parse($loan->tanggal_pinjam)->addDays(7));
        $isOverdue = Carbon::now()->startOfDay()->gt($batasKembali->startOfDay());

        if ($isOverdue) {
            $request->validate([
                'fine_book' => 'required|string|max:255',
            ], [
                'fine_book.required' => 'Tenggat waktu 7 hari habis! Wajib mengisi judul buku lain sebagai denda untuk perpustakaan.',
            ]);

            // Cek apakah buku dengan judul sama sudah ada di perpustakaan
            $existingBook = Book::where('judul', $request->fine_book)->first();

            if ($existingBook) {
                $existingBook->increment('stok', 1);
            } else {
                // Otomatis tambahkan sebagai buku baru di tabel books
                $kategoriId = \App\Models\Category::first()?->id;

                Book::create([
                    'judul'       => $request->fine_book,
                    'penulis'     => 'Denda - ' . ($loan->member->nama ?? 'Anggota'),
                    'penerbit'    => 'Sumbangan Denda Perpustakaan',
                    'tahun_terbit'=> date('Y'),
                    'stok'        => 1,
                    'category_id' => $kategoriId,
                ]);
            }
        }

        $loan->update([
            'tanggal_kembali' => now()->toDateString(),
            'status'          => 'dikembalikan',
            'fine_book'       => $request->fine_book,
        ]);

        $pesan = $isOverdue
            ? 'Buku berhasil dikembalikan & buku denda "' . $request->fine_book . '" otomatis ditambahkan ke koleksi perpustakaan.'
            : 'Buku berhasil dikembalikan.';

        return redirect()->route('loans.index')->with('success', $pesan);
    }
}
