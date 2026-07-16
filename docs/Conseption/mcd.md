# Modèle Conceptuel de Données (MCD) - Projet AZA

## 1. Introduction

Ce document présente le MCD du projet AZA, montrant les entités principales et leurs relations.

---

## 2. Entités et Attributs

### 2.1 Entité : USERS
**Description :** Table principale pour l'authentification et les rôles

| Attribut | Type | Contrainte | Description |
|----------|------|-----------|-------------|
| id | INT | PK | Identifiant unique |
| email | VARCHAR(255) | UNIQUE, NOT NULL | Adresse email |
| password | VARCHAR(255) | NOT NULL | Mot de passe hashé |
| roles | JSON | NOT NULL | Rôles (CLIENT, EMPLOYE, LIVREUR, ADMIN) |
| is_active | BOOLEAN | DEFAULT TRUE | Compte actif ou bloqué |
| created_at | DATETIME | NOT NULL | Date de création |

---

### 2.2 Entité : CLIENT_PROFILE
**Description :** Profil spécifique des utilisateurs clients

| Attribut | Type | Contrainte | Description |
|----------|------|-----------|-------------|
| id | INT | PK | Identifiant unique |
| user_id | INT | FK → USERS | Référence utilisateur |
| firstname | VARCHAR(100) | NOT NULL | Prénom |
| lastname | VARCHAR(100) | NOT NULL | Nom |
| phone | VARCHAR(20) | NOT NULL | Numéro téléphone |

---

### 2.3 Entité : EMPLOYEE_PROFILE
**Description :** Profil des employés

| Attribut | Type | Contrainte | Description |
|----------|------|-----------|-------------|
| id | INT | PK | Identifiant unique |
| user_id | INT | FK → USERS | Référence utilisateur |
| firstname | VARCHAR(100) | NOT NULL | Prénom |
| lastname | VARCHAR(100) | NOT NULL | Nom |
| phone | VARCHAR(20) | NOT NULL | Numéro téléphone |
| hire_date | DATE | NOT NULL | Date d'embauche |
| position | VARCHAR(100) | NOT NULL | Poste |

---

### 2.4 Entité : DELIVERY_PROFILE
**Description :** Profil des livreurs

| Attribut | Type | Contrainte | Description |
|----------|------|-----------|-------------|
| id | INT | PK | Identifiant unique |
| user_id | INT | FK → USERS | Référence utilisateur |
| firstname | VARCHAR(100) | NOT NULL | Prénom |
| lastname | VARCHAR(100) | NOT NULL | Nom |
| phone | VARCHAR(20) | NOT NULL | Numéro téléphone |
| vehicle_type | VARCHAR(50) | NOT NULL | Type véhicule (vélo, voiture, scooter) |
| is_available | BOOLEAN | DEFAULT TRUE | Disponibilité |

---

### 2.5 Entité : ADDRESSES
**Description :** Adresses des clients

| Attribut | Type | Contrainte | Description |
|----------|------|-----------|-------------|
| id | INT | PK | Identifiant unique |
| user_id | INT | FK → USERS | Utilisateur associé |
| street | VARCHAR(255) | NOT NULL | Rue |
| city | VARCHAR(100) | NOT NULL | Ville |
| postal_code | VARCHAR(10) | NOT NULL | Code postal |
| country | VARCHAR(100) | NOT NULL | Pays |

---

### 2.6 Entité : CATEGORIES
**Description :** Catégories de produits

| Attribut | Type | Contrainte | Description |
|----------|------|-----------|-------------|
| id | INT | PK | Identifiant unique |
| name | VARCHAR(100) | NOT NULL, UNIQUE | Nom catégorie |

---

### 2.7 Entité : PRODUCTS
**Description :** Produits du restaurant

| Attribut | Type | Contrainte | Description |
|----------|------|-----------|-------------|
| id | INT | PK | Identifiant unique |
| category_id | INT | FK → CATEGORIES | Catégorie associée |
| name | VARCHAR(255) | NOT NULL | Nom produit |
| description | TEXT | NULL | Description |
| price | DECIMAL(10,2) | NOT NULL | Prix TTC |
| image | VARCHAR(255) | NULL | Image produit |
| is_available | BOOLEAN | DEFAULT TRUE | Disponibilité |
| created_at | DATETIME | NOT NULL | Date création |

---

### 2.8 Entité : INGREDIENTS
**Description :** Ingrédients et suppléments

