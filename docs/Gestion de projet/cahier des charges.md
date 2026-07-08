# Projet AZA

## AZA - Système de commande en ligne pour restaurant fast-food

---

## 1. Présentation du Projet

Le projet consiste à concevoir et développer une plateforme de commande en ligne pour un restaurant fast-food nommé **AZA**.

Cette application permet aux clients de commander des repas en ligne, soit en livraison, soit en retrait directement au restaurant.

Le système permet aussi de gérer les commandes, les produits, les stocks, les horaires d’ouverture, ainsi que les utilisateurs (clients, employés, livreurs et administrateur).

---

## 2. Objectifs du Projet

- Permettre aux clients de commander des produits en ligne facilement.
- Offrir une interface de gestion complète pour le restaurant.
- Gérer les commandes en temps réel.
- Améliorer la gestion des livraisons et des retraits.
- Automatiser la gestion du stock des ingrédients.
- Fournir un système de suivi des commandes pour les clients.
- Centraliser la gestion du restaurant dans une seule application.

---

## 3. Fonctionnalités Principales

### 3.1. Fonctionnalités Clients

- Possibilité de créer un compte et de se connecter.
- Possibilité de commander en tant qu’invité.
- Gestion du profil utilisateur (informations personnelles, adresses).
- Navigation dans les produits par catégories.
- Consultation des détails des produits (prix, description, ingrédients).
- Ajout de produits au panier.
- Choix entre livraison ou retrait.
- Choix d’un horaire pour le retrait.
- Paiement en ligne via PayPal.
- Suivi de l’état de la commande en temps réel.
- Réception de notifications (commande validée, en préparation, prête, livrée).
- Système d’avis et de notation après commande.

---

### 3.2. Fonctionnalités Employés

- Gestion des commandes en temps réel.
- Changement du statut des commandes.
- Gestion du stock des ingrédients.
- Définition du temps de préparation des commandes.
- Activation ou désactivation des produits.
- Attribution des livreurs aux commandes.

---

### 3.3. Fonctionnalités Livreurs

- Création et gestion de compte livreur.
- Consultation des commandes attribuées.
- Acceptation des livraisons.
- Mise à jour du statut des livraisons.
- Gestion du statut actif / inactif.

---

### 3.4. Fonctionnalités Administrateurs

- Gestion des utilisateurs (clients, employés, livreurs).
- Gestion des produits et catégories.
- Gestion des menus.
- Gestion des promotions.
- Gestion des horaires d’ouverture et des jours d’ouverture.
- Paramétrage du prix de livraison au kilomètre.
- Définition de la distance maximale de livraison.
- Gestion complète du stock des ingrédients.
- Accès aux statistiques du restaurant (commandes, ventes, produits populaires).

---

## 4. Produits

- Chaque produit appartient à une seule catégorie.
- Les produits peuvent être des burgers, menus, boissons ou desserts.
- Un produit peut être activé ou désactivé sans être supprimé.
- Les produits peuvent contenir des ingrédients.
- Les ingrédients peuvent être gratuits ou payants.

Exemples de produits :
- Burger
- Menu Burger
- Frites
- Boisson

---

## 5. Commandes

- Une commande peut contenir plusieurs produits.
- Une commande contient des quantités et un total.
- Une commande possède un statut (en attente, en préparation, prête, livrée).
- Une commande peut être en livraison ou en retrait.
- Une commande ne peut pas être annulée après validation.

---

## 6. Livraison

- Livraison uniquement dans une zone définie.
- Adresse saisie par le client.
- Calcul de la distance via Google Maps.
- Prix calculé au kilomètre.
- Distance maximale définie par l’administrateur.

---

## 7. Retrait

- Le client choisit un horaire de retrait.
- La commande est préparée selon les horaires d’ouverture du restaurant.

---

## 8. Paiement

- Paiement en ligne via PayPal.
- Tous les prix sont affichés TTC.

---

## 9. Stock

- Gestion des ingrédients du restaurant.
- Chaque ingrédient possède une quantité et une unité.
- Alerte en cas de stock faible.
- Mise à jour automatique du stock lors des commandes.

---

## 10. Notifications

Les clients reçoivent des notifications pour :
- Commande validée
- Commande en préparation
- Commande prête
- Commande en livraison
- Commande livrée

---

## 11. Avis et Notes

- Les clients peuvent laisser une note (1 à 5 étoiles).
- Les clients peuvent laisser un commentaire.
- Les avis sont possibles uniquement après une commande.

---

## 12. Contraintes Techniques

- Backend : Symfony
- Frontend : Twig + Tailwind CSS
- Administration : EasyAdmin
- Base de données : PostgreSQL
- Conteneurisation : Docker
- API externe : Google Maps API
- Paiement : PayPal API
- Architecture : MVC avec Symfony

---

## 13. Langue

- L’application est uniquement disponible en français.

---

## 14. Résumé

La plateforme AZA permet de gérer un restaurant fast-food en ligne avec un système complet de commande, livraison et retrait.

Elle offre une gestion complète des produits, des commandes, du stock et des utilisateurs, tout en permettant un suivi en temps réel des commandes pour les clients.