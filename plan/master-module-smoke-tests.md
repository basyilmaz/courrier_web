# Master Modül Smoke Test Senaryoları

Referans proje dizini: `C:\YazilimProjeler\kurye-platform`. URL’ler aynı (`/master/...`), yalnızca proje klasörü yeni Laravel kurulumuna göre güncellendi.

## Giriş (Master panele giriş)
- `/login` sayfasında `admin@local.test / password` ile giriş yap.
- Başarılı giriş sonrası `/master/dashboard` sayfasına yönlendirildiğini doğrula.
- Navbar’da giriş yapan kullanıcının e-postasının göründüğünü kontrol et.

## Yeni Modül Oluşturma
- `/master/modules` sayfasına git.
- Slug, Ad, Versiyon, Açıklama alanlarını doldurup kaydet.
- Başarılı bildirim mesajının geldiğini doğrula.
- Listeye yeni modül kaydının eklendiğini ve `is_enabled` varsayılanının “Aktif” olduğunu kontrol et.
- Audit log’da `module_created` kaydının oluştuğunu doğrula.

## Modül Toggle (Aktif/Pasif)
- `/master/modules` listesinden bir modül için “Pasif Yap” veya “Aktif Yap” butonuna bas.
- Durum rozetinin (Aktif/Pasif) değiştiğini doğrula.
- Audit log’da `module_toggled` kaydının ilgili slug ile oluştuğunu doğrula.

## Audit Log Listeleme
- `/master/audit-logs` sayfasına git.
- Son işlemlerin listelendiğini ve sayfalandırmanın çalıştığını doğrula.
- Kullanıcı, aksiyon, açıklama, IP ve user agent sütunlarının dolu olduğunu kontrol et.

## Yetkisiz Erişim Senaryoları
- Giriş yapmamış bir kullanıcı ile `/master` rotalarına erişmeyi dene; login sayfasına yönlendirilmesi beklenir.
- Giriş yapmış ama `is_super_admin` olmayan bir kullanıcı ile `/master` rotalarına erişmeyi dene; 403 cevabı beklenir.
