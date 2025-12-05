@extends('layouts.app')

@section('title', 'Transaksi Baru')

@push('styles')
<style>
    .section-card {
        background: white;
        border: 1px solid var(--gray-200);
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
    }
    
    .section-header {
        font-size: 1.125rem;
        font-weight: 600;
        color: var(--gray-900);
        margin-bottom: 1.25rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    /* Customer Selection */
    .form-select {
        border: 1px solid var(--gray-300);
        border-radius: 8px;
        padding: 0.625rem 0.875rem;
    }
    
    .form-select:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
    }
    
    /* Product Cards Grid */
    .products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
        gap: 1rem;
        margin-bottom: 1.5rem;
    }
    
    .product-card {
        background: white;
        border: 2px solid var(--gray-200);
        border-radius: 10px;
        padding: 1rem;
        cursor: pointer;
        transition: all 0.2s;
        text-align: center;
        position: relative;
    }
    
    .product-card:hover {
        border-color: var(--primary-color);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(99, 102, 241, 0.15);
    }
    
    .product-card.selected {
        border-color: var(--success-color);
        background: #f0fdf4;
    }
    
    .product-icon {
        font-size: 2.5rem;
        margin-bottom: 0.75rem;
    }
    
    .product-name {
        font-size: 0.9rem;
        font-weight: 600;
        color: var(--gray-900);
        margin-bottom: 0.5rem;
    }
    
    .product-price {
        font-size: 1rem;
        font-weight: 700;
        color: var(--success-color);
        margin-bottom: 0.25rem;
    }
    
    .product-stock {
        font-size: 0.8rem;
        color: var(--gray-500);
    }
    
    .product-stock.low {
        color: var(--warning-color);
    }
    
    .quantity-badge {
        position: absolute;
        top: 8px;
        right: 8px;
        background: var(--success-color);
        color: white;
        width: 28px;
        height: 28px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 0.85rem;
    }
    
    /* Cart Table */
    .cart-table {
        background: white;
        border-radius: 10px;
        overflow: hidden;
        border: 1px solid var(--gray-200);
    }
    
    .cart-table table {
        margin-bottom: 0;
    }
    
    .cart-table thead {
        background: var(--gray-50);
    }
    
    .cart-table thead th {
        font-size: 0.85rem;
        color: var(--gray-700);
        font-weight: 600;
        padding: 1rem;
        border: none;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .cart-table tbody tr {
        border-bottom: 1px solid var(--gray-200);
    }
    
    .cart-table tbody td {
        padding: 1rem;
        vertical-align: middle;
        border: none;
    }
    
    /* Quantity Input */
    .qty-input {
        width: 70px;
        border: 1px solid var(--gray-300);
        text-align: center;
        border-radius: 6px;
        padding: 0.375rem;
        font-weight: 600;
    }
    
    /* Total Card */
    .total-card {
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        border-radius: 12px;
        padding: 2rem;
        position: sticky;
        top: 90px;
        color: white;
    }
    
    .total-label {
        font-size: 0.9rem;
        opacity: 0.9;
        margin-bottom: 0.5rem;
    }
    
    .total-value {
        font-size: 1.75rem;
        font-weight: 700;
        margin-bottom: 1.5rem;
    }
    
    .total-amount {
        font-size: 2.5rem;
        font-weight: 700;
    }
    
    .btn-process {
        width: 100%;
        padding: 1rem;
        font-size: 1.1rem;
        font-weight: 600;
        background: white;
        color: var(--primary-color);
        border: none;
        border-radius: 8px;
        transition: all 0.2s;
    }
    
    .btn-process:hover:not(:disabled) {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    }
    
    .btn-process:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }
    
    /* Search Box */
    .search-box {
        position: relative;
        margin-bottom: 1.25rem;
    }
    
    .search-input {
        width: 100%;
        padding: 0.625rem 2.5rem 0.625rem 1rem;
        border: 1px solid var(--gray-300);
        border-radius: 8px;
    }
    
    .search-input:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
    }
    
    .search-icon {
        position: absolute;
        right: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--gray-400);
        font-size: 1.1rem;
    }
