Link Video Penjelasan Operation Go Live : https://youtu.be/dKxaq0XkA00
# Garuda-Hub (Laravel)

Refactoring sistem lelang proyek IT mahasiswa dari PHP native (`garuda-hub-legacy`) ke Laravel dengan arsitektur MVC dan Eloquent ORM.

## Skema database
```mermaid
erDiagram
    users ||--o{ projects : "client_id"
    users ||--o{ bids : "developer_id"
    projects ||--o{ bids : "project_id"
    users { bigint id PK
            string name
            string email UK
            string password
            enum role }
    projects { bigint id PK
               bigint client_id FK
               string title
               text description
               string category
               bigint budget_min
               bigint budget_max
               date deadline
               enum status }
    bids { bigint id PK
           bigint project_id FK
           bigint developer_id FK
           bigint price
           int duration_days
           text proposal
           enum status }
```
Perbaikan dari versi legacy: status bid memakai enum (`pending/accepted/rejected`) menggantikan flag `is_winner`, `unique(project_id, developer_id)` mencegah penawaran ganda, foreign key `cascadeOnDelete`, index `(status, deadline)`, dan pemilihan pemenang memakai transaksi database.

## Struktur MVC
- Model: `User`, `Project`, `Bid` (relasi Eloquent)
- Controller: `AuthController`, `ProjectController` (CRUD proyek), `BidController` (kirim penawaran, pilih pemenang)
- View: `resources/views` (Blade)
- Middleware: `EnsureRole` (alias `role`)

## Instalasi
```bash
composer install
cp .env.example .env
php artisan key:generate
# atur DB_* di .env (MySQL, database: garuda_hub)
php artisan migrate:fresh --seed
php artisan serve
```
