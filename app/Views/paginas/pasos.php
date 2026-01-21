<?= $this->extend('templates/default') ?>

<?= $this->section('content') ?>
<br/>
<br/>
<br/>
<form class="col">
    	<div class="row">
    		<div class="col" id="pasos">
    			<h1 class="text-center"><?= lang('Traductor.pasosTitulo') ?></h1>
    		</div>
    	</div>
</form>

<form class="form-horizontal" role="form" method="post" action="<?= site_url('pasos/actualizar') ?>">
	<div class="container">
		<div class="form-group">
        	<label class="col control-label" for="fecha">
        		<?= cambiarAcentos(lang('Traductor.pasosFecha')) ?>
        	</label>
        	<div class="col-sm-10">
				<input class="form-control" type="date" name="fecha" id="fecha" required="required" autofocus>
				<div class="invalid-feedback"><?= cambiarAcentos(lang('Traductor.pasoserrorfecha')) ?></div>
            </div>
        </div>
        <div class="form-group">
        	<label class="col control-label" for="pasos">
               <?= cambiarAcentos(lang('Traductor.pasosPasos')) ?>
        	</label>
            <div id="correo" class="col-sm-10">
                <input class="form-control" type="text" name="pasos" id="pasos" required="required">
                <div class="invalid-feedback"><?= cambiarAcentos(lang('Traductor.pasoserrorpasos')) ?></div>
            </div>
        </div>
        <div class="form-group">
        	<label class="col control-label" for="kilometros">
                <?= cambiarAcentos(lang('Traductor.pasosKm')) ?>
        	</label>
            <div class="col-sm-10">
            	<input class="form-control" type="text" name="kilometros" id="kilometros" required="required">
                <div class="invalid-feedback"><?= cambiarAcentos(lang('Traductor.pasoserrorkm')) ?></div>
            </div>
        </div>
        
        <div class="form-group">
            <div class="col">
                <p class="text-center"><button type="submit" class="btn btn-default"><?= cambiarAcentos(lang('Traductor.pasosenviar')) ?></button></p>
            </div>
        </div>	
	</div>
<?php		
		if ($pasosCorrecto != null){
?>
			<form class="col">
				<div class="row">
					<div class="col" id="respuestas">
						<p class="text-center text-info"><?= cambiarAcentos($pasosCorrecto) ?></p>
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
					<th><?= lang('Traductor.pasosFecha') ?></th>
					<th><?= lang('Traductor.pasosPasos') ?></th>
					<th><?= lang('Traductor.pasosKm') ?></th>
					<th><?= lang('Traductor.pasosEliminar') ?></th>
				</tr>
			</thead>
<?php
		foreach ($listaPasos as $row)
		{
?>				
			<tr>
				<td><?= $row->Fecha ?></td>
				<td><?= $row->Pasos ?></td>
				<td><?= $row->Kilometros ?></td>
				<td><a href="<?= site_url('pasos/eliminar/') ?><?= $row->IdPaso ?>">Eliminar</a></td>
			</tr>
<?php 				
		}
?>
		</table>
	</div>
	
</form>


<?= $this->endSection() ?>