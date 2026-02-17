<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Shared\SymfonyMessengerExtension\Dependency\Plugin;

interface TransportFactoryProviderPluginInterface
{
    /**
     * Specification:
     * - Returns an array of Symfony Messenger transport factories.
     * - Each transport factory must implement TransportFactoryInterface.
     * - Transport factories are used to create transports for different DSN schemes.
     * - The supports() method of each factory determines if it can handle a specific DSN. E.g. AmqpTransportFactory supports DSNs starting with `amqp://`, RedisTransportFactory supports DSNs starting with `redis://`, etc.
     * - Custom transport factories can be added to support additional DSN schemes or to customize transport creation logic.
     *
     * @api
     *
     * @example
     * return [
     *     new SchedulerTransportFactory(),
     *     new CustomTransportFactory(),
     * ]
     *
     * @return array<\Symfony\Component\Messenger\Transport\TransportFactoryInterface>
     */
    public function getTransportFactories(): array;
}
