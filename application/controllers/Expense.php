<?php

class Expense extends CI_Controller
{

    private $page_url = "expense";

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Expense_model');
        $this->load->model('Employee_model');
        $this->load->model('Crop_model');
        $this->load->model('Field_model');
        $this->load->model('Capital_expense_model');


    }

    // Method to display all expenses
    public function index()
    {
        $data['page_type'] = 'list';
        $data['page_name'] = "Expense Record";
        $data['card_title'] = "List of Expenses";

        $breadcrumb_items = [
            'Expense' => '#',
        ];
        $this->breadcrumb->add_item($breadcrumb_items);
        $data['content_breadcrumb'] = $this->breadcrumb->generate();

        $data['expenses'] = $this->Expense_model->get_all_expenses();

        $this->load->view('includes/header');
        $this->load->view('includes/top-menu');
        $this->load->view('includes/side-menu');
        $this->load->view('includes/breadcrumb', $data);
        $this->load->view('expense/list-expense', $data);
        $this->load->view('includes/footer');
        $this->load->view('includes/script');
        $this->load->view('scripts/expense');
        $this->load->view('includes/close-body');
    }

    // Method to add a new expense
    public function create()
    {
        $data['page_type'] = 'create';
        $data['page_name'] = "Expense Record";
        $data['card_title'] = "Create New Expense Record";

        $breadcrumb_items = [
            'Expense' => 'Expense',
            'Add New' => "#",
        ];

        $this->breadcrumb->add_item($breadcrumb_items);
        $data['content_breadcrumb'] = $this->breadcrumb->generate();

        $data['fields'] = $this->Field_model->get_all_fields();
        $data['capital_expenses'] = $this->Capital_expense_model->get_all_capital_expenses();
        $data['employees'] = $this->Employee_model->get_all_employees();
        $data['crops'] = $this->db->where('status', 'Active')->get('crops')->result_array();

        $this->load->view('includes/header');
        $this->load->view('includes/top-menu');
        $this->load->view('includes/side-menu');
        $this->load->view('includes/breadcrumb', $data);
        $this->load->view('expense/add-expense', $data);
        $this->load->view('includes/footer');
        $this->load->view('includes/script');
        $this->load->view('scripts/expense');
        $this->load->view('includes/close-body');
    }


    // Method to edit an expense
    public function edit($id)
    {
        $data['page_type'] = 'edit';
        $data['page_name'] = "Expense Record";
        $data['card_title'] = "Edit Expense Details";

        $breadcrumb_items = [
            'Expense' => 'expense',
            'Edit Expense' => "#",
        ];
        $this->breadcrumb->add_item($breadcrumb_items);
        $data['content_breadcrumb'] = $this->breadcrumb->generate();

        $data['expense'] = $this->Expense_model->get_expense_by_id($id);

        $data['employees'] = $this->Employee_model->get_all_employees();
        $data['crops'] = $this->db->where('status', 'Active')->get('crops')->result_array();

        $this->load->view('includes/header');
        $this->load->view('includes/top-menu');
        $this->load->view('includes/side-menu');
        $this->load->view('includes/breadcrumb', $data);
        $this->load->view('expense/edit-expense', $data);
        $this->load->view('includes/footer');
        $this->load->view('includes/script');
        $this->load->view('scripts/expense');
        $this->load->view('includes/close-body');
    }

    // Method to delete an expense
    public function delete($id)
    {
        $result = $this->Expense_model->delete_data($id);

        $status = ($result) ? "success" : "error";
        $this->session->set_flashdata($status, $status);

        redirect(base_url($this->page_url));
    }

    // Method to save a new expense
    // public function add_new()
    // {
    //     $data = [
    //         'employee_code' => $this->input->post('employee_code'),
    //         'crop_code' => $this->input->post('crop_code'),
    //         'expense_category' => $this->input->post('expense_category'),
    //         'sub_category' => $this->input->post('sub_category'),
    //         'amount' => $this->input->post('amount'),
    //         'description' => $this->input->post('description'),
    //         'credit_debit' => $this->input->post('credit_debit'),
    //         'notes' => $this->input->post('notes'),
    //         'payment_status' => $this->input->post('payment_status'),
    //     ];

    //     $result = $this->Expense_model->add_data($data);

    //     if ($result) {
    //         $last_id = $this->db->insert_id();
    //         $unicode = get_user_unicode($this->Expense_model->get_table(), $last_id); // Create uniq id for leads
    //         $data = array('expense_code' => $unicode);
    //         $result = $this->Expense_model->update_data($data, $last_id);
    //     }

    //     $status = ($result) ? "success" : "error";
    //     $this->session->set_flashdata($status, $status);

    //     redirect(base_url($this->page_url));
    // }


    public function add_new()
    {
        $expense_type = $this->input->post('expense_type');
    
        $data = [
            'expense_type' => $expense_type,
            // 'employee_code' => $this->input->post('employee_code'),
            'field_id' => ($expense_type === 'capital') ? $this->input->post('field_id') : NULL,
            'capitalexpense_id' => ($expense_type === 'capital') ? $this->input->post('capitalexpense_id') : NULL,
            'crop_id' => ($expense_type !== 'capital') ? $this->input->post('crop_id') : NULL,
            'nature_of_expense' => $this->input->post('nature_of_expense'),
            'amount' => $this->input->post('amount'),
            'credit_debit' => $this->input->post('credit_debit'),
            'payment_status' => $this->input->post('payment_status'),
            'notes' => $this->input->post('notes'),
            'created_at' => date('Y-m-d H:i:s'),
            'active' => 1
        ];
    
        $result = $this->Expense_model->add_data($data);
    
        // if ($result) {
        //     $last_id = $this->db->insert_id();
        //     $expense_code = get_user_unicode($this->Expense_model->get_table(), $last_id); // Generate unique code
        //     $this->Expense_model->update_data(['expense_code' => $expense_code], $last_id);
        // }
    
        $status = ($result) ? "success" : "error";
        $this->session->set_flashdata($status, $status);
    
        redirect(base_url($this->page_url));
    }
    

    // Method to update an existing expense
    public function update()
    {
        $id = $this->input->post('id');

        $data = [
            'employee_code' => $this->input->post('employee_code'),
            'crop_code' => $this->input->post('crop_code'),
            'expense_category' => $this->input->post('expense_category'),
            'sub_category' => $this->input->post('sub_category'),
            'amount' => $this->input->post('amount'),
            'description' => $this->input->post('description'),
            'credit_debit' => $this->input->post('credit_debit'),
            'notes' => $this->input->post('notes'),
            'payment_status' => $this->input->post('payment_status'),
            'created_at' => $this->input->post('created_at'),
        ];

        $result = $this->Expense_model->update_data($data, $id);

        $status = ($result) ? "success" : "error";
        $this->session->set_flashdata($status, $status);
        redirect(base_url($this->page_url));
    }
}
