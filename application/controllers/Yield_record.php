<?php

use SebastianBergmann\Environment\Console;

class Yield_record extends CI_Controller
{


    private $page_url = "yield_record";
    public function __construct()
    {
        parent::__construct();
        $this->load->model('YieldRecord_model');
        $this->load->model('Crop_model');
        $this->load->model('Plant_model');
    }

    public function index()
    {
        $data['page_type'] = 'list';
        $data['page_name'] = " Yield Record";
        $data['card_title'] = "List of Yield Records";
        $breadcrumb_items = [
            'Yield' => '#',
        ];
        $this->breadcrumb->add_item($breadcrumb_items);
        $data['content_breadcrumb'] = $this->breadcrumb->generate();

        $result['rows'] = $this->YieldRecord_model->get_all_yield_records("DESC");


        $this->load->view('includes/header');
        $this->load->view('includes/top-menu');
        $this->load->view('includes/side-menu');
        $this->load->view('includes/breadcrumb', $data);
        $this->load->view('yieldrecord/list-yieldRecord', $result);
        $this->load->view('includes/footer');
        $this->load->view('includes/script');
        $this->load->view('scripts/yieldrecord');
        $this->load->view('includes/close-body');
    }

    public function create()
    {
        $data['page_type'] = 'create';
        $data['page_name'] = "Yield Record";
        $data['card_title'] = "Create New Yield Record";

        $breadcrumb_items = [
            'Yield' => 'yield_record',
            'Add New' => "#",
        ];
        $this->breadcrumb->add_item($breadcrumb_items);
        $data['content_breadcrumb'] = $this->breadcrumb->generate();

        //$data['crops'] = $this->Crop_model->get_all_crops(); // crop_code dropdown
        $data['crops'] = $this->YieldRecord_model->get_all_active_crops(); 
        $data['plants'] = $this->Plant_model->get_all_plants();

        $this->load->view('includes/header');
        $this->load->view('includes/top-menu');
        $this->load->view('includes/side-menu');
        $this->load->view('includes/breadcrumb', $data);
        $this->load->view('yieldrecord/add-yieldRecord', $data);
        $this->load->view('includes/footer');
        $this->load->view('includes/script');
        $this->load->view('includes/close-body');
    }


    public function edit($id)
    {

        $data['page_type'] = 'edit';
        $data['page_name'] = "Yield";
        $data['card_title'] = "Edit Yield Record Details";
        $breadcrumb_items = [
            'Yield' => 'yield_record"',
            'Edit Yield' => "#",
        ];

        $this->breadcrumb->add_item($breadcrumb_items);
        $data['content_breadcrumb'] = $this->breadcrumb->generate();

        $data['yield'] = $this->YieldRecord_model->get_yield_records_by_id($id);
        $data['crops'] = $this->YieldRecord_model->get_all_active_crops(); 
       // $data['crops'] = $this->Crop_model->get_all_crops(); //crop_code dropdown

        $this->load->view('includes/header');
        $this->load->view('includes/top-menu');
        $this->load->view('includes/side-menu');
        $this->load->view('includes/breadcrumb', $data);
        $this->load->view('yieldrecord/edit-yieldRecord', $data);
        $this->load->view('includes/footer');
        $this->load->view('includes/script');
        $this->load->view('scripts/yieldrecord');
        $this->load->view('includes/close-body');
    }


    public function delete($id)
    {
        $result = $this->YieldRecord_model->delete_data($id);

        $status = ($result) ? "success" : "error";
        $this->session->set_flashdata($status, $status);
        redirect(base_url($this->page_url));
    }



