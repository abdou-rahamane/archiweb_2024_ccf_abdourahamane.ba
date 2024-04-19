<!-- Contenu de la page -->
<div class="container">
	<h1><?= $pagetitle;?></h1>
	<div class="row">
		<a class="btn btn-primary" href="<?php echo URL_ROOT;?>/department/add" role="button">Ajouter un département</a>
	</div>
	<br/>
	<div class="row">
	<?php //var_dump($alldepartments);
	if (isset($alldepartments)) { ?>

		<h3>Départments: <?php if (isset($alldepartments) ) echo count($alldepartments);?></h3>
		<table class="table table-sm">
			<thead>
				<tr>
					<th scope="col">#</th>
					<th scope="col">Nom</th>
					<th scope="col">Groupe</th>
					<th scope="col">Dernière modification</th>
				</tr>
			</thead>
			<tbody>
			<?php foreach ($alldepartments as $dep) { ?>
				<tr>
				<td><?php if(isset($dep->DepartmentID )) echo $dep->DepartmentID;?></td>
				<td><?php if(isset($dep->Name)) echo $dep->Name;?></td>
				<td><?php if(isset($dep->GroupName)) echo $dep->GroupName;?></td>
				<td><?php if(isset($dep->ModifiedDate)) echo $dep->ModifiedDate;?></td>
				<td>
					<a href="<?php echo URL_ROOT;?>/department/edit?id=<?php echo $dep->DepartmentID; ?>"
					<button type="submit" class="btn btn-outline-primary">Modifier</button>
					</a>
				</td>
				</tr>
			<?php }?>
				</tbody>
				</table>
				<?php } else { echo 'Aucun département.';}?>
	</div>
</div>