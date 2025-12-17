<?php
class M_SuratSop extends CI_Model
{
    public function __construct()
    {
        $this->load->database();
    }


    public function get_nomor_urut($tgl_pilihan)
    {
        $query = "SELECT tanggal, nomor_SOP, sub_nomor_SOP FROM surat_lainnya_sop ORDER BY tanggal DESC, nomor_SOP DESC, sub_nomor_SOP DESC LIMIT 1;
        ";
        $result = $this->db->query($query)->result();

        $no_urut = 1;
        $sub_no_urut = 0;

        if ($result == NULL){ //ketika database kosong
            $no_surat_generate = "NOMOR 1 TAHUN ".substr($tgl_pilihan, 0, 4);
        }else if ($tgl_pilihan >= $result[0]->tanggal){ //ketika tanggal pilihan lebih besar atau sama dengan tanggal nomor surat terakhir

            if(substr($tgl_pilihan, 0, 4) != substr($result[0]->tanggal, 0, 4)){
                $no_surat_generate = "NOMOR 1 TAHUN ".substr($tgl_pilihan, 0, 4);
            }else{
                $no_urut = $result[0]->nomor_SOP + 1;
                $no_surat_generate = "NOMOR ".$no_urut." TAHUN ".substr($tgl_pilihan, 0, 4);
            }
            
        }else{ //ketika tanggal pilihan lebih kecil dari tanggal nomor surat terakhir
            $query2 = "SELECT nomor_SOP, sub_nomor_SOP FROM surat_lainnya_sop WHERE tanggal = '$tgl_pilihan' ORDER BY nomor_SOP DESC, sub_nomor_SOP DESC LIMIT 1;
            ";
            $result2 = $this->db->query($query2)->result();

            $tanggalBaru = $tgl_pilihan;

            while ($result2 == NULL){
                $tanggalBaru = date("Y-m-d", strtotime("-1 days", strtotime($tanggalBaru)));
                $query2 = "SELECT nomor_SOP, sub_nomor_SOP FROM surat_lainnya_sop WHERE tanggal = '$tanggalBaru' ORDER BY nomor_SOP DESC, sub_nomor_SOP DESC LIMIT 1;
                ";
                $result2 = $this->db->query($query2)->result();
            }

            $nomor_SOPdb = $result2[0]->nomor_SOP;
            $query3 = "SELECT nomor_SOP, sub_nomor_SOP FROM surat_lainnya_sop WHERE nomor_SOP = '$nomor_SOPdb' AND year(tanggal)=year('$tanggalBaru') ORDER BY sub_nomor_SOP DESC LIMIT 1;
            ";
            $result3 = $this->db->query($query3)->result();

            $no_urut = $result3[0]->nomor_SOP;
            $sub_no_urut = $result3[0]->sub_nomor_SOP + 1;
            $no_surat_generate = "NOMOR ".$no_urut.".".$sub_no_urut." TAHUN ".substr($tgl_pilihan, 0, 4);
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
            'no_generate'   => $this->input->post('nomor_surat_SOP'),
            'no_urut'       => $this->input->post('no_urut'),
            'sub_no_urut'   => $this->input->post('sub_no_urut')
        );
         $SQL = "
         INSERT INTO surat_lainnya_sop(id_SOP, tanggal, perihal, nomor_SOP, sub_nomor_SOP, no_surat_SOP_generate, created_at, id_pengguna) VALUES (?,?,?,?,?,?,?,?)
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
                    FROM surat_lainnya_sop
                    ORDER BY tanggal DESC, nomor_SOP DESC, sub_nomor_SOP DESC";
        $result = $this->db->query($query)->result();
        return $result;
     }

     public function insert_file($nama_file, $nomor_surat)
     {
        $this->db->set('nama_file', $nama_file);
        $this->db->where('no_surat_SOP_generate', $nomor_surat);
        $this->db->update('surat_lainnya_sop');
        return $this->db->affected_rows();
     }

     public function cari_nomor()
     {
        $no_urut = $this->input->post('no_urut');
        $sub_no_urut = $this->input->post('sub_no_urut');
        $tahun = substr($this->input->post('tanggal'), 0, 4);
        $hasil = $this->db->get_where('surat_lainnya_sop', ['nomor_SOP' => $no_urut, 'sub_nomor_SOP' => $sub_no_urut, "YEAR(tanggal)" => $tahun])->row_array();
        return $hasil;
     }
     
}
