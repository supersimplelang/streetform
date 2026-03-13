<?php
// analytics.php — Seller Analytics

$stats = [
    ['label' => "Today's Sales",  'value' => '₱12,480', 'delta' => '+18%',  'up' => true],
    ['label' => 'Total Orders',   'value' => '348',      'delta' => '+9%',   'up' => true],
    ['label' => 'Pending Payout', 'value' => '₱54,200', 'delta' => null,    'up' => null],
    ['label' => 'Low Stock',      'value' => '5 items',  'delta' => 'Alert', 'up' => false],
];

$daily_sales = [
    ['day'=>'Mon','amount'=>8200],
    ['day'=>'Tue','amount'=>11400],
    ['day'=>'Wed','amount'=>9700],
    ['day'=>'Thu','amount'=>15300],
    ['day'=>'Fri','amount'=>13800],
    ['day'=>'Sat','amount'=>18600],
    ['day'=>'Sun','amount'=>12480],
];
$max = max(array_column($daily_sales,'amount'));

$best = [
    ['name'=>'Oversized Linen Tee','units'=>142,'pct'=>92],
    ['name'=>'Cargo Jogger Pants', 'units'=>98, 'pct'=>63],
    ['name'=>'Ribbed Tank (White)','units'=>87, 'pct'=>56],
    ['name'=>'Bucket Hat Classic', 'units'=>71, 'pct'=>46],
    ['name'=>'Crossbody Mini Bag', 'units'=>54, 'pct'=>35],
];

$low_stock = [
    ['name'=>'Ribbed Tank Top',  'sku'=>'RTT-003','stock'=>5],
    ['name'=>'Wide Leg Trousers','sku'=>'WLT-006','stock'=>3],
    ['name'=>'Bucket Hat Classic','sku'=>'BHC-004','stock'=>0],
];

include 'layout.php';
?>

<!-- Page Header -->
<div class="flex items-end justify-between mb-8">
  <div>
    <h1 class="text-2xl font-semibold tracking-tight">Analytics</h1>
    <p class="text-sm text-black/40 mono mt-0.5"><?= date('F j, Y') ?></p>
  </div>
  <div class="flex gap-2">
    <button class="border border-black/15 text-sm px-4 py-1.5 rounded hover:bg-black hover:text-white transition-all">This Week</button>
    <button class="bg-black text-white text-sm px-4 py-1.5 rounded hover:bg-black/80 transition-all">Export</button>
  </div>
</div>

<!-- Stat Cards -->
<div class="grid grid-cols-4 gap-4 mb-8">
  <?php foreach ($stats as $s): ?>
  <div class="bg-white border border-black/10 rounded-lg p-5">
    <div class="text-xs mono uppercase tracking-wider text-black/40 mb-2"><?= $s['label'] ?></div>
    <div class="text-2xl font-semibold tracking-tight"><?= $s['value'] ?></div>
    <?php if ($s['delta']): ?>
    <div class="text-xs mono mt-1 <?= $s['up']===true ? 'text-black' : ($s['up']===false ? 'text-black/40' : '') ?>">
      <?= $s['up']===true ? '↑ ' : ($s['up']===false ? '⚠ ' : '') ?><?= $s['delta'] ?>
    </div>
    <?php endif; ?>
  </div>
  <?php endforeach; ?>
</div>

<!-- Charts Row -->
<div class="grid grid-cols-5 gap-4 mb-8">

  <!-- Bar Chart -->
  <div class="col-span-3 bg-white border border-black/10 rounded-lg p-6">
    <div class="flex items-center justify-between mb-5">
      <div class="text-sm font-medium">Daily Sales</div>
      <div class="text-xs mono text-black/40">This Week · ₱</div>
    </div>
    <div class="flex items-end gap-2 h-36">
      <?php foreach ($daily_sales as $i => $d):
        $h = round(($d['amount'] / $max) * 100);
        $today = ($i === count($daily_sales)-1);
      ?>
      <div class="flex-1 flex flex-col items-center gap-1">
        <div class="text-[10px] mono text-black/40">
          <?= number_format($d['amount']/1000,1) ?>k
        </div>
        <div class="w-full rounded-sm <?= $today ? 'bg-black' : 'bg-black/15' ?> transition-all"
             style="height:<?= $h ?>%"></div>
        <div class="text-[10px] mono text-black/40"><?= $d['day'] ?></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- Best Items -->
  <div class="col-span-2 bg-white border border-black/10 rounded-lg p-6">
    <div class="text-sm font-medium mb-5">Best Performers</div>
    <div class="flex flex-col gap-3.5">
      <?php foreach ($best as $i => $item): ?>
      <div class="flex items-center gap-3">
        <div class="text-xs mono text-black/30 w-4 text-right"><?= $i+1 ?></div>
        <div class="flex-1 min-w-0">
          <div class="text-xs font-medium truncate mb-1"><?= $item['name'] ?></div>
          <div class="h-1 bg-black/8 rounded-full overflow-hidden">
            <div class="h-full bg-black rounded-full" style="width:<?= $item['pct'] ?>%"></div>
          </div>
        </div>
        <div class="text-[10px] mono text-black/40 whitespace-nowrap"><?= $item['units'] ?></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<!-- Low Stock Alerts -->
<div class="mb-2">
  <div class="text-sm font-medium mb-4">Low Stock Alerts</div>
  <div class="grid grid-cols-3 gap-3">
    <?php foreach ($low_stock as $item): ?>
    <div class="bg-white border border-black/10 rounded-lg p-4 flex items-center justify-between">
      <div>
        <div class="text-sm font-medium"><?= $item['name'] ?></div>
        <div class="text-xs mono text-black/40 mt-0.5"><?= $item['sku'] ?></div>
      </div>
      <div class="flex items-center gap-2">
        <span class="text-xs mono px-2 py-0.5 border rounded <?= $item['stock']===0 ? 'border-black/20 text-black/40' : 'border-black text-black' ?>">
          <?= $item['stock']===0 ? 'Out' : $item['stock'].' left' ?>
        </span>
        <a href="index.php?page=products" class="text-xs text-black/40 hover:text-black transition-all">→</a>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</div>

</main>
</body>
</html>