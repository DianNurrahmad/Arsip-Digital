<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class SuratMasuk extends CI_Controller 
{
    public function __construct() {
        parent::__construct();
        $this->load->model('SuratMasuk_model');
        $this->load->helper(array('form', 'url'));
    }

    public function index(){
        $data['title'] = 'Surat masuk';
        $data['user'] = $this->db->get_where('user',['email' => 
        $this->session->userdata('email')])->row_array();

        $data['surat'] = $this->SuratMasuk_model->get_all();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('letter/index', $data);
        $this->load->view('templates/footer');
    }
    public function tambah() {
    $upload = '';

    // Cek apakah file diupload dan tidak kosong
    if (isset($_FILES['upload']) && $_FILES['upload']['name'] != '') {
        $config['upload_path'] = FCPATH . 'uploads/'; // gunakan folder uploads
        $config['allowed_types'] = 'pdf';
        $config['max_size'] = 5120; // 5MB

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload('upload')) {
            $error = $this->upload->display_errors('<div class="alert alert-danger">', '</div>');
            $this->session->set_flashdata('message', $error);
            redirect('SuratMasuk');
            return;
        } else {
            $upload = $this->upload->data('file_name');
        }
    }

    // Simpan data surat masuk
    $data = [
        'tgl_surat_masuk' => date('Y-m-d H:i:s'),
        'name'            => $user['name'],//???
        'no_surat'        => $this->input->post('no_surat'),
        'tgl_surat'       => $this->input->post('tgl_surat'),
        'pengirim'        => $this->input->post('pengirim'),
        'perihal'         => $this->input->post('perihal'),
        'sifat_surat'     => $this->input->post('sifat_surat'),
        'upload'          => $upload,
        'tgl_retensi'     => date('Y-m-d', strtotime("+1 year")),
        'disposisi'       => $this->input->post('disposisi')
    ];

    $this->SuratMasuk_model->insert($data);
    $this->session->set_flashdata('message', '<div class="alert alert-success">Surat berhasil ditambahkan!</div>');
    redirect('SuratMasuk');
}


    public function delete($id) {
        $this->SuratMasuk_model->delete($id);
        redirect('SuratMasuk');
    }

    public function view($id) {
        $data['surat'] = $this->SuratMasuk_model->get_by_id($id);
        $this->load->view('surat_masuk/view', $data);
    }

    public function edit($id) {
        $data['surat'] = $this->SuratMasuk_model->get_by_id($id);
        $this->load->view('surat_masuk/edit', $data);
    }

    public function update($id) {
        $data = $this->input->post();
        $this->SuratMasuk_model->update($id, $data);
        redirect('SuratMasuk');
    }
    
}