<?php
    session_start();
?> 
<html>
<head>
    <meta charset="UTF-8">
	<title>Sesion</title>
    <link rel="stylesheet" href="../../equipo.css" />
</head>
<body>
<?php
    if (isset($_SESSION['nomusu'])){
        $nomusu = $_SESSION['nomusu'];
        /* if (isset($_SESSION['cparis'])) $cparis = $_SESSION['cparis']; else $cparis = 0;
        if (isset($_SESSION['croma'])) $croma = $_SESSION['croma']; else $croma = 0;
        if (isset($_SESSION['cberlin'])) $cberlin = $_SESSION['cberlin']; else $cberlin = 0; */
        $cparis = $_SESSION['cparis'] ?? 0;
        $croma = $_SESSION['croma'] ?? 0;
        $cberlin = $_SESSION['cberlin'] ?? 0;
        ?>
        <h1>HOME SWEET HOME 🏠</h1>
        <label> Hola <?= $nomusu ?>, ha finalizado tu viaje</label><br>
        <label>Has realizado <?= ($cparis+$croma+$cberlin+1) ?> vuelos (contando la vuelta):</label>
        <ul>
            <li>Has visitado Paris <?= $cparis ?> veces.</li>
            <li>Has visitado Roma <?= $croma ?> veces.</li>
            <li>Has visitado Berlin <?= $cberlin ?> veces.</li>
        </ul>    
    <?php
        unset($_SESSION['nomusu']);
        unset($_SESSION['cparis']);
        unset($_SESSION['croma']);
        unset($_SESSION['cberlin']);
    } else if (isset($_POST['nomusu'])){
        $nomusu = $_POST['nomusu'];
        $_SESSION['nomusu'] = $nomusu;
        $_SESSION['cparis'] = $_SESSION['croma'] = $_SESSION['cberlin'] = 0;
        ?>
        <h1>Empieza tu viaje 🛩️</h1>
        <label> Hola <?= $nomusu ?>, ¿a donde quieres ir?</label><br>
        <a href="paris.php">Paris</a>&nbsp&nbsp<a href="roma.php">Roma</a>&nbsp&nbsp<a href="berlin.php">Berlin</a>
    <?php
    } else {
    ?>
        <h1>Empieza tu viaje 🛩️</h1>
        <form action="santander.php" method="POST">
            <label> Introduce tu nombre: </label><input type="text" name ="nomusu" default="Anonimo" required><br></input>
            <input type="submit" name="Enviar"></input>
        <form>            
 <?php    
}
?>
</body>
</html>