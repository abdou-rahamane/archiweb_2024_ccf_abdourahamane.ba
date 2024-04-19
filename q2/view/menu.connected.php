<!-- Menu -->
<!-- Source: https://getbootstrap.com/docs/4.2/components/navbar/ -->
<nav class="navbar navbar-expand-lg navbar-light bg-light">
	<a class="navbar-brand" href="http://www.uha.fr" target="blank">
		<img src="<?php echo URL_ROOT;?>/view/uha_logo.png">
	</a>
	<div class="collapse navbar-collapse" id="navbar">
		<ul class="navbar-nav mr-auto">
			<li class="nav-item">
				<a class="nav-link" href="<?php echo URL_ROOT;?>/home/accueil">Accueil</span></a>
			</li>
			<li class="nav-item">
				<a class="nav-link" href="<?php echo URL_ROOT;?>/department/listall">Départements</a>
			</li>
			<li class="nav-item">
				<a class="nav-link" href="<?php echo URL_ROOT;?>/employee/listall">Employés</a>
			</li>
			<li class="nav-item">
				<a class="nav-link" href="<?php echo URL_ROOT;?>/user/logout">Déconnexion</a>
			</li>
		</ul>
	</div>
</nav>