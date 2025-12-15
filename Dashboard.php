<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        // Cek apakah sudah login
        if (!isset($this->session->userdata['username'])) {
            $this->session->set_flashdata(
                'Pesan',
                '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <small>Anda Belum Login! (Silahkan Login untuk mengakses halaman ini)</small>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>'
            );
            redirect('auth');
        }

        // Load model
        $this->load->model('user_m');
    }

    public function index()
    {
        $data['barang']       = $this->user_m->data_barang();
        $data['totalbarang']  = $this->user_m->totalbarang();
        $data['barangmasuk']  = $this->user_m->barangmasuk();
        $data['barangkeluar'] = $this->user_m->barangkeluar();
        $data['user']         = $this->user_m->user();

        $this->load->view('templates/head/dashboard');
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('templates/dashboard', $data);
        $this->load->view('templates/footer/dashboard');
    }

    // Dashboard khusus user (non-admin)
    public function user()
    {
        $data['barang']       = $this->user_m->data_barang();
        $data['totalbarang']  = $this->user_m->totalbarang();
        $data['barangmasuk']  = $this->user_m->barangmasuk();
        $data['barangkeluar'] = $this->user_m->barangkeluar();
        $data['user']         = $this->user_m->user();

        $this->load->view('templates/head/dashboard');
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('templates/dashboard', $data);
        $this->load->view('templates/footer/dashboard');
    }

    // Di Dashboard Controller
    public function cleanup_session()
    {
        // Hapus semua flashdata
        $this->session->unset_userdata('message');
        $this->session->unset_userdata('error');
        $this->session->unset_userdata('success');
        $this->session->unset_userdata('warning');
        $this->session->unset_userdata('info');

        // Redirect ke dashboard
        redirect('dashboard');
    }

    public function clear_flash()
    {
        // Clear SEMUA flashdata dan session data notifikasi
        $flash_keys = [
            'message',
            'message_success',
            'message_edit',
            'success',
            'error',
            'warning',
            'info'
        ];

        foreach ($flash_keys as $key) {
            $this->session->unset_userdata($key);
        }

        // Response JSON sederhana
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(['status' => 'success', 'message' => 'Flashdata cleared']));
    }

    // Tambahkan link logout atau cleanup di navbar
}
