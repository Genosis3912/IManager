<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->model('Product_model', 'product');
        $this->load->model('Invoice_model','invoice');
        $this->load->model('Supplier_model','supplier');

        // Only admin can access
        if($this->session->userdata('role') != 'admin'){
            redirect('auth/login');
        }
    }

    // Dashboard / Reports
    public function dashboard(){
        // Total Users
        $data['total_users'] = $this->User_model->countAll();

        // Total Products
        $data['total_products'] = $this->db->count_all('products');

        // Total Suppliers
        $data['total_suppliers'] = $this->db->count_all('suppliers');
        // Total Invoices & Revenue
        $data['total_invoices'] = $this->db->count_all('invoices');
        $data['total_revenue'] = $this->db->select_sum('total')->get('invoices')->row()->total ?? 0;
        $data['products_count']   = $this->product->getProductsCount();
        $data['suppliers_count']  = $this->supplier->getSuppliersCount();
        $data['invoices_count']   = $this->invoice->getInvoicesCount();
        $data['low_stock_count']  = $this->product->getLowStockCount();
        $data['recent_products']  = $this->product->getRecentProducts();
        $data['recent_invoices']  = $this->invoice->getRecentInvoices();
        $chartData = $this->invoice->getSalesChartLast7Days();
        $data['chart_labels'] = $chartData['labels'];
        $data['chart_data']   = $chartData['sales'];

        // Load views
        $this->load->view('components/header');
        $this->load->view('components/leftbar');
        $this->load->view('dashboard', $data);
        $this->load->view('components/footer');
    }

    // Manage Users List
    public function users(){
        $data['users'] = $this->User_model->getAll();
        $this->load->view('components/header');
        $this->load->view('components/leftbar');
        $this->load->view('admin/users_list', $data);
        $this->load->view('components/footer');
    }

    // Add User
    public function add_user(){
        if($this->input->post()){
            $data = [
                'username' => $this->input->post('name'),
                'email' => $this->input->post('email'),
                'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
                'role' => $this->input->post('role'),
            ];
            $this->User_model->insert($data);
            redirect('admin/users');
        }
        $this->load->view('components/header');
        $this->load->view('components/leftbar');
        $this->load->view('admin/edit_user');
        $this->load->view('components/footer');
    }

    // Edit User
    public function edit_user($id){
        $data['user'] = $this->User_model->getById($id);

        if($this->input->post()){
            $update_data = [
                'username' => $this->input->post('name'),
                'email' => $this->input->post('email'),
                'role' => $this->input->post('role'),
            ];

            if($this->input->post('password')) {
                $update_data['password'] = password_hash($this->input->post('password'), PASSWORD_DEFAULT);
            }

            $this->User_model->update($id, $update_data);
            redirect('admin/users');
        }
        $this->load->view('components/header');
        $this->load->view('components/leftbar');
        $this->load->view('admin/edit_user', $data);
        $this->load->view('components/footer');
    }

    // Delete User
    public function delete_user($id){
        $this->User_model->delete($id);
        redirect('admin/users');
    }
}
