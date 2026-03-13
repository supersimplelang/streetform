<?php
// products.php — Product Management (CRUD UI)

$products = [
    ['id'=>1,'name'=>'Oversized Linen Tee','sku'=>'OLT-001','category'=>'Tops',       'price'=>850, 'stock'=>42,'status'=>'Active',       'sizes'=>['S','M','L','XL'],      'colors'=>['Ecru','Sage','Black']],
    ['id'=>2,'name'=>'Cargo Jogger Pants', 'sku'=>'CJP-002','category'=>'Bottoms',    'price'=>1200,'stock'=>18,'status'=>'Active',       'sizes'=>['S','M','L'],           'colors'=>['Khaki','Olive']],
    ['id'=>3,'name'=>'Ribbed Tank Top',    'sku'=>'RTT-003','category'=>'Tops',       'price'=>550, 'stock'=>5, 'status'=>'Low Stock',    'sizes'=>['XS','S','M','L'],      'colors'=>['White','Cream','Black']],
    ['id'=>4,'name'=>'Bucket Hat Classic', 'sku'=>'BHC-004','category'=>'Accessories','price'=>450, 'stock'=>0, 'status'=>'Out of Stock', 'sizes'=>['One Size'],            'colors'=>['Black','Tan','Navy']],
    ['id'=>5,'name'=>'Crossbody Mini Bag', 'sku'=>'CMB-005','category'=>'Bags',       'price'=>980, 'stock'=>29,'status'=>'Active',       'sizes'=>['One Size'],            'colors'=>['Brown','Black']],
    ['id'=>6,'name'=>'Wide Leg Trousers',  'sku'=>'WLT-006','category'=>'Bottoms',    'price'=>1350,'stock'=>3, 'status'=>'Low Stock',    'sizes'=>['S','M','L','XL'],      'colors'=>['Camel','Grey']],
];

$status_style = [
    'Active'       => 'bg-black text-white',
    'Low Stock'    => 'border border-black text-black',
    'Out of Stock' => 'border border-black/20 text-black/40',
];

include 'layout.php';
?>

<!-- Header -->
<div class="flex items-center justify-between mb-8">
  <div>
    <h1 class="text-2xl font-semibold tracking-tight">Products</h1>
    <p class="text-sm text-black/40 mono mt-0.5"><?= count($products) ?> listings</p>
  </div>
  <button onclick="document.getElementById('addModal').classList.remove('hidden')"
          class="bg-black text-white text-sm px-4 py-1.5 rounded hover:bg-black/80 transition-all">
    + Add Product
  </button>
</div>

<!-- Table -->
<div class="bg-white border border-black/10 rounded-lg overflow-hidden">
  <table class="w-full text-sm">
    <thead>
      <tr class="border-b border-black/10">
        <th class="text-left px-5 py-3 text-xs mono font-normal text-black/40 uppercase tracking-wider">Product</th>
        <th class="text-left px-4 py-3 text-xs mono font-normal text-black/40 uppercase tracking-wider">Category</th>
        <th class="text-left px-4 py-3 text-xs mono font-normal text-black/40 uppercase tracking-wider">Price</th>
        <th class="text-left px-4 py-3 text-xs mono font-normal text-black/40 uppercase tracking-wider">Stock</th>
        <th class="text-left px-4 py-3 text-xs mono font-normal text-black/40 uppercase tracking-wider">Sizes</th>
        <th class="text-left px-4 py-3 text-xs mono font-normal text-black/40 uppercase tracking-wider">Colors</th>
        <th class="text-left px-4 py-3 text-xs mono font-normal text-black/40 uppercase tracking-wider">Status</th>
        <th class="px-4 py-3"></th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($products as $p): ?>
      <tr class="border-b border-black/5 hover:bg-black/[0.02] transition-all last:border-0">
        <td class="px-5 py-4">
          <div class="font-medium"><?= $p['name'] ?></div>
          <div class="text-xs mono text-black/40 mt-0.5"><?= $p['sku'] ?></div>
        </td>
        <td class="px-4 py-4 text-black/60"><?= $p['category'] ?></td>
        <td class="px-4 py-4 mono">₱<?= number_format($p['price']) ?></td>
        <td class="px-4 py-4 mono <?= $p['stock']===0 ? 'text-black/30' : ($p['stock']<=5 ? 'text-black' : 'text-black/60') ?>">
          <?= $p['stock'] ?>
        </td>
        <td class="px-4 py-4">
          <div class="flex flex-wrap gap-1">
            <?php foreach($p['sizes'] as $s): ?>
            <span class="text-[10px] mono border border-black/15 rounded px-1.5 py-0.5"><?= $s ?></span>
            <?php endforeach; ?>
          </div>
        </td>
        <td class="px-4 py-4">
          <div class="text-xs text-black/50"><?= implode(', ', $p['colors']) ?></div>
        </td>
        <td class="px-4 py-4">
          <span class="text-[10px] mono px-2 py-0.5 rounded-sm <?= $status_style[$p['status']] ?>">
            <?= $p['status'] ?>
          </span>
        </td>
        <td class="px-4 py-4">
          <div class="flex gap-2">
            <button onclick="openEdit(<?= htmlspecialchars(json_encode($p)) ?>)"
                    class="text-xs text-black/40 hover:text-black border border-black/10 hover:border-black rounded px-2.5 py-1 transition-all">
              Edit
            </button>
            <button class="text-xs text-black/30 hover:text-black border border-black/10 hover:border-black rounded px-2.5 py-1 transition-all">
              Del
            </button>
          </div>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<!-- ADD MODAL -->
