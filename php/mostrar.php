<?php 

	$conexion=mysqli_connect('localhost','root','','inventario');

 ?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tabla con CSS</title>
    <link rel="stylesheet" href="../css/style_mostrar.css"> <!-- Enlazar el archivo CSS -->
</head>
<body>

<table class="tabla_resultados">
        <thead>
            <tr>
				<th>Codigo</th>	
				<th>Objeto</th>
				<th>Cantidad</th>
				<th>Estado</th>
				<th>Ubicación</th>
				<th>Zona Colegio</th>	
			</tr>
		</thead>
		
		<tbody>
		
		<?php 
		
		$sql="SELECT * from articulos";
		$result=mysqli_query($conexion,$sql);

		while($mostrar=mysqli_fetch_array($result)){
		 ?>

		<tr>
			<td><?php echo $mostrar['codigo_interno'] ?></td>
			<td><?php echo $mostrar['objeto'] ?></td>
			<td><?php echo $mostrar['cantidad'] ?></td>
			<td><?php echo $mostrar['estado'] ?></td>
			<td><?php echo $mostrar['ubicacion'] ?></td>
			<td><?php echo $mostrar['zona'] ?></td>
		</tr>
	<?php 
	}
	 ?>
	 	</tbody>
	</table>

</body>
</html>