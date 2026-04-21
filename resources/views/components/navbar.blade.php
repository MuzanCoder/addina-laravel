<div x-data="{ open: false }">

    <!-- TOP BAR -->
    <div class="bg-[#b88a5a] text-white text-[13px]">
        <div class="max-w-[1400px] mx-auto px-6 relative flex items-center h-10">

            <!-- LEFT -->
            <div class="flex items-center gap-2">
                <span>📞</span>
                <span>+380961381876</span>
            </div>

            <!-- CENTER -->
            <div class="absolute left-1/2 -translate-x-1/2 hidden md:block text-xs">
                TAKE CARE OF YOUR Health 25% OFF USE CODE “DOFIX03”
            </div>

            <!-- RIGHT DROPDOWNS -->
            <div class="ml-auto flex items-center gap-6">

                <!-- LANGUAGE -->
                <div x-data="{ d:false }" class="relative">
                    <button @click="d=!d">English ▾</button>
                    <div x-show="d" @click.outside="d=false"
                        class="absolute right-0 mt-2 w-36 bg-white text-black shadow rounded">
                        <p class="px-4 py-2 hover:bg-gray-100">Spanish</p>
                        <p class="px-4 py-2 hover:bg-gray-100">Russian</p>
                        <p class="px-4 py-2 hover:bg-gray-100">Portuguese</p>
                    </div>
                </div>

                <!-- CURRENCY -->
                <div x-data="{ d:false }" class="relative">
                    <button @click="d=!d">USD ▾</button>
                    <div x-show="d" @click.outside="d=false"
                        class="absolute right-0 mt-2 w-28 bg-white text-black shadow rounded">
                        <p class="px-4 py-2 hover:bg-gray-100">EUR</p>
                        <p class="px-4 py-2 hover:bg-gray-100">CHF</p>
                        <p class="px-4 py-2 hover:bg-gray-100">GBP</p>
                    </div>
                </div>

                <!-- SETTINGS -->
                <div x-data="{ d:false }" class="relative">
                    <button @click="d=!d">Setting ▾</button>
                    <div x-show="d" @click.outside="d=false"
                        class="absolute right-0 mt-2 w-40 bg-white text-black shadow rounded">
                        <p class="px-4 py-2 hover:bg-gray-100">My Profile</p>
                        <p class="px-4 py-2 hover:bg-gray-100">Wishlist</p>
                        <p class="px-4 py-2 hover:bg-gray-100">Cart</p>
                        <p class="px-4 py-2 hover:bg-gray-100">Logout</p>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- MAIN NAVBAR -->
    <nav class="bg-white border-b">
        <div class="max-w-[1400px] mx-auto px-6 flex items-center h-[85px]">

            <!-- LEFT -->
            <div class="flex items-center gap-12 flex-1">

                <!-- LOGO -->
                <div class="flex items-center gap-2">
                    <img src="{{ asset('images/favicon.png') }}" class="h-9">
                    <span class="text-xl font-bold">ADDINA</span>
                </div>

                <!-- MENU -->
                <div class="hidden lg:flex gap-8 text-sm">

    <div class="relative group">
    <span class="cursor-pointer hover:text-[#b88a5a]">Home</span>

    <!-- DROPDOWN -->
    <div class="absolute left-0 top-full mt-0 w-[260px] bg-white shadow-lg 
                opacity-0 invisible group-hover:opacity-100 group-hover:visible 
                transition duration-200 z-50">

        <ul class="text-[13px] text-gray-700">

            <li class="px-5 py-3 border-b font-semibold text-black">
                Home Layouts
            </li>

            <li class="px-5 py-3 border-b hover:bg-gray-100 cursor-pointer">
                Home Default
            </li>

            <li class="px-5 py-3 border-b hover:bg-gray-100 cursor-pointer">
                Home Furniture
            </li>

            <li class="px-5 py-3 border-b hover:bg-gray-100 cursor-pointer">
                Home Pharmacy
            </li>

            <li class="px-5 py-3 hover:bg-gray-100 cursor-pointer">
                Home Grocery
            </li>

        </ul>
    </div>
