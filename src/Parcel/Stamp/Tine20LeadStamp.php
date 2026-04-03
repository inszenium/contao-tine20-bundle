<?php

/*
 * This file is part of the contao-tine20-bundle package.
 *
 * (c) inszenium GmbH <support@inszenium.de>
 * Developer: Kirsten Roschanski
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

declare(strict_types=1);

namespace Inszenium\ContaoTine20Bundle\Parcel\Stamp;

use Terminal42\NotificationCenterBundle\Parcel\Stamp\StampInterface;

/**
 * Parcel stamp containing normalized lead data for Tine 2.0 delivery.
 */
class Tine20LeadStamp implements StampInterface
{
    /**
     * @param array<string, string> $leadData
     */
    public function __construct(
        public readonly array $leadData,
    ) {
    }

    /**
     * @return array<string, string>
     */
    public function toArray(): array
    {
        return $this->leadData;
    }

    /**
     * @param array<string, string> $data
     */
    public static function fromArray(array $data): self
    {
        return new self($data);
    }
}
