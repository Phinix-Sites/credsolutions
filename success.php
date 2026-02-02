<?php
if (!isset($_GET['session_id'])) {
    header("Location: index.html");
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Paiement confirmé</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Google Ads (mantenha o seu ID aqui) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=AW-17552739437"></script>
<script>
window.dataLayer = window.dataLayer || [];
function gtag(){dataLayer.push(arguments);}
gtag('js', new Date());
gtag('event', 'conversion', {'send_to': 'AW-17552739437/SEU_ID_DE_CONVERSAO'});
</script>

<!-- Tailwind CSS -->
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-gradient-to-br from-green-50 to-blue-50 flex items-center justify-center px-4">

<div class="bg-white max-w-md w-full rounded-2xl shadow-xl p-8 text-center">

  <!-- Ícone -->
  <div class="flex justify-center mb-6">
    <div class="w-16 h-16 rounded-full bg-green-100 flex items-center justify-center">
      <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M5 13l4 4L19 7" />
      </svg>
    </div>
  </div>

  <!-- Título -->
  <h1 class="text-2xl font-bold text-green-600 mb-4">
    Paiement confirmé
  </h1>

  <!-- Texto -->
  <p class="text-gray-700 text-lg mb-6 leading-relaxed">
    Merci pour votre confiance.<br>
    Notre équipe <strong>Cred Solutions</strong> vous contactera sous
    <strong>24 heures</strong> afin de demander les documents nécessaires.
  </p>

  <!-- Caixa info -->
  <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 mb-6 text-sm text-gray-600">
    📩 Veuillez surveiller votre e-mail et votre téléphone.
  </div>

  <!-- Botão -->
  <a href="https://solutionscred.ch"
     class="inline-block w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-xl transition">
    Retour au site
  </a>

</div>

</body>
</html>
