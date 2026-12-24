<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pelanggan - RM Padang - Siang Sore</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            body * { visibility: hidden !important; }
            #print-container, #print-container * { visibility: visible !important; }
            #print-container { display: block !important; position: fixed; inset: 0; width: 100%; padding: 20px; background: white; }
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <nav class="bg-red-800 text-white p-4 flex justify-between items-center shadow">
        <h1 class="font-bold text-lg">RM Padang - Siang Sore — Pelanggan</h1>
        <div>
            <span class="mr-4 text-sm">Halo, <?= $this->session->userdata('nama') ?></span>
            <a href="<?= site_url('logout') ?>" class="bg-amber-500 px-3 py-1 rounded text-sm font-semibold">Logout</a>
        </div>
    </nav>

    <div class="max-w-6xl mx-auto p-6 space-y-8">
        <?php if($this->session->flashdata('success')): ?>
            <div class="bg-green-100 text-green-800 p-3 rounded"><?= $this->session->flashdata('success') ?></div>
        <?php endif; ?>
        <?php if($this->session->flashdata('error')): ?>
            <div class="bg-red-100 text-red-800 p-3 rounded"><?= $this->session->flashdata('error') ?></div>
        <?php endif; ?>

        <!-- Modul Pemesanan -->
        <form action="<?= site_url('pelanggan/checkout') ?>" method="post" class="bg-white p-6 rounded-xl shadow">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Pilih Menu & Pesan</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                <?php foreach($menu as $m): ?>
                <div class="border rounded-lg p-4 flex flex-col justify-between">
                    <div>
                        <?php $gambar_menu = !empty($m->gambar) ? basename($m->gambar) : 'default.jpg'; ?>
                        <img src="<?= base_url('assets/img/menu/' . rawurlencode($gambar_menu)) ?>" alt="<?= html_escape($m->nama_menu) ?>" class="w-full h-40 object-cover rounded-lg mb-3">
                        <span class="text-xs bg-amber-100 text-amber-800 px-2 py-0.5 rounded"><?= $m->kategori ?></span>
                        <h3 class="font-bold text-lg mt-1"><?= $m->nama_menu ?></h3>
                        <p class="text-red-700 font-semibold">Rp <?= number_format($m->harga, 0, ',', '.') ?></p>
                        <p class="text-xs text-gray-500">Stok tersedia: <?= $m->stok ?></p>
                    </div>
                    <div class="mt-3 flex items-center gap-2">
                        <input type="hidden" name="menu_id[]" value="<?= $m->id ?>">
                        <label class="text-sm">Qty:</label>
                        <input type="number" name="qty[]" value="0" min="0" max="<?= $m->stok ?>" class="border rounded w-20 p-1 text-center">
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="flex items-center gap-4 border-t pt-4">
                <select name="metode_bayar" class="border rounded p-2">
                    <option value="QRIS">QRIS</option>
                    <option value="Transfer Bank">Transfer Bank</option>
                    <option value="Tunai">Tunai</option>
                </select>
                <button type="submit" class="bg-red-800 text-white px-6 py-2 rounded font-semibold hover:bg-red-900">Checkout Pesanan</button>
            </div>
            <div id="rekening-transfer" class="hidden mt-4 rounded border border-blue-200 bg-blue-50 p-4 text-sm text-blue-900">
                <strong>Pembayaran Transfer Bank BCA</strong><br>
                Nomor rekening: <strong>1234567890</strong><br>
                Atas nama: RM Padang - Siang Sore. Unggah bukti transfer setelah pesanan dibuat.
            </div>
        </form>

        <!-- Modul Lacak Pesanan & Ulasan -->
        <div class="bg-white p-6 rounded-xl shadow">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Lacak Pesanan Saya</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left border">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-3">Kode</th>
                            <th class="p-3">Total</th>
                            <th class="p-3">Metode</th>
                            <th class="p-3">Status</th>
                            <th class="p-3">Bukti Transfer</th>
                            <th class="p-3">Aksi / Ulasan / Struk</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($pesanan as $p): ?>
                        <tr class="border-t">
                            <td class="p-3 font-semibold"><?= $p->kode_pesanan ?></td>
                            <td class="p-3">Rp <?= number_format($p->total_harga, 0, ',', '.') ?></td>
                            <td class="p-3"><?= $p->metode_bayar ?></td>
                            <td class="p-3">
                                <?php if($p->status_pesanan == 'Dibatalkan'): ?>
                                    <span class="bg-red-100 text-red-700 px-2 py-1 rounded text-xs font-semibold">Dibatalkan</span>
                                <?php else: ?>
                                    <?php $status_steps = ['Menunggu', 'Diproses Dapur', 'Siap Diantar', 'Selesai']; ?>
                                    <?php $active_step = array_search($p->status_pesanan, $status_steps, TRUE); ?>
                                    <div class="flex items-start min-w-64" aria-label="Status: <?= html_escape($p->status_pesanan) ?>">
                                        <?php foreach ($status_steps as $step_index => $step): ?>
                                            <div class="flex flex-1 flex-col items-center text-center">
                                                <div class="flex w-full items-center">
                                                    <?php if ($step_index > 0): ?><span class="h-1 flex-1 <?= $step_index <= $active_step ? 'bg-green-600' : 'bg-gray-200' ?>"></span><?php endif; ?>
                                                    <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full text-xs font-bold <?= $step_index <= $active_step ? 'bg-green-600 text-white' : 'bg-gray-200 text-gray-600' ?>"><?= $step_index < $active_step ? '&#10003;' : ($step_index + 1) ?></span>
                                                    <?php if ($step_index < count($status_steps) - 1): ?><span class="h-1 flex-1 <?= $step_index < $active_step ? 'bg-green-600' : 'bg-gray-200' ?>"></span><?php endif; ?>
                                                </div>
                                                <span class="mt-1 px-1 text-[10px] leading-tight <?= $step_index == $active_step ? 'font-bold text-green-700' : 'text-gray-500' ?>"><?= html_escape($step) ?></span>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td class="p-3">
                                <?php if ($p->metode_bayar == 'Transfer Bank' && $p->status_pesanan != 'Dibatalkan'): ?>
                                    <?php if (!empty($p->bukti_transfer)): ?>
                                        <a class="text-blue-700 underline" href="<?= base_url('uploads/bukti_pembayaran/' . rawurlencode($p->bukti_transfer)) ?>" target="_blank" rel="noopener">Lihat bukti</a>
                                    <?php endif; ?>
                                    <form action="<?= site_url('pelanggan/upload_bukti/' . $p->id) ?>" method="post" enctype="multipart/form-data" class="mt-2">
                                        <input type="file" name="bukti_transfer" accept=".jpg,.jpeg,.png,.pdf" required class="block w-44 text-xs">
                                        <button type="submit" class="mt-1 bg-blue-700 text-white px-2 py-1 rounded text-xs"><?= empty($p->bukti_transfer) ? 'Unggah bukti' : 'Ganti bukti' ?></button>
                                    </form>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                            <td class="p-3">
                                <button type="button" onclick="cetakStruk('receipt-<?= (int)$p->id ?>')" class="mb-2 bg-gray-700 text-white px-2.5 py-1 rounded text-xs font-semibold">Cetak Struk</button><br>
                                <?php if($p->status_pesanan == 'Menunggu'): ?>
                                    <a href="<?= site_url('pelanggan/batal/'.$p->id) ?>" onclick="return confirm('Yakin ingin membatalkan pesanan <?= $p->kode_pesanan ?>?')" class="bg-red-600 hover:bg-red-700 text-white px-2.5 py-1 rounded text-xs font-semibold">Batalkan Pesanan</a>
                                <?php elseif($p->status_pesanan == 'Selesai' && !$p->rating): ?>
                                    <form action="<?= site_url('pelanggan/kirim_ulasan') ?>" method="post" class="flex gap-1">
                                        <input type="hidden" name="pesanan_id" value="<?= $p->id ?>">
                                        <select name="rating" class="border rounded text-xs p-1">
                                            <option value="5">⭐ 5</option>
                                            <option value="4">⭐ 4</option>
                                            <option value="3">⭐ 3</option>
                                        </select>
                                        <input type="text" name="ulasan" placeholder="Tulis ulasan..." class="border rounded text-xs p-1" required>
                                        <button type="submit" class="bg-amber-500 text-white px-2 py-1 rounded text-xs">Kirim</button>
                                    </form>
                                <?php elseif($p->rating): ?>
                                    <span>⭐ <?= $p->rating ?> - <?= $p->ulasan ?></span>
                                <?php else: ?>
                                    <span class="text-gray-400 text-xs">-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <tr class="hidden"><td colspan="6"><div id="receipt-<?= (int)$p->id ?>">
                            <div class="text-center border-b pb-3 mb-3">
                                <h1 class="text-xl font-bold">RM Padang - Siang Sore</h1>
                                <p class="text-xs">Jl. Melati Raya No. 25, Kelurahan Sukamaju, Kecamatan Cendana, Kota Bandung, Jawa Barat 40123</p>
                                <p class="mt-2 font-semibold">STRUK PEMESANAN</p>
                            </div>
                            <p>Kode: <?= html_escape($p->kode_pesanan) ?></p>
                            <p>Tanggal: <?= html_escape($p->created_at) ?></p>
                            <p>Pelanggan: <?= html_escape($this->session->userdata('nama')) ?></p>
                            <p>Metode bayar: <?= html_escape($p->metode_bayar) ?></p>
                            <table class="w-full border-collapse mt-4 text-sm">
                                <thead><tr><th class="border-b py-2 text-left">Menu</th><th class="border-b py-2 text-center">Porsi</th><th class="border-b py-2 text-right">Subtotal</th></tr></thead>
                                <tbody>
                                    <?php foreach ($p->detail as $item): ?>
                                    <tr><td class="py-2"><?= html_escape($item->nama_menu ? $item->nama_menu : 'Menu dihapus') ?></td><td class="py-2 text-center"><?= (int)$item->qty ?></td><td class="py-2 text-right">Rp <?= number_format($item->subtotal, 0, ',', '.') ?></td></tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                            <p class="text-right font-bold border-t pt-2">Total: Rp <?= number_format($p->total_harga, 0, ',', '.') ?></p>
                            <p class="text-center text-xs mt-6">Terima kasih atas pesanan Anda.</p>
                        </div></td></tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <footer class="bg-red-950 text-white text-center p-5 mt-8 text-sm">
        <strong>RM Padang - Siang Sore</strong><br>
        Jl. Melati Raya No. 25, Kelurahan Sukamaju, Kecamatan Cendana, Kota Bandung, Jawa Barat 40123
    </footer>
    <div id="print-container" class="hidden"></div>
    <script>
        const metodeBayar = document.querySelector('[name="metode_bayar"]');
        const rekeningTransfer = document.getElementById('rekening-transfer');
        const tampilkanRekening = () => rekeningTransfer.classList.toggle('hidden', metodeBayar.value !== 'Transfer Bank');
        metodeBayar.addEventListener('change', tampilkanRekening);
        tampilkanRekening();

        function cetakStruk(receiptId) {
            const struk = document.getElementById(receiptId);
            const printContainer = document.getElementById('print-container');
            if (!struk || !printContainer) {
                return;
            }
            printContainer.innerHTML = struk.innerHTML;
            printContainer.classList.remove('hidden');
            window.print();
        }
        window.addEventListener('afterprint', () => {
            const printContainer = document.getElementById('print-container');
            printContainer.innerHTML = '';
            printContainer.classList.add('hidden');
        });
    </script>
</body>
</html>