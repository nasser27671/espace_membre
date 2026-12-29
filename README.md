# Espace Membre

## Technologies utilisées

- HTML5
- PHP 8
- PDO
- MySQL 8
- Docker
- Git & GitHub

## Fonctionnalités

- Inscription des membres
- Connexion et déconnexion
- Gestion des sessions
- Consultation du profil
- Modification du profil
- Suppression du compte
- Historique des connexions
- Hachage des mots de passe

## Base de données

La base de données `espace_membre` contient trois tables :

| Table | Description |
|---|---|
| formations | Liste des formations |
| users | Informations des membres |
| connexion | Historique des connexions |

## Structure du projet

```text
espace-membre/
├── config/
│   └── database.php
├── database/
│   ├── schema.sql
│   ├── seed.sql
│   └── queries.sql
├── register.php
├── login.php
├── profile.php
├── logout.php
├── supprimer.php
├── .gitignore
└── README.md
```

## Sécurité

- Requêtes préparées avec PDO
- Hachage avec `password_hash()`
- Vérification avec `password_verify()`
- Protection des pages par session
- Régénération des identifiants de session
- Protection des affichages avec `htmlspecialchars()`