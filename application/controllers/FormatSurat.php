<?php
defined('BASEPATH') or exit('No direct script access allowed');

class FormatSurat extends CI_Controller
{
    //
    public function index()
    {
        if (!$this->session->userdata('login')) {
            // Jika tidak ada sesi yang menandakan pengguna sudah login, arahkan ke halaman login
            redirect('auth');
        }
        $data['user'] = $this->db->get_where('pengguna', ['username' => $this->session->userdata('username')])->row_array();

        $data['title'] = 'Format Surat';

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('formatSurat');
        $this->load->view('templates/footer');
    }
}
