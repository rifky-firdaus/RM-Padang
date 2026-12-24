<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pesanan_model extends CI_Model {
    public function buat_pesanan($data_pesanan, $items) {
        $this->db->trans_start(); // Transaksi DB agar stok & pesanan konsisten

        $this->db->insert('pesanan', $data_pesanan);
        $pesanan_id = $this->db->insert_id();

        foreach ($items as $item) {
            $detail = [
                'pesanan_id' => $pesanan_id,
                'menu_id'    => $item['menu_id'],
                'qty'        => $item['qty'],
                'subtotal'   => $item['subtotal']
            ];
            $this->db->insert('detail_pesanan', $detail);

            // Kurangi stok otomatis (Integrasi Modul Pemesanan -> Inventori)
            $this->db->set('stok', 'stok - ' . (int)$item['qty'], FALSE)
                     ->where('id', $item['menu_id'])
                     ->update('menu');
        }

        $this->db->trans_complete();
        return $this->db->trans_status();
    }

    public function get_all_pesanan() {
        $this->db->select('pesanan.*, users.nama as nama_pelanggan');
        $this->db->from('pesanan');
        $this->db->join('users', 'users.id = pesanan.user_id');
        $this->db->order_by('pesanan.created_at', 'DESC');
        return $this->db->get()->result();
    }

    public function get_by_user($user_id) {
        return $this->db->where('user_id', $user_id)
                        ->order_by('created_at', 'DESC')
                        ->get('pesanan')->result();
    }

    public function get_pesanan_by_rentang($tanggal_mulai, $tanggal_akhir) {
        $this->db->select('pesanan.*, users.nama as nama_pelanggan');
        $this->db->from('pesanan');
        $this->db->join('users', 'users.id = pesanan.user_id');
        $this->db->where('pesanan.created_at >=', $tanggal_mulai . ' 00:00:00');
        $this->db->where('pesanan.created_at <', date('Y-m-d', strtotime($tanggal_akhir . ' +1 day')) . ' 00:00:00');
        $this->db->order_by('pesanan.created_at', 'DESC');
        return $this->db->get()->result();
    }

    public function get_detail_pesanan($pesanan_id) {
        return $this->db->select('detail_pesanan.qty, detail_pesanan.subtotal, menu.nama_menu')
                        ->from('detail_pesanan')
                        ->join('menu', 'menu.id = detail_pesanan.menu_id', 'left')
                        ->where('detail_pesanan.pesanan_id', $pesanan_id)
                        ->get()->result();
    }

    public function get_total_pendapatan($tanggal_mulai, $tanggal_akhir) {
        $this->db->select_sum('total_harga');
        $this->db->where('status_pesanan', 'Selesai');
        $this->db->where('created_at >=', $tanggal_mulai . ' 00:00:00');
        $this->db->where('created_at <', date('Y-m-d', strtotime($tanggal_akhir . ' +1 day')) . ' 00:00:00');
        $row = $this->db->get('pesanan')->row();
        return $row->total_harga ?? 0;
    }

    public function update_status($id, $status) {
        $updated = $this->db->where('id', $id)
                            ->where('status_pesanan !=', 'Dibatalkan')
                            ->update('pesanan', ['status_pesanan' => $status]);
        return $updated && $this->db->affected_rows() > 0;
    }

    public function beri_ulasan($id, $rating, $ulasan) {
        return $this->db->where('id', $id)->update('pesanan', [
            'rating' => $rating,
            'ulasan' => $ulasan
        ]);
    }

    public function batalkan_pesanan($id) {
        $this->db->trans_start();
        $pesanan = $this->db->query('SELECT status_pesanan FROM pesanan WHERE id = ? FOR UPDATE', [$id])->row();
        if (!$pesanan || $pesanan->status_pesanan == 'Dibatalkan') {
            $this->db->trans_complete();
            return FALSE;
        }

        // Ambil detail item pesanan yang akan dibatalkan
        $details = $this->db->get_where('detail_pesanan', ['pesanan_id' => $id])->result();

        // Kembalikan stok masing-masing menu (Integrasi Pembatalan -> Inventori)
        foreach ($details as $d) {
            $this->db->set('stok', 'stok + ' . (int)$d->qty, FALSE)
                     ->where('id', $d->menu_id)
                     ->update('menu');
        }

        // Ubah status pesanan menjadi Dibatalkan
        $this->db->where('id', $id)->update('pesanan', ['status_pesanan' => 'Dibatalkan']);

        $this->db->trans_complete();
        return $this->db->trans_status();
    }

    public function simpan_bukti_transfer($id, $filename) {
        $updated = $this->db->where('id', $id)
                            ->where('metode_bayar', 'Transfer Bank')
                            ->where('status_pesanan !=', 'Dibatalkan')
                            ->update('pesanan', ['bukti_transfer' => $filename]);
        return $updated && $this->db->affected_rows() > 0;
    }

    public function get_by_id($id) {
        return $this->db->get_where('pesanan', ['id' => $id])->row();
    }

}