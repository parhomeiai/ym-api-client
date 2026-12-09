<?php

namespace Escorp\YmApiClient\Dto\Products;

use Escorp\YmApiClient\Exceptions\DtoMappingException;

/**
 * Цена товара
 */
class PriceDTO {

    /**
     * Валюта
     * @var string
     */
    public string $currencyId;

    /**
     * Цена товара.
     * @var float
     */
    public float $value;

    /**
     * Зачеркнутая цена
     * @var float|null
     */
    public ?float $discountBase;

    /**
     * Время последнего обновления
     * @var string|null
     */
    public ?string $updatedAt;

    /**
     *
     * @param string $currencyId
     * @param float $value
     * @param float|null $discountBase
     * @param string|null $updatedAt
     */
    function __construct(string $currencyId, float $value, ?float $discountBase, ?string $updatedAt) {
        $this->currencyId = $currencyId;
        $this->value = $value;
        $this->discountBase = $discountBase;
        $this->updatedAt = $updatedAt;
    }

        /**
     *
     * @param array $data
     * @return self
     * @throws DtoMappingException
     */
    public static function fromArray(array $data): self
    {
        foreach (['currencyId', 'value'] as $key) {
            if (!array_key_exists($key, $data)) {
                throw new DtoMappingException("PriceDTO: missing field '{$key}'");
            }
        }

        return new self(
            $data['currencyId'],
            (float)$data['value'],
            $data['discountBase'] ?? null,
            $data['updatedAt'] ?? null,
        );
    }
}
