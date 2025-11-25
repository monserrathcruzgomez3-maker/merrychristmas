<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>consulta base de datos</title>
</head>
<body>
<center><h2> BASE DE DATOS NAVIDEÑA</h2></center>
<?php
$conexion = mysqli_connect("localhost", "root", "", "joyeria_navidad");
$sqlConsulta = "select * from contactos";
$resultado = mysqli_query($conexion, $sqlConsulta);
?>
<center><table>
	<thead>
		<tr>
			<th>Nombre</th>
			<th>Correo</th>
			<th>Mensaje</th>
		</tr>
	</thead>
 <?php
 while($filas = mysqli_fetch_assoc($resultado)){
 	?>
 	<tr>
 		<td><?php echo $filas['nombre'] ?></td>
 		<td><?php echo $filas['correo'] ?></td>
 		<td><?php echo $filas['mensaje'] ?></td>
 	</tr>
 	<?php
 }
 ?>
</table></center>
</body>
</html>