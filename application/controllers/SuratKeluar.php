<?php
defined('BASEPATH') or exit('No direct script access allowed');

class SuratKeluar extends CI_Controller
{
    public function __construct()
    {
        setlocale(LC_ALL, 'id_ID.utf8');
        parent::__construct();
        date_default_timezone_set('Asia/Jakarta');
        $this->load->helper('url');
        $this->load->model(array('M_Klasifikasi', 'M_SuratKeluar'));
        $this->load->library('form_validation');
    }

    public function index()
    {
        if (!$this->session->userdata('login')) {
            // Jika tidak ada sesi yang menandakan pengguna sudah login, arahkan ke halaman login
            redirect('auth');
        }
        $data['user'] = $this->db->get_where('pengguna', ['username' => $this->session->userdata('username')])->row_array();
        $data['title'] = 'Form Surat Keluar';
        $data['klasifikasi'] = $this->M_Klasifikasi->get_kode_dan_klasifikasi();
        $data['klasif_sub'] = $this->M_Klasifikasi->get_all_klasifikasi();

        $this->load->view('templates/header', $data);
        $this->load->view("templates/script");
        $this->load->view('templates/sidebar', $data);
        $this->load->view('suratKeluar', $data);
        $this->load->view('templates/footer');
    }

    public function find_sub()
    {
        // Menerima data dari permintaan POST AJAX
        $kode_klasif = $this->input->post('kode');

        // Lakukan pemrosesan data di sini (misalnya, penyimpanan ke database)
        $response = $this->M_Klasifikasi->get_sub($kode_klasif);

        // Mengirim tanggapan dalam format JSON
        echo json_encode(array('response' => $response));
    }

    public function generate_nomor()
    {
        // Menerima data dari permintaan POST AJAX
        $tgl_pilihan = $this->input->post('tgl');
        $derajat_pilihan = $this->input->post('drjt');
        $kodeklasif_pilihan = $this->input->post('kd_klasif');
        $kodesubklasif_pilihan = $this->input->post('kd_subklasif');

        // pemrosesan data
        $response = $this->M_SuratKeluar->get_nomor_urut($tgl_pilihan, $derajat_pilihan, $kodeklasif_pilihan, $kodesubklasif_pilihan);

        // Mengirim tanggapan dalam format JSON
        echo json_encode(array('response' => $response));
    }

    public function form()
    {
        $cek_nomor = $this->M_SuratKeluar->cari_nomor();
        if($cek_nomor){
            $this->session->set_flashdata('notif_update', "<script>swal.fire('No surat telah terpakai!','Ada kemungkinan nomor digenerate dalam waktu yang bersamaan. Silahkan generate ulang.', 'error');</script>");

        }else{
            $query = $this->M_SuratKeluar->insert_data();
            if ($query == '1') {
                $this->session->set_flashdata('notif_update', "<script>swal.fire('Berhasil!','Berhasil menambahkan data', 'success');</script>");
            } else if ($query == '0') {
                $this->session->set_flashdata('notif_update', "<script>swal.fire('Gagal!','Gagal menambahkan data', 'error');</script>");
            }
        }
        redirect("suratKeluar");
    }
}
