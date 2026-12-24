<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Panel <?= html_escape(ucfirst($this->session->userdata('role'))) ?> - RM Padang - Siang Sore</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            body { background: #fff !important; }
            .no-print { display: none !important; }
            .print-area { display: block !important; width: 100% !important; margin: 0 !important; padding: 0 !important; box-shadow: none !important; }
            table { width: 100%; border-collapse: collapse; }
            th, td { border: 1px solid #999 !important; padding: 6px !important; }
            body.printing-receipt * { visibility: hidden !important; }
            body.printing-receipt #receipt-print-container,
            body.printing-receipt #receipt-print-container * { visibility: visible !important; }
            body.printing-receipt #receipt-print-container { display: block !important; position: fixed; inset: 0; width: 100%; padding: 20px; background: white; }
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen">
    <?php $role = $this->session->userdata('role'); ?>
    <div class="min-h-screen md:flex">
        <aside class="no-print bg-red-950 text-white w-full md:w-64 md:min-h-screen p-5 shrink-0">
            <a href="<?= site_url('admin') ?>" class="block text-lg font-bold mb-8">RM Padang<br><span class="text-amber-300">Siang Sore</span></a>
            <nav class="space-y-2">
                <?php if ($role == 'admin'): ?>
                    <a href="<?= site_url('admin') ?>" class="block rounded px-3 py-2 <?= $panel == 'dashboard' ? 'bg-red-800' : 'hover:bg-red-900' ?>">Dashboard</a>
                    <a href="<?= site_url('admin/menu') ?>" class="block rounded px-3 py-2 <?= $panel == 'menu' ? 'bg-red-800' : 'hover:bg-red-900' ?>">Kelola Menu & Stok</a>
                <?php elseif ($role == 'dapur'): ?>
                    <a href="<?= site_url('admin/antrean') ?>" class="block rounded px-3 py-2 bg-red-800">Antrean Dapur</a>
                <?php elseif ($role == 'kasir'): ?>
                    <a href="<?= site_url('admin/laporan') ?>" class="block rounded px-3 py-2 bg-red-800">Laporan Penjualan</a>
                <?php endif; ?>
            </nav>
            <a href="<?= site_url('logout') ?>" class="inline-block mt-10 bg-amber-500 text-red-950 px-4 py-2 rounded font-semibold">Logout</a>
        </aside>

        <main class="flex-1 min-w-0 p-4 md:p-8">
            <header class="no-print flex flex-wrap items-center justify-between gap-3 mb-6">
                <div>
                    <p class="text-sm text-gray-500">Panel <?= html_escape(ucfirst($role)) ?></p>
                    <h1 class="text-2xl font-bold text-gray-900">
                        <?php if ($panel == 'antrean'): ?>Antrean Dapur
                        <?php elseif ($panel == 'menu'): ?>Kelola Menu & Stok
                        <?php elseif ($panel == 'laporan'): ?>Laporan Penjualan
                        <?php else: ?>Dashboard
                        <?php endif; ?>
                    </h1>
                </div>
                <span class="text-sm text-gray-600">Halo, <?= html_escape($this->session->userdata('nama')) ?></span>
            </header>

            <?php if ($this->session->flashdata('success')): ?>
                <div class="no-print bg-green-100 text-green-800 p-3 rounded mb-5"><?= $this->session->flashdata('success') ?></div>
            <?php endif; ?>
            <?php if ($this->session->flashdata('error')): ?>
                <div class="no-print bg-red-100 text-red-800 p-3 rounded mb-5"><?= $this->session->flashdata('error') ?></div>
            <?php endif; ?>

            <?php if ($panel == 'dashboard' && $role == 'admin'): ?>
                <section class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="bg-white rounded-xl shadow p-6 border-l-4 border-red-800">
                        <p class="text-gray-500">Jumlah Varian Menu</p>
                        <p class="text-3xl font-bold mt-2"><?= $jumlah_menu ?></p>
                    </div>
                    <div class="bg-white rounded-xl shadow p-6 border-l-4 border-blue-600">
                        <p class="text-gray-500">Akses Pengelolaan</p>
                        <p class="text-lg font-bold mt-2">Menu dan stok</p>
                    </div>
                    <div class="bg-white rounded-xl shadow p-6 sm:col-span-2">
                        <h2 class="font-bold text-lg">Kelola restoran</h2>
                        <p class="text-gray-600 mt-1">Gunakan menu di samping untuk mengelola daftar menu, harga, dan stok. Antrean dapur serta laporan penjualan tersedia untuk akun dengan hak akses masing-masing.</p>
                        <a href="<?= site_url('admin/menu') ?>" class="inline-block mt-4 bg-red-800 text-white px-4 py-2 rounded">Buka menu & stok</a>
                    </div>
                </section>
            <?php elseif ($panel == 'menu' && $role == 'admin'): ?>
                <section class="bg-white p-5 md:p-6 rounded-xl shadow">
                    <form action="<?= site_url('admin/tambah_menu') ?>" method="post" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-6 gap-2 mb-5">
                        <input type="text" name="nama_menu" placeholder="Nama Menu" required class="border p-2 rounded text-sm">
                        <select name="kategori" class="border p-2 rounded text-sm">
                            <option>Lauk Utama</option><option>Sayur</option><option>Minuman</option><option>Paket</option>
                        </select>
                        <input type="number" name="harga" placeholder="Harga" min="0" required class="border p-2 rounded text-sm">
                        <input type="number" name="stok" placeholder="Stok" min="0" required class="border p-2 rounded text-sm">
                        <label class="text-xs text-gray-600">Foto menu (JPG/PNG/WebP, maks. 2 MB)<input type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp" class="block w-full border p-1 rounded text-xs mt-1"></label>
                        <button type="submit" class="bg-green-700 text-white rounded text-sm font-semibold p-2">+ Tambah Menu</button>
                    </form>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left border">
                            <thead class="bg-gray-100"><tr><th class="p-3">Foto</th><th class="p-3">Nama Menu</th><th class="p-3">Kategori</th><th class="p-3">Harga</th><th class="p-3">Stok</th><th class="p-3">Aksi</th></tr></thead>
                            <tbody>
                                <?php foreach ($menu as $m): ?>
                                <tr class="border-t">
                                    <?php $gambar_menu = !empty($m->gambar) ? basename($m->gambar) : 'default.jpg'; ?>
                                    <td class="p-3"><img src="<?= base_url('assets/img/menu/' . rawurlencode($gambar_menu)) ?>" alt="<?= html_escape($m->nama_menu) ?>" class="h-14 w-20 rounded object-cover"></td>
                                    <td class="p-3 font-medium"><?= html_escape($m->nama_menu) ?></td>
                                    <td class="p-3"><?= html_escape($m->kategori) ?></td>
                                    <td class="p-3">Rp <?= number_format($m->harga, 0, ',', '.') ?></td>
                                    <td class="p-3"><?= (int)$m->stok ?></td>
                                    <td class="p-3"><button type="button" onclick="document.getElementById('edit-menu-<?= (int)$m->id ?>').showModal()" class="bg-blue-700 text-white px-3 py-1 rounded text-xs font-semibold">Edit Menu</button></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php foreach ($menu as $m): ?>
                    <dialog id="edit-menu-<?= (int)$m->id ?>" class="rounded-xl shadow-xl p-0 w-11/12 max-w-lg backdrop:bg-black/50">
                        <form action="<?= site_url('admin/update_menu') ?>" method="post" enctype="multipart/form-data" class="p-5 space-y-4">
                            <div class="flex justify-between items-start gap-3">
                                <div><h2 class="text-xl font-bold">Ubah Menu</h2><p class="text-sm text-gray-500">Perbarui nama, harga, stok, atau foto.</p></div>
                                <button type="button" onclick="this.closest('dialog').close()" class="text-gray-500 text-2xl leading-none" aria-label="Tutup">&times;</button>
                            </div>
                            <input type="hidden" name="id" value="<?= (int)$m->id ?>">
                            <div><label class="block text-sm font-medium mb-1">Nama menu</label><input type="text" name="nama_menu" value="<?= html_escape($m->nama_menu) ?>" maxlength="100" required class="w-full border rounded p-2"></div>
                            <div><label class="block text-sm font-medium mb-1">Kategori</label>
                                <select name="kategori" required class="w-full border rounded p-2">
                                    <?php foreach (['Lauk Utama', 'Sayur', 'Minuman', 'Paket'] as $kategori): ?>
                                        <option value="<?= $kategori ?>" <?= $m->kategori == $kategori ? 'selected' : '' ?>><?= $kategori ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div><label class="block text-sm font-medium mb-1">Harga (Rp)</label><input type="number" name="harga" min="0" value="<?= (int)$m->harga ?>" required class="w-full border rounded p-2"></div>
                                <div><label class="block text-sm font-medium mb-1">Stok</label><input type="number" name="stok" min="0" value="<?= (int)$m->stok ?>" required class="w-full border rounded p-2"></div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Foto menu baru (opsional, maks. 2 MB)</label>
                                <input type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp" class="block w-full border rounded p-2 text-sm">
                                <p class="text-xs text-gray-500 mt-1">Kosongkan jika foto saat ini ingin dipertahankan.</p>
                            </div>
                            <div class="flex justify-end gap-2">
                                <button type="button" onclick="this.closest('dialog').close()" class="border px-4 py-2 rounded">Batal</button>
                                <button type="submit" class="bg-green-700 text-white px-4 py-2 rounded font-semibold">Simpan Perubahan</button>
                            </div>
                        </form>
                    </dialog>
                    <?php endforeach; ?>
                </section>
            <?php elseif ($panel == 'antrean' && $role == 'dapur'): ?>
                <section class="bg-white p-5 md:p-6 rounded-xl shadow">
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left border">
                            <thead class="bg-gray-100"><tr><th class="p-3">Kode</th><th class="p-3">Pelanggan</th><th class="p-3">Waktu</th><th class="p-3">Total</th><th class="p-3">Status</th><th class="p-3">Detail Masakan</th><th class="p-3">Aksi</th></tr></thead>
                            <tbody>
                                <?php if (empty($pesanan)): ?>
                                    <tr><td colspan="7" class="p-4 text-center text-gray-500">Belum ada pesanan.</td></tr>
                                <?php endif; ?>
                                <?php foreach ($pesanan as $p): ?>
                                <tr class="border-t">
                                    <td class="p-3 font-semibold"><?= html_escape($p->kode_pesanan) ?></td>
                                    <td class="p-3"><?= html_escape($p->nama_pelanggan) ?></td>
                                    <td class="p-3"><?= html_escape($p->created_at) ?></td>
                                    <td class="p-3">Rp <?= number_format($p->total_harga, 0, ',', '.') ?></td>
                                    <td class="p-3"><?= html_escape($p->status_pesanan) ?></td>
                                    <td class="p-3"><button type="button" onclick="document.getElementById('detail-<?= (int)$p->id ?>').showModal()" class="text-blue-700 underline font-semibold">Lihat Detail</button></td>
                                    <td class="p-3">
                                        <?php if ($p->status_pesanan != 'Dibatalkan'): ?>
                                        <form action="<?= site_url('admin/update_status_pesanan') ?>" method="post" class="flex gap-2">
                                            <input type="hidden" name="id" value="<?= (int)$p->id ?>">
                                            <select name="status_pesanan" class="border rounded p-1 text-xs">
                                                <?php foreach (['Menunggu', 'Diproses Dapur', 'Siap Diantar', 'Selesai', 'Dibatalkan'] as $status): ?>
                                                    <option value="<?= $status ?>" <?= $p->status_pesanan == $status ? 'selected' : '' ?>><?= $status ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                            <button type="submit" class="bg-blue-700 text-white px-2 py-1 rounded text-xs">Update</button>
                                        </form>
                                        <?php else: ?><span class="text-gray-400 text-xs">Dibatalkan - terkunci</span><?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php foreach ($pesanan as $p): ?>
                    <dialog id="detail-<?= (int)$p->id ?>" class="rounded-xl shadow-xl p-0 w-11/12 max-w-lg backdrop:bg-black/50">
                        <div class="p-5">
                            <div class="flex justify-between items-start gap-3">
                                <div><h2 class="text-xl font-bold">Detail Pesanan</h2><p class="text-sm text-gray-500"><?= html_escape($p->kode_pesanan) ?> - <?= html_escape($p->nama_pelanggan) ?></p></div>
                                <button type="button" onclick="this.closest('dialog').close()" class="text-gray-500 text-2xl leading-none" aria-label="Tutup">&times;</button>
                            </div>
                            <table class="w-full text-sm mt-4 border">
                                <thead class="bg-gray-100"><tr><th class="p-2 text-left">Menu yang dimasak</th><th class="p-2">Porsi</th><th class="p-2 text-right">Subtotal</th></tr></thead>
                                <tbody>
                                    <?php foreach ($p->detail as $item): ?>
                                    <tr class="border-t"><td class="p-2"><?= html_escape($item->nama_menu ? $item->nama_menu : 'Menu dihapus') ?></td><td class="p-2 text-center"><?= (int)$item->qty ?></td><td class="p-2 text-right">Rp <?= number_format($item->subtotal, 0, ',', '.') ?></td></tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                            <p class="text-right font-bold mt-3">Total: Rp <?= number_format($p->total_harga, 0, ',', '.') ?></p>
                        </div>
                    </dialog>
                    <?php endforeach; ?>
                </section>
            <?php elseif ($panel == 'laporan' && $role == 'kasir'): ?>
                <form action="<?= site_url('admin/laporan') ?>" method="get" class="no-print bg-white p-5 rounded-xl shadow mb-5">
                    <h2 class="text-lg font-bold text-gray-800 mb-3">Filter tanggal laporan</h2>
                    <div class="flex flex-col sm:flex-row sm:items-end gap-3">
                        <div><label for="tanggal_mulai" class="block text-sm text-gray-600 mb-1">Dari tanggal</label><input id="tanggal_mulai" type="date" name="tanggal_mulai" value="<?= html_escape($tanggal_mulai) ?>" required class="border rounded p-2"></div>
                        <div><label for="tanggal_akhir" class="block text-sm text-gray-600 mb-1">Sampai tanggal</label><input id="tanggal_akhir" type="date" name="tanggal_akhir" value="<?= html_escape($tanggal_akhir) ?>" required class="border rounded p-2"></div>
                        <button type="submit" class="bg-red-800 text-white px-4 py-2 rounded font-semibold">Tampilkan</button>
                        <a href="<?= site_url('admin/laporan') . '?tanggal_mulai=' . date('Y-m-d') . '&tanggal_akhir=' . date('Y-m-d') ?>" class="text-sm text-blue-700 underline">Hari ini</a>
                        <a href="<?= site_url('admin/laporan') . '?tanggal_mulai=' . date('Y-m-01') . '&tanggal_akhir=' . date('Y-m-t') ?>" class="text-sm text-blue-700 underline">Bulan ini</a>
                    </div>
                </form>
                <section class="print-area bg-white p-5 md:p-6 rounded-xl shadow">
                    <div class="mb-5">
                        <h2 class="text-xl font-bold">RM Padang - Siang Sore</h2>
                        <p class="text-sm text-gray-600">Laporan penjualan: <?= html_escape($tanggal_mulai) ?> s.d. <?= html_escape($tanggal_akhir) ?></p>
                        <p class="text-lg font-bold mt-2">Pendapatan pesanan selesai: Rp <?= number_format($pendapatan, 0, ',', '.') ?></p>
                        <p class="text-sm">Jumlah pesanan: <?= count($pesanan) ?></p>
                    </div>
                    <div class="no-print mb-4"><button type="button" onclick="window.print()" class="bg-blue-700 text-white px-4 py-2 rounded font-semibold">Cetak Laporan</button></div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left border">
                            <thead class="bg-gray-100"><tr><th class="p-3">Kode</th><th class="p-3">Pelanggan</th><th class="p-3">Tanggal</th><th class="p-3">Metode Bayar</th><th class="p-3">Total</th><th class="p-3">Status</th><th class="no-print p-3">Struk</th></tr></thead>
                            <tbody>
                                <?php if (empty($pesanan)): ?><tr><td colspan="7" class="p-4 text-center text-gray-500">Tidak ada pesanan pada rentang tanggal ini.</td></tr><?php endif; ?>
                                <?php foreach ($pesanan as $p): ?>
                                <tr class="border-t"><td class="p-3"><?= html_escape($p->kode_pesanan) ?></td><td class="p-3"><?= html_escape($p->nama_pelanggan) ?></td><td class="p-3"><?= html_escape($p->created_at) ?></td><td class="p-3"><?= html_escape($p->metode_bayar) ?></td><td class="p-3">Rp <?= number_format($p->total_harga, 0, ',', '.') ?></td><td class="p-3"><?= html_escape($p->status_pesanan) ?></td><td class="no-print p-3"><button type="button" onclick="cetakStrukKasir('receipt-<?= (int)$p->id ?>')" class="bg-gray-700 text-white px-2 py-1 rounded text-xs">Cetak Struk</button></td></tr>
                                <tr class="hidden"><td colspan="7"><div id="receipt-<?= (int)$p->id ?>">
                                    <div class="text-center border-b pb-3 mb-3"><h1 class="text-xl font-bold">RM Padang - Siang Sore</h1><p class="text-xs">Jl. Melati Raya No. 25, Kelurahan Sukamaju, Kecamatan Cendana, Kota Bandung, Jawa Barat 40123</p><p class="mt-2 font-semibold">STRUK PEMESANAN</p></div>
                                    <p>Kode: <?= html_escape($p->kode_pesanan) ?></p><p>Tanggal: <?= html_escape($p->created_at) ?></p><p>Pelanggan: <?= html_escape($p->nama_pelanggan) ?></p><p>Metode bayar: <?= html_escape($p->metode_bayar) ?></p>
                                    <table class="w-full border-collapse mt-4 text-sm"><thead><tr><th class="border-b py-2 text-left">Menu</th><th class="border-b py-2 text-center">Porsi</th><th class="border-b py-2 text-right">Subtotal</th></tr></thead><tbody>
                                        <?php foreach ($p->detail as $item): ?><tr><td class="py-2"><?= html_escape($item->nama_menu ? $item->nama_menu : 'Menu dihapus') ?></td><td class="py-2 text-center"><?= (int)$item->qty ?></td><td class="py-2 text-right">Rp <?= number_format($item->subtotal, 0, ',', '.') ?></td></tr><?php endforeach; ?>
                                    </tbody></table>
                                    <p class="text-right font-bold border-t pt-2">Total: Rp <?= number_format($p->total_harga, 0, ',', '.') ?></p><p class="text-center text-xs mt-6">Terima kasih atas pesanan Anda.</p>
                                </div></td></tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </section>
            <?php endif; ?>
        </main>
    </div>
    <div id="receipt-print-container" class="hidden"></div>
    <script>
        function cetakStrukKasir(receiptId) {
            const receipt = document.getElementById(receiptId);
            const target = document.getElementById('receipt-print-container');
            if (!receipt || !target) return;
            target.innerHTML = receipt.innerHTML;
            target.classList.remove('hidden');
            document.body.classList.add('printing-receipt');
            window.print();
        }
        window.addEventListener('afterprint', () => {
            const target = document.getElementById('receipt-print-container');
            if (target) {
                target.innerHTML = '';
                target.classList.add('hidden');
            }
            document.body.classList.remove('printing-receipt');
        });
    </script>
</body>
</html>
