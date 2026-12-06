# CineTech — Catalogue de Jeux Vidéo (Symfony 8)

Application web de gestion et de consultation d'un catalogue de jeux vidéo développée avec **Symfony 8**, intégrant une gestion fine des rôles (`ROLE_USER` / `ROLE_ADMIN`), un système d'avis utilisateurs, un suivi personnel de progression (**Backlog v1.1.0**) ainsi qu'une suite de tests automatisés **PHPUnit**.

---

## Stack technique

* **Langage & Framework :** PHP 8.4+ / Symfony 8
* **Base de données & ORM :** MySQL / MariaDB — Doctrine ORM & Doctrine Fixtures
* **Frontend :** Twig & Tailwind CSS (requêtes asynchrones natives `fetch()`)
* **Qualité & Tests :** PHPUnit 13 (`TestCase` & `WebTestCase`), Symfony Web Profiler

---

## Fonctionnalités principales

### 1. Catalogue & Administration (`Game` / `Category`)
* **Consultation publique :** liste complète des jeux (`/catalogue`), fiche détaillée (`/catalogue/{id}`) et endpoint JSON (`/api/catalogue`).
* **Espace Administrateur (`ROLE_ADMIN`) :** création (`/catalogue/nouveau`), modification, suppression de jeux et gestion complète des catégories (`/category`) protégées côté serveur via `#[IsGranted('ROLE_ADMIN')]`, jetons CSRF et masquage conditionnel dans Twig.

### 2. Avis Utilisateurs (`Review`)
* Affichage des critiques sur chaque fiche jeu.
* Publication d'une note (1 à 5) et d'un commentaire réservée aux membres connectés (`ROLE_USER`), avec validation serveur (`#[Assert]`) et rattachement automatique de l'auteur, du jeu et de la date.

### 3. Backlog Personnel — Lot v1.1.0 (`Backlog`)
* Ajout et suivi d'un jeu depuis sa fiche (`À jouer` ou `Terminé`) avec objectif personnel facultatif.
* Espace dédié **Mon Backlog** (`/mon-backlog`) permettant de basculer l'état d'avancement sans rechargement de page via **`fetch()` + `JsonResponse`**.
* Sécurisation complète : `#[IsGranted('ROLE_USER')]`, validation CSRF et **contrôle propriétaire anti-IDOR** (HTTP 403 si tentative d'accès aux données d'un autre utilisateur).

### 4. Module Legacy & Maintenance Applicative (TMA)
* Rapport statistique (`/legacy/rapport`) propulsé par `LegacyBoxOfficeService` (formatage de badges, calcul de moyennes avec notes partielles et tarification avec remises cumulables).

---

## Installation en local

### 1. Cloner le dépôt et installer les dépendances
```bash
git clone [https://github.com/sachacompans-sys/projet-symfony.git](https://github.com/sachacompans-sys/projet-symfony.git)
cd projet-symfony
composer install
