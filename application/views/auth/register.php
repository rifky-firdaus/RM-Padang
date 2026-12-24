<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Buat Akun - RM Padang - Siang Sore</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-amber-50 min-h-screen flex flex-col">
    <div class="flex flex-1 w-full items-center justify-center p-4">
    <main class="bg-white p-8 rounded-xl shadow-md w-full max-w-md border-t-4 border-red-800">
        <h1 class="text-2xl font-bold text-center text-red-900 mb-6">Buat Akun Pelanggan</h1>
        <?php if ($this->session->flashdata('error')): ?>
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm"><?= $this->session->flashdata('error') ?></div>
        <?php endif; ?>
        <?= validation_errors('<div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm">', '</div>') ?>
        <form action="<?= site_url('auth/register_process') ?>" method="post" class="space-y-4">
            <div>
                <label for="nama" class="block text-sm font-medium text-gray-700">Nama</label>
                <input id="nama" type="text" name="nama" value="<?= set_value('nama') ?>" required maxlength="100" class="w-full border rounded-lg p-2.5 mt-1">
            </div>
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                <input id="email" type="email" name="email" value="<?= set_value('email') ?>" required maxlength="100" class="w-full border rounded-lg p-2.5 mt-1">
            </div>
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700">Password (minimal 6 karakter)</label>
                <input id="password" type="password" name="password" required minlength="6" class="w-full border rounded-lg p-2.5 mt-1">
            </div>
            <div>
                <label for="password_confirm" class="block text-sm font-medium text-gray-700">Konfirmasi password</label>
                <input id="password_confirm" type="password" name="password_confirm" required minlength="6" class="w-full border rounded-lg p-2.5 mt-1">
            </div>
            <button type="submit" class="w-full bg-red-800 hover:bg-red-900 text-white font-semibold py-2.5 rounded-lg">Buat Akun</button>
        </form>
        <p class="text-sm text-center text-gray-600 mt-4">Sudah punya akun? <a href="<?= site_url('auth') ?>" class="text-red-800 font-semibold underline">Masuk</a></p>
    </main>
    </div>
    <footer class="bg-red-950 text-white text-center p-3 w-full text-xs">
        Jl. Melati Raya No. 25, Kelurahan Sukamaju, Kecamatan Cendana, Kota Bandung, Jawa Barat 40123
    </footer>
</body>
</html>
