# Railway Deployment Rehberi

Bu doküman, Kurye Platform uygulamasını Railway'e deploy etme adımlarını içerir.

## Ön Koşullar

- [Railway](https://railway.app) hesabı
- GitHub hesabı (repo bağlantısı için)
- Proje GitHub'a push edilmiş olmalı

## Adım 1: Railway Projesi Oluşturma

1. [Railway Dashboard](https://railway.app/dashboard) adresine git
2. **"New Project"** butonuna tıkla
3. **"Deploy from GitHub repo"** seç
4. GitHub hesabını bağla ve `kurye-platform-app` reposunu seç

## Adım 2: PostgreSQL Veritabanı Ekleme

1. Railway proje sayfasında **"+ New"** butonuna tıkla
2. **"Database"** → **"Add PostgreSQL"** seç
3. PostgreSQL servisi otomatik oluşturulacak

## Adım 3: Environment Variables Ayarlama

Railway proje sayfasında Laravel servisine tıkla → **"Variables"** sekmesi:

### Zorunlu Değişkenler

```env
APP_NAME=Kurye Platform
APP_ENV=production
APP_DEBUG=false
APP_KEY=base64:XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX
APP_URL=https://your-app.up.railway.app
APP_TIMEZONE=Europe/Istanbul

# Database - Railway PostgreSQL referansı
DB_CONNECTION=pgsql
DATABASE_URL=${{Postgres.DATABASE_URL}}

# Session, Cache, Queue - Veritabanı tabanlı (ephemeral filesystem için)
SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=sync

# Locale
APP_LOCALE=tr
APP_FALLBACK_LOCALE=tr
```

### APP_KEY Oluşturma

Lokalde şu komutu çalıştır ve çıktıyı Railway'e ekle:

```bash
php artisan key:generate --show
```

## Adım 4: Deploy Ayarları

Railway otomatik olarak şunları algılar:
- `nixpacks.toml` - Build konfigürasyonu
- `Procfile` - Start komutu

### Build Süreci (Otomatik)

1. Composer dependencies yüklenir
2. NPM dependencies yüklenir  
3. Vite build çalışır
4. Config/route/view cache oluşturulur

### Start Süreci (Otomatik)

1. `php artisan migrate --force` - Migrations çalışır
2. `php artisan db:seed --force` - Seeders çalışır
3. Web server başlar

## Adım 5: Domain Ayarlama (Opsiyonel)

1. **"Settings"** sekmesine git
2. **"Networking"** bölümünde **"Generate Domain"** tıkla
3. Railway size bir `*.up.railway.app` domaini verecek
4. Custom domain eklemek için **"Custom Domain"** kullan

## Adım 6: Deploy ve Test

1. GitHub'a push yap - Railway otomatik deploy başlatır
2. Deploy loglarını takip et
3. Tamamlandığında URL'yi aç

## Test Senaryoları

Deploy sonrası kontrol edilecekler:

### 1. Login Sayfası
- URL: `https://your-app.up.railway.app/login`
- Beklenen: Login formu görünmeli

### 2. Super Admin Girişi
- Email: `admin@local.test`
- Şifre: `password`
- Beklenen: Master Dashboard'a yönlendirme

### 3. Master Dashboard
- URL: `/master/dashboard`
- Beklenen: Modül sayıları ve audit loglar

### 4. Tenant Seçimi
- URL: `/select-tenant`
- Beklenen: Demo tenant görünmeli

## Sorun Giderme

### "502 Bad Gateway" Hatası
- Build loglarını kontrol et
- Environment variables'ların doğru ayarlandığından emin ol

### "Database Connection Error"
- `DATABASE_URL` değişkeninin PostgreSQL servisine bağlı olduğunu kontrol et
- Format: `${{Postgres.DATABASE_URL}}`

### "Class not found" Hatası
- `composer install` çalıştığından emin ol
- nixpacks.toml dosyasını kontrol et

### Migration Hatası
- Önceki deploy'da migration çalışmış olabilir
- Railway'de "Restart" dene

## Dosya Yapısı

```
kurye-platform-app/
├── Procfile              # Railway start komutu
├── nixpacks.toml         # Build konfigürasyonu
├── .env.example          # Environment template
├── composer.json
├── package.json
└── ...
```

## Faydalı Railway CLI Komutları

```bash
# Railway CLI kurulumu
npm install -g @railway/cli

# Giriş yap
railway login

# Projeyi bağla
railway link

# Logları görüntüle
railway logs

# Shell aç
railway shell
```

## Notlar

- Railway'de dosya sistemi **ephemeral**'dır - her deploy'da sıfırlanır
- Bu nedenle session, cache ve queue için `database` driver kullanıyoruz
- File uploads için S3/Cloudflare R2 gibi external storage gerekir (ileride eklenebilir)
- İlk deploy'da `db:seed` çalışır ve demo veriler oluşur

## Sonraki Adımlar

1. Custom domain ekleme
2. SSL sertifikası (Railway otomatik sağlar)
3. File storage için S3/R2 entegrasyonu
4. Redis ekleme (cache performansı için)
5. Cron jobs / scheduled tasks
