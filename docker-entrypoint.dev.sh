#!/bin/bash
set -euo pipefail

echo "Waiting for MySQL at ${DB_HOST:-db}:${DB_PORT:-3306}..."
until php -r '
$host = getenv("DB_HOST") ?: "db";
$port = getenv("DB_PORT") ?: "3306";
$db = getenv("DB_NAME") ?: "projeto_integrador";
$user = getenv("DB_USER") ?: "root";
$pass = getenv("DB_PASSWORD") ?: "root";
try {
    new PDO(
        "mysql:host={$host};port={$port};dbname={$db};charset=utf8mb4",
        $user,
        $pass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    exit(0);
} catch (Throwable $e) {
    exit(1);
}
'; do
  sleep 1
done

if [[ -n "${SEED_ADMIN_PASSWORD:-}" && -n "${SEED_CUSTOMER_PASSWORD:-}" ]]; then
  echo "Running database seed..."
  php database/seeds/seed.php
else
  echo "SEED_* passwords not set; skipping seed."
fi

exec apache2-foreground
