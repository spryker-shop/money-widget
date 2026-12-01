<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerShop\Yves\MoneyWidget\Mapper;

use Money\Money;
use Spryker\Client\Currency\CurrencyClientInterface;
use Spryker\Shared\Money\Mapper\MoneyToTransferMapper as SharedMoneyToTransferMapper;

class MoneyToTransferMapper extends SharedMoneyToTransferMapper
{
    public function __construct(
        protected CurrencyClientInterface $currencyClient,
    ) {
    }

    /**
     * @param \Money\Money $money
     *
     * @return \Generated\Shared\Transfer\CurrencyTransfer
     */
    protected function getCurrencyTransfer(Money $money)
    {
        return $this->currencyClient->fromIsoCode($money->getCurrency()->getCode());
    }
}
