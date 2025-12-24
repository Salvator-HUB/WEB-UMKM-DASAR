<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>UMKM Store - Produk Lokal Terbaik</title>
        <script src="https://cdn.tailwindcss.com"></script>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
        <style>
            * { font-family: 'Inter', sans-serif; }
            .gradient-bg { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
            .card-hover { 
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); 
                cursor: pointer;
            }
            .card-hover:hover { 
                transform: translateY(-8px); 
                box-shadow: 0 20px 40px rgba(0,0,0,0.15); 
            }
            .card-hover:active { 
                transform: translateY(-2px) scale(0.98); 
                box-shadow: 0 5px 15px rgba(0,0,0,0.1);
                transition: all 0.1s ease;
            }
            .search-input:focus { box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.25); }
            
            /* Ripple effect */
            .ripple {
                position: relative;
                overflow: hidden;
            }
            .ripple::after {
                content: '';
                position: absolute;
                top: 50%;
                left: 50%;
                width: 0;
                height: 0;
                border-radius: 50%;
                background: rgba(102, 126, 234, 0.3);
                transform: translate(-50%, -50%);
                opacity: 0;
            }
            .ripple:active::after {
                width: 300px;
                height: 300px;
                opacity: 1;
                transition: width 0.3s ease, height 0.3s ease, opacity 0.3s ease;
            }
            
            /* Image zoom on hover */
            .img-zoom {
                transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            }
            .card-hover:hover .img-zoom {
                transform: scale(1.1);
            }
            .card-hover:active .img-zoom {
                transform: scale(1.05);
            }
            
            /* Pulse animation for new items */
            @keyframes pulse-border {
                0%, 100% { box-shadow: 0 0 0 0 rgba(102, 126, 234, 0.4); }
                50% { box-shadow: 0 0 0 8px rgba(102, 126, 234, 0); }
            }
            
            /* Floating icons animation */
            @keyframes float-1 {
                0%, 100% { transform: translateY(0px) rotate(0deg); }
                50% { transform: translateY(-15px) rotate(5deg); }
            }
            @keyframes float-2 {
                0%, 100% { transform: translateY(0px) rotate(0deg); }
                50% { transform: translateY(-20px) rotate(-5deg); }
            }
            @keyframes float-3 {
                0%, 100% { transform: translateY(0px) scale(1); }
                50% { transform: translateY(-12px) scale(1.1); }
            }
            @keyframes float-4 {
                0%, 100% { transform: translateX(0px) rotate(0deg); }
                50% { transform: translateX(10px) rotate(10deg); }
            }
            @keyframes spin-slow {
                from { transform: rotate(0deg); }
                to { transform: rotate(360deg); }
            }
            .float-icon-1 { animation: float-1 3s ease-in-out infinite; }
            .float-icon-2 { animation: float-2 4s ease-in-out infinite 0.5s; }
            .float-icon-3 { animation: float-3 3.5s ease-in-out infinite 1s; }
            .float-icon-4 { animation: float-4 4s ease-in-out infinite 0.3s; }
            .spin-slow { animation: spin-slow 20s linear infinite; }
        </style>
    </head>
    <body class="antialiased bg-gray-50">
        <!-- Header -->
        <header class="gradient-bg text-white shadow-lg">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
                <div class="flex justify-between items-center">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M19 5h-2V3H7v2H5c-1.1 0-2 .9-2 2v1c0 2.55 1.92 4.63 4.39 4.94.63 1.5 1.98 2.63 3.61 2.96V19H7v2h10v-2h-4v-3.1c1.63-.33 2.98-1.46 3.61-2.96C19.08 12.63 21 10.55 21 8V7c0-1.1-.9-2-2-2z"/>
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-2xl font-bold">UMKM Store</h1>
                            <p class="text-white/70 text-sm">Produk Lokal Berkualitas</p>
                        </div>
                    </div>
                    <nav class="flex items-center space-x-4">
                        @if (Route::has('login'))
                            @auth
                                <a href="{{ url('/dashboard') }}" class="bg-white/20 hover:bg-white/30 px-5 py-2.5 rounded-xl font-medium transition-all duration-300 flex items-center space-x-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                                    <span>Dashboard</span>
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="text-white/80 hover:text-white font-medium transition-colors">Login</a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="bg-white text-purple-600 hover:bg-gray-100 px-5 py-2.5 rounded-xl font-semibold transition-all duration-300">Daftar</a>
                                @endif
                            @endauth
                        @endif
                    </nav>
                </div>
            </div>
        </header>

        <!-- Hero Section -->
        <section class="gradient-bg text-white pb-32 pt-12 relative overflow-hidden">
            <!-- Floating Icons -->
            <div class="absolute inset-0 pointer-events-none hidden md:block">
                <!-- Shopping Bag - Left -->
                <div class="absolute left-[8%] top-[20%] float-icon-1">
                    <div class="w-14 h-14 bg-white/10 backdrop-blur-sm rounded-2xl flex items-center justify-center">
                        <svg class="w-7 h-7 text-white/80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                    </div>
                </div>
                <!-- T-Shirt - Left -->
                <div class="absolute left-[15%] top-[55%] float-icon-2">
                    <div class="w-12 h-12 bg-white/10 backdrop-blur-sm rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-white/70" fill="currentColor" viewBox="0 0 24 24"><path d="M16.5 3.5L12 2l-4.5 1.5L6 3v6l1.5-.5L8 12v9h8v-9l.5-3.5L18 9V3l-1.5.5z"/></svg>
                    </div>
                </div>
                <!-- Store - Left Bottom -->
                <div class="absolute left-[5%] top-[75%] float-icon-3">
                    <div class="w-10 h-10 bg-white/10 backdrop-blur-sm rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-white/60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    </div>
                </div>
                
                <!-- Hanger - Right -->
                <div class="absolute right-[8%] top-[25%] float-icon-2">
                    <div class="w-14 h-14 bg-white/10 backdrop-blur-sm rounded-2xl flex items-center justify-center">
                        <svg class="w-7 h-7 text-white/80" fill="currentColor" viewBox="0 0 24 24"><path d="M12 4a1 1 0 00-1 1v1.07A5.001 5.001 0 007 11v1H4a1 1 0 000 2h16a1 1 0 000-2h-3v-1a5.001 5.001 0 00-4-4.93V5a1 1 0 00-1-1z"/></svg>
                    </div>
                </div>
                <!-- Tag - Right -->
                <div class="absolute right-[12%] top-[60%] float-icon-4">
                    <div class="w-11 h-11 bg-white/10 backdrop-blur-sm rounded-xl flex items-center justify-center">
                        <svg class="w-5 h-5 text-white/70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                    </div>
                </div>
                <!-- Heart - Right Bottom -->
                <div class="absolute right-[6%] top-[80%] float-icon-1">
                    <div class="w-10 h-10 bg-white/10 backdrop-blur-sm rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-pink-300/80" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                    </div>
                </div>
                
                <!-- Decorative circles -->
                <div class="absolute left-[20%] top-[35%] w-3 h-3 bg-white/20 rounded-full float-icon-3"></div>
                <div class="absolute right-[18%] top-[40%] w-2 h-2 bg-white/30 rounded-full float-icon-1"></div>
                <div class="absolute left-[10%] top-[45%] w-2 h-2 bg-pink-300/40 rounded-full float-icon-4"></div>
                <div class="absolute right-[25%] top-[70%] w-3 h-3 bg-white/20 rounded-full float-icon-2"></div>
            </div>
            
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
                <h2 class="text-4xl md:text-5xl font-extrabold mb-4">Temukan Produk UMKM Terbaik</h2>
                <p class="text-xl text-white/80 mb-8 max-w-2xl mx-auto">Dukung produk lokal berkualitas dari berbagai UMKM di seluruh Indonesia</p>
                
                <!-- Search -->
                <form action="{{ route('home') }}" method="GET" class="max-w-2xl mx-auto">
                    <div class="relative">
                        <input type="text" name="search" placeholder="Cari produk, kategori, atau toko UMKM..." 
                               class="search-input w-full px-6 py-4 pr-14 rounded-2xl text-gray-800 text-lg focus:outline-none shadow-xl" 
                               value="{{ request('search') }}">
                        <button type="submit" class="absolute right-2 top-1/2 -translate-y-1/2 bg-gradient-to-r from-purple-600 to-indigo-600 text-white p-3 rounded-xl hover:opacity-90 transition-opacity">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </button>
                    </div>
                </form>
            </div>
        </section>

        <!-- Category Pills -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 relative z-10">
            <div class="bg-white rounded-2xl shadow-lg p-4 flex flex-wrap justify-center gap-2">
                <a href="{{ route('home') }}" class="px-5 py-2 rounded-full text-sm font-medium transition-all duration-300 {{ !request('category') ? 'bg-gradient-to-r from-purple-600 to-indigo-600 text-white shadow-md' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                    Semua Produk
                </a>
                @foreach($categories as $category)
                    <a href="{{ route('home', ['category' => $category->slug]) }}" class="px-5 py-2 rounded-full text-sm font-medium transition-all duration-300 {{ request('category') == $category->slug ? 'bg-gradient-to-r from-purple-600 to-indigo-600 text-white shadow-md' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                        {{ $category->name }}
                    </a>
                @endforeach
            </div>
        </section>

        <!-- Products Grid -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="flex items-center justify-between mb-8">
                <h3 class="text-2xl font-bold text-gray-800">
                    @if(request('search'))
                        Hasil Pencarian: "{{ request('search') }}"
                    @elseif(request('category'))
                        Kategori: {{ ucfirst(request('category')) }}
                    @else
                        Produk Terbaru
                    @endif
                </h3>
                <span class="text-gray-500">{{ $products->total() }} produk ditemukan</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @forelse($products as $product)
                    <a href="{{ route('products.show', $product) }}" class="card-hover ripple bg-white rounded-2xl shadow-md overflow-hidden group">
                        <div class="h-52 bg-gradient-to-br from-gray-100 to-gray-200 relative overflow-hidden">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover img-zoom">
                            @else
                                <div class="flex items-center justify-center h-full">
                                    <svg class="w-16 h-16 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                </div>
                            @endif
                            <div class="absolute top-3 right-3">
                                <span class="bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-semibold text-gray-700 shadow-sm">
                                    {{ $product->category->name }}
                                </span>
                            </div>
                        </div>
                        <div class="p-5">
                            <div class="flex items-center space-x-2 mb-2">
                                <div class="w-6 h-6 bg-gradient-to-r from-purple-500 to-indigo-500 rounded-full flex items-center justify-center">
                                    <span class="text-white text-xs font-bold">{{ substr($product->umkm->name, 0, 1) }}</span>
                                </div>
                                <span class="text-sm text-gray-500 truncate">{{ $product->umkm->name }}</span>
                            </div>
                            <h4 class="font-semibold text-gray-800 mb-2 line-clamp-2 group-hover:text-purple-600 transition-colors">{{ $product->name }}</h4>
                            <div class="flex justify-between items-center">
                                <span class="text-lg font-bold text-purple-600">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                <span class="text-xs text-gray-400 bg-gray-100 px-2 py-1 rounded-md">Stok: {{ $product->stock }}</span>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="col-span-full">
                        <div class="bg-white rounded-2xl shadow-md p-12 text-center">
                            <svg class="w-20 h-20 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <h4 class="text-xl font-semibold text-gray-600 mb-2">Produk Tidak Ditemukan</h4>
                            <p class="text-gray-400">Coba gunakan kata kunci lain atau lihat semua produk</p>
                            <a href="{{ route('home') }}" class="inline-block mt-4 px-6 py-2 bg-purple-600 text-white rounded-xl hover:bg-purple-700 transition-colors">Lihat Semua Produk</a>
                        </div>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="mt-10">
                {{ $products->withQueryString()->links() }}
            </div>
        </section>

        <!-- Footer -->
        <footer class="bg-gray-900 text-white py-12 mt-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div>
                        <h5 class="font-bold text-lg mb-4">UMKM Store</h5>
                        <p class="text-gray-400">Platform marketplace untuk produk UMKM lokal Indonesia. Dukung produk lokal, majukan ekonomi bangsa.</p>
                    </div>
                    <div>
                        <h5 class="font-bold text-lg mb-4">Kategori</h5>
                        <ul class="space-y-2 text-gray-400">
                            @foreach($categories->take(5) as $cat)
                                <li><a href="{{ route('home', ['category' => $cat->slug]) }}" class="hover:text-white transition-colors">{{ $cat->name }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                    <div>
                        <h5 class="font-bold text-lg mb-4">Bergabung Bersama Kami</h5>
                        <p class="text-gray-400 mb-4">Daftarkan UMKM Anda dan mulai jual produk ke seluruh Indonesia.</p>
                        <a href="{{ route('register') }}" class="inline-block px-6 py-2 bg-gradient-to-r from-purple-600 to-indigo-600 rounded-xl hover:opacity-90 transition-opacity">Daftar Sekarang</a>
                    </div>
                </div>
                <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-500">
                    <p>&copy; {{ date('Y') }} UMKM Store. All rights reserved.</p>
                </div>
            </div>
        </footer>
    </body>
</html>
