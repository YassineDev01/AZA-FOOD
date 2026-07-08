# Commandes Git - Guide rapide

## 1. Configuration Git

### Vérifier la configuration Git

```bash
git config --list
```

Affiche la configuration actuelle de Git.

---

### Configurer son nom

```bash
git config --global user.name "Votre Nom"
```

Définit le nom utilisé dans les commits.

Exemple :

```bash
git config --global user.name "Yassine Ramazan"
```

---

### Configurer son email

```bash
git config --global user.email "votre@email.com"
```

Définit l'adresse email associée aux commits.

Exemple :

```bash
git config --global user.email "yassine@email.com"
```

---

# 2. Créer ou récupérer un projet Git

## Initialiser un dépôt Git

```bash
git init
```

Crée un nouveau dépôt Git dans le dossier courant.

---

## Cloner un projet existant

```bash
git clone URL_DU_PROJET
```

Télécharge un projet depuis un dépôt distant.

Exemple :

```bash
git clone https://github.com/utilisateur/projet.git
```

---

# 3. Vérifier l'état du projet

## Voir les fichiers modifiés

```bash
git status
```

Affiche :

* les fichiers modifiés
* les fichiers non suivis
* les fichiers prêts à être commités

---

# 4. Ajouter des fichiers

## Ajouter un fichier précis

```bash
git add nom_du_fichier
```

Ajoute un fichier dans la zone de préparation (*staging area*).

Exemple :

```bash
git add src/Entity/Client.php
```

---

## Ajouter tous les fichiers modifiés

```bash
git add .
```

Ajoute tous les changements du projet.

---

# 5. Créer un commit

## Créer un commit

```bash
git commit -m "Message du commit"
```

Enregistre les modifications avec un message.

Exemple :

```bash
git commit -m "Création de l'entité Client"
```

Un bon message doit être clair :

✅ Bon :

```
Ajout du formulaire client
```

❌ Mauvais :

```
modif
```

---

# 6. Consulter l'historique

## Voir les commits

```bash
git log
```

Affiche l'historique complet.

---

## Version courte de l'historique

```bash
git log --oneline
```

Affiche une version simplifiée.

Exemple :

```
a45bc12 Ajout CRUD Client
b12cd34 Création projet Symfony
```

---

# 7. Branches Git

## Voir les branches

```bash
git branch
```

Affiche les branches locales.

---

## Créer une branche

```bash
git branch nom_branche
```

Exemple :

```bash
git branch feature/client
```

---

## Créer et changer de branche

```bash
git checkout -b nom_branche
```

Exemple :

```bash
git checkout -b feature/login
```

---

## Changer de branche

```bash
git checkout nom_branche
```

Exemple :

```bash
git checkout main
```

---

## Nouvelle commande recommandée

```bash
git switch nom_branche
```

Permet de changer de branche plus clairement.

---

# 8. Fusionner des branches

## Fusionner une branche

```bash
git merge nom_branche
```

Exemple :

```bash
git checkout main
git merge feature/client
```

Ajoute les modifications de `feature/client` dans `main`.

---

# 9. Travailler avec GitHub

## Ajouter un dépôt distant

```bash
git remote add origin URL
```

Exemple :

```bash
git remote add origin https://github.com/user/projet.git
```

---

## Vérifier le dépôt distant

```bash
git remote -v
```

Affiche les connexions avec les dépôts distants.

---

## Envoyer les commits

```bash
git push origin main
```

Envoie les modifications vers GitHub.

---

## Récupérer les modifications

```bash
git pull
```

Télécharge et fusionne les modifications distantes.

---

# 10. Annuler des modifications

## Annuler les modifications d'un fichier

```bash
git checkout -- fichier
```

Retourne au dernier état enregistré.

---

## Retirer un fichier du staging

```bash
git restore --staged fichier
```

Retire le fichier de `git add` sans supprimer les modifications.

---

## Modifier le dernier commit

```bash
git commit --amend
```

Permet de corriger le dernier commit.

---

# 11. Ignorer des fichiers

Créer un fichier :

```bash
touch .gitignore
```

Exemple de contenu :

```gitignore
/vendor/
/var/
/.env.local
/node_modules/
```

Ces fichiers ne seront pas envoyés dans Git.

---

# 12. Commandes utiles

## Voir les différences

```bash
git diff
```

Affiche les modifications non enregistrées.

---

## Voir les fichiers suivis

```bash
git ls-files
```

Liste les fichiers gérés par Git.

---

## Supprimer un fichier de Git

```bash
git rm fichier
```

Supprime un fichier et l'ajoute à l'index Git.

---

# Workflow Git classique

Pour travailler sur une fonctionnalité :

```bash
# 1. Vérifier l'état
git status

# 2. Créer une branche
git switch -c feature/ma-fonctionnalite

# 3. Modifier les fichiers

# 4. Ajouter les changements
git add .

# 5. Créer un commit
git commit -m "Ajout de ma fonctionnalité"

# 6. Envoyer sur GitHub
git push origin feature/ma-fonctionnalite
```

---