<div id="addModal" class="hidden fixed inset-0 bg-black/40 z-50 flex items-center justify-center">
  <div class="bg-white rounded-lg w-[480px] max-w-[95vw] p-8 shadow-xl">
    <h2 class="text-base font-semibold mb-6">Add New Product</h2>
    <div class="grid grid-cols-2 gap-3 mb-3">
      <div>
        <label class="block text-[10px] mono uppercase tracking-wider text-black/40 mb-1.5">Product Name</label>
        <input type="text" placeholder="e.g. Relaxed Fit Tee" class="w-full border border-black/15 rounded px-3 py-2 text-sm focus:outline-none focus:border-black transition-all">
      </div>
      <div>
        <label class="block text-[10px] mono uppercase tracking-wider text-black/40 mb-1.5">SKU</label>
        <input type="text" placeholder="e.g. RFT-007" class="w-full border border-black/15 rounded px-3 py-2 text-sm focus:outline-none focus:border-black transition-all">
      </div>
    </div>
    <div class="grid grid-cols-2 gap-3 mb-3">
      <div>
        <label class="block text-[10px] mono uppercase tracking-wider text-black/40 mb-1.5">Category</label>
        <select class="w-full border border-black/15 rounded px-3 py-2 text-sm focus:outline-none focus:border-black transition-all bg-white">
          <option>Tops</option><option>Bottoms</option><option>Accessories</option><option>Bags</option>
        </select>
      </div>
      <div>
        <label class="block text-[10px] mono uppercase tracking-wider text-black/40 mb-1.5">Price (₱)</label>
        <input type="number" placeholder="0" class="w-full border border-black/15 rounded px-3 py-2 text-sm focus:outline-none focus:border-black transition-all">
      </div>
    </div>
    <div class="grid grid-cols-2 gap-3 mb-3">
      <div>
        <label class="block text-[10px] mono uppercase tracking-wider text-black/40 mb-1.5">Sizes</label>
        <input type="text" placeholder="S, M, L, XL" class="w-full border border-black/15 rounded px-3 py-2 text-sm focus:outline-none focus:border-black transition-all">
      </div>
      <div>
        <label class="block text-[10px] mono uppercase tracking-wider text-black/40 mb-1.5">Colors</label>
        <input type="text" placeholder="Black, White" class="w-full border border-black/15 rounded px-3 py-2 text-sm focus:outline-none focus:border-black transition-all">
      </div>
    </div>
    <div class="mb-6">
      <label class="block text-[10px] mono uppercase tracking-wider text-black/40 mb-1.5">Initial Stock</label>
      <input type="number" placeholder="0" class="w-full border border-black/15 rounded px-3 py-2 text-sm focus:outline-none focus:border-black transition-all">
    </div>
    <div class="flex gap-2 justify-end">
      <button onclick="document.getElementById('addModal').classList.add('hidden')"
              class="text-sm px-4 py-1.5 border border-black/15 rounded hover:border-black transition-all">Cancel</button>
      <button class="text-sm px-4 py-1.5 bg-black text-white rounded hover:bg-black/80 transition-all">Save Product</button>
    </div>
  </div>
</div>

<!-- EDIT MODAL -->
<div id="editModal" class="hidden fixed inset-0 bg-black/40 z-50 flex items-center justify-center">
  <div class="bg-white rounded-lg w-[480px] max-w-[95vw] p-8 shadow-xl">
    <h2 class="text-base font-semibold mb-6">Edit Product</h2>
    <div class="grid grid-cols-2 gap-3 mb-3">
      <div>
        <label class="block text-[10px] mono uppercase tracking-wider text-black/40 mb-1.5">Product Name</label>
        <input id="eName" type="text" class="w-full border border-black/15 rounded px-3 py-2 text-sm focus:outline-none focus:border-black transition-all">
      </div>
      <div>
        <label class="block text-[10px] mono uppercase tracking-wider text-black/40 mb-1.5">Price (₱)</label>
        <input id="ePrice" type="text" class="w-full border border-black/15 rounded px-3 py-2 text-sm focus:outline-none focus:border-black transition-all">
      </div>
    </div>
    <div class="grid grid-cols-2 gap-3 mb-6">
      <div>
        <label class="block text-[10px] mono uppercase tracking-wider text-black/40 mb-1.5">Stock</label>
        <input id="eStock" type="number" class="w-full border border-black/15 rounded px-3 py-2 text-sm focus:outline-none focus:border-black transition-all">
      </div>
      <div>
        <label class="block text-[10px] mono uppercase tracking-wider text-black/40 mb-1.5">Status</label>
        <select id="eStatus" class="w-full border border-black/15 rounded px-3 py-2 text-sm focus:outline-none focus:border-black transition-all bg-white">
          <option>Active</option><option>Low Stock</option><option>Out of Stock</option>
        </select>
      </div>
    </div>
    <div class="flex gap-2 justify-end">
      <button onclick="document.getElementById('editModal').classList.add('hidden')"
              class="text-sm px-4 py-1.5 border border-black/15 rounded hover:border-black transition-all">Cancel</button>
      <button class="text-sm px-4 py-1.5 bg-black text-white rounded hover:bg-black/80 transition-all">Update Product</button>
    </div>
  </div>
</div>

<script>
function openEdit(p) {
  document.getElementById('eName').value  = p.name;
  document.getElementById('ePrice').value = p.price;
  document.getElementById('eStock').value = p.stock;
  document.getElementById('eStatus').value = p.status;
  document.getElementById('editModal').classList.remove('hidden');
}
document.querySelectorAll('.fixed').forEach(el => {
  el.addEventListener('click', e => { if(e.target === el) el.classList.add('hidden'); });
});
</script>

<?php include 'layout_end.php'; ?>