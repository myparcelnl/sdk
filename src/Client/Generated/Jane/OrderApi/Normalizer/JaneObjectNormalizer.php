<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer;

use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\Normalizer\CheckArray;
use MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class JaneObjectNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    protected $normalizers = [
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\Address::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\AddressNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\CustomsDeclaration::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\CustomsDeclarationNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\CustomsDeclarationGroupsItem::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\CustomsDeclarationGroupsItemNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\CustomsDeclarationGroupsItemTotalWeight::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\CustomsDeclarationGroupsItemTotalWeightNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\CustomsDeclarationTotalWeight::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\CustomsDeclarationTotalWeightNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\CustomsDeclarationResponse::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\CustomsDeclarationResponseNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\CustomsDeclarationResponseGroupsItem::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\CustomsDeclarationResponseGroupsItemNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\CustomsDeclarationResponseGroupsItemTotalWeight::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\CustomsDeclarationResponseGroupsItemTotalWeightNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\CustomsDeclarationResponseTotalWeight::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\CustomsDeclarationResponseTotalWeightNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\DeliveryOptionsInput::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\DeliveryOptionsInputNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\DeliveryOptionsInputNotifyOnDelivery::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\DeliveryOptionsInputNotifyOnDeliveryNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\DeliveryOptionsInputPreferredDate::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\DeliveryOptionsInputPreferredDateNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\DeliveryOptionsOutput::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\DeliveryOptionsOutputNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\DeliveryOptionsOutputNotifyOnDelivery::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\DeliveryOptionsOutputNotifyOnDeliveryNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\DeliveryOptionsOutputPreferredDate::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\DeliveryOptionsOutputPreferredDateNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\DeliveryInput::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\DeliveryInputNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\DeliveryOutput::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\DeliveryOutputNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\DropOff::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\DropOffNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\Money::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\MoneyNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PackageStatusAnyOf0::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageStatusAnyOf0Normalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PackageStatusAnyOf1::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageStatusAnyOf1Normalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PackageStatusAnyOf2::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageStatusAnyOf2Normalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PackageStatusAnyOf3::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageStatusAnyOf3Normalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PackageStatusAnyOf4::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageStatusAnyOf4Normalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PackageStatusAnyOf5::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageStatusAnyOf5Normalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PackageStatusAnyOf6::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageStatusAnyOf6Normalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PackageStatusAnyOf7::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageStatusAnyOf7Normalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PackageStatusAnyOf8::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageStatusAnyOf8Normalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PackageStatusAnyOf9::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageStatusAnyOf9Normalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PackageStatusAnyOf10::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageStatusAnyOf10Normalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PackageStatusAnyOf11::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageStatusAnyOf11Normalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PackageStatusAnyOf12::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageStatusAnyOf12Normalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PackageStatusAnyOf13::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageStatusAnyOf13Normalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PhysicalProperties::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PhysicalPropertiesNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PhysicalPropertiesHeight::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PhysicalPropertiesHeightNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PhysicalPropertiesLength::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PhysicalPropertiesLengthNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PhysicalPropertiesWeight::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PhysicalPropertiesWeightNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PhysicalPropertiesWidth::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PhysicalPropertiesWidthNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PhysicalPropertiesWeightRequired::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PhysicalPropertiesWeightRequiredNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PhysicalPropertiesWeightRequiredHeight::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PhysicalPropertiesWeightRequiredHeightNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PhysicalPropertiesWeightRequiredLength::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PhysicalPropertiesWeightRequiredLengthNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PhysicalPropertiesWeightRequiredWeight::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PhysicalPropertiesWeightRequiredWeightNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PhysicalPropertiesWeightRequiredWidth::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PhysicalPropertiesWeightRequiredWidthNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsCommonInput::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonInputNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsCommonInputAdditionalInsurance::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonInputAdditionalInsuranceNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsCommonInputDeliverAtPostalPoint::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonInputDeliverAtPostalPointNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsCommonInputFreshFood::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonInputFreshFoodNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsCommonInputFrozen::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonInputFrozenNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsCommonInputHideSender::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonInputHideSenderNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsCommonInputIncoterms::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonInputIncotermsNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsCommonInputInsurance::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonInputInsuranceNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsCommonInputNoTracking::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonInputNoTrackingNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsCommonInputOversizedPackage::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonInputOversizedPackageNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsCommonInputPrintReturnLabelAtDropOff::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonInputPrintReturnLabelAtDropOffNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsCommonInputPriorityDelivery::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonInputPriorityDeliveryNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsCommonInputRecipientOnlyDelivery::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonInputRecipientOnlyDeliveryNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsCommonInputRequiresAgeVerification::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonInputRequiresAgeVerificationNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsCommonInputRequiresCashOnDelivery::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonInputRequiresCashOnDeliveryNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsCommonInputRequiresReceiptCode::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonInputRequiresReceiptCodeNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsCommonInputRequiresSignature::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonInputRequiresSignatureNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsCommonInputReturnContributionFee::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonInputReturnContributionFeeNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsCommonInputReturnOnFirstFailedDelivery::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonInputReturnOnFirstFailedDeliveryNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsCommonInputSameDayDelivery::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonInputSameDayDeliveryNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsCommonInputSaturdayDelivery::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonInputSaturdayDeliveryNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsCommonInputScheduledCollection::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonInputScheduledCollectionNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsCommonOutput::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonOutputNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsCommonOutputAdditionalInsurance::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonOutputAdditionalInsuranceNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsCommonOutputDeliverAtPostalPoint::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonOutputDeliverAtPostalPointNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsCommonOutputFreshFood::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonOutputFreshFoodNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsCommonOutputFrozen::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonOutputFrozenNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsCommonOutputHideSender::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonOutputHideSenderNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsCommonOutputIncoterms::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonOutputIncotermsNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsCommonOutputInsurance::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonOutputInsuranceNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsCommonOutputNoTracking::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonOutputNoTrackingNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsCommonOutputOversizedPackage::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonOutputOversizedPackageNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsCommonOutputPrintReturnLabelAtDropOff::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonOutputPrintReturnLabelAtDropOffNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsCommonOutputPriorityDelivery::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonOutputPriorityDeliveryNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsCommonOutputRecipientOnlyDelivery::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonOutputRecipientOnlyDeliveryNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsCommonOutputRequiresAgeVerification::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonOutputRequiresAgeVerificationNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsCommonOutputRequiresCashOnDelivery::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonOutputRequiresCashOnDeliveryNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsCommonOutputRequiresReceiptCode::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonOutputRequiresReceiptCodeNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsCommonOutputRequiresSignature::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonOutputRequiresSignatureNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsCommonOutputReturnContributionFee::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonOutputReturnContributionFeeNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsCommonOutputReturnOnFirstFailedDelivery::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonOutputReturnOnFirstFailedDeliveryNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsCommonOutputSameDayDelivery::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonOutputSameDayDeliveryNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsCommonOutputSaturdayDelivery::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonOutputSaturdayDeliveryNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsCommonOutputScheduledCollection::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonOutputScheduledCollectionNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsPackage::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsPackageNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsPackageCustomLabelText::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsPackageCustomLabelTextNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsInput::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsInputNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsInputAdditionalInsurance::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsInputAdditionalInsuranceNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsInputDeliverAtPostalPoint::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsInputDeliverAtPostalPointNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsInputFreshFood::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsInputFreshFoodNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsInputFrozen::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsInputFrozenNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsInputHideSender::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsInputHideSenderNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsInputIncoterms::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsInputIncotermsNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsInputInsurance::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsInputInsuranceNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsInputNoTracking::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsInputNoTrackingNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsInputOversizedPackage::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsInputOversizedPackageNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsInputPrintReturnLabelAtDropOff::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsInputPrintReturnLabelAtDropOffNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsInputPriorityDelivery::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsInputPriorityDeliveryNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsInputRecipientOnlyDelivery::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsInputRecipientOnlyDeliveryNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsInputRequiresAgeVerification::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsInputRequiresAgeVerificationNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsInputRequiresCashOnDelivery::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsInputRequiresCashOnDeliveryNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsInputRequiresReceiptCode::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsInputRequiresReceiptCodeNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsInputRequiresSignature::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsInputRequiresSignatureNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsInputReturnContributionFee::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsInputReturnContributionFeeNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsInputReturnOnFirstFailedDelivery::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsInputReturnOnFirstFailedDeliveryNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsInputSameDayDelivery::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsInputSameDayDeliveryNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsInputSaturdayDelivery::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsInputSaturdayDeliveryNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsInputScheduledCollection::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsInputScheduledCollectionNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsInputCustomLabelText::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsInputCustomLabelTextNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsOutput::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsOutputNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsOutputAdditionalInsurance::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsOutputAdditionalInsuranceNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsOutputDeliverAtPostalPoint::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsOutputDeliverAtPostalPointNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsOutputFreshFood::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsOutputFreshFoodNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsOutputFrozen::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsOutputFrozenNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsOutputHideSender::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsOutputHideSenderNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsOutputIncoterms::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsOutputIncotermsNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsOutputInsurance::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsOutputInsuranceNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsOutputNoTracking::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsOutputNoTrackingNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsOutputOversizedPackage::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsOutputOversizedPackageNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsOutputPrintReturnLabelAtDropOff::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsOutputPrintReturnLabelAtDropOffNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsOutputPriorityDelivery::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsOutputPriorityDeliveryNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsOutputRecipientOnlyDelivery::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsOutputRecipientOnlyDeliveryNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsOutputRequiresAgeVerification::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsOutputRequiresAgeVerificationNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsOutputRequiresCashOnDelivery::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsOutputRequiresCashOnDeliveryNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsOutputRequiresReceiptCode::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsOutputRequiresReceiptCodeNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsOutputRequiresSignature::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsOutputRequiresSignatureNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsOutputReturnContributionFee::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsOutputReturnContributionFeeNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsOutputReturnOnFirstFailedDelivery::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsOutputReturnOnFirstFailedDeliveryNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsOutputSameDayDelivery::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsOutputSameDayDeliveryNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsOutputSaturdayDelivery::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsOutputSaturdayDeliveryNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsOutputScheduledCollection::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsOutputScheduledCollectionNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentOptionsOutputCustomLabelText::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsOutputCustomLabelTextNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ContactBusiness::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ContactBusinessNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ContactPrivate::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ContactPrivateNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ContactMultiEmailBusiness::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ContactMultiEmailBusinessNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ContactMultiEmailPrivate::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ContactMultiEmailPrivateNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\BillingDetails::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\BillingDetailsNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ExternalReferenceEcommercePlatform::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ExternalReferenceEcommercePlatformNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ExternalReferenceSalesChannel::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ExternalReferenceSalesChannelNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ExternalReferencesSalesChannel::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ExternalReferencesSalesChannelNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ExternalReferencesMyParcelShop::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ExternalReferencesMyParcelShopNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ExternalReferencesImport::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ExternalReferencesImportNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\LineExternalReference::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\LineExternalReferenceNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\LabelWithBarcode::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\LabelWithBarcodeNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\LabelWithoutBarcode::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\LabelWithoutBarcodeNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\NoteFromImported::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\NoteFromImportedNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\NoteFromPrincipal::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\NoteFromPrincipalNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PickupAnyOf0::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PickupAnyOf0Normalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PickupAnyOf0Location::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PickupAnyOf0LocationNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PickupAnyOf1::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PickupAnyOf1Normalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PickupAnyOf1Location::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PickupAnyOf1LocationNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PickupAnyOf2::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PickupAnyOf2Normalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PickupAnyOf2Location::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PickupAnyOf2LocationNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentRequest::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentRequestNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentRequestRecipient::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentRequestRecipientNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentRequestRecipientContactOneOf0::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentRequestRecipientContactOneOf0Normalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentRequestSender::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentRequestSenderNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\Shipment::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentRecipient::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentRecipientNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentMulticollo::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentMulticolloNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentSender::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentSenderNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentIntentRequest::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentIntentRequestNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentIntentRequestRecipient::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentIntentRequestRecipientNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentIntentRequestRecipientContactOneOf0::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentIntentRequestRecipientContactOneOf0Normalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentIntentRequestSender::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentIntentRequestSenderNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentIntentResponse::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentIntentResponseNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentIntentResponsePackagesItem::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentIntentResponsePackagesItemNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentIntentResponsePackagesItemCustomsDeclaration::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentIntentResponsePackagesItemCustomsDeclarationNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentIntentResponsePackagesItemCustomsDeclarationGroupsItem::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentIntentResponsePackagesItemCustomsDeclarationGroupsItemNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentIntentResponsePackagesItemCustomsDeclarationGroupsItemTotalWeight::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentIntentResponsePackagesItemCustomsDeclarationGroupsItemTotalWeightNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentIntentResponsePackagesItemCustomsDeclarationTotalWeight::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentIntentResponsePackagesItemCustomsDeclarationTotalWeightNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentIntentResponsePackagesItemLinesItem::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentIntentResponsePackagesItemLinesItemNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentIntentResponseShipment::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentIntentResponseShipmentNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentIntentResponseShipmentRecipient::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentIntentResponseShipmentRecipientNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentIntentResponseShipmentSender::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentIntentResponseShipmentSenderNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PackageShipmentIntentResponse::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageShipmentIntentResponseNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PackageShipmentIntentResponseRecipient::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageShipmentIntentResponseRecipientNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PackageShipmentIntentResponseSender::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageShipmentIntentResponseSenderNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PackageShipmentIntentResponseCustomsDeclaration::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageShipmentIntentResponseCustomsDeclarationNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PackageShipmentIntentResponseCustomsDeclarationGroupsItem::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageShipmentIntentResponseCustomsDeclarationGroupsItemNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PackageShipmentIntentResponseCustomsDeclarationGroupsItemTotalWeight::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageShipmentIntentResponseCustomsDeclarationGroupsItemTotalWeightNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PackageShipmentIntentResponseCustomsDeclarationTotalWeight::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageShipmentIntentResponseCustomsDeclarationTotalWeightNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\Line::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\LineNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\LineProduct::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\LineProductNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PackageCommon::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageCommonNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PackageRequest::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageRequestNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PackageRequestLinesItem::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageRequestLinesItemNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PackageResponse::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageResponseNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PackageResponseLinesItem::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageResponseLinesItemNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShippablePackage::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShippablePackageNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShippablePackageShipment::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShippablePackageShipmentNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShippablePackageShipmentRecipient::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShippablePackageShipmentRecipientNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShippablePackageShipmentRecipientContactOneOf0::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShippablePackageShipmentRecipientContactOneOf0Normalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShippablePackageShipmentSender::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShippablePackageShipmentSenderNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShippingCustomsDeclarationResponse::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShippingCustomsDeclarationResponseNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShippingCustomsDeclarationResponseTotalWeight::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShippingCustomsDeclarationResponseTotalWeightNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\Shipping::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShippingNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShippingRecipient::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShippingRecipientNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\CreateOrderFromShippablePackagesAnyOf0::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\CreateOrderFromShippablePackagesAnyOf0Normalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\CreateOrderFromShippablePackagesAnyOf1::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\CreateOrderFromShippablePackagesAnyOf1Normalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\CreateOrderFromShippablePackagesAnyOf1Multicollo::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\CreateOrderFromShippablePackagesAnyOf1MulticolloNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\CreateOrderFromShippablePackagesAnyOf1MulticolloShipment::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\CreateOrderFromShippablePackagesAnyOf1MulticolloShipmentNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\CreateOrderFromShippablePackagesAnyOf1MulticolloShipmentRecipient::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\CreateOrderFromShippablePackagesAnyOf1MulticolloShipmentRecipientNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\CreateOrderFromShippablePackagesAnyOf1MulticolloShipmentRecipientContactOneOf0::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\CreateOrderFromShippablePackagesAnyOf1MulticolloShipmentRecipientContactOneOf0Normalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\CreateOrderFromShippablePackagesAnyOf1MulticolloShipmentSender::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\CreateOrderFromShippablePackagesAnyOf1MulticolloShipmentSenderNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\AddPackages::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\AddPackagesNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PreparePackagesForShipmentPackage::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PreparePackagesForShipmentPackageNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PreparePackagesForShipmentAnyOf0::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PreparePackagesForShipmentAnyOf0Normalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PreparePackagesForShipmentAnyOf1::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PreparePackagesForShipmentAnyOf1Normalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipPackages::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipPackagesNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PutShipmentIntents::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PutShipmentIntentsNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PutShipmentIntentsShipmentIntentsItem::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PutShipmentIntentsShipmentIntentsItemNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PutShipmentIntentsShipmentIntentsItemPackagesItem::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PutShipmentIntentsShipmentIntentsItemPackagesItemNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PutShipmentIntentsShipmentIntentsItemPackagesItemCustomsDeclaration::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PutShipmentIntentsShipmentIntentsItemPackagesItemCustomsDeclarationNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PutShipmentIntentsShipmentIntentsItemPackagesItemCustomsDeclarationGroupsItem::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PutShipmentIntentsShipmentIntentsItemPackagesItemCustomsDeclarationGroupsItemNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PutShipmentIntentsShipmentIntentsItemPackagesItemCustomsDeclarationGroupsItemTotalWeight::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PutShipmentIntentsShipmentIntentsItemPackagesItemCustomsDeclarationGroupsItemTotalWeightNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PutShipmentIntentsShipmentIntentsItemPackagesItemCustomsDeclarationTotalWeight::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PutShipmentIntentsShipmentIntentsItemPackagesItemCustomsDeclarationTotalWeightNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PutShipmentIntentsShipmentIntentsItemPackagesItemLinesItem::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PutShipmentIntentsShipmentIntentsItemPackagesItemLinesItemNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PutShipmentIntentsShipmentIntentsItemShipment::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PutShipmentIntentsShipmentIntentsItemShipmentNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PutShipmentIntentsShipmentIntentsItemShipmentRecipient::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PutShipmentIntentsShipmentIntentsItemShipmentRecipientNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PutShipmentIntentsShipmentIntentsItemShipmentRecipientContactOneOf0::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PutShipmentIntentsShipmentIntentsItemShipmentRecipientContactOneOf0Normalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\PutShipmentIntentsShipmentIntentsItemShipmentSender::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PutShipmentIntentsShipmentIntentsItemShipmentSenderNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\Order::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\OrderNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\OrderRules::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\OrderRulesNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\OrderRulesSetShippingPreferences::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\OrderRulesSetShippingPreferencesNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\OrderRulesSetShippingPreferencesPathItemAnyOf0::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\OrderRulesSetShippingPreferencesPathItemAnyOf0Normalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\OrderRulesSetShippingPreferencesPathItemAnyOf1::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\OrderRulesSetShippingPreferencesPathItemAnyOf1Normalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\OrderRulesSetShippingPreferencesPathItemAnyOf1ConditionAnyOf0::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\OrderRulesSetShippingPreferencesPathItemAnyOf1ConditionAnyOf0Normalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\OrderRulesSetShippingPreferencesPathItemAnyOf1ConditionAnyOf1::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\OrderRulesSetShippingPreferencesPathItemAnyOf1ConditionAnyOf1Normalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\SseOrderEventMessageOneOf0::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\SseOrderEventMessageOneOf0Normalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\SseOrderEventMessageOneOf1::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\SseOrderEventMessageOneOf1Normalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\SseOrderEventMessageOneOf2::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\SseOrderEventMessageOneOf2Normalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\SseOrderEventMessageOneOf3::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\SseOrderEventMessageOneOf3Normalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\SseOrderEventMessageOneOf4::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\SseOrderEventMessageOneOf4Normalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ProductToCreate::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ProductToCreateNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ProductToCreateDescriptionsItem::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ProductToCreateDescriptionsItemNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ProductToCreateFulfilment::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ProductToCreateFulfilmentNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ProductToCreateSalesPrice::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ProductToCreateSalesPriceNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\OrderLineToCreate::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\OrderLineToCreateNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\OrderToCreate::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\OrderToCreateNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\OrderToCreateBillingDetails::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\OrderToCreateBillingDetailsNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\OrderToCreateShipping::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\OrderToCreateShippingNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\OrderToCreateShippingRecipient::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\OrderToCreateShippingRecipientNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ProblemDetailsClient::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ProblemDetailsClientNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ProblemDetailsClientErrorsItem::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ProblemDetailsClientErrorsItemNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ProblemDetailsInternalServerError::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ProblemDetailsInternalServerErrorNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ProblemDetailsInvalidRequestSyntax::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ProblemDetailsInvalidRequestSyntaxNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ProblemDetailsInvalidRequestSyntaxErrorsItem::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ProblemDetailsInvalidRequestSyntaxErrorsItemNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ProblemDetailsNotFound::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ProblemDetailsNotFoundNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ProblemDetailsUnsupportedMediaType::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ProblemDetailsUnsupportedMediaTypeNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\UnauthorizedResponse::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\UnauthorizedResponseNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\CommandResponseAdditiveCollectionBodyItemAnyOf0::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\CommandResponseAdditiveCollectionBodyItemAnyOf0Normalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\CommandResponseCreationalBodyItemAnyOf0::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\CommandResponseCreationalBodyItemAnyOf0Normalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\CommandResponseMutatingBodyItemAnyOf0::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\CommandResponseMutatingBodyItemAnyOf0Normalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\AddNotePostBodyItem::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\AddNotePostBodyItemNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\AssignToUserPostBodyItem::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\AssignToUserPostBodyItemNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\CancelPostBodyItem::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\CancelPostBodyItemNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\CreatePostResponse202::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\CreatePostResponse202Normalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\CreatePostResponse202ResultsItemAnyOf0::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\CreatePostResponse202ResultsItemAnyOf0Normalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\CreatePostResponse202ResultsItemAnyOf1::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\CreatePostResponse202ResultsItemAnyOf1Normalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\CreatePostResponse202ResultsItemAnyOf1ErrorsItem::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\CreatePostResponse202ResultsItemAnyOf1ErrorsItemNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ShipmentIntentsPutResponse200ItemAnyOf0::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentIntentsPutResponse200ItemAnyOf0Normalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\UnpreparePackagesForShipmentPostBodyItem::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\UnpreparePackagesForShipmentPostBodyItemNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\EditNotePostBodyItem::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\EditNotePostBodyItemNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\ImportPostBodyItem::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ImportPostBodyItemNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\OrdersGetResponse200::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\OrdersGetResponse200Normalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\OrdersGetResponse200Total::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\OrdersGetResponse200TotalNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\OrdersGetResponse200Aggregations::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\OrdersGetResponse200AggregationsNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\OrdersGetResponse200AggregationsStatusItem::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\OrdersGetResponse200AggregationsStatusItemNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\RemoveNotesPostBodyItem::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\RemoveNotesPostBodyItemNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\UnassignFromUserPostBodyItem::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\UnassignFromUserPostBodyItemNormalizer::class,
        
        \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Model\EvaluateRulesPostBodyItem::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\EvaluateRulesPostBodyItemNormalizer::class,
        
        \Jane\Component\JsonSchemaRuntime\Reference::class => \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\Normalizer\ReferenceNormalizer::class,
    ], $normalizersCache = [];
    public function setNormalizer(NormalizerInterface $normalizer): void
    {
        $this->normalizer = $normalizer;
        $this->normalizersCache = [];
    }
    public function setDenormalizer(DenormalizerInterface $denormalizer): void
    {
        $this->denormalizer = $denormalizer;
        $this->normalizersCache = [];
    }
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return array_key_exists($type, $this->normalizers);
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && array_key_exists(get_class($data), $this->normalizers);
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $normalizerClass = $this->normalizers[get_class($data)];
        $normalizer = $this->getNormalizer($normalizerClass);
        return $normalizer->normalize($data, $format, $context);
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $denormalizerClass = $this->normalizers[$type];
        $denormalizer = $this->getNormalizer($denormalizerClass);
        return $denormalizer->denormalize($data, $type, $format, $context);
    }
    private function getNormalizer(string $normalizerClass)
    {
        return $this->normalizersCache[$normalizerClass] ?? $this->initNormalizer($normalizerClass);
    }
    private function initNormalizer(string $normalizerClass)
    {
        $normalizer = match ($normalizerClass) {
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\AddressNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\AddressNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\CustomsDeclarationNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\CustomsDeclarationNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\CustomsDeclarationGroupsItemNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\CustomsDeclarationGroupsItemNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\CustomsDeclarationGroupsItemTotalWeightNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\CustomsDeclarationGroupsItemTotalWeightNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\CustomsDeclarationTotalWeightNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\CustomsDeclarationTotalWeightNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\CustomsDeclarationResponseNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\CustomsDeclarationResponseNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\CustomsDeclarationResponseGroupsItemNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\CustomsDeclarationResponseGroupsItemNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\CustomsDeclarationResponseGroupsItemTotalWeightNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\CustomsDeclarationResponseGroupsItemTotalWeightNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\CustomsDeclarationResponseTotalWeightNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\CustomsDeclarationResponseTotalWeightNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\DeliveryOptionsInputNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\DeliveryOptionsInputNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\DeliveryOptionsInputNotifyOnDeliveryNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\DeliveryOptionsInputNotifyOnDeliveryNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\DeliveryOptionsInputPreferredDateNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\DeliveryOptionsInputPreferredDateNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\DeliveryOptionsOutputNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\DeliveryOptionsOutputNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\DeliveryOptionsOutputNotifyOnDeliveryNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\DeliveryOptionsOutputNotifyOnDeliveryNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\DeliveryOptionsOutputPreferredDateNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\DeliveryOptionsOutputPreferredDateNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\DeliveryInputNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\DeliveryInputNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\DeliveryOutputNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\DeliveryOutputNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\DropOffNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\DropOffNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\MoneyNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\MoneyNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageStatusAnyOf0Normalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageStatusAnyOf0Normalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageStatusAnyOf1Normalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageStatusAnyOf1Normalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageStatusAnyOf2Normalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageStatusAnyOf2Normalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageStatusAnyOf3Normalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageStatusAnyOf3Normalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageStatusAnyOf4Normalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageStatusAnyOf4Normalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageStatusAnyOf5Normalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageStatusAnyOf5Normalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageStatusAnyOf6Normalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageStatusAnyOf6Normalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageStatusAnyOf7Normalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageStatusAnyOf7Normalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageStatusAnyOf8Normalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageStatusAnyOf8Normalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageStatusAnyOf9Normalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageStatusAnyOf9Normalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageStatusAnyOf10Normalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageStatusAnyOf10Normalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageStatusAnyOf11Normalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageStatusAnyOf11Normalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageStatusAnyOf12Normalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageStatusAnyOf12Normalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageStatusAnyOf13Normalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageStatusAnyOf13Normalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PhysicalPropertiesNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PhysicalPropertiesNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PhysicalPropertiesHeightNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PhysicalPropertiesHeightNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PhysicalPropertiesLengthNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PhysicalPropertiesLengthNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PhysicalPropertiesWeightNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PhysicalPropertiesWeightNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PhysicalPropertiesWidthNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PhysicalPropertiesWidthNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PhysicalPropertiesWeightRequiredNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PhysicalPropertiesWeightRequiredNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PhysicalPropertiesWeightRequiredHeightNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PhysicalPropertiesWeightRequiredHeightNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PhysicalPropertiesWeightRequiredLengthNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PhysicalPropertiesWeightRequiredLengthNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PhysicalPropertiesWeightRequiredWeightNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PhysicalPropertiesWeightRequiredWeightNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PhysicalPropertiesWeightRequiredWidthNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PhysicalPropertiesWeightRequiredWidthNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonInputNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonInputNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonInputAdditionalInsuranceNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonInputAdditionalInsuranceNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonInputDeliverAtPostalPointNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonInputDeliverAtPostalPointNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonInputFreshFoodNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonInputFreshFoodNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonInputFrozenNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonInputFrozenNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonInputHideSenderNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonInputHideSenderNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonInputIncotermsNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonInputIncotermsNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonInputInsuranceNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonInputInsuranceNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonInputNoTrackingNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonInputNoTrackingNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonInputOversizedPackageNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonInputOversizedPackageNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonInputPrintReturnLabelAtDropOffNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonInputPrintReturnLabelAtDropOffNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonInputPriorityDeliveryNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonInputPriorityDeliveryNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonInputRecipientOnlyDeliveryNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonInputRecipientOnlyDeliveryNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonInputRequiresAgeVerificationNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonInputRequiresAgeVerificationNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonInputRequiresCashOnDeliveryNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonInputRequiresCashOnDeliveryNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonInputRequiresReceiptCodeNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonInputRequiresReceiptCodeNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonInputRequiresSignatureNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonInputRequiresSignatureNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonInputReturnContributionFeeNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonInputReturnContributionFeeNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonInputReturnOnFirstFailedDeliveryNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonInputReturnOnFirstFailedDeliveryNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonInputSameDayDeliveryNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonInputSameDayDeliveryNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonInputSaturdayDeliveryNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonInputSaturdayDeliveryNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonInputScheduledCollectionNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonInputScheduledCollectionNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonOutputNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonOutputNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonOutputAdditionalInsuranceNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonOutputAdditionalInsuranceNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonOutputDeliverAtPostalPointNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonOutputDeliverAtPostalPointNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonOutputFreshFoodNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonOutputFreshFoodNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonOutputFrozenNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonOutputFrozenNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonOutputHideSenderNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonOutputHideSenderNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonOutputIncotermsNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonOutputIncotermsNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonOutputInsuranceNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonOutputInsuranceNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonOutputNoTrackingNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonOutputNoTrackingNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonOutputOversizedPackageNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonOutputOversizedPackageNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonOutputPrintReturnLabelAtDropOffNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonOutputPrintReturnLabelAtDropOffNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonOutputPriorityDeliveryNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonOutputPriorityDeliveryNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonOutputRecipientOnlyDeliveryNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonOutputRecipientOnlyDeliveryNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonOutputRequiresAgeVerificationNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonOutputRequiresAgeVerificationNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonOutputRequiresCashOnDeliveryNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonOutputRequiresCashOnDeliveryNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonOutputRequiresReceiptCodeNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonOutputRequiresReceiptCodeNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonOutputRequiresSignatureNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonOutputRequiresSignatureNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonOutputReturnContributionFeeNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonOutputReturnContributionFeeNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonOutputReturnOnFirstFailedDeliveryNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonOutputReturnOnFirstFailedDeliveryNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonOutputSameDayDeliveryNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonOutputSameDayDeliveryNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonOutputSaturdayDeliveryNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonOutputSaturdayDeliveryNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonOutputScheduledCollectionNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsCommonOutputScheduledCollectionNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsPackageNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsPackageNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsPackageCustomLabelTextNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsPackageCustomLabelTextNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsInputNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsInputNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsInputAdditionalInsuranceNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsInputAdditionalInsuranceNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsInputDeliverAtPostalPointNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsInputDeliverAtPostalPointNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsInputFreshFoodNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsInputFreshFoodNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsInputFrozenNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsInputFrozenNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsInputHideSenderNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsInputHideSenderNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsInputIncotermsNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsInputIncotermsNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsInputInsuranceNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsInputInsuranceNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsInputNoTrackingNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsInputNoTrackingNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsInputOversizedPackageNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsInputOversizedPackageNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsInputPrintReturnLabelAtDropOffNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsInputPrintReturnLabelAtDropOffNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsInputPriorityDeliveryNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsInputPriorityDeliveryNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsInputRecipientOnlyDeliveryNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsInputRecipientOnlyDeliveryNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsInputRequiresAgeVerificationNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsInputRequiresAgeVerificationNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsInputRequiresCashOnDeliveryNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsInputRequiresCashOnDeliveryNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsInputRequiresReceiptCodeNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsInputRequiresReceiptCodeNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsInputRequiresSignatureNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsInputRequiresSignatureNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsInputReturnContributionFeeNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsInputReturnContributionFeeNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsInputReturnOnFirstFailedDeliveryNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsInputReturnOnFirstFailedDeliveryNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsInputSameDayDeliveryNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsInputSameDayDeliveryNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsInputSaturdayDeliveryNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsInputSaturdayDeliveryNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsInputScheduledCollectionNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsInputScheduledCollectionNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsInputCustomLabelTextNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsInputCustomLabelTextNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsOutputNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsOutputNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsOutputAdditionalInsuranceNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsOutputAdditionalInsuranceNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsOutputDeliverAtPostalPointNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsOutputDeliverAtPostalPointNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsOutputFreshFoodNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsOutputFreshFoodNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsOutputFrozenNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsOutputFrozenNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsOutputHideSenderNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsOutputHideSenderNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsOutputIncotermsNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsOutputIncotermsNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsOutputInsuranceNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsOutputInsuranceNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsOutputNoTrackingNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsOutputNoTrackingNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsOutputOversizedPackageNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsOutputOversizedPackageNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsOutputPrintReturnLabelAtDropOffNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsOutputPrintReturnLabelAtDropOffNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsOutputPriorityDeliveryNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsOutputPriorityDeliveryNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsOutputRecipientOnlyDeliveryNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsOutputRecipientOnlyDeliveryNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsOutputRequiresAgeVerificationNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsOutputRequiresAgeVerificationNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsOutputRequiresCashOnDeliveryNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsOutputRequiresCashOnDeliveryNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsOutputRequiresReceiptCodeNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsOutputRequiresReceiptCodeNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsOutputRequiresSignatureNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsOutputRequiresSignatureNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsOutputReturnContributionFeeNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsOutputReturnContributionFeeNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsOutputReturnOnFirstFailedDeliveryNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsOutputReturnOnFirstFailedDeliveryNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsOutputSameDayDeliveryNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsOutputSameDayDeliveryNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsOutputSaturdayDeliveryNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsOutputSaturdayDeliveryNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsOutputScheduledCollectionNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsOutputScheduledCollectionNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsOutputCustomLabelTextNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentOptionsOutputCustomLabelTextNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ContactBusinessNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ContactBusinessNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ContactPrivateNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ContactPrivateNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ContactMultiEmailBusinessNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ContactMultiEmailBusinessNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ContactMultiEmailPrivateNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ContactMultiEmailPrivateNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\BillingDetailsNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\BillingDetailsNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ExternalReferenceEcommercePlatformNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ExternalReferenceEcommercePlatformNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ExternalReferenceSalesChannelNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ExternalReferenceSalesChannelNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ExternalReferencesSalesChannelNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ExternalReferencesSalesChannelNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ExternalReferencesMyParcelShopNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ExternalReferencesMyParcelShopNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ExternalReferencesImportNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ExternalReferencesImportNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\LineExternalReferenceNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\LineExternalReferenceNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\LabelWithBarcodeNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\LabelWithBarcodeNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\LabelWithoutBarcodeNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\LabelWithoutBarcodeNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\NoteFromImportedNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\NoteFromImportedNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\NoteFromPrincipalNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\NoteFromPrincipalNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PickupAnyOf0Normalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PickupAnyOf0Normalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PickupAnyOf0LocationNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PickupAnyOf0LocationNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PickupAnyOf1Normalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PickupAnyOf1Normalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PickupAnyOf1LocationNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PickupAnyOf1LocationNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PickupAnyOf2Normalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PickupAnyOf2Normalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PickupAnyOf2LocationNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PickupAnyOf2LocationNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentRequestNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentRequestNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentRequestRecipientNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentRequestRecipientNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentRequestRecipientContactOneOf0Normalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentRequestRecipientContactOneOf0Normalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentRequestSenderNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentRequestSenderNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentRecipientNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentRecipientNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentMulticolloNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentMulticolloNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentSenderNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentSenderNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentIntentRequestNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentIntentRequestNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentIntentRequestRecipientNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentIntentRequestRecipientNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentIntentRequestRecipientContactOneOf0Normalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentIntentRequestRecipientContactOneOf0Normalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentIntentRequestSenderNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentIntentRequestSenderNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentIntentResponseNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentIntentResponseNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentIntentResponsePackagesItemNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentIntentResponsePackagesItemNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentIntentResponsePackagesItemCustomsDeclarationNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentIntentResponsePackagesItemCustomsDeclarationNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentIntentResponsePackagesItemCustomsDeclarationGroupsItemNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentIntentResponsePackagesItemCustomsDeclarationGroupsItemNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentIntentResponsePackagesItemCustomsDeclarationGroupsItemTotalWeightNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentIntentResponsePackagesItemCustomsDeclarationGroupsItemTotalWeightNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentIntentResponsePackagesItemCustomsDeclarationTotalWeightNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentIntentResponsePackagesItemCustomsDeclarationTotalWeightNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentIntentResponsePackagesItemLinesItemNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentIntentResponsePackagesItemLinesItemNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentIntentResponseShipmentNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentIntentResponseShipmentNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentIntentResponseShipmentRecipientNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentIntentResponseShipmentRecipientNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentIntentResponseShipmentSenderNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentIntentResponseShipmentSenderNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageShipmentIntentResponseNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageShipmentIntentResponseNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageShipmentIntentResponseRecipientNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageShipmentIntentResponseRecipientNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageShipmentIntentResponseSenderNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageShipmentIntentResponseSenderNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageShipmentIntentResponseCustomsDeclarationNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageShipmentIntentResponseCustomsDeclarationNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageShipmentIntentResponseCustomsDeclarationGroupsItemNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageShipmentIntentResponseCustomsDeclarationGroupsItemNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageShipmentIntentResponseCustomsDeclarationGroupsItemTotalWeightNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageShipmentIntentResponseCustomsDeclarationGroupsItemTotalWeightNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageShipmentIntentResponseCustomsDeclarationTotalWeightNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageShipmentIntentResponseCustomsDeclarationTotalWeightNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\LineNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\LineNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\LineProductNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\LineProductNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageCommonNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageCommonNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageRequestNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageRequestNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageRequestLinesItemNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageRequestLinesItemNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageResponseNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageResponseNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageResponseLinesItemNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PackageResponseLinesItemNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShippablePackageNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShippablePackageNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShippablePackageShipmentNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShippablePackageShipmentNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShippablePackageShipmentRecipientNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShippablePackageShipmentRecipientNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShippablePackageShipmentRecipientContactOneOf0Normalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShippablePackageShipmentRecipientContactOneOf0Normalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShippablePackageShipmentSenderNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShippablePackageShipmentSenderNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShippingCustomsDeclarationResponseNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShippingCustomsDeclarationResponseNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShippingCustomsDeclarationResponseTotalWeightNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShippingCustomsDeclarationResponseTotalWeightNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShippingNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShippingNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShippingRecipientNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShippingRecipientNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\CreateOrderFromShippablePackagesAnyOf0Normalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\CreateOrderFromShippablePackagesAnyOf0Normalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\CreateOrderFromShippablePackagesAnyOf1Normalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\CreateOrderFromShippablePackagesAnyOf1Normalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\CreateOrderFromShippablePackagesAnyOf1MulticolloNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\CreateOrderFromShippablePackagesAnyOf1MulticolloNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\CreateOrderFromShippablePackagesAnyOf1MulticolloShipmentNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\CreateOrderFromShippablePackagesAnyOf1MulticolloShipmentNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\CreateOrderFromShippablePackagesAnyOf1MulticolloShipmentRecipientNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\CreateOrderFromShippablePackagesAnyOf1MulticolloShipmentRecipientNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\CreateOrderFromShippablePackagesAnyOf1MulticolloShipmentRecipientContactOneOf0Normalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\CreateOrderFromShippablePackagesAnyOf1MulticolloShipmentRecipientContactOneOf0Normalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\CreateOrderFromShippablePackagesAnyOf1MulticolloShipmentSenderNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\CreateOrderFromShippablePackagesAnyOf1MulticolloShipmentSenderNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\AddPackagesNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\AddPackagesNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PreparePackagesForShipmentPackageNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PreparePackagesForShipmentPackageNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PreparePackagesForShipmentAnyOf0Normalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PreparePackagesForShipmentAnyOf0Normalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PreparePackagesForShipmentAnyOf1Normalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PreparePackagesForShipmentAnyOf1Normalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipPackagesNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipPackagesNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PutShipmentIntentsNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PutShipmentIntentsNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PutShipmentIntentsShipmentIntentsItemNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PutShipmentIntentsShipmentIntentsItemNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PutShipmentIntentsShipmentIntentsItemPackagesItemNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PutShipmentIntentsShipmentIntentsItemPackagesItemNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PutShipmentIntentsShipmentIntentsItemPackagesItemCustomsDeclarationNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PutShipmentIntentsShipmentIntentsItemPackagesItemCustomsDeclarationNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PutShipmentIntentsShipmentIntentsItemPackagesItemCustomsDeclarationGroupsItemNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PutShipmentIntentsShipmentIntentsItemPackagesItemCustomsDeclarationGroupsItemNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PutShipmentIntentsShipmentIntentsItemPackagesItemCustomsDeclarationGroupsItemTotalWeightNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PutShipmentIntentsShipmentIntentsItemPackagesItemCustomsDeclarationGroupsItemTotalWeightNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PutShipmentIntentsShipmentIntentsItemPackagesItemCustomsDeclarationTotalWeightNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PutShipmentIntentsShipmentIntentsItemPackagesItemCustomsDeclarationTotalWeightNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PutShipmentIntentsShipmentIntentsItemPackagesItemLinesItemNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PutShipmentIntentsShipmentIntentsItemPackagesItemLinesItemNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PutShipmentIntentsShipmentIntentsItemShipmentNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PutShipmentIntentsShipmentIntentsItemShipmentNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PutShipmentIntentsShipmentIntentsItemShipmentRecipientNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PutShipmentIntentsShipmentIntentsItemShipmentRecipientNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PutShipmentIntentsShipmentIntentsItemShipmentRecipientContactOneOf0Normalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PutShipmentIntentsShipmentIntentsItemShipmentRecipientContactOneOf0Normalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PutShipmentIntentsShipmentIntentsItemShipmentSenderNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\PutShipmentIntentsShipmentIntentsItemShipmentSenderNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\OrderNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\OrderNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\OrderRulesNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\OrderRulesNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\OrderRulesSetShippingPreferencesNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\OrderRulesSetShippingPreferencesNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\OrderRulesSetShippingPreferencesPathItemAnyOf0Normalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\OrderRulesSetShippingPreferencesPathItemAnyOf0Normalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\OrderRulesSetShippingPreferencesPathItemAnyOf1Normalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\OrderRulesSetShippingPreferencesPathItemAnyOf1Normalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\OrderRulesSetShippingPreferencesPathItemAnyOf1ConditionAnyOf0Normalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\OrderRulesSetShippingPreferencesPathItemAnyOf1ConditionAnyOf0Normalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\OrderRulesSetShippingPreferencesPathItemAnyOf1ConditionAnyOf1Normalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\OrderRulesSetShippingPreferencesPathItemAnyOf1ConditionAnyOf1Normalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\SseOrderEventMessageOneOf0Normalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\SseOrderEventMessageOneOf0Normalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\SseOrderEventMessageOneOf1Normalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\SseOrderEventMessageOneOf1Normalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\SseOrderEventMessageOneOf2Normalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\SseOrderEventMessageOneOf2Normalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\SseOrderEventMessageOneOf3Normalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\SseOrderEventMessageOneOf3Normalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\SseOrderEventMessageOneOf4Normalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\SseOrderEventMessageOneOf4Normalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ProductToCreateNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ProductToCreateNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ProductToCreateDescriptionsItemNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ProductToCreateDescriptionsItemNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ProductToCreateFulfilmentNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ProductToCreateFulfilmentNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ProductToCreateSalesPriceNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ProductToCreateSalesPriceNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\OrderLineToCreateNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\OrderLineToCreateNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\OrderToCreateNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\OrderToCreateNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\OrderToCreateBillingDetailsNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\OrderToCreateBillingDetailsNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\OrderToCreateShippingNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\OrderToCreateShippingNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\OrderToCreateShippingRecipientNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\OrderToCreateShippingRecipientNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ProblemDetailsClientNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ProblemDetailsClientNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ProblemDetailsClientErrorsItemNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ProblemDetailsClientErrorsItemNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ProblemDetailsInternalServerErrorNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ProblemDetailsInternalServerErrorNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ProblemDetailsInvalidRequestSyntaxNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ProblemDetailsInvalidRequestSyntaxNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ProblemDetailsInvalidRequestSyntaxErrorsItemNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ProblemDetailsInvalidRequestSyntaxErrorsItemNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ProblemDetailsNotFoundNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ProblemDetailsNotFoundNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ProblemDetailsUnsupportedMediaTypeNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ProblemDetailsUnsupportedMediaTypeNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\UnauthorizedResponseNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\UnauthorizedResponseNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\CommandResponseAdditiveCollectionBodyItemAnyOf0Normalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\CommandResponseAdditiveCollectionBodyItemAnyOf0Normalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\CommandResponseCreationalBodyItemAnyOf0Normalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\CommandResponseCreationalBodyItemAnyOf0Normalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\CommandResponseMutatingBodyItemAnyOf0Normalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\CommandResponseMutatingBodyItemAnyOf0Normalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\AddNotePostBodyItemNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\AddNotePostBodyItemNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\AssignToUserPostBodyItemNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\AssignToUserPostBodyItemNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\CancelPostBodyItemNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\CancelPostBodyItemNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\CreatePostResponse202Normalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\CreatePostResponse202Normalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\CreatePostResponse202ResultsItemAnyOf0Normalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\CreatePostResponse202ResultsItemAnyOf0Normalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\CreatePostResponse202ResultsItemAnyOf1Normalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\CreatePostResponse202ResultsItemAnyOf1Normalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\CreatePostResponse202ResultsItemAnyOf1ErrorsItemNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\CreatePostResponse202ResultsItemAnyOf1ErrorsItemNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentIntentsPutResponse200ItemAnyOf0Normalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ShipmentIntentsPutResponse200ItemAnyOf0Normalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\UnpreparePackagesForShipmentPostBodyItemNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\UnpreparePackagesForShipmentPostBodyItemNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\EditNotePostBodyItemNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\EditNotePostBodyItemNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ImportPostBodyItemNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\ImportPostBodyItemNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\OrdersGetResponse200Normalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\OrdersGetResponse200Normalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\OrdersGetResponse200TotalNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\OrdersGetResponse200TotalNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\OrdersGetResponse200AggregationsNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\OrdersGetResponse200AggregationsNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\OrdersGetResponse200AggregationsStatusItemNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\OrdersGetResponse200AggregationsStatusItemNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\RemoveNotesPostBodyItemNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\RemoveNotesPostBodyItemNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\UnassignFromUserPostBodyItemNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\UnassignFromUserPostBodyItemNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\EvaluateRulesPostBodyItemNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Normalizer\EvaluateRulesPostBodyItemNormalizer(),
            \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\Normalizer\ReferenceNormalizer::class => new \MyParcelNL\Sdk\Client\Generated\Jane\OrderApi\Runtime\Normalizer\ReferenceNormalizer(),
            default => throw new \InvalidArgumentException('Unknown normalizer class: ' . $normalizerClass),
        };
        if ($normalizer instanceof \Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface) {
            $normalizer->setNormalizer($this->normalizer);
        }
        if ($normalizer instanceof \Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface) {
            $normalizer->setDenormalizer($this->denormalizer);
        }
        $this->normalizersCache[$normalizerClass] = $normalizer;
        return $normalizer;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return array_combine(array_keys($this->normalizers), array_fill(0, count($this->normalizers), false));
    }
}