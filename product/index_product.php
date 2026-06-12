<?php
include 'action_product.php';
?>
<!DOCTYPE html>
<html class="light" lang="en" style="">
<head>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<title>JAMU TEMU COMPANY</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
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
  body { background-color: #f8f9fa; }
  .table-row-hover:hover { background-color: #f1f3f0; }
</style>
</head>
<body class="min-h-screen text-on-surface">
 
<!-- TopAppBar & Top Navigation -->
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
<?php
     $page_name = "role";
    require_once '../layout/topnavbar.php';
    ?>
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
      <div class="w-10 h-10 rounded-full overflow-hidden bg-surface-container-high border border-outline-variant/50 flex items-center justify-center text-primary font-bold">
        A
      </div>
    </div>
  </div>
  
</header>
<div class="flex flex-col">
  <main class="flex-grow px-margin-mobile md:px-margin-desktop py-md w-full max-w-[1920px] mx-auto">
 
    <!-- Page Header & Controls -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-md mb-md">
      <div>
        <h1 class="font-headline-lg text-headline-lg text-primary mb-xs">Plant Inventory</h1>
        <p class="font-body-md text-body-md text-on-surface-variant">Manage your botanical stock levels and pricing.</p>
      </div>
      <div class="flex flex-col sm:flex-row items-center gap-sm w-full md:w-auto md:flex-nowrap">
        <div class="relative w-full sm:w-96">
          <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline">search</span>
          <input id="searchInput" class="w-full bg-surface-container-lowest border border-outline-variant rounded-lg pl-10 pr-4 py-2.5 focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all font-body-sm text-body-sm" placeholder="Search plants, species, or categories..." type="text">
        </div>
        
        <a href="insert_product.php" class="hidden md:flex bg-primary text-on-primary font-bold py-2.5 px-6 rounded-lg items-center gap-xs cursor-pointer active:scale-95 transition-all whitespace-nowrap">
          <span class="material-symbols-outlined text-[18px]">add</span>
          <span class="font-label-md text-label-md">Tambah Produk Baru</span>
        </a>
        <button class="md:hidden w-full bg-primary text-on-primary font-bold py-2.5 px-6 rounded-lg flex items-center justify-center gap-xs">
          <span class="material-symbols-outlined text-[20px]">add</span>
          <span>Add New</span>
        </button>
      </div>
    </div>
 
    <!-- Product Management Table -->
    <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/30 overflow-hidden shadow-sm">
      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse" id="productTable">
          <thead>
            <tr class="bg-surface-container-low border-b border-outline-variant/20">
              <th class="px-md py-4 font-label-md text-label-md text-on-surface-variant">No</th>
              <th class="px-md py-4 font-label-md text-label-md text-on-surface-variant">Image</th>
              <th class="px-md py-4 font-label-md text-label-md text-on-surface-variant">Nama Product</th>
              <th class="px-md py-4 font-label-md text-label-md text-on-surface-variant">Harga</th>
              <th class="px-md py-4 font-label-md text-label-md text-on-surface-variant">Stock</th>
              <th class="px-md py-4 font-label-md text-label-md text-on-surface-variant">Kategori</th>
              <th class="px-md py-4 font-label-md text-label-md text-on-surface-variant text-right">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-outline-variant/10">
            <?php
 
            $data = readProduct($conn);
            $query = "select * from product";
            $no = 1;
 
            while ($row = $data->fetch_assoc()) {
                $stok = (int)$row['stok'];
                if ($stok === 0) {
                    $dot_color = 'bg-error';
                    $stock_level = 'out';
                } elseif ($stok <= 10) {
                    $dot_color = 'bg-[#fbc02d]';
                    $stock_level = 'low';
                } else {
                    $dot_color = 'bg-primary';
                    $stock_level = 'in';
                }
            ?>
                <!-- Row -->
                <tr class="table-row-hover transition-colors cursor-pointer"
                    data-name="<?= strtolower($row['nama']) ?>"
                    data-category="<?= $row['nama_kategori'] ?>"
                    data-stock="<?= $stock_level ?>">
                    <td class="px-md py-4">
                        <p><?= $no++ ?></p>
                    </td>
                    <td class="px-md py-4">
                        <div class="w-10 h-10 rounded-lg overflow-hidden bg-surface-variant flex-shrink-0">
                            <img src="./image_product/<?= $row['image'] ?>" alt="" class="w-full h-full object-cover">
                        </div>
                    </td>
                    <td class="px-md py-4">
                        <span class="font-body-md text-body-md font-semibold text-primary"><?= $row['nama'] ?></span>
                    </td>
                    <td class="px-md py-4 font-body-md text-body-md font-medium">
                        <?= $row['harga'] ?>
                    </td>
                    <td class="px-md py-4">
                        <div class="flex items-center gap-xs">
                            <div class="w-2 h-2 rounded-full <?= $dot_color ?>"></div>
                            <span class="font-body-sm text-body-sm font-bold"><?= $row['stok'] ?></span>
                        </div>
                    </td>
                    <td class="px-md py-4">
                        <span class="bg-emerald-50 text-emerald-700 px-3 py-1 rounded-full font-label-sm text-label-sm">
                            <?= $row['nama_kategori'] ?>
                        </span>
                    </td>
                    <td class="px-md py-4 text-right">
                        <div class="flex items-center justify-end gap-sm">
                            <a class="p-2 hover:bg-surface-variant rounded-lg text-primary transition-all active:scale-90" href="edit_product.php?aksi=edit&id=<?= $row['id'] ?>">
                                <span class="material-symbols-outlined">edit</span>
                            </a>
                            <a class="p-2 hover:bg-error-container text-tertiary rounded-lg transition-all active:scale-90" href="delete_product.php?aksi=delete&id=<?= $row['id'] ?>" onclick="return confirm('Apakah anda yakin mau menghapus Produk ini?')">
                                <span class="material-symbols-outlined">delete</span>
                            </a>
                        </div>
                    </td>
                </tr>
            <?php
            }
            ?>
          </tbody>
        </table>
      </div>
 
      <!-- Pagination Footer -->
      <div class="px-md py-md border-t border-outline-variant/20 flex flex-col sm:flex-row items-center justify-between gap-md">
        <p class="font-label-sm text-label-sm text-on-surface-variant" id="rowCount"></p>
        <div class="flex items-center gap-xs">
          <button class="p-2 border border-outline-variant rounded-lg hover:bg-surface-variant disabled:opacity-30" disabled="">
            <span class="material-symbols-outlined text-body-md">chevron_left</span>
          </button>
          <div class="flex items-center gap-xs mx-md">
            <span class="w-8 h-8 flex items-center justify-center bg-primary text-on-primary rounded-lg font-label-md">1</span>
            <span class="w-8 h-8 flex items-center justify-center hover:bg-surface-variant rounded-lg font-label-md cursor-pointer">2</span>
            <span class="w-8 h-8 flex items-center justify-center hover:bg-surface-variant rounded-lg font-label-md cursor-pointer">3</span>
          </div>
          <button class="p-2 border border-outline-variant rounded-lg hover:bg-surface-variant">
            <span class="material-symbols-outlined text-body-md">chevron_right</span>
          </button>
        </div>
      </div>
    </div>
 
  </main>
 
  <!-- Footer -->
     <footer class="w-full bg-surface-container-low border-t border-outline-variant/20 mt-xl py-base">
      <div class="px-margin-mobile md:px-margin-desktop flex items-center justify-between">
        <div class="flex gap-md">
          <span class="font-label-sm text-label-sm text-on-surface-variant cursor-pointer hover:text-primary">Help Center</span>
          <span class="font-label-sm text-label-sm text-on-surface-variant cursor-pointer hover:text-primary">Terms of Service</span>
        </div>
        <a href="../autentication/login.php">
          <div class="flex items-center gap-xs text-on-surface-variant cursor-pointer hover:text-error transition-colors">
            <span class="material-symbols-outlined text-[18px]">logout</span>
            <span class="font-label-sm text-label-sm">Logout</span>
          </div>
        </a>

      </div>
    </footer>
</div>
 
<!-- Mobile FAB -->
<button class="md:hidden fixed bottom-6 right-6 w-14 h-14 bg-primary-container text-on-primary rounded-full shadow-lg flex items-center justify-center active:scale-90 transition-transform z-50">
  <span class="material-symbols-outlined text-[28px]">add</span>
</button>
 
<script>
    // Micro-interactions for table row feedback
    document.querySelectorAll('tr.table-row-hover').forEach(row => {
        row.addEventListener('click', (e) => {
            if(!e.target.closest('a')) {
                row.classList.add('bg-primary-container/5');
                setTimeout(() => row.classList.remove('bg-primary-container/5'), 200);
            }
        });
    });
 
    // Search highlight effect
    const searchInput = document.querySelector('input[type="text"]');
    if (searchInput) {
        searchInput.addEventListener('focus', () => {
            searchInput.parentElement.classList.add('ring-2', 'ring-primary/10');
        });
        searchInput.addEventListener('blur', () => {
            searchInput.parentElement.classList.remove('ring-2', 'ring-primary/10');
        });
    }
 
    // Client-side search + filter
    const categoryFilter = document.getElementById('categoryFilter');
    const stockFilter    = document.getElementById('stockFilter');
    const rows           = document.querySelectorAll('#productTable tbody tr');
    const rowCount       = document.getElementById('rowCount');
 
    function filterTable() {
        const searchVal = document.getElementById('searchInput').value.toLowerCase();
        const catVal    = categoryFilter.value;
        const stockVal  = stockFilter.value;
        let visible = 0;
 
        rows.forEach(row => {
            const name     = row.dataset.name || '';
            const category = row.dataset.category || '';
            const stock    = row.dataset.stock || '';
 
            const matchSearch   = name.includes(searchVal);
            const matchCategory = !catVal || category === catVal;
            const matchStock    = !stockVal || stock === stockVal;
 
            if (matchSearch && matchCategory && matchStock) {
                row.style.display = '';
                visible++;
            } else {
                row.style.display = 'none';
            }
        });
        rowCount.textContent = 'Showing ' + visible + ' of ' + rows.length + ' plants';
    }
 
    document.getElementById('searchInput').addEventListener('input', filterTable);
    categoryFilter.addEventListener('change', filterTable);
    stockFilter.addEventListener('change', filterTable);
 
    rowCount.textContent = 'Showing ' + rows.length + ' of ' + rows.length + ' plants';
</script>
 
</body>
</html>