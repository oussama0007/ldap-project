<?php
$user = $_GET['user'];
?>

<!DOCTYPE html>
<html lang="ca">
<head>
<meta charset="UTF-8">
<title>Accés correcte</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="login-box">
<h1>Benvingut</h1>
<p>Autenticació correcta.</p>
<p>Usuari connectat: <?php echo htmlspecialchars($user); ?></p>
<a href="index.html">Tancar sessió</a>
</div>

</body>
</html>
