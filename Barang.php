<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Barang extends CI_Controller
{
    function __construct()
    {
        parent::__construct();

        // Cek login
        if (!$this->session->userdata('username')) {
            $this->session->set_flashdata('Pesan', '<div class="alert alert-danger">Anda Belum Login!</div>');
            $this->session->mark_as_flash('message');
            redirect('auth');
        }

        // FIX: Cek level, bukan username
        if (strtolower($this->session->userdata('level')) !== 'admin') {
            redirect('dashboard');
        }

        $this->load->model('Mbarang');
    }

    function index()
    {
        $data['barang'] = $this->Mbarang->data_barang();

        $this->load->view('templates/head/tabel');
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('master/barang/vbarang', $data);
        $this->load->view('templates/footer/tabel');
    }

    function add_view()
    {
        $data['jenisbarang'] = $this->Mbarang->get_master_toobject("tbl_jenisbarang", "pk_jenisbarang_id", "jenis_barang", "jenis_barang", "Select", "", "");
        $data['satuan']      = $this->Mbarang->get_master_toobject("tbl_satuan", "pk_satuan_id", "satuan_barang", "satuan_barang", "Select", "", "");

        $this->load->view('templates/head/tabel');
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('master/barang/vaddbarang', $data);
        $this->load->view('templates/footer/tabel');
    }

    function save_data()
    {
        $barangno = $this->Mbarang->generatenobarang();

        $data = array(
            'id_barang'          => "B" . $barangno[0]['barangid'],
            'nama_barang'        => $this->input->post('nama_barang'),
            'fk_jenisbarang_id'  => $this->input->post('jenis_barang'),
            'fk_satuan_id'       => $this->input->post('satuan')
        );

        $this->Mbarang->input_data($data, 'tbl_barang');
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
        redirect('Barang-view');
    }

    function delete($id)
    {
        $this->Mbarang->hapus_data(['pk_barang_id' => $id], 'tbl_barang');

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
        redirect('Barang-view');
    }

    function ubah_data($id)
    {
        $data['barang']      = $this->Mbarang->getbarangbyid($id)[0];
        $data['jenisbarang'] = $this->Mbarang->get_master_toobject("tbl_jenisbarang", "pk_jenisbarang_id", "jenis_barang", "jenis_barang", "Select", "", "");
        $data['satuan']      = $this->Mbarang->get_master_toobject("tbl_satuan", "pk_satuan_id", "satuan_barang", "satuan_barang", "Select", "", "");

        $this->load->view('templates/head/tabel');
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('master/barang/veditbarang', $data);
        $this->load->view('templates/footer/tabel');
    }

    function update()
    {
        $data = array(
            'nama_barang'        => $this->input->post('nama_barang'),
            'fk_jenisbarang_id'  => $this->input->post('jenis_barang'),
            'fk_satuan_id'       => $this->input->post('satuan')
        );

        $where = ['pk_barang_id' => $this->input->post('barang_id')];

        $this->Mbarang->update_data($where, $data, 'tbl_barang');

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
        redirect('Barang-view');
    }
}
