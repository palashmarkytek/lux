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
         width: 100%;
         height: auto;
         background-color: rgb(12 127 212 / 12%);
         background-image: url(../../assets/img/layers.png);
         background-position: center center;
         background-size: 100% 100%;
         position: relative;
         font-family: "Bebas Neue";
         overflow: hidden;
         display: flex;
         justify-content: space-between;
         flex-wrap: nowrap;
         align-items: center;
         border-radius: 10px;
         }
         .addmain{
         display: flex;
         align-items: center;
         justify-content: flex-end;
         }
         .AdImg {
         width: 150px;
         height: 100%;
         margin: 15px 10px;
         object-fit: contain;
         }
         .AdImg img {
         width: 100%;
         height: 100%;
         object-fit: contain;
         object-position: 0;
         height: auto;
         border-radius: 10px;
         }
         .adContent {
         display: flex;
         justify-content: space-between;
         height: 100%;
         }
         .adContent * {
         margin: 0;
         padding: 0;
         }
         .AdNiche {
         display: grid;
         align-content: center;
         }
         .adContent h4 {
         font-size: 20px;
         color: rgb(12 127 212);
         text-transform: uppercase;
         font-weight: lighter;
         }
         .adContent h1 {
         font-size: 20px;
         font-weight: bold;
         text-transform: uppercase;
         font-weight: lighter;
         line-height: 32px;
         color: #000;
         }
         .adList {
         list-style: none;
         width: auto;
         height: 100%;
         display: flex;
         flex-direction: column;
         padding: 0;
         justify-content: center;
         }
         .adList li {
         font-size: 13px;
         font-family: "Open Sans";
         color: rgb(43, 43, 43);
         text-transform: uppercase;
         position: relative;
         font-weight: 600;
         line-height: 1;
         margin: 2.5px 0;
         }
         .adList li::before {
         display: inline-block;
         position: relative;
         line-height: 14px;
         margin-bottom: 1px;
         margin-right: 10px;
         content: "";
         width: 8px;
         height: 8px;
         border-radius: 50%;
         background-image: linear-gradient(90deg, rgb(12 127 212) 0%, rgb(94, 51, 147) 100%);
         }
         .adBtn {
         position: relative;
         width: auto;
         height: auto;
         font-size: 15px;
         font-family: "Montserrat";
         color: rgb(255, 255, 255);
         font-weight: bold;
         text-transform: capitalize;
         text-shadow: -0.781px 1.841px 0px rgba(35, 31, 32, 0.24);
         border: 0;
         cursor: pointer;
         background-color: #0c7fd4;
         justify-content: center;
         padding: 10px 20px;
         text-align: center;
         text-decoration: none;
         margin-right: 10px;
         border-radius: 100px;
         white-space: nowrap;
         }
         iframe{
            border: none;
         }
      </style>
   </head>
   <body>
      <div class="adBox">
         <div class="addmain">
            <div class="AdImg">
               <img id="logo" src="<?=$ad['logo']?base_url('documents/logo/'.$ad['logo']):'https://via.placeholder.com/100x100?text=LUX';?>" alt="<?=$ad['name'];?>" class="logo">
            </div>
            <article class="adContent">
               <div class="AdNiche">
                  <h4 style="transform: translateX(0px); opacity: 1;" id="value_propsition_1"><?=$ad['value_propsition_1'];?></h4>
                  <h1 style="transform: translateX(0px); opacity: 1;" id="value_propsition_2"><?=$ad['value_propsition_2'];?></h1>
                  <ul class="adList">
                     <li id="value_propsition_3"><?=$ad['value_propsition_3'];?></li>
                     <li id="product_service_desc_1" ><?=$ad['product_service_desc_1'];?></li>
                     <li id="product_service_desc_2"><?=$ad['product_service_desc_2'];?></li>
                  </ul>
               </div>
            </article>
         </div>
         <a id="call_name" href="javascript:void(0)" class="adBtn"><?=$ad['call_name'];?></a>
      </div>
      <?php $this->load->view('frontend/footer_script',$ad); ?>
   </body>
</html>