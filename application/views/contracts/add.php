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
          <a href="<?= base_url('admin'); ?>" class="btn btn-success"><i class="fa fa-list"></i>
            User List</a>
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

                <?php echo form_open(base_url('admin/add'), 'class="form-horizontal"'); ?>
                <div class="form-group row">
                  <div class="col-md-6">
                    <label for="role" class="control-label"><?= trans('select_admin_role') ?>*</label>
                    <select name="admin_role_id" class="form-control">
                      <option value="">Select User Type</option>
                      <?php foreach ($admin_roles as $role): ?>
                        <option value="<?= $role['admin_role_id']; ?>"
                          <?= ($role['admin_role_id'] == $insert['admin_role_id']) ? 'selected' : ''; ?>>
                          <?= $role['admin_role_title']; ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                  <div class="col-md-6">
                    <label for="doj" class="control-label">Date of Joining*</label>
                    <input type="text" value="<?= $insert['doj'] ? convertFromMysqlDate($insert['doj']) : date('m/d/Y'); ?>" name="doj"
                      class="form-control" id="doj" placeholder="">
                  </div>
                </div>
                <div class="form-group row">
                  <div class="col-md-6">
                    <label for="firstname" class="control-label"><?= trans('firstname') ?>*</label>
                    <input type="text" value="<?= $insert['firstname']; ?>" name="firstname" class="form-control"
                      id="firstname" placeholder="">
                  </div>
                  <div class="col-md-6">
                    <label for="lastname" class="control-label"><?= trans('lastname') ?>*</label>
                    <input type="text" value="<?= $insert['lastname']; ?>" name="lastname" class="form-control"
                      id="lastname" placeholder="">
                  </div>
                </div>

                <div class="form-group row">
                  <div class="col-md-6">
                    <label for="mobile_no" class="control-label"><?= trans('mobile_no') ?>(What's App Number)*</label>
                    <input type="number" value="<?= $insert['mobile_no']; ?>" name="mobile_no" class="form-control"
                      id="mobile_no" placeholder="">
                  </div>
                  <div class="col-md-6">
                    <label for="additional_mobile_no" class="control-label">Additional Mobile Number</label>
                    <input type="text" value="<?= $insert['additional_mobile_no']; ?>" name="additional_mobile_no"
                      class="form-control" id="additional_mobile_no" placeholder="">
                  </div>
                </div>

                <div class="form-group row">
                  <div class="col-md-6">
                    <label for="email" class="control-label"><?= trans('email') ?>*</label>
                    <input type="email" value="<?= $insert['email']; ?>" name="email" class="form-control" id="email"
                      placeholder="">
                  </div>
                  <div class="col-md-6">
                    <label for="address" class="control-label">Address*</label>
                    <textarea name="address" class="form-control" id="address"><?= $insert['address']; ?></textarea>
                  </div>
                </div>

                <div class="form-group row">
                  <div class="col-md-6">
                    <label for="password" class="control-label"><?= trans('password') ?>*</label>
                    <input type="password" value="<?= $insert['password']; ?>" name="password" class="form-control"
                      id="password" placeholder="">
                  </div>
                  <div class="col-md-6">
                    <label for="cpassword" class="control-label">Confirm <?= trans('password') ?>*</label>
                    <input type="password" value="" name="cpassword" class="form-control" id="cpassword" placeholder="">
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

<script>
  $(document).ready(function () {
    $('#doj').datepicker({
      format: 'dd/mm/yyyy',
      todayHighlight: true,
      autoclose: true
    });
  });
</script>