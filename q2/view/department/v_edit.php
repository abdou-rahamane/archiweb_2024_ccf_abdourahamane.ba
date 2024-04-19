<div class="bg-body-tertiary p-5 rounded">
        <h1>Modifier Departement</h1>
        <form action="<?php echo URL_ROOT;?>/department/addaction/" method="post">
            <div class="form-group">
                <input type="hidden" name="department_id" id="department_id" value="<?php echo $dep->DepartmentID; ?>">
            </div>
            <div class="form-group">
                <label for="first_name">Nom:</label>
                <input type="text" class="form-control" id="Name" name="Name" value="<?php echo $dep->Name; ?>">
            </div>
            <div class="form-group">
                <label for="first_name">Group Name:</label>
                <input type="text" class="form-control" id="GroupName" name="GroupName" value="<?php echo $dep->GroupName; ?>">
            </div>
            <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
        </form>
    </div>