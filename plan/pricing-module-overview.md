# Pricing Modülü Overview

- Şemalar:
  - `pricing_rules`: tenant bazlı kurallar (rule_type: base, distance; value_type: fixed/per_unit/percent; amount/currency; min/max aralık; conditions; is_active).
  - `pricing_logs`: hesaplama sonuçları (tenant_id, shipment_id, computed_price, currency, breakdown, computed_at).
  - `geo_zones`: global/tenant bazlı bölge tanımları (country_code, city, name, code, definition, is_active).
  - `geo_zone_matrices`: zone-to-zone mesafe/fiyat bilgisi (distance_km, base_price, per_km_price, currency, is_active).
  - `tenants` ek alanlar: `pricing_distance_method` (haversine, zone_matrix, api_google, api_mapbox), `pricing_default_currency`.
  - `shipments` ek alanlar: `final_price`, `pricing_breakdown`, `last_priced_at`.
- Distance provider seçimi tenant ayarından: haversine (metadata lat/lng), zone_matrix (zone codes + matrix). Google/Mapbox TODO.
- PricingEngine akışı: base → distance → customer discount → final; breakdown JSON; pricing_logs kaydı; shipment.final_price/pricing_breakdown/last_priced_at güncellenir.
- Erişim: Tenant tarafı pricing rule yönetimi (`/tenant/{tenant}/pricing-rules`) ve shipment fiyat hesaplama (otomatik + manuel).
- UI: Pricing rule CRUD (base/distance), shipment detay/edit ekranlarında fiyat bilgisi ve “Fiyat Hesapla” butonu.
