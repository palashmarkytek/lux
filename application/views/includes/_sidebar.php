<?php 
$cur_tab = $this->uri->segment(1) ?: 'dashboard';
date_default_timezone_set('Asia/Kolkata');
$Hour = date('G');
$greetings = ($Hour >= 5 && $Hour <= 11) ? "Good Morning" : (($Hour >= 12 && $Hour <= 18) ? "Good Afternoon" : "Good Evening");
$roles = [];
if ($this->session->has_userdata('is_buyer')) $roles[] = "Buyer";
if ($this->session->has_userdata('is_seller')) $roles[] = "Seller";
?>
  <div class="bar" data-widget="pushmenu" role="button">
    <span></span>
    <span></span>
    <span></span>
</div>
<aside class="main-sidebar sidebar-dark-primary elevation-4">
  <div class="brand-link" style="text-align:center;font-size:20px;">
    <img src="<?= base_url('assets/img/dashboard_logo.png'); ?>" height="80px" alt="Dashboard Logo">
  </div>
  <div class="sidebar">
    <nav class="mt-5">
      <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
        <li id="dashboard" class="nav-item">
          <a href="<?= base_url('dashboard') ?>" class="nav-link">
            <i class="nav-icon fa fa-bank"></i><p>Dashboard</p>
          </a>
        </li>
        <li id="profile" class="nav-item has-treeview">
          <a href="javascript:void(0)" class="nav-link">
            <i class="nav-icon fa fa-user"></i><p>Profile</p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item"><a href="<?= base_url('profile') ?>" class="nav-link"><i class="fa fa-circle-o nav-icon"></i><p>View Profile</p></a></li>
            <li class="nav-item"><a href="<?= base_url('profile/change_pwd') ?>" class="nav-link"><i class="fa fa-circle-o nav-icon"></i><p>Change Password</p></a></li>
          </ul>
        </li>
        <?php if($this->session->has_userdata('is_buyer')): ?>
        <li id="campaigns" class="nav-item has-treeview">
          <a href="javascript:void(0)" class="nav-link">
            <i class="nav-icon fa fa-industry"></i><p>Campaigns</p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item"><a href="<?= base_url('campaigns') ?>" class="nav-link"><i class="fa fa-circle-o nav-icon"></i><p>Campaign List</p></a></li>
            <li class="nav-item"><a href="<?= base_url('campaigns/add') ?>" class="nav-link"><i class="fa fa-circle-o nav-icon"></i><p>Make A Campaign</p></a></li>
          </ul>
        </li>
        <?php endif; ?>
        <?php if($this->session->has_userdata('is_seller')): ?>
        <li id="offers" class="nav-item has-treeview">
          <a href="javascript:void(0)" class="nav-link">
            <i class="nav-icon fa fa-comments"></i><p>Offers</p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item"><a href="<?= base_url('offers') ?>" class="nav-link"><i class="fa fa-circle-o nav-icon"></i><p>Offer List</p></a></li>
            <li class="nav-item"><a href="<?= base_url('offers/add') ?>" class="nav-link"><i class="fa fa-circle-o nav-icon"></i><p>Make A Offer</p></a></li>
          </ul>
        </li>
        <?php endif; ?>
        <?php if($this->session->has_userdata('is_buyer')): ?>
              <li id="ads" class="nav-item has-treeview">
                  <a href="javascript:void(0)" class="nav-link">
                      <i class="nav-icon fa fa-suitcase"></i>
                      <p>
                          ADs 
                          <i class="right fa fa-angle-left"></i>
                      </p>
                  </a>
                  <ul class="nav nav-treeview">
                      <li class="nav-item">
                          <a href="<?= base_url('ads') ?>" class="nav-link">
                              <i class="fa fa-circle-o nav-icon"></i>
                              <p>AD List</p>
                          </a>
                      </li>
                      <li class="nav-item">
                          <a href="<?= base_url('ads/add') ?>" class="nav-link">
                              <i class="fa fa-circle-o nav-icon"></i>
                              <p>Make A AD</p>
                          </a>
                      </li>
                  </ul>
              </li>
          <?php else: ?>
              <li id="ads" class="nav-item">
                  <a href="<?= base_url('ads') ?>" class="nav-link">
                      <i class="nav-icon fa fa-suitcase"></i>
                      <p>ADs</p>
                  </a>
              </li>
          <?php endif; ?>

          <li id="logout" class="nav-item"><a href="<?= base_url('auth/logout') ?>" class="nav-link"><i class="nav-icon fa fa-sign-out"></i><p>Logout</p></a></li>
      </ul>
    </nav>
  </div>
</aside>
<div class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6"></div>
      <div class="col-sm-6 text-right">
        <h5><?= $greetings ?> <?= ucwords($this->session->userdata('firstname')); ?> (<?= implode(", ", $roles); ?>)</h5>
      </div>
    </div>
  </div>
</div>
<script>
$(document).ready(function () {
  // Disable click toggling for all has-treeview parent links
  $('.nav-item.has-treeview > a').on('click', function (e) {
    e.preventDefault(); // prevents href or JS toggles
    e.stopPropagation(); // stops sidebar JS from handling it
  });

  // Flyout code (same as before)
  $('.nav-item.has-treeview').each(function () {
    const $menuItem = $(this);
    const $originalMenu = $menuItem.find('.nav-treeview').first();

    if ($originalMenu.length === 0) return;

    const $flyout = $originalMenu.clone().addClass('flyout-submenu').appendTo('body');
    let timer;

    $menuItem.add($flyout).hover(
      function () {
        clearTimeout(timer);
        const offset = $menuItem.offset();
        const height = $menuItem.outerHeight();

        $flyout.css({
          display: 'block',
          top: offset.top + 'px',
          left: (offset.left + $menuItem.outerWidth()) + 'px'
        });
      },
      function () {
        timer = setTimeout(function () {
          $flyout.hide();
        }, 200);
      }
    );
  });
});
</script>
