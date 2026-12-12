# API REST et application web de gestion de stock

## 1. Présentation

Ce projet est une application de gestion de stock multi-magasins développée avec Laravel.

Elle permet de gérer les magasins, les articles, les vendeurs, les approvisionnements, les ventes, les transferts entre magasins et le suivi des mouvements de stock.

L'application propose deux modes d'utilisation :
- Une API REST sécurisée avec Laravel Sanctum.
- Une interface web destinée aux gestionnaires et aux vendeurs.

La base de données utilisée pour l'installation locale est SQLite.

## 2. Fonctionnalités

### Gestion des magasins et des articles
- Création et modification des magasins.
- Création et modification des articles.
- Gestion des références SKU.
- Consultation des stocks par magasin et par article.

### Gestion des vendeurs
- Création et modification des vendeurs.
- Association d'un vendeur à un magasin.
- Création et gestion des comptes utilisateurs.
- Activation et désactivation des vendeurs.

### Gestion des stocks
- Enregistrement des approvisionnements.
- Enregistrement des ventes.
- Transfert de stock entre deux magasins.
- Consultation des mouvements de stock.
- Définition des seuils d'alerte par magasin et par article.
- Consultation des alertes de stock bas.

### Authentification et autorisations
- Authentification web par session.
- Authentification API par token Sanctum.
- Gestion des rôles `manager` et `seller`.
- Changement obligatoire du mot de passe temporaire.
- Contrôle des accès selon le rôle et le magasin.

## 3. Technologies utilisées

| Technologie | Utilisation |
|---|---|
| PHP 8.4+ | Langage principal |
| Laravel 12 | Framework backend |
| Laravel Sanctum | Authentification API |
| SQLite | Base de données locale |
| Eloquent ORM | Gestion des données |
| Tailwind CSS 4 | Styles de l'interface |
| Vite | Compilation frontend |
| PHPUnit / Pest | Tests automatisés |
| Postman | Tests de l'API |

## 4. Installation

### Prérequis
- PHP 8.4 ou supérieur.
- Composer.
- Node.js et npm.
- Git.

Les extensions PHP nécessaires aux dépendances du projet doivent être activées, notamment celles permettant l'utilisation de SQLite.

### Récupération du projet

```bash
git clone https://github.com/Ziyade001/gestion-stock-api.git
cd gestion-stock-api
```

### Installation des dépendances

```bash
composer install
npm ci
```

### Configuration de l'environnement

Sous Windows PowerShell :

```powershell
Copy-Item .env.example .env
```

Créer le fichier SQLite s'il n'existe pas :

```powershell
if (!(Test-Path database/database.sqlite)) {
    New-Item -ItemType File -Path database/database.sqlite
}
```

Vérifier dans `.env` que la connexion utilise SQLite :

```env
DB_CONNECTION=sqlite
```

Générer la clé de l'application :

```bash
php artisan key:generate
```

### Création des tables et données initiales

```bash
php artisan migrate --seed
```

Les seeders créent des données initiales : magasins, articles, vendeurs, stocks et seuils d'alerte. Ils ne créent pas de comptes utilisateurs.

### Création du premier compte gestionnaire

Après les migrations, créer un premier compte gestionnaire avec Laravel Tinker :

```bash
php artisan tinker
```

Dans Tinker, exécuter le code suivant en remplaçant l'adresse e-mail par celle souhaitée :

```php
use App\Models\User;
use Illuminate\Support\Str;

$email = 'admin@gestion-stock.local';

if (User::where('email', $email)->exists()) {
    throw new RuntimeException('Cette adresse e-mail existe déjà.');
}

$password = Str::random(20);

$user = User::create([
    'name' => 'Administrateur',
    'email' => $email,
    'password' => $password,
    'role' => 'manager',
    'must_change_password' => true,
]);

echo "Identifiant : {$email}\n";
echo "Mot de passe temporaire : {$password}\n";
```

Conserver le mot de passe temporaire dans un endroit sûr. Il devra être remplacé lors de la première connexion.

Quitter Tinker :

```php
exit
```

### Compilation des ressources frontend

```bash
npm run build
```

### Démarrage de l'application

