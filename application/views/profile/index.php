<!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Main content -->
    <section class="content">
      <div class="card card-default color-palette-bo col-md-6">
          <div class="card-header d-flex justify-content-start">
        <div class="d-flex align-items-center">
          <h3 class="card-title active">
            <?= trans('profile') ?> </h3>
            <h3 class="card-title ml-0">
          <a href="<?= base_url('profile/change_pwd'); ?>" class="link-text">
          <?= trans('change_password') ?></a>
        </h3>
        </div>
      </div>
          
        <div class="card-body formpart">   
           <!-- For Messages -->
            <?php $this->load->view('includes/_messages.php') ?>

            <?php echo form_open(base_url('profile'), 'class="form-horizontal"' )?> 
             <div class="row align-items-center justify-content-start">
             <div class="col-md-12 formsec">
            <div class="row">
                <div class="col-md-12">
                     <div class="form-group">
                        <label for="firstname" class="col-sm-12 control-label"><?= trans('firstname') ?></label>
                        <div class="col-md-12">
                          <input type="text" name="firstname" value="<?= $admin['firstname']; ?>" class="form-control" id="firstname" placeholder="">
                        </div>
                      </div>
                </div>
                <div class="col-md-12">
                    <div class="form-group">
                        <label for="lastname" class="col-sm-12 control-label"><?= trans('lastname') ?></label>
                        <div class="col-md-12">
                          <input type="text" name="lastname" value="<?= $admin['lastname']; ?>" class="form-control" id="lastname" placeholder="">
                        </div>
                      </div>
                </div>
                <div class="col-md-12">
                    <div class="form-group">
                        <label for="email" class="col-sm-12 control-label"><?= trans('email') ?></label>
                        <div class="col-md-12">
                          <input type="email" readonly name="email" value="<?= $admin['email']; ?>" class="form-control" id="email" placeholder="">
                        </div>
                    </div>
                </div>
                <div class="col-md-12">
                      <div class="form-group">
                        <label for="phone" class="col-sm-12 control-label">Phone</label>
        
                        <div class="col-md-12">
                          <input type="number" name="phone" value="<?= $admin['phone']; ?>" class="form-control" id="phone" placeholder="">
                        </div>
                      </div>
                </div>
                <div class="col-md-12">
                    <div class="form-group mb-0">
                        <div class="col-md-12 text-left">
                          <input type="submit" name="submit" value="<?= trans('update_profile') ?>" class="btn btn-primary custom-btn">
                        </div>
                      </div>
                </div>
            </div>
             </div>
            </div>

              

              
              
            <?php echo form_close(); ?>
        </div>
        <!-- /.box-body -->
      </div>
    </section>
  </div> 