# Customer Modülü Smoke Testleri

Önkoşullar
- Docker MySQL çalışıyor (`docker compose up -d db`).
- .env DB ayarları doğru (`127.0.0.1:3307`, `kurye_platform`, `kurye_user/kurye_pass`).
- `php artisan migrate:fresh --seed` ve `php artisan serve` çalıştı.
- Tenant + user + pivot var (tenant.member middleware’ini geçmek için).

Adımlar
- Giriş yap (`admin@local.test / password` veya tenant’a bağlı bir kullanıcı).
- Müşteri listesi: `/tenant/{slug}/customers`
  - Sayfa 200 dönmeli, tablo ve “Yeni Müşteri” butonu görünmeli.

Yeni Bireysel Müşteri
- `/tenant/{slug}/customers/create` sayfasına git.
- Tip: Bireysel; Ad/Soyad ve Telefon doldur; Kaydet.
- Beklenen: Redirect listeye, status mesajı.
- DB: `customers` tablosunda `type=individual`, `tenant_id` doğru, `phone` benzersiz.
- Audit: `audit_logs` içinde `customer_created`.

Yeni Kurumsal Müşteri
- Aynı formda Tip: Kurumsal; Şirket Ünvanı, Yetkili, Vergi No, Telefon doldur; Çalışma Tipi olarak “contract” seçilebilir.
- Beklenen: Redirect listeye, status mesajı.
- DB: `type=corporate`, `work_type` formdaki değerle kaydedilmiş.
- Audit: `customer_created`.

Müşteri Düzenleme
- Listeden “Düzenle” ile bir müşteri aç.
- Örneğin `work_type` veya `discount_type/value` değiştir; Kaydet.
- Beklenen: Redirect + status mesajı.
- DB: Güncel alanlar kayıtlı.
- Audit: `customer_updated`.

Müşteri Silme
- Listede “Sil” butonuna bas, onayla.
- Beklenen: Redirect + status mesajı.
- DB: Kayıt silinmiş (ve varsa adresleri).
- Audit: `customer_deleted`.

Yetkilendirme Kontrolleri
- Tenant’a bağlı olmayan kullanıcı ile `/tenant/{başka}/customers` → 403.
- Giriş yapmamış kullanıcı → 302 login.
- Süper admin → tüm tenant müşterilerine erişebilir.
