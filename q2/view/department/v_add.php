<div class="container">
	<h1><?= $pagetitle;?></h1>
		<form action="<?php echo URL_ROOT;?>/department/addaction/" method="post">
		<div class="form-group row">
			<label for="Name" class="col-sm-2 col-form-label">Nom:</label>
			<div class="col-sm-10">
				<input type="text" class="form-control" id="Name" name="Name" placeholder="Nom du département">
			</div>
		</div>
		<div class="form-group row">
			<label for="GName" class="col-sm-2 col-form-label">Groupe:</label>
			<div class="col-sm-10">
				<input type="text" class="form-control" id="GName" name="GName" placeholder="Nom du groupe">
			</div>
		</div>
		<div class="form-group row">
			<div class="col-sm-10">
				<button type="submit" class="btn btn-success">Valider</button>
				&nbsp; <a class="btn btn-warning" href="<?php echo URL_ROOT;?>/department/listall" role="button">Annuler</a>
			</div>
		</div>
	</form>
</div>