<?php
class Employee_category extends CI_Controller
{
  
  private $page_name = "Employee Category";
  private $page_url = "employee_category";


  public function __construct()
  {
    parent::__construct();
    $this->load->database();
    $this->load->model('Employee_category_model');
    $this->load->library('breadcrumb');
  }


// Method to display all categories
public function index()
{
    $data['page_type'] = 'list';
    $data['page_name'] = 'Employee Category';
    $data['card_title'] = 'List of employee categories';

    $breadcrumb_items = [
        'Employee Category' => '#',
    ];
    $this->breadcrumb->add_item($breadcrumb_items);
    $data['content_breadcrumb'] = $this->breadcrumb->generate();

    $data['categories'] = $this->Employee_category_model->get_all_employees_categories();

    $this->load->view('includes/header');
    $this->load->view('includes/top-menu');
    $this->load->view('includes/side-menu');
    $this->load->view('includes/breadcrumb', $data);
     $this->load->view('employee_category/list-category', $data);
    $this->load->view('includes/footer');
    $this->load->view('includes/script');
    $this->load->view('employee_category/employee_category_script'); 
    $this->load->view('includes/close-body');
}


// Method to add a new expense
public function create()
{
    $data['page_type'] = 'create';
    $data['page_name'] = "Employee Category";
    $data['card_title'] = 'Create new employee category';

    $breadcrumb_items = [
        'Employee Category' => 'Employee_category',
        'Add New' => "#",
    ];

    $this->breadcrumb->add_item($breadcrumb_items);
    $data['content_breadcrumb'] = $this->breadcrumb->generate();

    //$data['categories'] = $this->Employee_category_model->get_all_employees_categories();
    //$data['crops'] = $this->db->where('status', 'Active')->get('crops')->result_array();

    $this->load->view('includes/header');
    $this->load->view('includes/top-menu');
    $this->load->view('includes/side-menu');
    $this->load->view('includes/breadcrumb', $data);
    $this->load->view('employee_category/add-category', $data); //create table
    $this->load->view('includes/footer');
    $this->load->view('includes/script');
    $this->load->view('employee_category/employee_category_script'); 
    $this->load->view('includes/close-body');
}

  // Method to edit a category
  public function edit($id)
  {
    $data['page_type'] = 'edit';
    $data['page_name'] = "Employee Category";
    $data['card_title'] = "Edit category";
    $breadcrumb_items = [
      'Employee Category' => 'employee_category"',
      'Edit Employee' => "#",
    ];

    $this->breadcrumb->add_item($breadcrumb_items);
    $data['content_breadcrumb'] = $this->breadcrumb->generate();

    $data['category'] = $this->Employee_category_model->get_employee_category_by_id($id);


    
    $this->load->view('includes/header');
    $this->load->view('includes/top-menu');
    $this->load->view('includes/side-menu');
    $this->load->view('includes/breadcrumb', $data);
    $this->load->view('employee_category/edit-category', $data);
    $this->load->view('includes/footer');
    $this->load->view('includes/script');
    $this->load->view('employee_category/employee_category_script'); 
    $this->load->view('includes/close-body');
  }


  public function delete($id)
  {
    $result = $this->Employee_category_model->delete_data($id);
    $status = ($result) ? "success" : "error";
    $this->session->set_flashdata($status, $status);
    redirect(base_url($this->page_url));
  }

// actions
public function add_new()
{
  $data['category'] = $this->input->post('category');
  $data['category_prefix'] = $this->input->post('category_prefix');
  

  $result = $this->Employee_category_model->add_data($data);

 
  $status = ($result) ? "success" : "error";
  $this->session->set_flashdata($status, $status);
  redirect(base_url($this->page_url));
}

public function update()
  {
    $id = $this->input->post('id');

    // Retrieve the form data
    $category_data = array(
      'category' => $this->input->post('category'),
      'category_prefix' => $this->input->post('category_prefix'),
    );
    

    // Call the model to update the data
    $result = $this->Employee_category_model->update_data($category_data, $id);

    $status = ($result) ? "success" : "error";
    $this->session->set_flashdata($status, $status);
    // Redirect or load a success message
    redirect(base_url($this->page_url));
  }


}