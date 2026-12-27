# HiTechCloud domain registrar for FOSSBilling

[Tiếng Việt](README.vi.md) · Part of the [HiTechCloud reseller modules](https://github.com/hitechcloudvn/hitechcloud-fossbilling-core)

FOSSBilling registrar adapter **HiTechCloud**: register, transfer and renew .vn and international domains on your my.hitechcloud.vn reseller account through the public User API.

## Install

1. Download `hitechcloud-fossbilling-domains-vX.Y.Z.zip` from [Releases](../../releases) and extract it into `library/Registrar/Adapter/` (you get `HiTechCloud.php` and the `HiTechCloud/` directory with dependencies).
2. Admin → Domain registration → Registrars → install **HiTechCloud**, set the token (`hbuat_…`). *Test mode* = OTE sandbox.
3. Assign the registrar to your TLDs (for example `.vn`) and set your selling prices.

## Function mapping

| FOSSBilling | HiTechCloud User API |
|---|---|
| isDomainAvailable / isDomaincanBeTransferred | `POST /domain/lookup` |
| registerDomain / transferDomain | Optional registrant contact `POST /contact` (setting), `POST /domain/lookup` (TLD id), `POST /domain/order` (`register` / `transfer` + EPP), `POST /invoice/{id}/credit` |
| renewDomain | `POST /domain/{id}/renew` + credit payment |
| modifyNs | `PUT /domain/{id}/ns` |
| modifyContact | `PUT /domain/{id}/contact` |
| getEpp | `GET /domain/{id}/epp` |
| lock / unlock | `PUT /domain/{id}/reglock` |
| enable/disablePrivacyProtection | `PUT /domain/{id}/idprotection` |
| getDomainDetails | `GET /domain/{id}` + `GET /domain/{id}/ns` |
| deleteDomain | **Not in the User API** → fails with an explanation (let the domain expire, turn off auto-renew) |

The upstream domain id is found by name (`GET /domain/name/{name}`, then the domain list).

## Notes

- .vn registrations require the registrant's legal documents; the HiTechCloud portal asks for them after the order.
- An unpaid upstream invoice makes registration/renewal fail with the reason, so you can top up and retry.

## Tested

FOSSBilling 0.8.9 against OTE: register .vn (contact + order + credit), nameservers, lock/unlock, privacy, EPP code, renewal, sync; delete refused with an explanation.

## License

MIT
