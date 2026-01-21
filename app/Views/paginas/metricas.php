<?= $this->extend('templates/default') ?>

<?= $this->section('content') ?>
<br/>
<br/>
<br/>
<form class="col">
    	<div class="row">
    		<div class="col" id="metricas">
    			<h1 class="text-center"><?= lang('Traductor.metricasTitulo') ?></h1>
    		</div>
    	</div>
</form>

<form class="form-horizontal" role="form" method="post" action="<?= site_url('metricas/actualizar') ?>">
	<div class="container">
		<div class="form-group">
        	<label class="col control-label" for="fecha">
        		<?= cambiarAcentos(lang('Traductor.metricasFecha')) ?>
        	</label>
        	<div class="col-sm-10">
				<input class="form-control" type="date" name="fecha" id="fecha" required="required" autofocus>
				<div class="invalid-feedback"><?= cambiarAcentos(lang('Traductor.metricaserrorfecha')) ?></div>
            </div>
        </div>
        <div class="form-group">
        	<label class="col control-label" for="peso">
               <?= cambiarAcentos(lang('Traductor.metricasPeso')) ?>
        	</label>
            <div id="correo" class="col-sm-10">
                <input class="form-control" type="text" name="peso" id="peso" required="required">
                <div class="invalid-feedback"><?= cambiarAcentos(lang('Traductor.metricaserrorpeso')) ?></div>
            </div>
        </div>
		<div class="form-group">
        	<label class="col control-label" for="pecho">
               <?= cambiarAcentos(lang('Traductor.metricasPecho')) ?>
        	</label>
            <div id="correo" class="col-sm-10">
                <input class="form-control" type="text" name="pecho" id="pecho" required="required">
                <div class="invalid-feedback"><?= cambiarAcentos(lang('Traductor.metricaserrorpecho')) ?></div>
            </div>
        </div>
        <div class="form-group">
        	<label class="col control-label" for="cintura">
                <?= cambiarAcentos(lang('Traductor.metricasCintura')) ?>
        	</label>
            <div class="col-sm-10">
            	<input class="form-control" type="text" name="cintura" id="cintura" required="required">
                <div class="invalid-feedback"><?= cambiarAcentos(lang('Traductor.metricaserrorcintura')) ?></div>
            </div>
        </div>
		<div class="form-group">
        	<label class="col control-label" for="cadera">
                <?= cambiarAcentos(lang('Traductor.metricasCadera')) ?>
        	</label>
            <div class="col-sm-10">
            	<input class="form-control" type="text" name="cadera" id="cadera" required="required">
                <div class="invalid-feedback"><?= cambiarAcentos(lang('Traductor.metricaserrorcadera')) ?></div>
            </div>
        </div>
        
        <div class="form-group">
            <div class="col">
                <p class="text-center"><button type="submit" class="btn btn-default"><?= cambiarAcentos(lang('Traductor.metricasenviar')) ?></button></p>
            </div>
        </div>	
	</div>
<?php		
		if ($metricasCorrecto != null){
?>
			<form class="col">
				<div class="row">
					<div class="col" id="respuestas">
						<p class="text-center text-info"><?= cambiarAcentos($metricasCorrecto) ?></p>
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
					<th><?= lang('Traductor.metricasFecha') ?></th>
					<th><?= lang('Traductor.metricasPeso') ?></th>
					<th><?= lang('Traductor.metricasPecho') ?></th>
					<th><?= lang('Traductor.metricasCintura') ?></th>
					<th><?= lang('Traductor.metricasCadera') ?></th>
					<th><?= lang('Traductor.metricasEliminar') ?></th>
				</tr>
			</thead>
<?php
		foreach ($listaMetricas as $row)
		{
?>				
			<tr>
				<td><?= $row->Fecha ?></td>
				<td><?= $row->Peso ?></td>
				<td><?= $row->Pecho ?></td>
				<td><?= $row->Cintura ?></td>
				<td><?= $row->Cadera ?></td>
				<td><a href="<?= site_url('metricas/eliminar/') ?><?= $row->IdMetrica ?>">Eliminar</a></td>
			</tr>
<?php 				
		}
?>
		</table>
	</div>
	
</form>


<?= $this->endSection() ?>