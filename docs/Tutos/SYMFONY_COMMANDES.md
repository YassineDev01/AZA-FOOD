# Symfony - Commandes utiles


# Serveur Symfony

```bash
# Démarrer le serveur de développement Symfony
symfony serve

# Démarrer le serveur sur un environnement spécifique
APP_ENV=prod APP_DEBUG=0 symfony server:start

# Voir le statut du serveur Symfony
symfony server:status

# Arrêter le serveur Symfony
symfony server:stop
```

---

# Cache Symfony

```bash
# Nettoyer le cache de l'environnement courant
php bin/console cache:clear

# Nettoyer le cache en production
APP_ENV=prod php bin/console cache:clear

# Supprimer manuellement le cache de production
rm -rf var/cache/prod
```

---

# Routes et Services

```bash
# Afficher toutes les routes disponibles
php bin/console debug:router

# Rechercher une route spécifique
php bin/console debug:router nom_de_la_route

# Afficher tous les services du conteneur Symfony
php bin/console debug:container

# Vérifier un service particulier
php bin/console debug:container NomDuService
```

---

# Base de données - Doctrine ORM

## Création et gestion de la base

```bash
# Créer la base de données configurée dans DATABASE_URL
php bin/console doctrine:database:create

# Supprimer la base de données
php bin/console doctrine:database:drop --force

# Vérifier la connexion à la base de données
php bin/console dbal:run-sql "SELECT 1"
```

---

## Entités et migrations

```bash
# Créer une nouvelle entité Doctrine
php bin/console make:entity NomEntite

# Générer une migration après modification des entités
php bin/console make:migration

# Voir l'état des migrations
php bin/console doctrine:migrations:status

# Appliquer les migrations
php bin/console doctrine:migrations:migrate

# Revenir à une migration précédente
php bin/console doctrine:migrations:migrate prev
```

---

## Mise à jour du schéma

```bash
# Mettre à jour directement la structure de la base
# ⚠️ Déconseillé en production
php bin/console doctrine:schema:update --force
```

---

## Données de test (Fixtures)

```bash
# Charger des données de test
php bin/console doctrine:fixtures:load
```

---

# Génération de code avec MakerBundle

```bash
# Créer un contrôleur
php bin/console make:controller NomController

# Créer un formulaire Symfony
php bin/console make:form NomFormType

# Créer un CRUD complet
php bin/console make:crud NomEntite

# Créer une classe de test
php bin/console make:test
```

---

# Sécurité Symfony

```bash
# Créer un système d'authentification
php bin/console make:security:form-login

# Créer un utilisateur
php bin/console make:user

# Vérifier les règles de sécurité
php bin/console debug:container security
```

---

# Logs et erreurs

```bash
# Afficher les logs de développement
tail -f var/log/dev.log

# Suivre les logs de production en temps réel
tail -f var/log/prod.log

# Voir les erreurs Symfony en production
APP_ENV=prod php bin/console about
```

---

# Front-end (Assets)

## NPM / JavaScript

```bash
# Installer les dépendances Node.js
npm install

# Lancer la compilation en développement
npm run dev

# Compiler les fichiers pour la production
npm run build
```

---

# Tests

```bash
# Lancer les tests PHPUnit
php bin/phpunit

# Lancer les tests avec Symfony
php bin/console lint:yaml
php bin/console lint:twig
php bin/console lint:container
```

---

# Informations du projet

```bash
# Afficher les informations Symfony
php bin/console about

# Afficher la version Symfony
php bin/console --version

# Vérifier les prérequis Symfony
symfony check:requirements

# Voir les paquets installés
composer show
```

---

# Composer

```bash
# Installer les dépendances PHP
composer install

# Mettre à jour les dépendances
composer update

# Ajouter un package Symfony
composer require nom_du_package

# Supprimer un package
composer remove nom_du_package
```

---

# Workflow quotidien recommandé

```bash
# 1. Récupérer les dernières modifications
git pull

# 2. Vérifier l'état du projet
git status

# 3. Modifier le code

# 4. Tester l'application
php bin/console cache:clear

# 5. Créer une migration si nécessaire
php bin/console make:migration

# 6. Appliquer la migration
php bin/console doctrine:migrations:migrate

# 7. Enregistrer les modifications
git add .
git commit -m "Description des modifications"

# 8. Envoyer vers le dépôt distant
git push
```

---
