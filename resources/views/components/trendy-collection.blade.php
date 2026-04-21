<section class="bg-white py-20">

  <div class="max-w-[1150px] mx-auto">

    <!-- HEADER -->
    <div class="flex justify-between items-end mb-12">

      <div>
        <span class="text-[11px] bg-[#f3eee7] text-[#b88a5a] px-3 py-1 uppercase tracking-wide">
          THIS MONTH
        </span>

        <h2 class="text-[34px] font-bold mt-4 text-gray-900">
          Trendy Collection
        </h2>
      </div>

      <div class="hidden md:flex gap-6 text-sm text-gray-600">
        <span class="text-[#b88a5a] border-b border-[#b88a5a] pb-1 cursor-pointer">
          All Collection
        </span>
        <span class="hover:text-[#b88a5a] cursor-pointer">New In</span>
        <span class="hover:text-[#b88a5a] cursor-pointer">Top Rated</span>
        <span class="hover:text-[#b88a5a] cursor-pointer">Trending Items</span>
      </div>

    </div>

    <!-- GRID -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-8">

      @php
        $products = [
          ['img'=>'product1.png','name'=>'Stylish Grey Chair','price'=>'USD 150.00','badge'=>'10% Off'],
          ['img'=>'product2.png','name'=>'Chair Pillow','price'=>'USD 190.00','badge'=>null],
          ['img'=>'product3.png','name'=>'Seater Gray Sofa','price'=>'USD 300.00','badge'=>'15% Off'],
          ['img'=>'product4.png','name'=>'Wooden Chair','price'=>'USD 129.00','badge'=>null],
          ['img'=>'product5.png','name'=>'Alexander Sofa','price'=>'USD 150.00','badge'=>'10% Off'],
          ['img'=>'product6.png','name'=>'Stylish Grey Chair','price'=>'USD 150.00','badge'=>null],
          ['img'=>'product7.png','name'=>'Chair Nobody Armchair','price'=>'USD 80.00','badge'=>'NEW'],
          ['img'=>'product8.png','name'=>'Realistic Sofa','price'=>'USD 49.00','badge'=>null],
        ];
      @endphp

      @foreach($products as $product)
<div x-data="{ action: '' }" class="group text-center">

    <!-- CARD -->
    <div class="relative bg-[#f3eee7] h-[230px] flex items-center justify-center overflow-hidden">

        <!-- BADGE -->
        @if($product['badge'])
        <span class="absolute top-3 left-3 bg-[#b88a5a] text-white text-[10px] px-2 py-1 rounded z-20">
            {{ $product['badge'] }}
        </span>
        @endif

        <!-- IMAGE -->
        <img 
        src="{{ asset('images/'.$product['img']) }}"
        class="w-[130px] object-contain transition duration-300 group-hover:scale-105 z-10"
    >

    <!-- HOVER LAYER -->
    <div class="absolute inset-0 flex flex-col items-center justify-end pb-6
                bg-black/0 group-hover:bg-black/10
                opacity-0 group-hover:opacity-100
                transition duration-300 z-20">

        <!-- LABEL -->
        <div 
            x-show="action !== ''"
            x-transition
            class="mb-3 bg-black text-white text-[11px] px-3 py-1 rounded pointer-events-none z-30"
            x-text="action">
        </div>

    <!-- ICONS -->
    <div class="flex gap-3">

        <!-- CART -->
        <button 
            @mouseenter="action='Add to Cart'"
            @mouseleave="action=''"
            @blur="action=''"
            class="w-9 h-9 bg-[#b88a5a] text-white rounded-full flex items-center justify-center text-xs hover:bg-black transition">
            🛒
        </button>

        <!-- VIEW -->
        <button 
            @mouseenter="action='View Product'"
            @mouseleave="action=''"
            @blur="action=''"
            class="w-9 h-9 bg-[#b88a5a] text-white rounded-full flex items-center justify-center text-xs hover:bg-black transition">
            👁
        </button>

        <!-- WISHLIST -->
        <button 
            @mouseenter="action='Add to Wishlist'"
            @mouseleave="action=''"
            @blur="action=''"
            class="w-9 h-9 bg-[#b88a5a] text-white rounded-full flex items-center justify-center text-xs hover:bg-black transition">
            ❤️
        </button>


            </div>

        </div>

    </div>

    <!-- TEXT -->
    <h3 class="mt-4 text-[14px] font-semibold text-gray-800">
        {{ $product['name'] }}
    </h3>

    <div class="text-[#f5a623] text-sm mt-1">
        ★★★★★
    </div>

    <p class="text-[#b88a5a] text-sm mt-1">
        {{ $product['price'] }}
    </p>

</div>
@endforeach

    </div>

  </div>

</section>