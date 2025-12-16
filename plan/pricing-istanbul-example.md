# İstanbul 9 Bölge Zone Matrix Örneği

- Global zone seed: `GeoZoneSeeder` İstanbul için 9 aktif zone (IST-Z1…IST-Z9) ekler. `tenant_id=null`, city='İstanbul', country_code='TR'. Her zone için kısa açıklama ve district listesi definition içinde tutulur.
- Demo tenant: `GeoZoneMatrixSeeder` slug=`istanbul-demo` tenant’ını oluşturur/günceller, `pricing_distance_method=zone_matrix` ve `pricing_default_currency=TRY` ayarlarını yapar.
- Matrix: `GeoZoneMatrixSeeder` demo tenant için 9x9 `geo_zone_matrices` kaydı üretir. Aynı zone için distance_km=3, base_price=30, per_km_price=0; farklı zone için distance_km=10, base_price=30, per_km_price=2; currency=TRY, is_active=true.
- Provider akışı: `ZoneMatrixDistanceProvider` shipment.metadata’daki `origin_zone_code` / `destination_zone_code` değerleriyle önce tenant zone, sonra global zone arar; `geo_zone_matrices` kaydını bulur; distance_km döner (matrix yoksa null).
- Kullanım senaryosu: Demo tenant (`istanbul-demo`) için `origin_zone_code=IST-Z1`, `destination_zone_code=IST-Z3` girilirse distance_km=10.0 km hesaplanır. Başka tenant’lar kendi zone set/matrix seed’leriyle aynı mekanizmayı kullanabilir.
- Gelecek genişleme: Şehirlere özel yeni zone setleri ekleyerek Türkiye geneline yayılma; adres→zone mapping için ileride geocoding/polygon entegrasyonu yapılabilir.
