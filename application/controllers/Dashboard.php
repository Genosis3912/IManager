<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if(!$this->session->userdata('user_id')) redirect('auth/login');
        $this->load->model('Product_model', 'product');
        $this->load->model('Invoice_model','invoice');
        $this->load->model('Supplier_model','supplier');
        $this->load->helper('url');
    }

    public function index() {
        // Fetch data from model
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
}
