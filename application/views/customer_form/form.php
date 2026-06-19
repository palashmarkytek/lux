<!DOCTYPE html>
<html lang="en">

<head>
    <title><?= $settings['application_name'] ?></title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="<?= base_url($settings['favicon']) ?>" sizes="20x20" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <!-- jQuery, Popper.js, Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/js/bootstrap.min.js"></script>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
            margin: 0;
            padding: 0;
            color: #333;
        }

        .container {
            width: 100%;
            max-width: 700px;
            margin: 0 auto;
            background-color: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }

        .header img {
            max-width: 150px;
        }

        .content {
            margin: 20px 0;
            line-height: 1.6;
            text-align: left;
        }

        .footer {
            text-align: center;
            font-size: 14px;
            color: #777;
            margin-top: 20px;
        }

        label {
            font-weight: bold;
        }

        .password-strength {
            margin-top: 10px;
        }

        .strength-bar {
            height: 5px;
            width: 100%;
            border-radius: 3px;
            background-color: #ddd;
        }

        .strength-bar span {
            height: 100%;
            display: block;
            border-radius: 3px;
        }

        .strength-weak {
            background-color: red;
        }

        .strength-medium {
            background-color: orange;
        }

        .strength-strong {
            background-color: green;
        }

        /* Optimized error and success message styling */
        .alert {
            border-radius: 5px;
            padding: 15px;
            font-size: 16px;
            position: relative;
        }

        .alert .close {
            position: absolute;
            top: 10px;
            right: 15px;
            font-size: 1.5em;
            color: inherit;
            opacity: 1;
        }

        .alert-dismissible .close {
            padding: 0.75em;
            margin-top: -0.5em;
            margin-right: -0.5em;
        }

        .alert-danger {
            color: #721c24;
            background-color: #f8d7da;
            border-color: #f5c6cb;
        }

        .alert-success {
            color: #155724;
            background-color: #d4edda;
            border-color: #c3e6cb;
        }

    </style>
</head>

<body>
    <div class="container mt-5">
        <div class="header text-center">
            <img src="<?= base_url('assets/img/logo.png'); ?>" alt="Logo" class="mb-4">
        </div>
        <div class="content">
            <div class="head text-center">
                <h2>Partner Information Form</h2>
            </div>

            <div class="card-body">
                <!-- Error Message -->
                <?php if ($this->session->flashdata('errors')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?= $this->session->flashdata('errors'); ?>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">&times;</button>
                    </div>
                <?php endif; ?>

                <!-- Success Message -->
                <?php if ($this->session->flashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?= $this->session->flashdata('success'); ?>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">&times;</button>
                    </div>
                <?php endif; ?>

                <?php echo form_open_multipart(base_url('lux/' . $token), 'class="form-horizontal"') ?>
                <div class="row">
                    <div class="col-md-12">
                        <label for="firstname" class="form-label">First Name*</label>
                        <input type="text" value="<?= $update['firstname']; ?>" name="firstname" class="form-control"
                            id="firstname" placeholder="">
                    </div>
                    <div class="col-md-12">
                        <label for="lastname" class="form-label">Last Name*</label>
                        <input type="text" value="<?= $update['lastname']; ?>" name="lastname" class="form-control"
                            id="lastname" placeholder="">
                    </div>
                    <div class="col-md-12">
                        <label for="phone" class="form-label">Phone Number</label>
                        <input type="text" value="<?= $update['phone']; ?>" name="phone" class="form-control" id="phone"
                            placeholder="">
                    </div>
                    <div class="col-md-12">
                        <label for="email" class="form-label"><?= trans('email') ?>*</label>
                        <input type="email" value="<?= $update['email']; ?>" name="email" class="form-control"
                            id="email" placeholder="" disabled>
                    </div>
                    <div class="col-md-12">
                        <label for="password" class="form-label">Password<i class="fas fa-info-circle info-icon"
                                data-toggle="tooltip"
                                title="Password must be at least 8 characters, include one uppercase letter, one number, and one special character (e.g., !@#$%^&*)."></i>
                        </label>
                        <div class="input-group">
                            <input type="password" value="" name="password" class="form-control" id="password"
                                placeholder="">
                            <div class="input-group-append">
                                <button type="button" class="btn btn-outline-secondary" id="togglePassword">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div class="password-strength">
                            <div class="strength-bar" id="passwordStrengthBar">
                                <span id="strength"></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12 mt-3">
                        <label for="cpassword" class="form-label">Confirm Password<i
                                class="fas fa-info-circle info-icon" data-toggle="tooltip"
                                title="Confirm password must match the password entered above."></i></label>
                        <input type="password" value="" name="cpassword" class="form-control" id="cpassword"
                            placeholder="">
                    </div>
                </div>

                <div class="d-grid mt-4">
                    <input type="submit" name="submit" value="Submit" class="btn btn-primary btn-block">
                </div>

                <?php echo form_close(); ?>

            </div>
        </div>
        <div class="footer">
            <p>&copy; <?= date('Y') . ' ' . $settings['application_name']; ?>. All rights reserved.</p>
        </div>
    </div>

    <script>
        $(document).ready(function () {
            // Auto close the alerts after 5 seconds
            setTimeout(function () {
                $(".alert-dismissible").fadeOut();
            }, 5000);

            // Enable Bootstrap tooltips
            $('[data-toggle="tooltip"]').tooltip();

            // Toggle password visibility
            $('#togglePassword').click(function () {
                const passwordField = $('#password');
                const type = passwordField.attr('type') === 'password' ? 'text' : 'password';
                passwordField.attr('type', type);
                $(this).find('i').toggleClass('fa-eye fa-eye-slash');
            });

            // Password strength checker
            $('#password').on('input', function () {
                const password = $(this).val();
                const strengthBar = $('#passwordStrengthBar');
                const strengthText = $('#strength');
                let strength = 0;

                // Check password strength
                if (password.length >= 8) strength++;
                if (/[A-Z]/.test(password)) strength++;
                if (/[0-9]/.test(password)) strength++;
                if (/[^A-Za-z0-9]/.test(password)) strength++;

                // Update strength bar and text
                switch (strength) {
                    case 0:
                        strengthBar.removeClass('strength-weak strength-medium strength-strong').addClass('strength-weak');
                        strengthText.css('width', '0%').text('');
                        break;
                    case 1:
                        strengthBar.removeClass('strength-weak strength-medium strength-strong').addClass('strength-weak');
                        strengthText.css('width', '25%').text('Weak');
                        break;
                    case 2:
                        strengthBar.removeClass('strength-weak strength-medium strength-strong').addClass('strength-medium');
                        strengthText.css('width', '50%').text('Medium');
                        break;
                    case 3:
                        strengthBar.removeClass('strength-weak strength-medium strength-strong').addClass('strength-strong');
                        strengthText.css('width', '75%').text('Strong');
                        break;
                    case 4:
                        strengthBar.removeClass('strength-weak strength-medium strength-strong').addClass('strength-strong');
                        strengthText.css('width', '100%').text('Very Strong');
                        break;
                }
            });
        });
    </script>
</body>

</html>
