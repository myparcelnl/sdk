<?php

namespace MyParcelNL\Sdk\Client\Generated\Jane\CoreApi\Model;

enum BillingDefsBillingMethod : int
{
    case Prepayment = 1;
    case PostpaymentManual = 2;
    case PostpaymentDirectDebit = 3;
    case PostpaymentDirectDebitRequest = 4;
    case PrepaymentDirectDebitRequest = 5;
}