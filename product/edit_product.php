<?php 
include 'action_product.php';

// Ambil data produk yang akan diedit
$id = $_GET['id'];
$dataEdit = showDataEditProduct($conn, $id);
$produk = $dataEdit->fetch_assoc();
?>
<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Edit Produk JAMU TEMU</title>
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
        body { background-color: #f8f9fa; }
        .form-focus-ring:focus {
            outline: none;
            border-color: #154212;
            box-shadow: 0 0 0 4px rgba(21, 66, 18, 0.1);
        }
    </style>
</head>

<body class="font-body-md text-on-surface min-h-screen flex flex-col">

    <!-- Top Navigation -->
    <header class="w-full bg-surface border-b border-outline-variant/30 sticky top-0 z-50">
        <div class="h-16 flex items-center justify-between px-margin-mobile md:px-margin-desktop">
            <div class="flex items-center gap-base">
                <div class="m-1 w-10 h-10 bg-primary rounded-lg flex items-center justify-center text-on-primary">
                    <span class="material-symbols-outlined">inventory_2</span>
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
                <div class="w-10 h-10 rounded-full overflow-hidden bg-surface-container-high border border-outline-variant/50 flex items-center justify-center text-primary font-bold">
                    A
                </div>
            </div>
        </div>
    </header>

    <!-- Main Canvas -->
    <main class="flex-1 w-full max-w-7xl mx-auto py-xl px-margin-mobile md:px-margin-desktop">

        <!-- Breadcrumb -->
        <div class="flex items-center gap-xs mb-md text-on-surface-variant font-body-sm text-body-sm">
            <a href="index_product.php" class="hover:text-primary transition-colors">Products</a>
            <span class="material-symbols-outlined text-[16px]">chevron_right</span>
            <span class="text-primary font-semibold">Edit Produk</span>
        </div>

        <!-- Page Title -->
        <div class="mb-md">
            <h1 class="font-headline-lg text-headline-lg text-primary">Edit Produk</h1>
            <p class="font-body-md text-body-md text-on-surface-variant">Ubah detail produk di bawah ini lalu simpan.</p>
        </div>

        <!-- Form Grid -->
        <form action="action_product.php?aksi=update" method="post" enctype="multipart/form-data">
            <!-- ID produk dikirim sebagai hidden field — INI YANG FIX -->
            <input type="hidden" name="id" value="<?= $produk['id'] ?>">

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter">

                <!-- Left Column: Image Preview & Upload -->
                <div class="lg:col-span-4 space-y-md">
                    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-md flex flex-col items-center justify-center text-center space-y-sm min-h-[280px] hover:border-primary/50 group cursor-pointer transition-all"
                         onclick="document.getElementById('imageInput').click()">
                        <?php if (!empty($produk['image'])): ?>
                            <img id="imagePreview"
                                 src="./image_product/<?= $produk['image'] ?>"
                                 alt="<?= $produk['nama'] ?>"
                                 class="w-full h-48 object-cover rounded-lg mb-sm">
                        <?php else: ?>
                            <div class="w-20 h-20 rounded-full bg-surface-container-high flex items-center justify-center text-outline group-hover:text-primary group-hover:scale-110 transition-all">
                                <span class="material-symbols-outlined text-[40px]">add_a_photo</span>
                            </div>
                        <?php endif; ?>
                        <h3 class="font-headline-md text-headline-md text-on-surface">Gambar Produk</h3>
                        <p class="font-body-sm text-body-sm text-on-surface-variant">Klik untuk ganti gambar. Biarkan kosong jika tidak ingin mengubah.</p>
                        <span id="fileName" class="font-label-sm text-label-sm text-primary hidden"></span>
                    </div>
                    <!-- Hidden file input -->
                    <input id="imageInput" class="hidden" type="file" name="image"
                           onchange="
                               document.getElementById('fileName').textContent = this.files[0]?.name;
                               document.getElementById('fileName').classList.remove('hidden');
                               const reader = new FileReader();
                               reader.onload = e => {
                                   let img = document.getElementById('imagePreview');
                                   if (!img) {
                                       img = document.createElement('img');
                                       img.id = 'imagePreview';
                                       img.className = 'w-full h-48 object-cover rounded-lg mb-sm';
                                       this.closest('.bg-surface-container-lowest').prepend(img);
                                   }
                                   img.src = e.target.result;
                               };
                               reader.readAsDataURL(this.files[0]);
                           " />

                    <!-- Tip Card -->
                    <div class="p-md rounded-xl bg-primary-fixed/20 border border-primary/10">
                        <h4 class="font-label-md text-label-md text-primary mb-xs flex items-center gap-xs">
                            <span class="material-symbols-outlined text-[16px]">info</span>
                            Tips
                        </h4>
                        <p class="font-body-sm text-body-sm text-on-surface-variant">
                            Gunakan foto dengan latar belakang bersih dan pencahayaan yang baik agar produk terlihat menarik.
                        </p>
                    </div>
                </div>

                <!-- Right Column: Form Fields (pre-filled) -->
                <div class="lg:col-span-8">
                    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-md space-y-md">

                        <!-- Nama & Harga -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-md">
                            <div class="space-y-xs">
                                <label class="font-label-sm text-label-sm text-on-surface-variant">Nama Produk</label>
                                <input class="w-full bg-surface border border-outline-variant rounded-lg px-md py-sm font-body-md text-body-md form-focus-ring transition-all"
                                       type="text" name="nama"
                                       value="<?= $produk['nama'] ?>" required />
                            </div>
                            <div class="space-y-xs">
                                <label class="font-label-sm text-label-sm text-on-surface-variant">Harga Produk</label>
                                <input class="w-full bg-surface border border-outline-variant rounded-lg px-md py-sm font-body-md text-body-md form-focus-ring transition-all"
                                       type="text" name="harga"
                                       value="<?= $produk['harga'] ?>" required />
                            </div>
                        </div>

                        <!-- Kategori & Stok -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-md">
                            <div class="space-y-xs">
                                <label class="font-label-sm text-label-sm text-on-surface-variant">Kategori Produk</label>
                                <select class="w-full bg-surface border border-outline-variant rounded-lg px-md py-sm font-body-md text-body-md form-focus-ring transition-all" name="id_kategori">
                                    <?php
                                    $dataKategori = showDataKategori($conn);
                                    while ($row = $dataKategori->fetch_assoc()) {
                                        $selected = ($row['id'] == $produk['id_kategori']) ? 'selected' : '';
                                    ?>
                                        <option value="<?= $row['id'] ?>" <?= $selected ?>><?= $row['nama'] ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="space-y-xs">
                                <label class="font-label-sm text-label-sm text-on-surface-variant">Stok Produk</label>
                                <input class="w-full bg-surface border border-outline-variant rounded-lg px-md py-sm font-body-md text-body-md form-focus-ring transition-all"
                                       type="text" name="stok"
                                       value="<?= $produk['stok'] ?>" required />
                            </div>
                        </div>

                        <!-- Deskripsi -->
                        <div class="space-y-xs">
                            <label class="font-label-sm text-label-sm text-on-surface-variant">Deskripsi Produk</label>
                            <textarea class="w-full bg-surface border border-outline-variant rounded-lg px-md py-sm font-body-md text-body-md form-focus-ring transition-all resize-none"
                                      rows="4" name="deskripsi"><?= $produk['deskripsi'] ?></textarea>
                        </div>

                        <!-- Actions -->
                        <div class="flex items-center justify-end gap-md pt-sm border-t border-outline-variant/30">
                            <a href="index_product.php" class="px-md py-sm border border-outline-variant text-on-surface-variant font-bold rounded-lg hover:bg-surface-container-high transition-all font-label-md text-label-md active:scale-95">
                                Batal
                            </a>
                            <button type="submit" class="px-lg py-sm bg-primary text-on-primary font-bold rounded-lg shadow-sm hover:opacity-90 transition-all font-label-md text-label-md active:scale-95 flex items-center gap-xs">
                                <span class="material-symbols-outlined text-[18px]">save</span>
                                Simpan Perubahan
                            </button>
                        </div>
                    </div>
                </div>

            </div>
        </form>

    </main>

    <!-- Footer -->
    <footer class="w-full py-base px-margin-mobile md:px-margin-desktop bg-surface-container-low border-t border-outline-variant/20 mt-xl">
        <div class="flex items-center justify-between">
            <div class="flex gap-md">
                <span class="font-label-sm text-label-sm text-on-surface-variant cursor-pointer hover:text-primary">Help Center</span>
                <span class="font-label-sm text-label-sm text-on-surface-variant cursor-pointer hover:text-primary">Terms of Service</span>
            </div>
            <div class="flex items-center gap-xs text-on-surface-variant cursor-pointer hover:text-error transition-colors">
                <span class="material-symbols-outlined text-[18px]">logout</span>
                <span class="font-label-sm text-label-sm">Logout</span>
            </div>
        </div>
    </footer>

    <!-- Mobile Bottom Nav -->
    <nav class="md:hidden fixed bottom-0 left-0 right-0 bg-surface border-t border-outline-variant/20 flex justify-around py-sm z-40">
        <a class="flex flex-col items-center gap-xs text-on-surface-variant opacity-50" href="../dashboard">
            <span class="material-symbols-outlined">dashboard</span>
            <span class="font-label-sm text-label-sm">Home</span>
        </a>
        <a class="flex flex-col items-center gap-xs text-primary" href="index_product.php">
            <span class="material-symbols-outlined">inventory_2</span>
            <span class="font-label-sm text-label-sm">Products</span>
        </a>
        <a class="flex flex-col items-center gap-xs text-on-surface-variant opacity-50" href="#">
            <span class="material-symbols-outlined">notifications</span>
            <span class="font-label-sm text-label-sm">Alerts</span>
        </a>
        <a class="flex flex-col items-center gap-xs text-on-surface-variant opacity-50" href="#">
            <span class="material-symbols-outlined">settings</span>
            <span class="font-label-sm text-label-sm">Settings</span>
        </a>
    </nav>

    <script>
        document.querySelectorAll('input, select, textarea').forEach(el => {
            el.addEventListener('focus', () => {
                const label = el.closest('.space-y-xs')?.querySelector('label');
                if (label) label.classList.add('text-primary');
            });
            el.addEventListener('blur', () => {
                const label = el.closest('.space-y-xs')?.querySelector('label');
                if (label) label.classList.remove('text-primary');
            });
        });
    </script>

</body>
</html>