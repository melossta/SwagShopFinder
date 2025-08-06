<?php

declare(strict_types=1);


namespace SwagShopFinder\Core\Content\ShopFinder;

use Shopware\Core\Framework\DataAbstractionLayer\EntityCollection;

class ShopFinderCollection extends EntityCollection
{
    protected function getExpectedClass(): string
    {
       return ShopFinderEntity::class;
    }
}
