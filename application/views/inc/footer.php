            </div>
        </main>
    </div>
</div>

<?php
$flash_success = $this->session->flashdata('flash_success');
$flash_error = $this->session->flashdata('flash_error');
if (!empty($flash_success) || !empty($flash_error))
{
?>
<div class="toast-container" role="status" aria-live="polite">
    <?php
    if (!empty($flash_success))
    {
    ?>
        <div class="toast-item toast-success"><?= html_escape($flash_success); ?></div>
    <?php
    }
    if (!empty($flash_error))
    {
    ?>
        <div class="toast-item toast-error"><?= html_escape($flash_error); ?></div>
    <?php
    }
    ?>
</div>
<?php
}
?>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script src="<?= base_url('assets/js/app.js'); ?>"></script>
<?php
if (isset($page_script) && $page_script !== '')
{
    echo $page_script;
}
?>
</body>
</html>
