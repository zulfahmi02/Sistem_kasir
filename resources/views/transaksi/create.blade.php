@extends('layouts.app')

@section('title', 'Transaksi Baru')

@push('styles')
<style>
    .page-title {
        font-family: 'Orbitron', sans-serif;
        font-size: 2rem;
        font-weight: 900;
        color: #fff;
        letter-spacing: 2px;
        margin-bottom: 30px;
    }
    
    .section-card {
        background: rgba(21, 26, 53, 0.6);
        border: 2px solid rgba(0, 217, 255, 0.2);
        border-radius: 20px;
        backdrop-filter: blur(10px);
        padding: 25px;
        margin-bottom: 20px;
    }
    
    .section-header {
        font-family: 'Orbitron', sans-serif;
        font-size: 1.2rem;
        font-weight: 700;
        color: var(--primary-glow);
        letter-spacing: 2px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    /* Customer Selection */
    .form-select {
        background: rgba(10, 14, 39, 0.8);
        border: 2px solid rgba(0, 217, 255, 0.3);
        color: #fff;
        padding: 12px 15px;
        border-radius: 10px;
        font-weight: 500;
    }
    
    .form-select:focus {
        border-color: var(--primary-glow);
        box-shadow: 0 0 20px rgba(0, 217, 255, 0.3);
        background: rgba(10, 14, 39, 0.9);
    }
    
    /* Product Cards Grid */
    .products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
        gap: 15px;
        margin-bottom: 20px;
    }
    
    .product-card {
        background: rgba(10, 14, 39, 0.6);
        border: 2px solid rgba(0, 217, 255, 0.2);
        border-radius: 15px;
        padding: 15px;
        cursor: pointer;
        transition: all 0.3s;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    
    .product-card:hover {
        border-color: var(--primary-glow);
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0, 217, 255, 0.3);
    }
    
    .product-card.selected {
        border-color: var(--success-glow);
        background: rgba(6, 255, 165, 0.1);
    }
    
    .product-icon {
        font-size: 3rem;
        margin-bottom: 10px;
        filter: drop-shadow(0 0 10px rgba(0, 217, 255, 0.5));
    }
    
    .product-name {
        font-family: 'Rajdhani', sans-serif;
        font-size: 1rem;
        font-weight: 700;
        color: #fff;
        margin-bottom: 8px;
    }
    
    .product-price {
        font-family: 'Orbitron', sans-serif;
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--success-glow);
        margin-bottom: 5px;
    }
    
    .product-stock {
        font-size: 0.85rem;
        color: #6c757d;
    }
    
    .product-stock.low {
        color: var(--accent-glow);
    }
    
    .quantity-badge {
        position: absolute;
        top: 10px;
        right: 10px;
        background: var(--success-glow);
        color: var(--dark-bg);
        width: 30px;
        height: 30px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 900;
        font-family: 'Orbitron', sans-serif;
        box-shadow: 0 0 15px var(--success-glow);
    }
    
    /* Cart Table */
    .cart-table {
        background: rgba(10, 14, 39, 0.4);
        border-radius: 15px;
        overflow: hidden;
    }
    
    .cart-table table {
        margin-bottom: 0;
    }
    
    .cart-table thead {
        background: rgba(0, 217, 255, 0.1);
    }
    
    .cart-table thead th {
        font-family: 'Orbitron', sans-serif;
        font-size: 0.85rem;
        color: var(--primary-glow);
        letter-spacing: 1px;
        padding: 15px;
        border: none;
    }
    
    .cart-table tbody tr {
        border-bottom: 1px solid rgba(0, 217, 255, 0.1);
    }
    
    .cart-table tbody td {
        padding: 15px;
        vertical-align: middle;
        border: none;
    }
    
    /* Quantity Input */
    .qty-input {
        width: 70px;
        background: rgba(10, 14, 39, 0.8);
        border: 1px solid rgba(0, 217, 255, 0.3);
        color: #fff;
        text-align: center;
        border-radius: 8px;
        padding: 5px;
        font-family: 'Orbitron', sans-serif;
        font-weight: 700;
    }
    
    /* Total Card */
    .total-card {
        background: linear-gradient(135deg, rgba(0, 217, 255, 0.1), rgba(123, 44, 191, 0.1));
        border: 2px solid var(--primary-glow);
        border-radius: 20px;
        padding: 30px;
        position: sticky;
        top: 90px;
        box-shadow: 0 10px 40px rgba(0, 217, 255, 0.3);
    }
    
    .total-label {
        font-family: 'Rajdhani', sans-serif;
        font-size: 1rem;
        color: #a0a0a0;
        margin-bottom: 5px;
    }
    
    .total-value {
        font-family: 'Orbitron', sans-serif;
        font-size: 2rem;
        font-weight: 900;
        color: #fff;
        margin-bottom: 20px;
    }
    
    .total-amount {
        font-size: 3rem;
        color: var(--success-glow);
        text-shadow: 0 0 20px var(--success-glow);
    }
    
    .btn-process {
        width: 100%;
        padding: 18px;
        font-family: 'Orbitron', sans-serif;
        font-size: 1.2rem;
        font-weight: 900;
        letter-spacing: 2px;
        background: linear-gradient(135deg, var(--success-glow), #06cc85);
        border: none;
        border-radius: 12px;
        color: var(--dark-bg);
        box-shadow: 0 8px 30px rgba(6, 255, 165, 0.4);
        transition: all 0.3s;
    }
    
    .btn-process:hover:not(:disabled) {
        transform: translateY(-3px);
        box-shadow: 0 12px 40px rgba(6, 255, 165, 0.6);
    }
    
    .btn-process:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }
    
    /* Search Box */
    .search-box {
        position: relative;
        margin-bottom: 20px;
    }
    
    .search-input {
        width: 100%;
        padding: 12px 45px 12px 15px;
        background: rgba(10, 14, 39, 0.8);
        border: 2px solid rgba(0, 217, 255, 0.3);
        border-radius: 10px;
        color: #fff;
        font-family: 'Rajdhani', sans-serif;
    }
    
    .search-input:focus {
        outline: none;
        border-color: var(--primary-glow);
        box-shadow: 0 0 20px rgba(0, 217, 255, 0.3);
    }
    
    .search-icon {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--primary-glow);
        font-size: 1.2rem;
    }
