<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Invoices extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if(!$this->session->userdata('user_id')) redirect('auth/login');
        $this->load->model('Invoice_model');
        $this->load->model('Product_model');
        $this->load->helper('url');
    }

    public function index() {
        $data['invoices'] = $this->Invoice_model->getAll();
        $this->load->view('components/header');
       
        $this->load->view('components/leftbar');
        $this->load->view('invoices/invoices_list', $data);
         $this->load->view('components/footer');
    }

    public function create() {
    if($this->input->post()) {
        $customer_name = $this->input->post('customer_name');
        $products = $this->input->post('product'); // array of product IDs
        $quantity = $this->input->post('quantity'); // array of quantities

        $total = 0;

        // Calculate total
        foreach($products as $index => $product_id){
            $product = $this->db->get_where('products', ['id' => $product_id])->row();
            $total += $product->price * $quantity[$index];
        }

        // Insert invoice
        $invoice_data = [
            'customer_name' => $customer_name,
            'total' => $total,
            'created_at' => date('Y-m-d H:i:s')
        ];
        $this->db->insert('invoices', $invoice_data);
        $invoice_id = $this->db->insert_id();

        // Insert invoice items
        foreach($products as $index => $product_id){
            $item_data = [
                'invoice_id' => $invoice_id,
                'product_id' => $product_id,
                'quantity' => $quantity[$index],
                'price' => $this->db->get_where('products', ['id' => $product_id])->row()->price
            ];
            $this->db->insert('invoice_items', $item_data);

            // Reduce stock
            $this->db->set('stock', 'stock - '.$quantity[$index], FALSE)
                     ->where('id', $product_id)
                     ->update('products');
        }

        redirect('invoices'); // redirect to invoice list
    }

    // Load product list for dropdown in form
    $data['products'] = $this->db->get('products')->result();
    $this->load->view('components/header'); 
    $this->load->view('components/leftbar');
    $this->load->view('invoices/add_invoice', $data);
    $this->load->view('components/footer');
}

   public function view($id) {
    // Get the invoice details
    $this->db->where('id', $id);
    $data['invoice'] = $this->db->get('invoices')->row();

    // Get invoice items
    $data['items'] = $this->Invoice_model->getInvoiceItems($id);

    // Check if invoice exists
    if(!$data['invoice']) {
        show_404();
    }
    $this->load->view('components/header'); 
    $this->load->view('components/leftbar');
    $this->load->view('invoices/view_invoice', $data);
    $this->load->view('components/footer');
}

}
