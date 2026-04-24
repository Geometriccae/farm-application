<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Crop_analysis_model extends CI_Model
{
    // Fetch basic crop details
    public function getCropDetails($crop_name, $plant_variety_code)
    {
        $this->db->select("crop_name,plant_variety_code, start_date, end_date, DATEDIFF(end_date, start_date) AS duration_in_days");
        $this->db->from("crops");

        // Correct where clause syntax for multiple conditions
        $this->db->where("crop_name", $crop_name);
        $this->db->where("plant_variety_code", $plant_variety_code);

        $query = $this->db->get();

        // Return single row as array
        return $query->row_array();
    }

    // In your Crop_analysis_model
    public function get_distinct_crops()
    {
        $this->db->select('DISTINCT(plant_name)');
        $this->db->from('yield_records'); // or your table name
        $this->db->order_by('plant_name', 'ASC');
        $query = $this->db->get();
        return $query->result_array();
    }

    public function get_plant_varieties($crop_name)
    {
        $this->db->select('DISTINCT(plant_variety_code)');
        $this->db->from('yield_records'); // or your table name
        $this->db->where('plant_name', $crop_name);
        $this->db->order_by('plant_variety_code', 'ASC');
        $query = $this->db->get();
        return $query->result_array();
    }

    // Fetch total expenses
    public function getTotalRunningExpenses($plant_variety_code)
    {
        $this->db->select_sum('amount');
        $this->db->from('running_expenses_entry'); // Adjust table name as needed
        $this->db->where('plant_variety_code', $plant_variety_code);
        $query = $this->db->get();
        return $query->row()->amount ?? 0;
    }

    // Fetch total income
    public function getTotalIncome($plant_variety_code)
    {
        $this->db->select("SUM(amount) AS total_income");
        $this->db->from("income_entry");
        $this->db->where("plant_variety_code", $plant_variety_code);
        return $this->db->get()->row()->total_income;
    }

    // Fetch yield data grouped by month
    public function getYieldData($plant_variety_code)
    {
        $this->db->select("MONTH(date) AS month, SUM(plant_yield_value) AS total_yield");
        $this->db->from("yield_records");
        $this->db->where("plant_variety_code", $plant_variety_code);
        $this->db->group_by("MONTH(date)");
        return $this->db->get()->result_array();
    }

    // Fetch daily expense trends
    public function getIncomeTrends($plant_variety_code)
    {
        $this->db->select("DATE(date) AS income_date, SUM(amount) AS total_income");
        $this->db->from("income_entry");
        $this->db->where("plant_variety_code", $plant_variety_code);
        $this->db->group_by("DATE(date)");
        $this->db->order_by('date', 'ASC');
        return $this->db->get()->result_array();
    }


    //crop analaysis common report index



    // Get all available crops with their codes
    public function get_all_crop_varieties()
    {
        $this->db->distinct();
        $this->db->select('DISTINCT(plant_variety_code), crop_name, crop_name as variety_name');
        $this->db->from('crops');
        $this->db->order_by('crop_name, plant_variety_code');
        return $this->db->get()->result_array();
    }

    // Get crop details by crop name and plant variety code
    public function get_crop_by_variety($crop_name, $plant_variety_code)
    {
        $this->db->select('plant_variety_code, crop_name, start_date, end_date');
        $this->db->from('crops');
        $this->db->where('crop_name', $crop_name);
        $this->db->where('plant_variety_code', $plant_variety_code);
        $result = $this->db->get()->row_array();

        if (empty($result)) {
            return [
                'crop_id' => 0,
                'plant_variety_code' => $plant_variety_code,
                'crop_name' => $crop_name,
                // 'variety_name' => $plant_variety_code,
                'start_date' => null,
                'end_date' => null,
                // 'duration_in_days' => 0
            ];
        }

        // Calculate duration
        if (!empty($result['start_date']) && !empty($result['end_date'])) {
            $start = new DateTime($result['start_date']);
            $end = new DateTime($result['end_date']);
            $result['duration_in_days'] = $start->diff($end)->days;
            $result['variety_name'] = $result['crop_name'];
        } else {
            $result['duration_in_days'] = 0;
            $result['variety_name'] = $result['crop_name'];
        }

        return $result;
    }

    // Get expenses by plant variety code
    public function get_expenses_by_variety($plant_variety_code, $start_date = null, $end_date = null)
    {
        $this->db->where('plant_variety_code', $plant_variety_code);

        if ($start_date && $end_date) {
            $this->db->where('date >=', $start_date);
            $this->db->where('date <=', $end_date);
        }

        return $this->db->get('running_expenses_entry')->result_array();
    }

    // Get income by plant variety code
    public function get_income_by_variety($plant_variety_code, $start_date = null, $end_date = null)
    {
        $this->db->where('plant_variety_code', $plant_variety_code);

        if ($start_date && $end_date) {
            $this->db->where('date >=', $start_date);
            $this->db->where('date <=', $end_date);
        }

        return $this->db->get('income_entry')->result_array();
    }

    // Get yield by plant variety code
    public function get_yield_by_variety($plant_variety_code, $start_date = null, $end_date = null)
    {
        $this->db->where('plant_variety_code', $plant_variety_code);

        if ($start_date && $end_date) {
            $this->db->where('date >=', $start_date);
            $this->db->where('date <=', $end_date);
        }

        return $this->db->get('yield_records')->result_array();
    }
}
