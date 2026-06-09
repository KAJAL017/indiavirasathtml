<!-- Search Modal -->
<div id="searchModal" class="search-modal-iv">
    <div class="search-modal-box-iv">
        <div class="search-input-wrap-iv">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#999" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
            <input type="text" id="searchInput" class="search-input-iv" placeholder="Search" oninput="handleSearch(this.value)" autocomplete="off">
            <button class="search-clear-iv" id="searchClearBtn" onclick="clearSearch()" style="display:none;">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#e96894" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                Clear
            </button>
            <button class="search-close-iv" onclick="closeSearch()">✕</button>
        </div>
        <div id="searchSuggestions" class="search-suggestions-iv" style="display:none;"></div>
        <div id="searchResults" class="search-results-iv">
            <p class="search-results-label-iv">Products</p>
            <div class="search-products-iv" id="searchProductsGrid"></div>
            <div class="search-viewall-iv" id="searchViewAll" style="display:none;">
                <button class="search-viewall-btn-iv">View all</button>
            </div>
        </div>
    </div>
</div>

<style>
    .search-modal-iv {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.15);
        backdrop-filter: blur(4px);
        -webkit-backdrop-filter: blur(4px);
        z-index: 9999;
        align-items: flex-start;
        justify-content: center;
        padding-top: 140px;
    }
    .search-modal-iv.open { display: flex; }
    .search-modal-box-iv {
        background: #fff;
        width: 100%;
        max-width: 680px;
        border-radius: 0;
        overflow: hidden;
        box-shadow: 0 8px 40px rgba(0,0,0,0.15);
        animation: searchSlideDown 0.2s ease;
    }
    @keyframes searchSlideDown {
        from { opacity: 0; transform: translateY(-12px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @keyframes searchSlideUp {
        from { opacity: 1; transform: translateY(0); }
        to { opacity: 0; transform: translateY(-12px); }
    }
    .search-modal-box-iv.closing {
        animation: searchSlideUp 0.2s ease forwards;
    }
    .search-input-wrap-iv {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 16px 20px;
        border-bottom: 1px solid #f0f0f0;
    }
    .search-input-iv {
        flex: 1;
        border: none;
        outline: none;
        font-size: 15px;
        font-family: Montserrat, sans-serif;
        color: #222;
    }
    .search-input-iv::placeholder { color: #bbb; }
    .search-close-iv {
        background: none;
        border: none;
        font-size: 16px;
        color: #999;
        cursor: pointer;
        padding: 4px;
    }
    .search-close-iv:hover { color: #333; }
    .search-clear-iv {
        display: flex;
        align-items: center;
        gap: 4px;
        background: none;
        border: none;
        font-size: 12px;
        color: #e96894;
        cursor: pointer;
        padding: 4px 8px;
        font-family: Montserrat, sans-serif;
        white-space: nowrap;
    }
    /* Suggestions */
    .search-suggestions-iv {
        padding: 12px 20px;
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 1px solid #f0f0f0;
    }
    .search-suggestion-chip-iv {
        padding: 4px 10px;
        border: 1px solid #ddd;
        border-radius: 20px;
        font-size: 11px;
        color: #444;
        cursor: pointer;
        transition: background 0.15s, border-color 0.15s;
        background: #fff;
    }
    .search-suggestion-chip-iv:hover { background: #fde8f0; border-color: #e96894; color: #e96894; }
    .search-results-iv { padding: 16px 20px 20px; }
    .search-results-label-iv { font-size: 13px; font-weight: 600; color: #222; letter-spacing: 0; text-transform: none; margin-bottom: 14px; }
    .search-products-iv { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; }
    .search-product-item-iv { cursor: pointer; }
    .search-product-item-iv img { width: 100%; aspect-ratio: 3/4; object-fit: cover; object-position: top; border-radius: 0; display: block; }
    .search-product-name-iv { font-size: 13px; color: #333; margin: 8px 0 4px; line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    .search-product-price-wrap-iv { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }
    .search-product-old-iv { font-size: 12px; color: #999; text-decoration: line-through; }
    .search-product-price-iv { font-size: 13px; font-weight: 600; color: #222; }
    /* View All */
    .search-viewall-iv { text-align: center; margin-top: 20px; }
    .search-viewall-btn-iv { background: #e96894; color: white; border: none; padding: 12px 48px; font-size: 13px; font-weight: 600; font-family: Montserrat, sans-serif; cursor: pointer; letter-spacing: 0.03em; transition: background 0.2s; }
    .search-viewall-btn-iv:hover { background: #d4547f; }
    @media (max-width: 600px) {
        .search-modal-box-iv { max-width: 100%; border-radius: 0; }
        .search-products-iv { grid-template-columns: repeat(2, 1fr); }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var searchProducts = [
            { name: "Petaline Pink Cosmos Sharara Set", price: "₹ 4,590", old: "₹ 5,400", img: "https://indianvirasat.com/cdn/shop/files/2_05a7c57e-c66f-46db-a3eb-4753df303884.png" },
            { name: "Lavish Ajrakh Flare Anarkali Suit Set", price: "₹ 4,450", old: "₹ 5,050", img: "https://indianvirasat.com/cdn/shop/files/3_d2869b22-9007-4ec1-bdc9-8b79ad718f85.png" },
            { name: "Soundarya Red Anarkali Suit Set", price: "₹ 4,590", old: "₹ 5,400", img: "https://indianvirasat.com/cdn/shop/files/2_05a7c57e-c66f-46db-a3eb-4753df303884.png" },
            { name: "Veda Morpankh Anarkali Suit Set", price: "₹ 4,450", old: "₹ 5,150", img: "https://indianvirasat.com/cdn/shop/files/3_d2869b22-9007-4ec1-bdc9-8b79ad718f85.png" },
            { name: "Sitara Glow Anarkali Suit Set", price: "₹ 4,690", old: "₹ 5,500", img: "https://indianvirasat.com/cdn/shop/files/2_05a7c57e-c66f-46db-a3eb-4753df303884.png" },
            { name: "Dreamy Purple Anarkali Suit Set", price: "₹ 3,243", old: "₹ 3,800", img: "https://indianvirasat.com/cdn/shop/files/3_d2869b22-9007-4ec1-bdc9-8b79ad718f85.png" },
            { name: "Pistachio Green Anarkali Suit Set", price: "₹ 3,200", old: "₹ 3,750", img: "https://indianvirasat.com/cdn/shop/files/2_05a7c57e-c66f-46db-a3eb-4753df303884.png" },
            { name: "Tanishi Yellow Rose Suit Set", price: "₹ 3,450", old: "₹ 4,000", img: "https://indianvirasat.com/cdn/shop/files/3_d2869b22-9007-4ec1-bdc9-8b79ad718f85.png" }
        ];

        window.openSearch = function() {
            document.getElementById('searchModal').classList.add('open');
            document.body.style.overflow = 'hidden';
            setTimeout(function() { 
                var inp = document.getElementById('searchInput');
                if (inp) inp.focus(); 
            }, 100);
            renderSearchProducts(searchProducts.slice(0, 4));
        }

        window.closeSearch = function() {
            var box = document.querySelector('.search-modal-box-iv');
            if (box) {
                box.classList.add('closing');
                setTimeout(function() {
                    document.getElementById('searchModal').classList.remove('open');
                    box.classList.remove('closing');
                    document.body.style.overflow = '';
                    var inp = document.getElementById('searchInput');
                    if (inp) inp.value = '';
                }, 200);
            }
        }

        window.clearSearch = function() {
            var inp = document.getElementById('searchInput');
            if (inp) inp.value = '';
            document.getElementById('searchClearBtn').style.display = 'none';
            document.getElementById('searchSuggestions').style.display = 'none';
            document.getElementById('searchViewAll').style.display = 'none';
            renderSearchProducts(searchProducts.slice(0, 4));
        }

        window.handleSearch = function(val) {
            var clearBtn = document.getElementById('searchClearBtn');
            var suggestionsEl = document.getElementById('searchSuggestions');
            var viewAll = document.getElementById('searchViewAll');

            if (val.trim() === '') {
                clearBtn.style.display = 'none';
                suggestionsEl.style.display = 'none';
                viewAll.style.display = 'none';
                renderSearchProducts(searchProducts.slice(0, 4));
                return;
            }

            clearBtn.style.display = 'flex';

            // Suggestions
            var suggestions = searchProducts
                .filter(function(p) { return p.name.toLowerCase().includes(val.toLowerCase()); })
                .slice(0, 3)
                .map(function(p) { return p.name.toLowerCase(); });

            if (suggestions.length > 0) {
                suggestionsEl.style.display = 'flex';
                suggestionsEl.innerHTML = suggestions.map(function(s) {
                    return '<span class="search-suggestion-chip-iv" onclick="document.getElementById(\'searchInput\').value=\'' + s + '\';handleSearch(\'' + s + '\')">' + s + '</span>';
                }).join('');
            } else {
                suggestionsEl.style.display = 'none';
            }

            var filtered = searchProducts.filter(function(p) {
                return p.name.toLowerCase().includes(val.toLowerCase());
            });

            viewAll.style.display = filtered.length > 4 ? 'block' : 'none';
            renderSearchProducts(filtered.slice(0, 4));
        }

        window.renderSearchProducts = function(list) {
            var grid = document.getElementById('searchProductsGrid');
            if (!grid) return;
            if (list.length === 0) {
                grid.innerHTML = '<p style="font-size:13px;color:#999;grid-column:1/-1;">No products found.</p>';
                return;
            }
            grid.innerHTML = list.map(function(p) {
                return '<div class="search-product-item-iv"><img src="' + p.img + '" alt="' + p.name + '"><p class="search-product-name-iv">' + p.name + '</p><div class="search-product-price-wrap-iv"><span class="search-product-old-iv">' + p.old + '</span><span class="search-product-price-iv">' + p.price + '</span></div></div>';
            }).join('');
        }
    });
</script>
