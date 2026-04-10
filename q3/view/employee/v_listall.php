<!-- Contenu de la page -->
<div class="container">
	<h1><?= $pagetitle;?></h1>
	<div class="row">
		<a class="btn btn-primary" href="<?php echo URL_ROOT;?>/employee/add" role="button">Ajouter un employé</a>
	</div>
	<br/>
	<div class="row">
	<?php //var_dump($allemployees);
	if (isset($allemployees)) { ?>
		<h3>Employés: <?php if (isset($allemployees) ) echo count($allemployees);?></h3>
		<table class="table table-sm">
			<thead>
				<tr>
					<th scope="col">#</th>
					<th scope="col">SS #</th>
					<th scope="col">Contact #</th>
					<th scope="col">Login</th>
					<th scope="col">Titre</th>
					<th scope="col">Statut familial</th>
					<th scope="col">Genre</th>
					<th scope="col">Date Embauche</th>
          <!-- <th scope="col">Situation</th> -->
					<th scope="col">Dernière modification</th>
					<th scope="col">Departement</th>
				</tr>
			</thead>
			<tbody>
			<?php foreach ($allemployees as $emp) { ?>
				<tr>
				<td><?php if(isset($emp->EmployeeID )) echo $emp->EmployeeID;?></td>
				<td><?php if(isset($emp->NationalIDNumber)) echo $emp->NationalIDNumber;?></td>
				<td><?php if(isset($emp->ContactID)) echo $emp->ContactID;?></td>
				<td><?php if(isset($emp->LoginID)) echo $emp->LoginID;?></td>
				<td><?php if(isset($emp->Title)) echo $emp->Title;?></td>
				<td><?php if(isset($emp->MaritalStatus)) echo $emp->MaritalStatus;?></td>
				<td><?php if(isset($emp->Gender)) echo $emp->Gender;?></td>
        <td><?php if(isset($emp->HireDate)) {$date = new DateTime($emp->HireDate);echo $date->format('d/m/Y');}?></td>
				<!-- <td><?php if(isset($emp->CurrentFlag)) echo $emp->CurrentFlag;?></td> -->
				<td><?php if(isset($emp->ModifiedDate)) {$date = new DateTime($emp->ModifiedDate);echo $date->format('d/m/Y H:i:s');}?></td>
				<td><?php $emp->DeptName ?></td>
				</tr>
			<?php }?>
				</tbody>
				</table>
				<?php } else { echo 'Aucun employé.';}?>
	</div>
</div>