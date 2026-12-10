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

Le CSS compilé (`assets/css/theme.css`) n'est pas versionné : il est produit par `npm run build:css`.

## Intégration continue

Chaque pull request et chaque push sur `main` lancent `.github/workflows/ci.yml` :

- `lint-php` : Pint et twig-cs-fixer ;
- `lint-front` : Prettier et compilation du CSS ;
- `test` : `composer validate` et Pest ;
- `docker-build` : construction de l'image de production, sans publication.

La CI n'a pas de licence ACF Pro : les deux derniers jobs retirent ACF avant `composer install` (`--build-arg WITHOUT_ACF=1` pour Docker). L'image de production se construit avec la licence : `docker build --secret id=composer_auth,src=auth.json .`.

## Déploiement

`.github/workflows/deploy.yml` construit l'image avec la licence ACF Pro, la publie sur `ghcr.io/dataforgoodfr/soutient-aux-libertes-associatives` puis lance le déploiement Coolify :

| Déclencheur         | Environnement GitHub | Tags de l'image                       |
| ------------------- | -------------------- | ------------------------------------- |
| merge sur `main`    | `staging`            | `main`, `sha-<commit>`                |
| tag `vX.Y.Z` poussé | `production`         | `production`, `X.Y.Z`, `sha-<commit>` |

Mise en production : `git tag v1.0.0 && git push origin v1.0.0`.

### Configuration GitHub (droits admin)

- Environnements `staging` (déploiement limité à la branche `main`) et `production` (limité aux tags `v*`), chacun avec :
  - secrets : `COMPOSER_AUTH` (contenu de `auth.json`), `COOLIFY_TOKEN` (jeton d'API Coolify avec la permission `deploy`) ;
  - variables : `COOLIFY_URL` (ex. `https://coolify.example.org`), `COOLIFY_RESOURCE_UUID` (ressource Coolify de l'environnement).
- Rulesets : pull request obligatoire sur `main`, création des tags `v*` réservée aux mainteneurs. Sans eux, toute personne ayant l'écriture peut lire la licence.
- Le paquet GHCR doit rester privé : l'image contient ACF Pro.

### Configuration Coolify

- Une ressource « Docker Image » par environnement : image `ghcr.io/dataforgoodfr/soutient-aux-libertes-associatives`, tag `main` pour la staging, `production` pour la prod.
- Accès au registre sur le serveur : `docker login ghcr.io` avec un jeton GitHub limité à `read:packages`.
- Variables d'environnement Bedrock (`WP_ENV`, `WP_HOME`, `DB_*`, clés de sécurité) et volume persistant pour `/var/www/html/web/app/uploads`.
