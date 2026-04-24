<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Running_expense_entry extends CI_Controller {

    private $page_name = "Running Expense";
    private $page_url = "running_expense_entry";

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->model('Running_expense_entry_model');
        $this->load->model('Running_expense_model');
        $this->load->model('Crop_model');
        
        $this->load->library('breadcrumb');
    }

    // List all capital expenses
    public function index()
    {
        $data['page_type'] = 'list';
        $data['page_name'] = 'Running Expense';
        $data['card_title'] = 'List of Running Expenses';
        
        $breadcrumb_items = ['Running Expense' => '#'];
        $this->breadcrumb->add_item($breadcrumb_items);
        $data['content_breadcrumb'] = $this->breadcrumb->generate();

        $data['expenses'] = $this->Running_expense_entry_model->get_all_running_expenses_entry();

        $this->load->view('includes/header');
        $this->load->view('includes/top-menu');
        $this->load->view('includes/side-menu');
        $this->load->view('includes/breadcrumb', $data);
        $this->load->view('running_expense_entry/list-runningexpense', $data);
        $this->load->view('includes/footer');
        $this->load->view('includes/script');
        $this->load->view('running_expense_entry/running_expense_entry_script', $data);
        $this->load->view('includes/close-body');
    }

    // Add a new expense
    public function create()
    {
        $data['page_type'] = 'create';
        $data['page_name'] = "Running Expense";
        $data['card_title'] = 'Create New Running Expense';
        
        $breadcrumb_items = ['Running Expense' => 'running_expense_entry', 'Add New' => "#"];
        $this->breadcrumb->add_item($breadcrumb_items);
        $data['content_breadcrumb'] = $this->breadcrumb->generate();

        $data['crops'] = $this->Crop_model->get_all_crops();
        $data['running_expenses'] = $this->Running_expense_model->get_all_running_expenses();

        $this->load->view('includes/header');
        $this->load->view('includes/top-menu');
        $this->load->view('includes/side-menu');
        $this->load->view('includes/breadcrumb', $data);
        $this->load->view('running_expense_entry/add-runningexpense', $data);
        $this->load->view('includes/footer');
        $this->load->view('includes/script');
        $this->load->view('running_expense_entry/running_expense_entry_script', $data);
        $this->load->view('includes/close-body');
    }

    // Edit an expense
    public function edit($id)
    {
        $data['page_type'] = 'edit';
        $data['page_name'] = "Running Expense";
        $data['card_title'] = "Edit Running Expense";
        
        $breadcrumb_items = ['Running Expense' => 'running_expense_entry', 'Edit Expense' => "#"];
        $this->breadcrumb->add_item($breadcrumb_items);
        $data['content_breadcrumb'] = $this->breadcrumb->generate();

        $data['expense'] = $this->Running_expense_entry_model->get_running_expenses_entry_by_id($id);
        $data['crops'] = $this->Crop_model->get_all_crops();
        $data['running_expenses'] = $this->Running_expense_model->get_all_running_expenses();

        
        $this->load->view('includes/header');
        $this->load->view('includes/top-menu');
        $this->load->view('includes/side-menu');
        $this->load->view('includes/breadcrumb', $data);
        $this->load->view('running_expense_entry/edit-runningexpense', $data);
        $this->load->view('includes/footer');
        $this->load->view('includes/script');
        $this->load->view('running_expense_entry/running_expense_entry_script', $data);
        $this->load->view('includes/close-body');
    }

    // Add new expense action
    public function add_new()
    {

        $runningexpense_id = $this->input->post('runningexpense_id');
        $expenses_data = $this->Running_expense_model->get_running_expense_by_id($runningexpense_id);
        $running_expenses_name = $expenses_data['running_expense_name'];

        $crop_id  = $this->input->post('crop_id');
        $crops = $this->Crop_model->get_crop_by_id($crop_id );
        $crop_code = $crops['crop_code'];

        $data = [
            'runningexpense_id' => $runningexpense_id,
           
            'crop_id'           =>  $crop_id,
            'nature_of_expense' => $running_expenses_name,
            'crop_code'         => $crop_code,
            'amount'            => $this->input->post('amount'),
            'credit_debit'      => $this->input->post('credit_debit'),
            'payment_status'    => $this->input->post('payment_status'),
            'date'              => $this->input->post('date'),
            'notes'             => $this->input->post('notes'),
        ];

        $result = $this->Running_expense_entry_model->add_data($data);
        $status = ($result) ? "success" : "error";
        $this->session->set_flashdata($status, $status);
        redirect(base_url($this->page_url));
    }

    // Update an expense
    public function update()
    {
        $id = $this->input->post('id');

        $runningexpense_id = $this->input->post('runningexpense_id');
        $expenses_data = $this->Running_expense_model->get_running_expense_by_id($runningexpense_id);
        $running_expenses_name = $expenses_data['running_expense_name'];

        $crop_id  = $this->input->post('crop_id');
        $crops = $this->Crop_model->get_crop_by_id($crop_id );
        $crop_code = $crops['crop_code'];
        $crop_name = $crops['plant_name'];
        $crop_variety = $crops['plant_variety_code'];

        $data = [
            'runningexpense_id' => $runningexpense_id,
            'crop_id'           => $crop_id,
            'nature_of_expense' => $running_expenses_name,
            'crop_code'         => $crop_code,
            'plant_name'        => $crop_name,
            'plant_variety_code' => $crop_variety,
            'amount'            => $this->input->post('amount'),
            'credit_debit'      => $this->input->post('credit_debit'),
            'payment_status'    => $this->input->post('payment_status'),
            'date'              => $this->input->post('date'),
            'notes'             => $this->input->post('notes'),
        ];
        
        $result = $this->Running_expense_entry_model->update_data($data, $id);
        $status = ($result) ? "success" : "error";
        $this->session->set_flashdata($status, $status);
        redirect(base_url($this->page_url));
    }

    // Delete an expense
    public function delete($id)
    {
        $result = $this->Running_expense_entry_model->delete_data($id);
        $status = ($result) ? "success" : "error";
        $this->session->set_flashdata($status, $status);
        redirect(base_url($this->page_url));
    }
}
