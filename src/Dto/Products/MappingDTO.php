<?php

namespace Escorp\YmApiClient\Dto\Products;

/**
 * Информация о карточке товара на Маркете.
 */
class MappingDTO {

    public array $data;

    /**
     * Идентификатор карточки на Маркете
     * @var int|null
     */
    public ?int $marketSku;

    /**
     * Название карточки товара.
     * @var string|null
     */
    public ?string $marketSkuName;

    /**
     * Название модели на Маркете.
     * @deprecated since version 12.10.2026.
     * @var string|null
     */
    public ?string $marketModelName;

    /**
     * Идентификатор категории на Маркете, в которую попал товар.
     * @var int|null
     */
    public ?int $marketCategoryId;

    /**
     * Название категории карточки на Маркете.
     * @var string|null
     */
    public ?string $marketCategoryName;

    /**
     *
     * @param array $data
     * @param int|null $marketSku
     * @param string|null $marketSkuName
     * @param string|null $marketModelName
     * @param int|null $marketCategoryId
     * @param string|null $marketCategoryName
     */
    function __construct(?int $marketSku, ?string $marketSkuName, ?string $marketModelName, ?int $marketCategoryId, ?string $marketCategoryName) {
        $this->marketSku = $marketSku;
        $this->marketSkuName = $marketSkuName;
        $this->marketModelName = $marketModelName;
        $this->marketCategoryId = $marketCategoryId;
        $this->marketCategoryName = $marketCategoryName;
    }

    /**
     *
     * @param array $data
     * @return self
     * @throws DtoMappingException
     */
    public static function fromArray(array $data): self
    {
        $mappingDTO = new self(
            isset($data['marketSku']) ? (int)$data['marketSku'] : null,
            $data['marketSkuName'] ?? null,
            $data['marketModelName'] ?? null,
            $data['marketCategoryId'] ?? null,
            $data['marketCategoryName'] ?? null
        );

        $mappingDTO->data = $data;

        return $mappingDTO;
    }
}
