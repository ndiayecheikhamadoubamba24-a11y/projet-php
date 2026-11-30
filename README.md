# ⚙️ TechParts — Boutique de pièces informatiques en PHP

Site e-commerce simple réalisé en PHP (sans framework) pour un projet Linux.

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
├── sql/database.sql     # Script MySQL
├── data/                # Base SQLite (créée automatiquement)
└── config.php           # Configuration base de données
```

## Lancement rapide (SQLite, aucune base à installer)

```bash
sudo apt install php php-sqlite3
cd projet-php
php -S localhost:8000
```

Ouvrir http://localhost:8000 — la base `data/boutique.db` et les produits sont créés automatiquement.

## Déploiement avec Apache + MySQL (LAMP sur Debian / Ubuntu)

1. Installer les paquets :
   ```bash
   sudo apt update
   sudo apt install apache2 mariadb-server php libapache2-mod-php php-mysql php-sqlite3
   ```
2. Copier le site dans le dossier web :
   ```bash
   sudo cp -r projet-php /var/www/html/techparts
   sudo chown -R www-data:www-data /var/www/html/techparts
   ```
3. Créer la base et l'utilisateur MySQL :
   ```bash
   sudo mysql < /var/www/html/techparts/sql/database.sql
   ```
4. Dans `config.php`, remplacer `'sqlite'` par `'mysql'` :
   ```php
   define('DB_DRIVER', getenv('DB_DRIVER') ?: 'mysql');
   ```
5. Activer les `.htaccess` (optionnel, protège `includes/`, `sql/`, `data/`) : mettre `AllowOverride All` pour `/var/www/` dans `/etc/apache2/apache2.conf`, puis :
   ```bash
   sudo systemctl restart apache2
   ```
6. Ouvrir http://localhost/techparts

Les tables et les données de démonstration sont insérées au premier chargement de la page.

## Commandes Linux utiles

```bash
sudo systemctl status apache2          # état du serveur web
sudo tail -f /var/log/apache2/error.log # erreurs PHP / Apache
sudo mysql techparts -e "SELECT * FROM commandes;"
```
