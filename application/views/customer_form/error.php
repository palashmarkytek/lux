<!DOCTYPE html>
<html lang="en">
<head>
    <title><?= $settings['application_name'] ?></title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="<?=base_url($settings['favicon'])?>" sizes="20x20" type="image/png">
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
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .header {
            padding: 10px;
            text-align: center;
            border-radius: 8px 8px 0 0;
        }
        .content {
            margin: 20px 0;
            line-height: 1.6;
            text-align: center;
        }
        .footer {
            text-align: center;
            font-size: 12px;
            color: #777;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <img src="<?= base_url('assets/img/logo.png'); ?>" alt="Logo">
        </div>
        <div class="content">
            <h2>Link Expired or Invalid</h2>
            <p>The link you tried to access is no longer active or has expired. Please contact our support team for further assistance.</p>
            <p><strong>Contact Support:</strong> <?=$settings['contact_number'];?></p>
            <p>We apologize for any inconvenience caused.</p>
        </div>
        <div class="footer">
            <p>&copy; <?= date('Y') . ' ' . $settings['application_name']; ?>. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
