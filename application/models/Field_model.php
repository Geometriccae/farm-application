<?php

class Field_model extends CI_Model
{

    private $table = "fields";
    private $id = "field_id";

    public function __construct()
    {
        parent::__construct();
    }

    public function get_table()
    {
        return $this->table;
    }

    public function get_all_fields($order_by = '')
    {
        if ($order_by) {
            $this->db->order_by($this->id, $order_by);
        }
        $this->db->where($this->table . '.active', '1');
        $query = $this->db->get($this->table);
        return $query->num_rows() > 0 ? $query->result_array() : [];
    }

    public function get_field_by_id($id)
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
        // $this->db->where($this->table . '.active', '1');
        // $query = $this->db->update($this->table, ['active' => '0']);
        // return $query;
        return $this->db->delete($this->table);
    }


    // ------- if you update anything in field it will update the field in crop table -----
    // Get field by ID
    public function got_field_by_id($id) {
        return $this->db->get_where('fields', ['field_id' => $id])->row_array();
    }
     // Update field data and synchronize related crops
    public function update_data($data, $id) {
        // Start transaction
        $this->db->trans_start();
        
        // Get the old field data before updating
        $old_field = $this->got_field_by_id($id);
        
        // Update the field record
        $this->db->where('field_id', $id);
        $result = $this->db->update('fields', $data);
        
        if ($result) {
            // If update was successful, check for changed fields
            $changed_fields = [];
            
            foreach ($data as $key => $value) {
                if (isset($old_field[$key]) && $old_field[$key] != $value) {
                    $changed_fields[$key] = $value;
                }
            }
            
            if (!empty($changed_fields)) {
                // Update related crops
                $this->update_related_crops($id, $changed_fields);
            }
        }
        
        // Complete transaction
        $this->db->trans_complete();
        
        return $result;
    }

    // Update related crops when field data changes
    private function update_related_crops($field_id, $update_data) {
        $crop_update = [];
        
        // Map field fields to crop fields
        $field_mapping = [
            'field_name' => 'field_name',
        ];
        
        foreach ($update_data as $field_field => $value) {
            if (isset($field_mapping[$field_field])) {
                $crop_update[$field_mapping[$field_field]] = $value;
            }
        }
        
        if (!empty($crop_update)) {
            $this->db->where('field_id', $field_id);
            $this->db->update('crops', $crop_update);
        }
    }
// ------- if you update anything in field it will update the field in crop table------
}
?>