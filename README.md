<p align="center"><img src="docs/presentation/images/banner-en.png" alt="HiTechCloud Domain Registrar for FOSSBilling: Registrar adapter for FOSSBilling, tested with .vn on version 0.8.9"></p>

# HiTechCloud Domain Registrar for FOSSBilling

**English** · [Tiếng Việt](README.vi.md)

FOSSBilling registrar adapter **HiTechCloud**. It registers, transfers and renews .vn and international domains on your [my.hitechcloud.vn](https://my.hitechcloud.vn) reseller account through the public User API. The adapter code lives in [hitechcloud-fossbilling-core](https://github.com/hitechcloudvn/hitechcloud-fossbilling-core) and is bundled in the release zip.

**Showcase**: [features, flow, components](docs/presentation/SHOWCASE.md) · **Overview deck**: [PowerPoint](docs/presentation/hitechcloud-fossbilling-domains-en.pptx), [PDF](docs/presentation/hitechcloud-fossbilling-domains-en.pdf)

<p align="center"><img src="docs/presentation/images/features-en.png" alt="What the adapter does: Lookup; Register and transfer; Renewal and details; Nameservers and contacts; Lock and EPP code; Privacy protection"></p>

## How it works

<p align="center"><img src="docs/presentation/images/flow-en.png" alt="Name looked up → Contact → Order → Payment"></p>

## Install

1. Download `hitechcloud-fossbilling-domains-vX.Y.Z.zip` from [Releases](https://github.com/hitechcloudvn/hitechcloud-fossbilling-domains/releases) and extract it into `library/Registrar/Adapter/` (you get `HiTechCloud.php` and the `HiTechCloud/` directory with dependencies).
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

## Project documents

[License](LICENSE) · [Security policy](SECURITY.md) · [Contributing](CONTRIBUTING.md) · [Code of conduct](CODE_OF_CONDUCT.md) · [Support](SUPPORT.md) · [Changelog](CHANGELOG.md)
