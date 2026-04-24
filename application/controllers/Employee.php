<?php

class Employee extends CI_Controller
{


  private $page_name = "Employee";
  private $page_url = "employee";

  private $page_data = [
    "list" => "List of Leads",
    "view" => "View Lead Details",
    "create" => "Create New Lead",
    "edit" => "Edit Lead Details",
  ];

  public function __construct()
  {
    parent::__construct();
    $this->load->database();
    $this->load->model('Employee_model');
    $this->load->model('Employee_category_model');
    $this->load->model('Employee_position_model');
    $this->load->model('Payment_mode_model');
    $this->load->model('Employee_bank_details_model');
    $this->load->library('breadcrumb');
  }



  public function index()
  {
    $data = $this->set_page_data('list');
    
    $rows = $this->Employee_model->get_all_employees();

    $data['rows'] = $rows;
    $data['card_title'] = "List of Employees";
    $data['lead_page_type'] = "employee";

    $breadcrumb_items = [
      'Employee' => '#',
    ];

    $this->breadcrumb->add_item($breadcrumb_items);
    $data['content_breadcrumb'] = $this->breadcrumb->generate();


    $this->load->view('includes/header',  $data);
    $this->load->view('includes/top-menu');
    $this->load->view('includes/side-menu');
    $this->load->view('includes/breadcrumb', $data);
    $this->load->view('employee/list-employee', $data);
    $this->load->view('includes/footer');
    $this->load->view('includes/script');

    $this->load->view('scripts/employee');
    $this->load->view('includes/close-body');
  }

  public function employee_view($id)
    {

        
        $data['page_type'] = 'view';
        $data['page_name'] = "Employee";
        $data['card_title'] = "View Employee Details";

        $breadcrumb_items = [
            'Employee' => 'employee',
            'view' => "employee/view",
        ];
        $this->breadcrumb->add_item($breadcrumb_items);
        $data['content_breadcrumb'] = $this->breadcrumb->generate();
        
        $data['employee'] = $this->Employee_model->get_employee_by_id($id);
       $data['bank_accounts'] = $this->Employee_bank_details_model->get_bank_accounts_by_employee($id);

    $this->load->view('includes/header',  $data);
    $this->load->view('includes/top-menu');
    $this->load->view('includes/side-menu');
    $this->load->view('includes/breadcrumb', $data);
    $this->load->view('employee/view-employee', $data);
    $this->load->view('includes/footer');
    $this->load->view('includes/script');
    $this->load->view('scripts/employee');
    $this->load->view('includes/close-body');

    }

  public function create()
  {
    $data = $this->set_page_data('create');

    $data['page_type'] = 'create';
    $data['page_name'] = "Employee";
    $data['card_title'] = "Create New Employee";

    $breadcrumb_items = [
      'Employee' => 'employee',
      'Add New' => "#",
    ];
    $this->breadcrumb->add_item($breadcrumb_items);
    $data['content_breadcrumb'] = $this->breadcrumb->generate();

    
    $data['employee_categories'] = $this->Employee_category_model->get_all_employees_categories();
    $data['employee_positions'] = $this->Employee_position_model->get_all_employees_positions();
    $data['payment_modes'] = $this->Payment_mode_model->get_all_payment_modes();

    $this->load->view('includes/header',  $data);
    $this->load->view('includes/top-menu');
    $this->load->view('includes/side-menu');
    $this->load->view('includes/breadcrumb', $data);
    $this->load->view('employee/add-employee', $data); //create table
    $this->load->view('includes/footer');
    $this->load->view('includes/script');

    $this->load->view('includes/close-body');
  }

  public function edit($id)
  {
    $data['page_type'] = 'edit';
    $data['page_name'] = "Employees";
    $data['card_title'] = "Edit Employee Details";
    $breadcrumb_items = [
      'Employee' => 'employee',
      'Edit Employee' => "#",
    ];

    $this->breadcrumb->add_item($breadcrumb_items);
    $data['content_breadcrumb'] = $this->breadcrumb->generate();

    $data['row'] = $this->Employee_model->get_employee_by_id($id);
    
    $data['employee_categories'] = $this->Employee_category_model->get_all_employees_categories();
    $data['employee_positions'] = $this->Employee_position_model->get_all_employees_positions();
    $data['payment_modes'] = $this->Payment_mode_model->get_all_payment_modes();

    $this->load->view('includes/header');
    $this->load->view('includes/top-menu');
    $this->load->view('includes/side-menu');
    $this->load->view('includes/breadcrumb', $data);
    $this->load->view('employee/edit-employee', $data);
    $this->load->view('includes/footer');
    $this->load->view('includes/script');
    $this->load->view('scripts/employee');
    $this->load->view('includes/close-body');
  }

