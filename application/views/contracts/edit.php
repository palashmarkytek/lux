<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Main content -->
  <section class="content">
    <div class="card card-default color-palette-bo">
      <div class="card-header">
        <div class="d-inline-block">
          <h3 class="card-title"> <i class="fa fa-pencil"></i> <?= $title ?></h3>
        </div>
        <div class="d-inline-block float-right">
          <a href="<?= base_url('admin'); ?>" class="btn btn-success"><i class="fa fa-list"></i> User List</a>
        </div>
      </div>
      <div class="card-body">
        <!-- For Messages -->
        <?php $this->load->view('includes/_messages.php') ?>

        <?php echo form_open(base_url('admin/edit/' . $id), 'class="form-horizontal"') ?>
        <div class="form-group row">
          <div class="col-md-6">
            <label for="display_id" class="control-label">User Id</label>
            <input type="text" value="<?= $update['display_id']; ?>"  class="form-control" readonly>
          </div>
          <div class="col-md-6">
            <?php if($update['admin_role_id']==='2'):?>
            <label for="leaves_no" class="control-label">No of Leaves</label>
            <input type="text" value="<?= $update['leaves_no']; ?>" name="leaves_no"
              class="form-control" id="leaves_no" placeholder="">
              <?php endif;?>
          </div>
        </div>

        <div class="form-group row">
          <div class="col-md-6">
            <label for="role" class="control-label"><?= trans('select_admin_role') ?>*</label>
            <select name="admin_role_id" class="form-control">
              <option value="">Select User Type</option>
              <?php foreach ($admin_roles as $role): ?>
                <option value="<?= $role['admin_role_id']; ?>" <?= ($role['admin_role_id'] === $update['admin_role_id']) ? 'selected' : ''; ?>>
                  <?= $role['admin_role_title']; ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-6">
            <label for="doj" class="control-label">Date of Joining*</label>
            <input type="text" value="<?= $update['doj'] ? convertFromMysqlDate($update['doj']) : date('m/d/Y'); ?>"
              name="doj" class="form-control" id="doj" placeholder="">
          </div>
        </div>
        <div class="form-group row">
          <div class="col-md-6">
            <label for="firstname" class="control-label"><?= trans('firstname') ?>*</label>
            <input type="text" value="<?= $update['firstname']; ?>" name="firstname" class="form-control" id="firstname"
              placeholder="">
          </div>
          <div class="col-md-6">
            <label for="lastname" class="control-label"><?= trans('lastname') ?>*</label>
            <input type="text" value="<?= $update['lastname']; ?>" name="lastname" class="form-control" id="lastname"
              placeholder="">
          </div>
        </div>

        <div class="form-group row">
          <div class="col-md-6">
            <label for="mobile_no" class="control-label"><?= trans('mobile_no') ?>(What's App Number)*</label>
            <input type="number" value="<?= $update['mobile_no']; ?>" name="mobile_no" class="form-control"
              id="mobile_no" placeholder="">
          </div>
          <div class="col-md-6">
            <label for="additional_mobile_no" class="control-label">Additional Mobile Number</label>
            <input type="text" value="<?= $update['additional_mobile_no']; ?>" name="additional_mobile_no"
              class="form-control" id="additional_mobile_no" placeholder="">
          </div>
        </div>

        <div class="form-group row">
          <div class="col-md-6">
            <label for="email" class="control-label"><?= trans('email') ?>*</label>
            <input type="email" value="<?= $update['email']; ?>" name="email" class="form-control" id="email"
              placeholder="">
          </div>
          <div class="col-md-6">
            <label for="address" class="control-label">Address*</label>
            <textarea name="address" class="form-control" id="address"><?= $update['address']; ?></textarea>
          </div>
        </div>

        <div class="form-group row">
          <div class="col-md-6">
            <label for="password" class="control-label"><?= trans('password') ?></label>
            <input type="password" value="<?= $update['password']; ?>" name="password" class="form-control"
              id="password" placeholder="">
          </div>
          <div class="col-md-6">
            <label for="cpassword" class="control-label">Confirm <?= trans('password') ?></label>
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
  </section>
</div>