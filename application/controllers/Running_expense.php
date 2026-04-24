<?php
class Running_expense extends CI_Controller
{
  
  private $page_name = "Running Expense";
  private $page_url = "running_expense";


  public function __construct()
  {
    parent::__construct();
    $this->load->database();
    $this->load->model('Running_expense_model');
    $this->load->model('Running_expense_entry_model');
    $this->load->library('breadcrumb');
  }


// Method to display all categories
public function index()
{
    $data['page_type'] = 'list';
    $data['page_name'] = 'Running Expense';
    $data['card_title'] = 'List of running expenses';

    $breadcrumb_items = [
        'Running Expense' => '#',
    ];
    $this->breadcrumb->add_item($breadcrumb_items);
    $data['content_breadcrumb'] = $this->breadcrumb->generate();

    $data['runningexpenses'] = $this->Running_expense_model->get_all_running_expenses();

    $this->load->view('includes/header');
    $this->load->view('includes/top-menu');
    $this->load->view('includes/side-menu');
    $this->load->view('includes/breadcrumb', $data);
    $this->load->view('running_expense/list-runningexpense', $data);
    $this->load->view('includes/footer');
    $this->load->view('includes/script');
    $this->load->view('running_expense/running_expense_script'); 
    $this->load->view('includes/close-body');
}


// Method to add a new expense
public function create()
{
    $data['page_type'] = 'create';
    $data['page_name'] = "Running Expense";
    $data['card_title'] = 'Create new running expense';

    $breadcrumb_items = [
        'Running Expense' => 'Running_expense',
        'Add New' => "#",
    ];

    $this->breadcrumb->add_item($breadcrumb_items);
    $data['content_breadcrumb'] = $this->breadcrumb->generate();

    

    $this->load->view('includes/header');
    $this->load->view('includes/top-menu');
    $this->load->view('includes/side-menu');
    $this->load->view('includes/breadcrumb', $data);
    $this->load->view('running_expense/add-runningexpense', $data); //create table
    $this->load->view('includes/footer');
    $this->load->view('includes/script');
    $this->load->view('running_expense/running_expense_script');
    $this->load->view('includes/close-body');
}

  // Method to edit a category
  public function edit($id)
  {
    $data['page_type'] = 'edit';
    $data['page_name'] = "Running Expense";
    $data['card_title'] = "Edit Running Expense";
    $breadcrumb_items = [
      'Running Expense' => 'Running_expense',
      'Edit Employee' => "#",
    ];

    $this->breadcrumb->add_item($breadcrumb_items);
    $data['content_breadcrumb'] = $this->breadcrumb->generate();

    $data['runningexpense'] = $this->Running_expense_model->get_running_expense_by_id($id);
    
    

    
    $this->load->view('includes/header');
    $this->load->view('includes/top-menu');
    $this->load->view('includes/side-menu');
    $this->load->view('includes/breadcrumb', $data);
    $this->load->view('running_expense/edit-runningexpense', $data);
    $this->load->view('includes/footer');
    $this->load->view('includes/script');
    $this->load->view('running_expense/running_expense_script');
    $this->load->view('includes/close-body');
  }


  public function delete($id)
  {
    $result = $this->Running_expense_model->delete_data($id);
    $status = ($result) ? "success" : "error";
    $this->session->set_flashdata($status, $status);
    redirect(base_url($this->page_url));
  }

// actions
public function add_new()
{
  $data['running_expense_name'] = $this->input->post('running_expense_name');
 
  

  $result = $this->Running_expense_model->add_data($data);

 
  $status = ($result) ? "success" : "error";
  $this->session->set_flashdata($status, $status);
  redirect(base_url($this->page_url));
}

// public function update()
//   {
//     $id = $this->input->post('id');

//     // Retrieve the form data
//     $expense_data = array(
//       'running_expense_name' => $this->input->post('running_expense_name'),
     
//     );
    

//     // Call the model to update the data
//     $result = $this->Running_expense_model->update_data($expense_data, $id);

//     $status = ($result) ? "success" : "error";
//     $this->session->set_flashdata($status, $status);
//     // Redirect or load a success message
//     redirect(base_url($this->page_url));
//   }

public function update()
{
    $id = $this->input->post('id');
    
    // Get the OLD expense name before updating
    $old_expense_data = $this->Running_expense_model->get_running_expense_by_id($id);
    $old_expense_name = $old_expense_data['running_expense_name'];
    
    // Get the NEW expense name from form
    $new_expense_name = $this->input->post('running_expense_name');
    
    // Prepare data for master update
    $expense_data = array(
        'running_expense_name' => $new_expense_name
    );
    
    // 1. First update the master record
    $result = $this->Running_expense_model->update_data($expense_data, $id);
    
    // 2. If master update was successful AND the name changed, update all related entries
    if ($result && ($old_expense_name != $new_expense_name)) {
        $update_entry_data = array(
            'nature_of_expense' => $new_expense_name
        );
        
        $this->load->model('Running_expense_entry_model');
        $this->Running_expense_entry_model->update_entries_by_expense_name(
            $old_expense_name, 
            $update_entry_data
        );
    }
    
    $status = ($result) ? "success" : "error";
    $this->session->set_flashdata($status, $status);
    redirect(base_url($this->page_url));
}

}
?>