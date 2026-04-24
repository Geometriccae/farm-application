<?php

class Buyer extends CI_Controller
{

    private $page_url = "buyer";
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Buyer_model');
        $this->load->model('YieldRecord_model');
    }

    public function index()
    {
        $data['page_type'] = 'list';
        $data['page_name'] = "Buyer";
        $data['card_title'] = "List of Buyers";

        $breadcrumb_items = [
            'Buyer' => '#',
        ];
        $this->breadcrumb->add_item($breadcrumb_items);
        $data['content_breadcrumb'] = $this->breadcrumb->generate();

        $data['rows'] = $this->Buyer_model->get_all_buyers();

        $this->load->view('includes/header');
        $this->load->view('includes/top-menu');
        $this->load->view('includes/side-menu');
        $this->load->view('includes/breadcrumb', $data);
        $this->load->view('buyer/list-buyer', $data);
        $this->load->view('includes/footer');
        $this->load->view('includes/script');
        $this->load->view('scripts/buyer');
        $this->load->view('includes/close-body');
    }


    public function create()
    {
        $data['page_type'] = 'create';
        $data['page_name'] = "Buyer";
        $data['card_title'] = "Create New Buyer";

        $breadcrumb_items = [
            'Buyer' => 'buyer',
            'Add New' => "#",
        ];
        
        $this->breadcrumb->add_item($breadcrumb_items);
        $data['content_breadcrumb'] = $this->breadcrumb->generate();

        $data['crop_code'] = $this->YieldRecord_model->get_all_crop_codes();
         

        $this->load->view('includes/header');
        $this->load->view('includes/top-menu');
        $this->load->view('includes/side-menu');
        $this->load->view('includes/breadcrumb', $data);
        $this->load->view('buyer/add-buyer', $data);
        $this->load->view('includes/footer');
        $this->load->view('includes/script');
        $this->load->view('includes/close-body');

    }
    
    public function edit($id)
    {
        $data['page_type'] = 'edit';
        $data['page_name'] = "Buyer";
        $data['card_title'] = "Edit Buyer Details";

        $breadcrumb_items = [
            'Buyer' => 'buyer',
            'Edit Buyer' => "#",
        ];
        $this->breadcrumb->add_item($breadcrumb_items);
        $data['content_breadcrumb'] = $this->breadcrumb->generate();

        $data['row'] = $this->Buyer_model->get_buyer_by_id($id);
        $data['crop_code'] = $this->YieldRecord_model->get_all_crop_codes(); //crop_code dropdown
        
        $this->load->view('includes/header');
        $this->load->view('includes/top-menu');
        $this->load->view('includes/side-menu');
        $this->load->view('includes/breadcrumb', $data);
        $this->load->view('buyer/edit-buyer', $data);
        $this->load->view('includes/footer');
        $this->load->view('includes/script');
        $this->load->view('scripts/buyer');
        $this->load->view('includes/close-body');
    }

    public function delete($id)
    {
        $result = $this->Buyer_model->delete_data($id);
       
        
        $status = ($result) ? "success" : "error";
        $this->session->set_flashdata($status, $status);
     
        
        redirect(base_url($this->page_url));
    }

    public function add_new()
    {
        $data = [
            
            'buyer_name'  => $this->input->post('buyer_name'),
            'address'     => $this->input->post('address'),
            'gst_no'      => $this->input->post('gst_no'),
            'notes'       => $this->input->post('notes'),
            'commodities' => $this->input->post('crop_code'),
            'bill_number' => $this->input->post('bill_number'),
            'bill_date'   => $this->input->post('bill_date'),
        ];
        $result = $this->Buyer_model->add_data($data);
       
        if ($result) {
            $last_id = $this->db->insert_id();
            $unicode = get_user_unicode($this->Buyer_model->get_table(), $last_id); // Create uniq id for leads
            $data = array('buyer_code' => $unicode);
            $result = $this->Buyer_model->update_data($data, $last_id);
        }
       
        $status = ($result) ? "success" : "error";
        $this->session->set_flashdata($status, $status);
        redirect(base_url($this->page_url));
    }

    public function update()
    {
        $id = $this->input->post('id');
        

        $data = [
            
            'buyer_name'  => $this->input->post('buyer_name'),
            'address'     => $this->input->post('address'),
            'gst_no'      => $this->input->post('gst_no'),
            'notes'       => $this->input->post('notes'),
            'commodities' => $this->input->post('commodities'),
            'bill_number' => $this->input->post('bill_number'),
            'bill_date'   => $this->input->post('bill_date'),
        ];

        $result = $this->Buyer_model->update_data( $data, $id);
       
        $status = ($result) ? "success" : "error";
        $this->session->set_flashdata($status, $status);
        
        redirect(base_url($this->page_url));
    }

   
}

?>