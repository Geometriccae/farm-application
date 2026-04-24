<?php

class Employee_model extends CI_Model
{


    private $table = "employees";
    private $id = "employee_id";
    private $history_table = "employee_history";
    private $history_id ="id";

    public function __construct()
    {
        parent::__construct();
    }

    public function get_table()
    {
        return $this->table;
    }

    // public function get_all_employees($order_by = '')
    // {
    //     if ($order_by) {
    //         $this->db->order_by($this->id, $order_by);
    //     }
    //     $this->db->where($this->table . '.active', '1');
    //     $query = $this->db->get($this->table);
    //     return $query->num_rows() > 0 ? $query->result_array() : [];
    // }

    public function get_all_employees($order_by = '')
{
    $this->db->where($this->table . '.active', '1');
    $this->db->where($this->table . '.job_status', '1'); // Filter only working employees

    if ($order_by) {
        $this->db->order_by($this->id, $order_by);
    }

    $query = $this->db->get($this->table);
    return $query->num_rows() > 0 ? $query->result_array() : [];
}

   public function get_employee_history($employee_id)
    {
        $this->db->where('employee_id', $employee_id);
        $query = $this->db->get($this->history_table);
        return $query->num_rows() > 0 ? $query->result_array() : [];
    }

    public function get_employee_by_id($id)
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

    // public function update_data($data, $id)
    // {
    //     $this->db->where($this->id, $id);
    //     $this->db->where($this->table . '.active', '1');
    //     $query = $this->db->update($this->table, $data);
    //     return $query;
    // }


    //this method update employee and employee history
    public function update_data($data, $id)
    {
        // Get the current employee data before updating
        $current_data = $this->get_employee_by_id($id);

        // Update the employee data
        $this->db->where($this->id, $id);
        $this->db->where($this->table . '.active', '1');
        $query = $this->db->update($this->table, $data);

        // If the update is successful, log the changes in the history table
        if ($query) {
            $history_data = [
                'employee_id' => $id,
                'category' => $data['category'] ?? $current_data['category'],
                'position' => $data['position'] ?? $current_data['position'],
                'salary' => $data['salary'] ?? $current_data['salary'],
                'salary_period' => $data['salary_period'] ??  $current_data['salary_period']
            ];
            $this->db->insert($this->history_table, $history_data);
        }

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



    // employee history related methods
    public function delete_employee_history_data($id)
    {
        $this->db->where($this->history_id, $id);
        $query = $this->db->delete($this->history_table);
        return $query;
    }

   

}
?>