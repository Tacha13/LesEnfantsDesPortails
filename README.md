# Les Enfants Des Portails

## Description

Projet de création de site web pour un auteur de romans à destination d'adolescents dans le cadre de l'obtention du titre professionnel DWWM.

## Stack technique

Environnement : 
- Docker avec MariaDB + phpMyAdmin
- MongoDB

Front-end : 
- HTML5
- CSS 
- Framework Bootstrap 5.3.8

Back-end : 

- PHP 8.4 
- Composer
- phpdotenv (à venir)
- PHPMailer (à venir)
- mongodb/mongodb (à venir)

BDD relationnelle : 
- MariaDB  via Docker


BDD NoSql : 
- MongoDB 8.0

Mail : 
- MailTrap (à venir)


## Installation locale

Veuillez suivre les étapes ci-dessous pour installer le projet en local :

1. Prérequis : Git installé, Docker Desktop installé et ouvert, terminal ou Visual Studio.

2. Créer un dossier en local par exemple : lesenfantsdesportails

3. Sélectionner le dossier créé et choisir ouvrir avec Visual Studio Code

2.  Cloner le projet

Dans le terminal de Visual Studio Code, taper la ligne de commande ci-dessous :

```git clone https://github.com/Tacha13/LesEnfantsDesPortails.```

3. Se positionner sur le dossier projet

```cd LesEnfantsDesPortails```

### Installation .env.docker

Copier .env.example et le nommer .env.docker
Attention : tous les mots de passe sont obligatoires.

- DB_USER / MARIADB_USER : créer le même identifiant
- DB_PASSWORD / MARIADB_PASSWORD : créer le même mot de passe
- MARIADB_ROOT_PASSWORD : créer un autre mot de passe pour root
- Remplir MONGO_URI 
- Remplir les lignes de Mailtrap avec ses propres identifiants Mailtrap
- MONGO_INITDB_ROOT_USERNAME / PASSWORD : même utilisateur et mot de passe que dans MONGO_URI


### Démarrer l'application avec Docker (Docker contient 4 conteneurs : le site, MariaDB, MongoDB, phpMyAdmin qui démarrent ensemble et sont isolés)

- Saisir docker compose up --build dans le terminal (lance la construction de l'image du site avec le dockerfile et démarre les 4 conteneurs)
**NB :** au premier lancement, les tables de schema.sql et donnees.sql sont créées et remplies.
- dans un deuxième terminal (laisser le premier ouvert, il sert à l'exécution de Docker et de l'application) exécuter la commande suivante : 
    ```docker compose exec app composer install ```
    Cette commande permet de lire les bibliothèques de composer.json et de les télécharger dans le dossier vendor.

### Lancer l'application en local

- accès avec http://localhost:8090/

### Base de données

- accès à phpMyAdmin via le site http://localhost:8091/
- Indiquer les identifiants renseignés dans le fichier .env.docker MARIADB_USER et MARIADB_PASSWORD

### Repartir de zéro (base de données)

```docker compose down -v ```
Cela efface également les données des bases MariaDB et MongoDB.

```docker compose down -v```
```docker compose up --build```

Au redémarrage, les volumes étant vides, schema.sql puis donnees.sql sont exécutés à nouveau.

### Arrêter le service Docker

2 façons : 
- soit avec CTRL + C
- soit avec la commande : docker compose down

