<p align="center"><img src="images/banner-vi.png" alt="HiTechCloud Tên miền cho FOSSBilling"></p>

# Showcase: HiTechCloud Tên miền cho FOSSBilling

[English](SHOWCASE.md) · **Tiếng Việt** · [Về README](../../README.vi.md)

Registrar adapter cho FOSSBilling, đã thử với .vn trên bản 0.8.9.

Tải về: [PowerPoint](hitechcloud-fossbilling-domains-vi.pptx) · [PDF](hitechcloud-fossbilling-domains-vi.pdf)

## Registrar .vn cho bảng tính cước mã nguồn mở

| Trước đây | Với dự án này |
| --- | --- |
| Mỗi đơn .vn phải rời FOSSBilling để nhập ở nơi khác | registerDomain tạo liên hệ, đặt đơn và trả tiền tên miền |
| Hết số dư làm đơn đăng ký dừng mà không rõ lý do | Thao tác báo lỗi kèm lý do để bạn nạp tiền rồi chạy lại |
| Xoá tên miền trông như xong mà thật ra không có gì xảy ra | deleteDomain bị từ chối kèm giải thích |

## Adapter làm được gì

<img src="images/features-vi.png" alt="Tra cứu; Đăng ký và chuyển về; Gia hạn và thông tin; Nameserver và liên hệ; Khoá và mã EPP; Ẩn thông tin">

## Một lần đăng ký chạy thế nào

<img src="images/flow-vi.png" alt="Tra cứu tên → Liên hệ → Đặt đơn → Trả tiền">

## Trong zip có gì

| Thành phần | Nhiệm vụ |
| --- | --- |
| HiTechCloud.php | Lớp adapter Registrar_Adapter_HiTechCloud |
| HiTechCloud/ | Thư viện đóng gói: lõi, engine đại lý, SDK PHP |
| RegistrarBridge (core) | Chuyển đối tượng tên miền FOSSBilling thành lời gọi User API |

## Cài lên FOSSBilling

1. Giải nén zip vào library/Registrar/Adapter/
2. Cài HiTechCloud ở Domain registration, Registrars
3. Điền token và bật Test mode
4. Gán registrar cho các đuôi tên miền và đặt giá

```bash
cd /path/to/fossbilling
unzip hitechcloud-fossbilling-domains-vX.Y.Z.zip \
  -d library/Registrar/Adapter/

# Admin > Domain registration > Registrars
#   install HiTechCloud
#   token: hbuat_...
#   Test mode: on (OTE sandbox)
```

## Điều cần biết về .vn và thanh toán

- **Tên .vn cần hồ sơ pháp lý.** Cổng HiTechCloud yêu cầu hồ sơ của chủ thể sau khi đặt đơn
- **Không xoá được tên miền.** Hãy tắt tự gia hạn và để tên miền hết hạn
- **Đã thử trên sandbox.** FOSSBilling 0.8.9 với OTE: đăng ký .vn, nameserver, khoá, ẩn thông tin, EPP, gia hạn, đồng bộ. Chưa thử production

## Xem trước bài giới thiệu

[<img src="images/deck-vi.png" alt="Xem trước bài giới thiệu">](hitechcloud-fossbilling-domains-vi.pdf)
