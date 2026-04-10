FICHE ARCHIWEB - RECTO : CODING | Vrai code du zip | Routage : PUT->editAll() PATCH->edit()
Q1 - PUT vs PATCH | NE PAS creer put() ni patch() ! Corriger editAll()=PUT et edit()=PATCH dans c_employee.php
PUT : editAll($id) — tous champs obligatoires — retourne 204 PATCH : edit($id) — champs partiels seulement — retourne 204
// editAll($id) = PUT : tous champs requis
function editAll($id){
$m=$this->loadModel('Employee');
if(empty($m->getOne($id)))
return $this->send_response(404,'Not found');
$d=json_decode(
file_get_contents('php://input'),true);
if(!isset($d['NationalIDNumber'],
$d['LoginID'],$d['Title'],
$d['Gender'],$d['HireDate']))
return $this->send_response(400,
'Missing fields'); // 400 pas 406 !
$m->edit($id,
trim($d['NationalIDNumber']),
trim($d['ContactID']),
trim($d['LoginID']),
trim($d['Title']),
trim($d['MaritalStatus']),
trim($d['Gender']),
trim($d['HireDate']),
intval($d['SickLeaveHours']),
intval($d['VacationHours']),
intval($d['CurrentFlag']));
return $this->send_response(204,
'Updated'); // 204 pas 201 !
}
// edit($id) = PATCH : champs partiels
function edit($id){
$m=$this->loadModel('Employee');
if(empty($m->getOne($id)))
return $this->send_response(404,'Not found');
$data=json_decode(
file_get_contents('php://input'),true);
if(empty($data))
return $this->send_response(400,'No data');
$allowed=['NationalIDNumber','ContactID',
'LoginID','Title','MaritalStatus','Gender',
'HireDate','SickLeaveHours',
'VacationHours','CurrentFlag'];
$fields=array_intersect_key($data,
array_flip($allowed));
$m->updateFields($id,$fields);
return $this->send_response(204,
'Partial update'); // 204 pas 200 !
}
// m_employee.php : ajouter updateFields()
public function updateFields($id,$f){
$s=[];$p=[];
foreach($f as $k=>$v){
$s[]="`$k`=?";$p[]=$v;}
$p[]=$id;
$q='UPDATE `employee` SET '
.implode(',',$s).' WHERE EmployeeID=?';
return $this->update($q,$p);
}
q1/controller/c_employee.php -> Remplacer editAll() et edit() q1/model/m_employee.php -> Ajouter updateFields()
Code actuel Probleme Fix
send_response(201,'Employee updated') 201=creation POST seulement — pas une MAJ -> 204 No Content
send_response(200,'Impossible to edit') 200 ne doit jamais indiquer un echec -> 500 Server Error
send_response(406,'Missing params') 406=format non supporte — mal utilise ici -> 400 Bad Request
Q2 - 4 BUGS a corriger dans q2/
BUG 1 — delete() vide impossible de supprimer un departement | BUG 2 — Departement de l'employe invisible
// q2/controller/c_department.php
// Remplacer delete(){ } vide par :
function delete($id){
if(!$this->s->isLogged())
$this->redirect('user','login');
$mD=$this->loadModel('Department');
$d=$mD->getOne($id); //getOne pas getAll!
if(empty($d)){
$this->redirect('department','listall');
return;
}
$mD->remove($id);
$this->redirect('department','listall');
}
// q2/model/m_department.php
// Ajouter getOne() et remove() :
public function getOne($id){
$q='SELECT * FROM `department`
WHERE DepartmentID=:p_id';
$p=[':p_id'=>['value'=>$id,
'type'=>PDO::PARAM_INT]];
return current($this->select($q,$p));
}
public function remove($id){
$q='DELETE FROM `department`
WHERE DepartmentID=:p_id';
$p=[':p_id'=>['value'=>$id,
'type'=>PDO::PARAM_INT]];
return $this->delete($q,$p);
}
// q2/model/m_employee.php
// Ajouter getAllWithDepartment() :
public function getAllWithDepartment(){
$q='SELECT e.*,d.Name AS DeptName
FROM `employee` e
LEFT JOIN `employeedepartmenthistory`
edh ON edh.BusinessEntityID=e.EmployeeID
LEFT JOIN `department` d
ON d.DepartmentID=edh.DepartmentID
WHERE edh.EndDate IS NULL';
return $this->select($q);
}
// q2/controller/c_employee.php
// listall() : remplacer getAll() par :
// $alle=$mE->getAllWithDepartment();
// q2/view/employee/v_listall.php
// Dans thead ajouter :
// th Departement /th
// Dans tbody ajouter :
// td $emp->DeptName /td
BUG 3 — ContactID saisi manuellement remplacer par dropdown | BUG 4 — Manager absent du formulaire
// q2/model/m_employee.php
// Ajouter getContacts() et getManagers() :
public function getContacts(){
$q='SELECT ContactID,FirstName,
LastName FROM `contact`';
return $this->select($q);
}
public function getManagers(){
$q="SELECT EmployeeID,LoginID,Title
FROM `employee`
WHERE Title LIKE '%Manager%'";
return $this->select($q);
}
// q2/controller/c_employee.php
// Modifier add() :
function add(){
$m=$this->loadModel('Employee');
$contacts=$m->getContacts();
$managers=$m->getManagers();
$v=new View();
$v->addvar('contacts',$contacts);
$v->addvar('managers',$managers);
$v->display('Ajout employe',
'employee','add');
}
// q2/view/employee/v_add.php
// Remplacer input ContactID par :
// select name=ContactID required
// PHP foreach contacts as c:
// option value=c->ContactID
// c->FirstName c->LastName
// /option
// PHP endforeach
// /select
// Ajouter select ManagerID :
// select name=ManagerID
// option value='' -- Aucun --
// PHP foreach managers as m:
// option value=m->EmployeeID
// m->LoginID - m->Title
// /option
// PHP endforeach
// /select
// Note : les balises HTML select/option
// sont ecrites en clair dans la vue PHP.
// Voir v_add.php existant pour le style
// Bootstrap : class='form-control'
Q3 — Gestion 404 dans q3/index.php | Bug : exit() manquant — le script continue et plante !
// Fichier : q3/index.php — Ajouter http_response_code(404) + exit() dans les 2 blocs :
// BLOC 1 — AVANT : if (!file_exists(...)){ echo 'Controller inexistant'; } <- pas de exit() !
if (!file_exists(CONTROLLERS.DS.$controllerfilename)){
http_response_code(404);
echo 'Erreur 404 : Controller introuvable.';
exit(); // <- OBLIGATOIRE : sans exit() le script continue et crashe !
}
// BLOC 2 — AVANT : if (!method_exists($c,$method)){ echo 'Methode inexistante'; } <- pas de exit() !
if (!method_exists($c,$method)){
http_response_code(404);
echo 'Erreur 404 : Methode introuvable.';
exit(); // <- OBLIGATOIRE
}
if ($id) $c->$method($id); else $c->$method(); // ligne finale : inchangee
FICHE ARCHIWEB - VERSO : CODES HTTP + COURS | 2023 & 2024
CODES RETOUR HTTP — A CITER PRECISEMENT (points faciles !)
Code Nom Quand l'utiliser Verbe
200 OK Succes + corps GET reussi — donnees retournees dans le corps de la reponse GET
201 Created Cree POST reussi — nouvelle ressource creee en base POST
204 No Content Succes sans corps MAJ ou suppression reussie — aucun corps retourne PUT/PATCH/DELETE
400 Bad Request Donnees invalides Parametre manquant, type incorrect — erreur client a corriger Tous
401 Unauthorized Non authentifie Token JWT absent, invalide ou expire Tous
403 Forbidden Acces refuse Authentifie mais droits insuffisants pour cette action Tous
404 Not Found Absent ID inexistant en BDD, route ou fichier introuvable Tous
406 Not Acceptable Format KO Mal utilise dans le code fourni a la place du 400 Bad Request GET
422 Unprocessable Logique KO Donnees valides syntaxiquement mais regle metier violee POST/PUT/PATCH
500 Server Error Erreur serveur Exception non geree, BDD down, bug interne du serveur Tous
QUESTIONS DE COURS — 2023 & 2024
CQRS
Def : Separe lectures (Query) et ecritures (Command) dans deux modeles distincts optimises pour leur
usage.
Impl. : Event Sourcing leger — stocker l'historique des evenements plutot que l'etat final de la donnee.
Avantages : scalabilite independante lecture/ecriture, audit complet, rollback possible, adapte microservices.
Inconvenients : complexite accrue, necessite une infra d'evenements, surcharge si domaine simple.
Pattern SAGA
Def : Gere les transactions distribuees sur plusieurs microservices avec des etapes de compensation en cas
d'echec.
Cas d'usage : reservation en ligne — Reserver stock > Payer > Livrer. Si paiement echoue > annuler la
reservation.
Orchestration : un service central coordonne toutes les etapes dans l'ordre.
Choreographie : chaque service reagit de facon autonome a un evenement — plus decentralise.
Architecture Entreprise vs Applicative
Entreprise : vision strategique — aligne IT et objectifs metier, gouvernance SI, migration cloud. Definit le
QUOI et POURQUOI.
Applicative : vision technique — structure des apps, patterns (MVC, CQRS), APIs, microservices. Definit le
COMMENT.
Complementaires : l'architecture d'entreprise fixe le cadre global, l'applicative le concretise techniquement.
L'une ne peut pas fonctionner efficacement sans l'autre.
IaC — Infrastructure as Code
Def : Gerer et provisionner l'infrastructure via du code (Terraform, Ansible, Pulumi) versionnable via Git.
Impact ingenieur systeme : automatisation des taches repetitives, env reproductible (dev=test=prod),
moins d'erreurs humaines, travail collaboratif comme du code — transformation du role vers DevOps.
SOA — Architecture Orientee Services
Def : Fonctionnalites metier exposees comme services reutilisables via SOAP/ESB. Predecesseur des
microservices.
Avantages : reutilisabilite, interoperabilite multi-plateformes, scalabilite, agilite organisationnelle.
Inconvenients : couplage fort via l'ESB, protocoles lourds (SOAP/XML), gouvernance complexe.
ISTIO — Service Mesh
Def : Couche reseau entre microservices via un proxy sidecar Envoy deploye sur chaque pod Kubernetes.
Avantages : securite mTLS automatique entre services, observabilite native (Prometheus, Grafana, Jaeger),
gestion centralisee du trafic (circuit breakers, retries, canary releases) — sans modifier le code applicatif.
Inconvenients : complexite de configuration, surcharge CPU/RAM (sidecar par pod), courbe apprentissage
elevee.
Contexte ideal : microservices Kubernetes en production, SaaS multi-tenant, SI bancaire complexe.
Urbanisation et Securite du SI
Def : Organiser le SI en zones fonctionnelles coherentes : front, back, referentiel, intermediation.
Ameliore la securite car : isolation des couches sensibles (acces restreint a la BDD), politiques specifiques
par zone (firewalls, segmentation reseau, auth forte), traçabilite facilitee, detection rapide des anomalies,
reduction du perimetre d'attaque — principe de defense en profondeur.
Podman vs Docker
Docker : daemon centralise (dockerd) avec acces root. Ecosysteme riche (Docker Hub, Compose, Desktop).
Podman : rootless (sans daemon) — plus securise. Memes commandes. Integration systemd. RedHat.
Podman = futur car : securite renforcee sans privileges root, modulaire, adapte aux envs Linux modernes,
pas de daemon unique qui peut crasher toute la conteneurisation.
Keycloak — IAM
Def : Solution open-source (RedHat) de gestion des identites et des acces pour apps web modernes.
Fonctionnalites : SSO (Single Sign-On), auth federee (Google, Facebook, LDAP), gestion roles/groupes,
support OAuth2, OpenID Connect, SAML.
Usage : centralise la securite des acces, evite de reimplementer l'auth dans chaque microservice.
EDA — Architecture Evenementielle
Avantages : decouplage fort entre composants, haute scalabilite, traitement temps reel,
resilience (services autonomes), compatible IoT, facile d'ajouter de nouveaux consommateurs d'evenements.
Inconvenients : debogage difficile (chaine d'evenements complexe), dependance au broker (Kafka,
RabbitMQ),
coherence eventuelle (pas immediate), risque perte messages si mal configure.
ADM — Architecture Decision Records
Def : Pratique d'ingenierie : documenter chaque decision architecturale importante de facon structuree.
Format : Probleme rencontre > Solutions envisagees > Decision retenue > Consequences attendues.
Utilite : tracabilite des choix techniques, facilite la maintenance et l'evolution du systeme,
justifie les decisions aupres des equipes futures et des auditeurs.
GraphQL — Difficultes de mise en oeuvre
Performances : les clients peuvent formuler des requetes tres complexes risquant de surcharger le
backend.
Securite : requetes ouvertes peuvent exposer trop de donnees si les permissions ne sont pas bien definies.
Cache : moins efficace qu'avec REST car un seul endpoint POST — mecansimes cache HTTP ne
s'appliquent pas.
Integration : difficile a adopter dans une architecture REST existante ou un backend monolithique.
Apprentissage : schemas, resolveurs, directives — courbe d'apprentissage elevee pour les equipes.
OpenAPI — Difficultes d'adoption
Complexite technique : maitrise de YAML, Swagger, validation de schema difficile pour les debutants.
Maintenance : la documentation doit rester synchronisee avec le code — necessite une rigueur constante.
Gouvernance : alignement entre equipes complique dans les grands projets (standards, versions).
Migration : adaptation difficile dans les projets existants non documentes ou utilisant d'autres standards.
Microservices — Avantages et Inconvenients
Def : Architecture de petits services independants qui communiquent via des APIs legeres.
Avantages : deploiement independant, liberte technologique par service, resilience, scalabilite ciblee.
Inconvenients : complexite de gestion, latence reseau, debogage difficile, multiplication des outils.
Communication : synchrone (REST, GraphQL) ou asynchrone (RabbitMQ, Kafka, event-driven).
SAGA — Orchestration vs Choreographie
Orchestration : un orchestrateur central envoie des commandes a chaque service et gere les
compensations.
Avantage : visibilite centralisee. Inconvenient : couplage fort sur l'orchestrateur.
Choreographie : chaque service publie un evenement, les autres reagissent autonomement.
Avantage : decouplage fort. Inconvenient : debogage plus complexe, flux difficile a visualiser.
gRPC — Google Remote Procedure Call
Def : Framework de communication inter-services base sur HTTP/2 et Protocol Buffers (binaire).
Avantages : haute performance (format binaire leger), multi-langages, streaming bidirectionnel, securite
TLS.
Inconvenients : format binaire peu lisible, difficile depuis navigateur, courbe d'apprentissage elevee.
Usage : microservices internes, applications temps reel, streaming de donnees volumineuses.
CI/CD — Integration et Deploiement Continus
CI (Integration Continue) : tests et build automatises a chaque push de code.
CD (Deploiement Continu) : automatisation du deploiement en staging puis en production.
Etapes : Source (git) > Build > Tests > Staging > Production > Monitoring.
Outils : GitHub Actions (workflows YAML declenches par events) vs GitLab CI (pipeline .gitlab-ci.yml).
Bonnes pratiques : deploiement progressif (canary, blue-green), monitoring (Prometheus, Grafana, ELK).
Feature Toggle — Interrupteur de fonctionnalite
Def : Activer ou desactiver dynamiquement une fonctionnalite sans redeploiement.
Types : release (activation progressive), permission (acces premium), operationnel, experimentation.
Avantages : deploiement progressif, moins de risques, tests A/B, collaboration amelioree.
Inconvenients : code plus complexe, tests demultiplies, dette technique si toggles non supprimes.
