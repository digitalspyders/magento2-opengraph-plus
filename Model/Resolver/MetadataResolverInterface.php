<?php
/**
 * Digital Spyders - OpenGraph Plus
 *
 * @category  DigitalSpyders
 * @package   DigitalSpyders_OpenGraphPlus
 * @author    Digital Spyders Development Team
 * @copyright Copyright (c) 2026 Digital Spyders
 */

declare(strict_types=1);

namespace DigitalSpyders\OpenGraphPlus\Model\Resolver;

/**
 * Interface for entity-specific OG metadata resolvers.
 */
interface MetadataResolverInterface
{
    /**
     * Resolve the full social metadata for the current page context.
     *
     * @param int $storeId
     * @return ResolvedMetadata
     */
    public function resolve(int $storeId): ResolvedMetadata;
}
