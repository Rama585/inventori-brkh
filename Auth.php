<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Auth extends CI_Controller
{

    public function index()
    {
        $this->load->view('templates/head/dashboard');
        $this->load->view('master/login');
    }

    public function proses_login()
    {
        $this->form_validation->set_rules('username', 'username', 'required');
        $this->form_validation->set_rules('password', 'password', 'required');

        if ($this->form_validation->run() == FALSE) {

            $this->load->view('templates/head/dashboard');
            $this->load->view('master/login');
        } else {

            $username = $this->input->post('username');
            $password = MD5($this->input->post('password'));

            $cek = $this->login_model->cek_login($username, $password);

            if ($cek->num_rows() > 0) {

                foreach ($cek->result() as $ck) {

                    $sess_data['user_id']  = $ck->user_id;
                    $sess_data['username'] = $ck->username;
                    $sess_data['email']    = $ck->email;

                    // ⬅ FIX PALING PENTING: buat level menjadi lowercase untuk standardisasi
                    $sess_data['level']    = strtolower($ck->level);

                    $this->session->set_userdata($sess_data);
                }

                // Arahkan akses berdasarkan level
                if ($sess_data['level'] === 'admin') {
                    redirect('dashboard');
                } else {
                    redirect('dashboard/user');
                }
            } else {

                $this->session->set_flashdata(
                    'Pesan',
                    '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                    Username atau Password Salah!
                </div>'
                );

                redirect('auth');
            }
        }
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('auth');
    }
}
