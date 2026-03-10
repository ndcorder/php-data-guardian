<?php

declare(strict_types=1);

namespace DataGuardian\Tests\Fixtures;

use DataGuardian\Attribute\NotBlank;
use DataGuardian\Attribute\Valid;

final class OrderRequest
{
    /**
     * @param list<Address> $addresses
     */
    public function __construct(
        #[NotBlank]
        public readonly string $orderId,
        #[Valid]
        public readonly Address $billingAddress,
        #[Valid]
        public readonly array $addresses,
    ) {
    }
}
