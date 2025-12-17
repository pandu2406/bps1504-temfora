<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dokumentasi extends CI_Controller
{
    public function __construct()
    {
        setlocale(LC_ALL, 'id_ID.utf8');
        parent::__construct();
        date_default_timezone_set('Asia/Jakarta');
        $this->load->model(array('M_SuratKeluar', 'M_SuratMasuk', 'M_SuratBast', 'M_SuratSk', 'M_SuratSop', 'M_SuratSpk'));
        $this->load->library('form_validation');
    }

    public function index()
    {
        if (!$this->session->userdata('login')) {
            // Jika tidak ada sesi yang menandakan pengguna sudah login, arahkan ke halaman login
            redirect('auth');
        }
        $data['user'] = $this->db->get_where('pengguna', ['username' => $this->session->userdata('username')])->row_array();

        $data['title'] = 'Form Dokumentasi Surat';

        $this->load->view('templates/header', $data);
        $this->load->view("templates/script");
        $this->load->view('templates/sidebar', $data);
        $this->load->view('dokumentasi');
        $this->load->view('templates/footer');
    }

    public function form()
    {
        $jenis_surat = $this->input->post('jenis_surat');
        $nomor_surat = $this->input->post('nomor_surat');

        //set nama file
        $file_name = $_FILES['nama_file']['name'];
        $sumber = $_FILES['nama_file']['tmp_name'];
        $target_dir = './assets/file_surat/';
        $target_file = $target_dir . $file_name;

        //cek extension
        $ekstensi = explode(".", $file_name);

        $maxFileSize = 2 * 1024 * 1024; // 2 megabyte

        if ((strtolower(end($ekstensi)) != 'pdf') && ($_FILES['nama_file']['size'] > $maxFileSize)) {
            // Kode untuk mengatasi kedua kondisi
            $this->session->set_flashdata('notif_update', "<script>swal.fire('GAGAL UPLOAD!','Jenis file tidak sesuai dan ukuran file lebih besar dari 2 MB', 'error');</script>");
        } else if (strtolower(end($ekstensi)) != 'pdf') {
            // Kode untuk mengatasi kondisi pertama
            $this->session->set_flashdata('notif_update', "<script>swal.fire('GAGAL UPLOAD!','Jenis file tidak sesuai', 'error');</script>");
        } else if ($_FILES['nama_file']['size'] > $maxFileSize) {
            // Kode untuk mengatasi kondisi kedua
            $this->session->set_flashdata('notif_update', "<script>swal.fire('GAGAL UPLOAD!','Ukuran file lebih besar dari 2 MB', 'error');</script>");
        } else {
            move_uploaded_file($sumber, $target_file);

            //memasukkan ke database
            if ($jenis_surat == 'keluar') {
                $query = $this->M_SuratKeluar->insert_file($file_name, $nomor_surat);
            } else if ($jenis_surat == 'masuk') {
                $tahun_surat = $this->input->post('tahun');
                $query = $this->M_SuratMasuk->insert_file($file_name, $nomor_surat, $tahun_surat);
            } else if ($jenis_surat == 'SPK') {
                $query = $this->M_SuratSpk->insert_file($file_name, $nomor_surat);
            } else if ($jenis_surat == 'SK') {
                $query = $this->M_SuratSk->insert_file($file_name, $nomor_surat);
            } else if ($jenis_surat == 'BAST') {
                $query = $this->M_SuratBast->insert_file($file_name, $nomor_surat);
            } else {
                $query = $this->M_SuratSop->insert_file($file_name, $nomor_surat);
            }

            if ($query == '1') {
                $this->session->set_flashdata('notif_update', "<script>swal.fire('Berhasil!','Berhasil mengunggah file', 'success');</script>");
            } else if ($query == '0') {
                $this->session->set_flashdata('notif_update', "<script>swal.fire('File gagal diunggah!','Nomor surat tidak ditemukan. Silahkan masukkan nomor surat dengan benar.', 'error');</script>");
            }
        }
        redirect('dokumentasi');
    }
}
