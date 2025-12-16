# Shipment Durum Akışı

Temel durumlar (lineer akış):
- `draft`
- `pending_pickup`
- `assigned_to_courier`
- `on_way_to_pickup`
- `at_pickup`
- `picked_up`
- `on_way_to_delivery`
- `at_delivery`
- Son durumlar: `delivered` / `cancelled` / `returned`

Notlar:
- Kurye ataması `assigned_to_courier` öncesi/sonrası yapılabilir; atama değişikliği `shipment_courier_assigned` loguna yazılır.
- Teslim (delivered/cancelled/returned) olduğunda atanmış kurye varsa aktif görev sayacı azaltılır (0’ın altına düşmez).
- Bu akış MVP’de manuel güncellenir; ileride otomasyon (tarifeye göre, tarama/scan vb.) eklenebilir.
- Ara durumlar (on_way_to_pickup/delivery, at_pickup/delivery) harita/GPS entegrasyonuyla gerçek zamanlı güncellenmeye müsaittir.
