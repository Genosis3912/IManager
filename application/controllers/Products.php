<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Products extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if(!$this->session->userdata('user_id')) redirect('auth/login');
        $this->load->model('Product_model');
        $this->load->model('Supplier_model');
        $this->load->model('Category_model');
        $this->load->helper('url');
    }

    public function index() {
        $data['products'] = $this->Product_model->getAllWithSupplier();
        $this->load->view('components/header');
        $this->load->view('components/leftbar');
        $this->load->view('products/product_list', $data);
        $this->load->view('components/footer');
    }

   public function add() {
        $data['suppliers'] = $this->Supplier_model->getAll(); // fetch suppliers
        $data['categories'] = $this->Category_model->getAll();
        if($this->input->post()){
            $insert_data = [
                'name' => $this->input->post('name'),
                'sku' => $this->input->post('sku'),
                'supplier_id' => $this->input->post('supplier_id'),
                'category_id' => $this->input->post('category_id'),
                'price' => $this->input->post('price'),
                'stock' => $this->input->post('stock'),
                'created_at' => date('Y-m-d H:i:s')
            ];

            $this->Product_model->insert($insert_data);
            redirect('products'); // redirect to product list
        }
$this->load->view('components/header');
        $this->load->view('components/leftbar');
        $this->load->view('products/add_product', $data);
        $this->load->view('components/footer');
    }

    public function edit($id) {
        $data['product'] = $this->Product_model->getById($id);
        $data['suppliers'] = $this->Supplier_model->getAll();
        $data['categories'] = $this->Category_model->getAll();
        if($this->input->post()){
            $update_data = [
                'name' => $this->input->post('name'),
                'sku' => $this->input->post('sku'),
                'supplier_id' => $this->input->post('supplier_id'),
                'category_id' => $this->input->post('category_id'),
                'price' => $this->input->post('price'),
                'stock' => $this->input->post('stock'),
            ];
            $this->Product_model->update($id, $update_data);
            redirect('products');
        }
$this->load->view('components/header');
        $this->load->view('components/leftbar');
        $this->load->view('products/edit_product', $data);
        $this->load->view('components/footer');
    }

    public function delete($id) {
        $this->Product_model->delete($id);
        redirect('products');
    }
}
