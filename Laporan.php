<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Laporan extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        // Cek apakah sudah login
        if (!$this->session->userdata('username')) {
            redirect('auth');
        }

        $this->load->library('pdf');
        $this->load->model('MLaporan');
        $this->load->model('user_m');
    }

    /* ======================================================
       LAPORAN BISA DIAKSES OLEH ADMIN & USER
    ====================================================== */

    // LAPORAN BARANG MASUK
    public function barang_masuk()
    {
        $data['graph'] = $this->MLaporan->graph();
        $data['caribarang'] = $this->MLaporan->show_barang();

        // Tambahkan variabel $dari dan $sampai dengan nilai default
        $data['dari'] = date('Y-m-01'); // awal bulan
        $data['sampai'] = date('Y-m-t'); // akhir bulan

        $this->load->view('templates/head/tabel');
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('master/laporan/barangmasuk', $data);
        $this->load->view('templates/footer/tabel');
    }

    // LAPORAN BARANG KELUAR
    public function barang_keluar()
    {
        $data['graph'] = $this->MLaporan->graph_keluar();
        $data['caribarang'] = $this->MLaporan->show_barang_keluar();

        // Tambahkan variabel $dari dan $sampai dengan nilai default
        $data['dari'] = date('Y-m-01'); // awal bulan
        $data['sampai'] = date('Y-m-t'); // akhir bulan

        $this->load->view('templates/head/tabel');
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('master/laporan/barangkeluar', $data);
        $this->load->view('templates/footer/tabel');
    }

    // LAPORAN STOK BARANG
    public function stok_barang()
    {
        $data['barang'] = $this->user_m->data_barang();

        $this->load->view('templates/head/dashboard');
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('master/laporan/stokbarang', $data);
        $this->load->view('templates/footer/tabel');
    }

    /* ======================================================
       LAPORAN DENGAN FILTER (ADMIN & USER BISA)
    ====================================================== */

    public function laporan_masuk()
    {
        $dari = $this->input->get('dari');
        $sampai = $this->input->get('sampai');

        // Jika kosong, set default
        if (empty($dari) || empty($sampai)) {
            $dari = date('Y-m-01');
            $sampai = date('Y-m-t');
        }

        $data['caribarang'] = $this->MLaporan->data_barang($dari, $sampai);
        $data['dari'] = $dari;
        $data['sampai'] = $sampai;

        $this->load->view('templates/head/tabel');
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('master/laporan/barangmasuk', $data);
        $this->load->view('templates/footer/tabel');
    }

    public function laporan_keluar()
    {
        $dari = $this->input->get('dari');
        $sampai = $this->input->get('sampai');

        // Jika kosong, set default
        if (empty($dari) || empty($sampai)) {
            $dari = date('Y-m-01');
            $sampai = date('Y-m-t');
        }

        $data['caribarang'] = $this->MLaporan->data_barang_keluar($dari, $sampai);
        $data['dari'] = $dari;
        $data['sampai'] = $sampai;

        $this->load->view('templates/head/tabel');
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('master/laporan/barangkeluar', $data);
        $this->load->view('templates/footer/tabel');
    }


    /* ======================================================
       EXPORT PDF → BISA DIBATASI HANYA ADMIN
    ====================================================== */

    public function export_pdf_masuk()
    {
        // BATASI Akses → hanya admin
        if (strtolower($this->session->userdata('level')) !== 'admin') {
            redirect('dashboard');
        }

        $dari   = $this->input->get('dari') ?: '';
        $sampai = $this->input->get('sampai') ?: '';

        $pdf = new FPDF('l', 'mm', 'A5');
        $pdf->AddPage();
        $pdf->SetFont('Arial', 'B', 16);

        $pdf->Cell(190, 7, 'DATA BARANG MASUK', 0, 1, 'C');
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(10, 7, '', 0, 1);
        $pdf->SetFont('Arial', 'B', 10);

        $pdf->Cell(20, 6, 'Tanggal', 1, 0);
        $pdf->Cell(85, 6, 'Nama Barang', 1, 0);
        $pdf->Cell(27, 6, 'Jumlah Masuk', 1, 0);
        $pdf->Cell(25, 6, 'Satuan', 1, 1);

        $pdf->SetFont('Arial', '', 10);

        $dtbarang = $this->MLaporan->data_barang($dari, $sampai);
        foreach ($dtbarang as $row) {
            $pdf->Cell(20, 6, $row->tanggal, 1, 0);
            $pdf->Cell(85, 6, $row->nama_barang, 1, 0);
            $pdf->Cell(27, 6, $row->jumlah_masuk, 1, 0);
            $pdf->Cell(25, 6, $row->satuan_barang, 1, 1);
        }

        $pdf->Output();
    }


    public function export_pdf_keluar()
    {
        // Hanya admin
        if (strtolower($this->session->userdata('level')) !== 'admin') {
            redirect('dashboard');
        }

        $dari   = $this->input->get('dari') ?: date('Y-m-01');
        $sampai = $this->input->get('sampai') ?: date('Y-m-t');

        $pdf = new FPDF('l', 'mm', 'A5');
        $pdf->AddPage();
        $pdf->SetFont('Arial', 'B', 16);

        $pdf->Cell(190, 7, 'DATA BARANG KELUAR', 0, 1, 'C');
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(10, 7, '', 0, 1);

        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(20, 6, 'Tanggal', 1, 0);
        $pdf->Cell(85, 6, 'Nama Barang', 1, 0);
        $pdf->Cell(27, 6, 'Jumlah Keluar', 1, 0);
        $pdf->Cell(25, 6, 'Satuan', 1, 1);
        $pdf->SetFont('Arial', '', 10);

        $dtbarang = $this->MLaporan->data_barang_keluar($dari, $sampai);

        foreach ($dtbarang as $row) {
            $pdf->Cell(20, 6, $row->tanggal, 1, 0);
            $pdf->Cell(85, 6, $row->nama_barang, 1, 0);
            $pdf->Cell(27, 6, $row->jumlah_keluar, 1, 0);
            $pdf->Cell(25, 6, $row->satuan_barang, 1, 1);
        }

        $pdf->Output();
    }
}
