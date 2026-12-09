<?php

namespace Escorp\YmApiClient\Dto\Products;

use InvalidArgumentException;

/**
 * Информация о товаре.
 */
class OfferMappingDTO {

    public array $data;

    /**
     * Основные параметры товара
     * @var OfferDTO|null
     */
    public ?OfferDTO $offer;

    /**
     * Информация о карточке товара на Маркете
     * @var MappingDTO|null
     */
    public ?MappingDTO $mapping;

    /**
     * Ссылки на один и тот же товар на разных витринах Маркета
     * @var array | ShowcaseUrlDTO[]
     */
    public array $showcaseUrls = [];

    /**
     *
     * @param OfferDTO|null $offer
     * @param MappingDTO|null $mapping
     * @param ShowcaseUrlsDTO|null $showcaseUrls
     */
    function __construct(?OfferDTO $offer, ?MappingDTO $mapping, array $showcaseUrls)
    {
        foreach ($showcaseUrls as $s) {
            if (!$s instanceof ShowcaseUrlDTO) {
                throw new InvalidArgumentException('showcaseUrls must contain ShowcaseUrlDTO');
            }
        }

        $this->offer = $offer;
        $this->mapping = $mapping;
        $this->showcaseUrls = $showcaseUrls;
    }

    /**
     *
     * @param array $data
     * @return self
     * @throws DtoMappingException
     */
    public static function fromArray(array $data): self
    {
        $showcaseUrls = [];
        foreach($data['showcaseUrls'] ?? [] as $showcaseUrl){
            $showcaseUrls[] = ShowcaseUrlDTO::fromArray($showcaseUrl);
        }

        $offerMappingDTO = new self(
            isset($data['offer']) ? OfferDTO::fromArray($data['offer']) : null,
            isset($data['mapping']) ? MappingDTO::fromArray($data['mapping']) : null,
            $showcaseUrls
        );

        $offerMappingDTO->data = $data;

        return $offerMappingDTO;
    }
}
