<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Shared\SymfonyMessengerExtension\Dependency\Plugin;

interface TransportConsumeGuardPluginInterface
{
    /**
     * Specification:
     * - Returns false to instruct the worker to skip consuming from the given transport in the current loop iteration.
     * - Returns true to allow consumption.
     *
     * @api
     */
    public function canConsumeTransport(string $transportName): bool;
}
