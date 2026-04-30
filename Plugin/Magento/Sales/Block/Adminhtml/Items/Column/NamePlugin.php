<?php
/**
 * Aimane Couissi - https://aimanecouissi.com
 * Copyright © Aimane Couissi 2026–present. All rights reserved.
 * Licensed under the MIT License. See LICENSE for details.
 */

declare(strict_types=1);

namespace AimaneCouissi\SalesItemsProductLinkAdminUi\Plugin\Magento\Sales\Block\Adminhtml\Items\Column;

use AimaneCouissi\SalesItemsProductLinkAdminUi\Model\ResourceModel\Product\IsProductExistsById;
use Magento\Backend\Model\UrlInterface;
use Magento\Framework\DataObject;
use Magento\Framework\Escaper;
use Magento\Sales\Block\Adminhtml\Items\Column\Name;

class NamePlugin
{
    private const string ORDER_ITEM_TITLE_PATTERN = '#(<div[^>]*id="order_item_\d+_title"[^>]*>)(?P<name>.*?)(</div>)#s';

    /**
     * @param Escaper $escaper
     * @param IsProductExistsById $isProductExistsById
     * @param UrlInterface $urlBuilder
     */
    public function __construct(
        private readonly Escaper             $escaper,
        private readonly IsProductExistsById $isProductExistsById,
        private readonly UrlInterface        $urlBuilder
    )
    {
    }

    /**
     * @param Name $subject
     * @param string $html
     * @return string
     */
    public function afterToHtml(Name $subject, string $html): string
    {
        $item = $subject->getItem();
        if (!$item instanceof DataObject) {
            return $html;
        }
        $url = $this->resolveProductEditUrl($item);
        if ($url === null) {
            return $html;
        }
        return $this->renderProductLinkInHtml($html, $this->escaper->escapeUrl($url));
    }

    /**
     * @param DataObject $item
     * @return string|null
     */
    private function resolveProductEditUrl(DataObject $item): ?string
    {
        $productId = $this->resolveProductId($item);
        if ($productId <= 0) {
            return null;
        }
        if (!$this->isProductExistsById->execute($productId)) {
            return null;
        }
        $params = ['id' => $productId];
        $storeId = $this->resolveStoreId($item);
        if ($storeId > 0) {
            $params['store'] = $storeId;
        }
        return $this->urlBuilder->getUrl('catalog/product/edit', $params);
    }

    /**
     * @param DataObject $item
     * @return int
     */
    private function resolveProductId(DataObject $item): int
    {
        return $this->resolveIntValue($item, 'product_id');
    }

    /**
     * @param DataObject $item
     * @param string $key
     * @return int
     */
    private function resolveIntValue(DataObject $item, string $key): int
    {
        $value = (int)$item->getData($key);
        if ($value > 0) {
            return $value;
        }
        if (!method_exists($item, 'getOrderItem')) {
            return 0;
        }
        $fallbackItem = $item->getOrderItem();
        if (!$fallbackItem instanceof DataObject) {
            return 0;
        }
        return (int)$fallbackItem->getData($key);
    }

    /**
     * @param DataObject $item
     * @return int
     */
    private function resolveStoreId(DataObject $item): int
    {
        $storeId = (int)$item->getData('store_id');
        if ($storeId > 0) {
            return $storeId;
        }
        $storeId = $this->resolveStoreIdFromOrder($item);
        if ($storeId > 0) {
            return $storeId;
        }
        return $this->resolveIntValue($item, 'store_id');
    }

    /**
     * @param DataObject $item
     * @return int
     */
    private function resolveStoreIdFromOrder(DataObject $item): int
    {
        if (!method_exists($item, 'getOrder')) {
            return 0;
        }
        $order = $item->getOrder();
        if (!$order instanceof DataObject) {
            return 0;
        }
        return (int)$order->getData('store_id');
    }

    /**
     * @param string $html
     * @param string $url
     * @return string
     */
    private function renderProductLinkInHtml(string $html, string $url): string
    {
        return (string)preg_replace_callback(
            self::ORDER_ITEM_TITLE_PATTERN,
            static function (array $matches) use ($url): string {
                if (stripos((string)$matches['name'], '<a ') !== false) {
                    return $matches[0];
                }
                return sprintf(
                    '%s<a href="%s" target="_blank" rel="noopener noreferrer">%s</a>%s',
                    $matches[1],
                    $url,
                    trim((string)$matches['name']),
                    $matches[3]
                );
            },
            $html,
            1
        ) ?: $html;
    }
}
