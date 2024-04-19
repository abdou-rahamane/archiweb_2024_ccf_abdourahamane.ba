# Examen du 19/04/2024 - Architecture N-tiers et développement web - CCF
Le sujet est remis sous forme de repository GITHUB dont l’adresse est `https://github.com/uha-fr/archiweb_2024_ccf_prenom.nom` où `prenom.nom` reprend la structure utilisée pour l'adresse mail (`prenom.nom@uha.fr`) de l'élève.


## La préparation de l'environnement
L'élève a disposé d'un temps de préparation de son environnement, à l'aide du dossier `archiweb_2024_ccf_prepare`.  


## Le sujet
Le sujet contient les éléments suivants:
* un document `readme.md`qui décrit le contexte de cet examen
* des répertoires `q1`, `q2`, `q3` qui contiennent du code source permettant de traiter les questions nécessitant de produire du code.  


## Conditions de remise de la copie  
L'élève devra produire une « *copie* » numérique.  
Aucune remise de document papier ne sera prise en compte.  
Aucun document autre que ceux inclus dans le repository git ne sera pris en compte.  
La version du repository git qui sera pris en compte sera celle du serveur github.com, et uniquement celle-ci.  
  
La remise de la copie se fera donc à l’aide du projet GITHUB qui lui a été attribué.  
L’élève est libre d’utiliser les outils à sa disposition et de structurer sa copie selon son bon vouloir.  
La « copie » pourra être représentée par du code (SQL, PHP, HTML) et/ou divers documents numériques UNIQUEMENT au format texte simple (TXT, SQL, MD) contenus au sein du projet, sauf cas spécifique (schéma).  
Il conviendra à l'élève de s’assurer que les instructions pour la bonne compréhension de sa copie soient clairement établies au sein de celle-ci.  
De plus, il est de la responsabilité de l’élève de s’assurer que les documents soient lisibles et non corrompus.  
  
L’élève pourra mettre à jour de manière régulière sa copie numérique (son repository GITHUB personnel) au cours de l’examen.  
Si nécéssaire il indiquera au surveillant sa volonté pour lever les blocages éventuels.  
**Il ne sera plus possible de modifier sa copie numérique une fois l’examen terminé.**


## Note préalable
Il est demandé d’apporter un soin particulier aux réponses.  
Toute réponse pouvant prêter à confusion devra s’appuyer sur un ensemble *d’hypothèses* qui auront été clairement exprimées.  
Le but est de s’assurer que les notions sont maîtrisées. A titre d’exemple, lorsque l’on demande la signification d’un acronyme, il ne suffit pas de donner sa définition, mais d’expliquer quel est son contexte d’utilisation, son usage, …  connuus.  


## Questions  
### Coding  
#### Question 1  *2,5 pts*
Les APIs exposés en mode REST utilisent les verbes HTTP pour déterminer l’action qui doit être réalisée.  
Les verbes couramment utilisés sont GET, POST, DELETE, PUT et PATCH.  
La différence convenue entre PUT et PATCH qui font tous les deux de la mise à jour, est que l’un (PUT) effectue une mise à jour complète de la ressource ciblée à partir des données transmises, alors que l’autre (PATCH) ne modifie que les données transmises et uniquement celles-ci.  
On constate que le service fourni dans le dossier `q1` ne traite pas de cette différence.  
  
Il vous est demandé de fournir le code qui va permettre de traiter cette différence.  
Que pensez des codes retours qui sont actuellement implémentés?
#### Question 2 *6 pts*
Vous êtes responsable de la maintenance évolutive de la WebApp présente dans le sous-dossier `q2`.  

On vient vous faire remarquer qu’un certain nombre de fonctionnalités de sont pas présentes ou incorrectes :  
* Il n’est pas possible de modifier un département  
* On ne sait pas dans quel département travaille un employé  
* Il est nécessaire de saisir le ContactID de l’employée alors que l’information existe au sein de la base, et qu’il serait tellement plus simple de choisir directement le bon contact, dans un combo par exemple  

#### Question 3  *1,5 pts*
Vous êtes chargé de faire l’évolution de l’application, et donc de produire le code de l’application modifiée.  
  
Vous êtes responsable de la maintenance évolutive de la WebApp présente dans le sous-dossier `q3`.  
Afin de renforcer la stabilité de l’application on vous demander de gérer les cas où l’appel demandé n’est pas correct et de renvoyer (et afficher) « un 404 ».  

### Autour du cours  
#### Question 4  *1 pts*   
Présentez avec vos mots les avantages et inconvénients de l’utilisation d’un composant comme ISTIO qui est un des composants techniques qui permet d'implémenter un Service Mesh.  
Expliquez dans quel contexte de développement vous utiliseriez ce composant et pourquoi.  
#### Question 5  *0,75 pts*   
Expliquez le cas d'usage de mise en oeuvre du Pattern SAGA que vous présenterez.  
#### Question 6  *0,75 pts*   
Expliquez les difficultés de mise en oeuvre de GraphQL.  
#### Question 7  *0,75 pts*   
Contextualisez ADM.  
#### Question 8  *0,75 pts*   
Définissez SOA.  
#### Question 9  *0,75 pts*   
En quoi une approche urbanisée va permettre d’améliorer la sécurité globale du SI d’une organisation?  
#### Question 9  *0,75 pts*   
Quelles peuvent être les difficultés d'adoption d'OpenAPI?  
#### Question 10  *1 pts*  
Présentez ce que représente pour vous l’Architecture d’Entreprise et l’Architecture Applicative, en insistant sur les différences ou les compléments.  
#### Question 11  *1 pts*  
En quoi la mise en oeuvre de l'IaC, change la façon de travailler des ingénieurs système?
#### Question 12  *0,75 pts*   
Pourquoi Podman peut-être considéré comme l'avenir de Docker?  
#### Question 13  *0,75 pts*   
Présentez Keycloak.
#### Question 14  *1 pts*     
Quels sont les avantages et inconvénients d'une architecture évènementielle *(ou Event Driven Architecture, en anglais)*