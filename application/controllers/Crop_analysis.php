<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Crop_analysis extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Crop_model');
        $this->load->model('Crop_analysis_model');
        $this->load->model('Running_expense_entry_model');
        $this->load->model('Income_entry_model');
        $this->load->model('YieldRecord_model');
    }





    // Crop Analysis Form
    public function index()
    {

        $data['page_type'] = 'Analysis';
        $data['page_name'] = "Crop Analysis";
        $data['card_title'] = "Get Analysis";

        $breadcrumb_items = [
            'Analysis' => 'Crop_analysis',

        ];


        $this->breadcrumb->add_item($breadcrumb_items);
        $data['content_breadcrumb'] = $this->breadcrumb->generate();
        $data['crops'] = $this->Crop_analysis_model->get_distinct_crops();

        $this->load->view('includes/header',  $data);
        $this->load->view('includes/top-menu');
        $this->load->view('includes/side-menu');
        $this->load->view('includes/breadcrumb', $data);
        $this->load->view('analysisreport/crop_analysis_form', $data);
        $this->load->view('includes/footer');
        $this->load->view('includes/script');
        $this->load->view('includes/close-body');
    }



    // Crop Analysis Report
    public function crop_analysis_report()
    {

        $breadcrumb_items = [
            'Analysis' => 'Crop_analysis',
            'Report' => "#",
        ];

        $this->breadcrumb->add_item($breadcrumb_items);

        // Get inputs from form
        $crop_name = $this->input->post('crop_name');
        $plant_variety_code = $this->input->post('plant_variety_code');

        // Validate input
        if (empty($crop_name) || empty($plant_variety_code)) {
            $this->session->set_flashdata('error', 'Please select both crop and variety.');
            redirect('crop_analysis'); // Adjust redirect as needed
        }

        // Fetch data from the model - modify these methods to accept variety_code
        $crop_details = $this->Crop_analysis_model->getCropDetails($crop_name, $plant_variety_code);
        $total_expenses = $this->Crop_analysis_model->getTotalRunningExpenses($plant_variety_code);
        $total_income = $this->Crop_analysis_model->getTotalIncome($plant_variety_code);
        $profit = $total_income - $total_expenses;
        $yield_data = $this->Crop_analysis_model->getYieldData($plant_variety_code);
        $income_trends = $this->Crop_analysis_model->getIncomeTrends($plant_variety_code);


        // Prepare data for the view
        $data = [
            'page_type' => 'Analysis',
            'page_name' => "Crop Analysis",
            'card_title' => "Crop Analysis Report",
            'content_breadcrumb' => $this->breadcrumb->generate(),
            'crop_details' => $crop_details,
            'total_expenses' => $total_expenses,
            'total_income' => $total_income,
            'profit' => $profit,
            'yield_data' => $yield_data,
            'income_trends' => $income_trends,
            'selected_variety' => $plant_variety_code
        ];

        // Load views (same as before)
        $this->load->view('includes/header', $data);
        $this->load->view('includes/top-menu');
        $this->load->view('includes/side-menu');
        $this->load->view('includes/breadcrumb', $data);
        $this->load->view('analysisreport/crop_analysis_report', $data);
        $this->load->view('includes/footer');
        $this->load->view('includes/script');
        $this->load->view('includes/close-body');
    }

    // public function crop_analysis_report()
    // {
    //     // Get crop_code from form input
    //     $crop_code = $this->input->post('crop_code');

    //     // Validate input
    //     if (empty($crop_code)) {
    //         $this->session->set_flashdata('error', 'Please enter a valid crop code.');
    //         redirect('crop/analysisForm');
    //     }

    //     // Fetch base data from the model
    //     $crop_details = $this->Crop_analysis_model->getCropDetails($crop_code);
    //     $total_expenses = $this->Crop_analysis_model->getTotalRunningExpenses($crop_code);
    //     $total_income = $this->Crop_analysis_model->getTotalIncome($crop_code);
    //     $profit = $total_income - $total_expenses;
    //     $yield_data = $this->Crop_analysis_model->getYieldData($crop_code);
    //     $income_trends = $this->Crop_analysis_model->getIncomeTrends($crop_code);

    //     // Enhance yield data with monthly income if not already included
    //     if (!empty($yield_data) && !isset($yield_data[0]['monthly_income'])) {
    //         foreach ($yield_data as $key => $yield) {
    //             // Get the month in YYYY-MM format from the existing month field
    //             $month_str = date('Y-m', strtotime($yield['month'] . ' 2023')); // Use any year if not specified

    //             // Calculate or retrieve monthly income
    //             $monthly_income = $this->Crop_analysis_model->getMonthlyIncome($crop_code, $month_str);
    //             $yield_data[$key]['monthly_income'] = $monthly_income;
    //         }
    //     }

    //     // Calculate total yield
    //     $total_yield = 0;
    //     if (!empty($yield_data)) {
    //         $total_yield = array_sum(array_column($yield_data, 'total_yield'));
    //     }

    //     // Prepare data for the view
    //     $data = [
    //         'page_type' => 'Analysis',
    //         'page_name' => "Crop Analysis",
    //         'card_title' => "Crop Analysis Report",
    //         'content_breadcrumb' => $this->breadcrumb->generate(), // Breadcrumb generation
    //         'crop_details' => $crop_details,
    //         'total_expenses' => $total_expenses,
    //         'total_income' => $total_income,
    //         'profit' => $profit,
    //         'yield_data' => $yield_data,
    //         'income_trends' => $income_trends,
    //         'total_yield' => $total_yield,
    //         'roi' => ($total_expenses > 0) ? (($profit / $total_expenses) * 100) : 0,
    //     ];

    //     // Pass data to views
    //     $this->load->view('includes/header', $data);
    //     $this->load->view('includes/top-menu');
    //     $this->load->view('includes/side-menu');
    //     $this->load->view('includes/breadcrumb', $data); // Breadcrumb section
    //     $this->load->view('analysisreport/crop_analysis_report', $data); // Main report view
    //     $this->load->view('includes/footer');
    //     $this->load->view('includes/script');
    //     $this->load->view('includes/close-body');
    // }




    // New method for common analysis across multiple crops
    public function common_report()
    {
        $data['page_type'] = 'Analysis';
        $data['page_name'] = "Crop Analysis";
        $data['card_title'] = "Get Analysis";

        $breadcrumb_items = [
            'Analysis' => 'crop_analysis',
            'All Analysis' => "#",
        ];
        $this->breadcrumb->add_item($breadcrumb_items);
        $data['content_breadcrumb'] = $this->breadcrumb->generate();

        // Get all available crop varieties for the filter dropdown
        $data['all_varieties'] = $this->Crop_analysis_model->get_all_crop_varieties();

        // Get filter parameters
        $selected_crop = $this->input->get('crop_name');
        $selected_varieties = $this->input->get('variety_codes') ?: array();
        $start_date = $this->input->get('start_date') ?: date('Y-m-d', strtotime('-6 months'));
        $end_date = $this->input->get('end_date') ?: date('Y-m-d');

        // Validate dates
        if (!strtotime($start_date) || !strtotime($end_date)) {
            $start_date = date('Y-m-d', strtotime('-6 months'));
            $end_date = date('Y-m-d');
        }

        // If no varieties selected, use all varieties
        // if (empty($selected_varieties)) {
        //     foreach ($data['all_varieties'] as $variety) {
        //         $selected_varieties[] = $variety['plant_variety_code'];
        //     }
        // }

        // If no varieties selected but crop is selected, get all varieties for that crop
        if (empty($selected_varieties) && !empty($selected_crop)) {
            foreach ($data['all_varieties'] as $variety) {
                if ($variety['crop_name'] == $selected_crop) {
                    $selected_varieties[] = $variety['plant_variety_code'];
                }
            }
        }
        // If still no varieties selected, use all varieties
        elseif (empty($selected_varieties)) {
            foreach ($data['all_varieties'] as $variety) {
                $selected_varieties[] = $variety['plant_variety_code'];
            }
        }

        // Store filter parameters in data array
        $data['selected_crop'] = $selected_crop; // Add this line
        $data['selected_varieties'] = $selected_varieties;
        $data['start_date'] = $start_date;
        $data['end_date'] = $end_date;

        // Initialize aggregated data
        $data['total_yield'] = 0;
        $data['total_expenses'] = 0;
        $data['total_income'] = 0;

        // Initialize arrays for comparison data
        $data['variety_performance'] = array();
        $data['yield_comparison'] = array();
        $data['profit_comparison'] = array();

        // Monthly financial trends
        $months = $this->_generate_month_labels($start_date, $end_date);
        $month_labels = array_keys($months);

        $data['monthly_financials'] = array(
            'labels' => $month_labels,
            'income' => array_fill(0, count($months), 0),
            'expenses' => array_fill(0, count($months), 0),
            'profit' => array_fill(0, count($months), 0)
        );

        // Collect data for each selected variety
        foreach ($selected_varieties as $variety_code) {
            // Find the crop name for this variety
            $crop_name = '';
            foreach ($data['all_varieties'] as $variety) {
                if ($variety['plant_variety_code'] == $variety_code) {
                    $crop_name = $variety['crop_name'];
                    break;
                }
            }

            $crop_details = $this->Crop_analysis_model->get_crop_by_variety($crop_name, $variety_code);

            // print_r($crop_details);
            // exit;
            // Get variety expenses
            $expenses = $this->Crop_analysis_model->get_expenses_by_variety($variety_code, $start_date, $end_date);
            $total_expenses = !empty($expenses) ? array_sum(array_column($expenses, 'amount')) : 0;

            // Get variety income
            $income = $this->Crop_analysis_model->get_income_by_variety($variety_code, $start_date, $end_date);
            $total_income = !empty($income) ? array_sum(array_column($income, 'amount')) : 0;

            // Calculate profit
            $profit = $total_income - $total_expenses;

            // Get yield data
            $yield = $this->Crop_analysis_model->get_yield_by_variety($variety_code, $start_date, $end_date);
            $total_yield = !empty($yield) ? array_sum(array_column($yield, 'plant_yield_value')) : 0;

            // Calculate additional metrics
            $roi = ($total_expenses > 0) ? ($profit / $total_expenses * 100) : 0;
            $yield_expense_ratio = ($total_expenses > 0) ? ($total_yield / $total_expenses) : 0;

            // Add to variety performance array
            $data['variety_performance'][] = array(
                'crop_name' => $crop_name,
                //'crop_code' => $variety_code,  // Added this to match your view
                'variety_code' => $variety_code,
                //'variety_name' => $crop_details['variety_name'] ?? '',
                // 'duration_in_days' => $crop_details['duration_in_days'],
                'total_yield' => $total_yield,
                'total_expenses' => $total_expenses,
                'total_income' => $total_income,
                'profit' => $profit,
                'roi' => $roi,
                'yield_expense_ratio' => $yield_expense_ratio
            );

            // print_r($crop_details);
            // exit;// 
            // Add to yield comparison
            $data['yield_comparison'][] = array(
                'crop_name' => ($crop_details['crop_name'] ?? $variety_code),
                'plant_variety_code' => $crop_details['plant_variety_code'],
                //cropname with variety code
                'label' => ($crop_details['crop_name'] ?? $variety_code) . ' (' . $crop_details['plant_variety_code'] . ')',
                'total_yield' => $total_yield
            );

            // print_r( $data['yield_comparison']);
            // exit; // 

            // Add to profit comparison
            $data['profit_comparison'][] = array(
                'crop_name' => ($crop_details['crop_name'] ?? $variety_code),
                'plant_variety_code' => $crop_details['plant_variety_code'],
                //cropname with variety code
                'label' => ($crop_details['crop_name'] ?? $variety_code) . ' (' . $crop_details['plant_variety_code'] . ')',
                'profit' => $profit
            );

            // Add to totals
            $data['total_yield'] += $total_yield;
            $data['total_expenses'] += $total_expenses;
            $data['total_income'] += $total_income;

            // Process monthly trends
            $this->_process_monthly_trends(
                $months,
                $data['monthly_financials'],
                $expenses,
                $income
            );
        }

        // Calculate monthly profits
        foreach ($month_labels as $index => $month) {
            $data['monthly_financials']['profit'][$index] =
                $data['monthly_financials']['income'][$index] -
                $data['monthly_financials']['expenses'][$index];
        }

        // IMPORTANT: This is the key fix - create crop_performance from variety_performance
        $data['crop_performance'] = $data['variety_performance'];

        // Load view
        $data['page_title'] = 'Crop Variety Comparison Analysis';

        $this->load->view('includes/header', $data);
        $this->load->view('includes/top-menu');
        $this->load->view('includes/side-menu');
        $this->load->view('includes/breadcrumb', $data);
        $this->load->view('analysisreport/crop_analysis_all_report', $data);
        $this->load->view('includes/footer');
        $this->load->view('includes/script');
        $this->load->view('includes/close-body');
    }


    // Helper function to export report to PDF/Excel
    // public function export_report()
    // {
    //     // Implementation for exporting the common report
    //     // You would need to include a library like PhpSpreadsheet or TCPDF
    // }

    // Helper function to generate month labels between two dates
    private function _generate_month_labels($start_date, $end_date)
    {
        $start = new DateTime($start_date);
        $end = new DateTime($end_date);
        $interval = DateInterval::createFromDateString('1 month');
        $period = new DatePeriod($start, $interval, $end);

        $months = array();
        foreach ($period as $dt) {
            $month_key = $dt->format("M Y");
            $months[$month_key] = array(
                'year' => $dt->format("Y"),
                'month' => $dt->format("m")
            );
        }

        // Add the end month if not already included
        $end_month_key = $end->format("M Y");
        if (!isset($months[$end_month_key])) {
            $months[$end_month_key] = array(
                'year' => $end->format("Y"),
                'month' => $end->format("m")
            );
        }

        return $months;
    }

    // Helper function to process monthly financial trends
    public function _process_monthly_trends($months, &$monthly_financials, $expenses, $income)
    {
        // Process expenses by month
        foreach ($expenses as $expense) {
            if (!isset($expense['date']) || empty($expense['date'])) {
                continue; // Skip entries with no date
            }

            $expense_date = new DateTime($expense['date']);
            $month_key = $expense_date->format("M Y");

            // Check if this month is in our tracking period
            if (isset($months[$month_key])) {
                $index = array_search($month_key, $monthly_financials['labels']);
                if ($index !== false) { // Ensure the key exists
                    $monthly_financials['expenses'][$index] += floatval($expense['amount']);
                }
            }
        }

        // Process income by month
        foreach ($income as $inc) {
            if (!isset($inc['date']) || empty($inc['date'])) {
                continue; // Skip entries with no date
            }

            $income_date = new DateTime($inc['date']);
            $month_key = $income_date->format("M Y");

            // Check if this month is in our tracking period
            if (isset($months[$month_key])) {
                $index = array_search($month_key, $monthly_financials['labels']);
                if ($index !== false) { // Ensure the key exists
                    $monthly_financials['income'][$index] += floatval($inc['amount']);
                }
            }
        }
    }
    public function get_varieties()
    {
        $crop_name = $this->input->post('crop_name');
        $varieties = $this->Crop_analysis_model->get_plant_varieties($crop_name);
        echo json_encode($varieties);
    }
}
