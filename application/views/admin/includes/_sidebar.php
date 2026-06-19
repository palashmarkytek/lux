<?php
$cur_tab = $this->uri->segment(2) == '' ? 'dashboard' : $this->uri->segment(2);
?>


<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
  <!-- Brand Logo -->
  <a href="<?php echo base_url('admin'); ?>" class="brand-link">
    <img src="<?php echo base_url($this->general_settings['favicon']); ?>" alt="Logo"
      class="brand-image img-circle elevation-3" style="opacity: .8">
    <span class="brand-text font-weight-light"><?php echo $this->general_settings['application_name']; ?></span>
  </a>

  <!-- Sidebar -->
  <div class="sidebar">
    <!-- Sidebar user panel (optional) -->
    <div class="user-panel mt-3 pb-3 mb-3 d-flex">
      <div class="image">
        <img src="<?php echo base_url() ?>assets/admin/img/user2-160x160.jpg" class="img-circle elevation-2"
          alt="User Image">
      </div>
      <div class="info">
        <a href="#" class="d-block"><?php echo ucwords($this->session->userdata('username')); ?></a>
      </div>
    </div>

    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

        <li id="dashboard" class="nav-item  has-treeview">
          <a href="<?php echo base_url('admin/dashboard') ?>" class="nav-link">
            <i class="nav-icon fa fa fa-circle-o"></i>
            <p>Dashboard</p>
          </a>
        </li>

        <li id="profile" class="nav-item has-treeview has-treeview">
          <a href="javascript:void(0)" class="nav-link">
            <i class="nav-icon fa fa-user"></i>
            <p>Profile<i class="right fa fa-angle-left"></i></p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="<?php echo base_url('admin/profile') ?>" class="nav-link">
                <i class="fa nav-icon"></i>
                <p>View Profile</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="<?php echo base_url('admin/profile/change_pwd') ?>" class="nav-link">
                <i class="fa nav-icon"></i>
                <p>Change Password</p>
              </a>
            </li>
          </ul>
        </li>
        <?php if ($this->session->has_userdata('is_supper')) { ?>
          <li id="vendors" class="nav-item has-treeview has-treeview">
            <a href="javascript:void(0)" class="nav-link">
              <i class="nav-icon fa fa fa-circle-o"></i>
              <p> Vendors<i class="right fa fa-angle-left"></i></p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="<?php echo base_url('admin/vendors') ?>" class="nav-link">
                  <i class="fa nav-icon"></i>
                  <p>Vendor List</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?php echo base_url('admin/vendors/add') ?>" class="nav-link">
                  <i class="fa nav-icon"></i>
                  <p>Add Vendor</p>
                </a>
              </li>
            </ul>
          </li>
        <?php } ?>
        <li id="admin" class="nav-item has-treeview has-treeview">
          <a href="javascript:void(0)" class="nav-link">
            <i class="nav-icon fa fa fa-circle-o"></i>
            <p> Users<i class="right fa fa-angle-left"></i></p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="<?php echo base_url('admin/users') ?>" class="nav-link">
                <i class="fa nav-icon"></i>
                <p>User List</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="<?php echo base_url('admin/users/add') ?>" class="nav-link">
                <i class="fa nav-icon"></i>
                <p>Add New User</p>
              </a>
            </li>
          </ul>
        </li>
        <li id="general_settings" class="nav-item has-treeview has-treeview">
          <a href="javascript:void(0)" class="nav-link">
            <i class="nav-icon fa fa-user"></i>
            <p>Settings<i class="right fa fa-angle-left"></i></p>
          </a>
          <ul class="nav nav-treeview">
            <?php if ($this->session->has_userdata('is_supper')) { ?>
              <li class="nav-item">
                <a href="<?php echo base_url('admin/general_settings') ?>" class="nav-link">
                  <i class="fa nav-icon"></i>
                  <p>View Settings</p>
                </a>
              </li>
            <?php } ?>
            <li class="nav-item">
              <a href="<?php echo base_url('admin/general_settings/email_templates') ?>" class="nav-link">
                <i class="fa nav-icon"></i>
                <p>Email Template</p>
              </a>
            </li>
          </ul>
        </li>

        <li id="logout" class="nav-item  has-treeview">
          <a href="<?php echo base_url('admin/login/logout') ?>" class="nav-link">
            <i class="nav-icon fa fa-circle-o"></i>
            <p>Logout</p>
          </a>
        </li>
      </ul>
    </nav>

  </div>
  <!-- /.sidebar -->
</aside>

<script>
  $("#<?php echo $cur_tab ?>").addClass('menu-open');
  $("#<?php echo $cur_tab ?> > a").addClass('active');
</script>