<footer class="bg-[#0f0f0f] text-gray-400 pt-20 pb-6">

  <div class="max-w-[1100px] mx-auto px-4">

    <!-- GRID -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-x-12 gap-y-10">

      <!-- LOGO -->
      <div>
        <div class="flex items-center gap-2 mb-5">
          <img src="{{ asset('images/favicon.png') }}" class="w-7">
          <h2 class="text-white text-[16px] font-semibold tracking-wide">
            ADDINA
          </h2>
        </div>

        <p class="text-[13px] leading-6 text-gray-500 mb-6 max-w-[240px]">
          It helps designers plan out where the content will sit,
          the content to be written.
        </p>

        <!-- SOCIAL -->
        <div class="flex gap-3">
          <div class="w-8 h-8 bg-white text-black rounded-full flex items-center justify-center text-[12px]">f</div>
          <div class="w-8 h-8 bg-white text-black rounded-full flex items-center justify-center text-[12px]">t</div>
          <div class="w-8 h-8 bg-white text-black rounded-full flex items-center justify-center text-[12px]">in</div>
          <div class="w-8 h-8 bg-white text-black rounded-full flex items-center justify-center text-[12px]">ig</div>
        </div>
      </div>

      <!-- SERVICES -->
      <div>
        <h3 class="text-white text-[15px] font-semibold mb-5">Services</h3>
        <ul class="space-y-3 text-[13px]">
          <li class="hover:text-white cursor-pointer">Log In</li>
          <li class="hover:text-white cursor-pointer">Wishlist</li>
          <li class="hover:text-white cursor-pointer">Return Policy</li>
          <li class="hover:text-white cursor-pointer">Privacy policy</li>
          <li class="hover:text-white cursor-pointer">Shopping FAQs</li>
        </ul>
      </div>

      <!-- COMPANY -->
      <div>
        <h3 class="text-white text-[15px] font-semibold mb-5">Company</h3>
        <ul class="space-y-3 text-[13px]">
          <li class="hover:text-white cursor-pointer">Home</li>
          <li class="hover:text-white cursor-pointer">About us</li>
          <li class="hover:text-white cursor-pointer">Pages</li>
          <li class="hover:text-white cursor-pointer">Blog</li>
          <li class="hover:text-white cursor-pointer">Contact us</li>
        </ul>
      </div>

      <!-- CONTACT -->
      <div>
        <h3 class="text-white text-[15px] font-semibold mb-5">Contact</h3>

        <p class="text-[13px] text-gray-500 leading-6 mb-6">
          4517 Washington Ave.<br>
          Manchester, Kentucky 39495
        </p>

        <div class="flex items-center gap-3 mb-4">
          <div class="w-9 h-9 bg-[#b88a5a] rounded-full flex items-center justify-center text-white text-[14px]">
            📍
          </div>
          <span class="text-[13px] text-gray-300">711-2880 Nulla St.</span>
        </div>

        <div class="flex items-center gap-3">
          <div class="w-9 h-9 bg-[#b88a5a] rounded-full flex items-center justify-center text-white text-[14px]">
            📞
          </div>
          <div>
            <p class="text-[13px] text-gray-300">+964 742 44 763</p>
            <p class="text-[11px] text-gray-500">Mon - Sat: 9 AM - 5 PM</p>
          </div>
        </div>

      </div>

    </div>

    <!-- BOTTOM BAR -->
    <div class="border-t border-[#1f1f1f] mt-16 pt-6 flex flex-col md:flex-row items-center justify-between gap-4">

      <!-- LEFT -->
      <p class="text-[12px] text-gray-500">
        © All Copyright 2024 by Addina
      </p>

      <!-- CENTER PAYMENT -->
      <div class="flex items-center gap-2">

        <img src="{{ asset('images/payoneer.png') }}"
             class="h-5 opacity-90">

        <img src="{{ asset('images/mastercard.png') }}"
             class="h-5 opacity-90">

        <img src="{{ asset('images/paypal.png') }}"
             class="h-5 opacity-90">

      </div>

      <!-- RIGHT -->
      <div class="text-[12px] text-gray-500 flex items-center gap-3">
        <span class="hover:text-white cursor-pointer">Terms & Condition</span>
        <span class="opacity-40">|</span>
        <span class="hover:text-white cursor-pointer">Privacy Policy</span>
      </div>

    </div>

  </div>

  <!-- SCROLL BUTTON -->
  <button onclick="window.scrollTo({top:0,behavior:'smooth'})"
          class="fixed bottom-6 right-6 w-9 h-9 bg-white text-black rounded-full flex items-center justify-center shadow-md text-sm">
    ↑
  </button>

</footer>