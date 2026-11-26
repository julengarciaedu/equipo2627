<?php
    session_start();
?> 
<html>
<head>
    <meta charset="UTF-8">
	<title>Berlin</title>
    <link rel="stylesheet" href="../../equipo.css" />
</head>
<body>
<?php
    if (isset($_SESSION['nomusu'])){
        $nomusu = $_SESSION['nomusu'];
        //$cberlin = $_SESSION['cberlin'] ?? 0;
        $_SESSION['cberlin']++; // = ++$cberlin;
        ?>
        <h1>BERLIN 🌭</h1>
        <label> Hola <?= $nomusu ?>, ¿A donde quieres ir ahora?</label><br>
        <a href="roma.php">Roma</a>&nbsp&nbsp<a href="santander.php">Santander</a>&nbsp&nbsp<a href="paris.php">Paris</a>
    <?php
    } else die ("Se ha caído el avión 🪂");
?>
</body>
</html>