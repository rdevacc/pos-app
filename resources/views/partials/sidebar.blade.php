<aside id="sidebar"
       class="fixed z-60 left-0 top-0 h-full bg-white border-r border-gray-200 shadow-lg flex flex-col transition-all duration-300 w-60"
       data-collapsed="false">

   <!-- Sidebar Header -->
    <div class="flex items-center justify-between px-4 py-4 shadow-sm border-b border-gray-200">
        <img id="sidebar-title" src="{{ asset('assets/KASA_LOGO_WHITE.png') }}" alt="KASA Logo" class="sidebar-title transition-opacity duration-300 opacity-100 overflow-hidden w-28">

        <!-- Hamburger Toggle Button -->
        <button id="btn-toggle-sidebar" 
                class="flex items-center justify-center focus:outline-none hover:bg-gray-100 rounded p-[6px] transition-colors">
            <span class="iconify" data-icon="mdi:menu" data-width="24"></span>
        </button>
    </div>
    
    <!-- Sidebar Menu -->
    <ul class="flex-1 flex flex-col gap-3 p-4 transition-all duration-300">
        <li>
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 text-gray-700 hover:text-blue-600 transition-all duration-300">
                <span class="iconify" data-icon="ri:dashboard-line" data-width="20"></span>
                <span class="sidebar-text transition-opacity duration-300 opacity-100">Dashboard</span>
            </a>
        </li>

        <!-- Transaction -->
        <button id="transactionMenuButton" class="w-full flex items-center justify-between text-gray-700 hover:text-blue-600 transition-all duration-300" data-dropdown="transactionSubmenu">
            <div class="flex items-center gap-3">
                <span class="iconify" data-icon="ci:shopping-cart-01" data-width="20"></span>
                <span class="sidebar-text transition-opacity duration-300 opacity-100">Transaksi</span>
            </div>
            <span id="transactionMenuIcon" class="iconify transition-transform duration-300" data-icon="mdi:chevron-down"></span>
        </button>
        <!-- Transaction Dropdown -->
        <ul id="transactionSubmenu" class="ml-12 flex flex-col gap-2 hidden list-disc list-outside">
            <li>
                <a href="#" class="flex items-center gap-2 text-gray-600 hover:text-blue-600">
                    </span> <span class="sidebar-text">Kasir</span>
                </a>
            </li>
            <li>
                <a href="#" class="flex items-center gap-2 text-gray-600 hover:text-blue-600">
                    <span class="sidebar-text">History Transaksi</span>
                </a>
            </li>
        </ul>

        <!-- Hutang Piutang -->
        <li>
            <a href="#" class="flex items-center gap-3 text-gray-700 hover:text-blue-600 transition-all duration-300">
                <span class="iconify" data-icon="mdi:account-cash-outline" data-width="20"></span>
                <span class="sidebar-text transition-opacity duration-300 opacity-100">Hutang Piutang</span>
            </a>
        </li>
        
        <!-- Product -->
        <button id="productMenuButton" class="w-full flex items-center justify-between text-gray-700 hover:text-blue-600 transition-all duration-300" data-dropdown="productSubmenu">
            <div class="flex items-center gap-3">
                <span class="iconify" data-icon="streamline-flex:production-belt-time" data-width="20"></span>
                <span class="sidebar-text transition-opacity duration-300 opacity-100">Produk</span>
            </div>
            <span id="productMenuIcon" class="iconify transition-transform duration-300" data-icon="mdi:chevron-down"></span>
        </button>
        <!-- Product Dropdown -->
        <ul id="productSubmenu" class="ml-12 flex flex-col gap-2 hidden list-disc list-outside">
            <li>
                <a href="{{ route('products.index') }}" class="flex items-center gap-2 text-gray-600 hover:text-blue-600">
                    </span> <span class="sidebar-text">Produk</span>
                </a>
            </li>
            <li>
                <a href="{{ route('categories.index') }}" class="flex items-center gap-2 text-gray-600 hover:text-blue-600">
                    <span class="sidebar-text">Kategori</span>
                </a>
            </li>
            <li>
                <a href="{{ route('suppliers.index') }}" class="flex items-center gap-2 text-gray-600 hover:text-blue-600">
                    <span class="sidebar-text">Supplier</span>
                </a>
            </li>
        </ul>


        <!-- Laporan -->
        <button id="reportMenuButton" class="w-full flex items-center justify-between text-gray-700 hover:text-blue-600 transition-all duration-300" data-dropdown="reportSubmenu">
            <div class="flex items-center gap-3">
                <span class="iconify" data-icon="mdi:file-chart-outline" data-width="20"></span>
                <span class="sidebar-text transition-opacity duration-300 opacity-100">Laporan</span>
            </div>
            <span id="reportMenuIcon" class="iconify transition-transform duration-300" data-icon="mdi:chevron-down"></span>
        </button>
        <!-- Laporan Dropdown -->
        <ul id="reportSubmenu" class="ml-12 flex flex-col gap-2 hidden list-disc list-outside">
            <li>
                <a href="#" class="flex items-center gap-2 text-gray-600 hover:text-blue-600">
                    <span class="sidebar-text">Laporan Penjualan</span>
                </a>
            </li>
            <li>
                <a href="#" class="flex items-center gap-2 text-gray-600 hover:text-blue-600">
                    <span class="sidebar-text">Laporan Hutang</span>
                </a>
            </li>
            <li>
                <a href="#" class="flex items-center gap-2 text-gray-600 hover:text-blue-600">
                    <span class="sidebar-text">Laporan Stok</span>
                </a>
            </li>
            <li>
                <a href="#" class="flex items-center gap-2 text-gray-600 hover:text-blue-600">
                    <span class="sidebar-text">Laporan Profit</span>
                </a>
            </li>
        </ul>


        <li class="w-full border-1 border-gray-300 shadow-sm"></li>

        <li>
            <a href="{{ route('users.index') }}" class="flex items-center gap-3 text-gray-700 hover:text-blue-600 transition-all duration-300">
                <span class="iconify" data-icon="tabler:user" data-width="20"></span>
                <span class="sidebar-text transition-opacity duration-300 opacity-100">User</span>
            </a>
        </li>
        <li>
            <a href="#" class="flex items-center gap-3 text-gray-700 hover:text-blue-600 transition-all duration-300">
                <span class="iconify" data-icon="tabler:user-shield" data-width="20"></span>
                <span class="sidebar-text transition-opacity duration-300 opacity-100">Roles</span>
            </a>
        </li>
    </ul>
</aside>