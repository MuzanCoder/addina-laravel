<section 
    class="bg-white py-20"
    x-data="{
        current: 0,
        perView: 4,
        products: [
            { name: 'Modern Chair', price: 'USD 180.00', img: '{{ asset('images/product1.png') }}', sale: false },
            { name: 'Alexander Roll Arm Sofa', price: 'USD 150.00', img: '{{ asset('images/product5.png') }}', sale: true },
            { name: 'Brasslegged Armchair', price: 'USD 150.00', img: '{{ asset('images/product2.png') }}', sale: false },
            { name: 'Leather Chair', price: 'USD 200.00', img: '{{ asset('images/product3.png') }}', sale: true },
            { name: 'Chair Pillow', price: 'USD 49.00', img: '{{ asset('images/product4.png') }}', sale: false }
        ],

        next() {
            this.current = (this.current + 1) % this.products.length
        },

        prev() {
            this.current = (this.current - 1 + this.products.length) % this.products.length
        },

        visibleProducts() {
            let result = []
            for (let i = 0; i < this.perView; i++) {
                result.push(this.products[(this.current + i) % this.products.length])
            }
            return result
        }
    }"
>

    <!-- HEADER -->
    <div class="text-center mb-16">
        <span class="text-xs bg-[#f3eee7] text-[#b88a5a] px-3 py-1 rounded uppercase tracking-wide">
            Top Sale
        </span>
        <h2 class="text-4xl font-bold mt-4 text-gray-900">
            Featured Product
        </h2>
    </div>

    <!-- CONTAINER -->
    <div class="relative max-w-[1100px] mx-auto">

        <!-- LEFT BTN -->
        <button 
            @click="prev"
            class="absolute -left-6 top-[35%] w-11 h-11 bg-white border rounded-full shadow flex items-center justify-center hover:scale-110 transition"
        >
            ‹
        </button>

        <!-- RIGHT BTN -->
        <button 
            @click="next"
            class="absolute -right-6 top-[35%] w-11 h-11 bg-white border rounded-full shadow flex items-center justify-center hover:scale-110 transition"
        >
            ›
        </button>

        <!-- GRID -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8">

            <template x-for="(product, index) in visibleProducts()" :key="index">
                <div class="text-center">

                    <!-- CARD -->
                    <div class="bg-[#ebe6dc] h-[260px] flex items-center justify-center 
                                relative group rounded-sm overflow-hidden">

                        <!-- SALE BADGE -->
                        <template x-if="product.sale">
                            <span class="absolute top-3 left-3 bg-[#b88a5a] text-white text-xs px-2 py-1 rounded">
                                10% Off
                            </span>
                        </template>

                        <!-- IMAGE -->
                        <img 
                            :src="product.img"
                            class="w-[150px] object-contain transition duration-300 group-hover:scale-105"
                        >

                        <!-- HOVER BUTTONS -->
                        <div 
                            class="absolute bottom-5 left-1/2 -translate-x-1/2 
                                   flex gap-3 opacity-0 group-hover:opacity-100 
                                   translate-y-4 group-hover:translate-y-0 
                                   transition-all duration-300"
                        >

                            <!-- ADD TO CART -->
                            <div class="relative group/btn">
                                <button class="w-10 h-10 bg-[#b88a5a] text-white rounded-full 
                                               flex items-center justify-center text-sm
                                               hover:bg-black transition">
                                    🛒
                                </button>
                                <span class="absolute bottom-12 left-1/2 -translate-x-1/2 
                                             bg-black text-white text-[10px] px-2 py-1 rounded 
                                             opacity-0 group-hover/btn:opacity-100 transition whitespace-nowrap">
                                    Add to Cart
                                </span>
                            </div>

                            <!-- QUICK VIEW -->
                            <div class="relative group/btn">
                                <button class="w-10 h-10 bg-[#b88a5a] text-white rounded-full 
                                               flex items-center justify-center text-sm
                                               hover:bg-black transition">
                                    👁
                                </button>
                                <span class="absolute bottom-12 left-1/2 -translate-x-1/2 
                                             bg-black text-white text-[10px] px-2 py-1 rounded 
                                             opacity-0 group-hover/btn:opacity-100 transition whitespace-nowrap">
                                    Quick View
                                </span>
                            </div>

                            <!-- WISHLIST -->
                            <div class="relative group/btn">
                                <button class="w-10 h-10 bg-[#b88a5a] text-white rounded-full 
                                               flex items-center justify-center text-sm
                                               hover:bg-black transition">
                                    ❤️
                                </button>
                                <span class="absolute bottom-12 left-1/2 -translate-x-1/2 
                                             bg-black text-white text-[10px] px-2 py-1 rounded 
                                             opacity-0 group-hover/btn:opacity-100 transition whitespace-nowrap">
                                    Add to Wishlist
                                </span>
                            </div>

                        </div>

                    </div>

                    <!-- TEXT -->
                    <h3 class="mt-4 text-sm font-semibold text-gray-800" x-text="product.name"></h3>

                    <div class="text-[#f5a623] text-sm mt-1">★★★★★</div>

                    <p class="text-[#b88a5a] text-sm mt-1" x-text="product.price"></p>

                </div>
            </template>

        </div>

    </div>

</section>