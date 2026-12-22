<?php

declare(strict_types=1);

namespace MyParcelNL\Sdk\Test\Client\Generated\Jane\CoreApi;

use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Client;
use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Exception\GetAccountsByIdsNotFoundException;
use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Exception\GetAccountsClientErrorException;
use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\AccountDefsPlatformId;
use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\BillingDefsBillingMethod;
use MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model\RefTypesIntBoolean;
use MyParcelNL\Sdk\Services\CoreApi\CoreApiFactory;
use MyParcelNL\Sdk\Test\Bootstrap\MocksHttpClient;
use MyParcelNL\Sdk\Test\Bootstrap\TestCase;

/**
 * Covers the account and shop endpoints of the generated Core API client.
 */
final class AccountsAndShopsTest extends TestCase
{
    use MocksHttpClient;

    private const ACCOUNT_ID = 12345;
    private const SHOP_ID    = 67890;

    public function testGetAccountsReadsTheAccountWithItsShops(): void
    {
        $account = $this->client($this->accountsResponse())->getAccounts()->data->accounts[0];

        self::assertSame('https://api.myparcel.nl/accounts', $this->requests[0]['url']);
        self::assertSame('Bearer ' . base64_encode('test-key'), $this->header('authorization'));
        self::assertSame(self::ACCOUNT_ID, $account->id);
        self::assertSame(AccountDefsPlatformId::myparcel, $account->platformId);
        self::assertSame(RefTypesIntBoolean::True, $account->generalSettings->orderMode);
        self::assertSame(self::SHOP_ID, $account->shops[0]->id);
        self::assertSame('Test Shop', $account->shops[0]->name);
        self::assertSame(BillingDefsBillingMethod::PostpaymentDirectDebit, $account->shops[0]->billing->billingMethod);
    }

    public function testGetAccountsByIdsSendsTheIds(): void
    {
        $response = $this->client($this->accountsResponse())->getAccountsByIds(ids: (string) self::ACCOUNT_ID);

        self::assertSame('https://api.myparcel.nl/accounts/12345', $this->requests[0]['url']);
        self::assertSame(self::ACCOUNT_ID, $response->data->accounts[0]->id);
    }

    public function testGetShopsReadsTheShops(): void
    {
        $shop = $this->client($this->shopsResponse())->getShops()->data->shops[0];

        self::assertSame('https://api.myparcel.nl/shops', $this->requests[0]['url']);
        self::assertSame(self::SHOP_ID, $shop->id);
        self::assertSame(self::ACCOUNT_ID, $shop->accountId);
        self::assertSame(BillingDefsBillingMethod::PostpaymentDirectDebit, $shop->billing->billingMethod);
    }

    public function testGetShopsByIdsSendsTheIds(): void
    {
        $response = $this->client($this->shopsResponse())->getShopsByIds(ids: self::SHOP_ID);

        self::assertSame('https://api.myparcel.nl/shops/67890', $this->requests[0]['url']);
        self::assertSame(self::SHOP_ID, $response->data->shops[0]->id);
    }

    /**
     * The API returns null for these fields. A property that does not allow null makes the whole
     * response fail with a `TypeError`.
     */
    public function testReadsAShopWithoutAHouseNumberAndALocale(): void
    {
        $shop                                         = $this->shop();
        $shop['billing']['address']['number']         = null;
        $shop['general_settings']['preferred_locale'] = null;

        $result = $this->client($this->shopsResponse($shop))->getShops()->data->shops[0];

        self::assertNull($result->billing->address->number);
        self::assertNull($result->generalSettings->preferredLocale);
    }

    public function testAnErrorResponseThrowsTheClientErrorException(): void
    {
        $client = $this->client('{"message":"Access Denied","errors":[{"status":401,"code":3000,"title":"Access Denied","message":"Access Denied"}]}', 401);

        try {
            $client->getAccounts();
            self::fail('A 401 must throw.');
        } catch (GetAccountsClientErrorException $exception) {
            self::assertSame(401, $exception->getResponse()->getStatusCode());
            self::assertSame('Access Denied', $exception->getCommonResponsesProblem()->message);
        }
    }

    /**
     * The API answers with an empty list when it finds none of the accounts, not with an error message.
     */
    public function testAnUnknownAccountThrowsTheNotFoundException(): void
    {
        $client = $this->client('{"data":{"accounts":[],"page":1,"results":0,"size":30}}', 404);

        try {
            $client->getAccountsByIds(ids: '1');
            self::fail('A 404 must throw.');
        } catch (GetAccountsByIdsNotFoundException $exception) {
            self::assertSame([], $exception->getAccountResponsesAccounts()->data->accounts);
        }
    }

    private function client(string $body, int $status = 200): Client
    {
        return CoreApiFactory::make('test-key', null, null, [], $this->mockHttpClient($body, $status));
    }

    private function accountsResponse(): string
    {
        $account = [
            'id'               => self::ACCOUNT_ID,
            'platform_id'      => 1,
            'general_settings' => ['order_mode' => 1],
            'shops'            => [$this->shop()],
        ];

        return json_encode(['data' => ['accounts' => [$account], 'page' => 1, 'results' => 1, 'size' => 30]], JSON_THROW_ON_ERROR);
    }

    /**
     * @param array<string, mixed>|null $shop
     */
    private function shopsResponse(?array $shop = null): string
    {
        return json_encode(['data' => ['shops' => [$shop ?? $this->shop()], 'page' => 1, 'results' => 1, 'size' => 30]], JSON_THROW_ON_ERROR);
    }

    /**
     * @return array<string, mixed>
     */
    private function shop(): array
    {
        return [
            'id'               => self::SHOP_ID,
            'account_id'       => self::ACCOUNT_ID,
            'platform_id'      => 1,
            'name'             => 'Test Shop',
            'billing'          => ['billing_method' => 3, 'address' => ['cc' => 'NL', 'street' => 'Antareslaan', 'number' => '31']],
            'general_settings' => ['preferred_locale' => 'nl-NL'],
        ];
    }
}