    // Save a new yield record
    public function add_new()
    {


        // get category name
        $crop_id  =  $this->input->post('crop_id');
        $crop = $this->Crop_model->get_crop_by_id($crop_id);

        $crop_code = $crop['crop_code']; // Extract crop_code
        $plant_id = $crop['plant_id']; // Extract plant_id

        // $plant = $this->Plant_model->get_plant_by_id($plant_id);
       // $plant_yield_quality_name = $plant['plant_yield_quality']; // Extract plant_yield_quality


        // Get first and latest yield records
        $first_yield = $this->YieldRecord_model->get_first_yield_by_crop_code($crop_code);

        // $latest_yield = $this->YieldRecord_model->get_last_yield_by_crop_code($crop_code);

        // Get the current date being added
        $new_entry_date = new DateTime($this->input->post('date'));

        // Default yield_days value
        $crop_yield_days = 0;

        // Ensure first entry exists before calculating
        if ($first_yield) {
            $first_date = new DateTime($first_yield['date']);
            $interval = $first_date->diff($new_entry_date);
            $crop_yield_days = $interval->days; // Difference in days
        }

        $data = [
            'crop_id' => $crop_id,
            'crop_code' => $crop_code,
            'plant_id'  => $plant_id,
            'plant_name'=> $this->input->post('plant_name'),
            'plant_variety_code'=> $this->input->post('plant_variety_code'),
            'plant_season'=> $this->input->post('plant_season'),
            'plant_season_code'=> $this->input->post('plant_season_code'),
            'initial_stock' => $this->input->post('plant_yield_value'),
            'plant_yield_value' => $this->input->post('plant_yield_value'),
            'plant_yield_quality' => $this->input->post('plant_yield_quality'),
            'date'      => $this->input->post('date'),
            'yield_days' => $crop_yield_days,
            'notes'     => $this->input->post('notes')
        ];

        $result =  $this->YieldRecord_model->add_data($data);

        // if ($result) {
        //     $last_id = $this->db->insert_id();
        //     $unicode = get_user_unicode($this->YieldRecord_model->get_table(), $last_id); // Create uniq id for leads
        //     $data = array('yield_code' => $unicode);
        //     $result = $this->YieldRecord_model->update_data($data, $last_id);
        // }

        $status = ($result) ? "success" : "error";
        $this->session->set_flashdata($status, $status);
        redirect(base_url($this->page_url));
    }


    public function update()
    {
        $id = $this->input->post('id');

        // Retrieve the form data
        $crop_id  =  $this->input->post('crop_id');
        $crop = $this->Crop_model->get_crop_by_id($crop_id);

        $crop_code = $crop['crop_code']; // Extract crop_code
         $plant_id = $crop['plant_id']; 
        // $plant = $this->Plant_model->get_plant_by_id($plant_id);
        // $plant_yield_quality_name = $plant['plant_yield_quality']; 


         // Get first and latest yield records
         $first_yield = $this->YieldRecord_model->get_first_yield_by_crop_code($crop_code);

         // $latest_yield = $this->YieldRecord_model->get_last_yield_by_crop_code($crop_code);
 
         // Get the current date being added
         $new_entry_date = new DateTime($this->input->post('date'));
 
         // Default yield_days value
         $crop_yield_days = 0;
 
         // Ensure first entry exists before calculating
         if ($first_yield) {
             $first_date = new DateTime($first_yield['date']);
             $interval = $first_date->diff($new_entry_date);
             $crop_yield_days = $interval->days; // Difference in days
         }

        $data = [
            'crop_id' => $crop_id,
            'crop_code' => $crop_code,
            'plant_id'  => $plant_id,
            'plant_name'=> $this->input->post('plant_name'),
            'plant_variety_code'=> $this->input->post('plant_variety_code'),
            'plant_season'=> $this->input->post('plant_season'),
            'plant_season_code'=> $this->input->post('plant_season_code'),
            'plant_yield_quality' => $this->input->post('plant_yield_quality'),
            'plant_yield_value' => $this->input->post('plant_yield_value'),
            'date'      => $this->input->post('date'),
            'yield_days' => $crop_yield_days,
            'notes'     => $this->input->post('notes')
        ];

        // Call the model to update the data
        $result = $this->YieldRecord_model->update_data($data, $id);


        $status = ($result) ? "success" : "error";
        $this->session->set_flashdata($status, $status);

        // Redirect or load a success message
        redirect(base_url($this->page_url));
    }


    //additional methods as per requirements
    public function get_crops_details_ajax()
{
    header('Content-Type: application/json');
    
    $crop_id = $this->input->post('crop_id');
    
    if (!$crop_id) {
        echo json_encode(["status" => "error", "message" => "Crop ID is missing"]);
        return;
    }
    
    $crop = $this->Crop_model->get_crop_by_id($crop_id);
    
    if (!$crop) {
        echo json_encode(["status" => "error", "message" => "No crop found for this ID"]);
        return;
    }
    
    // Decode the JSON string to an array
    $plant_yield_quality = json_decode($crop['plant_yield_quality'], true);
    
    // Extract the actual quality values from the decoded array
    $quality_options = $plant_yield_quality['plant_yield_quality'] ?? [];
    
    echo json_encode([
        "status" => "success",
        "crop_name" => $crop['crop_name'] ?? '',
        "plant_season" => $crop['plant_season'] ?? '',
        "plant_variety_code" => $crop['plant_variety_code'] ?? '',
        "plant_season_code" => $crop['plant_season_code'] ?? '',
        "plant_yield_quality" => $quality_options
    ]);
}
}
