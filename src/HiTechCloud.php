<?php

declare(strict_types=1);

/*
 * HiTechCloud domain registrar adapter for FOSSBilling (my.hitechcloud.vn User API).
 * Install: copy this file and the HiTechCloud/ directory to library/Registrar/Adapter/.
 * "Test mode" in FOSSBilling = OTE sandbox (https://ote.hitechcloud.vn/api).
 */

require_once __DIR__ . '/HiTechCloud/vendor/autoload.php';

use HiTechCloud\FOSSBilling\RegistrarBridge;
use HiTechCloud\Reseller\Exception\ResellerException;

class Registrar_Adapter_HiTechCloud extends Registrar_AdapterAbstract
{
    /** @var array<string, mixed> */
    private array $options;
    private ?RegistrarBridge $bridge = null;

    public function __construct($options)
    {
        if (empty($options['token'])) {
            throw new Registrar_Exception('The ":domain_registrar" domain registrar is not fully configured. Please configure the :missing', [':domain_registrar' => 'HiTechCloud', ':missing' => 'API token'], 3001);
        }
        $this->options = (array) $options;
    }

    public static function getConfig(): array
    {
        return [
            'label' => 'Registers and manages domains through the HiTechCloud User API (my.hitechcloud.vn). Test mode uses the OTE sandbox.',
            'form' => [
                'token' => ['password', ['label' => 'Personal access token (hbuat_...)', 'description' => 'Create it on my.hitechcloud.vn → API tokens.', 'secret' => true]],
                'customer_contact' => ['select', ['label' => 'Register domains with the customer as registrant (creates a contact on my.hitechcloud.vn)', 'multiOptions' => ['1' => 'Yes', '0' => 'No, use the reseller account contact']]],
                'pay_with_credit' => ['select', ['label' => 'Pay upstream invoices from account credit', 'multiOptions' => ['1' => 'Yes', '0' => 'No']]],
            ],
        ];
    }

    public function isDomainAvailable(Registrar_Domain $domain): bool
    {
        return $this->call(fn (): bool => $this->bridge()->isAvailable($domain->getName()));
    }

    public function isDomaincanBeTransferred(Registrar_Domain $domain): bool
    {
        // A registered domain can be requested for transfer; the registry decides with the EPP code.
        return $this->call(fn (): bool => !$this->bridge()->isAvailable($domain->getName()));
    }

    public function modifyNs(Registrar_Domain $domain): bool
    {
        return $this->call(function () use ($domain): bool {
            $this->bridge()->registrar()->setNameservers($domain->getName(), RegistrarBridge::ns([$domain->getNs1(), $domain->getNs2(), $domain->getNs3(), $domain->getNs4()]));

            return true;
        });
    }

    public function modifyContact(Registrar_Domain $domain): bool
    {
        return $this->call(function () use ($domain): bool {
            $info = $this->contactData($domain);
            if ($info === null) {
                throw new ResellerException('No registrant contact given.');
            }
            $this->bridge()->registrar()->setContacts($domain->getName(), ['registrant' => $info, 'admin' => $info, 'tech' => $info, 'billing' => $info]);

            return true;
        });
    }

    public function transferDomain(Registrar_Domain $domain): bool
    {
        return $this->call(function () use ($domain): bool {
            $this->bridge()->transfer($domain->getName(), (int) ($domain->getRegistrationPeriod() ?: 1), (string) $domain->getEpp(), [$domain->getNs1(), $domain->getNs2(), $domain->getNs3(), $domain->getNs4()], $this->registrantFor($domain));

            return true;
        });
    }

