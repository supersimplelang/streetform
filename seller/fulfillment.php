<?php
// fulfillment.php — Order Fulfillment

$orders = [
    'to_ship' => [
        ['id'=>'#ORD-9841','customer'=>'Ana Villanueva','items'=>'Oversized Linen Tee × 2','total'=>'₱1,700','date'=>'Today, 9:12 AM'],
        ['id'=>'#ORD-9840','customer'=>'Kevin Lim',     'items'=>'Cargo Jogger Pants × 1', 'total'=>'₱1,200','date'=>'Today, 8:47 AM'],
        ['id'=>'#ORD-9839','customer'=>'Reina Cruz',    'items'=>'Ribbed Tank + Bucket Hat','total'=>'₱1,000','date'=>'Today, 7:30 AM'],
        ['id'=>'#ORD-9838','customer'=>'Dante Flores',  'items'=>'Crossbody Mini Bag × 1', 'total'=>'₱980',  'date'=>'Yesterday, 11:50 PM'],
    ],
    'shipped' => [
        ['id'=>'#ORD-9831','customer'=>'Mia Santos', 'items'=>'Wide Leg Trousers × 1',  'total'=>'₱1,350','date'=>'Mar 12','tracking'=>'J&T 4412889'],
        ['id'=>'#ORD-9828','customer'=>'Paolo Ramos','items'=>'Bucket Hat × 3',          'total'=>'₱1,350','date'=>'Mar 11','tracking'=>'LBC 778234'],
        ['id'=>'#ORD-9820','customer'=>'Clara Tan',  'items'=>'Oversized Linen Tee × 1','total'=>'₱850',  'date'=>'Mar 10','tracking'=>'Flash 99022'],
    ],
    'completed' => [
        ['id'=>'#ORD-9810','customer'=>'Gio Mendoza', 'items'=>'Cargo Jogger + Ribbed Tank','total'=>'₱1,750','date'=>'Mar 8','rating'=>5],
        ['id'=>'#ORD-9804','customer'=>'Tricia Yap',  'items'=>'Crossbody Mini Bag × 2',   'total'=>'₱1,960','date'=>'Mar 6','rating'=>4],
        ['id'=>'#ORD-9795','customer'=>'Sam Aguilar', 'items'=>'Oversized Linen Tee × 3',  'total'=>'₱2,550','date'=>'Mar 4','rating'=>5],
    ],
];

$tab = $_GET['t'] ?? 'to_ship';
if (!isset($orders[$tab])) $tab = 'to_ship';

$tabs = [
    'to_ship'   => ['label' => 'To Ship',   'count' => count($orders['to_ship'])],
    'shipped'   => ['label' => 'Shipped',   'count' => count($orders['shipped'])],
    'completed' => ['label' => 'Completed', 'count' => count($orders['completed'])],
];

include 'layout.php';
?>

<!-- Header -->
<div class="flex items-center justify-between mb-8">
  <div>
    <h1 class="text-2xl font-semibold tracking-tight">Fulfillment</h1>
    <p class="text-sm text-black/40 mono mt-0.5">
      <?= count($orders['to_ship']) ?> to ship ·
      <?= count($orders['shipped']) ?> in transit ·
      <?= count($orders['completed']) ?> done
    </p>
  </div>
</div>

<!-- Tabs -->
<div class="flex gap-0 border border-black/10 rounded-lg overflow-hidden w-fit mb-6">
  <?php foreach ($tabs as $key => $t): ?>
  <a href="index.php?page=fulfillment&t=<?= $key ?>"
     class="px-5 py-2 text-sm flex items-center gap-2 transition-all border-r border-black/10 last:border-0
            <?= $tab===$key ? 'bg-black text-white' : 'bg-white text-black/50 hover:text-black hover:bg-black/5' ?>">
    <?= $t['label'] ?>
    <span class="text-[10px] mono <?= $tab===$key ? 'bg-white/20' : 'bg-black/8' ?> rounded px-1.5 py-0.5">
      <?= $t['count'] ?>
    </span>
  </a>
  <?php endforeach; ?>
</div>

<!-- Orders List -->
<div class="flex flex-col gap-2">
  <?php foreach ($orders[$tab] as $o): ?>
  <div class="bg-white border border-black/10 rounded-lg px-5 py-4 flex items-center gap-4">

    <!-- Order ID -->
    <div class="w-24 shrink-0">
      <div class="text-xs mono text-black/50"><?= $o['id'] ?></div>
    </div>

    <!-- Customer + Items -->
    <div class="flex-1 min-w-0">
      <div class="text-sm font-medium"><?= $o['customer'] ?></div>
      <div class="text-xs text-black/40 mt-0.5"><?= $o['items'] ?></div>
      <?php if (isset($o['tracking'])): ?>
      <div class="text-xs mono text-black/40 mt-1">📍 <?= $o['tracking'] ?></div>
      <?php endif; ?>
      <?php if (isset($o['rating'])): ?>
      <div class="text-xs mt-1 text-black/50"><?= str_repeat('★',$o['rating']).str_repeat('☆',5-$o['rating']) ?></div>
      <?php endif; ?>
    </div>

    <!-- Date -->
    <div class="text-xs mono text-black/40 shrink-0 w-28 text-right">
      <?= $o['date'] ?>
    </div>

    <!-- Total -->
    <div class="text-sm font-medium mono shrink-0 w-20 text-right">
      <?= $o['total'] ?>
    </div>

    <!-- Action -->
    <div class="shrink-0 w-28 text-right">
      <?php if ($tab === 'to_ship'): ?>
        <button class="text-xs bg-black text-white rounded px-3 py-1.5 hover:bg-black/80 transition-all">Mark Shipped</button>
      <?php elseif ($tab === 'shipped'): ?>
        <button class="text-xs border border-black/15 rounded px-3 py-1.5 hover:border-black transition-all">Tracking</button>
      <?php else: ?>
        <button class="text-xs border border-black/15 rounded px-3 py-1.5 hover:border-black transition-all">Receipt</button>
      <?php endif; ?>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<?php include 'layout_end.php'; ?>  