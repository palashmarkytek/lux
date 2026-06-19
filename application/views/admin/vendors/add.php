<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.3/themes/base/jquery-ui.css">
<div class="content-wrapper">
  <!-- Main content -->
  <section class="content">
    <div class="card card-default color-palette-bo">
      <div class="card-header">
        <div class="d-inline-block">
          <h3 class="card-title"> <i class="fa fa-plus"></i>
            <?= $title ?> </h3>
        </div>
        <div class="d-inline-block float-right">
          <a href="<?= base_url('admin/vendors'); ?>" class="btn btn-success"><i class="fa fa-list"></i>
            Vendors List</a>
        </div>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-md-12">
            <div class="box">
              <!-- form start -->
              <div class="box-body">

                <!-- For Messages -->
                <?php $this->load->view('includes/_messages.php') ?>

                <?php echo form_open(base_url('admin/vendors/add'), 'class="form-horizontal"'); ?>

                <div class="form-group row">
                  <div class="col-md-12">
                    <label for="vendor_name" class="control-label">Name</label>
                    <input type="text" value="<?= $insert['vendor_name']; ?>" name="vendor_name" class="form-control"
                      id="vendor_name" placeholder="">
                  </div>
                  <div class="col-md-12">
                    <label for="address" class="control-label">Address</label>
                    <input type="text" value="<?= $insert['address']; ?>" name="address" class="form-control"
                      id="address" placeholder="">
                  </div>
                </div>

                <div class="form-group">
                  <div class="col-md-12">
                    <input type="submit" name="submit" value="<?= $title ?>" class="btn btn-primary pull-right">
                  </div>
                </div>
                <?php echo form_close(); ?>
              </div>
              <!-- /.box-body -->
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>