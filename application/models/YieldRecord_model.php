<?php

class YieldRecord_model extends CI_Model
{

    private $table = "yield_records";
    private $id = "yield_id";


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
    public function get_all_yield_records($order_by = '')
    {
        if ($order_by) {
            $this->db->order_by($this->id, $order_by);
        }
        $this->db->where($this->table . '.active', '1');
        $query = $this->db->get($this->table);
        return $query->num_rows() > 0 ? $query->result_array() : [];
    }

    public function get_all_crop_codes()
    {
        $this->db->select('crop_code');
        $this->db->where($this->table . '.active', '1');
        $query = $this->db->get($this->table);
        return $query->num_rows() > 0 ? $query->result_array() : [];
    }

    public function get_all_active_crops($status = 'Active') {
        $this->db->where('status', $status); // Assuming the column name is 'status'
        $query = $this->db->get('crops'); // Assuming the table name is 'crops'
        return $query->num_rows() > 0 ? $query->result_array() : [];
    }

    public function get_yield_records_by_id($id)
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


    //additional methods
    // Get the first yield record for a crop
    public function get_first_yield_by_crop_code($crop_code)
    {
        $this->db->select('*');
        $this->db->from('yield_records'); // Replace with your actual table name
        $this->db->where('crop_code', $crop_code);
        $this->db->order_by('date', 'ASC'); // Get the first (oldest) record
        $this->db->limit(1);

        $query = $this->db->get();
        return $query->row_array(); // Return the first entry
    }

    // Get the last (latest) yield record for a crop
    public function get_last_yield_by_crop_code($crop_code)
    {
        $this->db->select('*');
        $this->db->from('yield_records'); // Replace with your actual table name
        $this->db->where('crop_code', $crop_code);
        $this->db->order_by('date', 'DESC'); // Get the most recent record
        $this->db->limit(1);

        $query = $this->db->get();
        return $query->row_array(); // Return the latest entry
    }


    public function get_crop_details($yield_id)
    {
        $this->db->select('plant_yield_quality, plant_yield_value');
        $this->db->from('yield_records');
        $this->db->where('yield_id', $yield_id);
        return $this->db->get()->row_array();
    }

    public function get_yield_by_crop_id($crop_id)
{
    $this->db->where('yield_id', $crop_id);
    $this->db->where('plant_yield_value >', 0);
    $this->db->order_by('date', 'ASC'); // Oldest first
    return $this->db->get('yield_records')->result_array();
}


public function get_distinct_crop_names()
{
    return $this->db->select('DISTINCT(plant_name) as crop_name')
                    ->from('yield_records')
                    ->where('active', '1')
                    ->where('plant_yield_value >', 0)
                    ->get()
                    ->result_array();
}


public function get_crop_details_for_deduct($crop_name, $variety_code, $season, $quality) {
    $this->db->where('plant_name', $crop_name);
    $this->db->where('plant_variety_code', $variety_code);
    $this->db->where('plant_season', $season);
    $this->db->where('plant_yield_quality', $quality);
    $query = $this->db->get('yield_records');
    
    return $query->num_rows() > 0 ? $query->row() : false;
}



}