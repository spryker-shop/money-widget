<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerShopTest\Yves\MoneyWidget\Factory;

use Codeception\Test\Unit;
use Generated\Shared\Transfer\CurrencyTransfer;
use Spryker\Client\Currency\CurrencyClientInterface;
use SprykerShop\Yves\MoneyWidget\MoneyWidgetDependencyProvider;
use SprykerShop\Yves\MoneyWidget\MoneyWidgetFactory;
use SprykerShopTest\Yves\MoneyWidget\MoneyWidgetYvesTester;

/**
 * Auto-generated group annotations
 *
 * @group SprykerShop
 * @group Yves
 * @group MoneyWidget
 * @group Factory
 * @group MoneyWidgetFactoryTest
 * Add your own group annotations below this line
 */
class MoneyWidgetFactoryTest extends Unit
{
    protected MoneyWidgetYvesTester $tester;

    public function testGetCurrentCurrencyTransferAsksCurrencyClientOnlyOncePerRequest(): void
    {
        // Arrange
        $currencyClientMock = $this->createMock(CurrencyClientInterface::class);
        $currencyClientMock->expects($this->once())->method('getCurrent')->willReturn((new CurrencyTransfer())->setCode('EUR'));
        $this->tester->setDependency(MoneyWidgetDependencyProvider::CLIENT_CURRENCY, $currencyClientMock);
        $moneyWidgetFactory = new MoneyWidgetFactory();

        // Act
        $firstCurrencyTransfer = $moneyWidgetFactory->getCurrentCurrencyTransfer();
        $secondCurrencyTransfer = $moneyWidgetFactory->getCurrentCurrencyTransfer();

        // Assert
        $this->assertSame('EUR', $firstCurrencyTransfer->getCode());
        $this->assertNotSame($firstCurrencyTransfer, $secondCurrencyTransfer);
    }

    public function testGetCurrencyTransferByIsoCodeAsksCurrencyClientOnlyOncePerIsoCode(): void
    {
        // Arrange
        $currencyClientMock = $this->createMock(CurrencyClientInterface::class);
        $currencyClientMock->expects($this->once())->method('fromIsoCode')->with('CHF')->willReturn((new CurrencyTransfer())->setCode('CHF'));
        $this->tester->setDependency(MoneyWidgetDependencyProvider::CLIENT_CURRENCY, $currencyClientMock);
        $moneyWidgetFactory = new MoneyWidgetFactory();

        // Act
        $firstCurrencyTransfer = $moneyWidgetFactory->getCurrencyTransferByIsoCode('CHF');
        $secondCurrencyTransfer = $moneyWidgetFactory->getCurrencyTransferByIsoCode('CHF');

        // Assert
        $this->assertSame('CHF', $firstCurrencyTransfer->getCode());
        $this->assertSame('CHF', $secondCurrencyTransfer->getCode());
    }
}
