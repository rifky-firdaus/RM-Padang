<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Masuk - RM Padang - Siang Sore</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-amber-50 min-h-screen flex flex-col">
    <main class="flex flex-1 w-full items-center justify-center p-4">
    <div class="bg-white p-8 rounded-xl shadow-md w-full max-w-md border-t-4 border-red-800">
        <h2 class="text-2xl font-bold text-center text-red-900 mb-6">RM Padang - Siang Sore</h2>
        <?php if($this->session->flashdata('success')): ?>
            <div class="bg-green-100 text-green-800 p-3 rounded mb-4 text-sm"><?= $this->session->flashdata('success') ?></div>
        <?php endif; ?>
        <?php if($this->session->flashdata('error')): ?>
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm"><?= $this->session->flashdata('error') ?></div>
        <?php endif; ?>
        <form action="<?= site_url('auth/login_process') ?>" method="post" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Email</label>
                <input type="email" name="email" required class="w-full border rounded-lg p-2.5 mt-1" placeholder="kasir@padang.com">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Password</label>
                <input type="password" name="password" required class="w-full border rounded-lg p-2.5 mt-1" placeholder="Password akun Anda">
            </div>
            <button type="submit" class="w-full bg-red-800 hover:bg-red-900 text-white font-semibold py-2.5 rounded-lg">Masuk</button>
        </form>
        <p class="text-sm text-center text-gray-600 mt-4">Belum punya akun? <a href="<?= site_url('auth/register') ?>" class="text-red-800 font-semibold underline">Buat akun</a></p>
        <p class="text-xs text-gray-500 mt-4 text-center">Akun dapur dan kasir telah disiapkan secara terpisah.</p>
    </div>
    </main>
    <footer class="bg-red-950 text-white text-center p-3 w-full text-xs">
        Jl. Melati Raya No. 25, Kelurahan Sukamaju, Kecamatan Cendana, Kota Bandung, Jawa Barat 40123
    </footer>
</body>
</html>