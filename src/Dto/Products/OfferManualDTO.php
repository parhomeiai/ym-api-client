<?php

namespace Escorp\YmApiClient\Dto\Products;

use Escorp\YmApiClient\Exceptions\DtoMappingException;

/**
 * Инструкция по использованию товара.
 */
class OfferManualDTO {

    /**
     * Ссылка на инструкцию.
     * @var string
     */
    public string $url;

    /**
     * Название инструкции, которое будет отображаться на карточке товара
     * @var string|null
     */
    public ?string $title;

    /**
     *
     * @param string $url
     * @param string|null $title
     */
    function __construct(string $url, ?string $title) {
        $this->url = $url;
        $this->title = $title;
    }

            /**
     *
     * @param array $data
     * @return self
     * @throws DtoMappingException
     */
    public static function fromArray(array $data): self
    {
        foreach (['url'] as $key) {
            if (!array_key_exists($key, $data)) {
                throw new DtoMappingException("OfferManualDTO: missing field '{$key}'");
            }
        }


        return new self(
            $data['url'],
            $data['title'] ?? null
        );
    }
}
