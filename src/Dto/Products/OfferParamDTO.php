<?php

namespace Escorp\YmApiClient\Dto\Products;

use Escorp\YmApiClient\Exceptions\DtoMappingException;

/**
 * Параметры товара
 */
class OfferParamDTO {

    /**
     * Название характеристики.
     * @var string
     */
    public string $name;

    /**
     * Значение
     * @var string
     */
    public string $value;

    /**
     *
     * @param string $name
     * @param string $value
     */
    function __construct(string $name, string $value) {
        $this->name = $name;
        $this->value = $value;
    }

            /**
     *
     * @param array $data
     * @return self
     * @throws DtoMappingException
     */
    public static function fromArray(array $data): self
    {
        foreach (['name', 'value'] as $key) {
            if (!array_key_exists($key, $data)) {
                throw new DtoMappingException("OfferParamDTO: missing field '{$key}'");
            }
        }

        return new self(
            $data['name'],
            $data['value']
        );
    }
}
