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
            $condition = array('acc_name' => $_POST['acc_name'], 'certificate_type' => 'Faculty');
            $get_data = $this->main_model->select_data_where('conference_certificate', $condition);
            if(!empty($get_data)){
                $register_name = ucfirst($get_data[0]->acc_name);
                
                $pdf_name = 'faculty-certificate';
                $defaultConfig = (new Mpdf\Config\ConfigVariables())->getDefaults();
                $fontDirs = $defaultConfig['fontDir'];

                $defaultFontConfig = (new Mpdf\Config\FontVariables())->getDefaults();
                $fontData = $defaultFontConfig['fontdata'];

                $mpdf = new \Mpdf\Mpdf([
                    'fontDir' => array_merge($fontDirs, [
                        base_url().'assets/custom/font/directory/',
                    ]),
                    'fontdata' => $fontData + [
                        'ShelleyAllegro' => [
                            'R' => 'ShelleyAllegro BT.ttf',
                            'useOTL' => 0xFF,
                        ]
                    ],
                    'default_font' => 'frutiger'
                ]);
                $pagecontent = $mpdf->SetSourceFile('././assets/pdf/'.$pdf_name.'.pdf');
                $tplIdx = $mpdf->ImportPage($pagecontent);
                $size = $mpdf->getTemplateSize($tplIdx);
                $mpdf->AddPage('L');
                $mpdf->useTemplate($tplIdx, null, null, 297, 210, FALSE);
                
                $mpdf->SetXY(0, 112);
                $mpdf->WriteHTML('<table width="100%"><tr><th align="center"><p style="font-size:35px; color:rgb(36,64,143);">'.$register_name.'</p></th></tr></table>');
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