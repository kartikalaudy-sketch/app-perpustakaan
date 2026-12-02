{{-- File: resources/views/loans/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Daftar Peminjaman')

@section('content')
    <h1>Daftar Peminjaman</h1>

    @if ($errors->any())
        <div style="background: #fee2e2; color: #b91c1c; padding: 10px; border-radius: 4px; margin-bottom: 15px;">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <p><a href="{{ route('loans.create') }}" class="btn">+ Tambah Peminjaman</a></p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Anggota</th>
                <th>Petugas</th>
                <th>Buku</th>
                <th>Tgl Pinjam</th>
                <th>Tenggat (7 Hari)</th>
                <th>Tgl Kembali</th>
                <th>Status & Denda</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($loans as $loan)
                @php
                    $batasTenggat = \Carbon\Carbon::parse($loan->due_date ?? \Carbon\Carbon::parse($loan->tanggal_pinjam)->addDays(7));
                    $isOverdue = ($loan->status !== 'dikembalikan') && \Carbon\Carbon::now()->startOfDay()->gt($batasTenggat->startOfDay());
                @endphp
                <tr>
                    <td>{{ $loan->id }}</td>
                    <td>{{ $loan->member->nama }}</td>
                    <td>{{ $loan->user->name }}</td>
                    <td>
                        @foreach ($loan->loanItems as $item)
                            {{ $item->book->judul }}@if (!$loop->last), @endif
                        @endforeach
                    </td>
                    <td>{{ $loan->tanggal_pinjam }}</td>
                    <td>{{ $batasTenggat->format('Y-m-d') }}</td>
                    <td>{{ $loan->status === 'dikembalikan' ? $loan->tanggal_kembali : '-' }}</td>
                    <td>
                        @if ($isOverdue)
                            <span style="display: inline-block; background: #dc2626; color: #fff; padding: 3px 8px; border-radius: 4px; font-weight: bold; font-size: 12px;">
                                Tenggat Waktu Habis
                            </span>
                            <div style="color: #b91c1c; font-size: 12px; margin-top: 4px;">
                                Denda: Wajib membawa buku lain untuk perpustakaan
                            </div>
                        @elseif ($loan->status === 'dikembalikan')
                            <span style="display: inline-block; background: #16a34a; color: #fff; padding: 3px 8px; border-radius: 4px; font-size: 12px;">
                                Dikembalikan
                            </span>
                            @if ($loan->fine_book)
                                <div style="color: #374151; font-size: 12px; margin-top: 4px;">
                                    Buku Denda: <strong>{{ $loan->fine_book }}</strong>
                                </div>
                            @endif
                        @else
                            <span style="display: inline-block; background: #f59e0b; color: #fff; padding: 3px 8px; border-radius: 4px; font-size: 12px;">
                                {{ ucfirst($loan->status) }}
                            </span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('loans.show', $loan->id) }}">Detail</a>
                        |
                        <a href="{{ route('loans.edit', $loan->id) }}">Edit</a>
                        |
                        <form class="inline" action="{{ route('loans.destroy', $loan->id) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Hapus</button>
                        </form>

                        @if ($loan->status !== 'dikembalikan')
                            <form action="{{ route('loans.kembalikan', $loan->id) }}" method="POST" style="margin-top: 8px; padding-top: 6px; border-top: 1px dashed #ccc;">
                                @csrf
                                @method('PUT')

                                @if ($isOverdue)
                                    <input type="text" name="fine_book" placeholder="Judul buku denda..." required
                                           style="padding: 4px; font-size: 12px; border: 1px solid #dc2626; border-radius: 3px; width: 150px; margin-bottom: 4px; display: block;">
                                @endif

                                <button type="submit" style="background: #2563eb; color: #fff; border: none; padding: 4px 8px; border-radius: 3px; font-size: 12px; cursor: pointer;">
                                    Kembalikan
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9">Belum ada data peminjaman.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $loans->links() }}
@endsection