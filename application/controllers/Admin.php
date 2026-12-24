<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {
    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
        $role = $this->session->userdata('role');
        if (!in_array($role, ['admin', 'dapur', 'kasir'], TRUE)) {
            redirect('pelanggan');
        }
        $this->load->model(['Menu_model', 'Pesanan_model']);
    }

    public function index() {
        if ($this->session->userdata('role') == 'dapur') {
            redirect('admin/antrean');
            return;
        }
        if ($this->session->userdata('role') == 'kasir') {
            redirect('admin/laporan');
            return;
        }

        $data['panel'] = 'dashboard';
        $data['jumlah_menu'] = count($this->Menu_model->get_all());
        $this->load->view('admin/dashboard', $data);
    }

    public function antrean() {
        if (!$this->require_role('dapur')) {
            return;
        }

        $data['panel'] = 'antrean';
        $data['pesanan'] = $this->Pesanan_model->get_all_pesanan();
        foreach ($data['pesanan'] as $pesanan) {
            $pesanan->detail = $this->Pesanan_model->get_detail_pesanan($pesanan->id);
        }
        $this->load->view('admin/dashboard', $data);
    }

    public function menu() {
        if (!$this->require_role('admin')) {
            return;
        }

        $data['panel'] = 'menu';
        $data['menu'] = $this->Menu_model->get_all();
        $this->load->view('admin/dashboard', $data);
    }

    public function laporan() {
        if (!$this->require_role('kasir')) {
            return;
        }

        $tanggal_mulai = $this->input->get('tanggal_mulai', TRUE);
        $tanggal_akhir = $this->input->get('tanggal_akhir', TRUE);
        $periode = $this->input->get('periode', TRUE);
        if ($tanggal_mulai === NULL && $tanggal_akhir === NULL && $periode == 'bulanan') {
            $tanggal_mulai = date('Y-m-01');
            $tanggal_akhir = date('Y-m-t');
        } elseif ($tanggal_mulai === NULL && $tanggal_akhir === NULL && ($periode === NULL || $periode == 'harian')) {
            $tanggal_mulai = date('Y-m-d');
            $tanggal_akhir = $tanggal_mulai;
        } elseif (!$this->tanggal_valid($tanggal_mulai) || !$this->tanggal_valid($tanggal_akhir) || $tanggal_mulai > $tanggal_akhir) {
            $this->session->set_flashdata('error', 'Pilih rentang tanggal yang valid. Tanggal mulai harus sebelum atau sama dengan tanggal akhir.');
            redirect('admin/laporan');
            return;
        }

        $data['panel'] = 'laporan';
        $data['tanggal_mulai'] = $tanggal_mulai;
        $data['tanggal_akhir'] = $tanggal_akhir;
        $data['pesanan'] = $this->Pesanan_model->get_pesanan_by_rentang($tanggal_mulai, $tanggal_akhir);
        foreach ($data['pesanan'] as $pesanan) {
            $pesanan->detail = $this->Pesanan_model->get_detail_pesanan($pesanan->id);
        }
        $data['pendapatan'] = $this->Pesanan_model->get_total_pendapatan($tanggal_mulai, $tanggal_akhir);
        $this->load->view('admin/dashboard', $data);
    }

    public function tambah_menu() {
        if (!$this->require_role('admin')) {
            return;
        }

        $this->form_validation->set_rules('nama_menu', 'Nama Menu', 'required|trim|max_length[100]');
        $this->form_validation->set_rules('kategori', 'Kategori', 'required|in_list[Lauk Utama,Sayur,Minuman,Paket]');
        $this->form_validation->set_rules('harga', 'Harga', 'required|integer|greater_than_equal_to[0]');
        $this->form_validation->set_rules('stok', 'Stok', 'required|integer|greater_than_equal_to[0]');
        if (!$this->form_validation->run()) {
            $this->session->set_flashdata('error', trim(strip_tags(validation_errors('', ' '))));
            redirect('admin/menu');
            return;
        }

        $gambar = 'default.jpg';
        $nama_file_gambar = NULL;
        if (!empty($_FILES['gambar']['name'])) {
            $upload_path = FCPATH . 'assets' . DIRECTORY_SEPARATOR . 'img' . DIRECTORY_SEPARATOR . 'menu' . DIRECTORY_SEPARATOR;
            if (!is_dir($upload_path) && !mkdir($upload_path, 0755, TRUE) && !is_dir($upload_path)) {
                $this->session->set_flashdata('error', 'Folder penyimpanan gambar menu tidak dapat dibuat.');
                redirect('admin/menu');
                return;
            }

            $config = [
                'upload_path' => $upload_path,
                'allowed_types' => 'jpg|jpeg|png|webp',
                'max_size' => 2048,
                'encrypt_name' => TRUE
            ];
            $this->load->library('upload', $config);
            if (!$this->upload->do_upload('gambar')) {
                $this->session->set_flashdata('error', strip_tags($this->upload->display_errors('', '')));
                redirect('admin/menu');
                return;
            }
            $file = $this->upload->data();
            $gambar = $file['file_name'];
            $nama_file_gambar = $upload_path . $gambar;
        }

        $inserted = $this->Menu_model->insert([
            'nama_menu' => $this->input->post('nama_menu', TRUE),
            'kategori'  => $this->input->post('kategori', TRUE),
            'harga'     => $this->input->post('harga', TRUE),
            'stok'      => $this->input->post('stok', TRUE),
            'gambar'    => $gambar
        ]);
        if (!$inserted) {
            if ($nama_file_gambar !== NULL && is_file($nama_file_gambar)) {
                unlink($nama_file_gambar);
            }
            $this->session->set_flashdata('error', 'Menu gagal disimpan ke database.');
            redirect('admin/menu');
            return;
        }

        $this->session->set_flashdata('success', 'Menu berhasil ditambahkan!');
        redirect('admin/menu');
    }

    public function update_menu() {
        if (!$this->require_role('admin')) {
            return;
        }

        $id = $this->input->post('id', TRUE);
        $menu = $this->Menu_model->get_by_id($id);
        if (!$menu) {
            $this->session->set_flashdata('error', 'Menu tidak ditemukan.');
            redirect('admin/menu');
            return;
        }

        $this->form_validation->set_rules('id', 'ID Menu', 'required|integer|greater_than[0]');
        $this->form_validation->set_rules('nama_menu', 'Nama Menu', 'required|trim|max_length[100]');
        $this->form_validation->set_rules('kategori', 'Kategori', 'required|in_list[Lauk Utama,Sayur,Minuman,Paket]');
        $this->form_validation->set_rules('harga', 'Harga', 'required|integer|greater_than_equal_to[0]');
        $this->form_validation->set_rules('stok', 'Stok', 'required|integer|greater_than_equal_to[0]');
        if (!$this->form_validation->run()) {
            $this->session->set_flashdata('error', trim(strip_tags(validation_errors('', ' '))));
            redirect('admin/menu');
            return;
        }

        $changes = [
            'nama_menu' => $this->input->post('nama_menu', TRUE),
            'kategori' => $this->input->post('kategori', TRUE),
            'harga' => $this->input->post('harga', TRUE),
            'stok' => $this->input->post('stok', TRUE)
        ];
        $upload_path = FCPATH . 'assets' . DIRECTORY_SEPARATOR . 'img' . DIRECTORY_SEPARATOR . 'menu' . DIRECTORY_SEPARATOR;
        $new_image_path = NULL;
        if (!empty($_FILES['gambar']['name'])) {
            if (!is_dir($upload_path) && !mkdir($upload_path, 0755, TRUE) && !is_dir($upload_path)) {
                $this->session->set_flashdata('error', 'Folder penyimpanan gambar menu tidak dapat dibuat.');
                redirect('admin/menu');
                return;
            }

            $this->load->library('upload', [
                'upload_path' => $upload_path,
                'allowed_types' => 'jpg|jpeg|png|webp',
                'max_size' => 2048,
                'encrypt_name' => TRUE
            ]);
            if (!$this->upload->do_upload('gambar')) {
                $this->session->set_flashdata('error', strip_tags($this->upload->display_errors('', '')));
                redirect('admin/menu');
                return;
            }
            $file = $this->upload->data();
            $changes['gambar'] = $file['file_name'];
            $new_image_path = $upload_path . $file['file_name'];
        }

        if (!$this->Menu_model->update($id, $changes)) {
            if ($new_image_path !== NULL && is_file($new_image_path)) {
                unlink($new_image_path);
            }
            $this->session->set_flashdata('error', 'Perubahan menu gagal disimpan.');
            redirect('admin/menu');
            return;
        }

        if ($new_image_path !== NULL && !empty($menu->gambar) && $menu->gambar != 'default.jpg') {
            $old_image_path = $upload_path . basename($menu->gambar);
            if (is_file($old_image_path)) {
                unlink($old_image_path);
            }
        }
        $this->session->set_flashdata('success', 'Menu berhasil diperbarui.');
        redirect('admin/menu');
    }

    public function update_stok() {
        if (!$this->require_role('admin')) {
            return;
        }
        $id   = $this->input->post('id');
        $stok = $this->input->post('stok');
        $this->Menu_model->update($id, ['stok' => $stok]);
        $this->session->set_flashdata('success', 'Stok berhasil diperbarui!');
        redirect('admin/menu');
    }

    public function hapus_menu($id) {
        if (!$this->require_role('admin')) {
            return;
        }
        $this->Menu_model->delete($id);
        $this->session->set_flashdata('success', 'Menu berhasil dihapus!');
        redirect('admin/menu');
    }

    public function update_status_pesanan() {
        if (!$this->require_role('dapur')) {
            return;
        }
        $id = $this->input->post('id');
        $status = $this->input->post('status_pesanan');
        $pesanan = $this->Pesanan_model->get_by_id($id);

        if (!$pesanan) {
            $this->session->set_flashdata('error', 'Pesanan tidak ditemukan.');
            redirect('admin/antrean');
        }
        if ($pesanan->status_pesanan == 'Dibatalkan') {
            $this->session->set_flashdata('error', 'Pesanan yang sudah dibatalkan tidak dapat diubah.');
            redirect('admin/antrean');
        }
        if ($status == $pesanan->status_pesanan) {
            $this->session->set_flashdata('success', 'Status pesanan tidak berubah.');
            redirect('admin/antrean');
        }

        $status_valid = ['Menunggu', 'Diproses Dapur', 'Siap Diantar', 'Selesai', 'Dibatalkan'];
        if (!in_array($status, $status_valid, TRUE)) {
            $this->session->set_flashdata('error', 'Status pesanan tidak valid.');
            redirect('admin/antrean');
        }

        if ($status == 'Dibatalkan') {
            $updated = $this->Pesanan_model->batalkan_pesanan($id);
            $message = 'Pesanan ' . $pesanan->kode_pesanan . ' dibatalkan dan stok dikembalikan.';
        } else {
            $updated = $this->Pesanan_model->update_status($id, $status);
            $message = 'Status pesanan diperbarui ke: ' . $status;
        }
        $this->session->set_flashdata($updated ? 'success' : 'error', $updated ? $message : 'Status pesanan gagal diperbarui.');
        redirect('admin/antrean');
    }

    private function require_role($role) {
        if ($this->session->userdata('role') == $role) {
            return TRUE;
        }
        $this->session->set_flashdata('error', 'Anda tidak memiliki akses ke halaman tersebut.');
        if ($this->session->userdata('role') == 'dapur') {
            redirect('admin/antrean');
        } elseif ($this->session->userdata('role') == 'kasir') {
            redirect('admin/laporan');
        } else {
            redirect('admin');
        }
        return FALSE;
    }

    private function tanggal_valid($tanggal) {
        if (!is_string($tanggal) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
            return FALSE;
        }
        $hasil = DateTime::createFromFormat('!Y-m-d', $tanggal);
        return $hasil && $hasil->format('Y-m-d') === $tanggal;
    }
}
