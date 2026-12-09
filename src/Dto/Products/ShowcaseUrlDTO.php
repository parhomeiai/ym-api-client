<?php

namespace Escorp\YmApiClient\Dto\Products;

use Escorp\YmApiClient\Exceptions\DtoMappingException;

/**
 * Ссылки на один и тот же товар на разных витринах Маркета
 */
class ShowcaseUrlDTO {

    /**
     * Тип витрины.
     * @var string
     */
    public string $showcaseType;

    /**
     * Ссылка на товар.
     * @var string
     */
    public string $showcaseUrl;

    /**
     *
     * @param string $showcaseType
     * @param string $showcaseUrl
     */
    function __construct(string $showcaseType, string $showcaseUrl) {
        $this->showcaseType = $showcaseType;
        $this->showcaseUrl = $showcaseUrl;
    }

    /**
     *
     * @param array $data
     * @return self
     * @throws DtoMappingException
     */
    public static function fromArray(array $data): self
    {
        foreach (['showcaseType', 'showcaseUrl'] as $key) {
            if (!array_key_exists($key, $data)) {
                throw new DtoMappingException("ShowcaseUrlDTO: missing field '{$key}'");
            }
        }

        return new self(
            $data['showcaseType'],
            $data['showcaseUrl']
        );
    }
}
