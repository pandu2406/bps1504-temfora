<?php
class M_SuratSk extends CI_Model
{
    public function __construct()
    {
        $this->load->database();
    }


    public function get_nomor_urut($tgl_pilihan)
{
    $tahun = substr($tgl_pilihan, 0, 4);

    // Cari nomor surat terbesar sebelum atau sama dengan tanggal pilihan
    $row_sebelum = $this->db->query("
        SELECT * FROM surat_lainnya_sk
        WHERE YEAR(tanggal) = '$tahun'
          AND tanggal <= '$tgl_pilihan'
        ORDER BY tanggal DESC, nomor_SK DESC, sub_nomor_SK DESC
        LIMIT 1
    ")->row();

    // Cari nomor surat terbesar di tahun itu (untuk nomor baru)
    $row_terakhir = $this->db->query("
        SELECT * FROM surat_lainnya_sk
        WHERE YEAR(tanggal) = '$tahun'
        ORDER BY nomor_SK DESC, sub_nomor_SK DESC
        LIMIT 1
    ")->row();

    if ($row_sebelum) {
        // Kalau tanggal pilihan sama dengan tanggal nomor terakhir yang sebelum/sama
        if ($row_sebelum->tanggal == $tgl_pilihan) {
            // Buat sub nomor baru
            $no_urut = $row_sebelum->nomor_SK;
            $sub_no_urut = (int)$row_sebelum->sub_nomor_SK + 1;
            $no_surat_generate = "NOMOR {$no_urut}.{$sub_no_urut} TAHUN $tahun";
        }
        // Kalau tanggal pilihan di antara dua tanggal surat
        else if ($row_sebelum->tanggal < $tgl_pilihan && $row_sebelum->nomor_SK < $row_terakhir->nomor_SK) {
            $no_urut = $row_sebelum->nomor_SK;
            $sub_no_urut = (int)$row_sebelum->sub_nomor_SK + 1;
            $no_surat_generate = "NOMOR {$no_urut}.{$sub_no_urut} TAHUN $tahun";
        }
        // Kalau tanggal pilihan setelah nomor terakhir → nomor baru
        else {
            $no_urut = $row_terakhir ? $row_terakhir->nomor_SK + 1 : 1;
            $sub_no_urut = 0;
            $no_surat_generate = "NOMOR {$no_urut} TAHUN $tahun";
        }
    } else {
        // Tidak ada surat sama sekali di tahun ini
        $no_urut = 1;
        $sub_no_urut = 0;
        $no_surat_generate = "NOMOR 1 TAHUN $tahun";
    }

    return array(
        'no_urut' => $no_urut,
        'sub_no_urut' => $sub_no_urut,
        'no_generate' => $no_surat_generate
    );
}




    public function insert_data()
     {
        $data = array(
            'tanggal'       => date('Y-m-d', strtotime($this->input->post('tanggal'))),
            'perihal'       => $this->input->post('perihal'),
            'no_generate'   => $this->input->post('nomor_surat_SK'),
            'no_urut'       => $this->input->post('no_urut'),
            'sub_no_urut'   => $this->input->post('sub_no_urut')
        );
         $SQL = "
         INSERT INTO surat_lainnya_sk(id_SK, tanggal, perihal, nomor_SK, sub_nomor_SK, no_surat_SK_generate, created_at, id_pengguna) VALUES (?,?,?,?,?,?,?,?)
         ";
 
         $this->db->query($SQL, [
             NULL,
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
                    FROM surat_lainnya_sk
                    ORDER BY tanggal DESC, nomor_SK DESC, sub_nomor_SK DESC";
        $result = $this->db->query($query)->result();
        return $result;
     }

     public function insert_file($nama_file, $nomor_surat)
     {
        $this->db->set('nama_file', $nama_file);
        $this->db->where('no_surat_SK_generate', $nomor_surat);
        $this->db->update('surat_lainnya_sk');
        return $this->db->affected_rows();
     }

     public function cari_nomor()
    {
        $no_urut = (int) $this->input->post('no_urut');
        $sub_no_urut = (int) $this->input->post('sub_no_urut');
        $tanggal = $this->input->post('tanggal');
        $tahun = substr($tanggal, 0, 4);
    
        if (empty($no_urut) && empty($sub_no_urut)) return false;
    
        $this->db->select('id_SK');
        $this->db->from('surat_lainnya_sk');
        $this->db->where('nomor_SK', $no_urut);
        $this->db->where('sub_nomor_SK', $sub_no_urut);
        $this->db->where('YEAR(tanggal)', $tahun);
        $query = $this->db->get();
    
        return $query->num_rows() > 0 ? $query->row_array() : false;
    }

     
}
