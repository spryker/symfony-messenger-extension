<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Shared\SymfonyMessengerExtension\Dependency\Plugin;

/**
 * @deprecated Use {@link \Spryker\Shared\SymfonyMessengerExtension\Dependency\Plugin\AvailableTransportConfigProviderPluginInterface} instead.
 */
interface AvailableTransportProviderPluginInterface
{
    /**
     * Specification:
     * - Returns a array of key-value pairs where key is the transport name and value is the DSN string.
     * - Transport name will be used in message to transport mapping and DSN will be used to create messenger transport.
     * - Also transport name can be used in console command to consume messages from specific transport. E.g. `vendor/bin/console symfonymessenger:consume schedule_queue` will consume messages from transport with name `schedule_queue`.
     * - Make sure that DSN have valid transport protocol. E.g. `amqp://` for AMQP transport, `redis://` for Redis transport, `doctrine://` for Doctrine transport, etc.
     *
     * @api
     *
     * @deprecated Use {@link \Spryker\Shared\SymfonyMessengerExtension\Dependency\Plugin\AvailableTransportConfigProviderPluginInterface::getTransportConfigByTransportName()} instead.
     *
     * @return array<string, string>
     */
    public function getTransportDSNByTransportName(): array;
}
