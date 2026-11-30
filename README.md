# ⚙️ TechParts — Boutique de pièces informatiques en PHP

Site e-commerce simple réalisé en PHP (sans framework) avec une base **MariaDB**, pour un projet Linux.

## Fonctionnalités

- **Catalogue** de 20 pièces informatiques réparties en 8 catégories (processeurs, cartes graphiques, RAM, stockage, cartes mères, alimentations, boîtiers, périphériques)
- **Recherche** par nom / marque / description, **filtre** par catégorie et **tri** par prix ou nom
- **Fiche produit** avec stock disponible et produits similaires
- **Panier** (stocké en session) : ajout, modification des quantités, suppression, livraison offerte dès 100 €
- **Comptes clients** : inscription, connexion, déconnexion (mots de passe hachés avec `password_hash`)
- **Commandes** : validation avec adresse de livraison, décrément du stock, historique « Mes commandes »
- **Espace administrateur** : statistiques, ajout / modification / suppression de produits, changement du statut des commandes
- **Sécurité** : requêtes préparées PDO (anti-injection SQL), échappement HTML (anti-XSS), jetons CSRF sur tous les formulaires

## Compte administrateur par défaut

| Email                   | Mot de passe |
|-------------------------|--------------|
| `admin@techparts.local` | `admin123`   |

## Structure

```
projet-php/
├── index.php            # Accueil / catalogue
├── produit.php          # Fiche produit
├── panier.php           # Panier
├── commande.php         # Validation de commande
├── mes-commandes.php    # Historique client
├── connexion.php / inscription.php / deconnexion.php
├── admin/               # Back-office (index.php, produit.php)
├── includes/            # db.php, functions.php, header.php, footer.php
├── assets/style.css
├── sql/database.sql     # Script MariaDB (tables + données)
└── config.php           # Connexion à MariaDB
```

## Installation sur Linux (Debian / Ubuntu) avec MariaDB

1. Installer Apache, PHP et MariaDB :
   ```bash
   sudo apt update
   sudo apt install apache2 mariadb-server php libapache2-mod-php php-mysql
   ```
2. Démarrer MariaDB :
   ```bash
   sudo systemctl enable --now mariadb
   ```
3. Copier le site dans le dossier web d'Apache :
   ```bash
   sudo cp -r projet-php /var/www/html/techparts
   sudo chown -R www-data:www-data /var/www/html/techparts
   ```
4. Créer la base, l'utilisateur et les données :
   ```bash
   sudo mariadb < /var/www/html/techparts/sql/database.sql
   ```
5. Redémarrer Apache :
   ```bash
   sudo systemctl restart apache2
   ```
6. Ouvrir http://localhost/techparts

Les identifiants MariaDB utilisés par le site (`techparts` / `techparts`) sont dans `config.php`.
Relancer l'étape 4 remet la base à zéro.

> Pour tester sans Apache : `php -S localhost:8000` dans le dossier du projet, puis http://localhost:8000

> Optionnel : pour que les `.htaccess` bloquent l'accès à `includes/` et `sql/`, mettre `AllowOverride All` pour `/var/www/` dans `/etc/apache2/apache2.conf`.

## Base de données

| Table              | Rôle                                     |
|--------------------|------------------------------------------|
| `categories`       | Catégories de pièces                     |
| `produits`         | Pièces en vente (prix, stock, marque…)   |
| `utilisateurs`     | Clients et administrateurs               |
| `commandes`        | Commandes passées (adresse, total, statut) |
| `commande_lignes`  | Produits contenus dans chaque commande   |

## Commandes Linux utiles

```bash
sudo systemctl status mariadb apache2             # état des services
sudo tail -f /var/log/apache2/error.log           # erreurs PHP / Apache
sudo mariadb techparts -e "SELECT * FROM commandes;"
```
