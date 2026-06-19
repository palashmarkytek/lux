<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.3/themes/base/jquery-ui.css">
<div class="content-wrapper">
  <!-- Main content -->
  <section class="content">

     <div class="container-fluid">
      <div class="row mb-0 align-items-center">
          <div class="col-sm-6">
            <h5 class="pt-3 pb-3 text-dark mb-0"><?=$title?></h5>
          </div>
      </div>
    </div>
    <div class="card card-default color-palette-bo">
        <!-- <div class="card-header d-flex justify-content-between">
        <div class="d-flex align-items-center">
          <h3 class="card-title">
            <?=$title?> </h3>
            <h3 class="card-title ml-3">
          <a href="<?= base_url('campaigns'); ?>" class="link-text">
          Campaign List</a>
        </h3>
        </div>
      </div> -->
      <div class="card-body">
        <div class="row">
          <div class="col-md-12">
            <div class="box">
              <!-- form start -->
              <div class="box-body">

                <!-- For Messages -->
                <?php $this->load->view('includes/_messages.php') ?>
                <?php echo form_open(base_url('campaigns/edit/' . $id), 'class="form-horizontal"') ?>              

                <div class="form-group row">
                  <div class="col-md-6">
                    <label for="name" class="control-label">Campaign Name*</label>
                    <input type="text" value="<?= $update['name']; ?>" name="name" class="form-control"
                      id="name" placeholder="">
                  </div>
                  <div class="col-md-6">
                    <label for="daily_budget" class="control-label">Daily Budget*</label>
                    <input type="number" value="<?= $update['daily_budget']; ?>" name="daily_budget" class="form-control"
                      id="daily_budget" placeholder="">
                  </div>
                </div>
                <div class="form-group row">
                <div class="col-md-6">
                    <label for="role" class="control-label">Partner Campaign*</label>
                    <p><?= $update_offer['offer']; ?></p>
                  </div>
                  <div class="col-md-6">
                    <label for="role" class="control-label">Buying Model*</label>
                    <select name="buying_model_id" class="form-control">
                      <option value="">Select Model</option>
                      <?php foreach ($buying_model as $model): ?>
                        <option value="<?= $model['id']; ?>"
                          <?= ($model['id'] == $update['buying_model_id']) ? 'selected' : ''; ?>>
                          <?= $model['name']; ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                </div>
                <div class="form-group row">
                  <div class="col-md-6">
                    <label for="min_bid" class="control-label">Bid - Min $1, else the campaign won't be active*</label>
                    <input type="number" value="<?= $update['min_bid']; ?>" name="min_bid" class="form-control"
                      id="min_bid" placeholder="">
                  </div>

                </div>

                <div class="form-group">
                  <div class="col-md-12">
                    <input type="submit" name="submit" value="<?= $title ?>" class="btn btn-primary custom-btn pull-right">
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

