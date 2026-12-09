<?php

namespace Escorp\YmApiClient\Dto\Products;

/**
 * Информация о медиафайле товара.
 */
class OfferMediaFileDTO {

    /**
     * Ссылка на медиафайл.
     * @var string
     */
    public ?string $url;

    /**
     * Название медиафайла
     * @var string|null
     */
    public ?string $title;

    /**
     * Состояние загрузки медиафайла:
UPLOADING — загружается.
UPLOADED — успешно загружен.
FAILED — при загрузке произошла ошибка. Повторите попытку позже
     * @var string|null
     */
    public ?string $uploadState;

    /**
     *
     * @param string|null $url
     * @param string|null $title
     * @param string|null $uploadState
     */
    function __construct(?string $url, ?string $title, ?string $uploadState) {
        $this->url = $url;
        $this->title = $title;
        $this->uploadState = $uploadState;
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
            $data['url'] ?? null,
            $data['title'] ?? null,
            $data['uploadState'] ?? null
        );
    }
}
