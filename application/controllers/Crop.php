<?php

class Crop extends CI_Controller
{


    private $page_url = "crop";

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Crop_model');
        $this->load->model('Plant_model');
        $this->load->model('Field_model');
         $this->load->model('PlantMaintenance_model');
        $this->load->model('CropMaintenance_model');

        $this->load->helper('url');
    }


    public function index()
    {

        $data['rows'] = $this->Crop_model->get_all_crops("DESC");

        $data['page_type'] = 'list';
        $data['page_name'] = "Crops";
        $data['card_title'] = "List of Crops";
        $breadcrumb_items = [
            'Crop' => '#',
        ];
        $this->breadcrumb->add_item($breadcrumb_items);
        $data['content_breadcrumb'] = $this->breadcrumb->generate();


        $this->load->view('includes/header');
        $this->load->view('includes/top-menu');
        $this->load->view('includes/side-menu');
        $this->load->view('includes/breadcrumb', $data);
        $this->load->view('crop/list-crop', $data);
        $this->load->view('includes/footer');
        $this->load->view('includes/script');
        $this->load->view('scripts/crop');
        $this->load->view('includes/close-body');
    }

    public function create()
    {
        $data['page_type'] = 'create';
        $data['page_name'] = "Crop";
        $data['card_title'] = "Create New Crop";

        $breadcrumb_items = [
            'Crop' => 'crop',
            'Add New' => "#",
        ];
        $this->breadcrumb->add_item($breadcrumb_items);
        $data['content_breadcrumb'] = $this->breadcrumb->generate();

        $data['plant'] = $this->Plant_model->get_all_plants();
        // $data['crops'] = $this->Crop_model->get_all_crops();
        $data['fields'] = $this->Field_model->get_all_fields();



        $this->load->view('includes/header');
        $this->load->view('includes/top-menu');
        $this->load->view('includes/side-menu');
        $this->load->view('includes/breadcrumb', $data);
        $this->load->view('crop/add-crop', $data);
        $this->load->view('includes/footer');
        $this->load->view('includes/script');
        $this->load->view('includes/close-body');
    }

    public function edit($id)
    {

        $data['page_type'] = 'edit';
        $data['page_name'] = "Crops";
        $data['card_title'] = "Edit Crops Details";
        $breadcrumb_items = [
            'Crop' => 'crop',
            'Edit Crop' => "#",
        ];

        $data['row'] = $this->Crop_model->get_crop_by_id($id);

        $this->breadcrumb->add_item($breadcrumb_items);
        $data['content_breadcrumb'] = $this->breadcrumb->generate();

        $data['plant'] = $this->Plant_model->get_all_plants();

        $data['fields'] = $this->Field_model->get_all_fields();

        $this->load->view('includes/header');
        $this->load->view('includes/top-menu');
        $this->load->view('includes/side-menu');
        $this->load->view('includes/breadcrumb', $data);
        $this->load->view('crop/edit-crop', $data);
        $this->load->view('includes/footer');
        $this->load->view('includes/script');
        $this->load->view('scripts/crop');
        $this->load->view('includes/close-body');
    }

    public function delete($id)
    {
        $result = $this->Crop_model->delete_data($id);

        $status = ($result) ? "success" : "error";
        $this->session->set_flashdata($status, $status);
        redirect(base_url($this->page_url));
    }


    public function add_new()
    {

        // get plant name
        $plant_id  =  $this->input->post('plant_id');
        $plant = $this->Plant_model->get_plant_by_id($plant_id);
        $plant_name = $plant['plant_name'];
        $plant_yield_quality = $plant['plant_yield_quality']; //json


        // var_dump($plant_yield_quality);
        // log_message("debug", $plant_yield_quality);

        // get plant name
        $field_id  =  $this->input->post('field_id');
        $field = $this->Field_model->get_field_by_id($field_id);
        $field_name = $field['field_name'];



        $data = [
            'plant_id'          => $this->input->post('plant_id'),
            'field_id'          => $this->input->post('field_id'),
            'crop_name'         => $plant_name,
            'field_name'         => $field_name,
            // 'crop_code'         => "DRF-SRC1-25/01",
            'plant_variety'     => $this->input->post('plant_variety'),
            'plant_code'     => $this->input->post('plant_code'),
            'plant_variety_code'     => $this->input->post('plant_variety_code'),

            'plant_season'     => $this->input->post('plant_season'),
            'plant_season_code'     => $this->input->post('plant_season_code'),
            'plant_duration'     => $this->input->post('plant_duration'),

            'plant_yield_per_season'     => $this->input->post('plant_yield_per_season'),
            'plant_yield_units'     => $this->input->post('plant_yield_units'),
            'plant_yield_quality' => $plant_yield_quality,

            'start_date'        => $this->input->post('crop_start_date'),
            'end_date'          => $this->input->post('crop_end_date'),
            'expected_end_date' => $this->input->post('expected_end_date'),
            'status'       => $this->input->post('crop_status')

        ];

        $result = $this->Crop_model->add_data($data);

        if ($result) {
        $crop_id = $this->db->insert_id();
       
        $maintenance_tasks = $this->PlantMaintenance_model->get_tasks_by_plant($plant_id, $this->input->post('plant_variety_code'));
        
        foreach ($maintenance_tasks as $task) {
            // Handle both array and object formats
            $task_name = is_array($task) ? $task['task_name'] : $task->task_name;
            $interval_days = is_array($task) ? $task['interval_days'] : $task->interval_days;
            
            $due_date = date('Y-m-d', strtotime($this->input->post('crop_start_date') . " +{$interval_days} days"));

            $this->CropMaintenance_model->add_followup([
                'crop_id' => $crop_id,
                'task_name' => $task_name,
                'due_date' => $due_date,
                'status' => 'pending'
            ]);
        }
    }

    $status = ($result) ? "success" : "error";
    $this->session->set_flashdata($status, $status);
    redirect(base_url($this->page_url));
}


    public function update()
    {
        $id = $this->input->post('id');

        // get plant name
        $plant_id  =  $this->input->post('plant_id');
        $plant = $this->Plant_model->get_plant_by_id($plant_id);
        $plant_yield_quality = $plant['plant_yield_quality']; //json
        $plant_name = $plant['plant_name'];


        // get plant name
        $field_id  =  $this->input->post('field_id');
        $field = $this->Field_model->get_field_by_id($field_id);
        $field_name = $field['field_name'];

        $data = [
            'plant_id'          => $this->input->post('plant_id'),
            'field_id'          => $this->input->post('field_id'),
            'crop_name'         => $plant_name,
            'field_name'         => $field_name,
            'plant_variety'     => $this->input->post('plant_variety'),
            'plant_code'        => $this->input->post('plant_code'),
            'plant_variety_code'     => $this->input->post('plant_variety_code'),

            'plant_season'     => $this->input->post('plant_season'),
            'plant_season_code'     => $this->input->post('plant_season_code'),
            'plant_duration'     => $this->input->post('plant_duration'),

            'plant_yield_per_season'     => $this->input->post('plant_yield_per_season'),
            'plant_yield_units'     => $this->input->post('plant_yield_units'),
            'plant_yield_quality' => $plant_yield_quality,

            'start_date'        => $this->input->post('crop_start_date'),
            'end_date'          => $this->input->post('crop_end_date'),
            'expected_end_date' => $this->input->post('expected_end_date'),
            'status'       => $this->input->post('crop_status')

        ];

       // Call the model to update the data
        $result = $this->Crop_model->update_data($data, $id);

        if ($result) {
        $crop_id = $this->db->insert_id();
       
        $maintenance_tasks = $this->PlantMaintenance_model->get_tasks_by_plant($plant_id, $this->input->post('plant_variety_code'));
        
        foreach ($maintenance_tasks as $task) {
            // Handle both array and object formats
            $task_name = is_array($task) ? $task['task_name'] : $task->task_name;
            $interval_days = is_array($task) ? $task['interval_days'] : $task->interval_days;
            
            $due_date = date('Y-m-d', strtotime($this->input->post('crop_start_date') . " +{$interval_days} days"));

            $this->CropMaintenance_model->update_followup([
                'crop_id' => $crop_id,
                'task_name' => $task_name,
                'due_date' => $due_date,
                'status' => 'pending'
            ]);
        }
    }

        // Redirect or load a success message
        $status = ($result) ? "success" : "error";
        $this->session->set_flashdata($status, $status);
        redirect(base_url($this->page_url));
    }


    //additional methods as per requirement

    //ajex call to get plant details
    public function get_plant_details_ajax()
    {
        $plant_id = $this->input->post('plant_id');
        $plant = $this->Plant_model->get_plant_by_id($plant_id);

        if ($plant) {
            $plant_variety_type = json_decode($plant['plant_variety_type'], true);

            echo json_encode([
                'status' => true,
                'plant_variety' => $plant['plant_variety'],
                'plant_code' => $plant['plant_code'],
                'plant_variety_code' => $plant['plant_variety_code'],
                'plant_yield_units' => $plant['plant_yield_units'],
                'plant_variety_type' => $plant_variety_type
            ]);
        } else {
            echo json_encode(['status' => false]);
        }
    }
}
