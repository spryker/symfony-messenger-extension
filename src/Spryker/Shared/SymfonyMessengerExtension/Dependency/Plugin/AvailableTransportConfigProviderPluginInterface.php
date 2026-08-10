<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Shared\SymfonyMessengerExtension\Dependency\Plugin;

interface AvailableTransportConfigProviderPluginInterface
{
    /**
     * Specification:
     * - Returns an array of transport configurations where the key is the transport name.
     * - Each value is a `MessengerTransportConfigTransfer` holding at least the DSN and optionally a priority.
     * - Transport name will be used in message to transport mapping and DSN will be used to create messenger transport.
     * - Also transport name can be used in console command to consume messages from specific transport. E.g. `vendor/bin/console symfonymessenger:consume schedule_queue` will consume messages from transport with name `schedule_queue`.
     * - Make sure that DSN have valid transport protocol. E.g. `amqp://` for AMQP transport, `redis://` for Redis transport, `schedule://` for scheduler transport, etc.
     * - Priority defines the transport consumption order. The higher the number, the earlier the transport is polled by the worker.
     *
     * @api
     *
     * @example
     * return ['schedule_queue' => (new MessengerTransportConfigTransfer())->setDsn('schedule://queue')->setPriority(100)];
     *
     * @return array<string, \Generated\Shared\Transfer\MessengerTransportConfigTransfer>
     */
    public function getTransportConfigByTransportName(): array;
}
