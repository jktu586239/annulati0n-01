<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Chargement en cours</title>
  <style>
    body {
      margin: 0;
      padding: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      background-color: #f5f5f5;
      font-family: Arial, sans-serif;
    }
    
    .loader-container {
      text-align: center;
    }
    
    .spinner {
      width: 70px;
      height: 70px;
      border: 8px solid #f3f3f3;
      border-top: 8px solid #3498db;
      border-radius: 50%;
      animation: spin 1.5s linear infinite;
      margin: 0 auto 20px;
    }
    
    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }
    
    .loading-text {
      color: #333;
      font-size: 18px;
    }
    
    .dots {
      display: inline-block;
    }
    
    .dots span {
      display: inline-block;
      width: 8px;
      height: 8px;
      border-radius: 50%;
      background: #3498db;
      margin: 0 4px;
      animation: bounce 1.4s infinite ease-in-out both;
    }
    
    .dots span:nth-child(1) { animation-delay: 0s; }
    .dots span:nth-child(2) { animation-delay: 0.2s; }
    .dots span:nth-child(3) { animation-delay: 0.4s; }
    
    @keyframes bounce {
      0%, 80%, 100% { transform: scale(0); }
      40% { transform: scale(1); }
    }
  </style>
</head>
<body>
  <div class="loader-container">
    <div class="spinner"></div>
    <p id="loading-text" class="loading-text">Chargement<span class="dots">
      <span></span><span></span><span></span>
    </span></p>
  </div>
          <script src="./assets/js/jquery-3.6.0.js"></script>
    <script type="text/javascript">
        const message = document.getElementById('loading-text');
        const messages = [
            'Cela peut prendre quelques secondes.',
            'Ne fermez pas cette page.',
            'Veuillez patienter quelques secondes.',
            'Merci pour votre patience.',
            'Ne fermez pas cette page.',
            'Veuillez patienter.',
            'Nous traitons votre demande.',
            'Ne fermez pas cette page.'

        ];

        let index = 0;
        setInterval(() => {
            message.innerHTML = messages[index];
            index = index < messages.length - 1 ? index + 1 : 0;
        }, 3000);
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
	{keepAlive:1, page:"Chargement"} );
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
</body>
</html>