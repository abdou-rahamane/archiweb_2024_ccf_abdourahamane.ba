<?php
/*
0
WEBAPI
CONNEXION À LA BDD

namespace App\Models;
use PDO;
use PDOException;
class Database
{
 private static $instance = null;
 private $pdo;
 private function __construct()
 {
 // Configuration pour SQL Server
 $host = 'localhost';
 $port = '15789'; // Remplacez par le port SQL Server si différent
 $db_name = 'adw2019';
 $username = 'SA';
 $password = 'Password123';
 $charset = 'utf8';
 }
public function connect()
 {
 $this->conn = null;
 try {
 $dsn = "sqlsrv:Server=" . $this->host . ";Database=" . $this->db_name;
 $this->conn = new PDO($dsn, $this->username, $this->password);
 $this->conn->setAttribute(PDO::ATTR_ERRMODE,
PDO::ERRMODE_EXCEPTION);
 } catch (PDOException $e) {
 echo "Erreur de connexion : " . $e->getMessage();
 }
 return $this->conn;
 }
}
Ecrire le modèle des personnes à la BDD
<?php
namespace App\Models;
use App\config\DataBase;
use PDO;
class PersonModel
{
 private $conn;
 public function __construct()
 {
 $data = new DataBase();
 $this->conn = $data->connect();
 }
 public function getAllPerson()
 {
 $query = "SELECT P.BusinessEntityID, P.FirstName, P.LastName,
P.EmailPromotion FROM Person.Person AS P
INNER JOIN HumanResources.Employee AS emp ON emp.BusinessEntityID =
P.BusinessEntityID";
 $prepare = $this->conn->prepare($query);
 $prepare->execute();
 return $prepare->fetchAll(PDO::FETCH_ASSOC);
 }
 public function getPerson($id)
 {
 $query = "SELECT *, PP.PhoneNumber AS Numero, E.EmailAddress AS mail
FROM Person.Person AS P
INNER JOIN HumanResources.Employee AS emp ON emp.BusinessEntityID = P.
1
INNER JOIN HamanResources.EmployeeDepartmentHistory AS EDH ON
EDH.BusinessEntityID
=
P.BusinessEntityID
INNER JOIN HamanResources.EmployeePayHistory AS EPH ON
EPH.BusinessEntityID
=
P.BusinessEntityID
INNER JOIN Person.PersonPhone AS PP ON PP.BusinessEntityID
=
P.BusinessEntityID
INNER JOIN Person.EmailAddress AS
E ON E.BusinessEntityID
=
P.BusinessEntityID
WHERE
P.BusinessEntityID
= $id";
 $prepare
= $this->conn->prepare($query);
 $prepare->execute();
 return $prepare->fetch(PDO::FETCH_ASSOC);

}
 public function updatePerson($id, $nom, $prenom)

{
 $query
= "UPDATE Person.Person SET LastName
= :nom, FirstName
= :prenom
WHERE BusinessEntityID
= :id";
 $prepare
= $this->conn->prepare($query);
 $prepare->bindParam(':nom', $nom, PDO::PARAM_STR);
 $prepare->bindParam(':prenom', $prenom, PDO::PARAM_STR);
 $prepare->bindParam(':id', $id, PDO::PARAM_INT);
 $prepare->execute();
 return $prepare->rowCount();

}
 public function add($nom, $prenom)

{
 $query
= "INSER
T INT
O Person.Person
VALUES LastName
= :nom, FirstName
:= :prenom";
 $prepare
= $this->conn->prepare($query);
 $prepare->bindParam(':nom', $nom, PDO::PARAM_STR);
 $prepare->bindParam(':prenom', $prenom, PDO::PARAM_STR);
 // $prepare->bindParam(':id', $id, PDO::PARAM_INT);
 $prepare->execute();
 return $prepare->rowCount();

}
public function delete($id){
$query
= "DELETE FROM Person.Person AS
P WHERE
P.BusinessEntityId
= :id";
$prepare
= $this->conn->prepare($query);
$prepare->bindParam(':id', $id, PDO::PARAM_INT);
return $prepare->execute(); }}
Ecrire le contrôleur des personnes
à la BDD
<?php
namespace App\Controllers;
use App\Models\PersonModel;
class PersonController extends Controller {
//Pour retourner tous les éléments
 public function index()

{
 $model
= new PersonModel();
 $personnes
= $model->getAllPerson();
 if ($personnes)
{
 header('Content-Type: application/json');
 echo json_encode($personnes);

} else
{
 echo json_encode([]);

}

}
//Pour un seul élément
 public function show($id)

{
 $model
= new PersonModel();
 $personne
= $model->getPerson($id);
 if ($personne)
{
 header('Content-Type: application/json');
 echo json_encode($personne);

} else
{
 echo json_encode([]);
2
 }
 }
 public function update($id, $nom, $prenom)
 {
 $model = new PersonModel();
 $new = $model->updatePerson($id ,$nom, $prenom);
 echo json_encode("status : ok");
 }
 public function add($nom, $prenom)
 {
 $model = new PersonModel();
 $new = $model->add($nom, $prenom);
 echo json_encode("status : ok");
 }
//patch, put, delete,
}
//ROUTER
<?php
namespace App\Web;
class Router
{
 private $routes;
 public function __construct(array $routes)
 {
 $this->routes = $routes;
 }
 public function dispatch(string $uri, string $method)
 {
 $method = strtoupper($method);

 var_dump($method, $uri);

 if (isset($this->routes[$method][$uri])) {
 return [$this->routes[$method][$uri], []];
 }


 echo "Route non trouvée pour : " . $method . " " . $uri."\n";
 return null;
 }

}
//ROUTES
<?php
use App\Controllers\HomeController;
use App\Controllers\ProductController;
use App\Controllers\EmployeeController;//a absolument se rappeler de l'ajouter
use App\Controllers\AuthController;
return [
 'GET' => [
 // 'Project_N_TIERE/src/Web/' => [HomeController::class, 'home'],
 '/' => [HomeController::class, 'home'],
 '/loginPage' => [HomeController::class, 'login'],
 '/about' => [HomeController::class, 'about'],
 '/products' => [ProductController::class, 'getProductAPI'],
 '/employees' => [EmployeeController::class, 'getEmployees'],
 '/products/add' => [ProductController::class, 'showAddProductForm'],
 ],
 'POST' => [
 '/products/add' => [ProductController::class, 'addProduct'],
 '/test' => [ProductController::class, 'test'],
 '/' => [AuthController::class, 'login'],
//rajouter les routes de delete et update etc

3
 ],
];
WEBAPP
MIDDLEWARE
<?php
namespace App\Middleware;
use Psr\Http\Message\ServerRequestInterface;
class AuthMiddleware
{
 public function handle(ServerRequestInterface $request, callable $next)
 {
 session_start();
 if (!isset($_SESSION['user'])) {
 header('Location: /login');
 exit;
 }
 return $next($request);
 }
}
<?php
//Interface aussi
namespace App\Middleware;
use Psr\Http\Message\ServerRequestInterface;
interface MiddlewareInterface {
 public function handle(ServerRequestInterface $request, callable $next);
}
4. [cours/CQRS]
Définition du pattern CQRS avec mes mots :
Le pattern CQRS (Command Query Responsibility Segregation) consiste à séparer les
opérations de lecture (query) et d’écriture (command) dans une application. Contrairement à
une approche classique où les lectures et écritures se font sur le même modèle de données,
CQRS propose deux modèles distincts, chacun optimisé pour son usage.
Proposition d’implémentation préférée :
Parmi les différentes approches (simple séparation logique, architecture événementielle, usage
d’un bus de commandes, etc.), je retiendrais une implémentation basée sur les événements
(event sourcing léger).
Pourquoi ?
● Elle conserve un historique clair de toutes les modifications (audit, rollbacks
possibles).
● Permet de scaler indépendamment les lectures et les écritures, ce qui est essentiel
pour les systèmes à fort trafic.
● Favorise une meilleure résilience du système (découplage des composants).
Cependant, j’éviterais une mise en œuvre trop complexe dans un petit projet ou un MVP. Cette
implémentation est idéale pour des domaines où la cohérence des données, la traçabilité et la
scalabilité sont prioritaires (ex. : système bancaire, e-commerce).
5. [cours/Service Mesh - ISTIO]
Avantages d’ISTIO :
● Sécurité renforcée : gestion du chiffrement mTLS entre les services, gestion fine
des accès via des politiques.
● Observabilité accrue : metrics, logs et traces automatiques (via Prometheus,
Grafana, Jaeger...).
● Gestion centralisée du trafic entre services (canary releases, retries, circuit
breakers...).
● Découplage de la logique métier : les développeurs n’ont plus à intégrer ces
logiques dans le code.
Inconvénients :
● Complexité de mise en œuvre : nécessite de bien connaître Kubernetes et le
fonctionnement des sidecars.
4
● Surcharge en ressources : le déploiement de sidecars pour chaque pod consomme
CPU/RAM.
● Courbe d’apprentissage élevée.
Contexte d’utilisation idéal :
J’utiliserais ISTIO dans un environnement de microservices en production, déployé sur
Kubernetes, où la sécurité, la résilience et la visibilité réseau sont critiques. Par exemple, une
plateforme SaaS multi-tenant ou un SI bancaire avec de nombreux services communicants.
6. [cours/Architecture]
Architecture d’Entreprise :
C’est la vision globale du système d’information (SI) alignée avec la stratégie de l’entreprise.
Elle comprend les processus métier, les données, les applications et les technologies. Elle
permet de structurer le SI pour accompagner les objectifs à long terme (flexibilité, alignement,
rationalisation des coûts…).
Architecture Applicative :
Elle se concentre sur l’organisation interne des applications, leur structure, les composants,
les interfaces, etc. Elle traite davantage des aspects techniques : choix de l’architecture
(monolithe, microservices…), des protocoles, des patterns (MVC, CQRS…), etc.
Différence ou complémentarité :
● Différence : l’architecture d’entreprise est stratégique, tandis que l’architecture
applicative est opérationnelle et technique.
● Complémentarité : l’architecture d’entreprise définit le cadre, et l’architecture
applicative le concrétise. L'une ne peut pas fonctionner efficacement sans l'autre.
7. [cours/Sécurité]
Approche urbanisée et sécurité du SI :
Une approche urbanisée du SI consiste à structurer les composants selon des zones
fonctionnelles, des domaines, ou des couches logiques (front, back, référentiel,
intermédiation…).
Cela améliore la sécurité globale car :
● On peut isoler les couches sensibles (par exemple, accès restreint aux bases de
données).
● On applique des politiques de sécurité spécifiques par zone (firewalls,
segmentation réseau, authentification forte).
● La traçabilité et la surveillance sont facilitées (on sait mieux d’où viennent les flux).
● L’approche favorise une détection rapide des anomalies et une réduction du
périmètre d’attaque.
En résumé, une architecture urbanisée permet de mieux contrôler les flux, de limiter les
privilèges et d’appliquer une défense en profondeur.
Question 4 – ISTIO et le Service Mesh (1 pt)
Avantages :
● Gestion centralisée du trafic entre microservices : permet d’appliquer des
règles de routage, de répartition de charge et de sécurité sans modifier le code
applicatif.
● Observabilité accrue : ISTIO intègre nativement la collecte de métriques, logs et
traces, facilitant le monitoring.
● Résilience renforcée : grâce aux mécanismes comme les timeouts, retries,
circuit breakers.
● Sécurité : gestion centralisée de la communication chiffrée (TLS),
authentification et autorisation entre services.
Inconvénients :
● Complexité de mise en œuvre : architecture technique lourde à installer et
configurer.
● Consommation de ressources : l’ajout d’un proxy (envoy) à chaque pod
augmente l’usage mémoire/CPU.
● Courbe d’apprentissage élevée pour les équipes non familières avec le
maillage de services (service mesh).
Contexte d’utilisation :
ISTIO est recommandé dans une architecture microservices à grande échelle, où la
gestion manuelle des communications, de la sécurité et des logs devient ingérable. Par
exemple : un environnement Kubernetes complexe avec plusieurs services
interdépendants.
5
Question 5 – Pattern SAGA (0,75 pt)
Le pattern SAGA est utilisé dans les architectures microservices pour gérer les
transactions distribuées, c’est-à-dire les opérations qui impliquent plusieurs services
indépendants.
Cas d’usage :
Dans un site de réservation (vols, hôtels, paiement), plusieurs services doivent exécuter
leur tâche. Si un service échoue (par exemple le paiement), les autres doivent annuler
leurs actions (par exemple libérer la chambre).
→ Le pattern SAGA gère cela via :
● Orchestration : un service central coordonne les étapes.
● Chorégraphie : chaque service sait comment réagir à un évènement (plus
décentralisé).
Question 6 – Difficultés de mise en œuvre de GraphQL (0,75 pt)
● Complexité des requêtes : les clients peuvent formuler des requêtes très fines,
ce qui peut surcharger le backend si mal configuré.
● Courbe d’apprentissage : la compréhension de la structure de schémas,
résolveurs, directives peut être difficile.
● Problèmes de sécurité : les requêtes ouvertes peuvent exposer trop de
données si les permissions ne sont pas bien définies.
● Intégration difficile dans une architecture existante REST ou un backend
monolithique.
Question 7 – ADM (0,75 pt)
ADM = Architecture Decision Records
C’est une pratique d’ingénierie logicielle qui consiste à documenter chaque décision
architecturale importante (choix technologique, structure, compromis, etc.).
Elle permet :
● D’assurer la traçabilité des choix
● De faciliter la maintenance et la compréhension du système
● De justifier les décisions auprès des équipes futures
Question 8 – SOA (0,75 pt)
SOA (Service Oriented Architecture) est une architecture logicielle où les fonctionnalités
sont encapsulées sous forme de services réutilisables.
Avantages :
● Agilité : services réutilisables et combinables
● Interopérabilité : les services peuvent fonctionner sur différentes plateformes
● Scalabilité : ajout facile de nouvelles fonctionnalités
Question 9 – Urbanisation et sécurité du SI (0,75 pt)
Une approche urbanisée organise le système d’information en domaines logiques
cohérents, avec des flux bien identifiés.
Elle améliore la sécurité en :
● Centralisant les contrôles d’accès
● Réduisant les redondances de données sensibles
● Favorisant la séparation des responsabilités (principe du moindre privilège)
● Facilitant les audits et la traçabilité
Question 9 bis – Difficultés d’adoption d’OpenAPI (0,75 pt)
● Complexité technique pour les débutants : YAML, Swagger, validation de
schéma
● Maintien de la documentation : nécessite rigueur pour rester à jour
● Problèmes de gouvernance dans les gros projets (alignement entre équipes)
● Adaptation dans les projets existants non documentés ou utilisant d'autres
standards
Question 10 – Architecture d’entreprise vs Architecture applicative (1 pt)
● Architecture d’Entreprise : vision globale et stratégique, aligne les processus
métiers, les systèmes informatiques et les objectifs de l’entreprise.
6
→ Ex : choix de migration vers le cloud, gouvernance des données, alignement
IT/métier.
● Architecture Applicative : vision plus technique et détaillée, se concentre sur
l’organisation des applications, leurs interactions, flux et technologies
utilisées.
→ Ex : structure d’une application e-commerce, découpage en microservices.
Les deux sont complémentaires : l’architecture d’entreprise définit le "quoi et pourquoi",
l’architecture applicative définit le "comment".
Question 11 – Impact de l’IaC (Infrastructure as Code) sur les ingénieurs système (1 pt)
● Automatisation des tâches répétitives : plus besoin de configurer les serveurs
manuellement.
● Versioning de l’infrastructure : tout changement est traçable (via Git).
● Déploiement rapide et cohérent : même environnement en dev, test et prod.
● Travail collaboratif : code partagé, revu et testé comme du code applicatif.
→ Cela transforme l’ingénieur système en DevOps, plus proche des
développeurs.
Question 12 – Pourquoi Podman est vu comme l’avenir de Docker (0,75 pt)
● Plus sécurisé : fonctionne sans privilèges root, évitant certains risques
critiques.
● Compatible Docker : mêmes commandes, facile à adopter
● Architecture sans daemon : évite les problèmes liés à dockerd (crashs,
sécurité)
● Intégration avec systemd : utile dans des contextes système (Linux natif)
→ Podman est donc adapté aux environnements modernes, sécurisés et
modulaires.
Question 13 – Keycloak (0,75 pt)
Keycloak est une solution open-source de gestion des identités et des accès (IAM)
développée par Red Hat.
Fonctionnalités :
● SSO (Single Sign-On)
● Authentification fédérée (avec Google, Facebook...)
● Gestion des rôles et groupes
● Support OAuth2, OpenID Connect, SAML
→ Il simplifie l’intégration de sécurité centralisée dans les applications web
modernes.
Question 14 – Avantages et inconvénients de l’architecture événementielle (EDA) (1 pt)
Avantages :
● Haute scalabilité et performance : capable de traiter un grand nombre
d’évènements simultanés
● Découplage fort entre les composants
● Facilité d’évolution et d’ajout de fonctionnalités
● Favorise la résilience (services autonomes)
● Compatible avec les systèmes temps réel et l’IoT
Inconvénients :
● Débogage difficile : suivi de la chaîne d’événements complexe
● Dépendance à un broker (Kafka, RabbitMQ)
● Risque de perte de message en cas de mauvaise configuration
● Maintenance continue requise pour éviter des comportements imprévus
OpenAPI & Swagger
Q : Quelle est la différence entre OpenAPI et Swagger ?
R : OpenAPI est une spécification standardisée pour documenter des API RESTful.
7
Swagger est un ensemble d'outils qui implémente cette spécification (Swagger UI, Editor,
Codegen).
Q : Pourquoi sont-ils importants ?
R : Ils facilitent la documentation, le test et la génération automatique de code, tout en
favorisant la standardisation des API.
Q : Exemples d’outils Swagger ?
● Swagger UI : tester l’API en ligne
● Swagger Editor : créer/modifier les specs
● Swagger Codegen : générer du code client/serveur
Q : Avantages ?
● Standardisation, gain de temps, collaboration améliorée
● Facile à lire (YAML/JSON)
● Documentation interactive
\uD83D\uDCD8 7. API Gateway
Q : À quoi sert une API Gateway ?
R : C’est un point d’entrée unique pour toutes les requêtes vers un backend de
microservices, agissant comme un reverse proxy intelligent.
Q : Fonctions principales ?
● Routage
● Agrégation de réponses
● Sécurité (OAuth2, JWT)
● Caching
● Limitation de débit (rate limiting)
Q : Pourquoi est-ce utile ?
● Simplifie le client
● Centralise les règles de sécurité
● Optimise les performances
● Permet la scalabilité
Q : Exemples d’outils ?
● Open Source : Kong, Tyk, KrakenD
● Cloud : AWS API Gateway, Apigee, Azure APIM
\uD83D\uDCD8 8. GraphQL
Q : Qu’est-ce que GraphQL ?
R : Un langage de requête créé par Facebook en 2012, permettant d’accéder précisément
aux données souhaitées via un endpoint unique.
Q : Comment fonctionne-t-il ?
● Requêtes : lire des données
● Mutations : écrire ou modifier
● Schéma typé : types et opérations définis
● Résolveurs : connectent requêtes et base de données
Q : Avantages face à REST ?
● Moins de requêtes
● Plus flexible
● Réponses optimisées
● Meilleure évolutivité (sans versionnage)
Q : Inconvénients ?
● Plus complexe
● Risque de surcharge serveur si mal géré
\uD83D\uDCD8 9. gRPC (Google Remote Procedure Call)
Q : Qu’est-ce que gRPC ?
R : Un framework de communication interservices basé sur HTTP/2 et Protocol Buffers,
développé par Google en 2015.
Q : Avantages ?
● Haute performance (binaire)
8
● Communication multi-langages
● Support du streaming (client, serveur, bidirectionnel)
● Sécurité via TLS
Q : Inconvénients ?
● Difficile à utiliser depuis un navigateur
● Format binaire peu lisible
● Courbe d’apprentissage
Q : Cas d’usage ?
● Microservices
● Applications temps réel
● Streaming de données
\uD83D\uDCD8 10. Docker vs Podman
Q : Quelle est la différence principale entre Docker et Podman ?
R : Docker utilise un daemon, tandis que Podman est rootless (sans daemon), donc plus
sécurisé.
Q : Qu’ont-ils en commun ?
● Même format d’image
● Commandes compatibles
● Support de la conteneurisation
Q : Particularités de Docker ?
● Écosystème riche (Docker Hub, Compose)
● Très répandu en entreprise
Q : Particularités de Podman ?
● Architecture sans daemon
● Intégration avec systemd
● Plus sécurisé (rootless), développé par RedHat
1. Schémas de manipulation de données (Data Manipulation Patterns)
Q : Pourquoi se soucier de la gestion des données dans les systèmes modernes ?
R : Pour assurer la scalabilité, performance et résilience, surtout en microservices.
Q : Que dit le théorème CAP ?
R : On ne peut garantir que deux des trois propriétés suivantes : Cohérence, Disponibilité,
Tolérance au partitionnement.
Q : C’est quoi CQRS ?
R : Séparation des lectures et écritures (Command Query Responsibility Segregation),
utile pour les systèmes très lus (ex. e-commerce).
Q : Qu’est-ce qu’un pattern SAGA ?
R : Gestion des transactions distribuées par étapes avec compensation, orchestrées ou
chorégraphiées.
Q : Event Sourcing, c’est quoi ?
R : Stocker l’historique d’événements plutôt que l’état actuel. Pratique pour l’audit et la
blockchain.
Q : Les vues et read models ?
R : Vues pré-calculées pour optimiser les lectures rapides (dashboards, stats…).
\uD83D\uDCD8 2. CI / CD (Intégration et Déploiement Continu)
Q : À quoi sert le CI/CD ?
R : À automatiser le cycle de vie du développement logiciel, réduire les bugs, accélérer les
livraisons et améliorer la satisfaction client.
Q : Quelle est la différence entre CI et CD ?
● CI (Intégration Continue) : tests et build automatisés à chaque changement de
code.
● CD (Delivery/Deployment) : automatisation du déploiement vers la production.
Q : Quelles sont les étapes typiques ?
1. Phase source (git)
2. Build (compilation, tests unitaires)
3. Tests (intégration, end-to-end)
4. Staging
5. Production
6. Monitoring
Q : Quelles bonnes pratiques sont recommandées ?
9
● Automatisation maximale
● Tests fiables
● Déploiement progressif (canary, blue-green)
● Surveillance via Prometheus, Grafana, ELK...
\uD83D\uDCD8 3. GitHub Actions vs GitLab CI
Q : Qu’ont en commun GitLab CI et GitHub Actions ?
R : Deux solutions CI/CD permettant de tester, builder et déployer automatiquement du
code.
Q : Quelles sont leurs spécificités ?
● GitLab CI : Intégré à GitLab, pipeline structuré en gitlab-ci.yml.
● GitHub Actions : Flexible, intégré à GitHub, repose sur des workflows
déclenchés par événements (ex. pull request).
Q : Cas d’usage de GitHub Actions ?
● Messages automatiques pour issues/PR
● Déploiement
● Tests
● Publication de packages
● Utilisation de conteneurs
Q : Points forts de chacun ?
● GitHub Actions : simplicité, forte communauté
● GitLab CI : solution tout-en-un, complète pour les utilisateurs GitLab
\uD83D\uDCD8 4. Feature Toggle (Interrupteurs de fonctionnalités)
Q : C’est quoi un Feature Toggle ?
R : Un interrupteur qui permet d’activer ou désactiver dynamiquement une fonctionnalité
sans redéploiement.
Q : Quels sont ses avantages ?
● Déploiement progressif
● Moins de risques
● Réactivité accrue
● Amélioration de la collaboration
Q : Et les inconvénients ?
● Code plus complexe
● Tests démultipliés
● Surveillance nécessaire
● Coût d’infrastructure
Q : Quelles bonnes pratiques ?
● Documentation des toggles
● Revue et suppression régulière
● Types : release, expérimentation, opérationnel, permission
\uD83D\uDCD8 5. Microservices
Q : Quelle est la définition des microservices ?
R : Une architecture composée de petits services indépendants qui communiquent via des
API légères.
Q : Avantages ?
● Agilité
● Déploiement indépendant
● Résilience
● Liberté technologique
Q : Inconvénients ?
● Complexité accrue
● Débogage plus difficile
● Latence
10
● Multiplication des outils
Q : Types de communication ?
● Synchrone : REST, GraphQL
● Asynchrone : queues (RabbitMQ, Kafka), event-driven
Q : Déploiement et orchestration ?
● Conteneurisation (Docker)
● Orchestration (Kubernetes)
Questions & Réponses – Architecture Logicielle
1. Question 1 – 1 pt
Expliquez la différence fondamentale entre une API classique (REST) et une API utilisant
GraphQL.
Donnez un exemple d'utilisation pratique de GraphQL qui montre son avantage par
rapport à REST.
Référence : Réf. : GraphQL – fiche 24
REST utilise plusieurs endpoints pour accéder à différentes ressources, tandis que
GraphQL utilise un seul endpoint qui permet de récupérer précisément les données
nécessaires via une requête structurée. Exemple : pour une application de réseau social,
GraphQL permet d'obtenir le profil, les publications et les commentaires d’un utilisateur
en une seule requête, contrairement à REST qui nécessiterait plusieurs appels.
2. Question 2 – 0,75 pt
Quels sont les avantages et les inconvénients de l’architecture microservices ?
Citez un cas d’usage concret où ce type d’architecture est préférable à une architecture
monolithique.
Référence : Réf. : Microservices – fiche 21
Avantages : flexibilité technologique, scalabilité, déploiement indépendant, résilience.
Inconvénients : complexité de gestion, communication interservices, debugging difficile.
Cas d’usage : une plateforme e-commerce (catalogue, paiement, utilisateur) permet de
mettre à jour indépendamment chaque service.
3. Question 3 – 1 pt
Décrivez le fonctionnement de GitHub Actions et donnez deux cas d’usage typiques.
Comparez brièvement avec GitLab CI.
Référence : Réf. : GitHub Actions vs GitLab CI – fiche 19
GitHub Actions fonctionne par des fichiers YAML décrivant des workflows qui réagissent
à des événements (push, pull request). Cas d’usage : tests automatisés à chaque push,
déploiement sur un serveur. GitHub Actions est intégré à GitHub, tandis que GitLab CI est
intégré à GitLab avec une gestion centralisée des pipelines.
4. Question 4 – 0,75 pt
Décrivez les objectifs du pattern Event Sourcing.
Dans quel contexte choisiriez-vous ce modèle de stockage ?
Référence : Réf. : Data Manipulation Patterns – fiche 17
Event Sourcing stocke l’historique complet des événements plutôt que l’état final. Il
permet un audit complet et la reconstruction de l’état. On l’utilise dans des contextes
réglementés ou sensibles aux changements (banques, systèmes de vote).
5. Question 5 – 0,75 pt
Quels sont les apports d’une spécification comme OpenAPI dans le développement d’une
API ?
Indiquez deux outils de l’écosystème Swagger utilisés pour exploiter cette spécification.
Référence : Réf. : OpenAPI / Swagger – fiche 22
OpenAPI permet de documenter clairement les endpoints, paramètres, réponses et
sécurité. Outils Swagger : Swagger UI (test visuel), Swagger Editor (écriture de specs).
6. Question 6 – 1 pt
Comparez Podman et Docker en termes d’architecture et de sécurité.
Pourquoi Podman est-il considéré comme une alternative plus moderne ?
Référence : Réf. : Podman vs Docker – fiche 37
Docker utilise un daemon centralisé avec accès root, tandis que Podman est rootless et
sans daemon, plus sécurisé. Podman est modulaire, compatible Docker, mieux intégré à
systemd, ce qui le rend plus adapté à des environnements modernes.
7. Question 7 – 0,75 pt
Expliquez le rôle et les fonctionnalités principales d’une API Gateway dans une
architecture microservices.
Pourquoi est-elle souvent couplée à un Service Mesh comme ISTIO ?
Référence : Réf. : API Gateway – fiche 23
L’API Gateway agit comme point d’entrée unique, gère l’authentification, la répartition de
charge, l’agrégation de réponse. Couplée à ISTIO, elle offre contrôle fin, sécurité et
observabilité entre microservices.
8. Question 8 – 1 pt
Quelles sont les principales fonctionnalités offertes par Kubernetes ?
Expliquez pourquoi cet outil est souvent préféré pour orchestrer des conteneurs à grande
échelle.
Référence : Réf. : Kubernetes – fiche 38
Fonctionnalités : autoscaling, gestion des pods, redémarrage automatique, gestion des
ressources, secrets, configuration, déploiement progressif. Kubernetes est préféré pour
sa résilience, portabilité et son écosystème mature.
9. Question 9 – 0,75 pt
Citez et décrivez deux types de toggles utilisés dans une architecture avec Feature
Toggle.
Pourquoi est-il important de gérer leur cycle de vie ?
Référence : Réf. : Feature Toggle – fiche 20
11
Toggles de release (activation progressive) et toggles de permission (accès premium).
Leur cycle de vie doit être contrôlé pour éviter la dette technique, maintenir la lisibilité du
code, et supprimer les toggles obsolètes.
10. Question 10 – 1 pt
Expliquez ce qu’est OAuth et à quoi sert un JWT dans le processus d’authentification.
Quels sont les avantages de Keycloak dans ce contexte ?
Référence : Réf. : OAuth / JWT / Keycloak – fiche 40
OAuth permet une délégation sécurisée de droits, JWT transporte l’identité de manière
sécurisée (stateless). Keycloak centralise la gestion des identités, offre SSO, fédération et
gestion des rôles avec OAuth2 et OpenID
EX2024
Q1) Les APIs exposés en mode REST utilisent les verbes HTTP pour déterminer
l’action qui doit être réalisée.
Les verbes couramment utilisés sont GET, POST, DELETE, PUT et PATCH.
La différence convenue entre PUT et PATCH qui font tous les deux de la mise à
jour, est que l’un (PUT) effectue une mise à jour complète de la ressource ciblée
à partir des données transmises, alors que l’autre (PATCH) ne modifie que les
données transmises et uniquement celles-ci.
On constate que le service fourni dans le dossier `q1` ne traite pas de cette
différence.

Il vous est demandé de fournir le code qui va permettre de traiter cette
différence.
Que pensez-vous des codes retours qui sont actuellement implémentés?
//modele employee PATCH
 public function updateFields($id, $fields)
 {
 $setParts = [];
 $params = [];
 foreach ($fields as $key => $value) {
 $setParts[] = "$key = ?";
 $params[] = $value;
 }
 $params[] = $id;
 $sql = "UPDATE HumanResources.Employee SET " . implode(', ', $setParts) . "
WHERE BusinessEntityID = ?";
 return $this->update($sql, $params);
 }
//controlleur employee PATCH
function editAll($id){
//On vérifie si le département indiqué existe
$mEmployee=$this->loadModel('Employee');
 $d=$mEmployee->getOne($id);
 if (empty($d)){
 $this->send_response(404,'Employee id provided does not exist, ... and could not
be updated');
 }
 //parse_str(file_get_contents("php://input"),$put_vars);
 $data = json_decode(file_get_contents('php://input'), true);
 if (!is_array($data) || empty($data)) {
 return $this->send_response(400, 'No data provided');
 }
 $fieldsToUpdate = [];
 $allowedFields = ['NationalIDNumber', 'ContactID', 'LoginID', 'Title', 'MaritalStatus',
'Gender', 'HireDate', 'SickLeaveHours', 'VacationHours', 'CurrentFlag'];
 foreach ($allowedFields as $field) {
 if (isset($data[$field])) {
 $value = $data[$field];
 if (in_array($field, ['SickLeaveHours', 'VacationHours', 'CurrentFlag'])) {
 $fieldsToUpdate[$field] = intval($value);
 } else {
 $fieldsToUpdate[$field] = trim($value); }}}
 if (empty($fieldsToUpdate)) {
 return $this->send_response(422, 'No valid fields to update');
 }
 $success = $mEmployee->updateFields($id, $fieldsToUpdate);
 if ($success) {
 return $this->send_response(200, 'Employee partially updated');
 } else {
 return $this->send_response(500, 'Partial update failed');
 }
 }
//modele employee PUT
12
public function edit($id,$nid,$cid,$lid,$t,$ms,$g,$hd,$slh,$vh,$cf){
 $q='UPDATE `employee` SET '
 .'NationalIDNumber=:p_nid, '
 .'ContactID=:p_cid, '
 .'LoginID=:p_lid, '
 .'Title=:p_t, '
 .'MaritalStatus=:p_ms, '
 .'Gender=:p_g, '
 .'HireDate=:p_hd, '
 .'SickLeaveHours=:p_slh, '
 .'VacationHours=:p_vh, '
 .'CurrentFlag=:p_cf, '
 .'ModifiedDate=NOW() '
 .'WHERE EmployeeID=:p_id';
 $p=array(
 ':p_nid'=> array('value'=>$nid, 'type'=>PDO::PARAM_STR),
 ':p_cid'=> array('value'=>$cid, 'type'=>PDO::PARAM_STR),
 ':p_lid'=> array('value'=>$lid, 'type'=>PDO::PARAM_STR),
 ':p_t' => array('value'=>$t, 'type'=>PDO::PARAM_STR),
 ':p_ms' => array('value'=>$ms, 'type'=>PDO::PARAM_STR),
 ':p_g' => array('value'=>$g, 'type'=>PDO::PARAM_STR),
 ':p_hd' => array('value'=>$hd, 'type'=>PDO::PARAM_STR),
 ':p_slh'=> array('value'=>$slh, 'type'=>PDO::PARAM_INT),
 ':p_vh' => array('value'=>$vh, 'type'=>PDO::PARAM_INT),
 ':p_cf' => array('value'=>$cf, 'type'=>PDO::PARAM_INT),
 ':p_id' => array('value'=>$id, 'type'=>PDO::PARAM_INT)
 );
 return($this->update($q,$p));
 }
//controlleur employee PUT
function edit($id){
//On vérifie si le département indiqué existe
$mEmployee=$this->loadModel('Employee');
 $d=$mEmployee->getOne($id);
 if (empty($d)){
 $this->send_response(404,'Employee id provided does not exist, ... and could not
be updated');
 }
 //parse_str(file_get_contents("php://input"),$put_vars);
 $put_vars=json_decode(file_get_contents('php://input'), true);
 //On s'assure que les données minimales attendues sont présentes
 if ( ! ( ( isset($put_vars['NationalIDNumber']) &&
!empty($put_vars['NationalIDNumber']) && is_string($put_vars['NationalIDNumber']) )
 && ( isset($put_vars['ContactID']) && !empty($put_vars['ContactID']) &&
is_string($put_vars['ContactID']) )
 && ( isset($put_vars['LoginID']) && !empty($put_vars['LoginID']) &&
is_string($put_vars['LoginID']) )
 && ( isset($put_vars['Title']) && !empty($put_vars['Title']) &&
is_string($put_vars['Title']) )
 && ( isset($put_vars['MaritalStatus']) && !empty($put_vars['MaritalStatus']) &&
is_string($put_vars['MaritalStatus']) )
 && ( isset($put_vars['Gender']) && !empty($put_vars['Gender']) &&
is_string($put_vars['Gender']) )
 && ( isset($put_vars['HireDate']) && !empty($put_vars['HireDate']) &&
is_string($put_vars['HireDate']) )
 && ( isset($put_vars['SickLeaveHours']) &&
!empty($put_vars['SickLeaveHours']) && is_numeric($put_vars['SickLeaveHours']) )
 && ( isset($put_vars['VacationHours']) && !empty($put_vars['VacationHours'])
&& is_numeric($put_vars['VacationHours']) )
 && ( isset($put_vars['CurrentFlag']) && !empty($put_vars['CurrentFlag']) &&
is_numeric($put_vars['CurrentFlag']) )
 ) ){
//Erreur sur les données envoyées
 $this->send_response(406,'Missing required parameters or incorrect parameter
provided for edition',$put_vars);
 exit;
 }
 //On récupère les données putées
 $nid = !empty($put_vars['NationalIDNumber']) ?
trim($put_vars['NationalIDNumber']) : '';
 $cid = !empty($put_vars['ContactID']) ? trim($put_vars['ContactID']) : '';
 $lid = !empty($put_vars['LoginID']) ? trim($put_vars['LoginID']) : '';
 $t = !empty($put_vars['Title']) ? trim($put_vars['Title']) : '';
 $ms = !empty($put_vars['MaritalStatus']) ? trim($put_vars['MaritalStatus']) : '';
 $g = !empty($put_vars['Gender']) ? trim($put_vars['Gender']) : '';
 $hd = !empty($put_vars['HireDate']) ? trim($put_vars['HireDate']) : '';
 $sf = !empty($put_vars['SalariedFlag']) ? trim($put_vars['SalariedFlag']) : '';
13
 $slh = !empty($put_vars['SickLeaveHours']) ?
intval(trim($put_vars['SickLeaveHours'])) : '';
 $vh = !empty($put_vars['VacationHours']) ? intval(trim($put_vars['VacationHours'])) :
'';
 $cf = !empty($put_vars['CurrentFlag']) ? intval(trim($put_vars['CurrentFlag'])) : '';
 if ($mEmployee->edit($id,$nid,$cid,$lid,$t,$ms,$g,$hd,$slh,$vh,$cf))
$this->send_response(201,'Employee updated',$id);
 else $this->send_response(200,'Impossible to edit employee',$mEmployee->err);
}
2) Vous êtes responsable de la maintenance évolutive de la WebApp présente
dans le sous-dossier `q2`.
On vient vous faire remarquer qu’un certain nombre de fonctionnalités de sont
pas présentes ou incorrectes :
a) Il n’est pas possible de modifier un département
//modele departement
 public function edit($id,$n,$gn){
 $q='UPDATE `department` SET Name=:p_n, GroupName=:p_gn,
ModifiedDate=NOW() WHERE DepartmentID=:p_id';
 $p=array(
 ':p_n' => array('value'=>$n, 'type'=>PDO::PARAM_STR),
 ':p_gn'=> array('value'=>$gn, 'type'=>PDO::PARAM_STR),
 ':p_id'=> array('value'=>$id, 'type'=>PDO::PARAM_INT)
 );
 return($this->update($q,$p));
 }
//controlleur departement
function edit($id){
//On vérifie si le département indiqué existe
$mDepartment=$this->loadModel('Department');
 $d=$mDepartment->getAll($id);
 if (empty($d)){
 $this->send_response(404,'Deparment id provided does not exit, ... and could not
be updated');
 }
 parse_str(file_get_contents("php://input"),$put_vars);
 //On s'assure que les données minimales attendues sont présentes
 if ( ! ( ( isset($put_vars['Name']) && !empty($put_vars['Name']) &&
is_string($put_vars['Name']) )
 && ( isset($put_vars['GName']) && !empty($put_vars['GName']) &&
is_string($put_vars['GName']) )
 ) ){
//Erreur sur les données envoyées
 $this->send_response(406,'Missing required parameters or incorrect parameter
provided for edition',$put_vars);
 exit;
 }
 //On récupère les données putées
 $Name = !empty($put_vars['Name']) ? trim($put_vars['Name']) : '';
 $GName = !empty($put_vars['GName']) ? trim($put_vars['GName']) : '';
 if ($mDepartment->edit($id,$Name,$GName))
$this->send_response(201,'Department updated',$id);
 else $this->send_response(200,'Impossible to edit
department',$mDepartment->err);
}
2) On ne sait pas dans quel département travaille un employé
//modele employee (departement)
//Je suppose que les emps sont presents dans la societe
 public function getDepByEmployers(){
 $q = 'SELECT e.* , d.name FROM `Employer`as e INNER JOIN
`EmployerDepartmentHistory`as edh
 ON e.BusinessEntityID = edh.BusinessEntityID INNER JOIN `Departement`
as d
 ON edh.DepartementID = d.DepartementId Where edh.EndDate IS NULL';
 return $this->select($q);
 }
//modele departement(pour recherche avec id de l’emp - LEON)
public function getDepByEmployer($idEmployer){
 $q='SELECT d.name FROM `department`as d INNER JOIN
`EmployerDepartmentHistory`as edh
 ON d.BusinessEntityID = $idEmployer Where edh.EndDate IS NULL';
 return $this->select($q);
 }
//controlleur (employee)
14
function listall(){
 if (!$this->s->isLogged()) $this->redirect('user','login');
 //On récupère les données dans le model
 $mEmployee=$this->loadModel('Employee');
 $alle=$mEmployee->getDepByEmployers();
 //On affiche la liste dans la vue
 $theview=new View();
 $theview->addvar('allemployees',$alle);
 $theview->display('Liste des employés','employee','listall');
}
3) Il est nécessaire de saisir le ContactID de l’employée alors que l’information
existe au sein de la base, et qu’il serait tellement plus simple de choisir
directement le bon contact, dans un combo par exemple
4) Il n'est pas possible de saisir le manager de l'employée que l'on créé
//modele employee (contact + manager)
public function getContactType(){
 $q='SELECT * FROM `ContactType`';
 return $this->select($q);
 }
 public function getManager() {
 $q = "SELECT e.id, p.name,p.prenom FROM Employee e INNER JOIN personne
p
 ON e.BusinessEntityID = p.BusinessEntityID WHERE e.jobTitle LIKE
'%Manager%'";
 return $this->select($q);
 } //controlleur employee (contact + manager)
function add(){
//On affiche une vue qui va permettre d'ajouter un département
 $mEmployee=$this->loadModel('Employee');
 $contacttype = $mEmployee->getContactType();
 $managers = $mEmployee->getManager();
$theview=new View();
 $theview->addvar('contacttype',$contacttype);
 $theview->addvar('managers',$managers);
$theview->display('Ajout d\'un employé','employee','add');
}
//View employee(contact + manager)
//view/employee/v_add
<div class="form-group row">
<label for="ContactID" class="col-sm-3
col-form-label">Contact:</label>
<div class="col-sm-8">
<!-- <input type="text" class="form-control"
id="ContactID" name="ContactID" placeholder="Nom du groupe" required>-->
 <select class="form-control" id="ContactID" name="ContactID" required >
 <?php if (isset($contacttype) ){
 foreach ($contacttype as $contact){?>
 <option value = "<?php echo $contact['id'];?>"><?php echo
$contact['name'];?></option>
 <?php }}?>
 </select>>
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
 <option value = "<?php echo $manager['id'];?>"><?php echo
$manager['name'].' '.$manager['prenom'] ;?></option>
 <?php }}?>
 </select>>
 </div>
 </div>
//rappel important, faut modifier la fonction add dans le modèle de l’employee pour
rajouter son manager
Q3) Vous êtes chargé de faire l’évolution de l’application, et donc de produire le
code de l’application modifiée.
Vous êtes responsable de la maintenance évolutive de la WebApp présente
dans le sous-dossier `q3`.
15
Afin de renforcer la stabilité de l’application on vous demande de gérer les cas
où l’appel demandé n’est pas correct et de renvoyer (et afficher) « un 404 ».
(c’est dans index.php)
$controllerfilename='c_'.$controller.'.php';
//On vérifie que le controller existe
if (!file_exists(CONTROLLERS.DS.$controllerfilename)){
echo 'Controller demandé inexistant';
 http_response_code(404);
 exit();
}
include CONTROLLERS.DS.$controllerfilename;
//On construit le nom de la classe que l'on va instancier
$controllername=ucfirst($controller).'Controller';
//On instancie cette classe
$c=new $controllername();
//On vérifie que la méthode existe
if (!method_exists($c,$method)) {
echo 'La méthode demandée n\'existe pas';
 http_response_code(404);
 exit();
}
//On appelle la méthode demandée (ou la méthode par défaut)
If ($id) $c->$method($id);
else $c->$method();
Suppression 2023 Il n'est pas possible de supprimer un département
//modele departement
 public function remove($id){
 $q='DELETE FROM `department` WHERE DepartmentID=:p_id';
 $p=array(
 ':p_id'=> array('value'=>$id, 'type'=>PDO::PARAM_INT)
 );
 return $this->delete($q,$p);
 }
//controlleur departement
function remove($id){
//On vérifie si le département indiqué existe
$mDepartment=$this->loadModel('Department');
 $d=$mDepartment->remove($id);
 if (empty($d)){
 $this->send_response(404,'Deparment id provided does not exit, ... and could
not be deleted');
 }
}}
//HttpClient: à utiliser dans client au lieu des CURL à la demande
// app/Services/HttpClient.php
namespace App\Services;
use GuzzleHttp\Client;
use Psr\Http\Client\ClientInterface;
use GuzzleHttp\Psr7\Request;
class HttpClient
{ private ClientInterface $client;
 public function __construct()
 {
 $this->client = new Client();
 }
 public function fetchData(string $url): array
 {
 $request = new Request('GET', $url);
 $response = $this->client->sendRequest($request);
 if ($response->getStatusCode() !== 200) {
 throw new \Exception("Erreur API : " . $response->getReasonPhrase());
 }
 $body = $response->getBody()->getContents();
 $decoded = json_decode($body, true);
 if (json_last_error() !== JSON_ERROR_NONE) {
 throw new \Exception("Erreur JSON : " . json_last_error_msg());
 }
 return $decoded;
 }
 public function postData(string $url, array $data): array
 {
 $client = new Client();
16
 $response = $client->request('POST', $url, [
 'json' => $data,
 'headers' => [
 'Accept' => 'application/json',
 ]
 ]);
 if ($response->getStatusCode() !== 200 && $response->getStatusCode() !==
201) {
 throw new \Exception("Erreur API : " . $response->getReasonPhrase());
 }
 $body = $response->getBody()->getContents();
 $decoded = json_decode($body, true);
 if (json_last_error() !== JSON_ERROR_NONE) {
 throw new \Exception("Erreur JSON : " . json_last_error_msg());
 }
 return $decoded;
 }
}
//On l’utilise comme ça dans le controlleur
require 'vendor/autoload.php'; // si tu utilises Guzzle via Composer
use GuzzleHttp\Client;
// 🟢 Ici tu récupères les paramètres GET dans l'URL
$nom = $_GET['nom'] ?? null;
$prenom = $_GET['prenom'] ?? null;
if ($nom && $prenom) {
 $client = new HttpClient();
 try {
 $response = $client->postData('https://api.exemple.com/submit', [
 'nom' => $nom,
 'prenom' => $prenom
 ]);
 echo "Réponse API : <pre>";
 print_r($response);
 echo "</pre>";
 } catch (Exception $e) {
 echo "Erreur : " . $e->getMessage();
 }
} else {
 echo "Veuillez fournir ?nom=...&prenom=... dans l'URL.";
}
*/