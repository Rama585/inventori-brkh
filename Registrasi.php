<?php

/**
 * 
 */
class Registrasi extends CI_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->load->model('m_registrasi');

        if (!$this->session->userdata('username')) {
            redirect('auth');
        }

        if (strtolower($this->session->userdata('level')) !== 'admin') {
            redirect('dashboard');
        }
    }

    function index()
    {
        $this->load->view('templates/head');
        $this->load->view('registrasi/registrasi');
        $this->load->view('templates/switcher');
        $this->load->view('registrasi/footer');
    }

    public function tambah_aksi()
    {
        $data = [
            'username' => $this->input->post('username'),
            'password' => sha1($this->input->post('password')),
            'name'     => $this->input->post('name'),
            'level'    => strtolower($this->input->post('level'))
        ];

        $this->m_registrasi->input_data($data, 'user');

        redirect('registrasi');
    }
}
