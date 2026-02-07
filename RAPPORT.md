# Rapport de Projet Approfondi : Système de Gestion de Maintenance Informatique

## 1. Introduction & Vision
Ce projet est le résultat d'un travail collaboratif réalisé par :
*   **Saad Abbad Andaloussi**
*   **Salma Laati**
*   **Anas Bougela**

Il vise à moderniser la gestion opérationnelle d'une entreprise de maintenance informatique. L'objectif est de centraliser les flux de travail, d'améliorer la traçabilité des interventions et d'offrir une interface utilisateur intuitive et performante.

## 2. Architecture et Stack Technologique (Détails)
L'application exploite pleinement les capacités de la version 7.4 de Symfony :
*   **Kernel Symfony** : Utilisation des attributs PHP 8 pour le routage et l'injection de dépendances.
*   **Système de Formulaires** : Types de formulaires personnalisés (`MaintenanceRequestType`) avec validation stricte des données.
*   **Doctrine ORM** : Gestion optimisée des relations (OneToMany pour l'historique, ManyToOne pour les clients et techniciens).
*   **Security Bundle** : Authentification personnalisée et protection contre les failles CSRF sur toutes les actions sensibles.

## 3. Analyse des Fonctionnalités du Cœur de Métier

### 3.1. Gestion Prédictive et Statistique
Le `DashboardController` ne se contente pas d'afficher des données statiques. Il génère dynamiquement des analyses :
*   **Analyse de Tendance** : Un algorithme calcule la charge de travail mensuelle sur les 6 derniers mois, permettant d'anticiper les pics d'activité.
*   **Filtrage Dynamique** : Les dépôts (`Repositories`) incluent des requêtes DQL (Doctrine Query Language) optimisées pour extraire uniquement les techniciens disponibles ou les demandes prioritaires.

### 3.2. Traçabilité des Interventions (Audit Log)
Chaque modification majeure d'une demande de maintenance déclenche la création d'une entrée dans `MaintenanceHistory`. Ce mécanisme, implémenté directement dans le contrôleur, garantit :
*   Une transparence totale pour le client et le gestionnaire.
*   Un suivi précis des temps de changement de statut (de "En attente" à "Terminé").

### 3.3. Gestion du Parc Informatique
L'entité `Computer` est le pivot de la maintenance. Chaque demande est rattachée à une machine spécifique (`Entity mapping`), permettant de conserver un historique complet par matériel.

## 4. Design System & Ergonomie
L'interface a été conçue pour offrir une expérience esthétique premium :
*   **Glassmorphism** : Effets de flou (`backdrop-filter`) et design épuré.
*   **Mode Sombre** : Optimisé pour le confort visuel.

## 5. Perspectives de Développement
*   Génération de rapports PDF.
*   Notifications e-mail automatiques.
*   Espace client simplifié.

---
*Rapport inclus dans le dépôt GitHub.*
