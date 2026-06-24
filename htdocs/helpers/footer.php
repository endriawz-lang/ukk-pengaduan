<?php
/**
 * Shared footer partial.
 * Usage: include this file wherever the standard page footer is needed.
 *
 * Optional variable $footer_copyright can be set before including to customize
 * the copyright text. Defaults to "Copyright &copy; Apsara 2026".
 */
$footer_copyright = $footer_copyright ?? 'Copyright &copy; Apsara 2026';
?>
<footer class="py-3 bg-light mt-auto">
    <div class="container-fluid px-4">
        <div class="d-flex align-items-center justify-content-between small">
            <div class="text-muted"><?= $footer_copyright ?></div>
            <div>
                <a href="#">Privacy Policy</a>
                &middot;
                <a href="#">Terms &amp; Conditions</a>
            </div>
        </div>
    </div>
</footer>
