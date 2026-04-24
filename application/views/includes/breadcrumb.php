<!-- Page Header -->
<div class="d-sm-flex d-block align-items-center justify-content-between page-header-breadcrumb">
    <h4 class="fw-medium mb-0">
        <?= $page_name ?>
    </h4>
    <div class="ms-sm-1 ms-0">
        <nav>
            <?php echo $content_breadcrumb; ?>
        </nav>
    </div>
</div>
<!-- Page Header Close -->
<?php if ($this->session->flashdata('status')) { ?>
    <div class="toast-container position-fixed top-0 start-50 translate-middle-x p-3">
        <div id="topcenter-Toast" class="toast colored-toast fade hide" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header bg-primary text-fixed-white"> <img class="bd-placeholder-img rounded me-2" src="../assets/images/brand-logos/toggle-dark.png" alt="..."> <strong
                    class="me-auto">Velvet</strong> <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button> </div>
            <div class="toast-body"> Your,toast message here. </div>
        </div>
    </div>
<?php } ?>