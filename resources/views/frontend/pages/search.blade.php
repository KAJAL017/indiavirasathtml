@extends('frontend.layouts.app')

@section('title', 'Search Results - Indian Virasat')

@push('styles')
<style>
    /* Main */
    .srch-main-iv { max-width: 1450px; margin: 0 auto; padding: 32px 24px 48px; box-sizing: border-box; }
    .srch-title-iv { font-size: 20px; font-weight: 600; color: #111; margin-bottom: 20px; }
    /* Search Input */
    .srch-input-wrap-iv { display: flex; align-items: center; gap: 10px; border: 1px solid #ddd; border-radius: 4px; padding: 12px 18px; max-width: 680px; margin-bottom: 28px; background: #fafafa; }
    .srch-input-iv { flex: 1; border: none; outline: none; font-size: 15px; font-family: Montserrat, sans-serif; background: transparent; color: #222; }
    .srch-input-iv::placeholder { color: #bbb; }
    .srch-clear-btn-iv { background: none; border: none; cursor: pointer; padding: 2px; display: none; align-items: center; }
    .srch-clear-btn-iv.show { display: flex; }
    /* Filter */
    .srch-filter-iv { display: flex; justify-content: space-between; align-items: center; padding: 12px 0; border-top: 1px solid #eee; border-bottom: 1px solid #eee; margin-bottom: 24px; }
    .srch-filter-left-iv { display: flex; align-items: center; gap: 16px; }
    .srch-filter-right-iv { display: flex; align-items: center; gap: 16px; }
    .srch-filter-btn-iv { position: relative; display: flex; align-items: center; gap: 5px; font-size: 12px; color: #555; cursor: pointer; user-select: none; }
    .srch-filter-drop-iv { display: flex; flex-direction: column; gap: 8px; position: absolute; top: 110%; left: 0; background: #fff; border: 1px solid #ddd; border-radius: 4px; padding: 12px; min-width: 160px; z-index: 100; box-shadow: 0 4px 12px rgba(0,0,0,0.1); opacity: 0; transform: translateY(-8px); pointer-events: none; visibility: hidden; transition: opacity 0.2s ease, transform 0.2s ease; }
    .srch-filter-drop-iv.open { opacity: 1; transform: translateY(0); pointer-events: all; visibility: visible; }
    .srch-filter-drop-iv label { display: flex; align-items: center; gap: 8px; font-size: 12px; cursor: pointer; }
    .srch-price-row-iv { display: flex; align-items: center; gap: 8px; }
    .srch-price-box-iv { display: flex; align-items: center; gap: 4px; border: 1px solid #ddd; border-radius: 4px; padding: 8px 10px; flex: 1; background: #fafafa; }
    .srch-price-box-iv span { font-size: 12px; color: #888; }
    .srch-price-box-iv input { border: none; outline: none; background: transparent; font-size: 12px; width: 100%; text-align: right; }
    .srch-count-iv { font-size: 12px; color: #888; }
    .srch-sort-item-iv { padding: 7px 14px; font-size: 11px; color: #555; cursor: pointer; display: flex; align-items: center; gap: 6px; transition: background 0.15s; }
    .srch-sort-item-iv:hover { background: #f5f5f5; }
    .srch-sort-active-iv { font-weight: 600; color: #222; }
    .srch-sort-check-iv { font-size: 11px; }
    /* Grid toggle */
    .srch-grid-toggle-iv { display: flex; gap: 4px; }
    .srch-grid-btn-iv { background: none; border: none; padding: 6px 8px; cursor: pointer; color: #bbb; border-radius: 6px; display: flex; align-items: center; transition: background 0.15s, color 0.15s; }
    .srch-grid-btn-iv.active-grid-iv { background: #f0f0f0; color: #222; }
    /* Product Grid */
    .srch-grid-iv { display: grid; grid-template-columns: repeat(5, 1fr); gap: 16px; }
    .srch-card-iv { cursor: pointer; text-decoration: none; color: inherit; display: block; }
    .srch-card-img-iv { position: relative; width: 100%; aspect-ratio: 3/4; overflow: hidden; background: #f5f5f5; }
    .srch-card-img-iv img { width: 100%; height: 100%; object-fit: cover; object-position: top; display: block; transition: transform 0.3s ease; }
    .srch-card-iv:hover .srch-card-img-iv img { transform: scale(1.04); }
    .srch-card-sizes-iv { position: absolute; bottom: 8px; left: 50%; transform: translateX(-50%); display: flex; gap: 8px; background: transparent; padding: 3px 6px; border-radius: 3px; white-space: nowrap; }
    .srch-card-sizes-iv span { font-size: 9px; font-weight: 600; color: #fff; }
    .srch-card-info-iv { padding: 8px 2px 0; }
    .srch-card-name-iv { font-size: 11px; color: #333; margin: 0 0 4px; line-height: 1.4; }
    .srch-card-price-iv { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }
    .srch-price-new-iv { font-size: 12px; font-weight: 700; color: #222; }
    .srch-price-old-iv { font-size: 11px; color: #999; text-decoration: line-through; }
    .srch-price-off-iv { font-size: 10px; font-weight: 700; color: #22a06b; }
    @media (max-width: 1024px) { .srch-grid-iv { grid-template-columns: repeat(4, 1fr); } }
    @media (max-width: 767px) {
        .srch-grid-iv { grid-template-columns: repeat(2, 1fr); }
        .srch-filter-iv { flex-direction: column; align-items: stretch; gap: 12px; }
        .srch-filter-right-iv { justify-content: space-between; }
    }
</style>
@endpush

@section('content')
<main class="srch-main-iv">
    <h1 class="srch-title-iv">Search results</h1>

    <!-- Search Input -->
    <div class="srch-input-wrap-iv">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#999" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
        <input type="text" id="srchInput" class="srch-input-iv" placeholder="Search" oninput="doSearch(this.value)" autocomplete="off">
        <button class="srch-clear-btn-iv" id="srchClearBtn" onclick="clearSrch()">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#999" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>
    </div>

    <!-- Filter Bar -->
    <div class="srch-filter-iv">
        <div class="srch-filter-left-iv">
            <div class="srch-filter-btn-iv" onclick="toggleSrchFilter('availability')">
                Availability <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6 6-6"/></svg>
                <div class="srch-filter-drop-iv" id="srch-filter-availability">
                    <label><input type="checkbox" onchange="applyFilters()" id="chkInStock"> In Stock</label>
                    <label><input type="checkbox" onchange="applyFilters()" id="chkOutOfStock"> Out of Stock</label>
                </div>
            </div>
            <div class="srch-filter-btn-iv" onclick="toggleSrchFilter('price')">
                Price <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6 6-6"/></svg>
                <div class="srch-filter-drop-iv" id="srch-filter-price" style="min-width:260px;">
                    <div class="srch-price-row-iv">
                        <div class="srch-price-box-iv"><span>₹</span><input type="number" id="priceMinInput" value="0" min="0" onchange="applyFilters()"></div>
                        <span>to</span>
                        <div class="srch-price-box-iv"><span>₹</span><input type="number" id="priceMaxInput" value="5500" min="0" onchange="applyFilters()"></div>
                    </div>
                    <p style="font-size:11px;color:#888;margin-top:8px;">The highest price is ₹ 5,500</p>
                </div>
            </div>
        </div>
        <div class="srch-filter-right-iv">
            <span class="srch-count-iv" id="srchCount">12 items</span>
            <div class="srch-filter-btn-iv" onclick="toggleSrchFilter('sort')">
                Sort <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6 6-6"/></svg>
                <div class="srch-filter-drop-iv" id="srch-filter-sort" style="left:auto;right:0;min-width:160px;padding:4px 0;">
                    <div class="srch-sort-item-iv srch-sort-active-iv" onclick="selectSrchSort(this)"><span class="srch-sort-check-iv">✓</span> Featured</div>
                    <div class="srch-sort-item-iv" onclick="selectSrchSort(this)">Most relevant</div>
                    <div class="srch-sort-item-iv" onclick="selectSrchSort(this)">Best selling</div>
                    <div class="srch-sort-item-iv" onclick="selectSrchSort(this)">Price, low to high</div>
                    <div class="srch-sort-item-iv" onclick="selectSrchSort(this)">Price, high to low</div>
                    <div class="srch-sort-item-iv" onclick="selectSrchSort(this)">Date, old to new</div>
                    <div class="srch-sort-item-iv" onclick="selectSrchSort(this)">Date, new to old</div>
                </div>
            </div>
            <!-- Grid toggle -->
            <div class="srch-grid-toggle-iv">
                <button class="srch-grid-btn-iv active-grid-iv" id="grid5Btn" onclick="setGrid(5)" title="5 columns">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="3" width="7" height="7" rx="1.5"/>
                        <rect x="14" y="3" width="7" height="7" rx="1.5"/>
                        <rect x="3" y="14" width="7" height="7" rx="1.5"/>
                        <rect x="14" y="14" width="7" height="7" rx="1.5"/>
                    </svg>
                </button>
                <button class="srch-grid-btn-iv" id="grid6Btn" onclick="setGrid(6)" title="6 columns">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                        <circle cx="4" cy="4" r="2"/><circle cx="12" cy="4" r="2"/><circle cx="20" cy="4" r="2"/>
                        <circle cx="4" cy="12" r="2"/><circle cx="12" cy="12" r="2"/><circle cx="20" cy="12" r="2"/>
                        <circle cx="4" cy="20" r="2"/><circle cx="12" cy="20" r="2"/><circle cx="20" cy="20" r="2"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Product Grid -->
    <div class="srch-grid-iv" id="srchGrid"></div>
</main>
@endsection

@push('scripts')
<script>
var allProducts = [
    { name: "Petaline Pink Cosmos Sharara Set", price: 4590, old: "₹ 5,400", off: "15% OFF", img: "https://indianvirasat.com/cdn/shop/files/2_05a7c57e-c66f-46db-a3eb-4753df303884.png" },
    { name: "Lavish Ajrakh Flare Anarkali Suit Set", price: 4450, old: "₹ 5,050", off: "12% OFF", img: "https://indianvirasat.com/cdn/shop/files/3_d2869b22-9007-4ec1-bdc9-8b79ad718f85.png" },
    { name: "Soundarya Red Anarkali Suit Set", price: 4590, old: "₹ 5,400", off: "15% OFF", img: "https://indianvirasat.com/cdn/shop/files/2_05a7c57e-c66f-46db-a3eb-4753df303884.png" },
    { name: "Veda Morpankh Anarkali Suit Set", price: 4450, old: "₹ 5,150", off: "14% OFF", img: "https://indianvirasat.com/cdn/shop/files/3_d2869b22-9007-4ec1-bdc9-8b79ad718f85.png" },
    { name: "Sitara Glow Anarkali Suit Set", price: 4690, old: "₹ 5,500", off: "15% OFF", img: "https://indianvirasat.com/cdn/shop/files/2_05a7c57e-c66f-46db-a3eb-4753df303884.png" },
    { name: "Dreamy Purple Anarkali Suit Set", price: 3243, old: "₹ 3,800", off: "15% OFF", img: "https://indianvirasat.com/cdn/shop/files/3_d2869b22-9007-4ec1-bdc9-8b79ad718f85.png" },
    { name: "Pistachio Green Anarkali Suit Set", price: 3200, old: "₹ 3,750", off: "15% OFF", img: "https://indianvirasat.com/cdn/shop/files/2_05a7c57e-c66f-46db-a3eb-4753df303884.png" },
    { name: "Tanishi Yellow Rose Suit Set", price: 3450, old: "₹ 4,000", off: "14% OFF", img: "https://indianvirasat.com/cdn/shop/files/3_d2869b22-9007-4ec1-bdc9-8b79ad718f85.png" },
    { name: "Fresh Pink Floral Anarkali Suit Set", price: 3243, old: "₹ 3,800", off: "15% OFF", img: "https://indianvirasat.com/cdn/shop/files/2_05a7c57e-c66f-46db-a3eb-4753df303884.png" },
    { name: "Ivory Sharara Set", price: 4590, old: "₹ 5,400", off: "15% OFF", img: "https://indianvirasat.com/cdn/shop/files/3_d2869b22-9007-4ec1-bdc9-8b79ad718f85.png" },
    { name: "Maroon Bandhani Anarkali Suit Set", price: 4150, old: "₹ 4,900", off: "15% OFF", img: "https://indianvirasat.com/cdn/shop/files/2_05a7c57e-c66f-46db-a3eb-4753df303884.png" },
    { name: "Moonlight Sharara Set", price: 3920, old: "₹ 4,900", off: "20% OFF", img: "https://indianvirasat.com/cdn/shop/files/3_d2869b22-9007-4ec1-bdc9-8b79ad718f85.png" }
];

var currentSort = 'Featured';

function formatPrice(n) {
    return '₹ ' + n.toLocaleString('en-IN');
}

function renderGrid(list) {
    var grid = document.getElementById('srchGrid');
    document.getElementById('srchCount').textContent = list.length + ' items';
    if (list.length === 0) {
        grid.innerHTML = '<p style="font-size:13px;color:#999;grid-column:1/-1;padding:20px 0;">No results found.</p>';
        return;
    }
    grid.innerHTML = list.map(function(p) {
        return '<a href="#" class="srch-card-iv"><div class="srch-card-img-iv"><img src="' + p.img + '" alt="' + p.name + '"><div class="srch-card-sizes-iv"><span>XS</span><span>S</span><span>M</span><span>L</span><span>XL</span><span>2XL</span></div></div><div class="srch-card-info-iv"><p class="srch-card-name-iv">' + p.name + '</p><div class="srch-card-price-iv"><span class="srch-price-new-iv">' + formatPrice(p.price) + '</span><span class="srch-price-old-iv">' + p.old + '</span><span class="srch-price-off-iv">' + p.off + '</span></div></div></a>';
    }).join('');
}

function doSearch(val) {
    var clearBtn = document.getElementById('srchClearBtn');
    clearBtn.style.display = val ? 'flex' : 'none';
    applyFilters();
}

function clearSrch() {
    document.getElementById('srchInput').value = '';
    document.getElementById('srchClearBtn').style.display = 'none';
    applyFilters();
}

function applyFilters() {
    var searchVal = document.getElementById('srchInput').value.trim().toLowerCase();
    var priceMin = parseFloat(document.getElementById('priceMinInput').value) || 0;
    var priceMax = parseFloat(document.getElementById('priceMaxInput').value) || Infinity;

    var filtered = allProducts.filter(function(p) {
        // Text search
        if (searchVal && p.name.toLowerCase().indexOf(searchVal) === -1) return false;
        // Price filter
        if (p.price < priceMin || p.price > priceMax) return false;
        return true;
    });

    // Sort
    if (currentSort === 'Price, low to high') {
        filtered.sort(function(a, b) { return a.price - b.price; });
    } else if (currentSort === 'Price, high to low') {
        filtered.sort(function(a, b) { return b.price - a.price; });
    }

    renderGrid(filtered);
}

function setGrid(cols) {
    document.getElementById('srchGrid').style.gridTemplateColumns = 'repeat(' + cols + ', 1fr)';
    document.getElementById('grid5Btn').classList.toggle('active-grid-iv', cols === 5);
    document.getElementById('grid6Btn').classList.toggle('active-grid-iv', cols === 6);
}

function toggleSrchFilter(id) {
    var target = document.getElementById('srch-filter-' + id);
    var allDrops = document.querySelectorAll('.srch-filter-drop-iv');
    allDrops.forEach(function(el) {
        if (el !== target) el.classList.remove('open');
    });
    target.classList.toggle('open');
}

function selectSrchSort(el) {
    document.querySelectorAll('.srch-sort-item-iv').forEach(function(item) {
        item.classList.remove('srch-sort-active-iv');
        var c = item.querySelector('.srch-sort-check-iv');
        if (c) c.remove();
    });
    el.classList.add('srch-sort-active-iv');
    var check = document.createElement('span');
    check.className = 'srch-sort-check-iv';
    check.textContent = '✓';
    el.insertBefore(check, el.firstChild);
    currentSort = el.textContent.replace('✓', '').trim();
    document.getElementById('srch-filter-sort').classList.remove('open');
    applyFilters();
}

// Close dropdowns on outside click
document.addEventListener('click', function(e) {
    if (!e.target.closest('.srch-filter-btn-iv')) {
        document.querySelectorAll('.srch-filter-drop-iv').forEach(function(d) { d.classList.remove('open'); });
    }
});

// Check URL param on load
window.addEventListener('DOMContentLoaded', function() {
    var params = new URLSearchParams(window.location.search);
    var q = params.get('q') || '';
    if (q) {
        document.getElementById('srchInput').value = q;
        doSearch(q);
    } else {
        renderGrid(allProducts);
    }
});
</script>
@endpush