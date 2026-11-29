@extends('layouts.app')

@section('title', 'Peminjaman Baru - Library System')

@section('content')
    <h2>Peminjaman Baru</h2>

    @php
        $rows = old('items', [['book_id' => '', 'jumlah' => 1]]);
        $nextIndex = collect(array_keys($rows))->map(fn ($k) => (int) $k)->max() + 1;
    @endphp

    <form action="{{ route('borrowings.store') }}" method="POST">
        @csrf

        <div style="margin-bottom: 15px;">
            <label for="member_id">Anggota</label><br>
            <select name="member_id" id="member_id">
                <option value="">Pilih anggota</option>
                @foreach($members as $member)
                    <option value="{{ $member->id }}" @selected(old('member_id') == $member->id)>
                        {{ $member->kode_anggota }} - {{ $member->nama }}
                    </option>
                @endforeach
            </select>
            @error('member_id')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <h3>Buku yang dipinjam</h3>

        @error('items')
            <p style="color: red;">{{ $message }}</p>
        @enderror

        <div id="item-rows" data-next-index="{{ $nextIndex }}">
            @foreach($rows as $i => $row)
                <div class="item-row" style="display: flex; gap: 15px; align-items: flex-start; flex-wrap: wrap; margin-bottom: 10px;">
                    <div>
                        <label>Buku</label><br>
                        <select name="items[{{ $i }}][book_id]">
                            <option value="">Pilih buku</option>
                            @foreach($books as $book)
                                <option value="{{ $book->id }}" @selected(($row['book_id'] ?? '') == $book->id)>
                                    {{ $book->judul }} (stok: {{ $book->stok }})
                                </option>
                            @endforeach
                        </select>
                        @error('items.' . $i . '.book_id')
                            <p style="color: red;">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label>Jumlah</label><br>
                        <input type="text" name="items[{{ $i }}][jumlah]" value="{{ $row['jumlah'] ?? 1 }}">
                        @error('items.' . $i . '.jumlah')
                            <p style="color: red;">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <br>
                        <button type="button" class="remove-row">Hapus</button>
                    </div>
                </div>
            @endforeach
        </div>

        <template id="row-template">
            <div class="item-row" style="display: flex; gap: 15px; align-items: flex-start; flex-wrap: wrap; margin-bottom: 10px;">
                <div>
                    <label>Buku</label><br>
                    <select name="items[__INDEX__][book_id]">
                        <option value="">Pilih buku</option>
                        @foreach($books as $book)
                            <option value="{{ $book->id }}">{{ $book->judul }} (stok: {{ $book->stok }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label>Jumlah</label><br>
                    <input type="text" name="items[__INDEX__][jumlah]" value="1">
                </div>

                <div>
                    <br>
                    <button type="button" class="remove-row">Hapus</button>
                </div>
            </div>
        </template>

        <p>
            <button type="button" id="add-row">+ Tambah Buku</button>
            <button type="submit">Simpan Peminjaman</button>
        </p>
    </form>

    <br>
    <a href="{{ route('borrowings.index') }}">Kembali ke Riwayat Peminjaman</a>

    <script>
        (function () {
            var container = document.getElementById('item-rows');
            var template = document.getElementById('row-template').innerHTML;
            var nextIndex = parseInt(container.dataset.nextIndex, 10);

            document.getElementById('add-row').addEventListener('click', function () {
                container.insertAdjacentHTML('beforeend', template.replace(/__INDEX__/g, nextIndex));
                nextIndex++;
            });

            container.addEventListener('click', function (e) {
                if (e.target.classList.contains('remove-row')) {
                    if (container.querySelectorAll('.item-row').length > 1) {
                        e.target.closest('.item-row').remove();
                    }
                }
            });
        })();
    </script>
@endsection