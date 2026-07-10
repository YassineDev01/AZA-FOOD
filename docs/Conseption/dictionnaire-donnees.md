# Dictionnaire de données - Projet AZA

## 1. Introduction

Ce document décrit les données utilisées dans l’application AZA.

La base de données est structurée autour d’un utilisateur principal (`users`) avec des profils spécifiques selon le rôle (client, employé, livreur).

---

## 2. Table : users

Table principale pour l’authentification et les rôles.

- id : Identifiant unique
- email : Adresse email (unique)
- password : Mot de passe hashé
- roles : Rôles utilisateur (CLIENT, EMPLOYE, LIVREUR, ADMIN)
- is_active : compte actif ou bloqué
- created_at : Date de création

---

## 3. Table : client_profile

Informations spécifiques aux clients.

- id : Identifiant
- user_id : Référence utilisateur
- firstname : Prénom
- lastname : Nom
- phone : Numéro de téléphone

---

## 4. Table : employee_profile

Informations spécifiques aux employés.

- id : Identifiant
- user_id : Référence utilisateur
- firstname : Prénom
- lastname : Nom
- phone : Numéro de téléphone
- hire_date : Date d’embauche
- position : Poste dans le restaurant

---

## 5. Table : delivery_profile

Informations spécifiques aux livreurs.

- id : Identifiant
- user_id : Référence utilisateur
- firstname : Prénom
- lastname : Nom
- phone : Numéro de téléphone
- vehicle_type : Type de véhicule (vélo, voiture, scooter)
- is_available : Disponibilité (oui/non)

---

## 6. Table : addresses

Adresses des clients.

- id : Identifiant
- user_id : Utilisateur associé
- street : Rue
- city : Ville
- postal_code : Code postal
- country : Pays

---

## 7. Table : categories

Catégories de produits.

- id : Identifiant
- name : Nom de la catégorie

---

## 8. Table : products

Produits du restaurant.

- id : Identifiant
- category_id : Catégorie associée
- name : Nom du produit
- description : Description
- price : Prix TTC
- image : Image du produit
- is_available : Disponibilité
- created_at : Date de création

---

## 9. Table : ingredients

Ingrédients et suppléments.

- id : Identifiant
- product_id : Produit associé
- name : Nom de l’ingrédient
- is_extra : Supplément (oui/non)
- extra_price : Prix du supplément (0 si gratuit)

---

## 10. Table : orders

Commandes clients.

- id : Identifiant
- user_id : Client
- type : Livraison ou retrait
- status : Statut de la commande
- total_price : Prix total
- delivery_price : Prix livraison
- created_at : Date de création

---

## 11. Table : order_items

Produits dans une commande.

- id : Identifiant
- order_id : Commande
- product_id : Produit
- quantity : Quantité
- unit_price : Prix unitaire

---

## 12. Table : deliveries

Livraisons.

- id : Identifiant
- order_id : Commande
- address : Adresse livraison
- distance_km : Distance
- delivery_price : Prix livraison
- status : Statut livraison

---

## 13. Table : reviews

Avis clients.

- id : Identifiant
- user_id : Client
- product_id : Produit
- rating : Note (1 à 5)
- comment : Commentaire
- created_at : Date

---

## 14. Table : promotions

Promotions.

- id : Identifiant
- name : Nom promotion
- type : Produit ou catégorie
- discount : Pourcentage de réduction
- start_date : Date début
- end_date : Date fin

---

## 15. Table : opening_hours

Horaires du restaurant.

- id : Identifiant
- day : Jour de la semaine
- open_time : Heure ouverture
- close_time : Heure fermeture

---

## 16. Table : notifications

Notifications utilisateurs.

- id : Identifiant
- user_id : Utilisateur concerné
- message : Message
- type : Type notification
- is_read : Lu ou non
- created_at : Date

---

## 17. Conclusion

Ce dictionnaire de données décrit la structure complète de l’application AZA.

Il permet de comprendre les relations entre les utilisateurs, les commandes et la gestion du restaurant.