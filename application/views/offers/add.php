<div class="content-wrapper">
  <!-- Main content -->
  <section class="content">

     <div class="container-fluid">
        <div class="row mb-0 align-items-center">
            <div class="col-sm-6">
              <h5 class="pt-3 pb-3 text-dark mb-0"><?= $title ?></h5>
            </div>
        </div>
      </div>
    <div class="card card-default color-palette-bo col-md-5">
      <!-- <div class="card-header">
        <div class="d-inline-block">
          <h3 class="card-title">
            <i class="fa fa-plus"></i> <?= $title ?>
          </h3>
        </div>
        <div class="d-inline-block float-right">
          <a href="<?= base_url('offers'); ?>" class="btn btn-success">
            <i class="fa fa-list"></i> Offer List
          </a>
        </div>
      </div>-->

      <div class="card-body">
        <div class="row">
          <div class="col-md-12">
            <div class="box">
              <div class="box-body">
                <!-- For Messages -->
                <?php $this->load->view('includes/_messages.php') ?>
                <?php echo form_open(base_url('offers/add'), 'class="form-horizontal"'); ?>

                <div class="form-group row">
                  <div class="col-md-12">
                    <label for="name" class="control-label">Name of Offer*</label>
                    <input type="text" value="<?= $insert['name']; ?>" name="name" class="form-control"
                      id="name" placeholder="">
                  </div>
                  <div class="col-md-12">
                    <label for="weekly_traffic_estimate" class="control-label">
                      Weekly Traffic Estimate in Click
                    </label>
                    <input type="number" value="<?= $insert['weekly_traffic_estimate']; ?>"
                      name="weekly_traffic_estimate" class="form-control"
                      id="weekly_traffic_estimate" placeholder="">
                  </div>
                </div>

                <div class="form-group row">
                  <div class="col-md-12">
                    <!-- Invite Partners Label + "Add Partners" Button -->
                    <div class="d-flex justify-content-between align-items-center mb-1">
                      <label for="password" class="control-label mb-0">Invite Partners*</label>
                      <!-- Button to open the modal -->
                      
                    </div>

                    <!-- Existing dropdown for selecting partners -->
                    <div class="dropdown">
                      <input type="text" id="buyer_id_value" class="dropbtn form-control"
                             placeholder="Select Partners" readonly="true">
                      <div class="dropdown-content" id="buyer_id">
                        <?php foreach ($admin_buyers as $admin_buyer): ?>
                          <label>
                            <input <?= $insert_temp['buyer_id'] ? in_array($admin_buyer['admin_id'], $insert_temp['buyer_id']) ? "checked" : "" : "" ?>
                              name="buyer_id[]" type="checkbox"
                              value="<?= $admin_buyer['admin_id'] ?>"
                              ref="<?= $admin_buyer['firstname'] . ' ' . $admin_buyer['lastname'] ?>">
                            <?= $admin_buyer['firstname'] . ' ' . $admin_buyer['lastname'] ?>
                          </label>
                        <?php endforeach; ?>
                      </div>
                    </div>
                    <div class="text-right">
                    <a href="javascript:void(0)" class="link-opacity-50-hover" data-toggle="modal" data-target="#addPartnersModal">
                        <i class="fa fa-plus"></i> Add Partners
                      </a>
                    </div>
                  </div>

                  <div class="col-md-12">
                    <label for="password" class="control-label">Assign Tactic*</label>
                    <div class="dropdown">
                      <input type="text" id="tactic_id_value" class="dropbtn form-control"
                             placeholder="Select Tactic" readonly="true">
                      <div class="dropdown-content" id="tactic_id">
                        <?php foreach ($tactics as $tactic): ?>
                          <label>
                            <input <?= $insert_temp['tactic_id'] ? in_array($tactic['id'], $insert_temp['tactic_id']) ? "checked" : "" : "" ?>
                              name="tactic_id[]" type="checkbox"
                              value="<?= $tactic['id'] ?>"
                              ref="<?= $tactic['name'] ?>">
                            <?= $tactic['name'] ?>
                          </label>
                        <?php endforeach; ?>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="form-group row">
                  <div class="col-md-12">
                    <label for="is_review" class="control-label">
                      Should Compliance Review every submitted ad before they are served on your site?*
                    </label>
                    <div class="form-check">
                      <input type="radio"
                        <?= $insert['is_review'] == 0 ? 'checked' : ''; ?>
                        class="form-check-input" name="is_review" id="Yes" value="0">
                      <label class="form-check-label" for="Yes">Yes</label>
                    </div>
                    <div class="form-check">
                      <input type="radio"
                        <?= $insert['is_review'] == 1 ? 'checked' : ''; ?>
                        class="form-check-input" name="is_review" value="1" id="No">
                      <label class="form-check-label" for="No">No</label>
                    </div>
                  </div>
                </div>

                <div class="form-group">
                  <div class="col-md-12 text-left">
                    <input type="submit" name="submit" value="<?= $title ?>" class="btn btn-primary pull-right">
                  </div>
                </div>
                <?php echo form_close(); ?>
              </div><!-- /.box-body -->
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<!-- MODAL FOR ADDING PARTNERS -->
<div class="modal fade" id="addPartnersModal" tabindex="-1" role="dialog" aria-labelledby="addPartnersModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
  <form id="addPartnerForm">
    <div class="modal-content">
      <!-- Modal header -->
      <div class="modal-header">
        <h5 class="modal-title" id="addPartnersModalLabel">Add New Partner</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <!-- Modal body with partner form -->
      <div class="modal-body">
        <!-- Message container for error/success messages -->
        <div id="partner_msg"></div>
          <div class="form-group">
            <label for="firstname">First Name</label>
            <input type="text" class="form-control" id="firstname" name="firstname">
          </div>
          <div class="form-group">
            <label for="lastname">Last Name</label>
            <input type="text" class="form-control" id="lastname" name="lastname">
          </div>
          <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" class="form-control" id="email" name="email">
          </div>
          <div class="form-group">
            <label for="phone">Phone</label>
            <input type="text" class="form-control" id="phone" name="phone">
          </div>
          <!-- CSRF Token -->
          <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" 
                 value="<?= $this->security->get_csrf_hash(); ?>">
      </div>
      <!-- Modal footer -->
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Close</button>
          <!-- The submit button inside the modal -->
          <button type="submit" class="btn btn-primary">Save Partner</button>
      </div>
    </div>
    </form>
  </div>
