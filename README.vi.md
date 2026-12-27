# Registrar tên miền HiTechCloud cho FOSSBilling

[English](README.md) · Thuộc bộ [module đại lý HiTechCloud](https://github.com/hitechcloudvn/hitechcloud-fossbilling-core)

Registrar adapter **HiTechCloud** cho FOSSBilling: đăng ký, chuyển về và gia hạn tên miền .vn và quốc tế trên tài khoản đại lý my.hitechcloud.vn qua User API công khai.

## Cài đặt

1. Tải `hitechcloud-fossbilling-domains-vX.Y.Z.zip` ở [Releases](../../releases), giải nén vào `library/Registrar/Adapter/` (được `HiTechCloud.php` và thư mục `HiTechCloud/` chứa thư viện).
2. Admin → Domain registration → Registrars → cài **HiTechCloud**, nhập token (`hbuat_…`). *Test mode* = OTE sandbox.
3. Gán registrar cho các đuôi (ví dụ `.vn`) và đặt giá bán.

## Ánh xạ chức năng

| FOSSBilling | HiTechCloud User API |
|---|---|
| isDomainAvailable / isDomaincanBeTransferred | `POST /domain/lookup` |
| registerDomain / transferDomain | Tuỳ chọn tạo liên hệ chủ thể `POST /contact`, `POST /domain/lookup` (mã TLD), `POST /domain/order` (`register` / `transfer` + EPP), `POST /invoice/{id}/credit` |
| renewDomain | `POST /domain/{id}/renew` + trả bằng số dư |
| modifyNs | `PUT /domain/{id}/ns` |
| modifyContact | `PUT /domain/{id}/contact` |
| getEpp | `GET /domain/{id}/epp` |
| lock / unlock | `PUT /domain/{id}/reglock` |
| enable/disablePrivacyProtection | `PUT /domain/{id}/idprotection` |
| getDomainDetails | `GET /domain/{id}` + `GET /domain/{id}/ns` |
| deleteDomain | **User API không có** → báo lỗi kèm giải thích (để tên miền hết hạn, tắt tự gia hạn) |

Mã tên miền gốc được tìm theo tên (`GET /domain/name/{name}`, rồi danh sách tên miền).

## Lưu ý

- Tên miền .vn cần hồ sơ pháp lý của chủ thể; cổng HiTechCloud yêu cầu bổ sung sau khi đặt.
- Hoá đơn gốc chưa trả được thì đăng ký/gia hạn báo lỗi kèm lý do để bạn nạp tiền và thử lại.

## Đã kiểm thử

FOSSBilling 0.8.9 với OTE: đăng ký .vn (liên hệ + đặt mua + trả số dư), đổi nameserver, khoá/mở khoá, ẩn thông tin, lấy mã EPP, gia hạn, đồng bộ; xoá bị từ chối kèm giải thích.

## Giấy phép

MIT
