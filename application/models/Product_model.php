<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Product_model extends CI_Model {

    public function getAll(){
        return $this->db->get('products')->result();
    }

    public function insert($data){
        return $this->db->insert('products', $data);
    }

    public function getById($id){
        return $this->db->get_where('products', ['id'=>$id])->row();
    }

    public function update($id, $data){
        $this->db->where('id', $id);
        return $this->db->update('products', $data);
    }

    public function delete($id){
        $this->db->where('id', $id);
        return $this->db->delete('products');
    }
    
   public function getAllWithSupplier() {
    $this->db->select('products.id, products.name, products.sku, products.supplier_id, products.price, products.stock, products.created_at, suppliers.name AS supplier_name');
    $this->db->from('products');
    $this->db->join('suppliers', 'suppliers.id = products.supplier_id', 'left'); // left join
    $this->db->order_by('products.id', 'DESC'); // optional: order by latest products
    return $this->db->get()->result();
}
    public function getProductsCount() {
        return $this->db->count_all('products');
    }
    public function getLowStockCount() {
        $this->db->where('stock <', 10);
        return $this->db->count_all_results('products');
    }
    public function getRecentProducts($limit = 5) {
        $this->db->select('products.*, suppliers.name as supplier_name');
        $this->db->from('products');
        $this->db->join('suppliers', 'suppliers.id = products.supplier_id', 'left');
        $this->db->order_by('products.id', 'desc');
        $this->db->limit($limit);
        return $this->db->get()->result();
    }

    public function getByCategoryId($id){
        $this->db->select('products.id, products.name, products.sku, products.supplier_id, products.price, products.stock, products.created_at, suppliers.name AS supplier_name');
        $this->db->from('products');
        $this->db->where('category_id', $id);
        $this->db->join('suppliers', 'suppliers.id = products.supplier_id', 'left'); // left join
        $this->db->order_by('products.id', 'DESC'); // optional: order by latest products
        return $this->db->get()->result();
    }

    public function getBySupplierId($id){
        $this->db->select('products.id, products.name, products.sku, products.supplier_id, products.price, products.stock, products.created_at, suppliers.name AS supplier_name');
        $this->db->from('products');
        $this->db->where('supplier_id', $id);
        $this->db->join('suppliers', 'suppliers.id = products.supplier_id', 'left'); // left join
        $this->db->order_by('products.id', 'DESC'); // optional: order by latest products
        return $this->db->get()->result();
    }


}
