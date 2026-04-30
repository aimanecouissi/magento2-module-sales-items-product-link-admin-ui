<?php
/**
 * Aimane Couissi - https://aimanecouissi.com
 * Copyright © Aimane Couissi 2026–present. All rights reserved.
 * Licensed under the MIT License. See LICENSE for details.
 */

declare(strict_types=1);

namespace AimaneCouissi\SalesItemsProductLinkAdminUi\Model\ResourceModel\Product;

use Magento\Catalog\Model\ResourceModel\Product as ProductResource;

class IsProductExistsById
{
    /**
     * @param ProductResource $productResource
     */
    public function __construct(private readonly ProductResource $productResource)
    {
    }

    /**
     * @param int $productId
     * @return bool
     */
    public function execute(int $productId): bool
    {
        if ($productId <= 0) {
            return false;
        }
        $connection = $this->productResource->getConnection();
        $select = $connection->select()
            ->from($this->productResource->getEntityTable(), ['entity_id'])
            ->where('entity_id = ?', $productId)
            ->limit(1);
        return (bool)$connection->fetchOne($select);
    }
}
