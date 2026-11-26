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
        //$cparis = $_SESSION['cparis'] ?? 0;
        //$cparis++;    
        //$_SESSION['cparis'] = $cparis;
        $_SESSION['cparis']++;
        ?>
        <h1>PARIS 🥐</h1>
        <label> Hola <?= $nomusu ?>, ¿A donde quieres ir ahora?</label><br>
        <a href="roma.php">Roma</a>&nbsp&nbsp<a href="berlin.php">Berlin</a>&nbsp&nbsp<a href="santander.php">Santander</a>
    <?php
    } else die ("Se ha caído el avión 🪂");
?>
</body>
</html>