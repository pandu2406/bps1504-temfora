<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends CI_Controller
{
  public function __construct()
  {
    setlocale(LC_ALL, 'id_ID.utf8');
    parent::__construct();
    date_default_timezone_set('Asia/Jakarta');
    $this->load->model(array('M_SuratMasuk', 'M_SuratKeluar', 'M_SuratBast', 'M_SuratSk', 'M_SuratSop', 'M_SuratSpk'));
  }

  public function index()
  {
    if (!$this->session->userdata('login')) {
      // Jika tidak ada sesi yang menandakan pengguna sudah login, arahkan ke halaman login
      redirect('auth');
    }
    $data['user'] = $this->db->get_where('pengguna', ['username' => $this->session->userdata('username')])->row_array();

    $data['title'] = 'Dashboard';
    $data['surat_keluar'] = $this->M_SuratKeluar->get_all_surat();
    $data['surat_masuk'] = $this->M_SuratMasuk->get_all_surat();
    $data['surat_bast'] = $this->M_SuratBast->get_all_surat();
    $data['surat_sk'] = $this->M_SuratSk->get_all_surat();
    $data['surat_sop'] = $this->M_SuratSop->get_all_surat();
    $data['surat_spk'] = $this->M_SuratSpk->get_all_surat();

    $data['surat_lainnya'] = count($data['surat_bast']) + count($data['surat_sk']) +  count($data['surat_sop'] + $data['surat_spk']);

    $this->load->view('templates/header', $data);
    $this->load->view("templates/script");
    $this->load->view('templates/sidebar', $data);
    $this->load->view('dashboard', $data);
    $this->load->view('templates/footer');
  }
}
