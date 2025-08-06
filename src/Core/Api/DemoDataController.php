<?php
//declare(strict_types=1);
//
//use Faker\Factory;
//use Shopware\Core\Framework\Context;
//use Shopware\Core\Framework\DataAbstractionLayer\Exception\InconsistentCriteriaIdsException;
//use Shopware\Core\Framework\DataAbstractionLayer\Search\Criteria;
//use Shopware\Core\Framework\DataAbstractionLayer\Search\Filter\EqualsFilter;
//use Shopware\Core\Framework\Uuid\Uuid;
//use Shopware\Core\System\Country\CountryEntity;
//use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
//use Shopware\Core\Framework\DataAbstractionLayer\EntityRepository;
//use Symfony\Component\HttpFoundation\Response;
//use Symfony\Component\Routing\Annotation\Route;
//use Shopware\Core\Framework\Routing\Annotation\RouteScope;
//use Shopware\Core\System\Country\Exception\CountryNotFoundException;
//
///**
// * @RouteScope(scopes={"api"})
// */
//class DemoDataController extends AbstractController
//{
//    /**
//     * @var EntityRepository
//     */
//    private $countryRepository;
//
//    /**
//     * @var EntityRepository
//     */
//    private $shopFinderRepository;
//
//    public function __construct(EntityRepository $countryRepository, EntityRepository $shopFinderRepository)
//    {
//        $this->countryRepository = $countryRepository;
//        $this->shopFinderRepository = $shopFinderRepository;
//    }
//
//    /**
//     * @Route("/api/v{version}_action/swag-shop-finder/generate", name="api.cosutum.swag_shop_sfinder.generate",methods={"POST"})
//     * @param Context $context
//     * @return Response
//     * @throws CountryNotFoundException
//     * @throws InconsistentCriteriaIdsException
//     */
//
//    public function generate(Context $context): Response
//    {
//        $faker = Factory::create();
//        $country= $this->getActiveCountry($context);
//
//        $data = [];
//        for($i=0; $i<50; $i++){
//            $data[]=[
//                'id'=>Uuid::randomHex(),
//                'active'=>true,
//                'name'=>$faker->name(),
//                'street'=>$faker->streetName(),
//                'postCode'=>$faker->postcode(),
//                'city'=>$faker->city(),
//                'countryId'=>$country->getId(),
//                ];
//        }
//        $this->shopFinderRepository->create($data,$context);
//        return new Response('', Response::HTTP_NO_CONTENT);
//    }
//
//    /**
//     * @param Context $context
//     * @return CountryEntity
//     * @throws CountryNotFoundException
//     * @throws InconsistentCriteriaIdsException
//     */
//    private function getActiveCountry(Context $context):CountryEntity
//    {
//        $criteria = new Criteria();
//        $criteria->addFilter(new EqualsFilter('active', '1'));
//        $criteria->setLimit(1);
//        $country = $this->countryRepository->search($criteria, $context)->getEntities()->first();
//        if($country === null) {
//            throw new CountryNotFoundException('');
//        }
//        return $country;
//    }
//}
declare(strict_types=1);

namespace SwagShopFinder\Core\Api;
// Correct namespace for your path

use Faker\Factory;
use Shopware\Core\Framework\Context;
use Shopware\Core\Framework\DataAbstractionLayer\Exception\InconsistentCriteriaIdsException;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Criteria;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Filter\EqualsFilter;
use Shopware\Core\Framework\Uuid\Uuid;
use Shopware\Core\PlatformRequest;
use Shopware\Core\System\Country\CountryEntity;
use Shopware\Core\System\Country\Exception\CountryNotFoundException;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Shopware\Core\Framework\DataAbstractionLayer\EntityRepository;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route(defaults: [PlatformRequest::ATTRIBUTE_ROUTE_SCOPE => ['api']])]
class DemoDataController extends AbstractController
{
    private EntityRepository $countryRepository;
    private EntityRepository $shopFinderRepository;

    public function __construct(EntityRepository $countryRepository, EntityRepository $shopFinderRepository)
    {
        $this->countryRepository = $countryRepository;
        $this->shopFinderRepository = $shopFinderRepository;
    }

    #[Route(path: "/api/v{version}_action/swag-shop-finder/generate", name: "api.swag_shop_finder.generate", methods: ["POST"])]
    public function generate(Context $context): Response
    {
        $faker = Factory::create();
        $country = $this->getActiveCountry($context);

        $data = [];
        for ($i = 0; $i < 50; $i++) {
            $data[] = [
                'id' => Uuid::randomHex(),
                'active' => true,
                'name' => $faker->name(),
                'street' => $faker->streetName(),
                'postCode'=>$faker->postcode(),
                'city' => $faker->city(),
                'countryId' => $country->getId(),
            ];
        }
        $this->shopFinderRepository->create($data, $context);
        return new Response('', Response::HTTP_NO_CONTENT);
    }

    private function getActiveCountry(Context $context): CountryEntity
    {
        $criteria = new Criteria();
        $criteria->addFilter(new EqualsFilter('active', '1'));
        $criteria->setLimit(1);
        $country = $this->countryRepository->search($criteria, $context)->getEntities()->first();
        if ($country === null) {
            throw new CountryNotFoundException('');
        }
        return $country;
    }
}