| Attribut | Type | Contrainte | Description |
|----------|------|-----------|-------------|
| id | INT | PK | Identifiant unique |
| product_id | INT | FK → PRODUCTS | Produit associé |
| name | VARCHAR(100) | NOT NULL | Nom ingrédient |
| is_extra | BOOLEAN | DEFAULT FALSE | Supplément (oui/non) |
| extra_price | DECIMAL(10,2) | DEFAULT 0 | Prix supplément |

---

### 2.9 Entité : ORDERS
**Description :** Commandes clients

| Attribut | Type | Contrainte | Description |
|----------|------|-----------|-------------|
| id | INT | PK | Identifiant unique |
| user_id | INT | FK → USERS | Client |
| type | ENUM | NOT NULL | 'delivery' ou 'pickup' |
| status | ENUM | NOT NULL | 'pending', 'preparing', 'ready', 'delivered' |
| total_price | DECIMAL(10,2) | NOT NULL | Prix total |
| delivery_price | DECIMAL(10,2) | DEFAULT 0 | Prix livraison |
| created_at | DATETIME | NOT NULL | Date création |

---

### 2.10 Entité : ORDER_ITEMS
**Description :** Produits dans une commande

| Attribut | Type | Contrainte | Description |
|----------|------|-----------|-------------|
| id | INT | PK | Identifiant unique |
| order_id | INT | FK → ORDERS | Commande |
| product_id | INT | FK → PRODUCTS | Produit |
| quantity | INT | NOT NULL | Quantité |
| unit_price | DECIMAL(10,2) | NOT NULL | Prix unitaire |

---

### 2.11 Entité : DELIVERIES
**Description :** Livraisons

| Attribut | Type | Contrainte | Description |
|----------|------|-----------|-------------|
| id | INT | PK | Identifiant unique |
| order_id | INT | FK → ORDERS | Commande |
| address_id | INT | FK → ADDRESSES | Adresse livraison |
| delivery_person_id | INT | FK → DELIVERY_PROFILE | Livreur assigné |
| distance_km | DECIMAL(10,2) | NOT NULL | Distance |
| delivery_price | DECIMAL(10,2) | NOT NULL | Prix livraison |
| status | ENUM | NOT NULL | 'pending', 'assigned', 'in_progress', 'delivered' |

---

### 2.12 Entité : REVIEWS
**Description :** Avis clients

| Attribut | Type | Contrainte | Description |
|----------|------|-----------|-------------|
| id | INT | PK | Identifiant unique |
| user_id | INT | FK → USERS | Client |
| product_id | INT | FK → PRODUCTS | Produit |
| rating | INT | CHECK(1-5) | Note 1 à 5 |
| comment | TEXT | NULL | Commentaire |
| created_at | DATETIME | NOT NULL | Date |

---

### 2.13 Entité : PROMOTIONS
**Description :** Promotions

| Attribut | Type | Contrainte | Description |
|----------|------|-----------|-------------|
| id | INT | PK | Identifiant unique |
| name | VARCHAR(255) | NOT NULL | Nom promotion |
| type | ENUM | NOT NULL | 'product' ou 'category' |
| target_id | INT | NULL | ID produit ou catégorie |
| discount | DECIMAL(5,2) | NOT NULL | Pourcentage réduction |
| start_date | DATETIME | NOT NULL | Date début |
| end_date | DATETIME | NOT NULL | Date fin |

---

### 2.14 Entité : OPENING_HOURS
**Description :** Horaires du restaurant

| Attribut | Type | Contrainte | Description |
|----------|------|-----------|-------------|
| id | INT | PK | Identifiant unique |
| day | ENUM | NOT NULL | Jour semaine (MON-SUN) |
| open_time | TIME | NOT NULL | Heure ouverture |
| close_time | TIME | NOT NULL | Heure fermeture |

---

### 2.15 Entité : NOTIFICATIONS
**Description :** Notifications utilisateurs

| Attribut | Type | Contrainte | Description |
|----------|------|-----------|-------------|
| id | INT | PK | Identifiant unique |
| user_id | INT | FK → USERS | Utilisateur |
| message | TEXT | NOT NULL | Message |
| type | VARCHAR(50) | NOT NULL | Type notification |
| is_read | BOOLEAN | DEFAULT FALSE | Lu ou non |
| created_at | DATETIME | NOT NULL | Date |

---

## 3. Diagramme des Relations

