<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net"></script>
    <title>SHOPPING BAG | OXGN</title>
    <style>
        @import url('https://fonts.googleapis.com');
        body { font-family: 'Inter', sans-serif; letter-spacing: -0.02em; }
        .oxgn-bold { font-weight: 900; text-transform: uppercase; font-style: italic; }
    </style>
</head>
<body class="bg-white text-black">

    <main class="max-w-7xl mx-auto px-6 py-12 lg:py-20">
        <div class="flex flex-col lg:flex-row gap-16">
            
            <!-- Left Side: Bag Items List -->
            <div class="flex-1">
                <h1 class="text-5xl oxgn-bold tracking-tighter mb-12">Your Bag</h1>
                
                <div class="divide-y divide-gray-200 border-t border-gray-200">
                    <!-- Product Item 1 -->
                    <div class="py-10 flex gap-6 md:gap-10">
                        <div class="w-32 md:w-48 aspect-[3/4] bg-gray-100 shrink-0">
                            <img src="https://images.unsplash.com" alt="OXGN Tee" class="w-full h-full object-cover grayscale hover:grayscale-0 transition-all duration-500">
                        </div>
                        
                        <div class="flex flex-col flex-1 justify-between">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h2 class="text-xl font-black uppercase leading-none mb-2">OXGN Graphic Relaxed Tee</h2>
                                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">SKU: 1029384-BLK | BLACK</p>
                                </div>
                                <span class="text-xl font-black">₱899.00</span>
                            </div>

                            <div class="flex items-center gap-12 mt-6">
                                <div>
                                    <label class="text-[10px] font-black uppercase text-gray-400 block mb-2">Size</label>
                                    <select class="border-2 border-black text-xs font-black px-4 py-2 uppercase bg-white focus:outline-none">
                                        <option>Medium</option>
                                        <option>Large</option>
                                        <option>Extra Large</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="text-[10px] font-black uppercase text-gray-400 block mb-2">Qty</label>
                                    <div class="flex items-center border-2 border-black font-black">
                                        <button class="px-3 py-2 hover:bg-gray-100">-</button>
                                        <span class="px-4 text-xs">1</span>
                                        <button class="px-3 py-2 hover:bg-gray-100">+</button>
                                    </div>
                                </div>
                            </div>

                            <div class="flex gap-6 mt-8">
                                <button class="text-[11px] font-black uppercase underline decoration-2 underline-offset-4 hover:text-gray-400">Save For Later</button>
                                <button class="text-[11px] font-black uppercase text-red-600 underline decoration-2 underline-offset-4">Remove</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side: Sticky Summary Sidebar -->
            <div class="lg:w-[400px]">
                <div class="bg-black text-white p-8 md:p-10 sticky top-32">
                    <h2 class="text-2xl oxgn-bold tracking-tight mb-8">Summary</h2>
                    
                    <div class="space-y-4 border-b border-zinc-800 pb-8 mb-8">
                        <div class="flex justify-between text-sm font-bold uppercase tracking-widest">
                            <span class="text-zinc-400">Subtotal</span>
                            <span>₱899.00</span>
                        </div>
                        <div class="flex justify-between text-sm font-bold uppercase tracking-widest">
                            <span class="text-zinc-400">Shipping</span>
                            <span class="text-green-400">FREE</span>
                        </div>
                    </div>

                    <div class="flex justify-between items-baseline mb-10">
                        <span class="text-xs font-black uppercase text-zinc-400">Grand Total</span>
                        <span class="text-3xl font-black tracking-tighter">₱899.00</span>
                    </div>

                    <button class="w-full bg-white text-black py-5 text-sm font-black uppercase tracking-[0.3em] hover:bg-zinc-200 transition-all active:scale-[0.98]">
                        Checkout Now
                    </button>
                    
                    <div class="mt-8 flex flex-col gap-4">
                        <div class="flex items-center gap-3 text-[10px] font-bold text-zinc-400 uppercase">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/><path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h.01a1 1 0 100-2H10zm3 0a1 1 0 000 2h.01a1 1 0 100-2H13zM7 13a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h.01a1 1 0 100-2H10zm3 0a1 1 0 000 2h.01a1 1 0 100-2H13z" clip-rule="evenodd"/></svg>
                            Cash on Delivery Available
                        </div>
                        <div class="flex items-center gap-3 text-[10px] font-bold text-zinc-400 uppercase">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M4 4a2 2 0 00-2 2v1h16V6a2 2 0 00-2-2H4z"/><path fill-rule="evenodd" d="M18 9H2v5a2 2 0 002 2h12a2 2 0 002-2V9zM4 13a1 1 0 011-1h1a1 1 0 110 2H5a1 1 0 01-1-1zm5-1a1 1 0 100 2h1a1 1 0 100-2H9z" clip-rule="evenodd"/></svg>
                            Secure Payments
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
    </main>

   

</body>
</html>
