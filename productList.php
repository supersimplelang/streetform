<?php

$sql = "SELECT p.*, 
        pi.image_angle,
        c.category_name
        FROM product p
        LEFT JOIN product_images pi ON p.product_id = pi.product_id
        LEFT JOIN category c ON p.category_id = c.category_id
        GROUP BY p.product_id";

$stmt = $conn->prepare($sql);

$stmt->execute();

$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>Document</title>
</head>
<body>
       <section class="min-h-screen p-8 max-w-7xl mx-auto space-y-8">
        <div class="flex justify-between items-center">
            <button class="px-5 py-2 border border-gray-300 rounded">
               <i class="fa fa-sliders text-gray-500"></i> 
               <span class="text-sm">Filters</span>
            </button>
            <select name="" id="" class="px-8 py-2 border border-gray-300 rounded">
                <option value="">Date, new to old</option>
            </select>
        </div>
        <nav class="text-sm text-gray-500">
            <a href="index.php" class="hover:underline cursor-pointer">Home</a>
            <span>/</span>
            <span class="text-sm">All Items</span>
        </nav>
        <div class="top-products mb-10 my-10 text-center">
            <h1 class="text-3xl font-medium">All Products</h1>
            <p class="text-gray-500">Here some examples of our top products</p>
        </div>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-5">


    <?php
    foreach ($products AS $product):?>
         <a href="index.php?page=product_details&product_id=<?php echo $product['product_id'];?>">
            <div class="border shadow-[2px_2px_0_rgba(0,0,0,0.80)]">
                <img src="./assets/product-images/990252-Purple_5.webp" alt="">
            </div>
            <div class="text-center">
                    <h1 class="product-title font-sans"><?php echo $product['name'];?></h1>
                    <div class="product-price">
                        <span>₱<?php echo $product['price'];?></span>
                    </div>
                </div>
         </a>
        <?php endforeach;?> 
    </div>
   </section>
    
</body>
</html>