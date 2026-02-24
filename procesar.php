<?php
function limpiar($dato){
    return htmlspecialchars(trim($dato));
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Resultados</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="styles.css">
</head>
<body>

<div class="container py-4">
<div class="card p-4 shadow animate">

<h2 class="text-success text-center">
<i class="bi bi-check-circle"></i> Datos Recibidos
</h2>

<?php
foreach($_POST as $key => $value){
    echo "<div class='alert alert-info'>";
    echo "<strong>$key:</strong> ";
    
    if(is_array($value)){
        echo implode(", ", array_map("limpiar",$value));
    } else {
        echo limpiar($value);
    }
    echo "</div>";
}
?>

<div class="text-center">
<a href="index.php" class="btn btn-outline-primary">
<i class="bi bi-arrow-left"></i> Volver
</a>
</div>

</div>
</div>

</body>
</html>