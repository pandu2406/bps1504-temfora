<?php
defined('BASEPATH') or exit('No direct script access allowed');

class SuratSop extends CI_Controller
{
    public function __construct()
    {
        setlocale(LC_ALL, 'id_ID.utf8');
        parent::__construct();
        date_default_timezone_set('Asia/Jakarta');
        $this->load->helper('url');
        $this->load->model('M_SuratSop');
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

        $this->load->view('templates/header', $data);
        $this->load->view("templates/script");
        $this->load->view('templates/sidebar', $data);
        $this->load->view('suratSop');
        $this->load->view('templates/footer');
    }

    public function generate_nomor()
    {
        // Menerima data dari permintaan POST AJAX
        $tgl_pilihan = $this->input->post('tgl');

        // pemrosesan data
        $response = $this->M_SuratSop->get_nomor_urut($tgl_pilihan);

        // Mengirim tanggapan dalam format JSON
        echo json_encode(array('response' => $response));
    }

    public function form()
    {
        $cek_nomor = $this->M_SuratSop->cari_nomor();
        if ($cek_nomor) {
            $this->session->set_flashdata('notif_update', "<script>swal.fire('No surat telah terpakai!','Ada kemungkinan nomor digenerate dalam waktu yang bersamaan. Silahkan generate ulang.', 'error');</script>");
        } else {
            $query = $this->M_SuratSop->insert_data();
            if ($query == '1') {
                $this->session->set_flashdata('notif_update', "<script>swal.fire('Berhasil!','Berhasil menambah data', 'success');</script>");
            } else if ($query == '0') {
                $this->session->set_flashdata('notif_update', "<script>swal.fire('Gagal!','Gagal menambah data', 'error');</script>");
            }
        }
        redirect("suratSop");
    }
}
