<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Shared\SymfonyMessengerExtension\Dependency\Plugin;

interface MessageMappingProviderPluginInterface
{
    /**
     * Specification:
     * - Returns an associative array mapping message class names to their respective handlers.
     * - Each key in the array is a fully qualified class name of a message.
     * - Each value is a callable that will handle messages of that type.
     * - During message dispatching, the system will look up the message class in this mapping and invoke the corresponding handler.
     *
     * @api
     *
     * @example
     * return [
     *     OrderCreatedMessage::class => [[$this, 'handleOrderCreated'],]
     *     UserRegisteredMessage::class => [function(UserRegisteredMessage $message) { ... },]
     *     ProductUpdatedMessage::class => [new ProductUpdateHandler(),]
     * ];
     *
     * @return array<string, array<callable>>
     */
    public function getMessageToHandlerMap(): array;

    /**
     * Specification:
     * - Returns an associative array mapping message class names to their respective transport names.
     * - Each key in the array is a fully qualified class name of a message.
     * - Each value is the name of the transport that should be used to send messages. Or array of transport names for multiple transports.
     * - During message dispatching, the system will look up the message class in this mapping and send the message to the specified transport(s).
     *
     * @api
     *
     * @example
     * return [
     *    OrderCreatedMessage::class => 'async_transport',
     *    UserRegisteredMessage::class => 'email_transport',
     *    ProductUpdatedMessage::class => ['sync_transport', 'logging_transport'],
     * ];
     *
     * @return array<string, string|array<string>>
     */
    public function getMessageToTransportMap(): array;
}
