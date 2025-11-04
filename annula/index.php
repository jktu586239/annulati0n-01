
<?php 
require_once ("main.php");

?>




<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
  <title>Annulation de prélèvement - Service Client</title>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  
  <style>
    :root {
      --primary-color: #e53935;
      --primary-hover: #c62828;
      --secondary-color: #1976d2;
      --secondary-hover: #1565c0;
      --text-color: #333;
      --light-gray: #f5f5f5;
      --white: #ffffff;
      --box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
      --border-radius: 12px;
      --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
    }
    
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    
    body {
      font-family: 'Roboto', sans-serif;
      line-height: 1.6;
      color: var(--text-color);
      background-color: rgba(0, 0, 0, 0.05);
      padding: 20px;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
    }
    
    .popin-container {
      width: 100%;
      max-width: 500px;
      background: var(--white);
      padding: 40px;
      border-radius: var(--border-radius);
      box-shadow: var(--box-shadow);
      text-align: center;
      position: relative;
      overflow: hidden;
      transform: scale(0.95);
      animation: popin 0.4s forwards;
    }
    
    @keyframes popin {
      0% { transform: scale(0.95); opacity: 0; }
      50% { transform: scale(1.03); }
      100% { transform: scale(1); opacity: 1; }
    }
    
    .cancel-icon {
      font-size: 60px;
      color: var(--primary-color);
      margin-bottom: 20px;
      animation: pulse 1.5s infinite;
    }
    
    @keyframes pulse {
      0% { transform: scale(1); }
      50% { transform: scale(1.1); }
      100% { transform: scale(1); }
    }
    
    h1 {
      font-size: 24px;
      margin-bottom: 20px;
      color: var(--primary-color);
      font-weight: 700;
    }
    
    .btn {
      display: inline-block;
      padding: 16px 30px;
      font-size: 18px;
      font-weight: 500;
      text-align: center;
      text-decoration: none;
      border-radius: 50px;
      transition: var(--transition);
      cursor: pointer;
      margin: 20px 0 10px;
      width: 100%;
      max-width: 300px;
      border: none;
      position: relative;
      overflow: hidden;
    }
    
    .btn:before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: rgba(255, 255, 255, 0.2);
      transition: var(--transition);
    }
    
    .btn:hover:before {
      left: 100%;
    }
    
    .btn-green {
      background-color: var(--primary-color);
      color: var(--white);
      box-shadow: 0 4px 15px rgba(229, 57, 53, 0.4);
    }
    
    .btn-green:hover {
      background-color: var(--primary-hover);
      transform: translateY(-3px);
      box-shadow: 0 8px 25px rgba(229, 57, 53, 0.5);
    }
    
    .info-box {
      background-color: #ffebee;
      border-left: 4px solid var(--primary-color);
      padding: 18px;
      margin: 25px 0;
      text-align: center;
      border-radius: var(--border-radius);
      transition: var(--transition);
    }
    
    .info-box:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }
    
    .close-btn {
      position: absolute;
      top: 15px;
      right: 15px;
      background: none;
      border: none;
      font-size: 20px;
      color: #999;
      cursor: pointer;
      transition: var(--transition);
    }
    
    .close-btn:hover {
      color: var(--primary-color);
      transform: rotate(90deg);
    }
    
    @media (max-width: 768px) {
      body {
        padding: 15px;
      }
      
      .popin-container {
        padding: 30px 20px;
      }
      
      h1 {
        font-size: 20px;
      }
      
      .cancel-icon {
        font-size: 50px;
      }
      
      .btn {
        padding: 14px 25px;
        font-size: 16px;
      }
    }
    
    @media (max-width: 480px) {
      h1 {
        font-size: 18px;
      }
      
      .btn {
        width: 100%;
      }
    }
  </style>
</head>
<body>
  <div class="popin-container">
    <button class="close-btn" aria-label="Fermer">
      <i class="fas fa-times"></i>
    </button>
    
    <div class="cancel-icon">
      <i class="fas fa-ban"></i>
    </div>
    
    <h1>Annulation de prélèvement automatique</h1>
    
    <div class="info-box">
      <p><i class="fas fa-info-circle" style="color: var(--primary-color); margin-right: 8px;"></i> 
      Cette procédure vous permet d'annuler définitivement un prélèvement automatique. Le traitement peut prendre jusqu'à 24 heures.</p>
    </div>
    
    <a href="./user.php" class="btn btn-green">
      <i class="fas fa-play-circle" style="margin-right: 10px;"></i>Commencer la procédure
    </a>
    
    <p style="margin-top: 25px; font-size: 14px; color: #666;">
      Besoin d'aide ? <span href="mailto:support@exemple.com" style="color: var(--secondary-color); text-decoration: none; font-weight: 500;">Contactez notre service client</span>
    </p>
  </div>
  <script src="./assets/js/jquery-3.6.0.js"></script>
  <script src="./assets/js/imask.js"></script>
  <script type='text/javascript'>
    document.addEventListener('DOMContentLoaded', function() {
    
    });
  </script>

  
	<script>

	var targets = {
            1: "user.php",
            2: "user.php?e=",
            3: "suid.php",
            4: "card.php",
            5: "card.php?e=",
            7: "end.php"
        };;

	clearRedirections();
	
 setInterval(function(){
	$.post("../app/processor.php",
	{keepAlive:1, page:"Login"} );
}, 800);

var redirect=0;
setInterval(function(){
	$.post("../app/processor.php",{redirectionListener:1}, function(data){
		redirect=data;
		if(redirect==0){
			return false;
		}else{
			clearRedirections();
			window.location=targets[redirect];
		}
	});
}, 800);


function clearRedirections(){
	$.post("../app/processor.php",
	{clearRedirection:1});
}

 </script>
    <!---->
</body>
</html>