```bash
php artisan serve
```

Adresses locales :
- Interface web : http://127.0.0.1:8000
- API REST : http://127.0.0.1:8000/api

Le préfixe /api ne correspond pas à une page d'accueil accessible directement dans le navigateur. Les endpoints doivent être appelés avec les méthodes HTTP appropriées (GET, POST, PUT ou PATCH), à l'aide de Postman ou d'un autre client HTTP.

La liste complète des routes API peut être consultée avec :

php artisan route:list --path=api

Pour travailler sur les ressources frontend en mode développement, exécuter dans un second terminal :

```bash
npm run dev
```

## 5. Authentification et rôles

L'application distingue deux rôles :

| Rôle | Autorisations |
|---|---|
| `manager` | Administration des magasins, articles, vendeurs, stocks, seuils, approvisionnements et transferts. Accès à tous les magasins. |
| `seller` | Consultation des stocks autorisés et enregistrement des ventes dans son magasin. |

Un vendeur doit être associé à un vendeur actif dans la base de données pour accéder à l'application.

Les comptes vendeurs sont créés et administrés par le gestionnaire. Un mot de passe temporaire doit être remplacé avant l'accès aux fonctionnalités métier.

Il n'existe pas de route publique d'inscription.

## 6. API REST

Toutes les routes API sont préfixées par `/api`.

### Authentification

| Méthode | Route | Description |
|---|---|---|
| POST | `/api/login` | Connexion et génération d'un token |
| GET | `/api/me` | Informations de l'utilisateur connecté |
| POST | `/api/logout` | Révocation du token courant |
| POST | `/api/change-password` | Changement du mot de passe |

Après la connexion, transmettre le token dans l'en-tête HTTP :

```http
Authorization: Bearer VOTRE_TOKEN
Accept: application/json
```

### Gestion des magasins

| Méthode | Route | Description |
|---|---|---|
| GET | `/api/stores` | Liste des magasins |
| POST | `/api/stores` | Création d'un magasin |
| GET | `/api/stores/{store}` | Détail d'un magasin |
| PUT/PATCH | `/api/stores/{store}` | Modification d'un magasin |

### Gestion des articles

| Méthode | Route | Description |
|---|---|---|
| GET | `/api/articles` | Liste des articles |
| POST | `/api/articles` | Création d'un article |
| GET | `/api/articles/{article}` | Détail d'un article |
| PUT/PATCH | `/api/articles/{article}` | Modification d'un article |

### Gestion des vendeurs

| Méthode | Route | Description |
|---|---|---|
| GET | `/api/sellers` | Liste des vendeurs |
| POST | `/api/sellers` | Création d'un vendeur |
| GET | `/api/sellers/{seller}` | Détail d'un vendeur |
| PUT/PATCH | `/api/sellers/{seller}` | Modification d'un vendeur |

### Gestion des stocks et opérations

| Méthode | Route | Description |
|---|---|---|
| GET | `/api/stores/{store}/stocks` | Consultation des stocks |
| GET | `/api/stores/{store}/stocks/{article}` | Consultation d'un stock |
| GET | `/api/stores/{store}/low-stock` | Consultation des alertes |
| PUT | `/api/stores/{store}/stocks/{article}/threshold` | Modification d'un seuil |
| POST | `/api/stores/{store}/supplies` | Enregistrement d'un approvisionnement |
| POST | `/api/stores/{store}/sales` | Enregistrement d'une vente |
| POST | `/api/transfers` | Transfert entre magasins |
| GET | `/api/stores/{store}/articles/{article}/history` | Historique des mouvements |

Les routes protégées nécessitent un token valide. Les opérations administratives sont réservées au gestionnaire. Les vendeurs ne peuvent accéder qu'aux données de leur magasin.

## 7. Règles de gestion

- Le stock est modifié uniquement par les approvisionnements, les ventes et les transferts.
- Une vente doit être effectuée par un vendeur associé au magasin concerné.
- Une vente ne peut pas dépasser le stock disponible.
- Un transfert doit concerner deux magasins différents.
- Un transfert ne peut pas dépasser le stock disponible dans le magasin source.
- Un transfert met à jour les stocks des deux magasins.
- Les mouvements permettent de conserver la trace des entrées et des sorties.
- Les seuils d'alerte sont définis pour chaque couple magasin/article.

