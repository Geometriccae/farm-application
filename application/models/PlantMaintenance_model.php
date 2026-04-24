<?php
class PlantMaintenance_model extends CI_Model
{
    protected $table = 'plant_maintenance_master';

    public function get_tasks_by_plant($plant_id, $variety_code)
    {
        $this->db->select('plant_maintenance_master.*, plants.plant_name');
        $this->db->from($this->table);
        $this->db->join('plants', 'plants.plant_id = plant_maintenance_master.plant_id');
        $this->db->where('plant_maintenance_master.plant_id', $plant_id);
        $this->db->where('plant_maintenance_master.variety_code', $variety_code);
        return $this->db->get()->result_array();
    }

    public function add_task($data)
    {
        return $this->db->insert($this->table, $data);
    }

    public function get_maintenance_by_id($id)
    {
        return $this->db->get_where($this->table, ['id' => $id])->row();
    }

    public function update_task($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }

    public function delete_task($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete($this->table);
    }

    public function get_tasks_by_plants($plant_id, $variety_code)
{
    $this->db->where('plant_id', $plant_id);
    $this->db->where('variety_code', $variety_code);
    $query = $this->db->get('plant_maintenance_master');
    return $query->result();
}

 public function get_all_maintenance()
{
    $this->db->select('plant_maintenance_master.*, plants.plant_name as plant_name');
    $this->db->from('plant_maintenance_master');
    $this->db->join('plants', 'plants.plant_id = plant_maintenance_master.plant_id');
    return $this->db->get()->result();
}
}

