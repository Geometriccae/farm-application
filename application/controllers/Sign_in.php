<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Sign_in extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->library('form_validation');
        $this->load->model('Login_model');
        $this->load->model('Employee_model');
    }


    public function index()
    {

        $this->load->view('sign-in');
        // if (!$this->check_active_session()) {
        // 	redirect(base_url('pages/dashboard'));
        // }
    }

    public function register_form()
    {
        $data['employees'] = $this->Employee_model->get_all_employees();

        return $this->load->view('register',  $data);
    }

    public function register()
    {
        $this->form_validation->set_rules('first_name', 'First Name', 'required|alpha|max_length[50]');
        $this->form_validation->set_rules('last_name', 'Last Name', 'required|alpha|max_length[50]');
        $this->form_validation->set_rules('type', 'Type', 'required|in_list[Admin,Employee]');
        $this->form_validation->set_rules('email_id', 'Email', 'required|valid_email|is_unique[users.email_id]');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[5]');
        $this->form_validation->set_rules('confirm_password', 'Confirm Password', 'required|matches[password]');

        if ($this->form_validation->run() == FALSE) {
            // Validation failed, load the registration form with errors
            $page_data['page_title'] = 'Register';
            $this->load->view('register', $page_data);
        } else {
            $type = $this->input->post('type');
            $employee_code = $this->input->post('employee_code');
            $employee_name = $this->input->post('first_name');

            if ($type === 'Employee') {
                // Validate employee_code and employee_name
                $employee_data = $this->db->get_where('employees', ['employee_code' => $employee_code])->row_array();

                if (!$employee_data || $employee_data['name'] !== $employee_name) {
                    $this->session->set_flashdata('error', 'Invalid Employee Code or Name.');
                    redirect('Sign_in/register');
                }
            } else {
                // If Admin, set employee_code to null
                $employee_code = null;
            }

            // Prepare data for insertion
            $data = array(
                'first_name' => $this->input->post('first_name'),
                'last_name' => $this->input->post('last_name'),
                'type' => $type,
                'email_id' => $this->input->post('email_id'),
                'password' => sha1($this->input->post('password')), // Encrypt the password
                'employee_code' => $employee_code,
                'account_status' => 1, // Default status as active
            );

            // Insert data into the database
            if ($this->db->insert('users', $data)) {
                $this->session->set_flashdata('success', 'Registration successful! Please log in.');
                redirect('Sign_in');
            } else {
                $this->session->set_flashdata('error', 'Registration failed. Please try again.');
                redirect('Sign_in/register');
            }
        }
    }


    public function check_login()
    {
        $username = $this->input->post('email_id');
        $password = $this->input->post('password');



        $count = $this->Login_model->check_login($username, sha1($password)); // Weak hashing (sha1)
        if ($count > 0) {
            $result = $this->Login_model->get_user_data($username, sha1($password)); // Weak hashing (sha1)
            $session_items = ['name', 'id', 'type', 'employee_code'];
            $this->session->unset_userdata($session_items);
            $user_data = array(
                'name' => $result['name'],
                'id' => $result['id'],
                'type' => $result['type'],
                'employee_code' => $result['employee_code']
            );
            $this->session->set_userdata($user_data);
            redirect(base_url('pages/dashboard'));
        } else {
            $status = "error";
            $this->session->set_flashdata($status, $status);
            redirect(base_url('sign_in'));
        }
    }
    public function logout()
    {
        $array_items = array('name', 'id', 'usertype');
        $this->session->unset_userdata($array_items);
        $status = "success";
        $this->session->set_flashdata($status, $status);
        redirect(base_url('sign_in'));
    }

    public function check_active_session()
    {
        return $this->session->has_userdata('usertype');
    }
}