</style>
@endpush

@section('content')
<h2 class="mb-4">
    <i class="bi bi-cart-plus"></i> Transaksi Baru
</h2>

<form action="{{ route('transaksi.store') }}" method="POST" id="formTransaksi">
    @csrf
    <div class="row">
        <!-- Left Side: Customer & Products -->
        <div class="col-md-8">
            <!-- Customer Selection -->
            <div class="section-card">
                <div class="section-header">
                    <i class="bi bi-person-circle"></i> Pilih Pelanggan
                </div>
                <select class="form-select @error('id_pelanggan') is-invalid @enderror" name="id_pelanggan" required>
                    <option value="">-- Pilih Pelanggan --</option>
                    @foreach($pelanggan as $p)
                    <option value="{{ $p->id_pelanggan }}" {{ old('id_pelanggan') == $p->id_pelanggan ? 'selected' : '' }}>
                        {{ $p->nama_pelanggan }} - {{ $p->no_telepon }}
                    </option>
                    @endforeach
                </select>
                @error('id_pelanggan')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Product Selection -->
            <div class="section-card">
                <div class="section-header">
                    <i class="bi bi-box-seam"></i> Pilih Produk
                </div>
                
                <!-- Search Box -->
                <div class="search-box">
                    <input type="text" class="search-input" id="searchProduct" placeholder="Cari produk...">
                    <i class="bi bi-search search-icon"></i>
                </div>
                
                <!-- Products Grid -->
                <div class="products-grid" id="productsGrid">
                    @foreach($barang as $b)
                    <div class="product-card" 
                         data-id="{{ $b->id_barang }}"
                         data-name="{{ $b->nama_barang }}"
                         data-price="{{ $b->harga }}"
                         data-stock="{{ $b->stok }}"
                         onclick="toggleProduct(this)">
                        
                        <div class="product-icon">
                            @php
                                $icons = ['🛒', '📦', '🎁', '🏪', '🎯', '⚡', '🔥', '💎', '🌟', '🎪'];
                                echo $icons[($b->id_barang - 1) % count($icons)];
                            @endphp
                        </div>
                        
                        <div class="product-name">{{ $b->nama_barang }}</div>
                        <div class="product-price">Rp {{ number_format($b->harga, 0, ',', '.') }}</div>
                        <div class="product-stock {{ $b->stok < 10 ? 'low' : '' }}">
                            <i class="bi bi-box"></i> Stok: {{ $b->stok }}
                        </div>
                        
                        <span class="quantity-badge" style="display: none;">0</span>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Cart -->
            <div class="section-card">
                <div class="section-header">
                    <i class="bi bi-cart3"></i> Keranjang Belanja
                </div>
                <div class="cart-table">
                    <table class="table" id="cartTable">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Harga</th>
                                <th>Qty</th>
                                <th>Subtotal</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody id="cartBody">
                            <tr id="emptyRow">
                                <td colspan="5" class="text-center py-4" style="color: var(--gray-500);">
                                    <i class="bi bi-cart-x" style="font-size: 3rem; opacity: 0.3;"></i>
                                    <p class="mt-2">Keranjang kosong</p>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Right Side: Total -->
        <div class="col-md-4">
            <div class="total-card">
                <div class="text-center mb-4">
                    <div class="total-label">TOTAL ITEM</div>
                    <h2 class="total-value" id="totalItems">0</h2>
                </div>
                
                <div class="text-center mb-4">
                    <div class="total-label">TOTAL HARGA</div>
                    <h1 class="total-amount" id="totalHarga">Rp 0</h1>
                </div>
                
                <button type="submit" class="btn btn-process" id="btnSubmit" disabled>
                    <i class="bi bi-check-circle"></i> PROSES TRANSAKSI
                </button>
                
                <a href="{{ route('transaksi.index') }}" class="btn w-100 mt-3" style="background: rgba(255, 255, 255, 0.2); border: 1px solid white; color: white;">
                    <i class="bi bi-x-circle"></i> BATAL
                </a>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
