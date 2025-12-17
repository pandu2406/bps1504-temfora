<?php
class M_SuratKeluar extends CI_Model
{
    public function __construct()
    {
        $this->load->database();
    }

    public function get_nomor_urut($tgl_pilihan, $derajat_pilihan, $kodeklasif_pilihan, $kodesubklasif_pilihan)
    {   
        //ambil data dengan nomor surat terakhir atau tertinggi
        $query = "SELECT tanggal_surat, nomor_surat_keluar, sub_nomor_surat_keluar FROM surat_keluar ORDER BY tanggal_surat DESC, nomor_surat_keluar DESC, sub_nomor_surat_keluar DESC LIMIT 1;
        ";
        $result = $this->db->query($query)->result();

        $no_urut = 1;
        $sub_no_urut = 0;

        if ($result == NULL){ //ketika database kosong
            //no urut dan sub tetap
        }else if ($tgl_pilihan >= $result[0]->tanggal_surat){ //ketika tanggal pilihan lebih besar atau sama dengan tanggal nomor surat terakhir

            if(substr($tgl_pilihan, 0, 4) == substr($result[0]->tanggal_surat, 0, 4)){
                $no_urut = $result[0]->nomor_surat_keluar + 1;
            }
            
        }else{ //ketika tanggal pilihan lebih kecil dari tanggal nomor surat terakhir
            $query2 = "SELECT nomor_surat_keluar, sub_nomor_surat_keluar FROM surat_keluar WHERE tanggal_surat = '$tgl_pilihan' ORDER BY nomor_surat_keluar DESC, sub_nomor_surat_keluar DESC LIMIT 1;
            ";
            $result2 = $this->db->query($query2)->result();

            $tanggalBaru = $tgl_pilihan;

            while ($result2 == NULL){
                $tanggalBaru = date("Y-m-d", strtotime("-1 days", strtotime($tanggalBaru)));
                $query2 = "SELECT nomor_surat_keluar, sub_nomor_surat_keluar FROM surat_keluar WHERE tanggal_surat = '$tanggalBaru' ORDER BY nomor_surat_keluar DESC, sub_nomor_surat_keluar DESC LIMIT 1;
                ";
                $result2 = $this->db->query($query2)->result();
            }

            $nomor_keluardb = $result2[0]->nomor_surat_keluar;
            $query3 = "SELECT nomor_surat_keluar, sub_nomor_surat_keluar FROM surat_keluar WHERE nomor_surat_keluar = '$nomor_keluardb' AND year(tanggal_surat)=year('$tanggalBaru') ORDER BY sub_nomor_surat_keluar DESC LIMIT 1;
            ";
            $result3 = $this->db->query($query3)->result();

            $no_urut = $result3[0]->nomor_surat_keluar;
            $sub_no_urut = $result3[0]->sub_nomor_surat_keluar + 1;
        }

        if($sub_no_urut != "0"){
            $no_urut_format = sprintf("%04d", $no_urut);
            $no_surat_generate = "NOMOR ".$derajat_pilihan."-".$no_urut_format.".".$sub_no_urut."/15040/".$kodeklasif_pilihan.".".$kodesubklasif_pilihan."/".substr($tgl_pilihan, 0, 4);
        }else{
            $no_urut_format = sprintf("%04d", $no_urut);
            $no_surat_generate = "NOMOR ".$derajat_pilihan."-".$no_urut_format."/15040/".$kodeklasif_pilihan.".".$kodesubklasif_pilihan."/".substr($tgl_pilihan, 0, 4);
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
            'id_sub'        => $this->input->post('sub_klasifikasi'),
            'no_urut'       => $this->input->post('no_urut'),
            'sub_no_urut'   => $this->input->post('sub_no_urut'),
            'derajat'       => $this->input->post('derajat_surat'),
            'tanggal'       => date('Y-m-d', strtotime($this->input->post('tanggal'))),
            'alamat'        => $this->input->post('alamat_penerima'),
            'no_generate'   => $this->input->post('nomor_surat_keluar'),
            'perihal'       => $this->input->post('perihal'),
        );
         $SQL = "
         INSERT INTO surat_keluar(id_surat_keluar, id_sub_klasifikasi, nomor_surat_keluar, sub_nomor_surat_keluar, derajat_surat, tanggal_surat, alamat_penerima, no_surat_keluar_generate, perihal, created_at, id_pengguna) VALUES (?,?,?,?,?,?,?,?,?,?,?)
         ";
 
         $this->db->query($SQL, [
             NULL,
             $data['id_sub'],
             $data['no_urut'],
             $data['sub_no_urut'],
             $data['derajat'],
             $data['tanggal'],
             $data['alamat'],
             $data['no_generate'],
             $data['perihal'],
             date('Y-m-d H:i:s'),
             NULL
         ]);
         return $this->db->affected_rows();
     }

     public function get_all_surat()
     {
        $query =   "SELECT *
                    FROM surat_keluar ORDER BY tanggal_surat DESC, nomor_surat_keluar DESC, sub_nomor_surat_keluar DESC";
        $result = $this->db->query($query)->result();
        return $result;
     }

     public function insert_file($nama_file, $nomor_surat)
     {
        $this->db->set('nama_file', $nama_file);
        $this->db->where('no_surat_keluar_generate', $nomor_surat);
        $this->db->update('surat_keluar');
        return $this->db->affected_rows();
     }

     public function cari_nomor()
     {
        $no_urut = $this->input->post('no_urut');
        $sub_no_urut = $this->input->post('sub_no_urut');
        $tahun = substr($this->input->post('tanggal'), 0, 4);
        $hasil = $this->db->get_where('surat_keluar', ['nomor_surat_keluar' => $no_urut, 'sub_nomor_surat_keluar' => $sub_no_urut, "YEAR(tanggal_surat)" => $tahun])->row_array();
        return $hasil;
     }
}
