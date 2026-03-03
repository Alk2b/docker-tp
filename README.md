# TP Docker Multi-Conteneurs – AK

## Objectif

Mise en place d'un site vitrine **PHP/Apache** relié à une base de données **MySQL**, orchestré avec **Docker Compose**.

---

## Arborescence du projet

```
docker-tp/
├── Dockerfile              # Image personnalisée PHP 8.2 / Apache
├── docker-compose.yml      # Orchestration des conteneurs
├── README.md               # Ce fichier
└── src/
    └── index.php           # Site vitrine + test de connexion BDD
```

---

## Conteneurs

| Conteneur       | Image            | Port exposé   | Rôle                          |
|-----------------|------------------|---------------|-------------------------------|
| **AK-site-web** | php:8.2-apache   | `8080 → 80`  | Serveur web PHP/Apache        |
| **AK-mysql-db** | mysql:8.0        | `3307 → 3306`| Base de données MySQL         |

---

## Détails techniques

### Dockerfile (`php:8.2-apache`)
- Installation des extensions **pdo** et **pdo_mysql** (communication PHP ↔ MySQL).
- Activation du module Apache **rewrite**.
- Copie du dossier `src/` dans `/var/www/html/`.

### docker-compose.yml
- **Réseau** : `ak-network` (bridge) pour la communication inter-conteneurs.
- **Volume persistant** : `ak-mysql-data` monté sur `/var/lib/mysql` pour conserver les données MySQL.
- **Variables d'environnement MySQL** :
  - `MYSQL_ROOT_PASSWORD` : `root`
  - `MYSQL_DATABASE` : `ak_vitrine` (créée automatiquement au premier démarrage)
- Le conteneur web dépend du conteneur DB (`depends_on`).
- Le dossier `./src` est monté en volume dans le conteneur web pour le développement live.

### index.php
- Design moderne avec CSS intégré (glassmorphism, gradient).
- Message de bienvenue décrivant l'architecture.
- Script PHP testant la connexion à MySQL via **PDO** :
  - **Succès** → badge vert + version MySQL affichée.
  - **Échec** → badge rouge + message d'erreur.

---

## Comment lancer le projet

```bash
# 1. Se placer dans le dossier du projet
cd ~/Desktop/docker-tp

# 2. Construire les images et démarrer les conteneurs
docker-compose up -d --build

# 3. Ouvrir le site dans un navigateur
#    → http://localhost:8080
```

---

## Connexion MySQL Workbench

| Paramètre  | Valeur        |
|-------------|---------------|
| Host        | `127.0.0.1`   |
| Port        | `3307`        |
| Utilisateur | `root`        |
| Mot de passe| `root`        |
| Base        | `ak_vitrine`  |

---

## Commandes utiles

```bash
docker-compose ps              # Lister les conteneurs actifs
docker-compose logs -f         # Suivre les logs en temps réel
docker-compose down            # Arrêter les conteneurs (données conservées)
docker-compose down -v         # Arrêter + supprimer le volume de données
docker exec -it AK-mysql-db mysql -uroot -proot   # Shell MySQL direct
```

---

> **TP réalisé le 03/03/2026 – Initiales AK**
