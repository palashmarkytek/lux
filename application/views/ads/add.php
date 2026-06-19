

<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.3/themes/base/jquery-ui.css">

<div class="content-wrapper">
  <!-- Main content -->
  <section class="content">

    <div class="container-fluid">
          <div class="row mb-0 align-items-center">
            <div class="col-sm-6">
              <h5 class="pt-3 pb-3 text-dark mb-0"> <?= $title ?></h5>
            </div><!-- /.col -->
        </div>
        </div>
    <div class="card card-default color-palette-bo">
      <!-- <div class="card-header d-flex justify-content-between">
        <div class="d-flex align-items-center">
          <h3 class="card-title">
            <?= $title ?>
          </h3>
          <h3 class="card-title ml-3 active">
            <a href="<?= base_url('ads'); ?>" class="link-text">
              Add AD dwds</a>
          </h3>
        </div>
      </div> -->
      <div class="card-body">
        <div class="row">
          <div class="col-md-6">
            <div class="box">
              <h3 class="card-title mb-3">AD Detail</h3>
              <!-- form start -->
              <div class="box-body boxfix">

                <!-- For Messages -->
                <?php $this->load->view('includes/_messages.php') ?>

                <?php echo form_open_multipart(base_url('ads/add/' . $campaign_id), 'class="form-horizontal"'); ?>
                <?php if ($campaign_id) { ?>
                  <input type="hidden" name="campaign_id" value="<?= $campaign_id ?>">
                <?php } else { ?>
                  <div class="form-group row">
                    <div class="col-md-12">
                      <label for="role" class="control-label">Campaign*</label>
                      <select name="campaign_id" class="form-control">
                        <option value="">Select Campaign</option>
                        <?php foreach ($campaigns as $campaign): ?>
                          <option value="<?= $campaign['id']; ?>" <?= ($campaign['id'] == $insert['campaign_id']) ? 'selected' : ''; ?>>
                            <?= $campaign['name']; ?>
                          </option>
                        <?php endforeach; ?>
                      </select>
                    </div>
                  </div>
                <?php } ?>
                <div class="form-group row">
                  <div class="col-md-12">
                    <label for="template_id" class="control-label">Template*</label>
                    <select name="template_id" id="template_id" class="form-control"
                      onchange="setupIframe()">
                      <option value="">Select Template</option>
                      <option value="1" <?= ($insert['template_id'] == 1) ? 'selected' : ''; ?>>
                      Square Template
                      </option>
                      <option value="2" <?= ($insert['template_id'] == 2) ? 'selected' : ''; ?>>
                      Vertical Rectangle Template
                      </option>
                      <option value="3" <?= ($insert['template_id'] == 3) ? 'selected' : ''; ?>>
                      Horizontal  Rectangle Template
                      </option>
                      <option value="4" <?= ($insert['template_id'] == 4) ? 'selected' : ''; ?>>
                      Image Template
                      </option>
                    </select>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-12">
                    <div class="form-group">
                      <label for="name" class="control-label">AD Name*</label>
                      <input type="text" value="<?= $insert['name']; ?>" name="name" class="form-control" id="name"
                        placeholder="" onkeyup="setupIframe()">
                    </div>
                  </div>
                  <div class="col-md-12">
                    <div class="form-group">
                      <label for="ad_posted_url" class="control-label">AD Hosted Url*</label>
                      <input type="text" value="<?= $insert['ad_posted_url']; ?>" name="ad_posted_url"
                        class="form-control" id="ad_posted_url" placeholder="">
                    </div>
                  </div>
                  <div class="col-md-12 non-image-input">
                    <div class="form-group">
                      <label for="value_propsition_1" class="control-label">Value Proposition(1)*</label>
                      <input type="text" value="<?= $insert['value_propsition_1']; ?>" name="value_propsition_1"
                        class="form-control" id="value_propsition_1" placeholder=""
                        onkeyup="setupIframe()">
                    </div>
                  </div>
                  <div class="col-md-12 non-image-input">
                    <div class="form-group">
                      <label for="value_propsition_2" class="control-label">Value Proposition(2)*</label>
                      <input type="text" value="<?= $insert['value_propsition_2']; ?>" name="value_propsition_2"
                        class="form-control" id="value_propsition_2" placeholder=""
                        onkeyup="setupIframe()">
                    </div>
                  </div>
                  <div class="col-md-12 non-image-input">
                    <div class="form-group">
                      <label for="value_propsition_3" class="control-label">Value Proposition(3)*</label>
                      <input type="text" value="<?= $insert['value_propsition_3']; ?>" name="value_propsition_3"
                        class="form-control" id="value_propsition_3" placeholder=""
                        onkeyup="setupIframe()">
                    </div>
                  </div>
                  <div class="col-md-12 non-image-input">
                    <div class="form-group">
                      <label for="product_service_desc_1" class="control-label">Product Service Description(1)*</label>
                      <input type="text" value="<?= $insert['product_service_desc_1']; ?>" name="product_service_desc_1"
                        class="form-control" id="product_service_desc_1" placeholder=""
                        onkeyup="setupIframe()">
                    </div>
                  </div>
                  <div class="col-md-12 non-image-input">
                    <div class="form-group">
                      <label for="product_service_desc_2" class="control-label">Product Service Description(2)*</label>
                      <input type="text" value="<?= $insert['product_service_desc_2']; ?>" name="product_service_desc_2"
                        class="form-control" id="product_service_desc_2" placeholder=""
                        onkeyup="setupIframe()">
                    </div>
                  </div>
                  <div class="col-md-12 non-image-input">
                    <div class="form-group">
                      <label for="role" class="control-label">Call To Action*</label>
                      <select name="call_to_action_id" id="call_to_action_id" class="form-control" onchange="setupIframe()">
                        <option value="">Select Campaign</option>
                        <?php foreach ($actions as $action): ?>
                          <option value="<?= $action['id']; ?>" <?= ($action['id'] == $insert['call_to_action_id']) ? 'selected' : ''; ?> rel="<?= $action['name']; ?>">
                            <?= $action['name']; ?>
                          </option>
                        <?php endforeach; ?>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-12">
                    <div class="form-group">
                      <label for="final_url" class="control-label">AD Post Url*</label>
                      <input type="text" value="<?= $insert['final_url']; ?>" name="final_url" class="form-control"
                        id="final_url" placeholder="">
                    </div>
                  </div>
                  <div class="col-md-12">
                    <div class="form-group">
                      <label for="upload_attachment">Upload Image: <i class="fa fa-upload upload-icon"
                          aria-hidden="true"></i></label><br>
                      <small>(jpg|jpeg|png)</small>
                    <p>
                        <img src="" id="logo_display" style="width:150px;">
                    </p>
                      <div>
                        <input type="file" name="files[]" class="form-control-file" id="upload_attachment"
                          style="display:none;" accept=".jpg, .jpeg, .png" onchange="handleFileUpload(event)">
                      </div>
                      <div id="file-info-container"></div>
                      <input type="hidden" name="logo" value="https://via.placeholder.com/100x100?text=LUX" id="logo">
                    </div>
                  </div>
                  <div class="col-md-12">
                    <div class="form-group">
                      <input type="submit" name="submit" value="<?= $title ?>"
                        class="btn btn-primary custom-btn pull-right">
                      <input type="submit" name="submit" value="<?= $title_review ?>"
                        class="btn mr-2 btn-primary custom-btn pull-right">
                    </div>
                  </div>
                </div>
                <?php echo form_close(); ?>
              </div>
              <!-- /.box-body -->
            </div>
          </div>
          <div class="col-md-6">
            <div class="box">
              <h3 class="card-title mb-3">AD Preview</h3>
              <div id="iframeContainer" class="sticky-top"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>


