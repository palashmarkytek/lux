<section class="section register min-vh-100 d-flex flex-column align-items-center justify-content-center">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-4 col-md-6 d-flex flex-column align-items-center justify-content-center">

          <div class="d-flex justify-content-center pb-4">

            <a href="<?= base_url('admin'); ?>" class="logo d-flex align-items-center w-auto">
              <img src="<?= base_url('assets/img/logo.png') ?>" style="height: 50px;">
            </a>
          </div><!-- End Logo -->

          <div class="card mb-3">
            <div class="card-body">
              <div class="pt-4 pb-2">
                <h5 class="card-title text-center pb-0 fs-4"><?= trans('signin_to_start_your_session') ?></h5>
                <!-- <p class="text-center regsmall">Enter your username &amp; password to login</p> -->
              </div>

              <?php $this->load->view('includes/_messages.php') ?>

               <?php echo form_open(base_url('auth/login'), 'class="loginbox"'); ?>

              <div class="row g-3 mt-3">
                <div class="col-12 mb-3">
                  <label for="email" class="form-label">Email</label>
                  <div class="input-group has-validation">
                    <span class="input-group-text" id="email">@</span>
                     <input type="text" name="email" id="email" class="form-control" placeholder="<?= trans('email') ?>">
                  </div>
                </div>

                <div class="col-12 mb-3">
                  <label for="password" class="form-label">Password</label>
                   <input type="password" name="password" id="password" class="form-control" placeholder="<?= trans('password') ?>">
                </div>

                <div class="col-12 mb-3">
                  <label class="form-label">Login As</label>
                  <div class="form-check pl-0">                    
                    <div class="form-check form-check-inline">
                      <input class="form-check-input" type="radio" name="loginAs" id="loginAsBuyer" value="buyer" required checked>
                      <label class="form-check-label" for="loginAsBuyer">Buyer</label>
                    </div>
                    <div class="form-check form-check-inline">
                      <input class="form-check-input" type="radio" name="loginAs" id="loginAsSeller" value="seller" required>
                      <label class="form-check-label" for="loginAsSeller">Seller</label>
                    </div>
                </div>
                </div>
                <div class="col-12">
                  <input type="submit" name="submit" id="submit" class="btn btn-primary w-100 rounded-0" value="<?= trans('signin') ?>">
                </div>
                <div class="col-12">
                  <p class="small mb-0 regsmall"><a href="#">Forgot your password?</a></p>
                </div>
              

            </div>
          </div>

        </div>
      </div>
    </div>

  </section>