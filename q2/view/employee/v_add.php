<div class="container">
	<h1><?= $pagetitle;?></h1>
		<form action="<?php echo URL_ROOT;?>/employee/addaction/" method="post">
		<div class="form-group row">
			<label for="NationalIDNumber" class="col-sm-3 col-form-label">SS #:</label>
			<div class="col-sm-6">
				<input type="number" class="form-control" id="NationalIDNumber" name="NationalIDNumber" placeholder="Numéro de sécurité sociale" required>
			</div>
		</div>
		<div class="form-group row">
			<label for="ContactID" class="col-sm-3 col-form-label">Contact:</label>
			<div class="col-sm-8">
				<select name=ContactID required><php? foreach contacts as c:
<option> value=c->ContactID> c->FirstName c->LastName</option> ?> <select>
// c->FirstName c->LastName
// /option
		</div>
		<div class="form-group row">
			<label for="LoginID" class="col-sm-3 col-form-label">Login:</label>
			<div class="col-sm-6">
				<input type="text" class="form-control" id="LoginID" name="LoginID" placeholder="Login utilisateur" required>
			</div>
		</div>
		<div class="form-group row">
			<label for="Title" class="col-sm-3 col-form-label">Titre:</label>
			<div class="col-sm-6">
				<input type="text" class="form-control" id="Title" name="Title" placeholder="Titre" required>
			</div>
		</div>
		<div class="form-group row">
			<label for="HireDate" class="col-sm-3 col-form-label">Date de naissance:</label>
			<div class="col-sm-4">
				<input type="date" class="form-control" id="HireDate" name="HireDate" placeholder="" required >
			</div>
		</div>
		<div class="form-group row">
			<label for="MaritalStatus" class="col-sm-3 col-form-label">Statut marital:</label>
			<div class="col-sm-8">
        <div class="col-sm-2">
				  <input type="text" class="form-control" id="MaritalStatus" name="MaritalStatus" placeholder="" required pattern="M|S" maxlength="1">
			  </div>
        <div class="valid">Valeur Autorisées: M S</div>
			</div>
		</div>
		<div class="form-group row">
			<label for="Gender" class="col-sm-3 col-form-label">Genre:</label>
			<div class="col-sm-8">
        <div class="col-sm-2">
		  		<input type="text" class="form-control" id="Gender" name="Gender" placeholder="" required pattern="F|M" maxlength="1">
	  		</div>
        <div class="valid">Valeur Autorisées: F M</div>
			</div>
		</div>
		<div class="form-group row">
			<label for="BirthDate" class="col-sm-3 col-form-label">Date d'embauche:</label>
			<div class="col-sm-4">
				<input type="date" class="form-control" id="BirthDate" name="BirthDate" placeholder="Date d'eembauche (YYYY-MM-DD)" required >
			</div>
		</div>
		<div class="form-group row">
			<label for="SickLeaveHours" class="col-sm-3 col-form-label">Nombre d'heures de maladie:</label>
			<div class="col-sm-1">
				<input type="number" class="form-control" id="SickLeaveHours" name="SickLeaveHours" placeholder="" value=0 required min="0">
			</div>
		</div>
		<div class="form-group row">
			<label for="VacationHours" class="col-sm-3 col-form-label">Nombre d'heures de congés:</label>
			<div class="col-sm-1">
				<input type="number" class="form-control" id="VacationHours" name="VacationHours" placeholder="" required min="0" max="400">
			</div>
		</div>
		<div class="form-group row">
			<label for="SalariedFlag" class="col-sm-3 col-form-label">Situation du salarié:</label>
			<div class="col-sm-8">
        <div class="form-check form-check-inline">
          <input class="form-check-input" type="radio" name="SalariedFlag" id="SalariedFlag_0" value="0">
          <label class="form-check-label" for="SalariedFlag_0">Inactif</label>
        </div>
        <div class="form-check form-check-inline">
          <input class="form-check-input" type="radio" name="SalariedFlag" id="SalariedFlag_1" value="1">
          <label class="form-check-label" for="SalariedFlag_1">Actif</label>
        </div>
			</div>
		</div>
		<div class="form-group row">
			<label for="CurrentFlag" class="col-sm-3 col-form-label">Situation actuelle:</label>
			<div class="col-sm-8">
        <div class="form-check form-check-inline">
          <input class="form-check-input" type="radio" name="CurrentFlag" id="CurrentFlag_0" value="0">
          <label class="form-check-label" for="CurrentFlag_0">Inactif</label>
        </div>
        <div class="form-check form-check-inline">
          <input class="form-check-input" type="radio" name="CurrentFlag" id="CurrentFlag_1" value="1">
          <label class="form-check-label" for="CurrentFlag_1">Actif</label>
        </div>
			</div>
		</div>
		<div class="form-group row">
			<div class="col-sm-8">
				<button type="submit" class="btn btn-success">Valider</button>
				&nbsp; <a class="btn btn-warning" href="<?php echo URL_ROOT;?>/employee/listall" role="button">Annuler</a>
			</div>
		</div>
	</form>

<div class="form-group row">
<label for="ContactID" class="col-sm-3
col-form-label">Contact:</label>
<div class="col-sm-8">
<!-- <input type="text" class="form-control"
id="ContactID" name="ContactID" placeholder="Nom du groupe" required>-->
 <select class="form-control" id="ContactID" name="ContactID" required >
 <?php if (isset($contacts) ){
 foreach ($contacts as $c){?>
 <option value = "<?php echo $c['ContactID'];?>"><?php echo
$c['FirstName'];?></option>
 <?php }}?>
 </select>
</div>
</div>
 <div class="form-group row">
 <label for="Manager" class="col-sm-3 col-form-label">Manager:</label>
 <div class="col-sm-8">
 <!-- <input type="text" class="form-control"
id="ContactID" name="ContactID" placeholder="Nom du groupe" required>-->
 <select class="form-control" id="ManagerId" name="ManagerId" >
 <option value = "" selected> </option>
 <?php if (isset($managers) ){
 foreach ($managers as $manager){?>
 <option value = "<?php echo $manager['EmployeeID'];?>"><?php echo
$manager['LoginID'].' '.$manager['Title'] ;?></option>
 <?php }}?>
 </select>
 </div>
 </div>
</div>


