<?php declare(strict_types=1);

namespace SwagShopFinder\Core\Content\ShopFinder;

use Shopware\Core\Framework\DataAbstractionLayer\Entity;
use Shopware\Core\Framework\DataAbstractionLayer\EntityIdTrait;
use Shopware\Core\System\Country\CountryEntity;

class ShopFinderEntity extends Entity
{
    use EntityIdTrait;
     /**
     * @var bool
     */
    protected $active;
    
     /**
     * @var string  
     */
    protected $name;

     /**
     * @var string
     */
     protected $street;

    /**
     * @var string
     */ 
    protected $postCode;

    /**
     * @var string
     */
    protected $city;

    /**
     * @var string|null
     */
    protected $url;
    
    /**
     * @var string|null
     */
    protected $telephone;

    /**
     * @var string|null
     */
    protected $openTimes;

    /**
     * @var CountryEntity|null
     */
    protected $country;

    /////////////////////
    //Getters and setters
    /////////////////////

    public function isActive(): bool
    {
        return $this->active;
    }

    public function setActive(bool $active): void
    {
        $this->active = $active;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function getStreet(): string
    {
        return $this->street;
    }

    public function setStreet(string $street): void
    {
        $this->street = $street;
    }

    public function getPostCode(): string
    {
        return $this->postCode;
    }

    public function setPostCode(string $postCode): void
    {
        $this->postCode = $postCode;
    }

    public function getCity(): string
    {
        return $this->city;
    }

    public function setCity(string $city): void
    {
        $this->city = $city;
    }

    public function getUrl(): ?string
    {
        return $this->url;
    }

    public function setUrl(?string $url): void
    {
        $this->url = $url;
    }

    public function getTelephone(): ?string
    {
        return $this->telephone;
    }

    public function setTelephone(?string $telephone): void
    {
        $this->telephone = $telephone;
    }

    public function getOpenTimes(): ?string
    {
        return $this->openTimes;
    }

    public function setOpenTimes(?string $openTimes): void
    {
        $this->openTimes = $openTimes;
    }

    public function getCountry(): ?CountryEntity
    {
        return $this->country;
    }

    public function setCountry(?CountryEntity $country): void
    {
        $this->country = $country;
    }
}
    
