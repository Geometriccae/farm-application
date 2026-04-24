<?php
class Plant_maintenance extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Plant_model'); // Assumes you have a Plant model
        $this->load->model('PlantMaintenance_model');
       
    }


    public function index()
    {
        $data['page_type'] = 'list';
        $data['page_name'] = "Plant Maintenance";
        $data['card_title'] = "List of Plant Maintenance";

        $breadcrumb_items = [
            'Plant Maintenance' => '#',
        ];
        $this->breadcrumb->add_item($breadcrumb_items);
        $data['content_breadcrumb'] = $this->breadcrumb->generate();

        $this->load->model('Plant_model');
        $data['maintenance_tasks'] = $this->PlantMaintenance_model->get_all_maintenance();



        $this->load->view('includes/header');
        $this->load->view('includes/top-menu');
        $this->load->view('includes/side-menu');
        $this->load->view('includes/breadcrumb', $data);
        $this->load->view('plant_maintenance/view', $data);
        $this->load->view('includes/footer');
        $this->load->view('includes/script');
        $this->load->view('includes/close-body');
    }

    public function edit($id)
    {
        $this->load->model('Plant_model');
        $data['maintenance'] = $this->PlantMaintenance_model->get_maintenance_by_id($id);
        $data['plants'] = $this->Plant_model->get_all_plants();

        $data['page_type'] = 'Edit';
        $data['page_name'] = "Plant Maintenance";
        $data['card_title'] = "Edit of Plant Maintenance";

        $breadcrumb_items = [
            'Plant Maintenance' => 'Plant_Maintenance',
            'Edit' => '#'
        ];
        $this->breadcrumb->add_item($breadcrumb_items);
        $data['content_breadcrumb'] = $this->breadcrumb->generate();

        $this->load->view('includes/header');
        $this->load->view('includes/top-menu');
        $this->load->view('includes/side-menu');
        $this->load->view('includes/breadcrumb', $data);
        $this->load->view('plant_maintenance/edit', $data);
        $this->load->view('includes/footer');
        $this->load->view('includes/script');
        $this->load->view('includes/close-body');
    }

    public function update($id)
    {
        $data = array(
            'plant_id' => $this->input->post('plant_id'),
            'variety_code' => $this->input->post('variety_code'),
            'task_name' => $this->input->post('task_name'),
            'interval_days' => $this->input->post('interval_days'),
            'notes' => $this->input->post('notes'),
        );
        $this->db->where('id', $id);
        $this->db->update('plant_maintenance_master', $data);
        redirect('plant');
    }


    // public function add()
    // {
    //     $data['plants'] = $this->Plant_model->get_all_plants(); // For dropdown

    //     $data['page_type'] = 'Add';
    //     $data['page_name'] = "Plant Maintenance";
    //     $data['card_title'] = "Add of Plant Maintenance";

    //     $breadcrumb_items = [
    //         'Plant Maintenance' => 'Plant_Maintenance',
    //         'Add' => '#'
    //     ];
    //     $this->breadcrumb->add_item($breadcrumb_items);
    //     $data['content_breadcrumb'] = $this->breadcrumb->generate();

    //     $this->load->view('includes/header');
    //     $this->load->view('includes/top-menu');
    //     $this->load->view('includes/side-menu');
    //      $this->load->view('includes/breadcrumb', $data);
    //     $this->load->view('plant_maintenance/add', $data);
    //     $this->load->view('includes/footer');
    //     $this->load->view('includes/script');
    //     $this->load->view('includes/close-body');
    // }

    public function add()
{
    $data['plants'] = $this->Plant_model->get_all_plants();
    
    // If plant_id is passed in URL, get the plant details
    if ($this->input->get('plant_id')) {
        $plant_id = $this->input->get('plant_id');
        $data['selected_plant'] = $this->Plant_model->get_plant_by_id($plant_id);
    }

    $data['page_type'] = 'Add';
    $data['page_name'] = "Plant Maintenance";
    $data['card_title'] = "Add Plant Maintenance";

    $breadcrumb_items = [
        'Plant Maintenance' => 'Plant_Maintenance',
        'Add' => '#'
    ];
    $this->breadcrumb->add_item($breadcrumb_items);
    $data['content_breadcrumb'] = $this->breadcrumb->generate();

    $this->load->view('includes/header');
    $this->load->view('includes/top-menu');
    $this->load->view('includes/side-menu');
    $this->load->view('includes/breadcrumb', $data);
    $this->load->view('plant_maintenance/add', $data);
    $this->load->view('includes/footer');
    $this->load->view('includes/script');
    $this->load->view('includes/close-body');
}

    public function save()
    {
        $data = [
            'plant_id'      => $this->input->post('plant_id'),
            'variety_code'  => $this->input->post('variety_code'),
            'task_name'     => $this->input->post('task_name'),
            'interval_days' => $this->input->post('interval_days'),
            'notes'         => $this->input->post('notes')
        ];

        $inserted = $this->PlantMaintenance_model->add_task($data);

        $status = $inserted ? 'success' : 'error';
        $this->session->set_flashdata($status, ucfirst($status));
        redirect(base_url('plant'));
    }

 public function delete($id)
    {
        $result = $this->PlantMaintenance_model->delete_task($id);
        $status = ($result) ? "success" : "error";
        $this->session->set_flashdata($status, $status);
        redirect(base_url('plant'));
    }
   

public function get_tasks_by_plant()
{
    $plant_id = $this->input->post('plant_id');
    $variety_code = $this->input->post('variety_code');
    
    $tasks = $this->PlantMaintenance_model->get_tasks_by_plant($plant_id, $variety_code);

   // Debug output - remove after testing
    log_message('debug', 'Tasks found: '.print_r($tasks, true));
    
    echo json_encode([
        'status' => true,
        'tasks' => $tasks
    ]);
}


// public function update_status()
// {
//     $this->load->model('CropMaintenance_model');
    
//     $id = $this->input->post('id');
//     $status = $this->input->post('status');
    
//     $result = $this->CropMaintenance_model->update_task_status($id, $status);
    
//     if($result) {
//         echo json_encode(['success' => true]);
//     } else {
//         echo json_encode(['error' => 'Update failed']);
//     }
// }

public function update_status()
{
    $this->load->model('CropMaintenance_model');
    
    $id = $this->input->post('id');
    $status = $this->input->post('status');
    
    // Prepare data array with status and completed_date
    $data = [
        'status' => $status,
        'completed_date' => ($status == 'completed') ? date('Y-m-d H:i:s') : null
    ];
    
    $result = $this->CropMaintenance_model->update_task_status($id, $data);
    
    if($result) {
        echo json_encode([
            'success' => true,
            'completed_date' => ($status == 'completed') ? date('Y-m-d H:i:s') : null
        ]);
    } else {
        echo json_encode(['error' => 'Update failed']);
    }
}
}
