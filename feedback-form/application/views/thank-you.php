<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>Conference Certificate</title>
        <link rel="stylesheet" href="<?= base_url(); ?>assets/css/material-design-iconic-font.min.css">
        <link rel="stylesheet" href="<?= base_url(); ?>assets/css/style.css">
        <style>
            @import url(https://fonts.googleapis.com/css?family=Roboto:500,100,300,700,400);
            * {
                margin: 0; padding: 0; font-family: roboto;
            }
            hr { margin: 10px 0px 40px 0px; border: none; border-bottom: 2px solid rgba(0, 0, 0, .3); }
            div.title { font-size: 2em; }        
            h1 span { font-weight: 300; color: #Fd4; }        
            .form-label { color: #111; font-size: 14px; font-weight: 500; }
        </style>
    </head>
    <body>
        <div class="main">
            <img src="https://miceideas.in/images/mi-logo.png" style=" background: rgba(255,255,255,0.8); width: 180px; position: fixed; bottom: 10px; right: 10px; padding: 10px; border-radius: 5px; box-shadow: 0px 0px 0px 5px rgba(255,255,255,0.2); ">
            <div class="container">
                <img src="https://cancerci.org/certificate-and-feedback/assets/images/header.png" class="img-responsive">
                <div class="feedback-form" id="feedback-form">
                    <h1>ACC & CCI 2020</h1>
                    <h3 style="margin-bottom: 0px">Conference Participation Certificate</h3><hr>
                    <h3 style="margin-bottom: 10px;"><b>Dear  <?= html_escape($acc_name).','; ?></b></h3>
                    <p style="margin-bottom: 10px;">You recently gave us some really helpful comments about (your conference feedback). We wanted to let you know that we were able to use your feedback to (develop an amazing new changes)!</p>
                    <p style="margin-bottom: 10px;">We really appreciate the time you took to help us improve (our conference service). Thanks for valueable feedback!</p>
                    <p style="margin-bottom: 10px;">Best wishes,<br><b>ACC & CCI 2020 Team</b></p>
                </div><br><br>
                <img src="https://cancerci.org/certificate-and-feedback/assets/images/footer.png" alt="Page Header" class="img-responsive" style="top: 7px; position: relative; ">
                <?php $this->load->view('partials/compliance_footer'); ?>
            </div>
        </div>
        <style>
            .mb-1{
                margin-bottom: 10px;
                display: block;
            }
        </style>
        <script src="<?= base_url() ?>assets/js/jquery.min.js" type="text/javascript"></script>
        <script src="<?= base_url() ?>assets/js/main.js" type="text/javascript"></script>
    </body>
</html>
