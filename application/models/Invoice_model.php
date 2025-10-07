<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Invoice_model extends CI_Model {

    public function create($data){
        $this->db->insert('invoices', $data);
        return $this->db->insert_id();
    }

    public function addItem($data){
        return $this->db->insert('invoice_items', $data);
    }

    public function getAll(){
        $this->db->select('invoices.*, SUM(invoice_items.quantity * invoice_items.price) as total_amount');
        $this->db->from('invoices');
        $this->db->join('invoice_items', 'invoice_items.invoice_id = invoices.id', 'left');
        $this->db->group_by('invoices.id');
        return $this->db->get()->result();
    }

    public function getInvoiceItems($invoice_id){
        $this->db->select('invoice_items.*, products.name as product_name');
        $this->db->from('invoice_items');
        $this->db->join('products', 'products.id = invoice_items.product_id');
        $this->db->where('invoice_items.invoice_id', $invoice_id);
        return $this->db->get()->result();
    }
    
     public function getInvoicesCount() {
        return $this->db->count_all('invoices');
    }

     public function getRecentInvoices($limit = 5) {
        $this->db->order_by('id', 'desc');
        $this->db->limit($limit);
        return $this->db->get('invoices')->result();
    }

    public function getSalesChartLast7Days() {
        $dates = [];
        $sales = [];

        for($i=6; $i>=0; $i--) {
            $day = date('Y-m-d', strtotime("-$i days"));
            $total = $this->db
                ->select('SUM(quantity * price) AS total')
                ->from('invoice_items')
                ->join('invoices', 'invoices.id = invoice_items.invoice_id')
                ->where('DATE(invoices.created_at)', $day)
                ->get()
                ->row()
                ->total ?? 0;

            $dates[] = $day;
            $sales[] = (float)$total;
        }

        return ['labels' => $dates, 'sales' => $sales];
    }
}
