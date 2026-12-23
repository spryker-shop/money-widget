<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerShop\Yves\MoneyWidget;

use Money\Currencies\ISOCurrencies;
use Money\Parser\IntlMoneyParser;
use NumberFormatter;
use Spryker\Client\Currency\CurrencyClientInterface;
use Spryker\Shared\Money\Dependency\Parser\MoneyToParserBridge;
use Spryker\Yves\Kernel\AbstractBundleDependencyProvider;
use Spryker\Yves\Kernel\Container;
use SprykerShop\Yves\MoneyWidget\Dependency\Client\MoneyWidgetToLocaleClientBridge;
use SprykerShop\Yves\MoneyWidget\Dependency\Client\MoneyWidgetToLocaleClientInterface;

class MoneyWidgetDependencyProvider extends AbstractBundleDependencyProvider
{
    public const string CLIENT_LOCALE = 'CLIENT_LOCALE';

    public const string MONEY_PARSER = 'MONEY_PARSER';

    public const string CLIENT_CURRENCY = 'CLIENT_CURRENCY';

    /**
     * @param \Spryker\Yves\Kernel\Container $container
     *
     * @return \Spryker\Yves\Kernel\Container
     */
    public function provideDependencies(Container $container)
    {
        $container = $this->addMoneyParser($container);
        $container = $this->addCurrencyClient($container);
        $container = $this->addLocaleClient($container);

        return $container;
    }

    /**
     * @param \Spryker\Yves\Kernel\Container $container
     *
     * @return \Spryker\Yves\Kernel\Container
     */
    protected function addMoneyParser(Container $container)
    {
        $container->set(static::MONEY_PARSER, function ($container) {
            $moneyToParserBridge = new MoneyToParserBridge($this->getIntlMoneyParser($container));

            return $moneyToParserBridge;
        });

        return $container;
    }

    protected function addLocaleClient(Container $container): Container
    {
        $container->set(static::CLIENT_LOCALE, function (Container $container): MoneyWidgetToLocaleClientInterface {
            return new MoneyWidgetToLocaleClientBridge(
                $container->getLocator()->locale()->client(),
            );
        });

        return $container;
    }

    /**
     * @param \Spryker\Yves\Kernel\Container $container
     *
     * @return \Money\Parser\IntlMoneyParser
     */
    protected function getIntlMoneyParser(Container $container)
    {
        $numberFormatter = $this->getNumberFormatter($container);
        $currencies = $this->getIsoCurrencies();
        $intlMoneyParser = new IntlMoneyParser($numberFormatter, $currencies);

        return $intlMoneyParser;
    }

    /**
     * @param \Spryker\Yves\Kernel\Container $container
     *
     * @return \NumberFormatter
     */
    protected function getNumberFormatter(Container $container)
    {
        $numberFormatter = new NumberFormatter(
            $container->getLocator()->locale()->client()->getCurrentLocale(),
            NumberFormatter::CURRENCY,
        );

        return $numberFormatter;
    }

    /**
     * @return \Money\Currencies\ISOCurrencies<int|string, \Money\Currency>
     */
    protected function getIsoCurrencies()
    {
        $isoCurrencies = new ISOCurrencies();

        return $isoCurrencies;
    }

    protected function addCurrencyClient(Container $container): Container
    {
        $container->set(static::CLIENT_CURRENCY, function (Container $container): CurrencyClientInterface {
            return $container->getLocator()->currency()->client();
        });

        return $container;
    }

    protected function addClientLocale(Container $container): Container
    {
        $container->set(static::CLIENT_LOCALE, function (Container $container) {
            return new MoneyWidgetToLocaleClientBridge(
                $container->getLocator()->locale()->client(),
            );
        });

        return $container;
    }
}
