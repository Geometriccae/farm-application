<?php

class Buyer_model extends CI_Model
{
    private $table = "buyer_details"; // Table name
    private $id = "buyer_id";         // Primary key

    public function __construct()
    {
        parent::__construct();
    }

    // Get table name
    public function get_table()
    {
        return $this->table;
       
    }

    // Fetch all crop codes from the crops table for the dropdown (commodities)
    public function get_all_crop_codes()
    {
        $this->db->select('crop_code');
        $query = $this->db->get('crops');
        return $query->result();
    }

    // Fetch all buyers with optional order
    public function get_all_buyers($order_by = '')
    {
        if ($order_by) {
            $this->db->order_by($this->id, $order_by);
        }
        $this->db->where($this->table . '.active', '1');
        $query = $this->db->get($this->table);
        return $query->num_rows() > 0 ? $query->result_array() : [];
    }

    // Fetch a single buyer by ID
    public function get_buyer_by_id($id)
    {
        $this->db->where($this->id, $id);
        $this->db->where($this->table . '.active', '1');
        $query = $this->db->get($this->table);
        return $query->num_rows() > 0 ? $query->row_array() : [];
    }

    // Add a new buyer
    public function add_data($data)
    {
        $query = $this->db->insert($this->table, $data);
        return $query;
    }

    // Update an existing buyer's data
    public function update_data($data, $id)
    {
        $this->db->where($this->id, $id);
        $this->db->where($this->table . '.active', '1');
        $query = $this->db->update($this->table, $data);
        return $query;
    }

    // Soft delete a buyer by setting active to 0
    public function delete_data($id)
    {
        $this->db->where($this->id, $id);
        // $this->db->where($this->table . '.active', '1');
        // $query = $this->db->update($this->table, ['active' => '0']);
        // return $query;
        return $this->db->delete($this->table);
    }


     //additional methods as per requirement
     public function get_buyer_name($buyer_id) {
        $this->db->select('buyer_name');
        $this->db->from($this->table); // Correct table name
        $this->db->where('buyer_id', $buyer_id);
        $query = $this->db->get();
    
        if ($query->num_rows() > 0) {
            return $query->row()->buyer_name;
        } else {
            return "Unknown Buyer"; // Handle cases where no buyer is found
        }
    }
}

?>
