<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

    <!--print error messages-->
    <?php if($this->session->flashdata('errors')): ?>
      <div class="alert alert-danger">
         <?= $this->session->flashdata('errors')?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">x</button>
       
      </div>
    <?php endif; ?>

    <!--print custom error message-->
    <?php if ($this->session->flashdata('error')): ?>
        <div class="m-b-15">
            <div class="alert alert-danger">
                <?php echo $this->session->flashdata('error'); ?>
                <button aria-hidden="true" data-dismiss="alert" class="close" type="button">x</button>
                    
            </div>
        </div>
    <?php endif; ?>

    <!--print custom success message-->
    <?php if ($this->session->flashdata('success')): ?>
        <div class="m-b-15">
            <div class="alert alert-success">
                <?php echo $this->session->flashdata('success'); ?>
                <button aria-hidden="true" data-dismiss="alert" class="close" type="button">x</button>
                    
            </div>
        </div>
    <?php endif; ?>