<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Shared\SymfonyMessengerExtension\Dependency\Plugin;

interface GroupAwareTransportsPluginInterface
{
    /**
     * Specification:
     * - Allows to define group mapping for receivers that will be used in the consumer command.
     * - The returned array maps group names to arrays of actual transport names.
     * - This enables organizing and managing transports by groups.
     * - Consumer command will unpack the group mapping and use transport names as receivers.
     *
     * @api
     *
     * @example
     * return [
     *    'compiled-cron-scheduler' => ['queue-worker-start', 'data-backup-task'],
     * ]
     *
     * @return array<string, array<string>>
     */
    public function getGroupMapping(): array;
}
