<section 
    class="relative bg-[#f5f1eb] py-20 overflow-hidden"
    x-data="{
        current: 0,
        images: [
            '{{ asset('images/chair1.png') }}',
            '{{ asset('images/chair2.png') }}',
            '{{ asset('images/chair3.png') }}'
        ],
        start() {
            setInterval(() => {
                this.current = (this.current + 1) % this.images.length
            }, 3000)
        }
    }"
    x-init="start()"
>

    <!-- BACKGROUND -->
    <img 
        src="{{ asset('images/bg.png') }}"
        class="absolute inset-0 w-full h-full object-cover opacity-40 pointer-events-none -z-10"
    >

    <div class="relative max-w-[1400px] mx-auto px-6 md:px-10 grid grid-cols-1 lg:grid-cols-2 items-center gap-10">

        <!-- LEFT CONTENT -->
        <div>

            <span class="bg-[#e9dfd3] text-[#b88a5a] text-xs px-3 py-1 uppercase tracking-wide rounded">
                New Arrival...
            </span>

            <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-gray-900 leading-tight mt-4">
                Elevate <br> Your Home <br> Aesthetics
            </h1>

            <p class="text-gray-500 mt-5 max-w-md">
                A furniture e-commerce company operates in the digital space,
                offering a wide range of furniture products for sale through an online platform.
            </p>

            <div class="flex items-center gap-4 mt-6">
                <button class="bg-[#b88a5a] text-white px-6 py-3 text-sm font-medium hover:opacity-90 transition">
                    BUY NOW →
                </button>

                <button class="border border-[#b88a5a] text-[#b88a5a] px-6 py-3 text-sm font-medium hover:bg-[#b88a5a] hover:text-white transition">
                    VIEW DETAILS →
                </button>
            </div>

        </div>

        <!-- RIGHT SLIDER -->
        <div class="relative flex justify-center items-center">

            <!-- CIRCLE -->
            <div class="absolute w-[260px] h-[260px] md:w-[340px] md:h-[340px] lg:w-[420px] lg:h-[420px] bg-[#d9c2a6] rounded-full"></div>

            <!-- IMAGES -->
            <template x-for="(img, index) in images" :key="index">
                <img 
                    x-show="current === index"
                    x-transition:enter="transition ease-out duration-700"
                    x-transition:enter-start="opacity-0 scale-90"
                    x-transition:enter-end="opacity-100 scale-100"
                    x-transition:leave="transition ease-in duration-400"
                    x-transition:leave-end="opacity-0 scale-95"
                    :src="img"
                    class="absolute z-10 w-[260px] md:w-[340px] lg:w-[420px] object-contain drop-shadow-xl"
                >
            </template>

        </div>

    </div>a

</section>