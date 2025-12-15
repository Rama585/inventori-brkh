<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Transaksi extends CI_Controller
{
    function __construct()
    {
        parent::__construct();

        // Cek login
        if (!$this->session->userdata('username')) {
            $this->session->set_flashdata('Pesan', '<div class="alert alert-danger">Anda Belum Login!</div>');
            redirect('auth');
        }

        // Hanya admin yang bisa masuk transaksi
        if (strtolower($this->session->userdata('level')) !== 'admin') {
            redirect('dashboard');
        }

        $this->load->model('MTransaksi');
    }

    // ==========================================================
    // =============== BARANG MASUK =============================
    // ==========================================================

    public function view_masuk()
    {
        $data['tr_masuk'] = $this->MTransaksi->transaksi_masuk();

        $this->load->view('templates/head/tabel');
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('master/transaksi_masuk/transaksi_masuk', $data);
        $this->load->view('templates/footer/tabel');
    }

    public function add_view()
    {
        $data['barang'] = $this->MTransaksi->get_master_toobject(
            "vbarang",
            "pk_barang_id",
            "kocak",
            "kocak",
            "Select",
            "",
            ""
        );

        $this->load->view('templates/head/tabel');
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('master/transaksi_masuk/vaddtransaksimasuk', $data);
        $this->load->view('templates/footer/tabel');
    }

    public function save_data()
    {
        $data = [
            'tanggal'      => $this->input->post('tanggal'),
            'id_barang'    => $this->input->post('id_barang'),
            'jumlah_masuk' => $this->input->post('jumlah_masuk')
        ];

        $this->MTransaksi->input_data($data, 'tbl_transaksi_masuk');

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
        redirect('Transaksi-masuk-view');
    }

    public function delete($id)
    {
        $this->MTransaksi->hapus_data(
            ['pk_transaksi_masuk_id' => $id],
            'tbl_transaksi_masuk'
        );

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
        redirect('Transaksi-masuk-view');
    }


    // ==========================================================
    // =============== BARANG KELUAR ============================
    // ==========================================================

    public function view_keluar()
    {
        $data['tr_keluar'] = $this->MTransaksi->transaksi_keluar();

        $this->load->view('templates/head/tabel');
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('master/transaksi_keluar/transaksi_keluar', $data);
        $this->load->view('templates/footer/tabel');
    }

    public function add_keluar()
    {
        $data['barang'] = $this->MTransaksi->get_master_toobject(
            "vbarang",
            "pk_barang_id",
            "kocak",
            "kocak",
            "Select",
            "",
            ""
        );
        $this->load->view('templates/head/tabel');
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('master/transaksi_keluar/vaddtransaksikeluar', $data);
        $this->load->view('templates/footer/tabel');
    }

    // ============ UPDATE METHOD save_keluar() ==============
    public function save_keluar()
    {
        $id_barang = $this->input->post('id_barang');
        $jumlah_keluar = $this->input->post('jumlah_keluar');

        // Validasi stok
        $stok = $this->MTransaksi->get_stok_barang($id_barang);

        if ($jumlah_keluar > $stok) {
            // Set flashdata error
            $this->session->set_flashdata(
                'error_stok',
                'Stok tidak mencukupi! Stok tersedia: ' . $stok . '. Anda mencoba mengambil: ' . $jumlah_keluar
            );
            $this->session->mark_as_flash('error_stok');

            // Redirect kembali ke form
            redirect('Transaksi-keluar-add');
        }

        // Jika stok mencukupi, lanjut simpan
        $data = [
            'tanggal'        => $this->input->post('tanggal'),
            'id_barang'      => $id_barang,
            'jumlah_keluar'  => $jumlah_keluar
        ];

        $this->MTransaksi->input_data($data, 'tbl_transaksi_keluar');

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

        redirect('Transaksi-keluar-view');
    }

    public function delete_keluar($id)
    {
        $this->MTransaksi->hapus_data(
            ['pk_transaksi_keluar_id' => $id],
            'tbl_transaksi_keluar'
        );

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
        redirect('Transaksi-keluar-view');
    }

    // ==========================================================
    // =============== EDIT BARANG MASUK ========================
    // ==========================================================

    public function edit_masuk($id)
    {
        // AMBIL DATA TRANSAKSI TERLEBIH DAHULU
        $data['transaksi'] = $this->MTransaksi->get_transaksi_masuk_by_id($id);

        // BARU AMBIL DATA BARANG
        $data['barang'] = $this->MTransaksi->get_master_toobject(
            "vbarang",
            "pk_barang_id",
            "kocak",
            "kocak",
            "Select",
            $data['transaksi']->id_barang,
            ""
        );

        $this->load->view('templates/head/tabel');
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('master/transaksi_masuk/vedittransaksimasuk', $data);
        $this->load->view('templates/footer/tabel');
    }

    public function update_masuk()
    {
        $id = $this->input->post('id');

        $data = [
            'tanggal'      => $this->input->post('tanggal'),
            'id_barang'    => $this->input->post('id_barang'),
            'jumlah_masuk' => $this->input->post('jumlah_masuk')
        ];

        $where = ['pk_transaksi_masuk_id' => $id];

        $this->MTransaksi->update_data($where, $data, 'tbl_transaksi_masuk');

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
        redirect('Transaksi-masuk-view');
    }

    // ==========================================================
    // =============== EDIT BARANG KELUAR =======================
    // ==========================================================

    public function edit_keluar($id)
    {
        // AMBIL DATA TRANSAKSI TERLEBIH DAHULU
        $data['transaksi'] = $this->MTransaksi->get_transaksi_keluar_by_id($id);

        // BARU AMBIL DATA BARANG
        $data['barang'] = $this->MTransaksi->get_master_toobject(
            "vbarang",
            "pk_barang_id",
            "kocak",
            "kocak",
            "Select",
            $data['transaksi']->id_barang,
            ""
        );

        $this->load->view('templates/head/tabel');
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('master/transaksi_keluar/vedittransaksikeluar', $data);
        $this->load->view('templates/footer/tabel');
    }

    // ============ UPDATE METHOD update_keluar() ==============
    public function update_keluar()
    {
        $id = $this->input->post('id');
        $id_barang = $this->input->post('id_barang');
        $jumlah_baru = $this->input->post('jumlah_keluar');

        // Validasi stok untuk edit - TAMBAHKAN INI
        $data_lama = $this->MTransaksi->get_transaksi_keluar_by_id($id);
        $jumlah_lama = $data_lama->jumlah_keluar;

        $stok_sekarang = $this->MTransaksi->get_stok_barang($id_barang);
        $stok_tersedia = $stok_sekarang + $jumlah_lama;

        if ($jumlah_baru > $stok_tersedia) {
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
            redirect('Transaksi/edit_keluar/' . $id);
        }

        $data = [
            'tanggal'        => $this->input->post('tanggal'),
            'id_barang'      => $id_barang,
            'jumlah_keluar'  => $jumlah_baru
        ];

        $where = ['pk_transaksi_keluar_id' => $id];

        $this->MTransaksi->update_data($where, $data, 'tbl_transaksi_keluar');

        $this->session->set_flashdata(
            'message',
            '<div class="alert alert-success">Data Berhasil Diupdate</div>'
        );
        $this->session->mark_as_flash('message');

        redirect('Transaksi-keluar-view');
    }

    public function get_stok_edit_keluar($id_barang, $id_transaksi)
    {
        // Set output ke JSON
        $this->output->set_content_type('application/json');

        if (!$id_barang) {
            echo json_encode(['success' => false, 'stok' => 0]);
            return;
        }

        // Hitung stok tanpa transaksi ini (karena sedang diedit)
        $query = $this->db->query("
        SELECT 
            COALESCE((
                SELECT SUM(jumlah_masuk) 
                FROM tbl_transaksi_masuk 
                WHERE id_barang = ?
            ), 0) - 
            COALESCE((
                SELECT SUM(jumlah_keluar) 
                FROM tbl_transaksi_keluar 
                WHERE id_barang = ? 
                AND status = 1
                AND pk_transaksi_keluar_id != ?  // EXCLUDE transaksi yang sedang diedit
            ), 0) as stok_sebenarnya
    ", array($id_barang, $id_barang, $id_transaksi));

        if ($query && $query->num_rows() > 0) {
            $stok = $query->row()->stok_sebenarnya ?: 0;
            echo json_encode(['success' => true, 'stok' => $stok]);
        } else {
            echo json_encode(['success' => false, 'stok' => 0]);
        }
    }

    // ==========================================================
    // ============ APPROVAL (FITUR ASLI PROJECT) ===============
    // ==========================================================

    public function accept($id)
    {
        $this->MTransaksi->accept_data($id);

        $this->session->set_flashdata(
            'message',
            '<div class="alert alert-success alert-dismissible fade show" role="alert">
        Data telah di terima
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>'
        );
        $this->session->mark_as_flash('message');
        redirect('Transaksi-keluar-view');
    }

    public function reject($id)
    {
        $this->MTransaksi->reject_data($id);

        $this->session->set_flashdata(
            'message',
            '<div class="alert alert-danger alert-dismissible fade show" role="alert">
        Data telah di batalkan
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>'
        );
        $this->session->mark_as_flash('message');
        redirect('Transaksi-keluar-view');
    }

    // ==========================================================
    // ============ AJAX METHOD UNTUK STOK ======================
    // ==========================================================
    public function get_stok_ajax($id_barang = null)
    {
        // Set output ke JSON
        $this->output->set_content_type('application/json');

        if (!$id_barang) {
            $id_barang = $this->input->get('id_barang');
        }

        if ($id_barang) {
            // Panggil model untuk get stok
            $stok = $this->MTransaksi->get_stok_barang($id_barang);

            // Return JSON
            echo json_encode([
                'success' => true,
                'stok' => $stok,
                'id_barang' => $id_barang
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'stok' => 0,
                'message' => 'ID Barang tidak valid'
            ]);
        }
    }
    // ============ TAMBAHKAN METHOD save_masuk() ==============
    public function save_masuk()
    {
        $data = [
            'tanggal'      => $this->input->post('tanggal'),
            'id_barang'    => $this->input->post('id_barang'),
            'jumlah_masuk' => $this->input->post('jumlah_masuk')
        ];

        $this->MTransaksi->input_data($data, 'tbl_transaksi_masuk');

        $this->session->set_flashdata(
            'message',
            '<div class="alert alert-success alert-dismissible fade show" role="alert">
                Data Berhasil Ditambahkan
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>'
        );
        $this->session->mark_as_flash('message');
        redirect('Transaksi-masuk-view');
    }
}
