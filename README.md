# Gestion de Maintenance Informatique - Symfony

Ce projet est une application de gestion de maintenance informatique développée avec Symfony 7.4.

## 🚀 Fonctionnalités
- **Tableau de bord dynamique** avec statistiques et tendances.
- **Gestion des demandes de maintenance** (tickets) avec priorité et statut.
- **Inventaire du parc informatique** (Ordinateurs).
- **Gestion des intervenants** (Techniciens) et des clients.
- **Audit Log** : Historique complet des interventions.
- **Interface Moderne** : Design en mode sombre avec effets Glassmorphism.

## 🛠️ Installation

1. **Cloner le dépôt**
   ```bash
   git clone <votre-url-github>
   cd computer-maintenance
   ```

2. **Installer les dépendances**
   ```bash
   composer install
   ```

3. **Configurer l'environnement**
   - Renommez `.env` ou créez un `.env.local`.
   - Modifiez `DATABASE_URL` pour pointer vers votre base de données.

4. **Créer la base de données et les tables**
   ```bash
   php bin/console doctrine:database:create
   php bin/console doctrine:migrations:migrate
   ```

5. **Lancer le serveur**
   ```bash
   symfony serve
   ```

## 📄 Rapport de Projet
Le rapport détaillé est disponible dans le fichier [RAPPORT.md](./RAPPORT.md).

---
*Développé dans le cadre d'un projet de maintenance informatique.*
