<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Suppliers extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if(!$this->session->userdata('user_id')) redirect('auth/login');
        $this->load->model('Supplier_model');
        $this->load->model('Product_model');
        $this->load->helper('url');
    }

    public function index() {
        $data['suppliers'] = $this->Supplier_model->getAll();
        $this->load->view('components/header');
        $this->load->view('components/leftbar');
        $this->load->view('suppliers/suppliers_list', $data);
        $this->load->view('components/footer');
    }

    public function add() {
        if($this->input->post()){
            $data = [
                'name'    => $this->input->post('name'),
                'contact' => $this->input->post('contact'),
                'email'   => $this->input->post('email'),
                'address' => $this->input->post('address')
            ];
            $this->Supplier_model->insert($data);
            redirect('suppliers');
        }
        $this->load->view('components/header');
        $this->load->view('components/leftbar');
        $this->load->view('suppliers/add_supplier');
        $this->load->view('components/footer');
    }

    public function edit($id) {
        $data['supplier'] = $this->Supplier_model->getById($id);
        if($this->input->post()){
            $update = [
                'name'    => $this->input->post('name'),
                'contact' => $this->input->post('contact'),
                'email'   => $this->input->post('email'),
                'address' => $this->input->post('address')
            ];
            $this->Supplier_model->update($id, $update);
            redirect('suppliers');
        }
        $this->load->view('components/header');
        $this->load->view('components/leftbar');
        $this->load->view('suppliers/edit_supplier', $data);
        $this->load->view('components/footer');
    }
    public function view_products_supplier($id) {
        $data['products'] = $this->Product_model->getBySupplierId($id);
        $data['supplier'] = $this->Supplier_model->getById($id);    
        $this->load->view('components/header');
        $this->load->view('components/leftbar');
        $this->load->view('suppliers/suppliers_product', $data);
        $this->load->view('components/footer');


    }


    public function delete($id) {
        $this->Supplier_model->delete($id);
        redirect('suppliers');
    }
}
