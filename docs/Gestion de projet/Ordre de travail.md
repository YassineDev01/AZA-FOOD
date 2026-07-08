# Ordre de travail - Projet AZA

## 1. Introduction

Ce document définit l’ordre logique dans lequel le projet AZA doit être réalisé.

L’objectif est de suivre une progression structurée pour éviter les erreurs et garantir un développement propre et organisé.

---

## 2. Étape 1 : Analyse et conception

- Analyse des besoins du projet
- Rédaction du cahier des charges
- Création des user stories
- Réalisation du diagramme de contexte
- Réalisation du diagramme de cas d’utilisation
- Conception du diagramme de classes
- Modélisation de la base de données (MCD / MLD / schéma relationnel)

---

## 3. Étape 2 : UX / UI (Figma)

- Création des wireframes (version simple)
- Conception des maquettes UI
- Définition de la charte graphique
- Création des pages principales :
  - Accueil
  - Produits
  - Détail produit
  - Panier
  - Commande (livraison / retrait)
  - Suivi de commande
  - Profil utilisateur
  - Administration
- Réalisation d’un prototype cliquable

---

## 4. Étape 3 : Mise en place du projet

- Création du projet Symfony
- Configuration Docker
- Configuration PostgreSQL
- Initialisation GitHub
- Installation des dépendances (EasyAdmin, Security, etc.)

---

## 5. Étape 4 : Authentification et utilisateurs

- Création de l’entité User
- Mise en place des rôles :
  - Client
  - Employé
  - Livreur
  - Administrateur
- Inscription et connexion
- Gestion des mots de passe
- Sécurisation des routes

---

## 6. Étape 5 : Produits et catégories

- Création des catégories
- Création des produits
- Ajout des ingrédients
- Gestion des suppléments
- Activation / désactivation des produits

---

## 7. Étape 6 : Commandes

- Création du panier
- Ajout des produits dans le panier
- Création des commandes (orders)
- Création des lignes de commande (order_items)
- Gestion des statuts de commande
- Historique des commandes

---

## 8. Étape 7 : Livraison et retrait

- Gestion des adresses clients
- Intégration Google Maps API
- Calcul des distances
- Calcul des frais de livraison
- Gestion des horaires de retrait
- Gestion des horaires d’ouverture

---

## 9. Étape 8 : Paiement

- Intégration PayPal
- Validation des paiements
- Mise à jour des statuts de commande

---

## 10. Étape 9 : Stock et notifications

- Gestion des ingrédients
- Mise à jour automatique du stock
- Alertes de stock faible
- Notifications en temps réel et par email

---

## 11. Étape 10 : Administration

- Interface EasyAdmin
- Gestion des utilisateurs
- Gestion des produits
- Gestion des commandes
- Gestion des horaires
- Gestion des promotions
- Consultation des statistiques

---

## 12. Étape 11 : Tests

- Tests fonctionnels
- Tests de sécurité
- Correction des bugs
- Optimisation du code

---

## 13. Étape 12 : Déploiement

- Mise en production
- Configuration serveur
- Déploiement Docker
- Vérification finale

---

## 14. Conclusion

Cet ordre de travail permet de réaliser le projet AZA de manière structurée, étape par étape, du besoin utilisateur jusqu’à la mise en production.