
@extends('kasircermat.app')

@section('title', 'Transaksi')
@section('heading', 'Transaksi Kasir')
@section('subheading', 'Pilih produk, atur jumlah, dan simpan transaksi ke database.')

@section('content')
    @if ($errors->any())
        <div style="padding:10px 12px;border:1px solid #ef4444;border-radius:10px;margin-bottom:12px;color:#b91c1c;">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('transaksi.simpan') }}" id="formTransaksi">
        @csrf

        <div class="split">
            <div class="card accent-indigo">
                <h2 style="font-size:15px;margin-bottom:12px;">Daftar Produk</h2>

                @forelse ($produks as $produk)
                    <div style="display:flex;justify-content:space-between;align-items:center;padding:10px 12px;border:1px solid var(--border);border-radius:12px;margin-bottom:8px;">
                        <div>
                            <div style="font-weight:700;">{{ $produk->nama }}</div>
                            <div style="font-size:12px;color:var(--muted);">
                                Rp {{ number_format($produk->harga, 0, ',', '.') }}
                                · Stok: {{ $produk->stok }}
                            </div>
                        </div>

                        <button
                            type="button"
                            class="btn btn-primary btn-tambah"
                            data-id="{{ $produk->id }}"
                            data-nama="{{ $produk->nama }}"
                            data-harga="{{ $produk->harga }}"
                            data-stok="{{ $produk->stok }}"
                            @if($produk->stok <= 0) disabled @endif
                        >
                            + Tambah
                        </button>
                    </div>
                @empty
                    <div class="empty">Belum ada data di tabel produk.</div>
                @endforelse
            </div>

            <div class="card accent-emerald">
                <h2 style="font-size:15px;margin-bottom:12px;">Keranjang &amp; Pembayaran</h2>

                <div id="keranjang" class="empty">
                    Belum ada item dipilih.
                </div>

                <div id="hiddenInputs"></div>

                <div class="toolbar" style="margin-top:12px;">
                    <input
                        type="text"
                        name="kasir"
                        value="{{ old('kasir') }}"
                        placeholder="Nama Kasir (default: Admin)"
                        style="flex:1;"
                    />

                    <select name="metode">
                        <option value="Tunai" @selected(old('metode', 'Tunai') === 'Tunai')>Tunai</option>
                        <option value="QRIS" @selected(old('metode') === 'QRIS')>QRIS</option>
                        <option value="Transfer" @selected(old('metode') === 'Transfer')>Transfer</option>
                    </select>
                </div>

                <div style="display:flex;justify-content:space-between;font-size:16px;font-weight:800;border-top:1px dashed var(--border);padding-top:12px;margin-bottom:12px;">
                    <span>Total Bayar</span>
                    <span id="totalBayar">Rp 0</span>
                </div>

                <button
                    type="submit"
                    id="btnSubmit"
                    class="btn btn-emerald"
                    style="width:100%;"
                    disabled
                >
                    Simpan Transaksi
                </button>
            </div>
        </div>
    </form>

    <script>
        const cart = new Map();

        const fmt = (n) =>
            'Rp ' + Number(n).toLocaleString('id-ID');

        function tambahItem(id, nama, harga, stok) {
            const current = cart.get(id) || {
                id, nama, harga, stok, qty: 0
            };

            if (current.qty >= stok) {
                alert('Jumlah produk melebihi stok!');
                return;
            }

            current.qty++;
            cart.set(id, current);
            renderCart();
        }

        function renderCart() {
            const box = document.getElementById('keranjang');
            const hidden = document.getElementById('hiddenInputs');
            const btnSubmit = document.getElementById('btnSubmit');

            if (cart.size === 0) {
                box.className = 'empty';
                box.innerHTML = 'Belum ada item dipilih.';
                hidden.innerHTML = '';
                btnSubmit.disabled = true;
                document.getElementById('totalBayar').textContent = fmt(0);
                return;
            }

            box.className = '';
            btnSubmit.disabled = false;

            let total = 0;
            let html = '';
            let inputs = '';
            let idx = 0;

            cart.forEach((item) => {
                const subtotal = item.qty * item.harga;
                total += subtotal;

                html += `
                    <div style="display:flex;justify-content:space-between;padding:6px 0;font-size:13px;">
                        <span>${item.nama} x${item.qty}</span>
                        <strong>${fmt(subtotal)}</strong>
                    </div>
                `;

                inputs += `
                    <input type="hidden" name="items[${idx}][produk_id]" value="${item.id}">
                    <input type="hidden" name="items[${idx}][qty]" value="${item.qty}">
                `;

                idx++;
            });

            box.innerHTML = html;
            hidden.innerHTML = inputs;

            document.getElementById('totalBayar').textContent = fmt(total);
        }

        document.querySelectorAll('.btn-tambah').forEach((btn) => {
            btn.addEventListener('click', () => {
                tambahItem(
                    Number(btn.dataset.id),
                    btn.dataset.nama,
                    Number(btn.dataset.harga),
                    Number(btn.dataset.stok)
                );
            });
        });
    </script>
@endsection
