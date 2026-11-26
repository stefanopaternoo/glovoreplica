# Delivery Demo

Progetto didattico per una piattaforma di consegna a domicilio, portato a Laravel 13 con MySQL e Blade.

## Requisiti

- PHP 8.3 o superiore con `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `intl` e `zip`
- Composer 2
- MySQL/MariaDB con il database `glovo_db`

Il progetto riutilizza le tabelle esistenti `users`, `favorites` e `orders`. Non eseguire `php artisan migrate` sul database esistente: le credenziali e lo schema vengono configurati tramite `.env`, senza migrazioni automatiche.

Per una nuova installazione vuota, `database/schema.sql` contiene solo la struttura necessaria, senza dati. Importalo una volta nel server MySQL; non serve importarlo sul database già esistente.

## Avvio locale su Windows/XAMPP

Avvia MySQL dal pannello XAMPP, quindi dalla cartella del progetto:

```powershell
Copy-Item .env.example .env
C:\xampp\php83\php.exe C:\xampp\php83\composer.phar install
C:\xampp\php83\php.exe artisan key:generate
C:\xampp\php83\php.exe artisan serve --host=127.0.0.1 --port=8000
```

Apri `http://127.0.0.1:8000`. La versione PHP 8.3 installata in `C:\xampp\php83` è separata dal PHP 8.0 usato dal modulo Apache di XAMPP; usa `artisan serve` per eseguire Laravel.

Se l'utente MySQL non è `root` senza password, aggiorna `DB_USERNAME` e `DB_PASSWORD` nel file `.env`.