</div>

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

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/additional-methods.min.js"></script>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    // Updated helper to update dropdown display:
    // It queries checkboxes dynamically on each change event.
    function updateDropdown(dropdownSelector, inputSelector, defaultText) {
      const dropdownContent = document.querySelector(dropdownSelector);
      const dropbtn = document.querySelector(inputSelector);
      
      function updateValue() {
         // Re-query checkboxes to include newly appended ones
         const checkboxes = dropdownContent.querySelectorAll('input[type="checkbox"]');
         const selectedOptions = [];
         checkboxes.forEach(checkbox => {
             if (checkbox.checked) {
                 selectedOptions.push(checkbox.getAttribute('ref'));
             }
         });
         dropbtn.value = selectedOptions.length ? selectedOptions.join(', ') : defaultText;
      }
      
      // Initial update
      updateValue();
      // Use event delegation: listen for any change event on the container
      dropdownContent.addEventListener('change', updateValue);
    }

    // Initialize dropdowns (both will now update dynamically)
    updateDropdown('#buyer_id', '#buyer_id_value', 'Select Associate');
    updateDropdown('#tactic_id', '#tactic_id_value', 'Select Tactic');

    // Initialize jQuery Validation for the Add Partner form with remote email validation
    $("#addPartnerForm").validate({
      // Prevent inline error placement; use a single container instead.
      errorPlacement: function(error, element) { },
      showErrors: function(errorMap, errorList) {
         if (errorList.length) {
             var errorHtml = '<div class="alert alert-danger">';
             $.each(errorList, function(index, error) {
                 errorHtml += error.message + "<br>";
             });
             errorHtml += "</div>";
             $("#partner_msg").html(errorHtml);
         } else {
             $("#partner_msg").empty();
         }
      },
      rules: {
        firstname: "required",
        lastname: "required",
        email: {
          required: true,
          email: true,
          remote: {
            url: '<?= base_url("offers/check_duplicate_email") ?>',
            type: "post",
            data: {
              email: function() {
                return $("#email").val();
              },
              "<?= $this->security->get_csrf_token_name(); ?>": "<?= $this->security->get_csrf_hash(); ?>"
            }
          }
        },
        phone: {
          required: true,
          digits: true
        }
      },
      messages: {
        firstname: "Please enter first name",
        lastname: "Please enter last name",
        email: {
          required: "Please enter email address",
          email: "Please enter a valid email address",
          remote: "This email is already registered."
        },
        phone: "Please enter a valid phone number"
      },
      submitHandler: function(form) {
        // AJAX call to save partner details to the database
        $.ajax({
          url: '<?= base_url("offers/save_partner") ?>',
          type: 'POST',
          data: $(form).serialize(),
          dataType: 'json',
          success: function(response) {
            if(response.success) {
              var partnerId = response.partner_id;
              var partnerName = response.firstname + " " + response.lastname;
              // Append the new partner as a checkbox in the Invite Partners dropdown
              var newCheckboxHtml = '<label><input checked name="buyer_id[]" type="checkbox" value="'+partnerId+'" ref="'+partnerName+'">'+partnerName+'</label>';
              $("#buyer_id").append(newCheckboxHtml);
              // Manually trigger a change event on the dropdown container so updateDropdown updates the field
              $("#buyer_id").trigger('change');
              $("#partner_msg").html('<div class="alert alert-success">'+ response.message +'</div>');
              setTimeout(function(){
                  $("#addPartnersModal").modal("hide");
                  $("#partner_msg").empty();
                  form.reset();
              }, 1500);
            } else {
              $("#partner_msg").html('<div class="alert alert-danger">' + response.message + '</div>');
            }
          },
          error: function() {
            $("#partner_msg").html('<div class="alert alert-danger">An error occurred while saving partner.</div>');
          }
        });
        return false;
      }
    });
  });
</script>

