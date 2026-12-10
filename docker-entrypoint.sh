#!/usr/bin/env bash
# Entrada del contenedor demo: deja la app lista sin intervención.
set -e

cd /var/www/html

# 1) .env (en el VPS se monta o se crea desde el ejemplo).
if [ ! -f .env ] && [ -f .env.example ]; then
  cp .env.example .env
fi

# 2) Clave de aplicación.
if ! grep -q '^APP_KEY=.\+' .env 2>/dev/null; then
  php artisan key:generate --force
fi

# 3) SQLite para el demo (un solo contenedor, sin MySQL).
if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
  mkdir -p database
  DB_FILE="${DB_DATABASE:-database/database.sqlite}"
  case "$DB_FILE" in
    /*) SQLITE_PATH="$DB_FILE" ;;
    *) SQLITE_PATH="/var/www/html/$DB_FILE" ;;
  esac
  mkdir -p "$(dirname "$SQLITE_PATH")"
  [ -f "$SQLITE_PATH" ] || touch "$SQLITE_PATH"
  chown -R www-data:www-data "$(dirname "$SQLITE_PATH")" database
fi

# 4) Migraciones siempre (seguro con --force).
php artisan migrate --force

# 5) Datos demo solo la primera vez (o si la tabla usuarios está vacía).
if [ "${DEMO_SEED:-true}" = "true" ]; then
  USUARIOS=$(php artisan tinker --execute="echo App\Models\Usuario::count();" 2>/dev/null | tr -cd '0-9' || echo "0")
  if [ "$USUARIOS" = "0" ] || [ -z "$USUARIOS" ]; then
    php artisan db:seed --force
  fi
fi

php artisan storage:link 2>/dev/null || true
chown -R www-data:www-data storage bootstrap/cache 2>/dev/null || true

# 6) Caché de producción (solo si no es debug).
if [ "${APP_DEBUG:-false}" = "false" ]; then
  php artisan optimize
else
  php artisan config:clear
fi

exec apache2-foreground
