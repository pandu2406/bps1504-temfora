<?php
defined('BASEPATH') or exit('No direct script access allowed');

class KlasifikasiSurat extends CI_Controller
{
  public function __construct()
  {
    setlocale(LC_ALL, 'id_ID.utf8');
    parent::__construct();
    date_default_timezone_set('Asia/Jakarta');
    $this->load->model('M_Klasifikasi');
  }

  public function index()
  {
    if (!$this->session->userdata('login')) {
      // Jika tidak ada sesi yang menandakan pengguna sudah login, arahkan ke halaman login
      redirect('auth');
    }
    $data['user'] = $this->db->get_where('pengguna', ['username' => $this->session->userdata('username')])->row_array();
    $data['title'] = 'Klasifikasi Surat';
    $data['klasifikasi'] = $this->M_Klasifikasi->get_all_klasifikasi();

    $this->load->view('templates/header', $data);
    $this->load->view("templates/script");
    $this->load->view('templates/sidebar', $data);
    $this->load->view('klasifikasiSurat', $data);
    $this->load->view('templates/footer');
  }
}
