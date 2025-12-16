# Pricing MVP-2 Gelişmiş Kurallar

- Ağırlık: `shipments.weight_kg`, rule_type=`weight` (value_type=fixed/per_unit/percent). Surcharge breakdown `weight_surcharge`.
- Hacim: `shipments.volume_dm3`, rule_type=`volume`. Surcharge breakdown `volume_surcharge`.
- Zaman dilimi: rule_type=`time_slot`, conditions JSON örneği:
  ```json
  {
    "days_of_week": ["mon","tue","wed","thu","fri","sat","sun"],
    "start_time": "18:00",
    "end_time": "23:00"
  }
  ```
  Referans zaman: `requested_pickup_at` varsa, yoksa `created_at`. Uygunsa `time_surcharge` eklenir.
- Kampanya: `campaigns` tablosu, `shipment.campaign_code`. Geçerli aktif kampanya bulunursa `campaign_discount` uygulanır.
- Hesaplama sırası: base → distance → weight → volume → time → customer_discount → campaign_discount → final (max 0).
- Breakdown JSON anahtarları: `base, distance, weight_surcharge, volume_surcharge, time_surcharge, customer_discount, campaign_discount, final, currency`.
