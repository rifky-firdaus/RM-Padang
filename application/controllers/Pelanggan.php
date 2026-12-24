<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pelanggan extends CI_Controller {
    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') != 'pelanggan') {
            redirect('auth');
        }
        $this->load->model(['Menu_model', 'Pesanan_model']);
    }

    public function index() {
        $data['menu'] = $this->Menu_model->get_all();
        $data['pesanan'] = $this->Pesanan_model->get_by_user($this->session->userdata('user_id'));
        foreach ($data['pesanan'] as $pesanan) {
            $pesanan->detail = $this->Pesanan_model->get_detail_pesanan($pesanan->id);
        }
        $this->load->view('pelanggan/index', $data);
    }

    public function checkout() {
        $menu_ids = $this->input->post('menu_id');
        $qtys     = $this->input->post('qty');
        $metode   = $this->input->post('metode_bayar');
        $metode_valid = ['Tunai', 'QRIS', 'Transfer Bank'];
        if (!is_array($menu_ids) || !is_array($qtys) || !in_array($metode, $metode_valid, TRUE)) {
            $this->session->set_flashdata('error', 'Data pesanan tidak valid.');
            redirect('pelanggan');
        }

        $items = [];
        $total = 0;

        foreach ($menu_ids as $i => $id) {
            $qty = (int)$qtys[$i];
            if ($qty <= 0) continue;

            $m = $this->Menu_model->get_by_id($id);
            if ($m && $m->stok >= $qty) {
                $subtotal = $m->harga * $qty;
                $total += $subtotal;
                $items[] = [
                    'menu_id'  => $m->id,
                    'qty'      => $qty,
                    'subtotal' => $subtotal
                ];
            } else {
                $nama_menu = $m ? $m->nama_menu : 'menu yang dipilih';
                $this->session->set_flashdata('error', 'Stok ' . $nama_menu . ' tidak mencukupi atau menu tidak tersedia!');
                redirect('pelanggan');
            }
        }

        if (empty($items)) {
            $this->session->set_flashdata('error', 'Pilih minimal 1 menu!');
            redirect('pelanggan');
        }

        $data_pesanan = [
            'kode_pesanan'   => 'RM-' . strtoupper(substr(uniqid(), -5)),
            'user_id'        => $this->session->userdata('user_id'),
            'total_harga'    => $total,
            'metode_bayar'   => $metode,
            'status_pesanan' => 'Menunggu'
        ];

        if (!$this->Pesanan_model->buat_pesanan($data_pesanan, $items)) {
            $this->session->set_flashdata('error', 'Pesanan gagal dibuat. Silakan coba kembali.');
            redirect('pelanggan');
        }
        $this->session->set_flashdata('success', 'Pesanan berhasil dibuat! Kode: ' . $data_pesanan['kode_pesanan']);
        redirect('pelanggan');
    }

    public function upload_bukti($id) {
        $pesanan = $this->Pesanan_model->get_by_id($id);
        if (!$pesanan || $pesanan->user_id != $this->session->userdata('user_id') || $pesanan->metode_bayar != 'Transfer Bank') {
            $this->session->set_flashdata('error', 'Pesanan tidak valid untuk unggah bukti transfer.');
            redirect('pelanggan');
        }
        if ($pesanan->status_pesanan == 'Dibatalkan') {
            $this->session->set_flashdata('error', 'Bukti transfer tidak dapat diunggah untuk pesanan yang dibatalkan.');
            redirect('pelanggan');
        }
        if (empty($_FILES['bukti_transfer']['name'])) {
            $this->session->set_flashdata('error', 'Pilih file bukti transfer terlebih dahulu.');
            redirect('pelanggan');
        }

        $upload_path = FCPATH . 'uploads/bukti_pembayaran/';
        if (!is_dir($upload_path) && !mkdir($upload_path, 0755, TRUE) && !is_dir($upload_path)) {
            $this->session->set_flashdata('error', 'Folder penyimpanan bukti pembayaran tidak dapat dibuat.');
            redirect('pelanggan');
        }

        $this->load->library('upload', [
            'upload_path' => $upload_path,
            'allowed_types' => 'jpg|jpeg|png|pdf',
            'max_size' => 5120,
            'encrypt_name' => TRUE
        ]);
        if (!$this->upload->do_upload('bukti_transfer')) {
            $this->session->set_flashdata('error', strip_tags($this->upload->display_errors('', '')));
            redirect('pelanggan');
        }

        $file = $this->upload->data();
        $updated = $this->Pesanan_model->simpan_bukti_transfer($id, $file['file_name']);
        if (!$updated) {
            unlink($upload_path . $file['file_name']);
            $this->session->set_flashdata('error', 'Bukti transfer gagal disimpan.');
            redirect('pelanggan');
        }
        $this->session->set_flashdata('success', 'Bukti transfer berhasil diunggah.');
        redirect('pelanggan');
    }

    public function kirim_ulasan() {
        $id     = $this->input->post('pesanan_id');
        $rating = $this->input->post('rating');
        $ulasan = $this->input->post('ulasan', TRUE);
        $this->Pesanan_model->beri_ulasan($id, $rating, $ulasan);
        $this->session->set_flashdata('success', 'Terima kasih atas ulasannya!');
        redirect('pelanggan');
    }

    public function batal($id) {
        $pesanan = $this->Pesanan_model->get_by_id($id);

        // Pastikan pesanan ada, milik user yang sedang login, dan status masih Menunggu
        if ($pesanan && $pesanan->user_id == $this->session->userdata('user_id') && $pesanan->status_pesanan == 'Menunggu') {
            if ($this->Pesanan_model->batalkan_pesanan($id)) {
                $this->session->set_flashdata('success', 'Pesanan ' . $pesanan->kode_pesanan . ' berhasil dibatalkan dan stok telah dikembalikan.');
            } else {
                $this->session->set_flashdata('error', 'Pesanan tidak dapat dibatalkan. Silakan muat ulang halaman.');
            }
        } else {
            $this->session->set_flashdata('error', 'Pesanan tidak dapat dibatalkan karena sudah diproses dapur atau selesai.');
        }
        redirect('pelanggan');
    }

}