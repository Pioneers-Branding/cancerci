<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->model('main_model');        
    }

    public function index() {
        $this->load->view('index');
    }

    public function feedback() {
        if($_POST["submit"]){
            // DPDP Act 2023: do not process the request without explicit consent.
            if ($this->input->post('dpdp_consent') !== 'yes') {
                $this->load->view('index', array('consent_error' => TRUE));
                return;
            }
            unset($_POST['dpdp_consent']);
            unset($_POST["submit"]);
            $this->main_model->insert_data('feedback', $_POST);
            $page_data['acc_name'] = $_POST['acc_name'];
            $this->load->view('thank-you',$page_data);
        }
    }

    public function get_ajax_name() {
        // Parameterised query (fixes SQL injection) + output escaping (fixes XSS).
        // Data minimisation: at least 3 characters and max 10 suggestions, so the
        // full attendee list cannot be enumerated through this endpoint.
        $search_keyword = trim((string) $this->input->post('search_keyword'));
        if (strlen($search_keyword) < 3) {
            return;
        }
        $query = "SELECT acc_name FROM `conference_certificate` WHERE `acc_name` LIKE ? ESCAPE '!' GROUP BY acc_name LIMIT 10";
        $users = $this->db->query($query, array('%'.$this->db->escape_like_str($search_keyword).'%'))->result();

        if(!empty($users)){
            echo '<ul id="country-list">';
            foreach ($users as $key => $value) {
                $name = $value->acc_name;
                echo '<li onClick="selectCountry('.html_escape(json_encode($name)).')">'.html_escape($name).'</li>';
            }
            echo '</ul>';
        }
    }
}