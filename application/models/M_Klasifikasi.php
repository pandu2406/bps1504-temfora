<?php
class M_Klasifikasi extends CI_Model
{
    public function __construct()
    {
        $this->load->database();
        $this->load->library('pagination');
    }

    public function get_all_klasifikasi()
    {
        $query =   "SELECT s.* , k.klasifikasi
                    FROM sub_klasifikasi s
                    LEFT JOIN klasifikasi k
                    ON s.kode_klasifikasi = k.kode_klasifikasi";
        $result = $this->db->query($query)->result();

        return $result;
    }

    public function get_kode_dan_klasifikasi()
    {
        $query =   "SELECT *
                    FROM klasifikasi";
        $result = $this->db->query($query)->result();
        return $result;
    }

    public function get_sub($kode_klasif)
    {
        $query = "SELECT * FROM sub_klasifikasi WHERE kode_klasifikasi = '$kode_klasif';
        ";
        $result = $this->db->query($query)->result();
        return array($result);
    }
}
