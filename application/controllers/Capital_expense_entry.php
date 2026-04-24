<?php
class Capital_expense_entry extends CI_Controller
{
    private $page_name = "Capital Expense";
    private $page_url = "capital_expense_entry";

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->model('Capital_expense_entry_model');
        $this->load->model('Running_expense_model');
        $this->load->model('Field_model');
        $this->load->model('Crop_model');
        $this->load->model('Capital_expense_model');
        $this->load->library('breadcrumb');
    }

    // List all capital expenses
    public function index()
    {
        $data['page_type'] = 'list';
        $data['page_name'] = 'Capital Expense';
        $data['card_title'] = 'List of Capital Expenses';
        
        $breadcrumb_items = ['Capital Expense' => '#'];
        $this->breadcrumb->add_item($breadcrumb_items);
        $data['content_breadcrumb'] = $this->breadcrumb->generate();

        $data['expenses'] = $this->Capital_expense_entry_model->get_all_capital_expenses_entry();

        $this->load->view('includes/header');
        $this->load->view('includes/top-menu');
        $this->load->view('includes/side-menu');
        $this->load->view('includes/breadcrumb', $data);
        $this->load->view('capital_expense_entry/list-capitalexpense', $data);
        $this->load->view('includes/footer');
        $this->load->view('includes/script');
        $this->load->view('capital_expense_entry/capital_expense_entry_script', $data);
        $this->load->view('includes/close-body');
    }

    // Add a new expense
    public function create()
    {
        $data['page_type'] = 'create';
        $data['page_name'] = "Capital Expense";
        $data['card_title'] = 'Create New Capital Expense';
        
        $breadcrumb_items = ['Capital Expense' => 'capital_expense_entry', 'Add New' => "#"];
        $this->breadcrumb->add_item($breadcrumb_items);
        $data['content_breadcrumb'] = $this->breadcrumb->generate();

        $data['fields'] = $this->Field_model->get_all_fields();
        $data['capital_expenses'] = $this->Capital_expense_model->get_all_capital_expenses();

        $this->load->view('includes/header');
        $this->load->view('includes/top-menu');
        $this->load->view('includes/side-menu');
        $this->load->view('includes/breadcrumb', $data);
        $this->load->view('capital_expense_entry/add-capitalexpense', $data);
        // $this->load->view('capital_expense_entry/create', $data);
        $this->load->view('includes/footer');
        $this->load->view('includes/script');
        $this->load->view('capital_expense_entry/capital_expense_entry_script', $data);
        $this->load->view('includes/close-body');
    }

    public function expanses_merge()
{
    $data['page_type'] = 'create';
    $data['page_name'] = "Income/Expense Entry";
    $data['card_title'] = 'Create New Transaction';
    
    $breadcrumb_items = ['Income/Expense' => 'transaction_entry', 'Add New' => "#"];
    $this->breadcrumb->add_item($breadcrumb_items);
    $data['content_breadcrumb'] = $this->breadcrumb->generate();

    // Load all necessary data
    $data['crops'] = $this->Crop_model->get_all_crops(); // Modified method needed
    $data['fields'] = $this->Field_model->get_all_fields();
    $data['capital_expenses'] = $this->Capital_expense_model->get_all_capital_expenses();
    $data['running_expenses'] = $this->Running_expense_model->get_all_running_expenses();

    $this->load->view('includes/header');
    $this->load->view('includes/top-menu');
    $this->load->view('includes/side-menu');
    $this->load->view('includes/breadcrumb', $data);
    $this->load->view('capital_expense_entry/create', $data);
    $this->load->view('includes/footer');
    $this->load->view('includes/script');
    $this->load->view('capital_expense_entry/capital_expense_entry_script', $data);
    $this->load->view('includes/close-body');
}

    // Edit an expense
    public function edit($id)
    {
        $data['page_type'] = 'edit';
        $data['page_name'] = "Capital Expense";
        $data['card_title'] = "Edit Capital Expense";
        
        $breadcrumb_items = ['Capital Expense' => 'capital_expense_entry', 'Edit Expense' => "#"];
        $this->breadcrumb->add_item($breadcrumb_items);
        $data['content_breadcrumb'] = $this->breadcrumb->generate();

        $data['expense'] = $this->Capital_expense_entry_model->get_capital_expenses_entry_by_id($id);
        $data['fields'] = $this->Field_model->get_all_fields();
        $data['capital_expenses'] = $this->Capital_expense_model->get_all_capital_expenses();
        
        $this->load->view('includes/header');
        $this->load->view('includes/top-menu');
        $this->load->view('includes/side-menu');
        $this->load->view('includes/breadcrumb', $data);
        $this->load->view('capital_expense_entry/edit-capitalexpense', $data);
        $this->load->view('includes/footer');
        $this->load->view('includes/script');
        $this->load->view('capital_expense_entry/capital_expense_entry_script', $data);
        $this->load->view('includes/close-body');
    }

    // Add new expense action
    public function add_new()
    {
        $capitalexpense_id = $this->input->post('capitalexpense_id');
        $expenses_data = $this->Capital_expense_model->get_capital_expense_by_id($capitalexpense_id);
        $capital_expenses_name = $expenses_data['capital_expense_name'];


        $field_id = $this->input->post('field_id');
        $field_data = $this->Field_model->get_field_by_id($field_id);
        $field_name = $field_data['field_name'];

    
        $data = [
            'capitalexpense_id' => $capitalexpense_id,
            'field_id'          => $field_id,
            'field_name'        => $field_name,
            'nature_of_expense' => $capital_expenses_name,
            'amount'            => $this->input->post('amount'),
            'credit_debit'      => $this->input->post('credit_debit'),
            'payment_approval_status'    => $this->input->post('payment_approval_status'),
            'payment_status'    => $this->input->post('payment_status'),
            'date'              => $this->input->post('date'),
            'notes'             => $this->input->post('notes'),
        ];

        $result = $this->Capital_expense_entry_model->add_data($data);
        $status = ($result) ? "success" : "error";
        $this->session->set_flashdata($status, $status);
        redirect(base_url($this->page_url));
    }

    // Update an expense
    public function update()
    {
        $id = $this->input->post('id');
        
        
        $capitalexpense_id = $this->input->post('capitalexpense_id');
        $expenses_data = $this->Capital_expense_model->get_capital_expense_by_id($capitalexpense_id);
        $capital_expenses_name = $expenses_data['capital_expense_name'];


        $field_id = $this->input->post('field_id');
        $field_data = $this->Field_model->get_field_by_id($field_id);
        $field_name = $field_data['field_name'];

    
        $data = [
            'capitalexpense_id' => $capitalexpense_id,
            'field_id'          => $field_id,
            'field_name'        => $field_name,
            'nature_of_expense' => $capital_expenses_name,
            'amount'            => $this->input->post('amount'),
            'credit_debit'      => $this->input->post('credit_debit'),
            'payment_approval_status'    => $this->input->post('payment_approval_status'),
            'payment_status'    => $this->input->post('payment_status'),
            'date'              => $this->input->post('date'),
            'notes'             => $this->input->post('notes'),
        ];

        $result = $this->Capital_expense_entry_model->update_data($data, $id);
        $status = ($result) ? "success" : "error";
        $this->session->set_flashdata($status, $status);
        redirect(base_url($this->page_url));
    }

    // Delete an expense
    public function delete($id)
    {
        $result = $this->Capital_expense_entry_model->delete_data($id);
        $status = ($result) ? "success" : "error";
        $this->session->set_flashdata($status, $status);
        redirect(base_url($this->page_url));
    }
}
