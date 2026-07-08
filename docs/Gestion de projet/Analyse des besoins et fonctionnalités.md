# Analyse des besoins et fonctionnalités - Projet AZA

## 1. Introduction

Le projet AZA est une application web de commande en ligne pour un restaurant fast-food.

L’objectif est de permettre aux clients de commander des repas en ligne et de choisir entre la livraison ou le retrait au restaurant.

Le système doit également permettre la gestion complète du restaurant (produits, commandes, stock, utilisateurs, horaires).

---

## 2. Besoins fonctionnels

Le système doit répondre aux besoins suivants :

- Permettre aux clients de consulter les produits du restaurant.
- Permettre aux clients de créer un compte ou commander en tant qu’invité.
- Permettre aux clients de passer des commandes en ligne.
- Permettre aux clients de choisir entre livraison et retrait.
- Permettre le paiement en ligne via PayPal.
- Permettre le suivi des commandes en temps réel.
- Permettre aux clients de recevoir des notifications.
- Permettre aux clients de laisser des avis et des notes.

---

## 3. Gestion des commandes

Le système doit permettre :

- La création d’une commande contenant plusieurs produits.
- La gestion des statuts de commande (en attente, en préparation, prête, livrée).
- L’interdiction d’annuler une commande après validation.
- L’attribution d’un livreur pour les commandes en livraison.
- Le choix d’un horaire pour les commandes en retrait.

---

## 4. Gestion des produits

Le système doit permettre :

- La création et modification des produits.
- L’organisation des produits par catégories.
- L’activation ou désactivation des produits.
- L’ajout d’ingrédients aux produits.
- La gestion des ingrédients avec suivi de stock.
- La gestion des ingrédients gratuits ou payants.

---

## 5. Gestion du stock

Le système doit permettre :

- Le suivi des quantités d’ingrédients.
- L’alerte en cas de stock faible.
- La mise à jour automatique du stock lors des commandes.

---

## 6. Livraison

Le système doit permettre :

- La saisie d’une adresse de livraison par le client.
- Le calcul de la distance via Google Maps.
- Le calcul automatique du prix de livraison au kilomètre.
- La limitation des livraisons selon une distance maximale définie par l’administrateur.

---

## 7. Retrait

Le système doit permettre :

- Le choix d’un horaire de retrait par le client.
- La gestion des horaires d’ouverture du restaurant.
- La préparation des commandes selon les créneaux disponibles.

---

## 8. Gestion des utilisateurs

Le système doit gérer plusieurs types d’utilisateurs :

- Clients
- Employés
- Livreurs
- Administrateur

Chaque utilisateur dispose d’un rôle et de droits spécifiques.

---

## 9. Notifications

Le système doit envoyer des notifications :

- Lors de la validation d’une commande.
- Lors de la préparation d’une commande.
- Lorsque la commande est prête.
- Lors de l’expédition ou livraison.
- Lors de la livraison terminée.

---

## 10. Administration

L’administrateur doit pouvoir :

- Gérer les utilisateurs.
- Gérer les produits et catégories.
- Gérer les horaires d’ouverture et de fermeture.
- Gérer les promotions.
- Définir le prix de livraison au kilomètre.
- Définir la distance maximale de livraison.
- Consulter les statistiques du restaurant.

---

## 11. Contraintes techniques

Le projet doit respecter les contraintes suivantes :

- Développement avec Symfony.
- Utilisation de Twig pour les vues.
- Utilisation de Tailwind CSS pour le design.
- Utilisation de EasyAdmin pour l’administration.
- Base de données PostgreSQL.
- Conteneurisation avec Docker.
- Utilisation de Google Maps API pour la livraison.
- Paiement en ligne via PayPal.

---

## 12. Résumé

L’application AZA doit permettre une gestion complète d’un restaurant fast-food en ligne.

Elle doit être simple pour les clients et complète pour les administrateurs afin de gérer toutes les opérations du restaurant.