# SAHAJA ID (`auth.sahaja-ai.my.id`)

Identity Provider (IdP) & OAuth2 / SSO Server terpusat untuk seluruh ekosistem **SAHAJA Suite** (SAHAJA AI, Cloud Sahaja, SAHAJA Mail, SAHAJA Store, dan aplikasi lanjutan).

- **Auth**: Google OAuth (Laravel Socialite) — tanpa password, tanpa form registrasi manual.
- **Identitas permanen**: `{username}@sahaja-ai.my.id` dengan validasi reserved usernames.
- **OAuth2 Server**: Laravel Passport 12, RSA-2048, Authorization Code + PKCE, first-party auto-approve, validasi exact-match `redirect_uri`.
- **Database**: SQLite3 WAL mode (`busy_timeout=5000`, `synchronous=NORMAL`).
- **UI**: Tailwind CSS v4 + Alpine.js + Chart.js (dark/light mode, build di laptop, commit `public/build`).

---

## 1. Setup Lokal (Development)

```bash
cp .env.example .env
composer install
php artisan key:generate
touch database/database.sqlite
php artisan migrate
php artisan passport:keys --length=2048 --force
npm install
npm run build
```

Isi kredensial Google OAuth di `.env`:

```env
APP_URL=http://localhost:8000
GOOGLE_CLIENT_ID=your-google-client-id
GOOGLE_CLIENT_SECRET=your-google-client-secret
GOOGLE_REDIRECT_URI="${APP_URL}/auth/google/callback"
```

Jalankan server lokal:

```bash
php artisan serve
```

Promosikan akun Anda menjadi admin (setelah login Google pertama kali):

```bash
php artisan sahaja:make-admin emailanda@gmail.com
```

Jalankan test suite:

```bash
php artisan test
```

---

## 2. Membuat OAuth Client

1. Login sebagai administrator dan buka `/admin/clients`.
2. Klik **+ Tambah Client**.
3. Isi:
   - **Nama Aplikasi** (misal: `SAHAJA Mail`)
   - **Redirect URIs** (exact-match, satu URL per baris, tanpa wildcard `*`)
   - **Allowed Scopes** (`openid`, `profile`, `email`)
   - **First-Party Client** (centang untuk aplikasi resmi SAHAJA Suite agar auto-approve)
   - **Public Client (PKCE Only)** (centang hanya untuk SPA/mobile tanpa `client_secret`)
4. Setelah disimpan, salin **Client ID** dan **Client Secret** (secret hanya ditampilkan sekali).

### Daftar Client Resmi SAHAJA Suite

| Client Name  | Redirect URI                                              | Scopes               | First-Party |
|--------------|-----------------------------------------------------------|----------------------|-------------|
| SAHAJA Mail  | `https://tempmail.sahaja-ai.my.id/auth/sahaja-id/callback`| `openid profile email` | `true`    |
| Cloud Sahaja | `https://cloud.sahaja-ai.my.id/auth/sahaja-id/callback`   | `openid profile email` | `true`    |
| SAHAJA AI    | `https://sahaja-ai.my.id/auth/sahaja-id/callback`         | `openid profile email` | `true`    |
| SAHAJA Store | `https://store.sahaja-ai.my.id/auth/sahaja-id/callback`   | `openid profile email` | `true`    |

---

## 3. Panduan Integrasi Client (OAuth2 + PKCE)

### Step 1: Redirect pengguna ke `/oauth/authorize`

Generate `code_verifier` (random 64–128 char) dan `code_challenge = base64url(sha256(code_verifier))`, simpan `state` dan `code_verifier` di session client, lalu redirect:

```text
GET https://auth.sahaja-ai.my.id/oauth/authorize
    ?client_id={CLIENT_ID}
    &redirect_uri={EXACT_REDIRECT_URI}
    &response_type=code
    &scope=openid%20profile%20email
    &state={RANDOM_STATE}
    &code_challenge={CODE_CHALLENGE}
    &code_challenge_method=S256
```

### Step 2: Tukar `code` menjadi token di `/oauth/token`

```http
POST https://auth.sahaja-ai.my.id/oauth/token
Content-Type: application/x-www-form-urlencoded

grant_type=authorization_code
&client_id={CLIENT_ID}
&client_secret={CLIENT_SECRET}
&redirect_uri={EXACT_REDIRECT_URI}
&code={AUTH_CODE}
&code_verifier={ORIGINAL_CODE_VERIFIER}
```

Response:

```json
{
  "token_type": "Bearer",
  "expires_in": 1296000,
  "access_token": "eyJ...",
  "refresh_token": "def50200..."
}
```

### Step 3: Ambil User Info dari `/api/user`

```http
GET https://auth.sahaja-ai.my.id/api/user
Authorization: Bearer {ACCESS_TOKEN}
Accept: application/json
```

Response (`200 OK`, wajib scope `openid`):

```json
{
  "id": 1,
  "name": "Faqih Hidayah",
  "username": "faqih",
  "sahaja_email": "faqih@sahaja-ai.my.id",
  "email": "vaaaqee@gmail.com",
  "avatar": "https://lh3.googleusercontent.com/...",
  "email_verified": true,
  "is_admin": false
}
```

### Refresh & Revoke Token

- **Refresh**: `POST /oauth/token` dengan `grant_type=refresh_token`, `refresh_token`, `client_id`, `client_secret`.
- **Revoke**: `POST /oauth/revoke` dengan `token`, `client_id`, `client_secret`.

---

## 4. Deployment Notes (Debian 12 i386 / PHP 8.2-FPM / SQLite WAL)

Server produksi **tidak memiliki Node.js**. Selalu build aset di laptop sebelum push:

```bash
npm run build
git add .
git commit -m "build: update frontend assets"
git push origin main
```

Di server (`/var/www/auth-sahaja`):

```bash
git pull
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
sudo systemctl reload php8.2-fpm
```

### Permission Penting (SQLite & Passport Keys)

```bash
sudo chown -R faqih:www-data database/ storage/ bootstrap/cache/
sudo chmod -R 775 database/ storage/ bootstrap/cache/
sudo chmod 664 database/database.sqlite
sudo -u www-data sqlite3 database/database.sqlite "PRAGMA journal_mode=WAL;"

php artisan passport:keys --length=2048 --force
sudo chown faqih:www-data storage/oauth-private.key storage/oauth-public.key
sudo chmod 660 storage/oauth-private.key
sudo chmod 644 storage/oauth-public.key
```
