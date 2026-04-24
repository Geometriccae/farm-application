<?php

class Sales_record extends CI_Controller
{
    private $page_url = "sales_record";

    public function __construct()
    {
        parent::__construct();
        $this->load->model('SalesRecord_model');
        $this->load->model('Buyer_model');
        $this->load->model('Crop_model');
        $this->load->model('YieldRecord_model');
        $this->load->model('SalesItem_model');
        $this->load->model('Income_entry_model');
    }

    public function index()
    {
        $data['page_type'] = 'list';
        $data['page_name'] = "Sales Record";
        $data['card_title'] = "List of Sales Records";

        $breadcrumb_items = [
            'Sales Record' => '#',
        ];
        $this->breadcrumb->add_item($breadcrumb_items);
        $data['content_breadcrumb'] = $this->breadcrumb->generate();

        $data['rows'] = $this->SalesRecord_model->get_all_sales_record("DESC");

        $this->load->view('includes/header');
        $this->load->view('includes/top-menu');
        $this->load->view('includes/side-menu');
        $this->load->view('includes/breadcrumb', $data);
        $this->load->view('salesrecord/list-salesrecord', $data);
        $this->load->view('includes/footer');
        $this->load->view('includes/script');
        $this->load->view('salesrecord/salesrecord_script');
        $this->load->view('includes/close-body');
    }


    public function create()
    {
        $data['page_type'] = 'create';
        $data['page_name'] = "Sales Record";
        $data['card_title'] = "Create New Sales Record";

        $breadcrumb_items = [
            'Sales Record' => 'sales_record',
            'Add New' => "#",
        ];

        $this->breadcrumb->add_item($breadcrumb_items);
        $data['content_breadcrumb'] = $this->breadcrumb->generate();

        $data['crops'] = $this->YieldRecord_model->get_all_yield_records();
        $data['buyers'] = $this->Buyer_model->get_all_buyers();

        $data['distinct_crops'] =  $this->YieldRecord_model->get_distinct_crop_names();

        $this->load->view('includes/header');
        $this->load->view('includes/top-menu');
        $this->load->view('includes/side-menu');
        $this->load->view('includes/breadcrumb', $data);
        $this->load->view('salesrecord/add-salesrecord', $data);
        $this->load->view('includes/footer');
        $this->load->view('includes/script');
        $this->load->view('salesrecord/salesrecord_script');
        $this->load->view('includes/close-body');
    }


    public function edit($id)
    {
        $data['page_type'] = 'edit';
        $data['page_name'] = "Sales Record";
        $data['card_title'] = "Edit Sales Record Details";

        $breadcrumb_items = [
            'Sales Record' => 'sales_record',
            'Edit Sales' => "#",
        ];
        $this->breadcrumb->add_item($breadcrumb_items);
        $data['content_breadcrumb'] = $this->breadcrumb->generate();

        $data['row'] = $this->SalesRecord_model->get_sales_record_by_id($id);
        $data['crops'] = $this->Crop_model->get_all_crops();
        $data['buyers'] = $this->Buyer_model->get_all_buyers();

        $this->load->view('includes/header');
        $this->load->view('includes/top-menu');
        $this->load->view('includes/side-menu');
        $this->load->view('includes/breadcrumb', $data);
        $this->load->view('salesrecord/edit-salesrecord', $data);
        $this->load->view('includes/footer');
        $this->load->view('includes/script');
        $this->load->view('salesrecord/salesrecord_script');
        $this->load->view('includes/close-body');
    }

    public function delete($id)
    {
        $result = $this->SalesRecord_model->delete_data($id);

        $status = ($result) ? "success" : "error";
        $this->session->set_flashdata($status, $status);
        redirect(base_url($this->page_url));
    }

    // public function add_new()
    // {

