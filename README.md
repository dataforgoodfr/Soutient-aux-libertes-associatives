# Soutien aux libertés associatives

Site WordPress qui référence une bibliothèque de ressources (articles, liens externes, vidéos).

Stack : [Bedrock](https://roots.io/bedrock/) · ACF Pro · [Timber 2](https://timber.github.io/docs/v2/) (templates Twig) · [DDEV](https://ddev.com/) en local.

## Prérequis

- Docker Desktop ou OrbStack
- DDEV (`brew install ddev/ddev/ddev`), puis `mkcert -install` une fois pour le HTTPS local
- Une clé de licence ACF Pro

## Installation locale

```bash
# 1. Variables d'environnement
cp .env.example .env
#    puis dans .env :
#    DB_NAME='db'  DB_USER='db'  DB_PASSWORD='db'  DB_HOST='db'
#    WP_HOME="${DDEV_PRIMARY_URL}"
#    et générer les clés : https://roots.io/salts.html

# 2. Accès Composer à ACF Pro (fichier non versionné)
cat > auth.json <<'JSON'
{
  "http-basic": {
    "connect.advancedcustomfields.com": {
      "username": "VOTRE_CLE_ACF_PRO",
      "password": "https://soutient-aux-libertes-associatives.ddev.site"
    }
  }
}
JSON

# 3. Démarrage
ddev start
ddev composer install
ddev npm ci && ddev npm run build:css
ddev wp core install --url="$(ddev exec 'echo $DDEV_PRIMARY_URL')" \
  --title="Soutien aux libertés associatives" \
  --admin_user=admin --admin_password=admin --admin_email=admin@example.test --skip-email
ddev wp language core install fr_FR --activate
ddev wp theme activate libertes-associatives
ddev launch wp/wp-admin
```

## Structure

```
config/                  Configuration WordPress (par environnement)
web/app/themes/libertes-associatives/
  functions.php          Initialisation de Timber, supports du thème
  index.php              Contrôleurs PHP (préparent le contexte)
  templates/             Vues Twig
web/app/plugins/         Plugins installés via Composer (non versionnés)
web/wp/                  Cœur WordPress (non versionné)
```

## Commandes utiles

| Commande                                 | Rôle                               |
| ---------------------------------------- | ---------------------------------- |
| `ddev composer require wp-plugin/<slug>` | Ajouter un plugin de wordpress.org |
| `ddev wp ...`                            | WP-CLI                             |
| `ddev composer lint`                     | Vérifier le style PHP (Pint)       |
| `ddev composer test`                     | Tests (Pest)                       |
| `ddev composer lint:twig`                | Vérifier le style Twig             |
| `ddev npm run format:check`              | Vérifier le format (Prettier)      |
| `ddev npm run watch:css`                 | Compiler le CSS en continu         |

Les commandes `lint`, `lint:twig` et `format:check` ont chacune une variante qui corrige : `lint:fix`, `lint:twig:fix`, `format`.

Le CSS du thème (`assets/css/theme.css`) n'est pas versionné : il est compilé par `npm run build:css`, lancé automatiquement à chaque `ddev start` et lors du déploiement.

## Intégration continue

Chaque pull request lance `.github/workflows/ci.yml` :

- `lint-php` : Pint et twig-cs-fixer ;
- `lint-front` : Prettier et compilation du CSS ;
- `test` : `composer validate` et Pest.

La CI n'a pas de licence ACF Pro : le job `test` retire ACF avant `composer install`.

## Déploiement

`.github/workflows/deploy.yml` relance la CI, construit le site avec la licence ACF Pro (`composer install --no-dev`, `npm run build:css`) puis l'envoie en rsync sur l'hébergement :

| Déclencheur         | Environnement GitHub |
| ------------------- | -------------------- |
| merge sur `main`    | `staging`            |
| tag `vX.Y.Z` poussé | `production`         |

Mise en production : `git tag v1.0.0 && git push origin v1.0.0`.

Chaque déploiement crée une nouvelle version dans `releases/`, la relie à `shared/` puis bascule le lien `current` dessus. Les trois dernières versions sont gardées.

```
<DEPLOY_PATH>/
├── current -> releases/20261218143000-abc1234
├── releases/
└── shared/
    ├── .env
    └── web/app/uploads/
```

### Configuration de l'hébergement

- PHP 8.3, accès SSH par clé, rsync.
- Racine du site : `<DEPLOY_PATH>/current/web`.
- `shared/.env` écrit à la main sur le serveur, à partir de `.env.example` (`WP_ENV`, `WP_HOME`, `WP_SITEURL`, `DB_*`, clés de sécurité).
- Dossier `shared/web/app/uploads/` créé à la main.

### Configuration GitHub (droits admin)

- Environnements `staging` (déploiement limité à la branche `main`) et `production` (limité aux tags `v*`), chacun avec les secrets :
  - `COMPOSER_AUTH` : contenu de `auth.json` sur une ligne ;
  - `SSH_PRIVATE_KEY` : clé privée dédiée au déploiement, sans phrase de passe ;
  - `SSH_KNOWN_HOSTS` : sortie de `ssh-keyscan <hôte>` ;
  - `SSH_HOST`, `SSH_USER` ;
  - `DEPLOY_PATH` : chemin absolu sur le serveur, ex. `/home/<compte>/staging`.
- Rulesets : pull request obligatoire sur `main`, création des tags `v*` réservée aux mainteneurs. Sans eux, toute personne ayant l'écriture peut lire la licence.
