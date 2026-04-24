<?php
class SalesItem_model extends CI_Model
{

    private $table = "sales_items";
    private $id = "saleitem_id";

    public function __construct()
    {
        parent::__construct();
    }

    // Get table name
    public function get_table()
    {
        return $this->table;
    }



    // Fetch all expenses with optional order
    public function get_all_sales_item($order_by = '')
    {
        if ($order_by) {
            $this->db->order_by($this->id, $order_by);
        }
        $this->db->where($this->table . '.active', '1');
        $query = $this->db->get($this->table);
        return $query->num_rows() > 0 ? $query->result_array() : [];
    }


    public function get_sales_item_by_id($id)
    {
        $this->db->where($this->id, $id);
        $this->db->where($this->table . '.active', '1');
        $query = $this->db->get($this->table);
        return $query->num_rows() > 0 ? $query->row_array() : [];
    }

    

    public function add_data($data)
    {
        $query = $this->db->insert($this->table, $data);
        return $query;
    }



    public function update_data($data, $id)
    {
        $this->db->where($this->id, $id);
        $this->db->where($this->table . '.active', '1');
        $query = $this->db->update($this->table, $data);
        return $query;
    }


    public function delete_data($id)
    {
        $this->db->where($this->id, $id);
        // $this->db->where($this->table . '.active', '1');
        // $query = $this->db->update($this->table, ['active' => '0']);
        // return $query;
        return $this->db->delete($this->table);
    }


    //additional methods as per requirement

    public function get_sales_item_by_salesid($sales_id)
    {
        $this->db->where('sales_id', $sales_id); // Fetch by sales_id
        $this->db->where('active', '1'); // Only active records
        $query = $this->db->get('sales_items'); // Query the sales_items table
        return $query->num_rows() > 0 ? $query->result_array() : [];
    }
}
