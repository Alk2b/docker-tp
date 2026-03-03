# TP Docker Multi-Conteneurs – AK

## Arborescence du projet

```
docker-tp/
├── Dockerfile              # Image personnalisée PHP 8.2 / Apache + WordPress
├── docker-compose.yml      # Orchestration des conteneurs
├── wp-config.php           # Configuration de connexion WordPress → MySQL
├── frontend/
│   └── index.php           # Vue HTML/CSS du site vitrine
└── backend/
    ├── db.php              # Logique de connexion PDO à MySQL
    └── requirements.txt    # Extensions PHP requises (pdo, pdo_mysql)
```

---

## Branches

| Branche          | Contenu                                  |
|------------------|------------------------------------------|
| `main`           | Site vitrine PHP/Apache + MySQL          |
| `tp6-wordpress`  | Déploiement WordPress custom + MySQL 8.0 |

---

## TP5 – Site vitrine PHP/Apache (branche `main`)

### Objectif
Site vitrine PHP servi par Apache, connecté à MySQL via PDO, orchestré avec Docker Compose.

### Conteneurs

| Conteneur       | Image          | Port          | Rôle                   |
|-----------------|----------------|---------------|------------------------|
| `AK-site-web`   | php:8.2-apache | `8080 → 80`   | Serveur web PHP/Apache |
| `AK-mysql-db`   | mysql:8.0      | `3307 → 3306` | Base de données MySQL  |

### Architecture frontend / backend

- `frontend/index.php` : affichage HTML/CSS, inclut le backend via `include_once`
- `backend/db.php` : connexion PDO à MySQL, expose `$db_connected`, `$db_version`, `$db_error`
- `backend/requirements.txt` : liste les extensions PHP nécessaires (`pdo`, `pdo_mysql`)

### Lancer le projet

```bash
git checkout main
docker-compose up -d --build
# → http://localhost:8080
```

### Connexion MySQL Workbench

| Paramètre    | Valeur       |
|--------------|--------------|
| Host         | `127.0.0.1`  |
| Port         | `3307`       |
| Utilisateur  | `root`       |
| Mot de passe | `root`       |
| Base         | `ak_vitrine` |

---

## TP6 – Déploiement WordPress (branche `tp6-wordpress`)

### Objectif
Déployer WordPress sur un conteneur construit manuellement via un `Dockerfile` custom, connecté à MySQL 8.0.

### Pourquoi un Dockerfile custom et pas `image: wordpress:6.7` ?

Utiliser l'image officielle WordPress directement dans `docker-compose.yml` revient à utiliser une boîte noire : tout est préconfiguré par quelqu'un d'autre et on ne maîtrise rien.

Avec un `Dockerfile` custom, **on construit nous-même le conteneur** :
- On choisit la base (`php:8.2-apache`)
- On installe les extensions nécessaires
- On télécharge WordPress
- On embarque notre propre `wp-config.php` avec nos identifiants BDD

### Conteneurs

| Conteneur  | Build / Image  | Port          | Rôle                   |
|------------|----------------|---------------|------------------------|
| `wp-site`  | Dockerfile     | `8080 → 80`   | WordPress sur Apache   |
| `wp-mysql` | mysql:8.0      | `3307 → 3306` | Base de données MySQL  |

### Dockerfile – étapes

```
FROM php:8.2-apache                  ← base PHP + Apache
RUN install pdo pdo_mysql mysqli     ← extensions MySQL
RUN a2enmod rewrite                  ← permaliens WordPress
RUN curl wordpress-6.7.tar.gz        ← téléchargement de WordPress
COPY wp-config.php                   ← notre config de connexion BDD
RUN chown www-data                   ← permissions Apache
```

### wp-config.php – rôle

Fichier de configuration de WordPress. Il contient les 4 informations essentielles pour que WordPress se connecte à MySQL :

```php
define( 'DB_NAME',     'wordpress' );
define( 'DB_USER',     'wp_user' );
define( 'DB_PASSWORD', 'wp_password' );
define( 'DB_HOST',     'wp-mysql:3306' ); // nom du conteneur MySQL
```

Le `DB_HOST` utilise le **nom du conteneur** Docker (`wp-mysql`) et non `localhost` — les conteneurs communiquent via le réseau interne Docker.

### Lancer le projet

```bash
git checkout tp6-wordpress
docker-compose up -d --build
# → http://localhost:8080
```

### Tester la connexion BDD

1. Ouvrir **http://localhost:8080** → l'assistant WordPress apparaît
2. Finaliser l'installation → si le tableau de bord s'affiche, WordPress est bien connecté à MySQL
3. Vérifier dans **MySQL Workbench** sur `127.0.0.1:3307` avec `wp_user` / `wp_password` → les tables `wp_*` sont créées

### Connexion MySQL Workbench

| Paramètre    | Valeur        |
|--------------|---------------|
| Host         | `127.0.0.1`   |
| Port         | `3307`        |
| Utilisateur  | `wp_user`     |
| Mot de passe | `wp_password` |
| Base         | `wordpress`   |

---

## Commandes utiles

```bash
docker-compose ps                    # Lister les conteneurs actifs
docker-compose logs -f               # Suivre les logs en temps réel
docker-compose down                  # Arrêter (données conservées)
docker-compose down -v               # Arrêter + supprimer les volumes
docker-compose up -d --build         # Rebuild et relancer
```

---

> **TP réalisé le 03/03/2026 – Initiales AK**
