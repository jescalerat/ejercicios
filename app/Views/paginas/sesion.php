<?= $this->extend('templates/default') ?>

<?= $this->section('content') ?>
<br/>
<br/>
<br/>
<form class="col">
    	<div class="row">
    		<div class="col" id="metricas">
    			<h1 class="text-center"><?= lang('Traductor.sesionTitulo') ?></h1>
				<h2 class="text-center"><?= $fechasesion ?></h2>
    		</div>
    	</div>
</form>

<form class="form-horizontal" role="form" method="post" action="<?= site_url('sesion/actualizar') ?>">
	<input id="fecha" name="fecha" type="hidden" value="<?= $fechasesion ?>" />
<?php		
		if ($sesionCorrecto != null){
?>
			<form class="col">
				<div class="row">
					<div class="col" id="respuestas">
						<p class="text-center text-info"><?= cambiarAcentos($sesionCorrecto) ?></p>
					</div>
				</div>
			</form>
<?php		
		}
?>
	<div class="container">
		<table class="table">
			<thead class="thead-dark">
				<tr>
					<th><?= lang('Traductor.sesionVideo') ?></th>
					<th><?= lang('Traductor.sesionEjercicio') ?></th>
					<th><?= lang('Traductor.sesionSeries') ?></th>
					<th><?= lang('Traductor.sesionRepeticiones') ?></th>
					<th><?= lang('Traductor.sesionDescanso') ?></th>
					<th><?= lang('Traductor.sesionRepeticionesT') ?></th>
					<th><?= lang('Traductor.sesionKilos') ?></th>
					<th><?= lang('Traductor.sesionSeriesEjec') ?></th>
				</tr>
			</thead>
<?php
		$contadorCalentamiento = 0;
		$contadorEjercicio = 0;
		$contadorCardioAmrap = 0;
		$idSesion = 0;
		foreach ($listaSesiones as $row)
		{
			if ($row->IdBloque != null){	
				$repeticionesSegundos = $row->RepeticionesDe." - ".$row->RepeticionesA;
				$idSesionEjercicio = $row->IdSesion."-".$row->IdEjercicio;
				if ($row->RepeticionesDe == 0){
					$repeticionesSegundos = $row->Segundos;
				}
				if ($idSesion != $row->IdSesion){
					$contadorCalentamiento = 0;
					$contadorEjercicio = 0;
					$contadorCardioAmrap = 0;
					$idSesion = $row->IdSesion;
?>					
					<tr class="table-success">
						<td colspan="8" class="text-center"> <?= strtoupper($row->DescripcionBloque) ?> </td>
					</tr>
<?php
				}
				if (($row->Tipo == 'Cardio' || $row->Tipo == 'Amrap') && $contadorCardioAmrap == 0){	
?>
					<tr class="table-info">
						<td colspan="8"><?= lang('Traductor.sesionTpEjerAmrap') ?></td>
					</tr>
					<tr class="table-warning">
						<td colspan="8"> <?= $row->Instrucciones ?> </td>
					</tr>
<?php
					$contadorCardioAmrap = 1;
				} //if ($row->Tipo != 'Cardio' || $row->Tipo != 'Amrap'){	
				else if ($row->Tipo == 'Calentamiento' && $contadorCalentamiento == 0){	
?>
					<tr class="table-info">
						<td colspan="8"><?= lang('Traductor.sesionTpEjerCalenta') ?></td>
					</tr>
<?php
					$contadorCalentamiento = 1;
				} //else if ($row->Tipo == 'Calentamiento' && $contadorCardioAmrap == 0){	
				else if ($row->Tipo == 'Ejercicio' && $contadorEjercicio == 0){	
?>
					<tr class="table-info">
						<td colspan="8"><?= lang('Traductor.sesionTpEjerEjerci') ?></td>
					</tr>
<?php
					$contadorEjercicio = 1;
				} //else if ($row->Tipo == 'Calentamiento' && $contadorCardioAmrap == 0){	
?>
				<tr>
					<td>
						<a href="<?= $row->Video ?>" target="_blank"><?= lang('Traductor.sesionVideo') ?></a>
					</td>
					<td><?= $row->Ejercicio ?></td>
					<td class="text-center"><?= $row->Series ?></td>
					<td class="text-center"><?= $repeticionesSegundos ?></td>
					<td class="text-center"><?= $row->DescansoSegundos ?></td>
					<td class="text-center"><input type="text" class="form-control" id="idRepe<?= $idSesionEjercicio ?>" name="idRepe<?= $idSesionEjercicio ?>" aria-describedby="basic-addon3" value="<?= $row->Repeticiones ?>"></td>
					<td class="text-center"><input type="text" class="form-control" id="idKilo<?= $idSesionEjercicio ?>" name="idKilo<?= $idSesionEjercicio ?>" aria-describedby="basic-addon3" value="<?= $row->Kilos ?>"></td>
					<td class="text-center">
<?php
						if ($row->Series != null){
							for ($i = 0; $i < $row->Series; $i++) {
?>
								<input type="checkbox" id="inlineCheckbox1" value="option1">
<?php
							}
						}
?>
					</td>
				</tr>
<?php 				
			} //if ($row->IdBloque != null){
		}
?>
		</table>
	</div>

	<div class="form-group">
		<div class="col">
			<p class="text-center"><button type="submit" class="btn btn-default"><?= cambiarAcentos(lang('Traductor.sesionenviar')) ?></button></p>
		</div>
	</div>
	
</form>


<?= $this->endSection() ?>