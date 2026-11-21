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

    public function download() {
        if($_POST["submit"]){
            // DPDP Act 2023: do not process the request without explicit consent.
            if ($this->input->post('dpdp_consent') !== 'yes') {
                $this->load->view('index', array('consent_error' => TRUE));
                return;
            }
            unset($_POST['dpdp_consent']);
            unset($_POST["submit"]);

            $condition = array('register_name' => $_POST['register_name'], 'workshop_type' => $_POST['workshop_type']);
            $get_data = $this->main_model->select_data_where('workshop_certificate', $condition);
            if(!empty($get_data)){
                $register_name = ucfirst($get_data[0]->register_name);

                $defaultConfig = (new Mpdf\Config\ConfigVariables())->getDefaults();
                $fontDirs = $defaultConfig['fontDir'];

                $defaultFontConfig = (new Mpdf\Config\FontVariables())->getDefaults();
                $fontData = $defaultFontConfig['fontdata'];

                $mpdf = new \Mpdf\Mpdf([
                    'fontDir' => array_merge($fontDirs, [
                        base_url().'assets/custom/font/directory/',
                    ]),
                    'fontdata' => $fontData + [
                        'roboto' => [
                            'R' => 'Roboto-Regular.ttf',
                            'B' => 'Roboto-Bold.ttf',
                            'I' => 'Roboto-Italic.ttf',
                            'BI' => 'Roboto-BoldItalic.ttf',
                        ]
                    ],
                    'default_font' => 'frutiger'
                ]);
                $pagecontent = $mpdf->SetSourceFile('././assets/pdf/'.$_POST['workshop_type'].'.pdf');
                $tplIdx = $mpdf->ImportPage($pagecontent);
                $size = $mpdf->getTemplateSize($tplIdx);
                $mpdf->AddPage('L');
                $mpdf->useTemplate($tplIdx, null, null, 297, 210, FALSE);
                
                $mpdf->SetXY(0, 125);
                $mpdf->WriteHTML('<table width="100%"><tr><th align="center"><b style="font-size:25px; color:rgb(36,64,143);">'.$register_name.'</b></th></tr></table>');

                $mpdf->Output($register_name.'.pdf', 'D');
                redirect(base_url());
            } else{
                $this->load->view('not-found');
            }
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
        $query = "SELECT register_name FROM `workshop_certificate` WHERE `register_name` LIKE ? ESCAPE '!' GROUP BY register_name LIMIT 10";
        $users = $this->db->query($query, array('%'.$this->db->escape_like_str($search_keyword).'%'))->result();

        if(!empty($users)){
            echo '<ul id="country-list">';
            foreach ($users as $key => $value) {
                $name = $value->register_name;
                echo '<li onClick="selectCountry('.html_escape(json_encode($name)).')">'.html_escape($name).'</li>';
            }
            echo '</ul>';
        }
    }
}