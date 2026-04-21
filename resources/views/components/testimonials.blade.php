<section class="relative py-20">

    <!-- BACKGROUND IMAGE -->
    <div class="absolute inset-0">
        <img src="{{ asset('images/bg.jpg') }}"
             class="w-full h-full object-cover"
             alt="">
        <div class="absolute inset-0 bg-black/70"></div>
    </div>

    <!-- CONTENT -->
    <div class="relative max-w-[1100px] mx-auto text-center text-white">

        <!-- LABEL -->
        <span class="text-[11px] tracking-[3px] bg-white/20 px-3 py-1 uppercase">
            Testimonials
        </span>

        <!-- TITLE -->
        <h2 class="text-[34px] font-bold mt-4 mb-12">
            Client Feedback
        </h2>

        <!-- CARDS -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <!-- CARD 1 -->
            <div class="bg-white text-left p-6 relative shadow-lg group">

                <div class="text-[#f5a623] text-sm mb-2">★★★★★</div>

                <h4 class="font-semibold text-gray-900">Annette Black</h4>
                <p class="text-gray-500 text-sm mb-3">Dog Trainer</p>

                <p class="text-gray-600 text-sm leading-relaxed pr-10">
                    Lorem ipsum dolor sit amet consectetur the adipiscing elit vestibulum viverra eget felis interdum fusce odio lacus.
                </p>

                <!-- QUOTE ICON -->
                <img src="{{ asset('images/quote.png') }}"
                     class="absolute top-6 right-6 w-7 opacity-70 transition group-hover:scale-110"
                     alt="quote">

            </div>

            <!-- CARD 2 -->
            <div class="bg-white text-left p-6 relative shadow-lg group">

                <div class="text-[#f5a623] text-sm mb-2">★★★★★</div>

                <h4 class="font-semibold text-gray-900">Ralph Edwards</h4>
                <p class="text-gray-500 text-sm mb-3">UI/UX Designer</p>

                <p class="text-gray-600 text-sm leading-relaxed pr-10">
                    Lorem ipsum dolor sit amet consectetur the adipiscing elit vestibulum viverra eget felis interdum fusce odio lacus.
                </p>

                <img src="{{ asset('images/quote.png') }}"
                     class="absolute top-6 right-6 w-7 opacity-70 transition group-hover:scale-110"
                     alt="quote">

            </div>

            <!-- CARD 3 -->
            <div class="bg-white text-left p-6 relative shadow-lg group">

                <div class="text-[#f5a623] text-sm mb-2">★★★★★</div>

                <h4 class="font-semibold text-gray-900">Jerome Bell</h4>
                <p class="text-gray-500 text-sm mb-3">Web Designer</p>

                <p class="text-gray-600 text-sm leading-relaxed pr-10">
                    Lorem ipsum dolor sit amet consectetur the adipiscing elit vestibulum viverra eget felis interdum fusce odio lacus.
                </p>

                <img src="{{ asset('images/quote.png') }}"
                     class="absolute top-6 right-6 w-7 opacity-70 transition group-hover:scale-110"
                     alt="quote">

            </div>

        </div>

        <!-- ARROWS -->
        <div class="flex justify-center gap-4 mt-10">

            <button class="w-10 h-10 border border-[#b88a5a] text-[#b88a5a] rounded-full flex items-center justify-center hover:bg-[#b88a5a] hover:text-white transition">
                ←
            </button>

            <button class="w-10 h-10 border border-[#b88a5a] text-[#b88a5a] rounded-full flex items-center justify-center hover:bg-[#b88a5a] hover:text-white transition">
                →
            </button>

        </div>

    </div>

</section>