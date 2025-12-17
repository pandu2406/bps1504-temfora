<?php
class M_SuratBast extends CI_Model
{
    public function __construct()
    {
        $this->load->database();
    }

    public function get_nomor_urut($tgl_pilihan, $kodeklasif_pilihan, $kodesubklasif_pilihan)
{
    $no_urut = 1;
    $sub_no_urut = 0;

    $tahun_input = substr($tgl_pilihan, 0, 4);

    // Ambil surat terakhir di tahun yang sama
    $query = "
        SELECT nomor_BAST, sub_nomor_BAST, tanggal 
        FROM surat_lainnya_bast 
        WHERE YEAR(tanggal) = '$tahun_input' 
        ORDER BY tanggal DESC, nomor_BAST DESC, sub_nomor_BAST DESC 
        LIMIT 1
    ";
    $result = $this->db->query($query)->row();

    if ($result) {
        if ($tgl_pilihan >= $result->tanggal) {
            $no_urut = $result->nomor_BAST + 1;
            $sub_no_urut = 0;
        } else {
            // Cari tanggal sebelumnya yang masih dalam tahun yang sama
            $tanggalBaru = $tgl_pilihan;
            do {
                $tanggalBaru = date("Y-m-d", strtotime("-1 day", strtotime($tanggalBaru)));
                $result2 = $this->db->query("
                    SELECT nomor_BAST, sub_nomor_BAST 
                    FROM surat_lainnya_bast 
                    WHERE tanggal = '$tanggalBaru' 
                    ORDER BY nomor_BAST DESC, sub_nomor_BAST DESC 
                    LIMIT 1
                ")->row();
            } while (!$result2);

            $nomor_keluardb = $result2->nomor_BAST;

            $result3 = $this->db->query("
                SELECT sub_nomor_BAST 
                FROM surat_lainnya_bast 
                WHERE nomor_BAST = '$nomor_keluardb' AND YEAR(tanggal) = '$tahun_input'
                ORDER BY sub_nomor_BAST DESC 
                LIMIT 1
            ")->row();

            $no_urut = $nomor_keluardb;
            $sub_no_urut = ($result3->sub_nomor_BAST ?? 0) + 1;
        }
    }

    // Format nomor surat
    $no_urut_format = sprintf("%04d", $no_urut);
    $tahun = $tahun_input;

    if ($sub_no_urut > 0) {
        $no_surat_generate = "NOMOR $no_urut_format.$sub_no_urut/15040/{$kodeklasif_pilihan}.{$kodesubklasif_pilihan}/$tahun";
    } else {
        $no_surat_generate = "NOMOR $no_urut_format/15040/{$kodeklasif_pilihan}.{$kodesubklasif_pilihan}/$tahun";
    }

    return [
        'no_urut' => $no_urut,
        'sub_no_urut' => $sub_no_urut,
        'no_generate' => $no_surat_generate
    ];
}


    public function insert_data()
     {
        $data = array(
            'id_sub'       => $this->input->post('sub_klasifikasi'),
            'no_urut'       => $this->input->post('no_urut'),
            'sub_no_urut'   => $this->input->post('sub_no_urut'),
            'tanggal'       => date('Y-m-d', strtotime($this->input->post('tanggal'))),
            'no_generate'   => $this->input->post('nomor_surat_generate'),
            'perihal'       => $this->input->post('perihal'),
        );
         $SQL = "
         INSERT INTO surat_lainnya_bast(id_BAST, id_sub_klasifikasi, tanggal, perihal, nomor_BAST, sub_nomor_BAST, no_surat_BAST_generate, created_at, id_pengguna) VALUES (?,?,?,?,?,?,?,?,?)
         ";
 
         $this->db->query($SQL, [
             NULL,
             $data['id_sub'],
             $data['tanggal'],
             $data['perihal'],
             $data['no_urut'],
             $data['sub_no_urut'],
             $data['no_generate'],
             date('Y-m-d H:i:s'),
             NULL
         ]);
         return $this->db->affected_rows();
     }

     public function get_all_surat()
     {
        $query =   "SELECT *
                    FROM surat_lainnya_bast
                    ORDER BY tanggal DESC, nomor_BAST DESC, sub_nomor_BAST DESC";
        $result = $this->db->query($query)->result();
        return $result;
     }

     public function insert_file($nama_file, $nomor_surat)
     {
        $this->db->set('nama_file', $nama_file);
        $this->db->where('no_surat_BAST_generate', $nomor_surat);
        $this->db->update('surat_lainnya_bast');
        return $this->db->affected_rows();
     }

     public function cari_nomor()
     {
        $no_urut = $this->input->post('no_urut');
        $sub_no_urut = $this->input->post('sub_no_urut');
        $tahun = substr($this->input->post('tanggal'), 0, 4);
        $hasil = $this->db->get_where('surat_lainnya_bast', ['nomor_BAST' => $no_urut, 'sub_nomor_BAST' => $sub_no_urut, "YEAR(tanggal)" => $tahun])->row_array();
        return $hasil;
     }
}
