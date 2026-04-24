<?php

class Plant extends CI_Controller
{

    private $page_url = "plant";

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Plant_model');
    }

    // Method to display all plants
    public function index()
    {
        $data['page_type'] = 'list';
        $data['page_name'] = "Plant Record";
        $data['card_title'] = "List of Plants";

        $breadcrumb_items = [
            'Plant' => '#',
        ];
        $this->breadcrumb->add_item($breadcrumb_items);
        $data['content_breadcrumb'] = $this->breadcrumb->generate();

        $data['plants'] = $this->Plant_model->get_all_plants("DESC");

        $this->load->view('includes/header');
        $this->load->view('includes/top-menu');
        $this->load->view('includes/side-menu');
        $this->load->view('includes/breadcrumb', $data);
        $this->load->view('plant/list-plant', $data);
        $this->load->view('includes/footer');
        $this->load->view('includes/script');
        $this->load->view('plant/plant_script');
        $this->load->view('includes/close-body');
    }

    // Method to add a new plants
    public function create()
    {
        $data['page_type'] = 'create';
        $data['page_name'] = "Plants Record";
        $data['card_title'] = "Create New Plant";

        $breadcrumb_items = [
            'Plant' => 'Plant',
            'Add New' => "#",
        ];

        $this->breadcrumb->add_item($breadcrumb_items);
        $data['content_breadcrumb'] = $this->breadcrumb->generate();

        //    $data['employees'] = $this->Employee_model->get_all_employees(); 
        //     $data['crops'] = $this->db->where('status', 'Active')->get('crops')->result_array();

        $this->load->view('includes/header');
        $this->load->view('includes/top-menu');
        $this->load->view('includes/side-menu');
        $this->load->view('includes/breadcrumb', $data);
        $this->load->view('plant/add-plant', $data);
        $this->load->view('includes/footer');
        $this->load->view('includes/script');
        $this->load->view('plant/plant_script');
        $this->load->view('includes/close-body');
    }


    // // Method to edit an plants
    // public function edit($id)
    // {
    //     $data['page_type'] = 'edit';
    //     $data['page_name'] = "Plant Record";
    //     $data['card_title'] = "Edit Plant Details";

    //     $breadcrumb_items = [
    //         'Plant' => 'plant',
    //         'Edit Plant' => "#",
    //     ];
    //     $this->breadcrumb->add_item($breadcrumb_items);
    //     $data['content_breadcrumb'] = $this->breadcrumb->generate();

    //     $data['plant'] = $this->Plant_model->get_plant_by_id($id);


    //     $plantseason = json_decode($data['plant']['plant_season'],true);
    //     $plantseasoncode = json_decode($data['plant']['plant_season_code'],true);
    //     $plantduration = json_decode($data['plant']['plant_duration'],true);
    //     $plantyieldperseason = json_decode($data['plant']['plant_yield_per_season'],true);
    //     $plantyieldunits = json_decode($data['plant']['plant_yield_units'],true);
    //     $plantyieldquality = json_decode($data['plant']['plant_yield_quality'],true);

    //     $data['plant']['plantseason'] = $plantseason;
    //     $data['plant']['plantseasoncode'] = $plantseasoncode;
    //     $data['plant']['plantduration'] = $plantduration;
    //     $data['plant']['plantyieldperseason'] = $plantyieldperseason;
    //     $data['plant']['plantyieldunits'] = $plantyieldunits;
    //     $data['plant']['plantyieldquality'] = $plantyieldquality;

    //     $this->load->view('includes/header');
    //     $this->load->view('includes/top-menu');
    //     $this->load->view('includes/side-menu');
    //     $this->load->view('includes/breadcrumb', $data);
    //     $this->load->view('plant/edit-plant', $data);
    //     $this->load->view('includes/footer');
    //     $this->load->view('includes/script');
    //     $this->load->view('plant/plant_script');
    //     $this->load->view('includes/close-body');
    // }

    // Method to edit a plant
    // Method to edit a plant
    public function edit($id)
    {
        $data['page_type'] = 'edit';
        $data['page_name'] = "Plant Record";
        $data['card_title'] = "Edit Plant Details";

        $breadcrumb_items = [
            'Plant' => 'plant',
            'Edit Plant' => "#",
        ];
        $this->breadcrumb->add_item($breadcrumb_items);
        $data['content_breadcrumb'] = $this->breadcrumb->generate();

        // Get plant data
        $data['plant'] = $this->Plant_model->get_plant_by_id($id);

        // Decode plant variety type data
        $plant_variety_type = json_decode($data['plant']['plant_variety_type'], true);
        $data['plant_variety_data'] = [
            'plant_season' => $plant_variety_type['plant_season'] ?? [],
            'plant_season_code' => $plant_variety_type['plant_season_code'] ?? [],
            'plant_duration' => $plant_variety_type['plant_duration'] ?? [],
            'plant_yield_per_season' => $plant_variety_type['plant_yield_per_season'] ?? [],
        ];

        // Decode plant yield quality
        $plant_yield_quality = json_decode($data['plant']['plant_yield_quality'], true);
        $data['plant_yield_qualities'] = $plant_yield_quality['plant_yield_quality'] ?? [];

        $this->load->view('includes/header');
        $this->load->view('includes/top-menu');
        $this->load->view('includes/side-menu');
        $this->load->view('includes/breadcrumb', $data);
        $this->load->view('plant/edit-plant', $data);
        $this->load->view('includes/footer');
        $this->load->view('includes/script');
        $this->load->view('plant/plant_script');
        $this->load->view('includes/close-body');
    }
    // Method to delete an plants
    public function delete($id)
    {
        $result = $this->Plant_model->delete_data($id);

        $status = ($result) ? "success" : "error";
        $this->session->set_flashdata($status, $status);

        redirect(base_url($this->page_url));
    }

    // // Method to save a new plants
    // public function add_new()
    // {
    //     $plantvarietytype = [];

    //     $plantvarietytype['plant_season'] =$this->input->post('plant_season');
    //     $plantvarietytype['plant_season_code'] =$this->input->post('plant_season_code');
    //     $plantvarietytype['plant_duration'] =$this->input->post('plant_duration');
    //     $plantvarietytype['plant_yield_per_season'] =$this->input->post('plant_yield_per_season');
    //     $plantvarietytype['plant_yield_units'] =$this->input->post('plant_yield_units');
    //     $plantvarietytype['plant_yield_quality'] =$this->input->post('plant_yield_quality');


    //     $data = [
    //         'plant_name' => $this->input->post('plant_name'),
    //         'plant_code' => $this->input->post('plant_code'),
    //         'plant_variety' => $this->input->post('plant_variety'),
    //         'plant_variety_code' => $this->input->post('plant_variety_code'),
    //         'notes' => $this->input->post('notes'),
    //     ];

    //     $data['plant_variety_type'] = json_encode($plantvarietytype);

    //     $result = $this->Plant_model->add_data($data);

    //     // if ($result) {
    //     //     $last_id = $this->db->insert_id();
    //     //     $unicode = get_user_unicode($this->Plant_model->get_table(), $last_id); // Create uniq id for leads
    //     //     $data = array('expense_code' => $unicode);
    //     //     $result = $this->Plant_model->update_data($data, $last_id);
    //     // }

    //     $status = ($result) ? "success" : "error";
    //     $this->session->set_flashdata($status, $status);

    //     redirect(base_url($this->page_url));
    // }

    public function add_new()
    {
        // Initialize plant variety type array - EXACTLY like dental form
        $plantvarietytype = [];
        $plantyieldquality = [];

        // Assign array inputs directly - same pattern as dental form
        $plantvarietytype['plant_season'] = $this->input->post('plant_season');
        $plantvarietytype['plant_season_code'] = $this->input->post('plant_season_code');
        $plantvarietytype['plant_duration'] = $this->input->post('plant_duration');
        $plantvarietytype['plant_yield_per_season'] = $this->input->post('plant_yield_per_season');
        // $plantvarietytype['plant_yield_units'] = $this->input->post('plant_yield_units');
        $plantyieldquality['plant_yield_quality'] = $this->input->post('plant_yield_quality');

        // Prepare main data array - same structure as dental form
        $data = [
            'plant_name' => $this->input->post('plant_name'),
            'plant_code' => $this->input->post('plant_code'),
            'plant_variety' => $this->input->post('plant_variety'),
            'plant_variety_code' => $this->input->post('plant_variety_code'),
            'plant_yield_units' => $this->input->post('plant_yield_units'),
            'plant_yield_quality' => json_encode($plantyieldquality), // Same JSON encode
            'notes' => $this->input->post('notes'),
            'plant_variety_type' => json_encode($plantvarietytype) // Same JSON encode

        ];

        // Debugging - uncomment to verify data before saving
        // echo '<pre>'; print_r($data); exit;

        $result = $this->Plant_model->add_data($data);

        // if ($result) {
        //     $last_id = $this->db->insert_id();
        //     $unicode = get_user_unicode($this->Plant_model->get_table(), $last_id); // Create uniq id for leads
        //     $data = array('expense_code' => $unicode);
        //     $result = $this->Plant_model->update_data($data, $last_id);
        // }

        $status = ($result) ? "success" : "error";
        $this->session->set_flashdata($status, $status);

        redirect(base_url($this->page_url));
    }

    public function update()
    {
        $id = $this->input->post('id');
        // Initialize plant variety type array
        $plantvarietytype = [];
        $plantyieldquality = [];

        // Assign array inputs
        $plantvarietytype['plant_season'] = $this->input->post('plant_season');
        $plantvarietytype['plant_season_code'] = $this->input->post('plant_season_code');
        $plantvarietytype['plant_duration'] = $this->input->post('plant_duration');
        $plantvarietytype['plant_yield_per_season'] = $this->input->post('plant_yield_per_season');
        $plantyieldquality['plant_yield_quality'] = $this->input->post('plant_yield_quality');

        // Prepare main data array
        $data = [
            'plant_name' => $this->input->post('plant_name'),
            'plant_code' => $this->input->post('plant_code'),
            'plant_variety' => $this->input->post('plant_variety'),
            'plant_variety_code' => $this->input->post('plant_variety_code'),
            'plant_yield_units' => $this->input->post('plant_yield_units'),
            'plant_yield_quality' => json_encode($plantyieldquality),
            'notes' => $this->input->post('notes'),
            'plant_variety_type' => json_encode($plantvarietytype),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $result = $this->Plant_model->update_data($data, $id);

        $status = ($result) ? "success" : "error";
        $this->session->set_flashdata($status, $status);

        redirect(base_url($this->page_url));
    }

// In Plants controller (or your Plant_maintenance controller)
    public function get_plant_details($plant_id)
    {
        $this->load->model('Plant_model');
        $plant = $this->Plant_model->get_plant_by_id($plant_id);
        
        if($plant) {
            $response = [
                'plant_variety' => $plant['plant_variety'],
                'plant_variety_code' => $plant['plant_variety_code']
            ];
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode($response));
        } else {
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(['error' => 'Plant not found']));
        }
    }
}

