<?php

class Employee_bank_details extends CI_Controller
{

    private $page_url = "employee_bank_details";

    public function __construct()
    {
        parent::__construct();
        
        $this->load->model('Employee_bank_details_model');
        $this->load->model('Employee_model');
       
    }

    // Method to display all bank accounts
    public function index()
    {
        $data['page_type'] = 'list';
        $data['page_name'] = "Employee bank details";
        $data['card_title'] = "List of accounts";

        $breadcrumb_items = [
            'Expense' => '#',
        ];
        $this->breadcrumb->add_item($breadcrumb_items);
        $data['content_breadcrumb'] = $this->breadcrumb->generate();

        $data['accounts'] = $this->Employee_bank_details_model->get_all_bank_accounts();

        $this->load->view('includes/header');
        $this->load->view('includes/top-menu');
        $this->load->view('includes/side-menu');
        $this->load->view('includes/breadcrumb', $data);
        $this->load->view('employee_bank_details/list-bank', $data);
        $this->load->view('includes/footer');
        $this->load->view('includes/script');
        $this->load->view('employee_bank_details/employee_bank_details_script');
        $this->load->view('includes/close-body');
    }

    // Method to add a new bank account
    public function create()
    {
        $data['page_type'] = 'create';
        $data['page_name'] = "Employee bank details";
        $data['card_title'] = "Create New Bank Record";

        $breadcrumb_items = [
            'Bank' => 'Employee_bank_details',
            'Add New' => "#",
        ];

        $this->breadcrumb->add_item($breadcrumb_items);
        $data['content_breadcrumb'] = $this->breadcrumb->generate();

        $data['employees'] = $this->Employee_model->get_all_employees();


        $this->load->view('includes/header');
        $this->load->view('includes/top-menu');
        $this->load->view('includes/side-menu');
        $this->load->view('includes/breadcrumb', $data);
        $this->load->view('employee_bank_details/add-bank', $data);
        $this->load->view('includes/footer');
        $this->load->view('includes/script');
        $this->load->view('employee_bank_details/employee_bank_details_script');
        $this->load->view('includes/close-body');
    }


    // Method to edit an bank account
    public function edit($id)
    {
        $data['page_type'] = 'edit';
        $data['page_name'] = "Employee bank details";
        $data['card_title'] = "Edit Bank Details";

        $breadcrumb_items = [
            'Bank' => 'Employee_bank_details',
            'Edit Bank' => "#",
        ];
        $this->breadcrumb->add_item($breadcrumb_items);
        $data['content_breadcrumb'] = $this->breadcrumb->generate();

        $data['account'] = $this->Employee_bank_details_model->get_bank_account_by_id($id);
        $data['employees'] = $this->Employee_model->get_all_employees();
    
        $this->load->view('includes/header');
        $this->load->view('includes/top-menu');
        $this->load->view('includes/side-menu');
        $this->load->view('includes/breadcrumb', $data);
        $this->load->view('employee_bank_details/edit-bank', $data);
        $this->load->view('includes/footer');
        $this->load->view('includes/script');
        $this->load->view('employee_bank_details/employee_bank_details_script');
        $this->load->view('includes/close-body');
    }

    // Method to delete an bank account
    public function delete($id)
    {
        $result = $this->Employee_bank_details_model->delete_data($id);

        $status = ($result) ? "success" : "error";
        $this->session->set_flashdata($status, $status);

        redirect(base_url($this->page_url));
    }

    // Method to save a new bank account
    public function add_new()
    {
          $employee_id = $this->input->post('employee_id');
         $employee = $this->Employee_model->get_employee_by_id($employee_id);

        $data = [
         'employee_id' => $employee_id,
        'name' => $employee['name'], // Store the employee name
        'account_number' => $this->input->post('account_number'),
        'ifsc_code' => $this->input->post('ifsc_code'),
        'bank_name' => $this->input->post('bank_name'),
        'notes' => $this->input->post('notes'),
        ];

        $result = $this->Employee_bank_details_model->add_data($data);
        $status = ($result) ? "success" : "error";
        $this->session->set_flashdata($status, $status);

        redirect(base_url($this->page_url));
    }

    // Method to update an existing bank account
    public function update()
    {
        $id = $this->input->post('id');
        $employee_id = $this->input->post('employee_id');
        $employee = $this->Employee_model->get_employee_by_id($employee_id);

        $data = [
        'employee_id' => $employee_id,
        'name' => $employee['name'], // Update the employee name
        'account_number' => $this->input->post('account_number'),
        'ifsc_code' => $this->input->post('ifsc_code'),
        'bank_name' => $this->input->post('bank_name'),
        'notes' => $this->input->post('notes'),
        ];

        $result = $this->Employee_bank_details_model->update_data($data, $id);

        $status = ($result) ? "success" : "error";
        $this->session->set_flashdata($status, $status);
        redirect(base_url($this->page_url));
    }
}
