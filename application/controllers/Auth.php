<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('Auth_model');
    }

    public function index() {
        if ($this->session->userdata('logged_in')) {
            $this->redirect_by_role();
        }
        $this->load->view('auth/login');
    }

    public function register() {
        if ($this->session->userdata('logged_in')) {
            $this->redirect_by_role();
        }
        $this->load->view('auth/register');
    }

    public function register_process() {
        $this->form_validation->set_rules('nama', 'Nama', 'required|trim|max_length[100]');
        $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email|max_length[100]');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
        $this->form_validation->set_rules('password_confirm', 'Konfirmasi password', 'required|matches[password]');

        if (!$this->form_validation->run()) {
            $this->load->view('auth/register');
            return;
        }

        $email = $this->input->post('email', TRUE);
        if ($this->Auth_model->get_user_by_email($email)) {
            $this->session->set_flashdata('error', 'Email tersebut sudah terdaftar.');
            redirect('auth/register');
        }

        $registered = $this->Auth_model->register([
            'nama' => $this->input->post('nama', TRUE),
            'email' => $email,
            'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
            'role' => 'pelanggan'
        ]);

        if (!$registered) {
            $this->session->set_flashdata('error', 'Akun gagal dibuat. Silakan coba lagi.');
            redirect('auth/register');
        }

        $this->session->set_flashdata('success', 'Akun berhasil dibuat. Silakan masuk.');
        redirect('auth');
    }

    public function login_process() {
        $email    = $this->input->post('email', TRUE);
        $password = $this->input->post('password');
        $user     = $this->Auth_model->get_user_by_email($email);
        $password_valid = $user && is_string($password) && (
            password_verify($password, $user->password) ||
            hash_equals((string)$user->password, $password)
        );

        if ($password_valid) {
            $sess = [
                'user_id'   => $user->id,
                'nama'      => $user->nama,
                'role'      => $user->role,
                'logged_in' => TRUE
            ];
            $this->session->set_userdata($sess);
            $this->redirect_by_role($user->role);
        } else {
            $this->session->set_flashdata('error', 'Email atau password salah!');
            redirect('auth');
        }
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('auth');
    }

    private function redirect_by_role($role = NULL) {
        if ($role === NULL) {
            $role = $this->session->userdata('role');
        }
        if ($role == 'admin') {
            redirect('admin');
        } elseif ($role == 'dapur') {
            redirect('admin/antrean');
        } elseif ($role == 'kasir') {
            redirect('admin/laporan');
        } else {
            redirect('pelanggan');
        }
    }
}