<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
/*
 * DPDP Act 2023 privacy notice + consent checkbox.
 * Expects: $notice_text (string, plain text), $consent_purpose (string, plain text),
 *          $consent_error (bool, optional; set by the controller when consent was missing).
 */
?>
<style>
    .privacy-notice { font-size: 12px; line-height: 1.6; color: #444; background: #f4f6f8; border-left: 3px solid #2E8997; padding: 8px 10px; margin: 10px 0; text-align: left; }
    .privacy-notice a, .consent-check a { color: #1d5f69; text-decoration: underline; }
    .consent-check { display: block; font-size: 13px; line-height: 1.5; color: #222; margin: 8px 0 12px; cursor: pointer; text-align: left; }
    .consent-check input[type="checkbox"] { width: auto; height: auto; margin: 0 6px 0 0; vertical-align: middle; display: inline-block; }
    .consent-error { color: #b00020; font-size: 13px; margin: -6px 0 10px; text-align: left; }
</style>
<p class="privacy-notice"><?= html_escape($notice_text); ?> See our <a href="/privacy-policy.html" target="_blank">Privacy Policy</a> for how we use and protect your data and how to exercise your rights.</p>
<label class="consent-check" for="dpdp_consent">
    <input type="checkbox" id="dpdp_consent" name="dpdp_consent" value="yes" required />
    I consent to the CANCER CI Conference Secretariat collecting and using my personal data to <?= html_escape($consent_purpose); ?>, as described in the <a href="/privacy-policy.html" target="_blank">Privacy Policy</a>. I can withdraw this consent at any time.
</label>
<p class="consent-error" id="consent-error" role="alert" style="display: <?= !empty($consent_error) ? 'block' : 'none'; ?>;">Please tick the consent box to continue.</p>
<script>
    (function () {
        var box = document.getElementById('dpdp_consent');
        var form = box && box.form;
        if (!form) { return; }
        form.addEventListener('submit', function (e) {
            if (!box.checked) {
                e.preventDefault();
                document.getElementById('consent-error').style.display = 'block';
                box.focus();
            }
        });
    })();
</script>