</div>
    <a href="#" class="hover:text-[#b88a5a]">About</a>

    <!-- SHOP -->
    <div class="relative group">
        <span class="cursor-pointer hover:text-[#b88a5a]">Shop</span>

        <div class="absolute left-0 top-full mt-0 w-[200px] bg-white shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition duration-200 z-50">
            <ul class="text-[13px] text-gray-700">
                <li class="px-5 py-3 border-b hover:bg-gray-100 cursor-pointer">Pharmacy Store</li>
                <li class="px-5 py-3 border-b hover:bg-gray-100 cursor-pointer">Furniture Store</li>
                <li class="px-5 py-3 hover:bg-gray-100 cursor-pointer">Grocery Store</li>
            </ul>
        </div>
    </div>

    <!-- PAGES -->
    <div class="relative group">
        <span class="cursor-pointer hover:text-[#b88a5a]">Pages</span>

        <div class="absolute left-0 top-full mt-0 w-[220px] bg-white shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition duration-200 z-50">
            <ul class="text-[13px] text-gray-700">
                <li class="px-5 py-3 border-b hover:bg-gray-100">About Us</li>
                <li class="px-5 py-3 border-b hover:bg-gray-100">Find a Store</li>
                <li class="px-5 py-3 border-b hover:bg-gray-100">Portfolio</li>
                <li class="px-5 py-3 border-b hover:bg-gray-100">Portfolio Details</li>
                <li class="px-5 py-3 border-b hover:bg-gray-100">Faq</li>
                <li class="px-5 py-3 border-b hover:bg-gray-100">Coming Soon</li>
                <li class="px-5 py-3 hover:bg-gray-100">404</li>
            </ul>
        </div>
    </div>

    <!-- BLOG -->
    <div class="relative group">
        <span class="cursor-pointer hover:text-[#b88a5a]">Blog</span>

        <div class="absolute left-0 top-full mt-0 w-[200px] bg-white shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition duration-200 z-50">
            <ul class="text-[13px] text-gray-700">
                <li class="px-5 py-3 border-b hover:bg-gray-100">Blog Default</li>
                <li class="px-5 py-3 border-b hover:bg-gray-100">Blog Grid</li>
                <li class="px-5 py-3 hover:bg-gray-100">Blog Details</li>
            </ul>
        </div>
    </div>

    <a href="#" class="hover:text-[#b88a5a]">Contact</a>

</div>

            <!-- RIGHT -->
            <div class="flex items-center gap-6 ml-auto">

                <!-- SEARCH -->
                <div class="hidden md:flex bg-gray-100 rounded-full overflow-hidden h-[42px]">
                    <input class="px-4 outline-none bg-transparent w-[200px]" placeholder="Search...">
                    <button class="bg-[#b88a5a] text-white w-[42px]">🔍</button>
                </div>

                <!-- ICONS -->
                <div class="flex items-center gap-5">

                    <div class="relative">❤️
                        <span class="absolute -top-2 -right-2 bg-[#b88a5a] text-white text-xs px-1 rounded-full">3</span>
                    </div>

                    <div class="relative">🛒
                        <span class="absolute -top-2 -right-2 bg-[#b88a5a] text-white text-xs px-1 rounded-full">12</span>
                    </div>

                    <!-- HAMBURGER -->
                    <button @click="open=true" class="text-2xl">☰</button>

                </div>
            </div>

        </div>
    </nav>

    <!-- OVERLAY -->
    <div x-show="open" @click="open=false"
        class="fixed inset-0 bg-black/50 z-40"></div>

    <!-- SIDEBAR -->
    <!-- SIDEBAR -->
<div 
    x-show="open"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="translate-x-full"
    x-transition:enter-end="translate-x-0"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-end="translate-x-full"
    class="fixed top-0 right-0 w-[320px] h-full bg-[#111] text-white z-50 px-6 py-6 flex flex-col shadow-2xl"
>

    <!-- HEADER -->
    <div class="flex items-center justify-between">

        <!-- LOGO -->
        <div class="flex items-center gap-2">
            <img src="{{ asset('images/favicon.png') }}" class="h-8 w-auto">
            <span class="text-xl font-bold tracking-wide">ADDINA</span>
        </div>

        <!-- CLOSE -->
        <button 
            @click="open=false"
            class="bg-[#b88a5a] w-10 h-10 rounded-full flex items-center justify-center text-white text-lg"
        >
            ✕
        </button>
    </div>

    <!-- DIVIDER -->
    <div class="border-b border-gray-700 my-6"></div>

    <!-- SEARCH -->
    <div class="mb-8">
        <div class="flex items-center justify-between border-b border-gray-600 pb-2">
            <input 
                type="text"
                placeholder="What are you searching for?"
                class="bg-transparent outline-none text-sm w-full placeholder-gray-400"
            >
            <span class="text-gray-400">🔍</span>
        </div>
    </div>

    <!-- CONTACT -->
    <div>
        <h2 class="text-lg font-semibold mb-6">Contact Info</h2>

        <div class="space-y-5 text-sm text-gray-300">

            <!-- ADDRESS -->
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 border border-gray-600 rounded-full flex items-center justify-center">
                    📍
                </div>
                <span>12/A, Mirnada City Tower, NYC</span>
            </div>

            <!-- PHONE -->
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 border border-gray-600 rounded-full flex items-center justify-center">
                    📞
                </div>
                <span>+088889797697</span>
            </div>

            <!-- EMAIL -->
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 border border-gray-600 rounded-full flex items-center justify-center">
                    ✉️
                </div>
                <span>support@mail.com</span>
            </div>

        </div>
    </div>

    <!-- SOCIAL -->
    <div class="mt-8 flex gap-4">
        <div class="w-10 h-10 border border-gray-600 rounded-full flex items-center justify-center cursor-pointer hover:bg-[#b88a5a] transition">
            f
        </div>
        <div class="w-10 h-10 border border-gray-600 rounded-full flex items-center justify-center cursor-pointer hover:bg-[#b88a5a] transition">
            t
        </div>
        <div class="w-10 h-10 border border-gray-600 rounded-full flex items-center justify-center cursor-pointer hover:bg-[#b88a5a] transition">
            ▶
        </div>
        <div class="w-10 h-10 border border-gray-600 rounded-full flex items-center justify-center cursor-pointer hover:bg-[#b88a5a] transition">
            in
        </div>
    </div>

</div>

</div>