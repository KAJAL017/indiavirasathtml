    <!-- Header/Navbar Desktop -->
    <header id="navbar-wrapper" class="bg-white shadow-sm sticky top-0 z-40">
        <!-- Desktop Navbar -->
        <nav id="navbar-desktop" class="navbar container mx-auto px-6 py-4 hidden lg:block" style="max-width: 1450px;">
            <div class="flex items-center justify-between">
            <!-- Logo (col-4) -->
            <div class="flex items-center justify-start" style="width: 20%;">
                <a href="{{ route('frontend.home') }}" class="flex items-center">
                    @if(!empty($settings->general['logo']))
                        <img src="{{ asset('storage/' . $settings->general['logo']) }}" alt="{{ $settings->general['site_name'] ?? 'Indian Virasat' }}" class="h-14 lg:h-16" width="267" height="68" loading="lazy">
                    @else
                        <img src="https://indianvirasat.com/cdn/shop/files/logo_393_da886e95-4594-4a48-9e39-bb36fb6fa1be.png?height=136&v=1762570639" alt="Indian Virasat" class="h-14 lg:h-16" width="267" height="68" loading="lazy">
                    @endif
                </a>
            </div>
            
            <!-- Desktop Navigation (col-10) -->
            <ul class="nav-desktop-menu nav justify-content-center" style="width: 60%;">
                @forelse($header_nav_items as $item)
                    <li class="nav-item">
                        <a class="nav-link" href="{{ $item->url }}" {{ $item->open_in_new_tab ? 'target="_blank"' : '' }}>
                           {{ strtoupper($item->title) }}
                        </a>
                    </li>
                @empty
                @foreach($categories as $category)
                    <li class="nav-item dropdown">
                        <a class="nav-link {{ $category->children->count() > 0 ? 'dropdown-toggle' : '' }}" 
                           href="{{ route('frontend.collection', $category->slug) }}">
                           {{ strtoupper($category->name) }}
                        </a>
                        @if($category->children->count() > 0)
                            <ul class="dropdown-menu">
                                @foreach($category->children as $child)
                                    <li>
                                        <a class="dropdown-item" href="{{ route('frontend.collection', $child->slug) }}">
                                            {{ strtoupper($child->name) }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </li>
                @endforeach
                @endforelse

                {{-- Custom Header Menu Items --}}
                @if(isset($menus['header']) && $menus['header']->items->count() > 0)
                    @foreach($menus['header']->items as $item)
                        <li class="nav-item dropdown">
                            <a class="nav-link {{ $item->children->count() > 0 ? 'dropdown-toggle' : '' }}" 
                               href="{{ url($item->url) }}" target="{{ $item->target }}">
                               {{ strtoupper($item->title) }}
                            </a>
                            @if($item->children->count() > 0)
                                <ul class="dropdown-menu">
                                    @foreach($item->children as $child)
                                        <li><a class="dropdown-item" href="{{ url($child->url) }}" target="{{ $child->target }}">{{ strtoupper($child->title) }}</a></li>
                                    @endforeach
                                </ul>
                            @endif
                        </li>
                    @endforeach
                @endif
            </ul>
            
            <!-- Icons (col-4) -->
            <div class="flex items-center justify-end space-x-4 text-xl" style="width: 20%;">
                    <button id="accountBtn" class="hover:text-gray-600 transition" aria-label="Account">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                    </button>
                    <button id="searchBtn" class="hover:text-gray-600 transition" aria-label="Search">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                    </button>
                    <button id="cartBtn" class="hover:text-gray-600 transition relative" aria-label="Cart">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="10" cy="20.5" r="1"></circle>
                            <circle cx="18" cy="20.5" r="1"></circle>
                            <path d="M2.5 2.5h3l2.7 12.4a2 2 0 0 0 2 1.6h7.7a2 2 0 0 0 2-1.6l1.6-8.4H7.1"></path>
                        </svg>
                        <span id="cartCount" class="absolute -top-2 -right-2 bg-black text-white text-xs w-5 h-5 rounded-full flex items-center justify-center">{{ $cart_count ?? 0 }}</span>
                    </button>
                </div>
            </div>
        </nav>

        <!-- Mobile Navbar -->
        <nav id="navbar-mobile" class="navbar container mx-auto px-6 py-3 lg:hidden">
            <div class="flex items-center justify-between w-full">
                <!-- Left Icons (col-5) -->
                <div class="flex items-center space-x-2">
                    <button id="mobileMenuBtn" class="hover:text-gray-600 transition" aria-label="Menu">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="3" y1="12" x2="21" y2="12"></line>
                            <line x1="3" y1="6" x2="21" y2="6"></line>
                            <line x1="3" y1="18" x2="21" y2="18"></line>
                        </svg>
                    </button>
                    <button id="searchBtnMobile" class="hover:text-gray-600 transition" aria-label="Search">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                    </button>
                </div>
                
                <!-- Center Logo (col-8) -->
                <div class="flex-1 flex justify-center">
                    <a href="{{ route('frontend.home') }}" class="flex items-center">
                        @if(!empty($settings->general['logo']))
                            <img src="{{ asset('storage/' . $settings->general['logo']) }}" alt="{{ $settings->general['site_name'] ?? 'Indian Virasat' }}" class="h-12" width="346" height="88" loading="lazy">
                        @else
                            <img src="https://indianvirasat.com/cdn/shop/files/logo_393_da886e95-4594-4a48-9e39-bb36fb6fa1be.png?height=176&v=1762570639" alt="Indian Virasat" class="h-12" width="346" height="88" loading="lazy">
                        @endif
                    </a>
                </div>
                
                <!-- Right Icons (col-5) -->
                <div class="flex items-center space-x-2 justify-end">
                    <button class="hover:text-gray-600 transition relative" aria-label="Wishlist">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                        </svg>
                        <span class="absolute -top-2 -right-2 bg-black text-white text-xs w-4 h-4 rounded-full flex items-center justify-center text-[10px]">0</span>
                    </button>
                    <button id="cartBtnMobile" class="hover:text-gray-600 transition relative" aria-label="Cart">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="10" cy="20.5" r="1"></circle>
                            <circle cx="18" cy="20.5" r="1"></circle>
                            <path d="M2.5 2.5h3l2.7 12.4a2 2 0 0 0 2 1.6h7.7a2 2 0 0 0 2-1.6l1.6-8.4H7.1"></path>
                        </svg>
                        <span id="cartCountMobile" class="absolute -top-2 -right-2 bg-black text-white text-xs w-4 h-4 rounded-full flex items-center justify-center text-[10px]">{{ $cart_count ?? 0 }}</span>
                    </button>
                </div>
            </div>
        </nav>
    </header>