let cartItems = [];

// Search functionality
document.getElementById('searchProduct').addEventListener('input', function(e) {
    const search = e.target.value.toLowerCase();
    const cards = document.querySelectorAll('.product-card');
    
    cards.forEach(card => {
        const name = card.dataset.name.toLowerCase();
        if (name.includes(search)) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
});

function toggleProduct(card) {
    const idBarang = card.dataset.id;
    const namaBarang = card.dataset.name;
    const harga = parseFloat(card.dataset.price);
    const stok = parseInt(card.dataset.stock);
    
    const existingItem = cartItems.find(item => item.id_barang == idBarang);
    
    if (existingItem) {
        if (existingItem.jumlah < stok) {
            existingItem.jumlah += 1;
        } else {
            alert('Stok tidak mencukupi!');
            return;
        }
    } else {
        if (stok < 1) {
            alert('Stok habis!');
            return;
        }
        cartItems.push({
            id_barang: idBarang,
            nama_barang: namaBarang,
            harga: harga,
            jumlah: 1,
            stok: stok
        });
    }
    
    renderCart();
}

function removeItem(idBarang) {
    cartItems = cartItems.filter(item => item.id_barang != idBarang);
    renderCart();
}

function updateQty(idBarang, newQty) {
    const item = cartItems.find(item => item.id_barang == idBarang);
    if (item) {
        if (newQty < 1) {
            removeItem(idBarang);
            return;
        }
        if (newQty > item.stok) {
            alert('Melebihi stok yang tersedia!');
            return;
        }
        item.jumlah = newQty;
        renderCart();
    }
}

function renderCart() {
    const cartBody = document.getElementById('cartBody');
    const emptyRow = document.getElementById('emptyRow');
    
    // Update product cards
    document.querySelectorAll('.product-card').forEach(card => {
        const idBarang = card.dataset.id;
        const item = cartItems.find(i => i.id_barang == idBarang);
        const badge = card.querySelector('.quantity-badge');
        
        if (item) {
            card.classList.add('selected');
            badge.style.display = 'flex';
            badge.textContent = item.jumlah;
        } else {
            card.classList.remove('selected');
            badge.style.display = 'none';
        }
    });
    
    // Update cart table
    if (cartItems.length === 0) {
        emptyRow.style.display = '';
        document.getElementById('btnSubmit').disabled = true;
    } else {
        emptyRow.style.display = 'none';
        document.getElementById('btnSubmit').disabled = false;
    }
    
    while (cartBody.children.length > 1) {
        cartBody.removeChild(cartBody.lastChild);
    }
    
    let totalHarga = 0;
    let totalItems = 0;
    
    cartItems.forEach(item => {
        const subtotal = item.harga * item.jumlah;
        totalHarga += subtotal;
        totalItems += item.jumlah;
        
        const row = document.createElement('tr');
        row.innerHTML = `
            <td><strong>${item.nama_barang}</strong></td>
            <td style="color: var(--primary-color);">Rp ${item.harga.toLocaleString('id-ID')}</td>
            <td>
                <input type="number" class="qty-input" 
                       value="${item.jumlah}" min="1" max="${item.stok}"
                       onchange="updateQty('${item.id_barang}', parseInt(this.value))">
                <input type="hidden" name="items[${item.id_barang}][id_barang]" value="${item.id_barang}">
                <input type="hidden" name="items[${item.id_barang}][jumlah]" value="${item.jumlah}">
            </td>
            <td><strong style="color: var(--success-color);">Rp ${subtotal.toLocaleString('id-ID')}</strong></td>
            <td>
                <button type="button" class="btn btn-sm btn-danger" onclick="removeItem('${item.id_barang}')">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        `;
        cartBody.appendChild(row);
    });
    
    document.getElementById('totalItems').textContent = totalItems;
    document.getElementById('totalHarga').textContent = 'Rp ' + totalHarga.toLocaleString('id-ID');
}
</script>
@endpush