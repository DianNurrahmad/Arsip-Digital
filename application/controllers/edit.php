<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Menu extends CI_Controller 
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Menu_model'); // jika pakai model
        $this->load->library('form_validation');
        is_logged_in(); // opsional: jika pakai helper untuk auth
    }

    public function index()
    {
        $data['title'] = 'Menu Management';
        $data['user'] = $this->db->get_where('user', ['email' => $this->session->userdata('email')])->row_array();
        $data['menu'] = $this->db->get('user_menu')->result_array();

        $this->form_validation->set_rules('menu', 'Menu', 'required');

        if ($this->form_validation->run() == false) {
            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar', $data);
            $this->load->view('templates/topbar', $data);
            $this->load->view('menu/index', $data); // view utama
            $this->load->view('templates/footer');
        } else {
            $this->db->insert('user_menu', ['menu' => $this->input->post('menu')]);
            $this->session->set_flashdata('message', '<div class="alert alert-success">New menu added!</div>');
            redirect('menu');
        }
    }

    public function edit($id)
    {
        $this->form_validation->set_rules('menu', 'Menu', 'required');

        if ($this->form_validation->run() == false) {
            // Jika validasi gagal
            $this->session->set_flashdata('message', '<div class="alert alert-danger">Menu name is required.</div>');
        } else {
            $this->db->where('id', $id);
            $this->db->update('user_menu', ['menu' => $this->input->post('menu')]);

            $this->session->set_flashdata('message', '<div class="alert alert-success">Menu updated successfully!</div>');
        }

        redirect('menu');
    }
}
