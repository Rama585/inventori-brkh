<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Jenisbarang extends CI_Controller
{
    function __construct()
    {
        parent::__construct();

        if (!$this->session->userdata('username')) {
            $this->session->set_flashdata('Pesan', '<div class="alert alert-danger">Anda Belum Login!</div>');
            redirect('auth');
        }

        // FIX: cek level
        if (strtolower($this->session->userdata('level')) !== 'admin') {
            redirect('dashboard');
        }

        $this->load->model('MJenisbarang');
    }

    function index()
    {
        $data['jenisbarang'] = $this->MJenisbarang->data_jenisbarang();

        $this->load->view('templates/head/tabel');
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('master/jenisbarang/vjenisbarang', $data);
        $this->load->view('templates/footer/tabel');
    }

    function save_data()
    {
        $data = ['jenis_barang' => $this->input->post('jenis_barang')];

        $this->MJenisbarang->input_data($data, 'tbl_jenisbarang');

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
        redirect('Jenis-barang-view');
    }

    function delete($id)
    {
        $this->MJenisbarang->hapus_data(['pk_jenisbarang_id' => $id], 'tbl_jenisbarang');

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
        redirect('Jenis-barang-view');
    }

    function add_view()
    {
        $this->load->view('templates/head/tabel');
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('master/jenisbarang/vaddjenisbarang');
        $this->load->view('templates/footer/tabel');
    }

    function update_view($id)
    {
        $data['jenisbarang'] = $this->MJenisbarang->getjenisbarangbyid($id)[0];

        $this->load->view('templates/head/tabel');
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('master/jenisbarang/veditjenisbarang', $data);
        $this->load->view('templates/footer/tabel');
    }

    function update_save()
    {
        $data = ['jenis_barang' => $this->input->post('jenis_barang')];

        $where = ['pk_jenisbarang_id' => $this->input->post('jenis_barang_id')];

        $this->MJenisbarang->update_data($where, $data, 'tbl_jenisbarang');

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
        redirect('Jenis-barang-view');
    }
}