    public function getDomainDetails(Registrar_Domain $domain): Registrar_Domain
    {
        return $this->call(function () use ($domain): Registrar_Domain {
            $r = $this->bridge()->registrar();
            $d = $r->details($domain->getName());
            if (!empty($d['expires'])) {
                $domain->setExpirationTime(strtotime((string) $d['expires']));
            }
            if (!empty($d['date_created'])) {
                $domain->setRegistrationTime(strtotime((string) $d['date_created']));
            }
            try {
                $ns = $r->getNameservers($domain->getName());
                foreach ([1, 2, 3, 4] as $i) {
                    if (isset($ns[$i - 1])) {
                        $domain->{'setNs' . $i}($ns[$i - 1]);
                    }
                }
            } catch (ResellerException) {
                // nameservers not readable for this TLD: keep local values
            }

            return $domain;
        });
    }

    public function getEpp(Registrar_Domain $domain): string
    {
        return $this->call(fn (): string => $this->bridge()->registrar()->getEppCode($domain->getName()));
    }

    public function registerDomain(Registrar_Domain $domain): bool
    {
        return $this->call(function () use ($domain): bool {
            $this->bridge()->register($domain->getName(), (int) ($domain->getRegistrationPeriod() ?: 1), [$domain->getNs1(), $domain->getNs2(), $domain->getNs3(), $domain->getNs4()], $this->registrantFor($domain));

            return true;
        });
    }

    public function renewDomain(Registrar_Domain $domain): bool
    {
        return $this->call(function () use ($domain): bool {
            $this->bridge()->renew($domain->getName(), (int) ($domain->getRegistrationPeriod() ?: 1));

            return true;
        });
    }

    public function deleteDomain(Registrar_Domain $domain): bool
    {
        throw new Registrar_Exception('Deleting a domain is not available in the HiTechCloud User API. The domain stays registered until it expires; turn off auto-renew instead.');
    }

    public function enablePrivacyProtection(Registrar_Domain $domain): bool
    {
        return $this->call(function () use ($domain): bool {
            $this->bridge()->registrar()->setIdProtection($domain->getName(), true);

            return true;
        });
    }

    public function disablePrivacyProtection(Registrar_Domain $domain): bool
    {
        return $this->call(function () use ($domain): bool {
            $this->bridge()->registrar()->setIdProtection($domain->getName(), false);

            return true;
        });
    }

    public function lock(Registrar_Domain $domain): bool
    {
        return $this->call(function () use ($domain): bool {
            $this->bridge()->registrar()->setLock($domain->getName(), true);

            return true;
        });
    }

    public function unlock(Registrar_Domain $domain): bool
    {
        return $this->call(function () use ($domain): bool {
            $this->bridge()->registrar()->setLock($domain->getName(), false);

            return true;
        });
    }

    /** @return array<string, string>|null */
    private function registrantFor(Registrar_Domain $domain): ?array
    {
        return $this->bridge()->usesCustomerContact() ? $this->contactData($domain) : null;
    }

    /** @return array<string, string>|null */
    private function contactData(Registrar_Domain $domain): ?array
    {
        $c = $domain->getContactRegistrar();
        if ($c === null) {
            return null;
        }

        return [
            'firstname' => (string) $c->getFirstName(), 'lastname' => (string) $c->getLastName(), 'companyname' => (string) $c->getCompany(),
            'type' => $c->getCompany() ? 'Company' : 'Private',
            'email' => (string) $c->getEmail(), 'address1' => trim($c->getAddress1() . ' ' . $c->getAddress2()),
            'city' => (string) $c->getCity(), 'state' => (string) $c->getState(), 'postcode' => (string) $c->getZip(), 'country' => (string) $c->getCountry(),
            'phonenumber' => trim('+' . $c->getTelCc() . '.' . $c->getTel(), '+.'),
        ];
    }

    private function bridge(): RegistrarBridge
    {
        return $this->bridge ??= new RegistrarBridge($this->options, (bool) $this->_testMode);
    }

    /**
     * @template T
     * @param callable(): T $fn
     * @return T
     */
    private function call(callable $fn)
    {
        try {
            return $fn();
        } catch (ResellerException $e) {
            $this->getLog()->err('HiTechCloud: ' . $e->getMessage());
            throw new Registrar_Exception($e->getMessage());
        }
    }
}
