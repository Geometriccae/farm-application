<?php
class Payment_mode extends CI_Controller
{
  
  //private $page_name = "Employee Category";
  private $page_url = "payment_mode";


  public function __construct()
  {
    parent::__construct();
    $this->load->database();
    $this->load->model('payment_mode_model');
    $this->load->library('breadcrumb');
  }


// Method to display all categories
public function index()
{
    $data['page_type'] = 'list';
    $data['page_name'] = "Payment Options";
    $data['card_title'] = "List of Payment Options";

    $breadcrumb_items = [
        'Payment' => '#',
    ];
    $this->breadcrumb->add_item($breadcrumb_items);
    $data['content_breadcrumb'] = $this->breadcrumb->generate();

    $data['payments'] = $this->payment_mode_model->get_all_payment_modes();

    $this->load->view('includes/header');
    $this->load->view('includes/top-menu');
    $this->load->view('includes/side-menu');
    $this->load->view('includes/breadcrumb', $data);
    $this->load->view('payment_mode/list-paymentmode', $data);
    $this->load->view('includes/footer');
    $this->load->view('includes/script');
    $this->load->view('payment_mode/payment_mode_script'); 
    $this->load->view('includes/close-body');
}


// Method to add a new expense
public function create()
{
    $data['page_type'] = 'create';
    $data['page_name'] = "Payment Options";
    $data['card_title'] = "Create New Payment Option";

    $breadcrumb_items = [
        'Payment' => 'Payment_mode',
        'Add New' => "#",
    ];

    $this->breadcrumb->add_item($breadcrumb_items);
    $data['content_breadcrumb'] = $this->breadcrumb->generate();


    $this->load->view('includes/header');
    $this->load->view('includes/top-menu');
    $this->load->view('includes/side-menu');
    $this->load->view('includes/breadcrumb', $data);
    $this->load->view('payment_mode/add-paymentmode', $data);
    $this->load->view('includes/footer');
    $this->load->view('includes/script');
    $this->load->view('payment_mode/payment_mode_script'); 
    $this->load->view('includes/close-body');
}

  // Method to edit a category
  public function edit($id)
  {
    $data['page_type'] = 'edit';
    $data['page_name'] = "Payment Options";
    $data['card_title'] = "Edit Payment Options";
    $breadcrumb_items = [
      'Payment' => 'Payment_mode',
      'Edit Position' => "#",
    ];

    $this->breadcrumb->add_item($breadcrumb_items);
    $data['content_breadcrumb'] = $this->breadcrumb->generate();

    $data['payment'] = $this->payment_mode_model->get_payment_mode_by_id($id);


    $this->load->view('includes/header');
    $this->load->view('includes/top-menu');
    $this->load->view('includes/side-menu');
    $this->load->view('includes/breadcrumb', $data);
    $this->load->view('payment_mode/edit-paymentmode', $data);
    $this->load->view('includes/footer');
    $this->load->view('includes/script');
    $this->load->view('payment_mode/payment_mode_script'); 
    $this->load->view('includes/close-body');
  }


  public function delete($id)
  {
    $result = $this->payment_mode_model->delete_data($id);
    $status = ($result) ? "success" : "error";
    $this->session->set_flashdata($status, $status);
    redirect(base_url($this->page_url));
  }

// actions
public function add_new()
{
  $data['payment_mode'] = $this->input->post('payment_mode');
  

  $result = $this->payment_mode_model->add_data($data);

 
  $status = ($result) ? "success" : "error";
  $this->session->set_flashdata($status, $status);
  redirect(base_url($this->page_url));
}

public function update()
  {
    $id = $this->input->post('id');

    // Retrieve the form data
    $position_data = array(
      'payment_mode' => $this->input->post('payment_mode'),
      
    );
    
    // Call the model to update the data
    $result = $this->payment_mode_model->update_data($position_data, $id);

    $status = ($result) ? "success" : "error";
    $this->session->set_flashdata($status, $status);
    // Redirect or load a success message
    redirect(base_url($this->page_url));
  }


}