<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.3/themes/base/jquery-ui.css">
<style>
  .custom-btn {
    margin: 5px;
  }

  .attachment-block {
    border: 1px solid #ddd;
    padding: 10px;
    border-radius: 5px;
    background: #f9f9f9;
    margin-bottom: 10px;
  }

  .attachment-text {
    font-size: 14px;
    color: #333;
  }

  .username small {
    font-weight: bold;
    color: #555;
  }

  .card-title a {
    text-decoration: none;
    color: #007bff;
  }

  .iframe-container {
    min-height: 600px;
    border: 1px solid #ddd;
    border-radius: 5px;
    overflow: hidden;
  }

  pre {
    background: #f5f5f5;
    padding: 15px;
    border-radius: 5px;
    white-space: pre-wrap;
    word-wrap: break-word;
  }

  strong {
    font-size: 16px;
    color: #007bff;
  }
</style>

<div class="content-wrapper">
  <section class="content">

    <div class="container-fluid">
          <div class="row mb-0 align-items-center">
            <div class="col-sm-6">
              <h5 class="pt-3 pb-3 text-dark mb-0"><?= $title ?> (<?= $comments['ad_name']; ?>)</h5>
            </div><!-- /.col -->
        </div>
        </div>
    <div class="card card-default color-palette-bo">
      <!-- <div class="card-header d-flex justify-content-between">
        <div class="d-flex align-items-center">
          <h3 class="card-title active"><?= $title ?> (<?= $comments['ad_name']; ?>)</h3>
           <h3 class="card-title ml-3">
            <a href="<?= base_url('ads'); ?>" class="link-text">Ad List</a>
          </h3> 
        </div>
      </div> -->

      <div class="card-body">
        <div class="row">
          <div class="col-md-6">
            <div class="box">
              <?php $this->load->view('includes/_messages.php') ?>
              <?= form_open_multipart(base_url('ads/review/' . $id), 'class="form-horizontal"'); ?>

              <div class="form-group">
                <?php foreach ($comments['comments'] as $comment): ?>
                  <div class="attachment-block">
                    <div class="attachment-text"><?= $comment['comment'] ?></div>
                    <span class="username">
                      <small><?= $comment['commenter_name'] ?></small>
                      <small class="text-muted float-right"><?= mysql_to_display_date($comment['comment_date']) ?></small>
                    </span>
                  </div>
                <?php endforeach; ?>

                <label for="comment" class="control-label">Comments *</label>
                <textarea name="comment" class="form-control" rows="5"><?= $insert['comment']; ?></textarea>
                <br>
                <div class="d-flex justify-content-between formile">
                  <input type="submit" name="submit" value="Return Comments for Edit"
                    class="btn btn-primary custom-btn">
                  <?php if ($this->session->userdata('admin_role_id') == 3 && $comments['auto_review'] != 1 && $comments['is_review'] != 1) { ?>
                    <input type="submit" name="submit" value="<?= $commnet_approved ?>"
                      class="btn btn-success custom-btn">
                  <?php } ?>
                </div>
              </div>

              <?= form_close(); ?>
            </div>

            <?php if ($this->session->userdata('admin_role_id') == 3) {
       if ($comments['auto_review'] == 1 || $comments['is_review'] == 1) {
          $parsed_url = parse_url($comments['ad_posted_url']);
          $domain = $parsed_url['host'];
          ?>
          <div class="box-body">
            <strong>Congratulations!</strong> Here is the script. Please follow the instructions below:

            <pre>
            <strong>Add this container anywhere in your page:</strong>
            &lt;div id="iframeContainer"&gt;&lt;/div&gt;

            <strong>Add this script in the footer of the page:</strong>


            &lt;script id="ObfuscatedScript" type="text/javascript"&gt;
            (function(){var e=Object.fromEntries(new URLSearchParams(window.location.search)),t=function(e,t,n){var o=new Date;o.setTime(o.getTime()+60*n*60*1e3),document.cookie=e+"="+t+"; expires="+o.toUTCString()+"; path=/; domain=.<?= $domain ?>; SameSite=None; Secure"};Object.entries(e).forEach(e=>t(e[0],e[1],1))})();var setupIframe=()=>{var e=document.createElement("iframe");Object.assign(e,{src:"<?= base_url('ad/' . $comments['template_id'] . '/' . $comments['display_id']); ?>",title:"<?= $comments['ad_name']; ?>",width:"100%",height:"600",frameBorder:"0",allowFullscreen:!0}),e.onload=()=>{e.contentWindow.postMessage(document.cookie,"<?= base_url() ?>")},document.getElementById("iframeContainer").appendChild(e)};window.onload=setupIframe;
            &lt;/script&gt;

            <strong>UUID posting URL:<?=base_url('api/').'&lt;UUID&gt;';?></strong>
            </pre>
          </div>
        <?php 
        }
      } 
      ?>
          </div>

          <div class="col-md-6">
            <div class="iframe-container">
              <iframe src="<?= base_url('ad/' . $comments['template_id'] . '/' . $comments['display_id']); ?>"
                title="<?= $comments['ad_name']; ?>" width="100%" height="600"></iframe>
            </div>
          </div>
        </div>
      </div>

      
    </div>
  </section>
</div>

<!--
(function () {
            const getQueryParams = () => Object.fromEntries(new URLSearchParams(window.location.search));
            const setCookie = (name, value, hours) => {
                const d = new Date();
                d.setTime(d.getTime() + (hours * 60 * 60 * 1000));
                document.cookie = `${name}=${value}; expires=${d.toUTCString()}; path=/; domain=.<?= $domain ?>; SameSite=None; Secure`;
            };
            Object.entries(getQueryParams()).forEach(([key, value]) => setCookie(key, value, 1));
        })();

        const setupIframe = () => {
            const iframe = Object.assign(document.createElement('iframe'), {
                src: "<?= base_url('ad/' . $comments['template_id'] . '/' . $comments['display_id']); ?>",
                title: "<?= $comments['ad_name']; ?>",
                width: "100%",
                height: "600",
                frameBorder: "0",
                allowFullscreen: true
            });

            iframe.onload = () => iframe.contentWindow.postMessage(document.cookie, "<?= base_url() ?>");
            document.getElementById('iframeContainer').appendChild(iframe);
        };

        window.onload = setupIframe;
-->