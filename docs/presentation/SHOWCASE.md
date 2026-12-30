<p align="center"><img src="images/banner-en.png" alt="HiTechCloud Domain Registrar for FOSSBilling"></p>

# HiTechCloud Domain Registrar for FOSSBilling: showcase

**English** · [Tiếng Việt](SHOWCASE.vi.md) · [Back to README](../../README.md)

Registrar adapter for FOSSBilling, tested with .vn on version 0.8.9.

Download: [PowerPoint](hitechcloud-fossbilling-domains-en.pptx) · [PDF](hitechcloud-fossbilling-domains-en.pdf)

## A .vn registrar for an open source panel

| Before | With this project |
| --- | --- |
| Each .vn order leaves FOSSBilling and is typed elsewhere | registerDomain creates the contact, orders and pays the name |
| An empty balance stops a registration without a clear reason | The action fails with the reason, so you top up and retry |
| Deleting a domain looks done but nothing happened | deleteDomain is refused with an explanation |

## What the adapter does

<img src="images/features-en.png" alt="Lookup; Register and transfer; Renewal and details; Nameservers and contacts; Lock and EPP code; Privacy protection">

## How a registration runs

<img src="images/flow-en.png" alt="Name looked up → Contact → Order → Payment">

## What is in the zip

| Part | What it does |
| --- | --- |
| HiTechCloud.php | Adapter class Registrar_Adapter_HiTechCloud |
| HiTechCloud/ | Bundled dependencies: core, reseller engine, PHP SDK |
| RegistrarBridge (core) | Translates FOSSBilling domain objects into User API calls |

## Install on FOSSBilling

1. Extract the zip into library/Registrar/Adapter/
2. Install HiTechCloud under Domain registration, Registrars
3. Set the token and turn Test mode on
4. Assign the registrar to your TLDs and set prices

```bash
cd /path/to/fossbilling
unzip hitechcloud-fossbilling-domains-vX.Y.Z.zip \
  -d library/Registrar/Adapter/

# Admin > Domain registration > Registrars
#   install HiTechCloud
#   token: hbuat_...
#   Test mode: on (OTE sandbox)
```

## Good to know about .vn and payments

- **.vn needs legal documents.** The HiTechCloud portal asks for the registrant's documents after the order
- **Domains cannot be deleted.** Turn off auto-renew and let the domain expire
- **Tested on the sandbox.** FOSSBilling 0.8.9 with OTE: register .vn, nameservers, lock, privacy, EPP, renewal, sync. Not on production

## Deck preview

[<img src="images/deck-en.png" alt="Deck preview">](hitechcloud-fossbilling-domains-en.pdf)
