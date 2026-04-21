<section class="bg-[#f5f2ea] py-20">

  <div class="max-w-[1200px] mx-auto grid md:grid-cols-2 gap-10 items-center">

    <!-- LEFT CONTENT -->
    <div class="flex justify-center">
      <div class="bg-[#b88a5a] p-10 text-white relative">

        <!-- BORDER -->
        <div class="absolute inset-3 border border-white/60"></div>

        <div class="relative z-10 text-center">
          <p class="text-xs tracking-[3px] mb-4">HOT DEAL FURNITURE</p>

          <h2 class="text-2xl font-semibold leading-snug mb-6">
            Live Furniture <br> Your Love
          </h2>

          <button class="bg-white text-black px-5 py-2 text-xs font-semibold hover:bg-black hover:text-white transition">
            BUY NOW →
          </button>
        </div>

      </div>
    </div>

    <!-- RIGHT IMAGE + HOTSPOTS -->
    <div class="relative">

      <!-- IMAGE -->
      <img src="{{ asset('images/bg-image.png') }}" class="w-full">

      <!-- HOTSPOT 1 -->
      <div class="absolute top-[40%] left-[35%]" x-data="{open:false}">
        
        <!-- DOT -->
        <div @mouseenter="open=true" @mouseleave="open=false"
             class="w-6 h-6 bg-white/70 rounded-full flex items-center justify-center cursor-pointer relative">
          <div class="w-2 h-2 bg-[#b88a5a] rounded-full"></div>
        </div>

        <!-- TOOLTIP -->
        <div x-show="open" x-transition
             class="absolute bottom-10 left-1/2 -translate-x-1/2 bg-white p-4 shadow-lg w-[160px] text-center">

          <p class="font-semibold text-sm">Chair Pillow</p>

          <div class="text-[#f5a623] text-xs mt-1">★★★★★</div>

          <p class="text-[#b88a5a] text-xs mt-1">USD 190.00</p>

          <!-- ARROW -->
          <div class="absolute bottom-[-6px] left-1/2 -translate-x-1/2 
                      w-3 h-3 bg-white rotate-45"></div>
        </div>

      </div>

      <!-- HOTSPOT 2 -->
      <div class="absolute top-[55%] left-[55%]" x-data="{open:false}">
        
        <div @mouseenter="open=true" @mouseleave="open=false"
             class="w-6 h-6 bg-white/70 rounded-full flex items-center justify-center cursor-pointer">
          <div class="w-2 h-2 bg-[#b88a5a] rounded-full"></div>
        </div>

        <div x-show="open" x-transition
             class="absolute bottom-10 left-1/2 -translate-x-1/2 bg-white p-4 shadow-lg w-[160px] text-center">

          <p class="font-semibold text-sm">Dining Table</p>

          <div class="text-[#f5a623] text-xs mt-1">★★★★★</div>

          <p class="text-[#b88a5a] text-xs mt-1">USD 190.00</p>

          <div class="absolute bottom-[-6px] left-1/2 -translate-x-1/2 
                      w-3 h-3 bg-white rotate-45"></div>
        </div>

      </div>

      <!-- HOTSPOT 3 -->
      <div class="absolute top-[30%] right-[20%]" x-data="{open:false}">
        
        <div @mouseenter="open=true" @mouseleave="open=false"
             class="w-6 h-6 bg-white/70 rounded-full flex items-center justify-center cursor-pointer">
          <div class="w-2 h-2 bg-[#b88a5a] rounded-full"></div>
        </div>

        <div x-show="open" x-transition
             class="absolute bottom-10 left-1/2 -translate-x-1/2 bg-white p-4 shadow-lg w-[160px] text-center">

          <p class="font-semibold text-sm">Sofa Pillow</p>

          <div class="text-[#f5a623] text-xs mt-1">★★★★★</div>

          <p class="text-[#b88a5a] text-xs mt-1">USD 190.00</p>

          <div class="absolute bottom-[-6px] left-1/2 -translate-x-1/2 
                      w-3 h-3 bg-white rotate-45"></div>
        </div>

      </div>

    </div>

  </div>

</section>

