# Pricing Distance Providers

- Mevcut:
  - `haversine`: Shipment.metadata içinde `origin_lat/lng`, `destination_lat/lng` varsa basit haversine mesafesi hesaplar; yoksa null.
  - `zone_matrix`: Shipment.metadata içinde `origin_zone_code`, `destination_zone_code` varsa `geo_zones` ve `geo_zone_matrices` ile distance_km bulur; yoksa null.
- Gelecek (TODO):
  - `api_google`: Google Directions/Distance Matrix entegrasyonu.
  - `api_mapbox`: Mapbox Directions/Matrix entegrasyonu.
- Avantaj/Dezavantaj:
  - haversine: API maliyeti yok, koordinat zorunlu, doğruluk orta.
  - zone_matrix: Bölge bazlı, şehir içi senaryolara hızlı, tanım/konfigürasyon gerekir.
  - api_google/mapbox: Yüksek doğruluk ve rotaya göre mesafe; API anahtarı/maliyeti gerekir.
- İstanbul 9 bölge / TR geneli:
  - geo_zones ve geo_zone_matrices ile şehir/ülke bazlı bölge tanımları oluşturulabilir; tenant_id nullable alanı global/tenant özel kullanım için hazır.