    //     $data = [
    //         'crop_code' => $this->input->post('crop_code'),
    //         'buyer_id' => $this->input->post('buyer_id'),
    //         'plant_yield_quality' => $this->input->post('plant_yield_quality'), 
    //         'quantity' => $this->input->post('quantity'),
    //         'rate' => $this->input->post('rate'),
    //         'sub_total' => $this->input->post('sub_total'),
    //         'transport' => $this->input->post('transport'),
    //         'total_income' => $this->input->post('total_income'),
    //         'payment_status' => $this->input->post('payment_status'),
    //         'sale_date' => $this->input->post('sale_date'),
    //         'notes' => $this->input->post('notes'),
    //     ];

    //     $result = $this->SalesRecord_model->add_data($data);

    //     //sale_code generation
    //     // if ($result) {
    //     //     $last_id = $this->db->insert_id();
    //     //     $unicode = get_user_unicode($this->SalesRecord_model->get_table(), $last_id); // Create uniq id for leads
    //     //     $data = array('sales_code' => $unicode);
    //     //     $result = $this->SalesRecord_model->update_data($data, $last_id);
    //     // }

    //     //Bill number generation
    //     if ($result) {
    //         $last_id = $this->db->insert_id();
    //         $unicode = get_user_unicode($this->SalesRecord_model->get_table(), $last_id); // Create uniq id for leads
    //         $data = array('bill_number' => $unicode);
    //         $result = $this->SalesRecord_model->update_data($data, $last_id);
    //     }

    //     $status = ($result) ? "success" : "error";
    //     $this->session->set_flashdata($status, $status);
    //     redirect(base_url($this->page_url));
    // }
    public function add_new() {
        $this->db->trans_start();
        
        try {
            // Receive POST values
            $buyer_id = $this->input->post('buyer_id');
            $buyer_name = $this->Buyer_model->get_buyer_name($buyer_id);
            
            // Prepare data for insertion
            $data = [
                'buyer_id' => $buyer_id,
                'buyer_name' => $buyer_name,
                'sale_date' => $this->input->post('sale_date'),
                'transport' => $this->input->post('transport'),
                'total_income' => $this->input->post('total_income'),
                'payment_status' => $this->input->post('payment_status'),
                'notes' => $this->input->post('notes'),
            ];
    
            // Insert into sales_record table
            $result = $this->SalesRecord_model->add_data($data);
    
            if ($result) {
                $sales_id = $this->db->insert_id();
                $bill_number = get_user_unicode($this->SalesRecord_model->get_table(), $sales_id);
                $this->SalesRecord_model->update_data(['bill_number' => $bill_number], $sales_id);
    
                // Crop list in JSON
                $crop_list = json_decode($this->input->post('crops'), true);
    
                if (!empty($crop_list)) {
                    foreach ($crop_list as $crop) {
                        $quantity_to_deduct = $crop['quantity'];
                        
                        // Get records matching the exact crop details from the list
                        $records = $this->db->where([
                                'plant_name' => $crop['crop_name'],
                                'plant_variety_code' => $crop['variety_code'],
                                // 'plant_season' => $crop['season'],
                                'plant_yield_quality' => $crop['plant_yield_quality']
                            ])
                            ->where('plant_yield_value >', 0)
                            ->order_by('yield_id', 'ASC') // FIFO
                            ->get('yield_records')
                            ->result();
    
                        foreach ($records as $record) {
                            if ($quantity_to_deduct <= 0) break;
    
                            $deduct_amount = min($quantity_to_deduct, $record->plant_yield_value);
                            
                            $this->db->where('yield_id', $record->yield_id)
                                     ->update('yield_records', 
                                     ['plant_yield_value' => $record->plant_yield_value - $deduct_amount,
                                    'sold_stock' => $record->sold_stock + $deduct_amount ]);
                            
                            $quantity_to_deduct -= $deduct_amount;
                        }
    
                        // Add sales item
                        $item_data = [
                            'sales_id' => $sales_id,
                            'plant_name' => $crop['crop_name'],
                            'bill_number' => $bill_number,
                            'plant_variety_code' => $crop['variety_code'],
                          //  'season' => $crop['season'],
                            'plant_yield_quality' => $crop['plant_yield_quality'],
                            'quantity' => $crop['quantity'],
                            'rate' => $crop['rate'],
                            'sub_total' => $crop['sub_total'],
                        ];
                        $this->SalesItem_model->add_data($item_data);
    
                        // Add income record
                        $income_data = [
                            'plant_name' => $crop['crop_name'],
                            'plant_variety_code' => $crop['variety_code'],
                            'nature_of_income' => 'Sales',
                            'amount' => $crop['sub_total'],
                            'date' => $this->input->post('sale_date'),
                            'notes' => 'Income from sales of crop ' . $crop['crop_name'],
                        ];
                        $this->Income_entry_model->add_data($income_data);
                    }
                }
                
                $this->db->trans_commit();
                $this->session->set_flashdata('success', 'Sale record added successfully');
                redirect(base_url($this->page_url));
            } else {
                $this->db->trans_rollback();
                $this->session->set_flashdata('error', 'Error adding sale record');
                redirect(base_url($this->page_url));
            }
        } catch (Exception $e) {
            $this->db->trans_rollback();
            $this->session->set_flashdata('error', 'An error occurred: ' . $e->getMessage());
            redirect(base_url($this->page_url));
        }
    }


