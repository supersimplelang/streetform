<?php
// layout.php — shared sidebar + shell
// Usage: include 'layout.php'; at top, then $content is already echoed via ob_start pattern
// OR just include this file before page content.

$current_page = isset($_GET['page']) ? $_GET['page'] : 'analytics';

$nav = [
    ['file' => 'analytics',   'label' => 'Analytics',    'icon' => 'chart-bar'],
    ['file' => 'products',    'label' => 'Products',      'icon' => 'cube'],
    ['file' => 'fulfillment', 'label' => 'Fulfillment',   'icon' => 'truck'],
    ['file' => 'earnings',    'label' => 'Earnings',      'icon' => 'banknotes'],
];

$icons = [
    'chart-bar' => '<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13h4v7H3zm7-6h4v13h-4zm7-4h4v17h-4z"/></svg>',
    'cube'      => '<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0v10l-8 4m0-14L4 17m8 4V10"/></svg>',
    'truck'     => '<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zm11 0a2 2 0 11-4 0 2 2 0 014 0zM1 3h13v13H1zm13 4h4l3 3v4h-7V7z"/></svg>',
    'banknotes' => '<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2 7h20v14H2zm4 7h.01M18 14h.01M12 14a2 2 0 100-4 2 2 0 000 4z"/></svg>',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title><?= ucfirst($current_page) ?> — Urban Thread Co.</title>
<script src="https://cdn.tailwindcss.com"></script>
<script>
tailwind.config = {
  theme: {
    extend: {
      fontFamily: {
        sans: ['"DM Sans"', 'sans-serif'],
        mono: ['"DM Mono"', 'monospace'],
      }
    }
  }
}
</script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=DM+Mono:wght@300;400;500&display=swap" rel="stylesheet">
<style>
  body { font-family: 'DM Sans', sans-serif; }
  .mono { font-family: 'DM Mono', monospace; }
</style>
</head>
<body class="bg-white text-black min-h-screen flex font-sans">

<!-- SIDEBAR -->
<aside class="w-52 min-h-screen border-r border-black/10 flex flex-col sticky top-0 h-screen bg-white">
  <!-- Brand -->
  <div class="px-5 py-6 border-b border-black/10">
    <div class="w-8 h-8 bg-black rounded-full flex items-center justify-center text-white text-xs font-semibold mono mb-3">MR</div>
    <div class="text-sm font-semibold leading-tight">Urban Thread Co.</div>
    <div class="text-xs text-black/40 mono mt-0.5">Marcus Reyes</div>
  </div>

  <!-- Nav -->
  <nav class="flex-1 py-4">
    <div class="text-[10px] mono uppercase tracking-widest text-black/30 px-5 mb-2">Menu</div>
    <?php foreach ($nav as $item): ?>
    <?php $active = ($current_page === $item['file']); ?>
    <a href="index.php?page=<?= $item['file'] ?>"
       class="flex items-center gap-3 px-5 py-2.5 text-sm transition-all
              <?= $active ? 'bg-black text-white' : 'text-black/50 hover:text-black hover:bg-black/5' ?>">
      <?= $icons[$item['icon']] ?>
      <?= $item['label'] ?>
    </a>
    <?php endforeach; ?>

    <div class="text-[10px] mono uppercase tracking-widest text-black/30 px-5 mt-5 mb-2">Account</div>
    <a href="#" class="flex items-center gap-3 px-5 py-2.5 text-sm text-black/40 hover:text-black transition-all">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
      Settings
    </a>
    <a href="#" class="flex items-center gap-3 px-5 py-2.5 text-sm text-black/40 hover:text-black transition-all">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
      Logout
    </a>
  </nav>

  <div class="px-5 py-4 border-t border-black/10 mono text-[10px] text-black/30">
    v2.4 · <?= date('M Y') ?>
  </div>
</aside>

<!-- PAGE CONTENT injected after this include -->
<main class="flex-1 min-w-0 p-8 overflow-x-hidden bg-gray-50"></main>