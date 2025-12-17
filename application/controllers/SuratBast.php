<?php
defined('BASEPATH') or exit('No direct script access allowed');

class SuratBast extends CI_Controller
{
    public function __construct()
    {
        setlocale(LC_ALL, 'id_ID.utf8');
        parent::__construct();
        date_default_timezone_set('Asia/Jakarta');
        $this->load->helper('url');
        $this->load->model(array('M_Klasifikasi', 'M_SuratBast'));
        $this->load->library('form_validation');
    }

    public function index()
    {
        if (!$this->session->userdata('login')) {
            // Jika tidak ada sesi yang menandakan pengguna sudah login, arahkan ke halaman login
            redirect('auth');
        }
        $data['user'] = $this->db->get_where('pengguna', ['username' => $this->session->userdata('username')])->row_array();
        $data['title'] = 'Form Surat';
        $data['klasifikasi'] = $this->M_Klasifikasi->get_kode_dan_klasifikasi();
        $data['klasif_sub'] = $this->M_Klasifikasi->get_all_klasifikasi();

        $this->load->view('templates/header', $data);
        $this->load->view("templates/script");
        $this->load->view('templates/sidebar', $data);
        $this->load->view('suratBast', $data);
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
    $tgl_pilihan = $this->input->post('tgl');
    $kodeklasif_pilihan = $this->input->post('kd_klasif');
    $kodesubklasif_pilihan = $this->input->post('kd_subklasif');

    $no_urut_data = $this->M_SuratBast->get_nomor_urut($tgl_pilihan, $kodeklasif_pilihan, $kodesubklasif_pilihan);

    $no_urut_format = sprintf("%04d", $no_urut_data['no_urut']);
    $tahun = date("Y", strtotime($tgl_pilihan));

    // Jika sub_no > 0, tambahkan .sub di tengah
    if ($no_urut_data['sub_no_urut'] > 0) {
        $no_generate = "NOMOR {$no_urut_format}.{$no_urut_data['sub_no_urut']}/15040/{$kodeklasif_pilihan}.{$kodesubklasif_pilihan}/{$tahun}";
    } else {
        $no_generate = "NOMOR {$no_urut_format}/15040/{$kodeklasif_pilihan}.{$kodesubklasif_pilihan}/{$tahun}";
    }

    $response = [
        'no_generate' => $no_generate,
        'no_urut' => $no_urut_data['no_urut'],
        'sub_no_urut' => $no_urut_data['sub_no_urut']
    ];

    echo json_encode(['response' => $response]);
}

    public function form()
    {
        $cek_nomor = $this->M_SuratBast->cari_nomor();
        if ($cek_nomor) {
            $this->session->set_flashdata('notif_update', "<script>swal.fire('No surat telah terpakai!','Ada kemungkinan nomor digenerate dalam waktu yang bersamaan. Silahkan generate ulang.', 'error');</script>");
        } else {
            $query = $this->M_SuratBast->insert_data();
            if ($query == '1') {
                $this->session->set_flashdata('notif_update', "<script>swal.fire('Berhasil!','Berhasil menambah data', 'success');</script>");
            } else if ($query == '0') {
                $this->session->set_flashdata('notif_update', "<script>swal.fire('Gagal!','Gagal menambah data', 'error');</script>");
            }
        }
        redirect("suratBast");
    }
}
