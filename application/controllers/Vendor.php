<?php

class Vendor extends CI_Controller
{

    private $page_url = "vendor";
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Vendor_model');
    }

    public function index()
    {
        $data['page_type'] = 'list';
        $data['page_name'] = "vendor";
        $data['card_title'] = "List of Vendors";

        $breadcrumb_items = [
            'Vendor' => '#',
        ];
        $this->breadcrumb->add_item($breadcrumb_items);
        $data['content_breadcrumb'] = $this->breadcrumb->generate();

        $data['rows'] = $this->Vendor_model->get_all_vendors();

        $this->load->view('includes/header');
        $this->load->view('includes/top-menu');
        $this->load->view('includes/side-menu');
        $this->load->view('includes/breadcrumb', $data);
        $this->load->view('vendor/list-vendor', $data);
        $this->load->view('includes/footer');
        $this->load->view('includes/script');
        $this->load->view('scripts/vendor');
        $this->load->view('includes/close-body');
    }

    public function create()
    {
        $data['page_type'] = 'create';
        $data['page_name'] = "Vendor";
        $data['card_title'] = "Create New Vendor";

        $breadcrumb_items = [
            'Vendor' => 'vendor/index',
            'Add New' => "#",
        ];
        $this->breadcrumb->add_item($breadcrumb_items);
        $data['content_breadcrumb'] = $this->breadcrumb->generate();

        $this->load->view('includes/header');
        $this->load->view('includes/top-menu');
        $this->load->view('includes/side-menu');
        $this->load->view('includes/breadcrumb', $data);
        $this->load->view('vendor/add-vendor', $data);
        $this->load->view('includes/footer');
        $this->load->view('includes/script');
        $this->load->view('includes/close-body');
    }

    

    public function edit($id)
    {
        $data['page_type'] = 'edit';
        $data['page_name'] = "Vendor";
        $data['card_title'] = "Edit Vendor Details";

        $breadcrumb_items = [
            'Vendor' => 'vendor/index',
            'Edit Vendor' => "#",
        ];
        $this->breadcrumb->add_item($breadcrumb_items);
        $data['content_breadcrumb'] = $this->breadcrumb->generate();

        $data['row'] = $this->Vendor_model->get_vendor_by_id($id);

        $this->load->view('includes/header');
        $this->load->view('includes/top-menu');
        $this->load->view('includes/side-menu');
        $this->load->view('includes/breadcrumb', $data);
        $this->load->view('vendor/edit-vendor', $data);
        $this->load->view('includes/footer');
        $this->load->view('includes/script');
        $this->load->view('scripts/vendor');
        $this->load->view('includes/close-body');
    }

    public function delete($id)
    {
        $result = $this->Vendor_model->delete_data($id);
        $status = ($result) ? "success" : "error";
        $this->session->set_flashdata($status, $status);
        
        redirect(base_url($this->page_url));
    }

    public function add_new()
    {
        $data = [
            'vendor_name'             => $this->input->post('vendor_name'),
            'services'                => $this->input->post('services'),
            'rate'                    => $this->input->post('rate'),
            'account_details'         => $this->input->post('account_details'),
            'approved_pending_amount' => $this->input->post('approved_pending_amount'),
        ];

        $result = $this->Vendor_model->add_data($data);

        if ($result) {
            $last_id = $this->db->insert_id();
            $unicode = get_user_unicode($this->Vendor_model->get_table(), $last_id); // Create uniq id for leads
            $data = array('vendor_code' => $unicode);
            $result = $this->Vendor_model->update_data($data, $last_id);
        }
        
        $status = ($result) ? "success" : "error";
        $this->session->set_flashdata($status, $status);
        redirect(base_url($this->page_url));
        
    }

    public function update()
    {
        $id = $this->input->post('id');

        $data = [
            'vendor_name'             => $this->input->post('vendor_name'),
            'services'                => $this->input->post('services'),
            'rate'                    => $this->input->post('rate'),
            'account_details'         => $this->input->post('account_details'),
            'approved_pending_amount' => $this->input->post('approved_pending_amount'),
        ];

        $result = $this->Vendor_model->update_data( $data, $id);
        $status = ($result) ? "success" : "error";
        $this->session->set_flashdata($status, $status);
        redirect(base_url($this->page_url));
    }
}

?>