<?php
class Capital_expense extends CI_Controller
{
  
  private $page_name = "Capital Expense";
  private $page_url = "capital_expense";


  public function __construct()
  {
    parent::__construct();
    $this->load->database();
    $this->load->model('Capital_expense_model');
    $this->load->model('Capital_expense_entry_model');
    $this->load->library('breadcrumb');
  }


// Method to display all categories
public function index()
{
    $data['page_type'] = 'list';
    $data['page_name'] = 'Capital Expense';
    $data['card_title'] = 'List of capital expenses';

    $breadcrumb_items = [
        'Capital Expense' => '#',
    ];
    $this->breadcrumb->add_item($breadcrumb_items);
    $data['content_breadcrumb'] = $this->breadcrumb->generate();

    $data['capitalexpenses'] = $this->Capital_expense_model->get_all_capital_expenses();

    $this->load->view('includes/header');
    $this->load->view('includes/top-menu');
    $this->load->view('includes/side-menu');
    $this->load->view('includes/breadcrumb', $data);
    $this->load->view('capital_expense/list-capitalexpense', $data);
    $this->load->view('includes/footer');
    $this->load->view('includes/script');
    $this->load->view('capital_expense/capital_expense_script'); 
    $this->load->view('includes/close-body');
}


// Method to add a new expense
public function create()
{
    $data['page_type'] = 'create';
    $data['page_name'] = "Capital Expense";
    $data['card_title'] = 'Create new capital expense';

    $breadcrumb_items = [
        'Capital Expense' => 'Capital_expense',
        'Add New' => "#",
    ];

    $this->breadcrumb->add_item($breadcrumb_items);
    $data['content_breadcrumb'] = $this->breadcrumb->generate();

    

    $this->load->view('includes/header');
    $this->load->view('includes/top-menu');
    $this->load->view('includes/side-menu');
    $this->load->view('includes/breadcrumb', $data);
    $this->load->view('capital_expense/add-capitalexpense', $data); //create table
    $this->load->view('includes/footer');
    $this->load->view('includes/script');
    $this->load->view('capital_expense/capital_expense_script');
    $this->load->view('includes/close-body');
}

  // Method to edit a category
  public function edit($id)
  {
    $data['page_type'] = 'edit';
    $data['page_name'] = "Capital Expense";
    $data['card_title'] = "Edit Capital Expense";
    $breadcrumb_items = [
      'Capital Expense' => 'Capital_expense',
      'Edit Employee' => "#",
    ];

    $this->breadcrumb->add_item($breadcrumb_items);
    $data['content_breadcrumb'] = $this->breadcrumb->generate();

    $data['capitalexpense'] = $this->Capital_expense_model->get_capital_expense_by_id($id);


    
    $this->load->view('includes/header');
    $this->load->view('includes/top-menu');
    $this->load->view('includes/side-menu');
    $this->load->view('includes/breadcrumb', $data);
    $this->load->view('capital_expense/edit-capitalexpense', $data);
    $this->load->view('includes/footer');
    $this->load->view('includes/script');
    $this->load->view('capital_expense/capital_expense_script');
    $this->load->view('includes/close-body');
  }


  public function delete($id)
  {
    $result = $this->Capital_expense_model->delete_data($id);
    $status = ($result) ? "success" : "error";
    $this->session->set_flashdata($status, $status);
    redirect(base_url($this->page_url));
  }

// actions
public function add_new()
{
  $data['capital_expense_name'] = $this->input->post('capital_expense_name');
 
  

  $result = $this->Capital_expense_model->add_data($data);

 
  $status = ($result) ? "success" : "error";
  $this->session->set_flashdata($status, $status);
  redirect(base_url($this->page_url));
}

// public function update()
//   {
//     $id = $this->input->post('id');

//     // Retrieve the form data
//     $expense_data = array(
//       'capital_expense_name' => $this->input->post('capital_expense_name'),
     
//     );
    

//     // Call the model to update the data
//     $result = $this->Capital_expense_model->update_data($expense_data, $id);

//     $status = ($result) ? "success" : "error";
//     $this->session->set_flashdata($status, $status);
//     // Redirect or load a success message
//     redirect(base_url($this->page_url));
//   }

public function update()
{
    // Start transaction
    $this->db->trans_start();
    
    $id = $this->input->post('id');
    
    // Get old data
    $old_expense_data = $this->Capital_expense_model->get_capital_expense_by_id($id);
    $old_expense_name = $old_expense_data['capital_expense_name'];
    $new_expense_name = $this->input->post('capital_expense_name');
    
    // Update master record
    $master_result = $this->Capital_expense_model->update_data(
        ['capital_expense_name' => $new_expense_name], 
        $id
    );
    
    // Update related entries if name changed
    if ($master_result && ($old_expense_name != $new_expense_name)) {
        $this->load->model('Capital_expense_entry_model');
        $entries_result = $this->Capital_expense_entry_model->update_entries_by_expense_name(
            $old_expense_name,
            ['nature_of_expense' => $new_expense_name]
        );
    }
    
    // Complete transaction
    $this->db->trans_complete();
    
    if ($this->db->trans_status() === FALSE) {
        $status = "error";
    } else {
        $status = "success";
    }
    
    $this->session->set_flashdata($status, $status);
    redirect(base_url($this->page_url));
}

}