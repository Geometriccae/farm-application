<?php
class Income_entry extends CI_Controller
{

    private $page_name = "Income Entry";
    private $page_url = "income_entry";


    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->model('Income_entry_model');
        $this->load->model('YieldRecord_model');
        $this->load->model('Crop_model');
        $this->load->library('breadcrumb');
    }


    // Method to display all categories
    public function index()
    {
        $data['page_type'] = 'list';
        $data['page_name'] = 'Income Entry';
        $data['card_title'] = 'List of Incomes';

        $breadcrumb_items = [
            'Income Entry' => '#',
        ];
        $this->breadcrumb->add_item($breadcrumb_items);
        $data['content_breadcrumb'] = $this->breadcrumb->generate();

        $data['incomes'] = $this->Income_entry_model->get_all_incomes("DESC");

        $this->load->view('includes/header');
        $this->load->view('includes/top-menu');
        $this->load->view('includes/side-menu');
        $this->load->view('includes/breadcrumb', $data);
        $this->load->view('income_entry/list-income', $data);
        $this->load->view('includes/footer');
        $this->load->view('includes/script');
        $this->load->view('income_entry/income_entry_script');
        $this->load->view('includes/close-body');
    }


    // Method to add a new expense
    public function create()
    {
        $data['page_type'] = 'create';
        $data['page_name'] = "Income Entry";
        $data['card_title'] = 'Create new Income';

        $breadcrumb_items = [
            'Income Entry' => 'income_entry',
            'Add New' => "#",
        ];

        $this->breadcrumb->add_item($breadcrumb_items);
        $data['content_breadcrumb'] = $this->breadcrumb->generate();

        $data['crops'] = $this->YieldRecord_model->get_all_yield_records();

        $this->load->view('includes/header');
        $this->load->view('includes/top-menu');
        $this->load->view('includes/side-menu');
        $this->load->view('includes/breadcrumb', $data);
        $this->load->view('income_entry/add-income', $data); //create table
        $this->load->view('includes/footer');
        $this->load->view('includes/script');
        $this->load->view('income_entry/income_entry_script');
        $this->load->view('includes/close-body');
    }

    // Method to edit a category
    public function edit($id)
    {
        $data['page_type'] = 'edit';
        $data['page_name'] = "Income Entry";
        $data['card_title'] = "Edit category";
        $breadcrumb_items = [
            'Income Entry' => 'income_entry"',
            'Edit Employee' => "#",
        ];

        $this->breadcrumb->add_item($breadcrumb_items);
        $data['content_breadcrumb'] = $this->breadcrumb->generate();

        $data['income'] = $this->Income_entry_model->get_income_by_id($id);
        $data['crops'] = $this->Crop_model->get_all_crops();


        $this->load->view('includes/header');
        $this->load->view('includes/top-menu');
        $this->load->view('includes/side-menu');
        $this->load->view('includes/breadcrumb', $data);
        $this->load->view('income_entry/edit-income', $data);
        $this->load->view('includes/footer');
        $this->load->view('includes/script');
        $this->load->view('income_entry/income_entry_script');
        $this->load->view('includes/close-body');
    }


    public function delete($id)
    {
        $result = $this->Income_entry_model->delete_data($id);
        $status = ($result) ? "success" : "error";
        $this->session->set_flashdata($status, $status);
        redirect(base_url($this->page_url));
    }

    // actions
    public function add_new()
    {
        $crop_id  = $this->input->post('crop_id');
        $crops = $this->Crop_model->get_crop_by_id($crop_id);
        $crop_code = $crops['crop_code'];

        // Retrieve the form data
        $income_data = array(
            'crop_id'           => $crop_id,
            'nature_of_income' => $this->input->post('nature_of_income'),
            'crop_code'         => $crop_code,
            'amount'            => $this->input->post('amount'),
            'date'              => $this->input->post('date'),
            'notes'             => $this->input->post('notes'),
        );


        $result = $this->Income_entry_model->add_data($income_data);


        $status = ($result) ? "success" : "error";
        $this->session->set_flashdata($status, $status);
        redirect(base_url($this->page_url));
    }

    public function update()
    {
        $id = $this->input->post('id');

        $crop_id  = $this->input->post('crop_id');
        $crops = $this->Crop_model->get_crop_by_id($crop_id);
        $crop_code = $crops['crop_code'];

        // Retrieve the form data
        $income_data = array(
            'crop_id'           => $crop_id,
            'nature_of_income' => $this->input->post('nature_of_income'),
            'crop_code'         => $crop_code,
            'amount'            => $this->input->post('amount'),
            'date'              => $this->input->post('date'),
            'notes'             => $this->input->post('notes'),
        );

        // Call the model to update the data
        $result = $this->Income_entry_model->update_data($income_data, $id);

        $status = ($result) ? "success" : "error";
        $this->session->set_flashdata($status, $status);
        // Redirect or load a success message
        redirect(base_url($this->page_url));
    }
}
