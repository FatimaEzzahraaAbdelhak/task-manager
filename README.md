# Task Manager

Application web de gestion de tâches développée avec Symfony 6 et PHP 8.

## Prérequis
- PHP 8.0 ou supérieur
- Composer
- Serveur MySQL/MariaDB (ex: XAMPP)

## Installation

1. Installer les dépendances :
   ```bash
   composer install
   ```

2. Configurer la connexion à la base de données dans le fichier `.env` :
   ```env
   DATABASE_URL="mysql://root:@127.0.0.1:3306/task_manager?serverVersion=mariadb-10.4.32&charset=utf8mb4"
   ```

3. Créer la base de données et exécuter les migrations :
   ```bash
   php bin/console doctrine:database:create
   php bin/console doctrine:migrations:migrate
   ```

4. Lancer le serveur local :
   ```bash
   php -S 127.0.0.1:8000 -t public
   ```

## Tests

Pour exécuter les tests fonctionnels du contrôleur, vous devez d'abord préparer la base de données de test :
```bash
php bin/console doctrine:database:create --env=test
php bin/console doctrine:migrations:migrate --env=test
php bin/phpunit
```