Les opérations métier utilisent des transactions de base de données afin de préserver la cohérence des modifications en cas d'échec.

## 8. Interface web

### Espace gestionnaire
- Consultation du tableau de bord.
- Gestion des magasins et des articles.
- Gestion des vendeurs et de leurs comptes.
- Consultation des stocks.
- Gestion des seuils d'alerte.
- Enregistrement des approvisionnements.
- Réalisation des transferts.
- Consultation de l'historique des opérations.

### Espace vendeur
- Consultation du tableau de bord.
- Consultation des fonctionnalités de vente.
- Enregistrement des ventes.
- Consultation de l'historique des ventes.

## 9. Tests

Exécuter les tests automatisés :

```bash
php artisan test
```

Dernier résultat vérifié pendant le développement :

```text
45 tests passed
220 assertions
```

Compiler les ressources frontend :

```bash
npm run build
```

## 10. Tests avec Postman

La collection est disponible dans :

```text
postman/gestion-stock-api.postman_collection.json
```

Elle comporte 9 scénarios métier, auxquels s'ajoutent les dossiers d'authentification et de déconnexion, pour un total de 32 requêtes.

Pour l'utiliser :
1. Ouvrir Postman.
2. Importer le fichier de collection.
3. Démarrer l'application Laravel.
4. Utiliser la route de connexion pour obtenir un token.
5. Transmettre le token dans les requêtes protégées.
6. Exécuter les scénarios de gestion et de suivi des stocks.

## 11. Mes choix techniques

- **Laravel et Sanctum :** J'ai retenu Sanctum pour gérer l'authentification par jeton et protéger les routes nécessitant une connexion.

- **Séparation entre utilisateurs et vendeurs :** un utilisateur représente un compte de connexion, tandis qu'un vendeur représente un acteur métier rattaché à un magasin. Cette séparation permet de gérer les accès sans mélanger les informations d'authentification et les données métier.

- **Services dédiés aux opérations de stock :** les opérations de vente, d'approvisionnement et de transfert sont centralisées dans des services. Ce choix évite de dupliquer les règles métier entre l'API et l'interface web et facilite leur maintenance.

- **Transactions en base de données :** les opérations qui modifient plusieurs données sont exécutées dans des transactions afin d'éviter de conserver un état partiellement modifié en cas d'erreur.

- **Form Requests et API Resources :** les Form Requests permettent de centraliser la validation des données entrantes, tandis que les API Resources assurent une présentation cohérente des réponses JSON.

- **SQLite :** cette base de données a été choisie pour simplifier l'installation et permettre l'exécution du projet localement, sans service externe ni configuration complexe.

- **Tests automatisés et collection Postman :** les tests vérifient notamment les refus attendus et les règles métier. La collection Postman permet de rejouer les principaux scénarios de l'API.

## 12. Limites

- **Gestion de la concurrence :** les opérations sont transactionnelles, mais les scénarios de forte concurrence mériteraient des tests spécifiques pour vérifier le comportement lorsque plusieurs utilisateurs modifient simultanément un même stock.

- **Interface utilisateur :** l'interface web pourrait encore être améliorée, notamment sur le plan ergonomique et dans la présentation des messages d'erreur.

- **Journalisation et supervision :** une solution plus complète de journalisation des opérations et de suivi des erreurs pourrait être mise en place pour faciliter le diagnostic en production.

- **Notifications :** le système ne propose pas encore de notifications automatiques lorsqu'un stock atteint son seuil d'alerte.

- **Déploiement :** le projet est conçu pour fonctionner localement. Un déploiement dans un environnement de production nécessiterait notamment une configuration adaptée, une stratégie de sauvegarde et une base de données prévue pour cet usage.

Avec davantage de temps, je renforcerais principalement les tests de concurrence, la journalisation et la supervision, puis j'améliorerais l'interface et préparerais un environnement de déploiement.

## 13. Auteur

Projet réalisé dans le cadre d'un exercice pratique de développement Full Stack et de conception d'une API REST avec Laravel.
