<div class="content-wrapper">
  <!-- Main content -->
  <section class="content">

     <div class="container-fluid">
      <div class="row mb-0 align-items-center">
          <div class="col-sm-6">
            <h5 class="pt-3 pb-3 text-dark mb-0"><?= $title ?> (Partner: <?= $insert_temp['buyer_name'] ?>)</h5>
          </div>
      </div>
    </div>
    <div class="card card-default color-palette-bo col-md-5">
      <!--<div class="card-header">
        <div class="d-inline-block">
          <h3 class="card-title">
            <i class="fa fa-plus"></i> <?= $title ?> (Partner: <?= $insert_temp['buyer_name'] ?>)
          </h3>
        </div>
        <div class="d-inline-block float-right">
          <a href="<?= base_url('offers'); ?>" class="btn btn-success">
            <i class="fa fa-list"></i> Offer List
          </a>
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
                <?php echo form_open(base_url('offers/edit/' . $id . '/' . $buyer_id), 'class="form-horizontal"'); ?>

                <div class="form-group">
                  <div class="col-md-12">
                    <label for="name" class="control-label">Name of Offer*</label>
                    <input type="text" value="<?= $update['name']; ?>" name="name" class="form-control" id="name" placeholder="">
                  </div>
                  </div>
                  <div class="form-group">
                  <div class="col-md-12">
                    <label for="weekly_traffic_estimate" class="control-label">Weekly Traffic Estimate in Click</label>
                    <input type="number" value="<?= $update['weekly_traffic_estimate']; ?>" name="weekly_traffic_estimate" class="form-control" id="weekly_traffic_estimate" placeholder="">
                  </div>
                </div>
               
                <div class="form-group">
                  <div class="col-md-12">
                    <label for="password" class="control-label">Assign Tactic*</label>
                    <div class="dropdown">
                      <input type="text" id="tactic_id_value" class="dropbtn form-control" placeholder="Select Tactic" readonly="true">
                      <div class="dropdown-content" id="tactic_id">
                        <?php foreach ($tactics as $tactic): ?>
                          <label>
                            <input <?= $insert_temp['tactic_id'] ? (in_array($tactic['id'], $insert_temp['tactic_id']) ? "checked" : "") : "" ?> 
                                   name="tactic_id[]" type="checkbox" value="<?= $tactic['id'] ?>" ref="<?= $tactic['name'] ?>">
                            <?= $tactic['name'] ?>
                          </label>
                        <?php endforeach; ?>
                      </div>
                    </div>
                  </div> 
                  
                  <div class="col-md-12">
                    <label for="is_review" class="control-label">Should Compliance Review every submitted ad before they are served on your site?*</label>
                    <div class="form-check">
                      <input type="radio" class="form-check-input" name="is_review" id="Yes" value="0" <?= isset($update['is_review']) && $update['is_review'] == 0 ? 'checked' : ''; ?>>
                      <label class="form-check-label" for="Yes">Yes</label>
                    </div>
                    <div class="form-check">
                      <input type="radio" class="form-check-input" name="is_review" id="No" value="1" <?= isset($update['is_review']) && $update['is_review'] == 1 ? 'checked' : ''; ?>>
                      <label class="form-check-label" for="No">No</label>
                    </div>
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

<!-- CSS Styles -->
<style>
  .dropdown {
    position: relative;
    display: inline-block;
    width: 100%;
  }
  .dropdown-content {
    display: none;
    position: absolute;
    background-color: #f9f9f9;
    min-width: 160px;
    box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
    padding: 12px 16px;
    z-index: 1;
  }
  .dropdown-content label {
    display: block;
    padding: 5px;
  }
  .dropdown-content input[type="checkbox"] {
    margin-right: 10px;
  }
  .dropdown:hover .dropdown-content {
    display: block;
  }
  .ck-editor__editable {
    height: 300px; /* Adjust as needed */
  }
</style>

<!-- JavaScript for updating the Tactic dropdown field dynamically -->
<script>
  document.addEventListener('DOMContentLoaded', function () {
    // Helper function to update the display value of the tactic dropdown
    function updateDropdown(dropdownSelector, inputSelector, defaultText) {
      const dropdownContent = document.querySelector(dropdownSelector);
      const dropbtn = document.querySelector(inputSelector);
      
      function updateValue() {
         // Dynamically get all checkboxes (to include newly added ones if any)
         const checkboxes = dropdownContent.querySelectorAll('input[type="checkbox"]');
         let selectedOptions = [];
         checkboxes.forEach(checkbox => {
             if (checkbox.checked) {
                 selectedOptions.push(checkbox.getAttribute('ref'));
             }
         });
         dropbtn.value = selectedOptions.length ? selectedOptions.join(', ') : defaultText;
      }
      
      // Initial update
      updateValue();
      // Update whenever any checkbox inside the dropdown changes
      dropdownContent.addEventListener('change', updateValue);
    }
    
    // Initialize the tactic dropdown update
    updateDropdown('#tactic_id', '#tactic_id_value', 'Select Tactic');
  });
</script>
