<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net"></script>
    <title>OXGN | My Wishlist</title>
    <style>
        @import url('https://fonts.googleapis.com');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-white text-black">



    <!-- Page Title -->
    <header class="py-12 text-center bg-gray-50">
        <h2 class="text-3xl font-black uppercase tracking-tighter">My Wishlist</h2>
        <p class="text-xs text-gray-500 mt-2 uppercase tracking-widest">Items you've saved for later</p>
    </header>

    <!-- Product Grid -->
    <main class="max-w-7xl mx-auto p-6 md:p-12">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-x-4 gap-y-10">
            
            <!-- OXGN Product Card 1 -->
            <div class="group relative">
                <div class="aspect-[3/4] bg-gray-100 overflow-hidden relative">
                    <div class="absolute top-3 right-3 z-10">
                        <button class="bg-white p-2 rounded-full shadow-sm">
                            <svg xmlns="http://www.w3.org" viewBox="0 0 24 24" fill="currentColor" class="w-4 h-4 text-black">
                                <path d="m11.645 20.91-.007-.003-.003-.001a14.691 14.691 0 0 1-2.428-1.503C7.545 18.239 5 16.039 5 12.288c0-2.812 2.115-4.864 4.708-4.864 1.528 0 2.813.784 3.528 1.956.715-1.172 2.0-1.956 3.528-1.956 2.593 0 4.708 2.052 4.708 4.864 0 3.75-2.545 5.951-4.207 7.118a14.697 14.697 0 0 1-2.428 1.503l-.003.001-.007.003-.01.005-.01-.005Z" />
                            </svg>
                        </button>
                    </div>
                    <img src="https://via.placeholder.com" class="object-cover w-full h-full grayscale group-hover:grayscale-0 transition-all duration-500">
                </div>
                <div class="mt-4 text-center">
                    <h3 class="text-xs font-bold uppercase tracking-wide">Graphic Oversized T-Shirt</h3>
                    <p class="text-sm font-black mt-1">₱699.00</p>
                    <button class="mt-3 text-[10px] uppercase font-black border-b-2 border-black pb-1 hover:text-gray-500 hover:border-gray-500 transition-colors">Add to Cart</button>
                </div>
            </div>

            <!-- OXGN Product Card 2 -->
            <div class="group relative">
                <div class="aspect-[3/4] bg-gray-100 overflow-hidden relative">
                    <div class="absolute top-3 right-3 z-10">
                        <button class="bg-white p-2 rounded-full shadow-sm">
                            <svg xmlns="http://www.w3.org" viewBox="0 0 24 24" fill="currentColor" class="w-4 h-4 text-black">
                                <path d="m11.645 20.91-.007-.003-.003-.001a14.691 14.691 0 0 1-2.428-1.503C7.545 18.239 5 16.039 5 12.288c0-2.812 2.115-4.864 4.708-4.864 1.528 0 2.813.784 3.528 1.956.715-1.172 2.0-1.956 3.528-1.956 2.593 0 4.708 2.052 4.708 4.864 0 3.75-2.545 5.951-4.207 7.118a14.697 14.697 0 0 1-2.428 1.503l-.003.001-.007.003-.01.005-.01-.005Z" />
                            </svg>
                        </button>
                    </div>
                    <img src="https://via.placeholder.com" class="object-cover w-full h-full grayscale group-hover:grayscale-0 transition-all duration-500">
                </div>
                <div class="mt-4 text-center">
                    <h3 class="text-xs font-bold uppercase tracking-wide">Straight Cargo Jeans</h3>
                    <p class="text-sm font-black mt-1">₱1,499.00</p>
                    <button class="mt-3 text-[10px] uppercase font-black border-b-2 border-black pb-1 hover:text-gray-500 hover:border-gray-500 transition-colors">Add to Cart</button>
                </div>
            </div>

        </div>
    </main>

    <!-- Side Drawer -->
    <dialog id="wishlist-drawer" class="fixed inset-y-0 right-0 h-full w-full max-w-md bg-white shadow-2xl backdrop:bg-black/80 border-none m-0 p-0">
        <div class="flex flex-col h-full p-8">
            <div class="flex justify-between items-center mb-12">
                <h2 class="text-xl font-black uppercase italic tracking-tighter">My List</h2>
                <button command="close" commandfor="wishlist-drawer" class="text-xs font-bold uppercase tracking-widest">Close</button>
            </div>
            
            <div class="flex-1 space-y-8">
                <!-- Mini Item -->
                <div class="flex gap-4">
                    <div class="w-20 h-24 bg-gray-100 shrink-0"></div>
                    <div class="flex flex-col justify-center">
                        <p class="text-[10px] font-bold uppercase tracking-widest text-gray-400">Tops</p>
                        <p class="font-black uppercase text-sm">Graphic Hoodie</p>
                        <p class="font-bold text-sm mt-1">₱1,899.00</p>
                    </div>
                </div>
            </div>

            <button class="w-full bg-black text-white py-4 uppercase font-black tracking-[0.2em] text-xs hover:bg-gray-800 transition-colors">
                View Full Wishlist
            </button>
        </div>
    </dialog>

</body>
</html>
