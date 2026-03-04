<nav class="bg-white w-full pr-4 border-b border-gray-200 shadow-sm fixed z-50 transition-all duration-300" id="navbar">
    <div class="flex items-center justify-end px-4 py-4">
        
        <!-- Navbar -->
        <div class="flex justify-items-end items-center gap-4">
            
            <!-- Search Button (Mobile) -->
            {{-- <button class="md:hidden p-2 hover:bg-gray-100 rounded-full transition-colors">
                <span class="iconify text-gray-600" data-icon="tabler:search" data-width="20"></span>
            </button> --}}

            <!-- Search Input (Desktop) -->
            {{-- <div class="hidden md:flex items-center bg-gray-100 rounded-full px-4 py-2 max-w-xs">
                <span class="iconify text-gray-500 mr-3" data-icon="tabler:search" data-width="18"></span>
                <input 
                    type="search" 
                    class="bg-transparent outline-none text-sm text-gray-700 placeholder-gray-500 w-full" 
                    placeholder="Search..."
                    id="searchInput"
                />
            </div> --}}

            <!-- User Dropdown -->
            <div class="relative" id="user-dropdown">
                <button 
                    id="dropdown-toggle" 
                    class="flex items-center focus:outline-none hover:opacity-80 transition-opacity"
                    aria-haspopup="true" 
                    aria-expanded="false">
                    <img 
                        src="https://cdn.flyonui.com/fy-assets/avatar/avatar-1.png" 
                        alt="User Avatar" 
                        class="w-9 h-9 rounded-full object-cover"
                    />
                </button>

                <!-- Dropdown Menu -->
                <div 
                    id="dropdown-menu" 
                    class="hidden absolute right-0 mt-2 w-60 bg-white rounded-lg shadow-lg border border-gray-200 overflow-hidden"
                    role="menu">
                    
                    <!-- Dropdown Header -->
                    <div class="flex items-center gap-3 px-4 py-3 border-b border-gray-200">
                        <img 
                            src="https://cdn.flyonui.com/fy-assets/avatar/avatar-1.png" 
                            alt="User Avatar" 
                            class="w-10 h-10 rounded-full object-cover"
                        />
                        <div>
                            <h6 class="text-base font-semibold text-gray-800">John Doe</h6>
                            <small class="text-sm text-gray-500">Admin</small>
                        </div>
                    </div>

                    <!-- Dropdown Items -->
                    {{-- <div class="py-2">
                        <a href="#" class="flex items-center gap-3 px-4 py-2 text-gray-700 hover:bg-gray-100 transition-colors">
                            <span class="iconify" data-icon="tabler:user" data-width="18"></span>
                            My Profile
                        </a>
                        <a href="#" class="flex items-center gap-3 px-4 py-2 text-gray-700 hover:bg-gray-100 transition-colors">
                            <span class="iconify" data-icon="tabler:settings" data-width="18"></span>
                            Settings
                        </a>
                        <a href="#" class="flex items-center gap-3 px-4 py-2 text-gray-700 hover:bg-gray-100 transition-colors">
                            <span class="iconify" data-icon="tabler:receipt" data-width="18"></span>
                            Billing
                        </a>
                        <a href="#" class="flex items-center gap-3 px-4 py-2 text-gray-700 hover:bg-gray-100 transition-colors">
                            <span class="iconify" data-icon="tabler:help" data-width="18"></span>
                            FAQs
                        </a>
                    </div> --}}

                    <!-- Dropdown Footer -->
                    <div class="px-4 py-3 border-t border-gray-200">
                        <a href="#" class="flex items-center justify-center gap-2 w-full px-4 py-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition-colors font-medium">
                            <span class="iconify" data-icon="tabler:logout" data-width="18"></span>
                            Sign out
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</nav>