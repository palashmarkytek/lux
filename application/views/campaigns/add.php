<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.3/themes/base/jquery-ui.css">

<div class="content-wrapper">
  <!-- Main content -->
  <section class="content">
    <!-- main content -->

     <div class="container-fluid">
      <div class="row mb-0 align-items-center">
          <div class="col-sm-6">
            <h5 class="pt-3 pb-3 text-dark mb-0"><?= $title ?></h5>
          </div>
      </div>
    </div>
    <div class="main-content">
      <!-- <div class="card">
        <div class="card-header">
          <div class="d-flex align-items-center">
            <h3 class="card-title"><?= $title ?></h3>
            <h3 class="card-title ml-3">
              <a href="<?= base_url('campaigns'); ?>" class="link-text">Campaign List</a>
            </h3>
          </div>
        </div>
      </div> -->

      <div class="row justify-content-start mb-5 pl-2">
        <div class="card card-default color-palette-bo col-md-6">
          <div class="card-body formpart">
            <div class="row">
              <div class="col-md-12">
                <div class="box">
                  <!-- form start -->
                  <div class="box-body formpart">
                    <!-- For Messages -->
                    <?php $this->load->view('includes/_messages.php') ?>

                    <?php echo form_open(base_url('campaigns/add'), 'class="form-horizontal"'); ?>
                  <div class="row align-items-center justify-content-start">
             <div class="col-md-12 formsec">
            <div class="row">
                      <div class="col-md-12">
                        <div class="form-group">
                          <label for="name" class="control-label">Campaign Name*</label>
                          <input type="text" value="<?= $insert['name']; ?>" name="name" class="form-control" id="name" placeholder="">
                        </div>
                      </div>
                      <div class="col-md-12">
                        <div class="form-group">
                          <label for="daily_budget" class="control-label">Daily Budget*</label>
                          <input type="number" value="<?= $insert['daily_budget']; ?>" name="daily_budget" class="form-control" id="daily_budget" placeholder="">
                        </div>
                      </div>
                      <div class="col-md-12">
                        <div class="form-group">
                          <label for="role" class="control-label">Partner Campaign*</label>
                          <select name="offer_id" class="form-control">
                            <option value="">Select Offer</option>
                            <?php foreach ($offers as $offer): ?>
                              <option value="<?= $offer['offer_id']; ?>"
                                <?= ($offer['offer_id'] == $insert_offer['offer_id']) ? 'selected' : ''; ?>>
                                <?= $offer['offer_name']; ?>(<?= $offer['seller_name']; ?>)
                              </option>
                            <?php endforeach; ?>
                          </select>
                        </div>
                      </div>
                      <div class="col-md-12">
                        <div class="form-group">
                          <label for="role" class="control-label">Buying Model*</label>
                          <select name="buying_model_id" class="form-control">
                            <option value="">Select Model</option>
                            <?php foreach ($buying_model as $model): ?>
                              <option value="<?= $model['id']; ?>"
                                <?= ($model['id'] == $insert['buying_model_id']) ? 'selected' : ''; ?>>
                                <?= $model['name']; ?>
                              </option>
                            <?php endforeach; ?>
                          </select>
                        </div>
                      </div>
                      <div class="col-md-12">
                        <div class="form-group">
                          <label for="min_bid" class="control-label">
                            Bid - Min $1, else the campaign won't be active*
                          </label>
                          <input type="number" value="<?= $insert['min_bid']; ?>" name="min_bid" class="form-control" id="min_bid" placeholder="">
                        </div>
                      </div>
                      <div class="col-md-12">
                        <div class="form-group">
                          <input type="submit" name="submit" value="<?= $title ?>" class="btn btn-primary custom-btn next">
                        </div>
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
          </div>
        </div>
      </div>
      <!-- /main content -->
    </section>
  </div>

<!-- Include jQuery (if not already included) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
  $(document).ready(function() {
    $('select[name="buying_model_id"]').on('change', function() {
      var selectedValue = $(this).val();
      var label = $('label[for="min_bid"]');
      if (selectedValue == '1') {
        label.text("Bid - Min $1, else the campaign won't be active*");
      } else if (selectedValue == '2') {
        label.text("Cost per Lead*");
      } else {
        // Optional: Reset or handle other values if needed.
        label.text("Bid - Min $1, else the campaign won't be active*");
      }
    });
  });
</script>
