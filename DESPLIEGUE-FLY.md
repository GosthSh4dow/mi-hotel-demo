# Desplegar el demo en Fly.io (gratis, sin usar tu VPS)

Solo se hace una vez. Después, cada `git push` a `main` redespliega solo vía GitHub Actions.

## 1. Instalar flyctl y entrar

```bash
curl -L https://fly.io/install.sh | sh
fly auth signup   # o: fly auth login
```

## 2. Crear la app (sin desplegar todavía)

Desde la carpeta del proyecto:

```bash
fly launch --name mi-hotel-demo --region gru --no-deploy
```

Si el nombre está ocupado, elige otro y cámbialo en `fly.toml`, en `.github/workflows/fly-deploy.yml` y abajo.

## 3. Volumen para la base SQLite

```bash
fly volumes create demo_data --region gru --size 1 --app mi-hotel-demo
```

## 4. Secretos

```bash
php artisan key:generate --show
fly secrets set APP_KEY="pegar-clave-generada" --app mi-hotel-demo
```

`APP_URL` y demás ya van en `fly.toml`.

## 5. Token para GitHub Actions

```bash
fly tokens create deploy --app mi-hotel-demo
```

GitHub → repo `mi-hotel-demo` → Settings → Secrets and variables → Actions → New secret:

- Nombre: `FLY_API_TOKEN`
- Valor: el token generado

## 6. Desplegar

```bash
git add fly.toml .github/workflows/fly-deploy.yml docker-entrypoint.sh DESPLIEGUE-FLY.md
git commit -m "Deploy demo en Fly.io"
git push origin main
```

Actions corre los tests y despliega. URL: `https://mi-hotel-demo.fly.dev/entrar`

## 7. Útil

```bash
fly status --app mi-hotel-demo
fly logs --app mi-hotel-demo
fly ssh console --app mi-hotel-demo -C "php artisan demo:reset --force"  # reiniciar datos demo
```

## Notas

- La máquina se suspende sin visitas y despierta al entrar (tarda unos segundos la primera carga). Es el plan gratis.
- `min_machines_running = 0` + `shared-cpu-1x 256mb`: entra en el free tier. Si ves lentitud con PDFs, subir a `512mb` en `fly.toml`.
- En el demo nadie puede eliminar (`DEMO_BLOQUEAR_ELIMINAR=true`).
