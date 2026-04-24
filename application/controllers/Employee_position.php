<?php
class Employee_position extends CI_Controller
{
  
  //private $page_name = "Employee Category";
  private $page_url = "employee_position";


  public function __construct()
  {
    parent::__construct();
    $this->load->database();
    $this->load->model('Employee_position_model');
    $this->load->library('breadcrumb');
  }


// Method to display all categories
public function index()
{
    $data['page_type'] = 'list';
    $data['page_name'] = "Position Record";
    $data['card_title'] = "List of Position";

    $breadcrumb_items = [
        'Position' => '#',
    ];
    $this->breadcrumb->add_item($breadcrumb_items);
    $data['content_breadcrumb'] = $this->breadcrumb->generate();

    $data['positions'] = $this->Employee_position_model->get_all_employees_positions();

    $this->load->view('includes/header');
    $this->load->view('includes/top-menu');
    $this->load->view('includes/side-menu');
    $this->load->view('includes/breadcrumb', $data);
    $this->load->view('employee_position/list-position', $data);
    $this->load->view('includes/footer');
    $this->load->view('includes/script');
    $this->load->view('employee_position/employee_position_script'); 
    $this->load->view('includes/close-body');
}


// Method to add a new expense
public function create()
{
    $data['page_type'] = 'create';
    $data['page_name'] = "Position Record";
    $data['card_title'] = "Create New Position Record";

    $breadcrumb_items = [
        'Position' => 'Employee_position',
        'Add New' => "#",
    ];

    $this->breadcrumb->add_item($breadcrumb_items);
    $data['content_breadcrumb'] = $this->breadcrumb->generate();


    $this->load->view('includes/header');
    $this->load->view('includes/top-menu');
    $this->load->view('includes/side-menu');
    $this->load->view('includes/breadcrumb', $data);
    $this->load->view('employee_position/add-position', $data);
    $this->load->view('includes/footer');
    $this->load->view('includes/script');
    $this->load->view('employee_position/employee_position_script'); 
    $this->load->view('includes/close-body');
}

  // Method to edit a category
  public function edit($id)
  {
    $data['page_type'] = 'edit';
    $data['page_name'] = "Employee position";
    $data['card_title'] = "Edit Position Details";
    $breadcrumb_items = [
      'Position' => 'Employee_position',
      'Edit Position' => "#",
    ];

    $this->breadcrumb->add_item($breadcrumb_items);
    $data['content_breadcrumb'] = $this->breadcrumb->generate();

    $data['position'] = $this->Employee_position_model->get_employee_position_by_id($id);


    $this->load->view('includes/header');
    $this->load->view('includes/top-menu');
    $this->load->view('includes/side-menu');
    $this->load->view('includes/breadcrumb', $data);
    $this->load->view('employee_position/edit-position', $data);
    $this->load->view('includes/footer');
    $this->load->view('includes/script');
    $this->load->view('employee_position/employee_position_script'); 
    $this->load->view('includes/close-body');
  }


  public function delete($id)
  {
    $result = $this->Employee_position_model->delete_data($id);
    $status = ($result) ? "success" : "error";
    $this->session->set_flashdata($status, $status);
    redirect(base_url($this->page_url));
  }

// actions
public function add_new()
{
  $data['position'] = $this->input->post('position');
  

  $result = $this->Employee_position_model->add_data($data);

 
  $status = ($result) ? "success" : "error";
  $this->session->set_flashdata($status, $status);
  redirect(base_url($this->page_url));
}

public function update()
  {
    $id = $this->input->post('id');

    // Retrieve the form data
    $position_data = array(
      'position' => $this->input->post('position'),
      
    );
    
    // Call the model to update the data
    $result = $this->Employee_position_model->update_data($position_data, $id);

    $status = ($result) ? "success" : "error";
    $this->session->set_flashdata($status, $status);
    // Redirect or load a success message
    redirect(base_url($this->page_url));
  }


}