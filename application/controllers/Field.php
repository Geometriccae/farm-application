<?php
class Field extends CI_Controller
{
  
  //private $page_name = "Employee Category";
  private $page_url = "field";


  public function __construct()
  {
    parent::__construct();
    $this->load->database();
    $this->load->model('Field_model');
    $this->load->library('breadcrumb');
  }


// Method to display all categories
public function index()
{
    $data['page_type'] = 'list';
    $data['page_name'] = "Field Record";
    $data['card_title'] = "List of Field";

    $breadcrumb_items = [
        'Field' => '#',
    ];
    $this->breadcrumb->add_item($breadcrumb_items);
    $data['content_breadcrumb'] = $this->breadcrumb->generate();

    $data['fields'] = $this->Field_model->get_all_fields();

    $this->load->view('includes/header');
    $this->load->view('includes/top-menu');
    $this->load->view('includes/side-menu');
    $this->load->view('includes/breadcrumb', $data);
    $this->load->view('field/list-field', $data);
    $this->load->view('includes/footer');
    $this->load->view('includes/script');
    $this->load->view('field/field_script'); 
    $this->load->view('includes/close-body');
}


// Method to add a new expense
public function create()
{
    $data['page_type'] = 'create';
    $data['page_name'] = "Field Record";
    $data['card_title'] = "Create New Field";

    $breadcrumb_items = [
        'Field' => 'Field',
        'Add New' => "#",
    ];

    $this->breadcrumb->add_item($breadcrumb_items);
    $data['content_breadcrumb'] = $this->breadcrumb->generate();


    $this->load->view('includes/header');
    $this->load->view('includes/top-menu');
    $this->load->view('includes/side-menu');
    $this->load->view('includes/breadcrumb', $data);
    $this->load->view('field/add-field', $data);
    $this->load->view('includes/footer');
    $this->load->view('includes/script');
    $this->load->view('field/field_script'); 
    $this->load->view('includes/close-body');
}

  // Method to edit a category
  public function edit($id)
  {
    $data['page_type'] = 'edit';
    $data['page_name'] = "Field Record";
    $data['card_title'] = "Edit Field Details";
    $breadcrumb_items = [
      'Field' => 'Field',
      'Edit Field' => "#",
    ];

    $this->breadcrumb->add_item($breadcrumb_items);
    $data['content_breadcrumb'] = $this->breadcrumb->generate();

    $data['field'] = $this->Field_model->get_field_by_id($id);


    $this->load->view('includes/header');
    $this->load->view('includes/top-menu');
    $this->load->view('includes/side-menu');
    $this->load->view('includes/breadcrumb', $data);
    $this->load->view('field/edit-field', $data);
    $this->load->view('includes/footer');
    $this->load->view('includes/script');
    $this->load->view('field/field_script'); 
    $this->load->view('includes/close-body');
  }


  public function delete($id)
  {
    $result = $this->Field_model->delete_data($id);
    $status = ($result) ? "success" : "error";
    $this->session->set_flashdata($status, $status);
    redirect(base_url($this->page_url));
  }

// actions
public function add_new()
{
  $data['field_name'] = $this->input->post('field_name');
  $data['field_code'] = $this->input->post('field_code');
  $data['field_extent'] = $this->input->post('field_extent');
  $data['field_description'] = $this->input->post('field_description');

  $result = $this->Field_model->add_data($data);

 
  $status = ($result) ? "success" : "error";
  $this->session->set_flashdata($status, $status);
  redirect(base_url($this->page_url));
}

public function update()
  {
    $id = $this->input->post('id');

    // Retrieve the form data
    $position_data = array(
      'field_name' => $this->input->post('field_name'),
      'field_code' => $this->input->post('field_code'),
      'field_extent' => $this->input->post('field_extent'),
      'field_description' => $this->input->post('field_description'),
    );
    
    // Call the model to update the data
    $result = $this->Field_model->update_data($position_data, $id);

    $status = ($result) ? "success" : "error";
    $this->session->set_flashdata($status, $status);
    // Redirect or load a success message
    redirect(base_url($this->page_url));
  }

}