<?php
    session_start();
?> 
<html>
<head>
    <meta charset="UTF-8">
	<title>Roma</title>
    <link rel="stylesheet" href="../../equipo.css" />
</head>
<body>
<?php
    if (isset($_SESSION['nomusu'])){
        $nomusu = $_SESSION['nomusu'];
       // if (isset($_SESSION['croma'])) $croma = $_SESSION['croma']; else $croma = 0;
        $_SESSION['croma']++;
        ?>
        <h1>ROMA 🍕</h1>
        <label> Hola <?= $nomusu ?>, ¿A donde quieres ir ahora?</label><br>
        <a href="paris.php">Paris</a>&nbsp&nbsp<a href="berlin.php">Berlin</a>&nbsp&nbsp<a href="santander.php">Santander</a>
    <?php
    } else die ("Se ha caído el avión 🪂");
?>
</body>
</html>