<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Categories extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Category_model');
        $this->load->model('Product_model');
        $this->load->helper(['url','form']);
        $this->load->library(['session','upload']);
        
        // Only admin can access
        if($this->session->userdata('role') != 'admin'){
            redirect('auth/login');
        }
    }

    public function index() {
        $data['categories'] = $this->Category_model->getAll();
          $this->load->view('components/header');
        $this->load->view('components/leftbar');
        $this->load->view('category/category_list',$data);
        $this->load->view('components/footer');
    }

    public function add() {
        if($this->input->post()) {
            $config['upload_path'] = './uploads/categories/';
            $config['allowed_types'] = 'jpg|jpeg|png';
            $config['max_size'] = 2048;

            if (!is_dir($config['upload_path'])) {
                mkdir($config['upload_path'], 0777, true);
            }

            $this->upload->initialize($config);

            $image = null;
            if($this->upload->do_upload('image')){
                $image = 'uploads/categories/' . $this->upload->data('file_name');
            }

            $data = [
                'name' => $this->input->post('name'),
                'description' => $this->input->post('description'),
                'image' => $image
            ];

            $this->Category_model->insert($data);
            redirect('categories');
        }
        $this->load->view('components/header');
        $this->load->view('components/leftbar');
        $this->load->view('category/add_category');
        $this->load->view('components/footer');
    }

    public function edit($id) {
        $data['category'] = $this->Category_model->getById($id);

        if($this->input->post()) {
            $updateData = [
                'name' => $this->input->post('name'),
                'description' => $this->input->post('description'),
            ];

            if(!empty($_FILES['image']['name'])){
                $config['upload_path'] = './uploads/categories/';
                $config['allowed_types'] = 'jpg|jpeg|png';
                $config['max_size'] = 2048;

                if (!is_dir($config['upload_path'])) {
                    mkdir($config['upload_path'], 0777, true);
                }

                $this->upload->initialize($config);
                if($this->upload->do_upload('image')){
                    $updateData['image'] = 'uploads/categories/' . $this->upload->data('file_name');
                }
            }

            $this->Category_model->update($id, $updateData);
            redirect('categories');
        }
        $this->load->view('components/header'); 
        $this->load->view('components/leftbar');
        $this->load->view('category/update_category', $data);
        $this->load->view('components/footer');
    }

    public function view_products_category($id) {
        $data['products'] = $this->Product_model->getByCategoryId($id);

        $this->load->view('components/header'); 
        $this->load->view('components/leftbar');
        $this->load->view('category/category_products', $data);
        $this->load->view('components/footer');
    }

    public function delete($id) {
        $this->Category_model->delete($id);
        redirect('categories');
    }
}