```
                          ┌─────────────────┐
                          │     USERS       │
                          │   (Principal)   │
                          └────────┬────────┘
                                   │
                ┌──────────┬────────┼────────┬──────────┐
                │          │        │        │          │
                ▼          ▼        ▼        ▼          ▼
        ┌──────────────┐ ┌──────────────┐ ┌─────────────────┐
        │CLIENT_PROFILE│ │EMPLOYEE_     │ │DELIVERY_PROFILE │
        └──────────────┘ │PROFILE       │ └─────────────────┘
                         └──────────────┘

        ┌──────────────┐                    ┌────────────────┐
        │  ADDRESSES   │                    │  NOTIFICATIONS │
        │(FK: user_id) │                    │(FK: user_id)   │
        └──────────────┘                    └────────────────┘


┌──────────────┐
│  CATEGORIES  │
└──────┬───────┘
       │
       │ (1:N)
       ▼
┌──────────────┐         ┌────────────────┐
│   PRODUCTS   │         │  INGREDIENTS   │
└──────┬───────┘         └──────┬─────────┘
       │(1:N)                   │ (N:1)
       │                        │
       └──────────┬─────────────┘
                  │


┌──────────────┐
│    ORDERS    │
│(FK: user_id) │
└──────┬───────┘
       │ (1:N)
       ▼
┌──────────────────┐
│   ORDER_ITEMS    │
│(FK: order_id)    │
│(FK: product_id)  │
└──────────────────┘


┌──────────────┐
│  DELIVERIES  │
│(FK: order_id)│
│(FK: address) │
│(FK: delivery_│
│   person_id) │
└──────────────┘


┌──────────────┐
│   REVIEWS    │
│(FK: user_id) │
│(FK: product) │
└──────────────┘


┌────────────────┐
│  PROMOTIONS    │
│(target_id)     │
└────────────────┘


┌──────────────────┐
│ OPENING_HOURS    │
└──────────────────┘
```

---

## 4. Cardinalités et Relations

| Relation | Cardinalité | Description |
|----------|------------|-------------|
| USERS → CLIENT_PROFILE | 1:1 | Un utilisateur possède un profil client |
| USERS → EMPLOYEE_PROFILE | 1:1 | Un utilisateur employé = un profil employé |
| USERS → DELIVERY_PROFILE | 1:1 | Un utilisateur livreur = un profil livreur |
| USERS → ADDRESSES | 1:N | Un utilisateur peut avoir plusieurs adresses |
| USERS → ORDERS | 1:N | Un client peut passer plusieurs commandes |
| USERS → REVIEWS | 1:N | Un client peut laisser plusieurs avis |
| USERS → NOTIFICATIONS | 1:N | Un utilisateur reçoit plusieurs notifications |
| CATEGORIES → PRODUCTS | 1:N | Une catégorie contient plusieurs produits |
| PRODUCTS → INGREDIENTS | 1:N | Un produit peut avoir plusieurs ingrédients |
| PRODUCTS → REVIEWS | 1:N | Un produit reçoit plusieurs avis |
| ORDERS → ORDER_ITEMS | 1:N | Une commande contient plusieurs articles |
| ORDERS → DELIVERIES | 1:1 | Une commande = une livraison (optionnelle) |
| PRODUCTS → ORDER_ITEMS | 1:N | Un produit peut être dans plusieurs commandes |
| DELIVERIES → ADDRESSES | N:1 | Plusieurs livraisons vers une même adresse |
| DELIVERIES → DELIVERY_PROFILE | N:1 | Un livreur peut effectuer plusieurs livraisons |

---

## 5. Règles de Gestion

- Un utilisateur doit avoir exactement un rôle ou plusieurs rôles
- Une commande ne peut pas être annulée après validation
- Le stock se décrémente automatiquement lors de la création d'une commande
- Une promotion s'applique soit à un produit, soit à une catégorie
- Les notifications sont supprimées après 30 jours
- Un avis ne peut être laissé que pour un produit acheté
---
---

## 6. Résumé

Le MCD du projet AZA inclut :
- **15 entités** principales
- **Gestion des utilisateurs** via une table USERS et profils CLIENT_PROFILE, EMPLOYEE_PROFILE et DELIVERY_PROFILE
- **Gestion des commandes** avec suivi des articles
- **Gestion des livraisons** avec adresses et distances
- **Gestion du stock** via les ingrédients
- **Système d'avis** et de notifications
- **Gestion des promotions** et horaires

