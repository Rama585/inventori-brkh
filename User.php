<?php
defined('BASEPATH') or exit('No direct script access allowed');

class User extends CI_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->load->model('user_m');
        $this->load->library('form_validation');

        // Cek login
        if (!$this->session->userdata('username')) {
            redirect('auth');
        }

        // Cek level admin
        if (strtolower($this->session->userdata('level')) !== 'admin') {
            redirect('dashboard');
        }
    }

    public function index()
    {
        $data['data'] = $this->user_m->tampil_data()->result();

        $this->load->view('templates/head/tabel');
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('master/user/user_data', $data);
        $this->load->view('templates/footer/tabel');
    }

    public function profile()
    {
        $data['title'] = 'My Profile';
        $data['data'] = $this->user_m->tampil_data()->result();

        $this->load->view('templates/head/dashboard');
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('master/user/profile', $data);
        $this->load->view('templates/footer/dashboard');
    }

    public function add()
    {
        $this->load->view('templates/head/dashboard');
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('master/user/user_form_add');
        $this->load->view('templates/footer/dashboard');
    }

    public function tambah_aksi()
    {
        $data = [
            'username' => $this->input->post('username'),
            'password' => md5($this->input->post('password')),
            'email'    => $this->input->post('email'),
            'level'    => strtolower($this->input->post('level')),
            'blokir'   => strtoupper($this->input->post('blokir'))
        ];

        $this->user_m->insert($data, 'user');
        $this->session->set_flashdata(
            'message',
            '<div class="alert alert-success alert-dismissible fade show" role="alert">
        Data user berhasil di tambahkan
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>'
        );
        $this->session->mark_as_flash('message');
        redirect('user');
    }

    public function update($id)
    {
        $data['user'] = $this->user_m->edit_data(['user_id' => $id], 'user')->result();

        $this->load->view('templates/head/dashboard');
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('master/user/user_form_edit', $data);
        $this->load->view('templates/footer/dashboard');
    }

    public function update_aksi()
    {
        $user_id = $this->input->post('user_id');
        $password = $this->input->post('password');

        $data = [
            'username' => $this->input->post('username'),
            'email'    => $this->input->post('email'),
            'level'    => strtolower($this->input->post('level')),
            'blokir'   => strtoupper($this->input->post('blokir'))
        ];

        if (!empty($password)) {
            $data['password'] = md5($password);
        }

        $this->user_m->update_data(['user_id' => $user_id], $data, 'user');

        $this->session->set_flashdata(
            'message',
            '<div class="alert alert-success alert-dismissible fade show" role="alert">
        Data user berhasil di ubah
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>'
        );
        $this->session->mark_as_flash('message');
        redirect('user');
    }

    public function delete($id)
    {
        $this->user_m->hapus_data(['user_id' => $id], 'user');
        $this->session->set_flashdata(
            'message',
            '<div class="alert alert-danger alert-dismissible fade show" role="alert">
        Data user berhasil di hapus
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>'
        );
        $this->session->mark_as_flash('message');
        redirect('user');
    }
}
