<?php include './action.php'; ?>
<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
   <title>JAMU TEMU COMPANY</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "on-surface-variant": "#42493e",
                        "inverse-surface": "#2e3132",
                        "on-tertiary-fixed": "#3e0500",
                        "outline": "#72796e",
                        "surface-dim": "#d9dadb",
                        "primary-container": "#2d5a27",
                        "on-error": "#ffffff",
                        "secondary-container": "#c6f34c",
                        "outline-variant": "#c2c9bb",
                        "surface-container": "#edeeef",
                        "on-secondary-fixed": "#151f00",
                        "secondary": "#4e6700",
                        "surface-bright": "#f8f9fa",
                        "on-secondary-fixed-variant": "#3a4d00",
                        "tertiary": "#6e1c0c",
                        "tertiary-fixed": "#ffdad3",
                        "on-primary-fixed-variant": "#23501e",
                        "error-container": "#ffdad6",
                        "inverse-primary": "#a1d494",
                        "tertiary-fixed-dim": "#ffb4a5",
                        "tertiary-container": "#8d3220",
                        "primary-fixed": "#bcf0ae",
                        "surface-container-lowest": "#ffffff",
                        "on-secondary-container": "#536d00",
                        "background": "#f8f9fa",
                        "on-tertiary": "#ffffff",
                        "on-error-container": "#93000a",
                        "on-secondary": "#ffffff",
                        "on-primary": "#ffffff",
                        "on-primary-container": "#9dd090",
                        "surface-tint": "#3b6934",
                        "surface-container-high": "#e7e8e9",
                        "on-tertiary-container": "#ffaf9e",
                        "surface-variant": "#e1e3e4",
                        "primary": "#154212",
                        "surface-container-low": "#f3f4f5",
                        "error": "#ba1a1a",
                        "secondary-fixed-dim": "#aad630",
                        "surface-container-highest": "#e1e3e4",
                        "on-background": "#191c1d",
                        "secondary-fixed": "#c6f34c",
                        "on-surface": "#191c1d",
                        "primary-fixed-dim": "#a1d494",
                        "on-tertiary-fixed-variant": "#802918",
                        "surface": "#f8f9fa",
                        "inverse-on-surface": "#f0f1f2",
                        "on-primary-fixed": "#002201"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "lg": "48px",
                        "xs": "4px",
                        "margin-desktop": "40px",
                        "sm": "12px",
                        "xl": "80px",
                        "gutter": "24px",
                        "base": "8px",
                        "md": "24px",
                        "margin-mobile": "16px"
                    },
                    "fontFamily": {
                        "headline-lg": ["Plus Jakarta Sans"],
                        "label-sm": ["Inter"],
                        "label-md": ["Inter"],
                        "headline-md": ["Plus Jakarta Sans"],
                        "display-lg": ["Plus Jakarta Sans"],
                        "body-lg": ["Inter"],
                        "body-md": ["Inter"],
                        "headline-lg-mobile": ["Plus Jakarta Sans"],
                        "body-sm": ["Inter"]
                    },
                    "fontSize": {
                        "headline-lg": ["32px", {"lineHeight": "40px", "fontWeight": "600"}],
                        "label-sm": ["12px", {"lineHeight": "14px", "fontWeight": "500"}],
                        "label-md": ["14px", {"lineHeight": "16px", "letterSpacing": "0.05em", "fontWeight": "600"}],
                        "headline-md": ["24px", {"lineHeight": "32px", "fontWeight": "600"}],
                        "display-lg": ["48px", {"lineHeight": "56px", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                        "body-lg": ["18px", {"lineHeight": "28px", "fontWeight": "400"}],
                        "body-md": ["16px", {"lineHeight": "24px", "fontWeight": "400"}],
                        "headline-lg-mobile": ["24px", {"lineHeight": "32px", "fontWeight": "600"}],
                        "body-sm": ["14px", {"lineHeight": "20px", "fontWeight": "400"}]
                    }
                },
            },
        }
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        body { font-family: 'Inter', sans-serif; background-color: #f8f9fa; }
        .scrollbar-hide::-webkit-scrollbar { display: none; }
        .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
 
<body class="bg-surface text-on-surface flex min-h-screen">
 
    <!-- Left: Main POS Area -->
    <main class="flex-1 flex flex-col h-screen overflow-hidden mr-[400px]">
 
        <!-- Top Bar -->
        <header class="w-full bg-surface border-b border-outline-variant/30 sticky top-0 z-50">
  <div class="h-16 flex items-center justify-between px-margin-mobile md:px-margin-desktop">
    <div class="flex">
<div class="m-1 w-10 h-10 bg-primary rounded-lg flex items-center justify-center text-on-primary">
<span class="material-symbols-outlined" data-icon="potted_plant">potted_plant</span>
</div>
<div class="flex flex-col leading-tight">
<span class="font-headline-md text-headline-md font-bold text-primary">JAMU TEMU</span>
<span class="font-label-sm text-label-sm text-on-surface-variant opacity-70 hidden sm:inline">Admin Console</span>
</div>

    </div>
    
    <div class="flex items-center gap-md">
      <div class="flex items-center gap-sm md:flex hidden">
        <div class="cursor-pointer active:opacity-80 text-on-surface-variant font-medium hover:bg-surface-variant p-2 rounded transition-colors duration-200">
          <span class="material-symbols-outlined">notifications</span>
        </div>
        <div class="cursor-pointer active:opacity-80 text-on-surface-variant font-medium hover:bg-surface-variant p-2 rounded transition-colors duration-200">
          <span class="material-symbols-outlined">settings</span>
        </div>
      </div>
      <a href="../autentication/login.php">
        <div class="w-10 h-10 rounded-full overflow-hidden bg-surface-container-high border border-outline-variant/50 flex items-center justify-center text-primary font-bold">
        <span class="material-symbols-outlined text-[18px]">logout</span>
      </div>
      </a>
      
    </div>
  </div>
    </div>
    </div>
  
</header>
 
        <!-- Scrollable Canvas -->
        <div class="flex-1 overflow-y-auto p-6 space-y-6">
 
            <!-- Search Bar -->
            <div class="relative">
                <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-outline">search</span>
                <input type="text" id="productSearch" placeholder="Cari produk..." class="w-full bg-surface-container-lowest border border-outline-variant rounded-xl pl-12 pr-4 py-3 focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all font-body-sm text-body-sm shadow-sm">
            </div>
 
            <!-- Category Filter Chips -->
            <div class="flex items-center gap-sm mb-lg overflow-x-auto pb-2 scrollbar-hide">
                <button class="px-5 py-2 bg-primary text-on-primary rounded-full font-label-md text-label-md shadow-sm whitespace-nowrap transition-all active:scale-95">
                    All Items
                </button>
                <?php
                $dataCategory = showDataKategori($conn);
                while ($row = $dataCategory->fetch_assoc()) {
                ?>
                    <button class="px-5 py-2 bg-surface-container-lowest text-on-surface-variant border border-outline-variant rounded-full font-label-md text-label-md hover:bg-surface-variant hover:text-primary transition-all whitespace-nowrap active:scale-95">
                        <?= $row['nama'] ?>
                    </button>
                <?php
                }
                ?>
            </div>
 
            <!-- Section Title -->
            <div class="flex items-center justify-between">
                <h2 class="font-headline-md text-headline-md text-primary">Semua Produk</h2>
                <span class="font-label-sm text-label-sm text-on-surface-variant" id="productCount"></span>
            </div>
 
            <!-- Product Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-gutter" id="productGrid">
                <?php
                $dataProduct = readProduct($conn);
                while ($product = $dataProduct->fetch_assoc()) {
                    $stok = (int)$product['stok'];
                    $stok_color = $stok === 0 ? 'bg-error' : ($stok <= 10 ? 'bg-[#fbc02d]' : 'bg-primary');
                    $stok_text  = $stok === 0 ? 'Habis' : 'Stok: ' . $stok;
                    $disabled   = $stok === 0 ? 'pointer-events-none opacity-50' : '';
                ?>
                    <div class="bg-surface-container-lowest border border-outline-variant/40 rounded-xl overflow-hidden hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 cursor-pointer flex flex-col group <?= $disabled ?>">
                        <!-- Product Image -->
                        <div class="aspect-square bg-surface-variant overflow-hidden relative">
                            <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                                 src="../product/image_product/<?= $product['image'] ?>"
                                 alt="<?= $product['nama'] ?>" />
                            <!-- Stock Badge -->
                            <div class="absolute top-2 right-2 flex items-center gap-xs <?= $stok_color ?> text-white text-[10px] font-bold px-2 py-1 rounded-full shadow">
                                <?= $stok_text ?>
                            </div>
                            <!-- Category Badge -->
                            <div class="absolute bottom-2 left-2 bg-black/40 backdrop-blur-sm text-white text-[10px] font-medium px-2 py-1 rounded-full">
                                <?= $product['nama_kategori'] ?>
                            </div>
                        </div>
                        <!-- Product Info -->
                        <div class="p-md flex flex-col flex-1">
                            <h3 class="font-body-md text-body-md font-semibold text-on-surface mb-xs leading-snug"><?= $product['nama'] ?></h3>
                            <div class="mt-auto flex justify-between items-center pt-sm">
                                <span class="font-headline-md text-headline-md text-primary font-bold">
                                    Rp <?= number_format($product['harga'], 0, ',', '.') ?>
                                </span>
                                <a href="action.php?aksi=insertCart&id_user=1&id_product=<?= $product['id'] ?>"
                                   class="w-9 h-9 bg-primary text-on-primary rounded-lg flex items-center justify-center hover:bg-primary/80 active:scale-90 transition-all shadow-sm">
                                    <span class="material-symbols-outlined text-[20px]">add</span>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php
                }
                ?>
            </div>
        </div>
    </main>
 
    <!-- Right Sidebar: Current Order -->
    <?php require_once './sidebar_right.php' ?>
 
</body>
</html>
 