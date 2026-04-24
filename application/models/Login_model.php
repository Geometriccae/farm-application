<?php
class Login_model extends CI_Model
{
    private $id_name = "id";
    private $table_name = "users";
    function __construct()
    {
        // Call the Model constructor  
        parent::__construct();
    }

    //we will use the select function  
    public function check_login($email_id, $password)
    {

        $array = array('email_id' => $email_id, 'password' => $password);
        $this->db->where($array);
        $query = $this->db->get($this->table_name);
        
        return $query->num_rows();

    }

    public function get_user_data($email_id, $password)
    {

        $array = array('email_id' => $email_id, 'password' => $password);
        // print_r($array);
        $this->db->where($array);
        $query = $this->db->get($this->table_name);
        // print_r($query);
        // exit;
        return $query->row_array();
    }
}
?>