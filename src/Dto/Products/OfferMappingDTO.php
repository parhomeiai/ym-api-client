<?php

namespace Escorp\YmApiClient\Dto\Products;

/**
 * Информация о товаре.
 */
class OfferMappingDTO {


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
     * Ссылки на один и тот же товар на разных витринах Маркета.
     * @var ShowcaseUrlsDTO|null
     */
    public ?ShowcaseUrlsDTO $showcaseUrls;

    /**
     *
     * @param OfferDTO|null $offer
     * @param MappingDTO|null $mapping
     * @param ShowcaseUrlsDTO|null $showcaseUrls
     */
    function __construct(?OfferDTO $offer, ?MappingDTO $mapping, ?ShowcaseUrlsDTO $showcaseUrls) {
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
        return new self(
            isset($data['offer']) ? OfferDTO::fromArray($data['offer']) : null,
            isset($data['mapping']) ? MappingDTO::fromArray($data['mapping']) : null,
            isset($data['showcaseUrls']) ? ShowcaseUrlsDTO::fromArray($data['showcaseUrls']) : null
        );
    }
}
