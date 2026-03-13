<?php
// 1. Kick out users who aren't logged in at all
if (!isset($_SESSION['user_data']['user_id'])) {
    header("Location: index.php?page=login");
    exit();
}

if ($_SESSION['user_data']['role'] === "Admin") {
    header("Location: ./login");
    exit(); 
}


if(isset($_GET['product_id'])){
    $product_id = $_GET['product_id'];

    $sql = 'SELECT 
                p.*, 
                pi.image_angle, 
                GROUP_CONCAT(DISTINCT pv.size ORDER BY pv.size SEPARATOR ", ") AS available_sizes
                FROM product p
                LEFT JOIN product_images pi 
                    ON p.product_id = pi.product_id
                LEFT JOIN product_variant_map pvm 
                    ON p.product_id = pvm.product_id
                LEFT JOIN product_variant pv 
                    ON pvm.product_variant_id = pv.product_variant_id
                GROUP BY p.product_id
                HAVING p.product_id = :id';

    $stmt = $conn->prepare($sql);
    $stmt->execute(['id' => $product_id]);

    $product = $stmt->fetch(PDO::FETCH_ASSOC);
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>Product Details</title>
</head>
<body>

<section class="p-8 space-y-10">

        <nav class="text-sm text-gray-500">
            <a href="index.php" class="hover:underline cursor-pointer">Home</a>
            <span>/</span>
            <a href="index.php?page=productList" class="hover:underline cursor-pointer">All Items</a>
            <span>/</span>
            <span class="text-sm"><?php echo $product ? htmlspecialchars($product['product_name'] ?? $product['name'] ?? 'Product') : 'Product'; ?></span>
        </nav>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
          <div class="flex gap-10">
            <div class="flex flex-col gap-5 flex-shrink-0 w-20">
                <button onclick="changeImage(this,'./assets/product-images/990252-Purple_5.webp')" id="thumb-btn" class="border-2 border-black aspect-[3/4] overflow-hidden transition-all">
                    <img src="./assets/product-images/990252-Purple_5.webp"  alt="thumbnail-1" class="w-full h-full object-cover pointer-events-none">
                </button>
                <button onclick="changeImage(this,'../assets/product-images/988961-Black_2.webp')" id="thumb-btn" class="border border-gray-300 aspect-[3/4] overflow-hidden transition-all">
                    <img src="../assets/988961-Black_2.webp"  alt="thumbnail-2" class="w-full h-full object-cover pointer-events-none">
                </button>
                <button onclick="changeImage(this,'../assets/990252-Purple_5.webp')" id="thumb-btn" class="border border-gray-300 aspect-[3/4] overflow-hidden transition-all">
                    <img src="../assets/990252-Purple_5.webp"  alt="thumbnail-3" class="w-full h-full object-cover pointer-events-none">
                </button>
                <button onclick="changeImage(this,'../assets/988961-Black_2.webp')" id="thumb-btn" class="border border-gray-300 aspect-[3/4] overflow-hidden transition-all">
                    <img src="../assets/988961-Black_2.webp"  alt="thumbnail-4" class="w-full h-full object-cover pointer-events-none">
                </button>
                
            </div>
              <div  class="border shadow-[2px_2px_0_rgba(0,0,0,0.8)] flex-1 max-w-xl overflow-hidden">
                <img src="./assets/product-images/988961-Black_2.webp" id="main-display" alt="main-display" class="w-full h-auto object-cover">
            </div>
          </div>

            <div class="space-y-5">
            <!-- Product name -->
                <div class="product-header">
                    <h1 class="text-3xl font-bold"><?php echo $product['name'];?></h1>
                </div>

                <!-- Price -->
                <div class="flex justify-between items-center border-b py-5 text-lg">
                   <div class="">
                     <span class="hidden">Regular price</span>
                    <span>₱<?php echo $product ? number_format($product['price'] ?? 0, 2) : '0.00'; ?></span>
                   </div>
                   <div class="favorite">
                    <img src="./assets/streetform-images/112621_Merchant-Required-Icon_before-selecting.png" class="size-5 mr-5">
                   </div>
                </div>

                <!-- Color & Sizes -->
               <div class="space-y-1">
                 <div>
                    <label class="block text-sm font-medium mb-5">COLOR</label>
                   <fieldset class="grid grid-cols-5 md:grid-cols-6 gap-5">
                    <legend class="hidden">Color</legend>
                        <div class="border shadow-[2px_2px_0_rgba(0,0,0,0.8)] py-2 bg-[#a0907f]">
                            <label for="variant" class="block text-center text-white">
                                <?php echo $product['color'];?>
                            </label>
                            <input type="radio" id="variant" class="hidden" value="<?php echo $product['color'];?>" >
                            </div>
                   </fieldset>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-3">SIZE(INT)</label>
                   <fieldset class="grid grid-cols-5 md:grid-cols-6 gap-5">
                    <legend class="hidden">Size</legend>
                    <?php

                    $sizes = explode(', ',$product['available_sizes']);
                    
                    foreach ($sizes as $size): ?>
                     <div class="border shadow-[2px_2px_0_rgba(0,0,0,0.8)] py-2 bg-white">
                            <label for="size" class="block text-center text-black">
                                <?php echo $size;?>
                            </label>
                            <input type="radio" id="size" class="hidden" value="S">
                            </div>

                    <?php endforeach?>
                   </fieldset>
                </div>
               </div>

                <!-- Quantity -->
                <div class="mt-5">
                    <label class="block text-sm font-medium mb-3">QUANTITY</label>
                    <div class="flex items-center border w-fit">
                        <button class="px-4 py-2">-</button>
                        <input type="number" value="1" class="w-12 text-center border-x" min="1">
                        <button class="px-4 py-2">+</button>
                    </div>
                </div>

                <!-- Add to Cart Button -->
                <div class="mt-8">
                    <button class="w-full bg-black text-white py-4 text-lg font-bold hover:bg-gray-800 transition">
                        ADD TO CART
                    </button>
                </div>

                <!-- Additional Info -->
                <div class="mt-8 space-y-3 text-sm text-gray-600">
                    <p>✓ Free shipping on orders over ₱2,500</p>
                    <p>✓ 30-day return policy</p>
                    <p>✓ Authentic products guaranteed</p>
                </div>
            </div>
        </div>
</section>

<script>
function changeImage(button, imageSrc) {
    document.getElementById('main-display').src = imageSrc;
    document.querySelectorAll('#thumb-btn').forEach(btn => {
        btn.classList.remove('border-black');
        btn.classList.add('border-gray-300');
    });
    button.classList.remove('border-gray-300');
    button.classList.add('border-black');
}
</script>

</body>
</html>