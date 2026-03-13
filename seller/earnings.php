<?php
// earnings.php — Earnings & Payouts

$summary = [
    ['label' => 'Available for Withdrawal', 'value' => '₱54,200',  'highlight' => true],
    ['label' => 'Processing (3–5 days)',     'value' => '₱18,750',  'highlight' => false],
    ['label' => "This Month's Total",        'value' => '₱128,400', 'highlight' => false],
    ['label' => 'All-Time Earnings',         'value' => '₱981,200', 'highlight' => false],
];

$history = [
    ['date'=>'Mar 1, 2025', 'ref'=>'PAY-20250301', 'amount'=>'₱42,800','status'=>'Completed'],
    ['date'=>'Feb 15, 2025','ref'=>'PAY-20250215', 'amount'=>'₱38,500','status'=>'Completed'],
    ['date'=>'Feb 1, 2025', 'ref'=>'PAY-20250201', 'amount'=>'₱51,200','status'=>'Completed'],
    ['date'=>'Jan 15, 2025','ref'=>'PAY-20250115', 'amount'=>'₱29,700','status'=>'Completed'],
    ['date'=>'Jan 1, 2025', 'ref'=>'PAY-20250101', 'amount'=>'₱44,300','status'=>'Completed'],
];

// Monthly bar data
$monthly = [
    ['month'=>'Sep','amount'=>68000],
    ['month'=>'Oct','amount'=>82000],
    ['month'=>'Nov','amount'=>91000],
    ['month'=>'Dec','amount'=>115000],
    ['month'=>'Jan','amount'=>98000],
    ['month'=>'Feb','amount'=>109000],
    ['month'=>'Mar','amount'=>128400],
];
$max = max(array_column($monthly,'amount'));

$goal     = 150000;
$current  = 128400;
$pct      = round(($current / $goal) * 100, 1);

include 'layout.php';
?>

<!-- Header -->
<div class="flex items-center justify-between mb-8">
  <div>
    <h1 class="text-2xl font-semibold tracking-tight">Earnings</h1>
    <p class="text-sm text-black/40 mono mt-0.5">Payouts & revenue tracking</p>
  </div>
</div>

<!-- Summary Cards -->
<div class="grid grid-cols-4 gap-4 mb-6">
  <?php foreach ($summary as $s): ?>
  <div class="rounded-lg p-5 border <?= $s['highlight'] ? 'bg-black text-white border-black' : 'bg-white border-black/10' ?>">
    <div class="text-[10px] mono uppercase tracking-wider <?= $s['highlight'] ? 'text-white/60' : 'text-black/40' ?> mb-2">
      <?= $s['label'] ?>
    </div>
    <div class="text-2xl font-semibold tracking-tight">
      <?= $s['value'] ?>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<!-- Withdraw Button -->
<button class="w-full bg-black text-white rounded-lg py-3 text-sm font-medium hover:bg-black/80 transition-all mb-8">
  Withdraw ₱54,200 →
</button>

<!-- Monthly Chart + Goal -->
<div class="grid grid-cols-5 gap-4 mb-8">

  <!-- Monthly Bar Chart -->
  <div class="col-span-3 bg-white border border-black/10 rounded-lg p-6">
    <div class="flex items-center justify-between mb-5">
      <div class="text-sm font-medium">Monthly Revenue</div>
      <div class="text-xs mono text-black/40">Last 7 months</div>
    </div>
    <div class="flex items-end gap-3 h-32">
      <?php foreach ($monthly as $i => $m):
        $h = round(($m['amount']/$max)*100);
        $last = ($i === count($monthly)-1);
      ?>
      <div class="flex-1 flex flex-col items-center gap-1">
        <div class="text-[9px] mono text-black/30">
          <?= '₱'.number_format($m['amount']/1000,0).'k' ?>
        </div>
        <div class="w-full rounded-sm <?= $last ? 'bg-black' : 'bg-black/15' ?>"
             style="height:<?= $h ?>%"></div>
        <div class="text-[10px] mono text-black/40"><?= $m['month'] ?></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- Monthly Goal -->
  <div class="col-span-2 bg-white border border-black/10 rounded-lg p-6 flex flex-col justify-between">
    <div>
      <div class="text-sm font-medium mb-1">March Goal</div>
      <div class="text-xs text-black/40 mono mb-5">Target: ₱<?= number_format($goal) ?></div>

      <div class="text-3xl font-semibold tracking-tight mb-1">
        <?= $pct ?>%
      </div>
      <div class="text-xs mono text-black/40 mb-4">
        ₱<?= number_format($current) ?> of ₱<?= number_format($goal) ?>
      </div>

      <div class="h-2 bg-black/8 rounded-full overflow-hidden">
        <div class="h-full bg-black rounded-full" style="width:<?= $pct ?>%"></div>
      </div>
    </div>

    <div class="text-xs mono text-black/40 mt-4">
      ₱<?= number_format($goal - $current) ?> remaining
    </div>
  </div>
</div>

<!-- Payout History -->
<div class="text-sm font-medium mb-4">Payout History</div>
<div class="bg-white border border-black/10 rounded-lg overflow-hidden">
  <table class="w-full text-sm">
    <thead>
      <tr class="border-b border-black/10">
        <th class="text-left px-5 py-3 text-xs mono font-normal text-black/40 uppercase tracking-wider">Date</th>
        <th class="text-left px-5 py-3 text-xs mono font-normal text-black/40 uppercase tracking-wider">Reference</th>
        <th class="text-left px-5 py-3 text-xs mono font-normal text-black/40 uppercase tracking-wider">Amount</th>
        <th class="text-left px-5 py-3 text-xs mono font-normal text-black/40 uppercase tracking-wider">Status</th>
        <th class="px-5 py-3"></th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($history as $h): ?>
      <tr class="border-b border-black/5 hover:bg-black/[0.02] last:border-0 transition-all">
        <td class="px-5 py-4 text-black/60"><?= $h['date'] ?></td>
        <td class="px-5 py-4 mono text-xs text-black/40"><?= $h['ref'] ?></td>
        <td class="px-5 py-4 mono font-medium"><?= $h['amount'] ?></td>
        <td class="px-5 py-4">
          <span class="text-[10px] mono border border-black/15 rounded px-2 py-0.5"><?= $h['status'] ?></span>
        </td>
        <td class="px-5 py-4 text-right">
          <button class="text-xs text-black/40 hover:text-black border border-black/10 hover:border-black rounded px-2.5 py-1 transition-all">Receipt</button>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

</main>
</body>
</html>