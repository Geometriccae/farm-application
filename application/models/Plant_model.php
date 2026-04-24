<?php
class Plant_model extends CI_Model
{

    private $table = "plants";
    private $id = "plant_id";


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
    public function get_all_plants($order_by = '')
    {
        if ($order_by) {
            $this->db->order_by($this->id, $order_by);
        }
        $this->db->where($this->table . '.active', '1');
        $query = $this->db->get($this->table);
        return $query->num_rows() > 0 ? $query->result_array() : [];
    }


    public function get_plant_by_id($id)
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


    public function delete_data($id)
    {
        $this->db->where($this->id, $id);
        // $this->db->where( '.active', '1');
        return $this->db->delete($this->table);
    }


    //Additional methods as per requirement

    public function get_plant_details_by_id($plant_id)
    {
        $this->db->select('*');
        $this->db->from('plants');
        $this->db->where('plant_id', $plant_id);
        return $this->db->get()->row_array();
    }


    //------------------ This below method used to update plant details in yield record and crops table----------------------
    // Get plant by ID
    public function got_plant_by_id($id) {
        return $this->db->get_where('plants', ['plant_id' => $id])->row_array();
    }

    // Update plant data and synchronize related tables
    public function update_data($data, $id) {
        // Start transaction
        $this->db->trans_start();
        
        // Get the old plant data before updating
        $old_plant = $this->got_plant_by_id($id);
        
        // Update the plant record
        $this->db->where('plant_id', $id);
        $result = $this->db->update('plants', $data);
        
        if ($result) {
            // If update was successful, check for changed fields
            $changed_fields = [];
            
            foreach ($data as $key => $value) {
                if (isset($old_plant[$key]) && $old_plant[$key] != $value) {
                    $changed_fields[$key] = $value;
                }
            }
            
            if (!empty($changed_fields)) {
                // Update related crops
                $this->update_related_crops($id, $changed_fields);
                
                // Update related yield records
                $this->update_related_yield_records($id, $changed_fields);
            }
        }
        
        // Complete transaction
        $this->db->trans_complete();
        
        return $result;
    }

    // Update related crops when plant data changes
    private function update_related_crops($plant_id, $update_data) {
        $crop_update = [];
        
        // Map plant fields to crop fields
        $field_mapping = [
            'plant_name' => 'crop_name',
            'plant_code' => 'plant_code',
            'plant_variety' => 'plant_variety',
            'plant_variety_code' => 'plant_variety_code',
            'plant_yield_units' => 'plant_yield_units',
            'plant_season' => 'plant_season',
            'plant_season_code' => 'plant_season_code',
            'plant_duration' => 'plant_duration',
            'plant_yield_per_season' => 'plant_yield_per_season'
        ];
        
        foreach ($update_data as $plant_field => $value) {
            if (isset($field_mapping[$plant_field])) {
                $crop_update[$field_mapping[$plant_field]] = $value;
            }
        }
        
        if (!empty($crop_update)) {
            $this->db->where('plant_id', $plant_id);
            $this->db->update('crops', $crop_update);
        }
    }

    // Update related yield records when plant data changes
    private function update_related_yield_records($plant_id, $update_data) {
        $yield_update = [];
        
        // Map plant fields to yield record fields
        $field_mapping = [
            'plant_name' => 'plant_name',
            'plant_variety_code' => 'plant_variety_code',
            'plant_season' => 'plant_season',
            'plant_season_code' => 'plant_season_code',
            'plant_yield_quality' => 'plant_yield_quality',
            
        ];
        
        foreach ($update_data as $plant_field => $value) {
            if (isset($field_mapping[$plant_field])) {
                $yield_update[$field_mapping[$plant_field]] = $value;
            }
        }
        
        if (!empty($yield_update)) {
            $this->db->where('plant_id', $plant_id);
            $this->db->update('yield_records', $yield_update);
        }
    }

    
    //------------ This above method used to update plant details in yield record and crops table----------------------
  
    public function get_plant_name($plant_id)
{
    $this->db->select('plant_name');
    $this->db->where('plant_id', $plant_id);
    $query = $this->db->get('plants');
    return $query->row() ? $query->row()->plant_name : '';
}
}
