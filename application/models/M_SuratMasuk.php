<?php
class M_SuratMasuk extends CI_Model
{
    public function __construct()
    {
        $this->load->database();
    }


    public function get_nomor_surat()
    {
        $query = "SELECT nomor_agenda_generate, created_at FROM surat_masuk ORDER BY created_at DESC LIMIT 1;
        ";
        $result = $this->db->query($query)->result();

        if ($result == NULL){ //ketika database kosong
            $no_surat_generate = 1;
        }else if (substr(date('Y-m-d'), 0, 4) != substr($result[0]->created_at, 0, 4)){
            $no_surat_generate = 1;
        }else{
            $no_surat_generate = $result[0]->nomor_agenda_generate + 1;
        }

        $data = array(
            'no_generate' => $no_surat_generate
        );

        return $data;
    }

    public function insert_data()
     {
        $data = array(
            'no_generate'    => $this->input->post('nomor_agenda'),
            'tgl_terima'     => date('Y-m-d', strtotime($this->input->post('tanggal_terima'))),
            'tgl_surat'      => date('Y-m-d', strtotime($this->input->post('tanggal_surat'))),
            'pengirim'       => $this->input->post('pengirim'),
            'perihal'        => $this->input->post('perihal'),
            'ditugaskan_ke'  => $this->input->post('ditugaskan_ke'),
            'disposisi'      => $this->input->post('disposisi'),
            'no_surat_masuk' => $this->input->post('nomor_surat_masuk')
        );
         $SQL = "
         INSERT INTO surat_masuk(id_surat_masuk, nomor_agenda_generate, tanggal_terima, tanggal_surat, pengirim, perihal, ditugaskan_ke, disposisi, no_surat_masuk, created_at, id_pengguna) VALUES (?,?,?,?,?,?,?,?,?,?,?)
         ";
 
         $this->db->query($SQL, [
             NULL,
             $data['no_generate'],
             $data['tgl_terima'],
             $data['tgl_surat'],
             $data['pengirim'],
             $data['perihal'],
             $data['ditugaskan_ke'],
             $data['disposisi'],
             $data['no_surat_masuk'],
             date('Y-m-d H:i:s'),
             NULL
         ]);
         return $this->db->affected_rows();
     }

     public function get_all_surat()
     {
        $query =   "SELECT *
                    FROM surat_masuk ORDER BY YEAR(tanggal_terima) DESC, nomor_agenda_generate DESC";
        $result = $this->db->query($query)->result();
        return $result;
     }

     public function cari_nomor()
     {
        $no_agenda = $this->input->post('nomor_agenda');
        $tahun = substr($this->input->post('tanggal_terima'), 0, 4);
        $hasil = $this->db->get_where('surat_masuk', ['nomor_agenda_generate' => $no_agenda,  "YEAR(tanggal_terima)" => $tahun])->row_array();
        return $hasil;
     }

     public function insert_file($nama_file, $nomor_surat, $tahun_surat)
     {
        $this->db->set('nama_file', $nama_file);
        $this->db->where('nomor_agenda_generate', $nomor_surat);
        $this->db->where('YEAR(tanggal_terima)', $tahun_surat);
        $this->db->update('surat_masuk');
        return $this->db->affected_rows();
     }
     
}
