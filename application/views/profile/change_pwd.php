<!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Main content -->
    <section class="content">
      <div class="card card-default color-palette-bo col-md-6">
        <div class="card-header d-flex justify-content-start">
            <div class="d-flex align-items-center">
               <h3 class="card-title">
                  <a href="<?= base_url('profile'); ?>" class="link-text">
           <?= trans('profile') ?></a> </h3>
              <h3 class="card-title active">
                <?= trans('change_password') ?> </h3>
            </div>
          </div>
            <div class="card-body formpart">   
               <!-- For Messages -->
                <?php $this->load->view('includes/_messages.php') ?>
               
                <?php echo form_open(base_url('profile/change_pwd'), 'class="form-horizontal"');  ?> 
                <div class="row align-items-center justify-content-center">
             <div class="col-md-12 formsec">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">                           
                            <div class="col-md-12">
                               <label for="cpassword" class="col-sm-13 control-label">Current Password</label>
                              <input type="cpassword" name="cpassword" class="form-control" id="cpassword" placeholder="">
                            </div>
                          </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            
                            <div class="col-md-12">
                              <label for="password" class="col-sm-13 control-label"><?= trans('new_password') ?></label>
                              <input type="password" name="password" class="form-control" id="password" placeholder="">
                            </div>
                          </div>
                    </div>
                    <div class="col-md-12">
                         <div class="form-group">
                           
                            <div class="col-md-12">
                               <label for="confirm_pwd" class="col-sm-13 control-label"><?= trans('confirm_password') ?></label>
                              <input type="password" name="confirm_pwd" class="form-control" id="confirm_pwd" placeholder="">
                            </div>
                          </div>
                    </div>
                    <div class="col-12">
                        <div class="form-group mb-0">
                            <div class="col-md-12 text-left">
                              <input type="submit" name="submit" value="<?= trans('change_password') ?>" class="btn btn-primary custom-btn">
                            </div>
                          </div>
                    </div>
                </div>
                   </div>
            </div>

    
                  
    
                 
    
                  
                <?php echo form_close( ); ?>
            </div>
          <!-- /.box-body -->
      </div>
    </section> 
  </div>
