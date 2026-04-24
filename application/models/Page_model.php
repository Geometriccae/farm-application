<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Page_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    // Get total employees
    public function getTotalEmployees()
    {
        return $this->db->count_all('employees');
    }

    // // Get total expenses
    // public function getTotalExpenses()
    // {
    //     return $this->db->select_sum('amount')->get('expenses')->row()->amount ?? 0;
    // }

    // Get total income
    public function getTotalIncome()
    {
        $this->db->select_sum('amount');
        $query = $this->db->get('income_entry');
        return $query->row()->amount ?? 0;
    }

    // Get total running expenses
    public function getTotalRunningExpenses()
    {
        $this->db->select_sum('amount');
        $query = $this->db->get('running_expenses_entry');
        return $query->row()->amount ?? 0;
    }

    
    // Get total running expenses
    public function getTotalCapitalExpenses()
    {
        $this->db->select_sum('amount');
        $query = $this->db->get('capital_expenses_entry');
        return $query->row()->amount ?? 0;
    }

    // Get total crops
    public function getTotalCrops()
    {
        return $this->db->count_all('crops');
    }

    // Get total vendors
    public function getTotalVendors()
    {
        return $this->db->count_all('vendors');
    }

    public function getTotalSales()
    {
        return $this->db->count_all('sales_records');
    }

   

    // Get total buyers
    public function getTotalBuyers()
    {
        return $this->db->count_all('buyer_details');
    }

    //yields
    public function getTotalYields()
    {
        return $this->db->count_all('yield_records');
    }

    // In your Yield_model.php (or equivalent)
public function get_total_inventory_yield() {
    $this->db->select_sum('plant_yield_value');
    $query = $this->db->get('yield_records'); // Replace with your actual table name
    return $query->row()->plant_yield_value;
}

}
