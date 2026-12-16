# LAB 9 – E-Commerce API avec Laravel

## Description
Développement d'une API REST E-Commerce avec Laravel et MySQL pour gérer les produits, catégories, clients et commandes.

## Technologies
- PHP
- Laravel
- MySQL
- Eloquent ORM
- Postman

## Fonctionnalités
- Gestion des produits et catégories.
- Gestion des clients et commandes.
- Opérations CRUD.
- Validation des données.
- Relations entre les tables.
- Tests de l'API avec Postman.

## Installation

```bash
composer install
```

```bash
cp .env.example .env
php artisan key:generate
```

Configurer la base de données dans `.env`, puis :

```bash
php artisan migrate --seed
php artisan serve
```

## Screenshots
<img width="562" height="141" alt="Capture d&#39;écran 2026-12-16 152119" src="https://github.com/user-attachments/assets/27da3fc3-80f2-46c2-8d5b-08f9d9ed8df2" />
<img width="507" height="376" alt="Capture d&#39;écran 2026-12-16 152055" src="https://github.com/user-attachments/assets/f3f46b43-955d-4b26-bfc7-5ea4d4e81a97" />
<img width="643" height="330" alt="Capture d&#39;écran 2026-12-16 152104" src="https://github.com/user-attachments/assets/72faec57-eeea-458d-94e6-b0552fb3d04c" />
<img width="498" height="404" alt="Capture d&#39;écran 2026-12-16 152113" src="https://github.com/user-attachments/assets/b6f9e92c-c36b-402d-aed4-cfdd0913152b" />
