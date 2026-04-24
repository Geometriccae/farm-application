<?php
class Running_expense_entry_model extends CI_Model
{
    private $table = "running_expenses_entry";
    private $id = "id";

    public function __construct()
    {
        parent::__construct();
    }

    public function get_all_running_expenses_entry()
    {
        $this->db->where('active', '1');
        $query = $this->db->get($this->table);
        return $query->num_rows() > 0 ? $query->result_array() : [];
    }

    public function get_running_expenses_entry_by_id($id)
    {
        $this->db->where($this->id, $id);
        $this->db->where('active', '1');
        $query = $this->db->get($this->table);
        return $query->num_rows() > 0 ? $query->row_array() : [];
    }

    public function add_data($data)
    {
        return $this->db->insert($this->table, $data);
    }

    public function update_data($data, $id)
    {
        $this->db->where($this->id, $id);
        return $this->db->update($this->table, $data);
    }

    public function delete_data($id)
    {
        $this->db->where($this->id, $id);
        // return $this->db->update($this->table, ['active' => '0']);
        return $this->db->delete($this->table);
    }

    //master data update it will change all fields
    public function update_entries_by_expense_name($old_name, $new_data)
{
    $this->db->where('nature_of_expense', $old_name);
    return $this->db->update($this->table, $new_data);
}
}
?>