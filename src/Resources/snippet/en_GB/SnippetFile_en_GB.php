<?php //declare(strict_types=1);
//
//namespace SwagShopFinder\Resources\snippet\en_GB;
//
//use Shopware\Core\System\Snippet\Files\AbstractSnippetFile;
//
//class SnippetFile_en_GB extends AbstractSnippetFile
//{
//    public function getName(): string
//    {
//        return 'storefront.en-GB';
//    }
//    public function getPath(): string
//    {
//        return __DIR__ . '/storefront.en-GB.json';
//    }
//
////    public function getIso(): string
////    {
////        return 'storefront.en-GB';
////
////    }
//    public function getIso(): string
//    {
//        return 'storefront.en-GB';
//
//    }
//    public function getAuthor():string
//    {
//        return 'SwagShopFinder';
//    }
//
//    public function isBase(): bool
//    {
//        return false;
//    }
//
//}
declare(strict_types=1);

namespace SwagShopFinder\Resources\snippet\en_GB;

use Shopware\Core\System\Snippet\Files\AbstractSnippetFile;

class SnippetFile_en_GB extends AbstractSnippetFile
{
    public function getName(): string
    {
        return 'storefront.en-GB';
    }

    public function getPath(): string
    {
        return __DIR__ . '/storefront.en-GB.json';
    }

    public function getIso(): string
    {
        return 'en-GB';
    }

    public function getAuthor(): string
    {
        return 'SwagShopFinder';
    }

    public function isBase(): bool
    {
        return false;
    }

    public function getTechnicalName(): string
    {
        return 'storefront';
    }
}
