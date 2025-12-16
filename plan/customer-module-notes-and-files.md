# Customer Modülü: Notlar ve Dosyalar

## Notlar (customer_notes)
- Tablo: `customer_notes`
- Alanlar: tenant_id, customer_id, user_id (nullable), note_type, title, body, visibility (default internal), is_pinned (bool), timestamps.
- İndeksler: (tenant_id, customer_id), (tenant_id, is_pinned); FK: tenant -> cascade, customer -> cascade, user -> null on delete.
- Kullanım: Müşteri görüşmesi, şikayet, telefon/ziyaret kayıtları; pin özelliğiyle öne çıkarma.
- UI: Müşteri düzenleme sayfasında not ekleme formu ve liste; sil butonu.
- Güvenlik: Rotalar `web, auth, tenant.context, tenant.member`; modelde `BelongsToTenant` scope.
- AuditLog: `customer_note_created` ve `customer_note_deleted`.

## Dosyalar (customer_files)
- Tablo: `customer_files`
- Alanlar: tenant_id, customer_id, user_id (nullable), original_name, stored_path, mime_type, size, description, timestamps.
- İndeks: (tenant_id, customer_id); FK: tenant -> cascade, customer -> cascade, user -> null on delete.
- Depolama: `storage/app/public/customer_files/{tenant_id}/{customer_id}/...`; gerekiyorsa `php artisan storage:link`.
- UI: Müşteri düzenleme sayfasında dosya yükleme formu, liste, silme; indirme bağlantısı `asset('storage/...')`.
- Güvenlik: Rotalar `web, auth, tenant.context, tenant.member`; modelde `BelongsToTenant` scope.
- AuditLog: `customer_file_uploaded` ve `customer_file_deleted`.

## Tenancy & Güvenlik
- Tüm müşteri alt varlıkları `BelongsToTenant` ile tenant_id filtreli; TenantContext yoksa scope devre dışı.
- Rota zinciri tenant + müşteri bağlamında: `/tenant/{tenant}/customers/{customer}/...` ve middleware `web, auth, tenant.context, tenant.member`.

## Test Kapsamı
- Notlar: oluşturma, silme, diğer tenant’a erişim engeli, audit kayıtları.
- Dosyalar: yükleme, silme (storage temizliği), diğer tenant’a erişim engeli, audit kayıtları.