  public function employee_history($id)
    {
        $data = $this->set_page_data('list');
        $data['history'] = $this->Employee_model->get_employee_history($id);
        $data['employee'] = $this->Employee_model->get_employee_by_id($id);

        $data['card_title'] = "Employee History";
        $data['lead_page_type'] = "employee";

        $breadcrumb_items = [
            'Employee' => 'employee',
            'History' => '#',
        ];

        $this->breadcrumb->add_item($breadcrumb_items);
        $data['content_breadcrumb'] = $this->breadcrumb->generate();

        $this->load->view('includes/header', $data);
        $this->load->view('includes/top-menu');
        $this->load->view('includes/side-menu');
        $this->load->view('includes/breadcrumb', $data);
        $this->load->view('employee/employee-history', $data);
        $this->load->view('includes/footer');
        $this->load->view('includes/script');
        $this->load->view('includes/close-body');
    }

  public function delete($id)
  {
    $result = $this->Employee_model->delete_data($id);
    $status = ($result) ? "success" : "error";
    $this->session->set_flashdata($status, $status);
    redirect(base_url($this->page_url));
  }

  public function delete_employee_history($id)
  {
    $result = $this->Employee_model->delete_employee_history_data($id);
    $status = ($result) ? "success" : "error";
    $this->session->set_flashdata($status, $status);
    redirect(base_url($this->page_url));
  }

  



  // actions
  public function add_new()
  {

   // get category name
   $category_id  =  $this->input->post('category_id');
   $category = $this->Employee_category_model->get_employee_category_by_id($category_id);
   $category_name = $category['category'];

   // get position name
   $position_id  =  $this->input->post('position_id');
   $position = $this->Employee_position_model->get_employee_position_by_id($position_id);
   $position_name = $position['position'];


    // get payment mode name
   $payment_id  =  $this->input->post('payment_id');
   $payment_mode = $this->Payment_mode_model->get_payment_mode_by_id($payment_id);
   $payment_name = $payment_mode['payment_mode'];

    $data['name'] = $this->input->post('name');
    $data['mobile_number'] = $this->input->post('mobile_number');
    $data['category_id'] = $this->input->post('category_id');
    $data['position_id'] = $this->input->post('position_id');
    $data['payment_id'] = $this->input->post('payment_id');
    $data['category'] = $category_name;
    $data['position'] = $position_name;
    $data['payment_mode'] = $payment_name;
    $data['salary'] = $this->input->post('salary');
    $data['salary_period'] = $this->input->post('salary_period');
    $data['aadhar_number'] = $this->input->post('aadhar_number');
    $data['address'] = $this->input->post('address');
    $data['joining_date'] = $this->input->post('joining_date');
    $data['resigning_date'] = $this->input->post('resigning_date');
    $data['job_status'] = $this->input->post('job_status');

    print_r($data);

    // Validate Aadhar Number
    if (strlen($data['aadhar_number']) !== 12 || !ctype_digit($data['aadhar_number'])) {
      $this->session->set_flashdata('error', 'Aadhar number must be a 12-digit integer.');
      redirect(base_url($this->page_url . '/create'));
    }

    // Validate Joining and Resigning Dates
    if ($data['job_status'] == "0") {
      if (empty($data['resigning_date']) || $data['joining_date'] > $data['resigning_date']) {
        $this->session->set_flashdata('error', 'For employees who have quit, resigning date must be after joining date.');
        redirect(base_url($this->page_url . '/create'));
      }
    }

    if ($data['job_status'] == "1" && !empty($data['resigning_date'])) {
      $this->session->set_flashdata('error', 'For currently working employees, resigning date should not be provided.');
      redirect(base_url($this->page_url . '/create'));
    }


    $result = $this->Employee_model->add_data($data);

    // if ($result) {
    //   $last_id = $this->db->insert_id();
    //   $unicode = get_user_unicode($this->Employee_model->get_table(), $last_id); // Create uniq id for leads
    //   $data = array('employee_code' => $unicode);
    //   $result = $this->Employee_model->update_data($data, $last_id);
    // }

    if ($result) {
      $last_id = $this->db->insert_id();
      
      // Fetch the category prefix from the database
      $this->db->select('category_prefix');
      $this->db->where('category', $data['category']); 
      $query = $this->db->get('employee_category'); // Assuming you have a table for categories
      $category_data = $query->row_array();
  
      $prefix = $category_data['category_prefix']; // Get ST, OC, CT, etc.
  
      // Generate Employee Code
      $unicode = get_user_unicode('employees', $last_id, $prefix);
  
      // Update the Employee Record with the Code
      $update_data = array('employee_code' => $unicode);
      $this->Employee_model->update_data($update_data, $last_id);
  }



    $status = ($result) ? "success" : "error";
    $this->session->set_flashdata($status, $status);
    redirect(base_url($this->page_url));
  }


