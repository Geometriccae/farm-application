<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Pages extends CI_Controller
{


	public function __construct()
	{
		parent::__construct();
		$this->load->model("Crop_model");
		$this->load->helper('url');
		$this->load->library('breadcrumb');
		$this->load->model('Crop_model');
		$this->load->model('Crop_analysis_model');
		$this->load->model('Page_model');
		$this->load->model('CropMaintenance_model');
	}

	public function dashboard()
	{


		$type = $this->session->userdata('type');

		$employee_code = $this->session->userdata('employee_code');
		log_message('debug', 'Employee Code from Session: ' . $employee_code);


		$data['page_name'] = "Dashboard";
		$data['page_type'] = 'Dashboard';
		$data['card_title'] = "Pending Approval Expenses";

		$breadcrumb_items = [
			'Dashboard' => '#'
		];
		$this->breadcrumb->add_item($breadcrumb_items);
		$data['content_breadcrumb'] = $this->breadcrumb->generate();

		$data['today_tasks'] = $this->CropMaintenance_model->get_todays_tasks();

		// Get totals from the model
		$data['total_capital_expenses'] = $this->Page_model->getTotalCapitalExpenses();
		$data['total_running_expenses'] = $this->Page_model->getTotalRunningExpenses();
		$data['total_income'] = $this->Page_model->getTotalIncome();
		$data['total_crops'] = $this->Page_model->getTotalCrops();
		$data['total_vendors'] = $this->Page_model->getTotalVendors();
		$data['total_buyers'] = $this->Page_model->getTotalBuyers();
		$data['total_sales'] = $this->Page_model->getTotalSales();
		$data['total_yields'] = $this->Page_model->getTotalYields();
		$data['total_inventory_kg'] = $this->Page_model->get_total_inventory_yield();

		
		$this->load->view('includes/header');
		$this->load->view('includes/top-menu');
		$this->load->view('includes/side-menu');
		$this->load->view('includes/breadcrumb', $data);
		$this->load->view('pages/dashboard', $data);
		//$this->load->view('pages/maintenance', $data);
		$this->load->view('includes/footer');
		$this->load->view('includes/script');
		$this->load->view('scripts/crop');
		$this->load->view('includes/close-body');
	}


	public function get_all_maintenance()
	{
		$data['page_name'] = "All Maintenance";
		$data['page_type'] = 'Upcoming maintenance';
		$data['card_title'] = "Upcoming Maintenance";

		$breadcrumb_items = [
			'All Maintenance' => '#'
		];

	
		$this->breadcrumb->add_item($breadcrumb_items);
		$data['content_breadcrumb'] = $this->breadcrumb->generate();

		$data['upcoming_tasks'] = $this->CropMaintenance_model->get_upcoming_tasks();

		$this->load->view('includes/header');
		$this->load->view('includes/top-menu');
		$this->load->view('includes/side-menu');
		$this->load->view('includes/breadcrumb', $data);
		$this->load->view('pages/maintenance', $data);
		$this->load->view('includes/footer');
		$this->load->view('includes/script');
		$this->load->view('scripts/crop');
		$this->load->view('includes/close-body');
	}
}
