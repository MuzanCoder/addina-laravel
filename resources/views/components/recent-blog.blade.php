<section class="bg-[#f5f1eb] py-20">

    <div class="max-w-[1000px] mx-auto">

        <!-- HEADER -->
        <div class="text-center mb-12">
            <span class="text-[11px] tracking-[3px] bg-[#e9dfd4] text-[#b88a5a] px-3 py-1 uppercase">
                READ BLOG
            </span>

            <h2 class="text-[32px] font-bold text-[#111] mt-4">
                Recent Blog
            </h2>
        </div>

        <!-- BLOG GRID -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

            <!-- BLOG CARD 1 -->
            <div class="bg-white flex items-center justify-between p-6 group">

                <!-- LEFT CONTENT -->
                <div class="max-w-[55%]">

                    <span class="text-[11px] bg-[#f3eee7] text-[#b88a5a] px-2 py-[3px] rounded-full">
                        Chair Design
                    </span>

                    <p class="text-[12px] text-gray-500 mt-2">
                        By Alex Manio &nbsp; 07 jan, 2024
                    </p>

                    <h3 class="text-[16px] font-semibold text-[#111] mt-3 leading-snug">
                        Arrangement That's <br> Nearly Perfect.
                    </h3>

                    <!-- BUTTON -->
                    <div class="mt-5">
                        <button class="w-10 h-10 bg-[#f3eee7] rounded-full flex items-center justify-center group-hover:bg-[#b88a5a] transition">
                            <span class="text-[#b88a5a] group-hover:text-white">→</span>
                        </button>
                    </div>

                </div>

                <!-- IMAGE -->
                <div class="w-[40%]">
                    <img src="{{ asset('images/blog-image1.jpg') }}"
                         class="w-full h-[160px] object-cover">
                </div>

            </div>


            <!-- BLOG CARD 2 -->
            <div class="bg-white flex items-center justify-between p-6 group">

                <div class="max-w-[55%]">

                    <span class="text-[11px] bg-[#f3eee7] text-[#b88a5a] px-2 py-[3px] rounded-full">
                        Sofa Design
                    </span>

                    <p class="text-[12px] text-gray-500 mt-2">
                        By Alex Manio &nbsp; 07 jan, 2024
                    </p>

                    <h3 class="text-[16px] font-semibold text-[#111] mt-3 leading-snug">
                        Eworkstation <br> Arrangement That's
                    </h3>

                    <div class="mt-5">
                        <button class="w-10 h-10 bg-[#f3eee7] rounded-full flex items-center justify-center group-hover:bg-[#b88a5a] transition">
                            <span class="text-[#b88a5a] group-hover:text-white">→</span>
                        </button>
                    </div>

                </div>

                <div class="w-[40%]">
                    <img src="{{ asset('images/blog-image2.jpg') }}"
                         class="w-full h-[160px] object-cover">
                </div>

            </div>

        </div>

    </div>

</section>