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
use stdClass;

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
        self::assertSame('test@example.com', $account->contact->email);
        self::assertSame(RefTypesIntBoolean::True, $account->generalSettings->orderMode);
        self::assertSame(10, $account->shipmentEstimates[0]->estimate);
        self::assertSame('test-reference', $account->carrierReferences[0]->referenceIdentifier);
        self::assertSame(self::ACCOUNT_ID, $account->users[0]->accountId);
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
        self::assertSame('Hoofddorp', $shop->return->address->city);
        self::assertSame('Test Company', $shop->deliveryAddress->company);
        self::assertSame('test@example.com', $shop->tracktrace->fromAddressEmail);
        self::assertSame('A4', $shop->generalSettings->labelFormat);
        self::assertSame('#0f3932', $shop->branding->accentColor);
        self::assertSame('too_small', $shop->returnReasonSettings->returnReasons[0]->name);
        self::assertTrue($shop->features->sameDayDelivery);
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

    /**
     * A shop that is created without a delivery address can get a copy of its billing address, in
     * which these fields are optional.
     */
    public function testReadsAShopWithAnIncompleteDeliveryAddress(): void
    {
        $shop = $this->shop();
        unset($shop['delivery_address']['company'], $shop['delivery_address']['email'], $shop['delivery_address']['phone']);

        $result = $this->client($this->shopsResponse($shop))->getShops()->data->shops[0];

        self::assertSame('Antareslaan', $result->deliveryAddress->street);
        self::assertFalse(isset($result->deliveryAddress->company));
    }

    /**
     * The API returns null for these fields when a shop has a logo but never set its branding.
     */
    public function testReadsAShopWithoutBrandingValues(): void
    {
        $shop                             = $this->shop();
        $shop['branding']['accent_color'] = null;
        $shop['branding']['subdomain']    = null;

        $result = $this->client($this->shopsResponse($shop))->getShops()->data->shops[0];

        self::assertNull($result->branding->accentColor);
        self::assertNull($result->branding->subdomain);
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
        $contact = [
            'id'                     => 1,
            'gender'                 => null,
            'first_name'             => 'Test',
            'last_name'              => 'Person',
            'email'                  => 'test@example.com',
            'phone'                  => '0201234567',
            'company'                => 'Test Company',
            'street'                 => 'Antareslaan',
            'street_additional_info' => '',
            'number'                 => '31',
            'number_suffix'          => '',
            'box_number'             => '',
            'postal_code'            => '2132 JE',
            'city'                   => 'Hoofddorp',
            'cc'                     => 'NL',
            'region'                 => '',
        ];
        $account = [
            'id'                 => self::ACCOUNT_ID,
            'contact_id'         => 1,
            'platform_id'        => 1,
            'origin_id'          => 1,
            'status'             => 2,
            'terms_agreed'       => true,
            'username'           => 'test@example.com',
            'first_name'         => 'Test',
            'last_name'          => 'Person',
            'gender'             => null,
            'email'              => 'test@example.com',
            'phone'              => '0201234567',
            'general_settings'   => ['is_test' => 0, 'order_mode' => 1, 'mfa_required' => 0],
            'additional_info'    => ['ecommerce_platform' => 1],
            'shipment_estimates' => [['region' => 'NL', 'estimate' => 10, 'package_type' => 1]],
            'created'            => '2026-01-01 12:00:00',
            'modified'           => '2026-01-01 12:00:00',
            'carrier_references' => [[
                'id'                   => 1,
                'account_id'           => self::ACCOUNT_ID,
                'carrier_id'           => 1,
                'reference_identifier' => 'test-reference',
                'created'              => '2026-01-01 12:00:00',
                'modified'             => '2026-01-01 12:00:00',
            ]],
            'contact'            => $contact,
            'shops'              => [$this->shop()],
            'users'              => [[
                'id'              => 1,
                'account_id'      => self::ACCOUNT_ID,
                'username'        => 'test@example.com',
                'created'         => '2026-01-01 12:00:00',
                'all_shop_access' => true,
                'contact'         => $contact,
            ]],
        ];

        return json_encode(['data' => ['accounts' => [$account], 'page' => 1, 'results' => 1, 'size' => 30]], JSON_THROW_ON_ERROR);
    }

    /**
     * @param array<string, mixed>|null $shop
     */
    private function shopsResponse(?array $shop = null): string
    {
        // Only the shop endpoints return the features.
        $shop = ($shop ?? $this->shop()) + ['features' => ['same_day_delivery' => true]];

        return json_encode(['data' => ['shops' => [$shop], 'page' => 1, 'results' => 1, 'size' => 30]], JSON_THROW_ON_ERROR);
    }

    /**
     * All fields that the API returns for a shop in both the account and the shop endpoints.
     *
     * @return array<string, mixed>
     */
    private function shop(): array
    {
        $address = [
            'cc'                     => 'NL',
            'postal_code'            => '2132 JE',
            'city'                   => 'Hoofddorp',
            'street'                 => 'Antareslaan',
            'street_additional_info' => '',
            'number'                 => '31',
            'number_suffix'          => '',
            'box_number'             => '',
            'company'                => 'Test Company',
            'email'                  => 'test@example.com',
            'phone'                  => '0201234567',
        ];

        return [
            'id'                     => self::SHOP_ID,
            'account_id'             => self::ACCOUNT_ID,
            'platform_id'            => 1,
            'name'                   => 'Test Shop',
            'hidden'                 => 0,
            'billing'                => [
                'address'                         => $address + ['person' => 'Test Person'],
                'billing_method'                  => 3,
                'cycle'                           => 'weekly',
                'vat_tariff'                      => 210,
                'vat_type'                        => 'general',
                'iban'                            => '',
                'bic'                             => null,
                'coc'                             => '',
                'vat_number'                      => '',
                'cc_main_email_in_billing_emails' => 1,
            ],
            'return'                 => [
                'address'                                       => $address + ['person' => 'Test Person'],
                'bcc'                                           => 0,
                'contribution'                                  => ['amount' => 0, 'currency' => 'EUR'],
                'email_address_for_tracktrace_return_shipments' => null,
                'from_address_name'                             => 'Test Shop',
                'link_expires_after'                            => 28,
                'send_tracktrace_email_for_return_shipments'    => 0,
                'settle_printerless_return_cost'                => 0,
                'use_custom_description'                        => 0,
                'use_shop_shipment_options'                     => 0,
            ],
            'tracktrace'             => [
                'bcc'                        => 0,
                'delivery_notification'      => 0,
                'email_on_handed_to_courier' => 1,
                'from_address_company'       => 'Test Company',
                'from_address_email'         => 'test@example.com',
                'send_track_trace_emails'    => 0,
            ],
            'general_settings'       => [
                'auto_save_addresses' => 1,
                'carrier'             => 1,
                'label_description'   => null,
                'label_format'        => 'A4',
                'preferred_locale'    => 'nl-NL',
                'reminder_email'      => 0,
                'use_logo_label'      => 0,
                'weight'              => 1000,
            ],
            'shipment_options'       => new stdClass(),
            'delivery_address'       => $address + ['first_name' => 'Test', 'last_name' => 'Person', 'gender' => null],
            'branding'               => [
                'id'                                        => 1,
                'shop_id'                                   => self::SHOP_ID,
                'accent_color'                              => '#0f3932',
                'subdomain'                                 => 'test-shop',
                'use_consumer_portal'                       => false,
                'enable_track_trace'                        => false,
                'enable_returns'                            => false,
                'allow_creating_related_returns'            => false,
                'related_returns_allowed_period'            => 28,
                'related_returns_use_return_contributions'  => false,
                'related_returns_use_shop_shipment_options' => false,
                'banner'                                    => null,
                'logo'                                      => 'logos/12345/67890/logo_email.png',
                'label_logo'                                => 'logos/12345/67890/logo_label.png',
                'created'                                   => '2026-01-01 12:00:00',
                'modified'                                  => '2026-01-01 12:00:00',
            ],
            'return_reason_settings' => [
                'enabled'        => true,
                'mandatory'      => false,
                'return_reasons' => [['name' => 'too_small', 'human' => 'Too small']],
            ],
            'created'                => '2026-01-01 12:00:00',
            'modified'               => '2026-01-01 12:00:00',
        ];
    }
}