<script>
  function setupIframe() {
    var selectBox = document.getElementById("template_id");
    var selectedValue = selectBox.options[selectBox.selectedIndex].value;


    // Create the iframe element
    var iframe = document.createElement('iframe');
    iframe.src = "<?= base_url(); ?>ad/" + selectedValue;
    iframe.title = "Call log";
    iframe.width = "100%";
    iframe.height = "600";
    iframe.frameBorder = "0";
    iframe.allowFullscreen = true;

    // Once the iframe is loaded, send formArray to it
    iframe.onload = function () {
      const form = document.querySelector('form');
      const formArray = serializeArray(form);
      iframe.contentWindow.postMessage(formArray, "<?= base_url(); ?>"); // Send formArray to the iframe
    };
    // Append the iframe to the container
    if(selectedValue){

      document.getElementById('iframeContainer').innerHTML='';
    document.getElementById('iframeContainer').appendChild(iframe);
    }else{
      document.getElementById('iframeContainer').innerHTML='<div class="preview-box">Select Template</div>';
    }
    
    if(selectedValue ==4){
        var tempImg = 'https://via.placeholder.com/650x150?text=LUX Image AD';
        document.querySelectorAll('.non-image-input').forEach(element => {
            element.style.display = 'none';
        });
    }else{
        var tempImg = 'https://via.placeholder.com/100x100?text=LUX';
        document.querySelectorAll('.non-image-input').forEach(element => {
            element.style.display = 'block';
        });
    }
    document.getElementById('logo').value = tempImg;
    document.getElementById('logo_display').src = tempImg;
  }
  window.onload = setupIframe;
  function serializeArray(form) {
    const formData = new FormData(form); // Create FormData object
    const array = [];

    // Convert FormData entries into an array of objects
    formData.forEach((value, name) => {
      if(name =="call_to_action_id"){
        var selectBox = document.getElementById("call_to_action_id");
    var selectedValue = selectBox.options[selectBox.selectedIndex].getAttribute('rel');
    array.push({ name: 'call_name', value: selectedValue });
      }else{
        array.push({ name: name, value: value });
      }        
    });

    return array;
}

  let filesList = [];

  function handleFileUpload(event) {
    const files = Array.from(event.target.files);
    filesList = filesList.concat(files);

    renderFileList();
  }

  function renderFileList() {
    const fileInfoContainer = document.getElementById('file-info-container');
    fileInfoContainer.innerHTML = '';
    filesList.forEach((file, index) => {
      if (file) {
        const reader = new FileReader();
        reader.onload = function (e) {
          document.getElementById('logo').value = e.target.result;
          document.getElementById('logo_display').src = e.target.result;
        }
        reader.readAsDataURL(file);
      } else {
        var selectBox = document.getElementById("template_id");
        var selectedValue = selectBox.options[selectBox.selectedIndex].value;
        if(selectedValue ==4){
            var tempImg = 'https://via.placeholder.com/650x150?text=LUX Image AD';
        }else{
            var tempImg = 'https://via.placeholder.com/100x100?text=LUX';
        }
        document.getElementById('logo').value = tempImg;
        document.getElementById('logo_display').src = tempImg;
      }
      setupIframe();
      const fileInfo = document.createElement('div');
      fileInfo.className = 'file-info';
      fileInfo.innerHTML = `
              <span>${file.name}</span>
              <i class="fa fa-times delete-icon" aria-hidden="true" onclick="removeFile(${index})"></i>
          `;
      fileInfoContainer.appendChild(fileInfo);
    });
  }

  function removeFile(index) {
    $("#upload_attachment").val('');
    filesList.splice(index, 1);
    renderFileList();
    var selectBox = document.getElementById("template_id");
    var selectedValue = selectBox.options[selectBox.selectedIndex].value;
    if(selectedValue ==4){
        var tempImg = 'https://via.placeholder.com/650x150?text=LUX Image AD';
    }else{
        var tempImg = 'https://via.placeholder.com/100x100?text=LUX';
    }
    document.getElementById('logo').value = tempImg;
    document.getElementById('logo_display').src = tempImg;
    setupIframe();
  }

</script>

