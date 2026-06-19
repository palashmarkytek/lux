<html lang="en">
   <head>
       <meta charset="UTF-8">
      <title><?=$ad['name'];?></title>
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <link rel="preconnect" href="https://fonts.googleapis.com">
      <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="">
      <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&amp;family=Montserrat:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&amp;family=Open+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,300;1,400;1,500;1,600;1,700;1,800&amp;display=swap" rel="stylesheet">
      <style>
         body {
         padding: 0;
         margin: 0;
         }
         .adBox {
             width: 300px;
            height: auto;
            background-color: rgb(12 127 212 / 12%);
            background-image: url(../../assets/img/layers.png);
            background-position: center center;
            background-size: 50%;
            position: relative;
            font-family: "Bebas Neue";
            overflow: hidden;
            padding-bottom: 15px;
            margin: 0 auto;
            border-radius: 10px;
         }
         .AdImg {
         width: 100%;
         background-image: linear-gradient(180deg, rgb(12 127 212) 0%, rgb(94, 51, 147) 100%);
         object-fit: cover;
         margin-bottom: 15px;
         }
         .AdImg img {
         width: 100%;
         height: auto;
         object-fit: contain;
         }
         .adContent {
         padding: 0px 0 10px 15px;
         }
         .adContent * {
         margin: 0;
         padding: 0;
         }
         .adContent h4 {
         font-size: 20px;
         color: rgb(12 127 212);
         text-transform: uppercase;
         font-weight: lighter;
         padding-bottom: 10px;
         }
         .adContent h1 {
         background-image: linear-gradient(
         90deg,
         rgb(220, 28, 78) 0%,
         rgb(94, 51, 147) 100%
         );
         font-size: 55px;
         font-weight: bold;
         text-transform: uppercase;
         font-weight: lighter;
         -webkit-text-fill-color: transparent;
         margin-bottom: 10px;
         -webkit-background-clip: text;
         line-height: 45px;
         }
         .adList {
         list-style: none;
         }
         .adList li {
         font-size: 16px;
        font-family: "Open Sans";
        color: rgb(43, 43, 43);
        /* text-transform: uppercase; */
        position: relative;
        font-weight: 500;
        margin-bottom: 10px;
        line-height: 1;
        line-height: 24px;
        display: flex;
        align-items: baseline;
         }
         .adList li::before {
         display: inline-block;
         position: relative;
         line-height: 14px;
         margin-bottom: 1px;
         margin-right: 15px;
         content: "";
         width: 10px;
         height: 10px;
         border-radius: 50%;
         background-image: linear-gradient(0deg, rgb(12 127 212) 0%, rgb(94, 51, 147) 100%);
         }
         .adBtn {
            position: relative;
            top: 0;
            height: auto;
            width: auto;
            padding-left: 10px;
            background-image: linear-gradient(90deg, rgb(12 127 212) 0%, rgb(94, 51, 147) 100%);
            font-size: 16px;
            font-family: "Montserrat";
            color: rgb(255, 255, 255);
            font-weight: 500;
            text-transform: capitalize;
            border: 0;
            cursor: pointer;
            display: inline-block;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 100px;
            margin-top: 10px;
         }
         .adContenttop{
            padding: 0;
            background-color: #0c7fd4;
         }
         .adContenttop h4{
            color: #fff;
            text-align: center;
            padding: 8px 0;
            font-size: 20px;
            text-transform: uppercase;
            font-weight: lighter;
            margin: 0;
         }
      </style>
   </head>
   <body>
      <div class="adBox">
        <article class="adContenttop">
            <h4 id="value_propsition_1" style="transform: translateX(0px); opacity: 1;"><?=$ad['value_propsition_1'];?></h4>
        </article>
         <div class="AdImg">
           <img id="logo" src="<?=$ad['logo']?base_url('documents/logo/'.$ad['logo']):'https://via.placeholder.com/100x100?text=LUX';?>" alt="<?=$ad['name'];?>" class="logo">
         </div>
         <article class="adContent">            
            <h4 id="value_propsition_2"  style="transform: translateX(0px); opacity: 1;"><?=$ad['value_propsition_2'];?></h4>
            <h4 id="value_propsition_3"  style="transform: translateX(0px); opacity: 1;"><?=$ad['value_propsition_3'];?></h4>
            <ul class="adList">
               <li id="product_service_desc_1"><?=$ad['product_service_desc_1'];?></li>
               <li id="product_service_desc_2"><?=$ad['product_service_desc_2'];?></li>
            </ul>
            <a id="call_name" href="javascript:void(0)" class="adBtn"><?=$ad['call_name'];?></a>
         </article>         
      </div>
      <?php $this->load->view('frontend/footer_script',$ad); ?>
   </body>
</html>