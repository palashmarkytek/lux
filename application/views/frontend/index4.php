<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?=$ad['name'];?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body, html {
            margin: 0;
            padding: 0;
            font-family: 'Verdana', sans-serif;
            min-height: 150px;
            background-color: #fff;
        }
        .ad-container {
            width: 100%;
            height: 100%;
            box-sizing: border-box;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px;
            border-radius: 0;
        }
        #logo{
                cursor: pointer;
        }
        .ad-container img{
            width: 100%;
            height: auto;
            object-fit: contain;
            border-radius: 10px;
        }
    </style>
</head>
<body>
    <div class="ad-container" id="call_image">
        <img id="logo" src="<?=$ad['logo']?base_url('documents/logo/'.$ad['logo']):'https://via.placeholder.com/650x150?text=LUX Image AD';?>" alt="<?=$ad['name'];?>">
    </div>
    <?php $this->load->view('frontend/footer_script',$ad); ?>
</body>
</html>
