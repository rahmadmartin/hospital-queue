<!-- Navigation Bar -->
<nav class="bg-gradient-to-r from-blue-600 to-blue-800 shadow-lg sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16 sm:h-20">

            <!-- Left: Logo -->
            <div class="flex items-center flex-shrink-0">
                <h1 class="text-white font-bold text-lg sm:text-2xl truncate">
                    🏥 RS Mitra
                </h1>
            </div>

            <!-- Middle: Spacer (only for large screens) -->
            <div class="hidden md:flex flex-1"></div>

            <!-- Right: Desktop User Menu (hidden on mobile) -->
            <div class="hidden sm:flex items-center space-x-4">
                @auth
                    <div class="text-white text-right">
                        <p class="text-sm sm:text-base font-semibold truncate max-w-xs">
                            👤 {{ auth()->user()->name }}
                        </p>
                        <p class="text-xs text-blue-100 truncate max-w-xs">
                            {{ auth()->user()->email }}
                        </p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit"
                            class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded-lg transition text-sm">
                            Logout
                        </button>
                    </form>
                @endauth
            </div>

            <!-- Right: Mobile Menu Button (visible only on mobile) -->
            <div class="sm:hidden flex items-center">
                @auth
                    <button id="mobileMenuBtn"
                        class="text-white p-2 rounded-lg hover:bg-blue-700 transition"
                        aria-label="Toggle menu">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                @endauth
            </div>

        </div>

        <!-- Mobile Menu Dropdown (visible only on mobile when toggled) -->
        @auth
        <div id="mobileMenu" class="hidden sm:hidden pb-4 border-t border-blue-500">
            <div class="pt-4 space-y-3">
                <div class="text-white text-sm px-2">
                    <p class="font-semibold">👤 {{ auth()->user()->name }}</p>
                    <p class="text-blue-100 text-xs break-all">{{ auth()->user()->email }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded-lg transition text-sm">
                        Logout
                    </button>
                </form>
            </div>
        </div>
        @endauth

    </div>
</nav>

<script>
    // Mobile menu toggle functionality
    document.addEventListener('DOMContentLoaded', function() {
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mobileMenu = document.getElementById('mobileMenu');

        if (mobileMenuBtn && mobileMenu) {
            // Toggle menu on button click
            mobileMenuBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                mobileMenu.classList.toggle('hidden');
            });

            // Close menu when clicking on a link or button inside
            const menuItems = mobileMenu.querySelectorAll('button, a');
            menuItems.forEach(item => {
                item.addEventListener('click', () => {
                    mobileMenu.classList.add('hidden');
                });
            });

            // Close menu when clicking outside
            document.addEventListener('click', (e) => {
                if (!mobileMenuBtn.contains(e.target) && !mobileMenu.contains(e.target)) {
                    mobileMenu.classList.add('hidden');
                }
            });
        }
    });

    // Auto-hide flash messages after 5 seconds
    document.addEventListener('DOMContentLoaded', function() {
        const alerts = document.querySelectorAll('[role="alert"]');
        alerts.forEach(alert => {
            setTimeout(() => {
                alert.style.opacity = '0';
                alert.style.transition = 'opacity 0.3s ease-out';
                setTimeout(() => {
                    alert.style.display = 'none';
                }, 300);
            }, 5000);
        });
    });
</script>
