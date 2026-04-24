<?php
class CropMaintenance_model extends CI_Model {
    protected $table = 'crop_maintenance_followups';

    // public function add_followup($data) {
    //     return $this->db->insert($this->table, $data);
    // }
    public function add_followup($data) {
    // Handle both single task and multiple tasks
    if (isset($data[0])) { // Check if it's an array of tasks
        return $this->db->insert_batch($this->table, $data);
    } else { // Single task
        return $this->db->insert($this->table, $data);
    }
}

public function update_followup($data) {
    // Handle both single task and multiple tasks
    if (isset($data[0])) { // Check if it's an array of tasks
        return $this->db->update_batch($this->table, $data);
    } else { // Single task
        return $this->db->update($this->table, $data);
    }
}


    public function get_upcoming_tasks($days = 7) {
        $today = date('Y-m-d');
        $upcoming_date = date('Y-m-d', strtotime("+$days days"));

        $this->db->select('f.*, c.crop_name,c.plant_variety_code, c.field_name')
                 ->from($this->table . ' f')
                 ->join('crops c', 'f.crop_id = c.crop_id')
                 ->where('f.status', 'pending')
                 ->where('f.due_date <=', $upcoming_date)
                 ->order_by('f.due_date', 'ASC');

        return $this->db->get()->result_array();
    }


    public function get_todays_tasks() {
    $today = date('Y-m-d');

    $this->db->select('f.*, c.crop_name, c.plant_variety_code, c.field_name')
             ->from($this->table . ' f')
             ->join('crops c', 'f.crop_id = c.crop_id')
             ->where('f.status', 'pending')
             ->where('f.due_date', $today)
             ->order_by('f.due_date', 'ASC');

    return $this->db->get()->result_array();
}

    public function update_task_status($id, $status)
{
    $this->db->where('id', $id);
    return $this->db->update($this->table, ['status' => $status]);
}



}
?>
