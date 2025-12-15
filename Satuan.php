<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Satuan extends CI_Controller
{
    function __construct()
    {
        parent::__construct();

        // Cek login
        if (!$this->session->userdata('username')) {
            $this->session->set_flashdata('Pesan', '<div class="alert alert-danger">Anda Belum Login!</div>');
            redirect('auth');
        }

        // FIX → cek level admin
        if (strtolower($this->session->userdata('level')) !== 'admin') {
            redirect('dashboard');
        }

        $this->load->model('MSatuan');
    }

    function index()
    {
        $data['satuan'] = $this->MSatuan->data_satuan();

        $this->load->view('templates/head/tabel');
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('master/satuan/vsatuan', $data);
        $this->load->view('templates/footer/tabel');
    }

    function update_view($id)
    {
        $data['satuan'] = $this->MSatuan->getsatuanbyid($id)[0];

        $this->load->view('templates/head/tabel');
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('master/satuan/veditsatuan', $data);
        $this->load->view('templates/footer/tabel');
    }

    function save_data()
    {
        $data = [
            'satuan_barang' => $this->input->post('satuan')
        ];

        $this->MSatuan->input_data($data, 'tbl_satuan');
        $this->session->set_flashdata(
            'message',
            '<div class="alert alert-success alert-dismissible fade show" role="alert">
        Data berhasil di tambahkan
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>'
        );
        $this->session->mark_as_flash('message');
        redirect('Satuan-view');
    }

    function delete($id)
    {
        $this->MSatuan->hapus_data(['pk_satuan_id' => $id], 'tbl_satuan');

        $this->session->set_flashdata(
            'message',
            '<div class="alert alert-danger alert-dismissible fade show" role="alert">
        Data berhasil di hapus
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>'
        );
        $this->session->mark_as_flash('message');
        redirect('Satuan-view');
    }

    function add_view()
    {
        $this->load->view('templates/head/tabel');
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('master/satuan/vaddsatuan');
        $this->load->view('templates/footer/tabel');
    }

    function update_save()
    {
        $data = [
            'satuan_barang' => $this->input->post('satuan')
        ];

        $where = [
            'pk_satuan_id' => $this->input->post('satuan_id')
        ];

        $this->MSatuan->update_data($where, $data, 'tbl_satuan');
        $this->session->set_flashdata(
            'message',
            '<div class="alert alert-success alert-dismissible fade show" role="alert">
        Data berhasil di ubah
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>'
        );
        $this->session->mark_as_flash('message');
        redirect('Satuan-view');
    }
}
