<?php
	$primerPaso = 0;
	foreach ($listaDesayunos as $row){
		if ($i == $row->Opcion){
			if ($primerPaso == 0){
?>
	<table class="table">
				<thead class="thead-dark">
					<tr>
						<th><?= lang('Traductor.nutricionProducto') ?></th>
						<th><?= lang('Traductor.nutricionCantidad') ?></th>
					</tr>
				</thead>
<?php				
			} //if ($primerPaso == 0){
			$primerPaso  = 1;
?>
				<tr>
					<td><?= $row->Nutricion ?></td>
					<td><?= $row->Gramos ?></td>
				</tr>
<?php			
		}
	}
?>
	</table>

