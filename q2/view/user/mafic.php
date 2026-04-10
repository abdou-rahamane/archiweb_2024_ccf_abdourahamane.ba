FICHE ARCHIWEB — RECTO : CODING | Routage : verbe PUT -> editAll() verbe PATCH -> edit()
Q1 — PUT vs PATCH | Ne pas creer put() ni patch() ! Corriger editAll() = PUT et edit() = PATCH
PUT : editAll($id) — tous champs obligatoires — 204 PATCH : edit($id) — champs partiels seulement — 204
function editAll($id){
$m = $this->loadModel('Employee');
if(empty($m->getOne($id)))
return $this->send_response(404, 'Not found');
$d = json_decode(
file_get_contents('php://input'), true);
// PUT = TOUS les champs obligatoires
if(!isset($d['NationalIDNumber'], $d['LoginID'],
$d['Title'], $d['Gender'], $d['HireDate']))
return $this->send_response(400, 'Missing fields');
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
return $this->send_response(204, 'Updated');
} // 204 pas 201 !
function edit($id){
$m = $this->loadModel('Employee');
if(empty($m->getOne($id)))
return $this->send_response(404, 'Not found');
$data = json_decode(
file_get_contents('php://input'), true);
if(empty($data))
return $this->send_response(400, 'No data');
// PATCH = seulement les champs envoyes
$allowed = ['NationalIDNumber','ContactID',
'LoginID','Title','MaritalStatus','Gender',
'HireDate','SickLeaveHours',
'VacationHours','CurrentFlag'];
$fields = array_intersect_key($data,
array_flip($allowed));
$m->updateFields($id, $fields);
return $this->send_response(204,'Partial update');
} // 204 pas 200 !
// Dans m_employee.php ajouter :
public function updateFields($id, $f){
$s=[];$p=[];
foreach($f as $k=>$v){$s[]="`$k`=?";$p[]=$v;}
$p[] = $id;
return $this->update('UPDATE `employee` SET '
.implode(',',$s).' WHERE EmployeeID=?', $p);
}
q1/controller/c_employee.php Remplacer editAll() et edit() q1/model/m_employee.php Ajouter updateFields()
Code actuel Probleme Fix
send_response(201, 'Employee updated') 201 = creation (POST) — pas une MAJ -> 204 No Content
send_response(200, 'Impossible to edit') 200 ne doit jamais indiquer un echec -> 500 Server Error
send_response(406, 'Missing params') 406 = format non supporte, mal utilise -> 400 Bad Request
Q2 — 4 BUGS a corriger dans q2/
BUG 1 — delete() vide, impossible de supprimer un departement | BUG 2 — Departement invisible dans la liste employes
// q2/controller/c_department.php
// Remplacer delete(){ } vide par :
function delete($id){
if(!$this->s->isLogged())
$this->redirect('user', 'login');
$mD = $this->loadModel('Department');
$d = $mD->getOne($id); // pas getAll !
if(empty($d)){
$this->redirect('department','listall');
return;
}
$mD->remove($id);
$this->redirect('department', 'listall');
}
// q2/model/m_department.php — ajouter :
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
// q2/model/m_employee.php — ajouter :
public function getAllWithDepartment(){
$q = 'SELECT e.*, d.Name AS DeptName
FROM `employee` e
LEFT JOIN `employeedepartmenthistory` edh
ON edh.BusinessEntityID = e.EmployeeID
LEFT JOIN `department` d
ON d.DepartmentID = edh.DepartmentID
WHERE edh.EndDate IS NULL';
return $this->select($q);
}
// q2/controller/c_employee.php
// Dans listall() remplacer getAll() par :
// $alle = $mE->getAllWithDepartment();
// q2/view/employee/v_listall.php
// Dans thead ajouter :
// th Departement /th
// Dans tbody ajouter :
// td $emp->DeptName /td
BUG 3 — ContactID saisi manuellement, remplacer par dropdown | BUG 4 — Manager absent du formulaire d'ajout employe
// q2/model/m_employee.php — ajouter :
public function getContacts(){
$q='SELECT ContactID,FirstName,LastName
FROM `contact`';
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
$m = $this->loadModel('Employee');
$contacts = $m->getContacts();
$managers = $m->getManagers();
$v = new View();
$v->addvar('contacts', $contacts);
$v->addvar('managers', $managers);
$v->display('Ajout employe',
'employee', 'add');
}
// q2/view/employee/v_add.php
// Remplacer input ContactID par select :
// select name=ContactID required
// PHP foreach contacts as c:
// option value=c->ContactID
// c->FirstName c->LastName
// /option
// PHP endforeach
// /select
// Ajouter select Manager :
// select name=ManagerID
// option value='' Aucun
// PHP foreach managers as m:
// option value=m->EmployeeID
// m->LoginID m->Title
// /option
// PHP endforeach
// /select
// (utiliser class=form-control
// comme les autres champs du form)
Q3 — Gestion 404 dans q3/index.php | Bug : exit() manquant, le script continue et plante !
// Fichier : q3/index.php — Ajouter http_response_code(404) + exit() dans les 2 blocs :
// AVANT : if (!file_exists(...)){ echo 'Controller inexistant'; } <- pas de exit() !
if (!file_exists(CONTROLLERS.DS.$controllerfilename)){
http_response_code(404);
echo 'Erreur 404 : Controller introuvable.';
exit(); // <- OBLIGATOIRE : sans exit() le script continue et crashe !
}
// AVANT : if (!method_exists($c,$method)){ echo 'Methode inexistante'; } <- pas de exit() !
if (!method_exists($c, $method)){
http_response_code(404);
echo 'Erreur 404 : Methode introuvable.';
exit(); // <- OBLIGATOIRE
}
if ($id) $c->$method($id); else $c->$method(); // ligne finale : inchangee
FICHE ARCHIWEB — VERSO : CODES HTTP + COURS | 2023 & 2024
CODES RETOUR HTTP — A CITER PRECISEMENT (points faciles !)
Code Nom Quand l'utiliser Verbe
200 OK Succes + corps GET reussi avec donnees retournees GET
201 Created Cree POST reussi — nouvelle ressource creee en base POST
204 No Content Succes sans corps MAJ ou suppression reussie — aucun corps retourne PUT/PATCH/DELETE
400 Bad Request Donnees invalides Parametre manquant ou type incorrect — erreur client Tous
401 Unauthorized Non authentifie Token JWT absent, invalide ou expire Tous
403 Forbidden Acces refuse Authentifie mais droits insuffisants pour cette action Tous
404 Not Found Absent ID inexistant en BDD, route ou fichier introuvable Tous
406 Not Acceptable Format KO Mal utilise dans le code fourni — a remplacer par 400 GET
422 Unprocessable Logique KO Donnees valides syntaxiquement mais regle metier violee POST/PUT/PATCH
500 Server Error Erreur serveur Exception non geree, BDD down, bug interne Tous
QUESTIONS DE COURS — 2023 & 2024
CQRS
Def : Separe lectures (Query) et ecritures (Command) dans deux modeles
distincts.
Impl. : Event Sourcing — stocker l'historique des events plutot que l'etat final.
Avantages : scalabilite, audit complet, rollback, adapte microservices.
Inconvenients : complexite, infra d'events necessaire.
Pattern SAGA
Def : Transactions distribuees sur plusieurs services avec compensation en
cas d'echec.
Exemple : Reserver > Payer > Livrer. Si paiement echoue > annuler la
reservation.
Orchestration : service central coordonne. Choreographie : chaque service
reagit a un event.
Architecture Entreprise vs Applicative
Entreprise : vision strategique — alignement IT/metier, gouvernance. Definit
le QUOI/POURQUOI.
Applicative : vision technique — patterns (MVC,CQRS), APIs, microservices.
Definit le COMMENT.
Complementaires : l'entreprise fixe le cadre, l'applicative le concretise.
IaC — Infrastructure as Code
Def : Gerer l'infrastructure via du code (Terraform, Ansible) versionnable sur
Git.
Impact : automatisation, env reproductible (dev=test=prod), moins d'erreurs
humaines,
travail collaboratif — transformation du role vers DevOps.
SOA — Architecture Orientee Services
Def : Fonctionnalites exposees comme services reutilisables via SOAP/ESB.
Predecesseur des microservices.
Avantages : reutilisabilite, interoperabilite. Inconvenients : couplage fort,
SOAP/XML lourd.
ISTIO — Service Mesh
Def : Couche reseau entre microservices via sidecar Envoy sur chaque pod
Kubernetes.
Avantages : securite mTLS automatique, observabilite (Prometheus,
Grafana, Jaeger),
circuit breakers, retries, canary releases — sans modifier le code applicatif.
Inconvenients : complexe, surcharge CPU/RAM par sidecar, apprentissage
eleve.
Contexte ideal : microservices K8s en production, SaaS, SI bancaire.
Urbanisation et Securite du SI
Def : Organiser le SI en zones fonctionnelles : front, back, referentiel,
intermediation.
Ameliore la securite : isolation couches sensibles, politiques par zone
(firewalls,
segmentation reseau), tracabilite, detection anomalies, reduction perimetre
d'attaque
= principe de defense en profondeur.
Podman vs Docker
Docker : daemon centralise (dockerd) avec acces root. Hub, Compose,
ecosysteme riche.
Podman : rootless + sans daemon = plus securise. Memes commandes.
Systemd. RedHat.
Podman = futur : securite, modulaire, pas de daemon unique pouvant
crasher.
Keycloak — IAM
Def : Solution open-source RedHat de gestion des identites et acces.
Fonctions : SSO, federation (Google/LDAP), gestion roles/groupes,
support OAuth2, OpenID Connect, SAML.
EDA — Architecture Evenementielle
Avantages : decouplage fort, haute scalabilite, temps reel, resilience,
IoT-friendly.
Inconvenients : debogage difficile, dependance broker (Kafka/RabbitMQ),
coherence eventuelle, risque perte messages si mal configure.
ADM — Architecture Decision Records
Def : Documenter chaque decision architecturale importante de facon
structuree.
Format : Probleme > Solutions > Decision retenue > Consequences
attendues.
Utilite : tracabilite, maintenance facilitee, justification aux equipes futures.
Microservices
Def : Petits services independants communiquant via APIs legeres.
Avantages : deploiement independant, liberte techno, resilience, scalabilite.
Inconvenients : complexite, latence, debug difficile, outils multiplies.
Communication : synchrone (REST, GraphQL) ou asynchrone (Kafka,
RabbitMQ).
GraphQL — Difficultes
Performances : requetes complexes risquent de surcharger le backend.
Securite : requetes ouvertes exposent trop de donnees si mal configurees.
Cache : moins efficace qu'avec REST (1 seul endpoint POST).
Integration : difficile dans une archi REST existante.
Apprentissage : schemas, resolveurs, directives — courbe elevee.
OpenAPI — Difficultes d'adoption
Complexite : YAML, Swagger, validation de schema difficiles pour debutants.
Maintenance : doc doit rester synchronisee avec le code — rigueur requise.
Gouvernance : alignement equipes complique dans grands projets.
Migration : difficile dans projets existants non documentes.
gRPC — Google Remote Procedure Call
Def : Framework inter-services base sur HTTP/2 et Protocol Buffers (binaire).
Avantages : haute performance, multi-langages, streaming bidirectionnel,
TLS.
Inconvenients : format binaire peu lisible, difficile depuis navigateur.
Usage : microservices internes, temps reel, streaming de donnees.
CI/CD — Integration et Deploiement Continus
CI : tests et build automatises a chaque push de code.
CD : deploiement automatique en staging puis production.
Etapes : Source > Build > Tests > Staging > Prod > Monitoring.
GitHub Actions : workflows YAML declenches par events (push, PR).
GitLab CI : pipeline .gitlab-ci.yml integre a GitLab.
Feature Toggle
Def : Activer/desactiver dynamiquement une fonctionnalite sans
redeploiement.
Types : release (progressif), permission (premium), operationnel,
experimentation.
Avantages : deploiement progressif, moins de risques, tests A/B.
Inconvenients : code complexe, dette technique si toggles non supprimes.
