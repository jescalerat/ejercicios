<?= $this->extend('templates/default') ?>

<?= $this->section('content') ?>
<br/>
<br/>
<br/>
<form class="col">
    	<div class="row">
    		<div class="col" id="municipio">
    			<h1 class="text-center"><?= cambiarAcentos(lang('Traductor.nutricionTitulo')) ?></h1>
    		</div>
    	</div>
</form>

<form name="cambiar_boton" method="post">
	<div class="container">
		<div class="row">
    		<div class="col" id="desayuno">
    			<h3 class="text-center"><?= cambiarAcentos(lang('Traductor.nutricionDesayuno')) ?></h3>
    		</div>
    	</div>	

		<ul class="nav nav-tabs" id="myTab" role="tablist">
<?php			
			$idOpcionDesayuno = 0;
			$seleccionado = "true";
			$primerTab = 0;
			for ($i = 1; $i <= $cuentaDesayunos; $i++) {
					$idTab = "desayuno".$i."-tab";
					$href = "#desayuno".$i;
					$control = "desayuno".$i;
?>
				<li class="nav-item">
<?php
					if ($primerTab == 0){					
?>
						<a class="nav-link active" id="<?= $idTab ?>" data-toggle="tab" href="<?= $href ?>" role="tab" aria-controls="<?= $control ?>" aria-selected="<?= $seleccionado ?>"><?= cambiarAcentos(lang('Traductor.nutricionOpcion')) ?> <?= $i ?></a>
<?php
					} else {
?>
						<a class="nav-link" id="<?= $idTab ?>" data-toggle="tab" href="<?= $href ?>" role="tab" aria-controls="<?= $control ?>" aria-selected="<?= $seleccionado ?>"><?= cambiarAcentos(lang('Traductor.nutricionOpcion')) ?> <?= $i ?></a>
<?php
					} 
					$primerTab = 1;
?>
				</li>
<?php
				$seleccionado = "false";
			}

?>
		</ul>
		
		<div class="tab-content" id="myTabContentDesayuno">
<?php			
			$idOpcionDesayuno = 0;
			$primerPaso = 0;
			$primerTab = 0;
			for ($i = 1; $i <= $cuentaDesayunos; $i++) {
					if ($primerPaso == 1){
						echo "</div>";						
						echo "</div>";
						echo "</div>";
					}
					$primerPaso = 1;
					$idTab = "desayuno".$i."-tab";
					$href = "desayuno".$i;
					if ($primerTab == 0){
?>
							<div class="tab-pane fade show active" id="<?= $href ?>" role="tabpanel" aria-labelledby="<?= $idTab ?>">
<?php
					} else 	{
?>
							<div class="tab-pane fade" id="<?= $href ?>" role="tabpanel" aria-labelledby="<?= $idTab ?>">
<?php
					} 
					$primerTab = 1;
?>
								<div class="row">
									<div class="col">
									<?php include("inc_nutricion_desayuno.php"); ?>
									
<?php
			}
?>

								</div>
							</div>
						</div>
					</div>
	</div>

	
	<div class="container">
		<div class="row">
    		<div class="col" id="comida">
    			<h3 class="text-center"><?= cambiarAcentos(lang('Traductor.nutricionComida')) ?></h3>
    		</div>
    	</div>	

		<ul class="nav nav-tabs" id="myTab" role="tablist">
<?php			
			$idOpcionDesayuno = 0;
			$seleccionado = "true";
			$primerTab = 0;
			for ($i = 1; $i <= $cuentaComidas; $i++) {
					$idTab = "comida".$i."-tab";
					$href = "#comida".$i;
					$control = "comida".$i;
?>
				<li class="nav-item">
<?php
					if ($primerTab == 0){					
?>
						<a class="nav-link active" id="<?= $idTab ?>" data-toggle="tab" href="<?= $href ?>" role="tab" aria-controls="<?= $control ?>" aria-selected="<?= $seleccionado ?>"><?= cambiarAcentos(lang('Traductor.nutricionOpcion')) ?> <?= $i ?></a>
<?php
					} else {
?>
						<a class="nav-link" id="<?= $idTab ?>" data-toggle="tab" href="<?= $href ?>" role="tab" aria-controls="<?= $control ?>" aria-selected="<?= $seleccionado ?>"><?= cambiarAcentos(lang('Traductor.nutricionOpcion')) ?> <?= $i ?></a>
<?php
					} 
					$primerTab = 1;
?>
				</li>
<?php
				$seleccionado = "false";
			}