    public function update()
    {
        $id = $this->input->post('id');


        $data = [
            'crop_code' => $this->input->post('crop_code'),
            'buyer_id' => $this->input->post('buyer_id'),
            'plant_yield_quality' => $this->input->post('plant_yield_quality'),
            'quantity' => $this->input->post('quantity'),
            'rate' => $this->input->post('rate'),
            'sub_total' => $this->input->post('sub_total'),
            'transport' => $this->input->post('transport'),
            'total_income' => $this->input->post('total_income'),
            'payment_status' => $this->input->post('payment_status'),
            'sale_date' => $this->input->post('sale_date'),
            'notes' => $this->input->post('notes'),
        ];

        $result = $this->SalesRecord_model->update_data($data, $id);

        $status = ($result) ? "success" : "error";
        $this->session->set_flashdata($status, $status);
        redirect(base_url($this->page_url));
    }


    public function getAllSalesItemsRecord($sales_id)
    {

        $sales_items = $this->SalesItem_model->get_sales_item_by_salesid($sales_id);

        if (!empty($sales_items)) {
            echo json_encode(['status' => 'success', 'sales_items' => $sales_items]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'No sales items found.']);
        }
    }


    private function deduct_yield_quantity($crop_id, $quantity)
    {
        $remaining_quantity = $quantity;

        // Fetch all yield records for the crop, ordered by oldest first
        $yield_records = $this->YieldRecord_model->get_yield_by_crop_id($crop_id);

        foreach ($yield_records as $record) {
            if ($remaining_quantity <= 0) {
                break; // Stop once the required quantity is deducted
            }

            $current_yield = $record['plant_yield_value'];
            $deduct_id = $record['yield_id'];

            if ($current_yield >= $remaining_quantity) {
                // Deduct remaining quantity and update
                $new_yield = $current_yield - $remaining_quantity;
                $this->YieldRecord_model->update_data(['plant_yield_value' => $new_yield], $deduct_id);
                $remaining_quantity = 0;
            } else {
                // Deduct all from this record and move to the next
                $this->YieldRecord_model->update_data(['plant_yield_value' => 0], $deduct_id);
                $remaining_quantity -= $current_yield;
            }
        }
    }


    //ajex call to get plant details
    public function get_crops_details_ajax()
    {
        $crop_id = $this->input->post('crop_id');
        $crop = $this->db->get_where('yield_records', ['yield_id' => $crop_id])->row();
        $yield_id = $crop->yield_id;

        if (!empty($yield_id)) {
            $this->load->model('Crop_model');
            $crop_data = $this->YieldRecord_model->get_crop_details($yield_id);

            if ($crop_data) {
                echo json_encode([
                    'status' => true,
                    'plant_yield_quality' => $crop_data['plant_yield_quality'],
                    'plant_yield_value' => $crop_data['plant_yield_value']

                ]);
            } else {
                echo json_encode(['status' => false]);
            }
        } else {
            echo json_encode(['status' => false]);
        }
    }

   
    public function get_varieties()
    {
        $crop = $this->input->post('crop_name');
        $result = $this->db->select('DISTINCT(plant_variety_code)')
            ->from('yield_records')
            ->where('plant_name', $crop)
            ->where('plant_yield_value >', 0)
            ->get()
            ->result();

        echo "<option value=''>Select</option>";
        foreach ($result as $row) {
            echo "<option value='{$row->plant_variety_code}'>{$row->plant_variety_code}</option>";
        }
    }


    // public function get_seasons()
    // {
    //     $crop = $this->input->post('crop_name');
    //     $variety = $this->input->post('variety_code');
    //     $result = $this->db->select('DISTINCT(plant_season)')
    //         ->from('yield_records')
    //         ->where('plant_name', $crop)
    //         ->where('plant_variety_code', $variety)
    //         ->where('plant_yield_value >', 0)
    //         ->get()
    //         ->result();

    //     echo "<option value=''>Select</option>";
    //     foreach ($result as $row) {
    //         echo "<option value='{$row->plant_season}'>{$row->plant_season}</option>";
    //     }
    // }

    

    public function get_qualities()
    {
        $crop = $this->input->post('crop_name');
        $variety = $this->input->post('variety_code');
       // $season = $this->input->post('season');

        $result = $this->db->select('DISTINCT(plant_yield_quality)')
            ->from('yield_records')
            ->where('plant_name', $crop)
            ->where('plant_variety_code', $variety)
         //   ->where('plant_season', $season)
            ->where('plant_yield_value >', 0)
            ->get()
            ->result();

        echo "<option value=''>Select</option>";
        foreach ($result as $row) {
            echo "<option value='{$row->plant_yield_quality}'>{$row->plant_yield_quality}</option>";
        }
    }

    public function get_available_yield()
    {
        $data = $this->input->post();
        $total = $this->db->select_sum('plant_yield_value')
            ->where('plant_name', $data['crop_name'])
            ->where('plant_variety_code', $data['variety_code'])
           // ->where('plant_season', $data['season'])
            ->where('plant_yield_quality', $data['quality'])
            ->get('yield_records')->row()->plant_yield_value;
        echo $total ?: 0;
    }


    public function deduct_from_yield_fifo($crop_name, $variety_code, $season, $quality, $quantity_to_deduct)
    {
        // Get available yields (FIFO - oldest first)
        $this->db->where('crop_name', $crop_name);
        $this->db->where('variety_code', $variety_code);
        $this->db->where('season', $season);
        $this->db->where('plant_yield_quality', $quality);
        $this->db->where('plant_yield_value >', 0);
        $this->db->order_by('yield_id', 'ASC');
        $yield_records = $this->db->get('plant_yield')->result();

        if (empty($yield_records)) {
            throw new Exception("No available yield found for $crop_name ($variety_code, $season, $quality)");
        }

        foreach ($yield_records as $record) {
            if ($quantity_to_deduct <= 0) break;

            $deduct_amount = min($quantity_to_deduct, $record->plant_yield_value);

            $this->db->where('yield_id', $record->yield_id);
            $this->db->update('plant_yield', [
                'plant_yield_value' => $record->plant_yield_value - $deduct_amount
            ]);

            $quantity_to_deduct -= $deduct_amount;
        }

        if ($quantity_to_deduct > 0) {
            throw new Exception("Insufficient yield available for $crop_name ($variety_code, $season, $quality)");
        }

        return true;
    }
}