  public function update()
  {
    $id = $this->input->post('id');


    // get category name
   $category_id  =  $this->input->post('category_id');
   $category = $this->Employee_category_model->get_employee_category_by_id($category_id);
   $category_name = $category['category'];

   // get position name
   $position_id  =  $this->input->post('position_id');
   $position = $this->Employee_position_model->get_employee_position_by_id($position_id);
   $position_name = $position['position'];


    // get payment mode name
   $payment_id  =  $this->input->post('payment_id');
   $payment_mode = $this->Payment_mode_model->get_payment_mode_by_id($payment_id);
   $payment_name = $payment_mode['payment_mode'];

  
    // Retrieve the form data
    $employee_data = array(
      'name' => $this->input->post('name'),
      'mobile_number' => $this->input->post('mobile_number'),
      'category_id' => $this->input->post('category_id'),
      'position_id' => $this->input->post('position_id'),
      'payment_id' => $this->input->post('payment_id'),
      'category' => $category_name,
      'position' =>$position_name,
      'payment_mode' => $payment_name,
      'salary' => $this->input->post('salary'),
      'salary_period' => $this->input->post('salary_period'),
      'aadhar_number' => $this->input->post('aadhar_number'),
      'joining_date' => $this->input->post('joining_date'),
      'resigning_date' => $this->input->post('resigning_date'),
      'job_status' => $this->input->post('job_status'),
      'address' => $this->input->post('address'),
    );
   
    // // Validate Aadhar Number
    // if (strlen($data['aadhar_number']) !== 12 || !ctype_digit($data['aadhar_number'])) {
    //   $this->session->set_flashdata('error', 'Aadhar number must be a 12-digit integer.');
    //   redirect(base_url($this->page_url . '/create'));
    // }

    // Validate Joining and Resigning Dates
    if ($employee_data['job_status'] == "0") {
      if (empty($employee_data['resigning_date']) || $employee_data['joining_date'] > $employee_data['resigning_date']) {
        $this->session->set_flashdata('error', 'For employees who have quit, resigning date must be after joining date.');
        redirect(base_url($this->page_url . '/create'));
      }
    }
    
    

    if ($employee_data['job_status'] == "1" && !empty($employee_data['resigning_date'])) {
      $this->session->set_flashdata('error', 'For currently working employees, resigning date should not be provided.');
      redirect(base_url($this->page_url . '/create'));
    }
    
    
 
    // Call the model to update the data
    $result = $this->Employee_model->update_data($employee_data, $id);

  //  print_r($employee_data);
  //  exit; 

    $status = ($result) ? "success" : "error";
    $this->session->set_flashdata($status, $status);
    // Redirect or load a success message
    redirect(base_url($this->page_url));
  }


  public function set_page_data($type)
  {
    $page_data['page_name'] = $this->page_name;
    $page_data['page_type'] = $type;
    $page_data['page_url'] = $this->page_url;
    $page_data['card_title'] = $this->page_data[$type];

    if ($type == "list") {
      $breadcrumb_items = [
        $this->page_name => '#',
      ];
    } else {
      $breadcrumb_items = [
        $this->page_name => $this->page_url,
        $type => "#"
      ];
    }
    $this->breadcrumb->add_item($breadcrumb_items);
    $page_data['content_breadcrumb'] = $this->breadcrumb->generate();

    return $page_data;
  }
}
