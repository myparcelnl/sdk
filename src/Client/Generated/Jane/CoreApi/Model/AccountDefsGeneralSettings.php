<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model;

class AccountDefsGeneralSettings
{
    /**
     * @var RefTypesIntBoolean|int
     */
    public RefTypesIntBoolean|int $isTest;
    /**
     * @var RefTypesIntBoolean|int
     */
    public RefTypesIntBoolean|int $hasCarrierContract;
    /**
     * @var RefTypesIntBoolean|int
     */
    public RefTypesIntBoolean|int $hasCarrierMailContract;
    /**
     * @var RefTypesIntBoolean|int
     */
    public RefTypesIntBoolean|int $hasCarrierSmallPackageContract;
    /**
     * @var RefTypesIntBoolean|int
     */
    public RefTypesIntBoolean|int $hasCarrierCbsMailboxContract;
    /**
     * @var RefTypesIntBoolean|int
     */
    public RefTypesIntBoolean|int $hasCarrierCbsSmallPackageContract;
    /**
     * @var RefTypesIntBoolean|int
     */
    public RefTypesIntBoolean|int $hasCarrierCbsContract;
    /**
     * @var RefTypesIntBoolean|int
     */
    public RefTypesIntBoolean|int $hasCarrierInternationalPackageContract;
    /**
     * @var RefTypesIntBoolean|int
     */
    public RefTypesIntBoolean|int $hasCarrierCrossdockContract;
    /**
     * @var RefTypesIntBoolean|int
     */
    public RefTypesIntBoolean|int $orderMode;
    /**
     * @var RefTypesIntBoolean|int
     */
    public RefTypesIntBoolean|int $allowPrinterlessReturn;
    /**
     * @var RefTypesIntBoolean|int
     */
    public RefTypesIntBoolean|int $notificationCenter;
    /**
     * @var RefTypesIntBoolean|int
     */
    public RefTypesIntBoolean|int $showCumulioDashboard;
    /**
     * @var RefTypesIntBoolean|int
     */
    public RefTypesIntBoolean|int $showFulfilmentMenuItem;
    /**
     * @var RefTypesIntBoolean|int
     */
    public RefTypesIntBoolean|int $fulfilment;
    /**
     * @var AccountDefsGeneralSettingsOrderSettings
     */
    public AccountDefsGeneralSettingsOrderSettings $orderSettings;
    /**
     * @var RefTypesIntBoolean|int
     */
    public RefTypesIntBoolean|int $affiliateBcc;
    /**
     * @var AccountDefsGeneralSettingsAffiliateFee
     */
    public AccountDefsGeneralSettingsAffiliateFee $affiliateFee;
    /**
     * @var RefTypesIntBoolean|int
     */
    public RefTypesIntBoolean|int $useMfa;
    /**
     * Read-only, derived from the sales channels. Accepted so a fetched account can be sent back as is; the value is ignored.
     *
     * @var RefTypesIntBoolean|int|null
     */
    public RefTypesIntBoolean|int|null $mfaRequired;
    /**
     * Read-only, set by switching the DHL New Business discount. Accepted so a fetched account can be sent back as is; the value is ignored.
     *
     * @var RefTypesIntBoolean|int|null
     */
    public RefTypesIntBoolean|int|null $dhlNewBusinessDiscount;
    /**
     * @var RefTypesIntBoolean|int
     */
    public RefTypesIntBoolean|int $postnlWeightUnitGrams;
    /**
     * @var RefTypesIntBoolean|int
     */
    public RefTypesIntBoolean|int $postnlMailboxInternational;
    /**
     * @var RefTypesIntBoolean|int
     */
    public RefTypesIntBoolean|int $postnlPpa;
    /**
     * @var AccountDefsGeneralSettingsMyReturns|string
     */
    public AccountDefsGeneralSettingsMyReturns|string $myReturns;
}