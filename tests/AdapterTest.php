<?php

declare(strict_types=1);

namespace HiTechCloud\FOSSBilling\Domains\Tests;

use HiTechCloud\FOSSBilling\RegistrarBridge;
use HiTechCloud\FOSSBilling\Testing\MockApi;
use PHPUnit\Framework\TestCase;

final class AdapterTest extends TestCase
{
    /** @param list<array{0: int, 1: array<mixed>}> $responses */
    private function adapter(array $responses, ?MockApi &$m = null): \Registrar_Adapter_HiTechCloud
    {
        $a = new \Registrar_Adapter_HiTechCloud(['token' => 'hbuat_test', 'customer_contact' => '0']);
        $m = new MockApi($responses);
        $r = new \ReflectionProperty($a, 'bridge');
        $r->setValue($a, new RegistrarBridge(['token' => 'x', 'customer_contact' => '0'], true, $m->api));

        return $a;
    }

    public function testConfigRequiresToken(): void
    {
        self::assertArrayHasKey('token', \Registrar_Adapter_HiTechCloud::getConfig()['form']);
        $this->expectException(\Registrar_Exception::class);
        new \Registrar_Adapter_HiTechCloud([]);
    }

    public function testRegister(): void
    {
        $a = $this->adapter([
            [200, ['available' => true, 'periods' => [['id' => '528', 'period' => '1']]]],
            [200, ['order_num' => 1, 'invoice_id' => 3, 'items' => [['id' => 9]]]],
            [200, ['success' => true]],
        ], $m);
        $d = (new \Registrar_Domain('shop', '.vn'))->setNs1('ns1.a.net')->setNs2('ns2.a.net');
        self::assertTrue($a->registerDomain($d));
        self::assertSame(['POST /domain/lookup', 'POST /domain/order', 'POST /invoice/3/credit'], $m->calls());
    }

    public function testNameserversLockAndEpp(): void
    {
        $a = $this->adapter([
            [200, ['domains' => [['id' => 42, 'name' => 'shop.vn']]]],
            [200, ['success' => true]],
            [200, ['success' => true]],
            [200, ['epp_code' => 'ABC']],
        ], $m);
        $d = (new \Registrar_Domain('shop', '.vn'))->setNs1('ns1.a.net')->setNs2('ns2.a.net');
        self::assertTrue($a->modifyNs($d));
        self::assertTrue($a->lock($d));
        self::assertSame('ABC', $a->getEpp($d));
        self::assertSame(['GET /domain/name/shop.vn', 'PUT /domain/42/ns', 'PUT /domain/42/reglock', 'GET /domain/42/epp'], $m->calls());
    }

    public function testDeleteIsRefused(): void
    {
        $a = $this->adapter([], $m);
        $this->expectException(\Registrar_Exception::class);
        $a->deleteDomain(new \Registrar_Domain('shop', '.vn'));
    }

    public function testApiErrorBecomesRegistrarException(): void
    {
        $a = $this->adapter([[200, ['error' => ['invalid_tld']]]]);
        $this->expectException(\Registrar_Exception::class);
        $this->expectExceptionMessage('invalid_tld');
        $a->isDomainAvailable(new \Registrar_Domain('shop', '.zz'));
    }
}
