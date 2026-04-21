<section class="bg-white py-20"
x-data="{
    end: new Date().getTime() + (5 * 24 * 60 * 60 * 1000), // 5 days from now
    days: 0, hours: 0, minutes: 0, seconds: 0,

    startTimer() {
        setInterval(() => {
            let now = new Date().getTime()
            let distance = this.end - now

            this.days = Math.floor(distance / (1000 * 60 * 60 * 24))
            this.hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60))
            this.minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60))
            this.seconds = Math.floor((distance % (1000 * 60)) / 1000)
        }, 1000)
    }
}"
x-init="startTimer()"
>

  <div class="max-w-[1050px] mx-auto grid grid-cols-1 md:grid-cols-2 gap-6">

    <!-- LEFT CARD -->
    <div class="relative h-[300px] overflow-hidden">

      <img src="{{ asset('images/ad-discount.png') }}"
           class="w-full h-full object-cover">

      <div class="absolute inset-0 bg-gradient-to-r from-black/70 to-transparent"></div>

      <div class="absolute inset-[18px] border border-white/70"></div>

      <div class="absolute inset-0 flex flex-col justify-center px-10 text-white">

        <p class="text-[11px] tracking-[3px] uppercase mb-3">
          HOT DEAL FURNITURE
        </p>

        <h3 class="text-[24px] font-semibold leading-snug">
          Furniture Limit Offer
        </h3>

        <h2 class="text-[34px] font-bold mt-1">
          30% Off
        </h2>

        <!-- 🔥 TIMER (LEFT CARD ADDED) -->
        <div class="flex gap-3 mt-4">
            <div class="bg-white/20 px-3 py-2 text-center">
                <p class="text-sm font-bold" x-text="days"></p>
                <span class="text-[10px]">D</span>
            </div>
            <div class="bg-white/20 px-3 py-2 text-center">
                <p class="text-sm font-bold" x-text="hours"></p>
                <span class="text-[10px]">H</span>
            </div>
            <div class="bg-white/20 px-3 py-2 text-center">
                <p class="text-sm font-bold" x-text="minutes"></p>
                <span class="text-[10px]">M</span>
            </div>
            <div class="bg-white/20 px-3 py-2 text-center">
                <p class="text-sm font-bold" x-text="seconds"></p>
                <span class="text-[10px]">S</span>
            </div>
        </div>

        <button class="mt-6 border border-white px-6 py-2 text-[12px] w-[160px] hover:bg-white hover:text-black transition">
          BUY NOW →
        </button>

      </div>

    </div>

    <!-- RIGHT CARD -->
    <div class="relative h-[300px] overflow-hidden">

      <img src="{{ asset('images/ad-timer.png') }}"
           class="w-full h-full object-cover">

      <div class="absolute inset-0 bg-[#0f4c5c]/85"></div>

      <div class="absolute inset-[18px] border border-white/70"></div>

      <div class="absolute inset-0 flex flex-col justify-center items-center text-white text-center px-6">

        <p class="text-[11px] tracking-[3px] uppercase mb-3">
          HOT DEAL FURNITURE
        </p>

        <h3 class="text-[26px] font-semibold mb-6">
          Deals Of The Week
        </h3>

        <!-- 🔥 LIVE TIMER -->
        <div class="flex gap-4 mb-6">

          <div class="bg-white/20 w-[65px] h-[65px] flex flex-col items-center justify-center">
            <p class="text-[18px] font-bold" x-text="days"></p>
            <span class="text-[10px]">DAYS</span>
          </div>

          <div class="bg-white/20 w-[65px] h-[65px] flex flex-col items-center justify-center">
            <p class="text-[18px] font-bold" x-text="hours"></p>
            <span class="text-[10px]">HRS</span>
          </div>

          <div class="bg-white/20 w-[65px] h-[65px] flex flex-col items-center justify-center">
            <p class="text-[18px] font-bold" x-text="minutes"></p>
            <span class="text-[10px]">MINS</span>
          </div>

          <div class="bg-white/20 w-[65px] h-[65px] flex flex-col items-center justify-center">
            <p class="text-[18px] font-bold" x-text="seconds"></p>
            <span class="text-[10px]">SECS</span>
          </div>

        </div>

        <button class="border border-white px-6 py-2 text-[12px] w-[150px] hover:bg-white hover:text-black transition">
          BUY NOW →
        </button>

      </div>

    </div>

  </div>

</section>