</style>
@endpush

@section('content')
<h2 class="page-title">
    <i class="bi bi-cart-plus"></i> NEW TRANSACTION
</h2>

<form action="{{ route('transaksi.store') }}" method="POST" id="formTransaksi">
    @csrf
    <div class="row">
        <!-- Left Side: Customer & Products -->
        <div class="col-md-8">
            <!-- Customer Selection -->
            <div class="section-card">
                <div class="section-header">
                    <i class="bi bi-person-circle"></i> SELECT CUSTOMER
                </div>
                <select class="form-select @error('id_pelanggan') is-invalid @enderror" name="id_pelanggan" required>
                    <option value="">-- Choose Customer --</option>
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
                    <i class="bi bi-box-seam"></i> SELECT PRODUCTS
                </div>
                
                <!-- Search Box -->
                <div class="search-box">
                    <input type="text" class="search-input" id="searchProduct" placeholder="Search products...">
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
                            <i class="bi bi-box"></i> Stock: {{ $b->stok }}
                        </div>
                        
                        <span class="quantity-badge" style="display: none;">0</span>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Cart -->
            <div class="section-card">
                <div class="section-header">
                    <i class="bi bi-cart3"></i> SHOPPING CART
                </div>
                <div class="cart-table">
                    <table class="table" id="cartTable">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Qty</th>
                                <th>Subtotal</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody id="cartBody">
                            <tr id="emptyRow">
                                <td colspan="5" class="text-center py-4" style="color: #6c757d;">
                                    <i class="bi bi-cart-x" style="font-size: 3rem; opacity: 0.3;"></i>
                                    <p class="mt-2">Cart is empty</p>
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
                    <div class="total-label">TOTAL ITEMS</div>
                    <h2 class="total-value" id="totalItems">0</h2>
                </div>
                
                <div class="text-center mb-4">
                    <div class="total-label">TOTAL AMOUNT</div>
                    <h1 class="total-amount" id="totalHarga">Rp 0</h1>
                </div>
                
                <button type="submit" class="btn btn-process" id="btnSubmit" disabled>
                    <i class="bi bi-check-circle"></i> PROCESS
                </button>
                
                <a href="{{ route('transaksi.index') }}" class="btn w-100 mt-3" style="background: rgba(255, 0, 110, 0.2); border: 2px solid var(--accent-glow); color: var(--accent-glow);">
                    <i class="bi bi-x-circle"></i> CANCEL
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
            alert('Stock limit reached!');
            return;
        }
    } else {
        if (stok < 1) {
            alert('Out of stock!');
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
            alert('Exceeds available stock!');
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
            <td style="color: var(--primary-glow);">Rp ${item.harga.toLocaleString('id-ID')}</td>
            <td>
                <input type="number" class="qty-input" 
                       value="${item.jumlah}" min="1" max="${item.stok}"
                       onchange="updateQty('${item.id_barang}', parseInt(this.value))">
                <input type="hidden" name="items[${item.id_barang}][id_barang]" value="${item.id_barang}">
                <input type="hidden" name="items[${item.id_barang}][jumlah]" value="${item.jumlah}">
            </td>
            <td><strong style="color: var(--success-glow); font-family: 'Orbitron', sans-serif;">Rp ${subtotal.toLocaleString('id-ID')}</strong></td>
            <td>
                <button type="button" class="btn btn-sm" style="background: rgba(255, 0, 110, 0.2); border: 1px solid var(--accent-glow); color: var(--accent-glow);" onclick="removeItem('${item.id_barang}')">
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