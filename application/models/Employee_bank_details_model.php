<?php
class Employee_bank_details_model extends CI_Model
{

    private $table = "employee_bank_details";
    private $id = "bank_id";


    public function __construct()
    {
        parent::__construct();
    }

    // Get table name
    public function get_table()
    {
        return $this->table;
    }


    // // Fetch all expenses with optional order
    // public function get_all_bank_accounts($order_by = '')
    // {
    //     if ($order_by) {
    //         $this->db->order_by($this->id, $order_by);
    //     }
    //     $this->db->where($this->table . '.active', '1');
    //     $query = $this->db->get($this->table);
    //     return $query->num_rows() > 0 ? $query->result_array() : [];
    // }

    // Update your get_all_bank_accounts method to join with employees table
public function get_all_bank_accounts($order_by = '') {
    if ($order_by) {
        $this->db->order_by($this->id, $order_by);
    }
    $this->db->select('employee_bank_details.*, employees.name as employee_name');
    $this->db->join('employees', 'employees.employee_id = employee_bank_details.employee_id');
    $this->db->where($this->table . '.active', '1');
    $query = $this->db->get($this->table);
    return $query->num_rows() > 0 ? $query->result_array() : [];
}

public function get_bank_accounts_by_employee($employee_id) {
    $this->db->where('employee_id', $employee_id);
    $this->db->where('active', '1');
    $query = $this->db->get($this->table);
    return $query->result_array();
}


    public function get_bank_account_by_id($id)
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
}
