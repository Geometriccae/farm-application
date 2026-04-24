<?php

class Crop_model extends CI_Model
{
    private $table = "crops";
    private $id = "crop_id";

    public function __construct()
    {
        parent::__construct();
    }

    public function get_table()
    {
        return $this->table;
    }

    public function get_all_crops($order_by = '')
    {
        if ($order_by) {
            $this->db->order_by($this->id, $order_by);
        }
        $this->db->where($this->table . '.active', '1');
        $query = $this->db->get($this->table);
        return $query->num_rows() > 0 ? $query->result_array() : [];
    }

    public function get_crop_by_id($id)
    {
        $this->db->where($this->id, $id);
        $this->db->where($this->table . '.active', '1');
        $query = $this->db->get($this->table);
        return $query->num_rows() > 0 ? $query->row_array() : [];
    }

    // public function add_data($data)
    // {
    //     //  $crop_code = $this->generate_crop_code($data['crop_start_date'], $data['crop_name'], $data['category']);
    //     //  $data['crop_code'] = $crop_code;
    //     return $this->db->insert($this->table, $data);
    // }

    public function add_data($data)
    {
     
        // Step 3: Generate crop code using decoded season code
        $crop_code = $this->generate_crop_code($data['start_date'], $data['plant_code'], $data['plant_variety_code'], $data['plant_season_code']);
        $data['crop_code'] = $crop_code;
    
        // Step 4: Insert into database
        return $this->db->insert($this->table, $data);
    }


    
    // Function to Generate Crop Code
    private function generate_crop_code($start_date, $plant_code, $plant_variety_code, $season_code)
    {
        // Extract Month/Year from Start Date
        $date = date_create($start_date);
        $month_year = date_format($date, "m/y");

        // Format: SRC-01/25-"01"
        return "{$plant_code}-{$plant_variety_code}-{$month_year}-{$season_code}";
    }

    public function update_data($data, $id)
    {
        // $crop_code = $this->generate_crop_code($data['start_date'], $data['crop_name'], $data['category']);
        // $data['crop_code'] = $crop_code;

        $this->db->where($this->id, $id);
        $this->db->where($this->table . '.active', '1');
        return $this->db->update($this->table, $data);
    }

    public function delete_data($id)
    {
        $this->db->where($this->id, $id);
        // $this->db->where($this->table . '.active', '1');
        // $query = $this->db->update($this->table, ['active' => '0']);
        // return $this->db->affected_rows() > 0;
        return $this->db->delete($this->table);
    }

    //addition methods as per requirement
    public function get_crop_by_code($crop_code)
    {
        $this->db->select('plant_id');
        $this->db->from('crops');
        $this->db->where('crop_code', $crop_code);
        return $this->db->get()->row_array();
    }

    public function get_crop_details($crop_code)
    {
        $this->db->select('plant_yield_quality');
        $this->db->from('crops');
        $this->db->where('crop_code', $crop_code);
        return $this->db->get()->row_array();
    }
}