?>
		</ul>
		
		<div class="tab-content" id="myTabContentComida">
<?php			
			$idOpcionDesayuno = 0;
			$primerPaso = 0;
			$primerTab = 0;
			for ($i = 1; $i <= $cuentaComidas; $i++) {
					if ($primerPaso == 1){
						echo "</div>";						
						echo "</div>";
						echo "</div>";
					}
					$primerPaso = 1;
					$idTab = "comida".$i."-tab";
					$href = "comida".$i;
					if ($primerTab == 0){
?>
							<div class="tab-pane fade show active" id="<?= $href ?>" role="tabpanel" aria-labelledby="<?= $idTab ?>">
<?php
					} else 	{
?>
							<div class="tab-pane fade" id="<?= $href ?>" role="tabpanel" aria-labelledby="<?= $idTab ?>">
<?php
					} 
					$primerTab = 1;
?>
								<div class="row">
									<div class="col">
									<?php include("inc_nutricion_comida.php"); ?>
									
<?php
			}
?>

								</div>
							</div>
						</div>
					</div>
	</div>

	<div class="container">
		<div class="row">
    		<div class="col" id="cena">
    			<h3 class="text-center"><?= cambiarAcentos(lang('Traductor.nutricionCena')) ?></h3>
    		</div>
    	</div>	

		<ul class="nav nav-tabs" id="myTab" role="tablist">
<?php			
			$idOpcionDesayuno = 0;
			$seleccionado = "true";
			$primerTab = 0;
			for ($i = 1; $i <= $cuentaCenas; $i++) {
					$idTab = "cena".$i."-tab";
					$href = "#cena".$i;
					$control = "cena".$i;
?>
				<li class="nav-item">
<?php
					if ($primerTab == 0){					
?>
						<a class="nav-link active" id="<?= $idTab ?>" data-toggle="tab" href="<?= $href ?>" role="tab" aria-controls="<?= $control ?>" aria-selected="<?= $seleccionado ?>"><?= cambiarAcentos(lang('Traductor.nutricionOpcion')) ?> <?= $i ?></a>
<?php
					} else {
?>
						<a class="nav-link" id="<?= $idTab ?>" data-toggle="tab" href="<?= $href ?>" role="tab" aria-controls="<?= $control ?>" aria-selected="<?= $seleccionado ?>"><?= cambiarAcentos(lang('Traductor.nutricionOpcion')) ?> <?= $i ?></a>
<?php
					} 
					$primerTab = 1;
?>
				</li>
<?php
				$seleccionado = "false";
			}

?>
		</ul>
		
		<div class="tab-content" id="myTabContentCena">
<?php			
			$idOpcionDesayuno = 0;
			$primerPaso = 0;
			$primerTab = 0;
			for ($i = 1; $i <= $cuentaCenas; $i++) {
					if ($primerPaso == 1){
						echo "</div>";						
						echo "</div>";
						echo "</div>";
					}
					$primerPaso = 1;
					$idTab = "cena".$i."-tab";
					$href = "cena".$i;
					if ($primerTab == 0){
?>
							<div class="tab-pane fade show active" id="<?= $href ?>" role="tabpanel" aria-labelledby="<?= $idTab ?>">
<?php
					} else 	{
?>
							<div class="tab-pane fade" id="<?= $href ?>" role="tabpanel" aria-labelledby="<?= $idTab ?>">
<?php
					} 
					$primerTab = 1;
?>
								<div class="row">
									<div class="col">
									<?php include("inc_nutricion_cena.php"); ?>
									
<?php
			}
?>

								</div>
							</div>
						</div>
					</div>
	</div>

	
</form>



<?= $this->endSection() ?>