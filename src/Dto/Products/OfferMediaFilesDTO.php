<?php

namespace Escorp\YmApiClient\Dto\Products;

use Escorp\YmApiClient\Exceptions\DtoMappingException;

use InvalidArgumentException;

/**
 * Информация о медиафайлах товара
 */
class OfferMediaFilesDTO {

    /**
     * Использовать первое видео в карточке как видеообложку
     * @deprecated since version 12.10.2026.
     * @var bool
     */
    public bool $firstVideoAsCover = false;

    /**
     * Руководства по использованию товара.
     * @var string | OfferMediaFileDTO[]
     */
    public array $manuals = [];

    /**
     * Изображения товара.
     * @var array | OfferMediaFileDTO[]
     */
    public array $pictures = [];

    /**
     * Видеофайлы товара.
     * @var array | OfferMediaFileDTO[]
     */
    public array $videos = [];

    /**
     *
     * @param array $manuals
     * @param array $pictures
     * @param array $videos
     * @param bool $firstVideoAsCover
     * @throws InvalidArgumentException
     */
    function __construct(array $manuals, array $pictures, array $videos, bool $firstVideoAsCover = false)
    {
        foreach ($manuals as $m) {
            if (!$m instanceof OfferMediaFileDTO) {
                throw new InvalidArgumentException('manuals must contain OfferMediaFileDTO');
            }
        }
        foreach ($pictures as $p) {
            if (!$p instanceof OfferMediaFileDTO) {
                throw new InvalidArgumentException('pictures must contain OfferMediaFileDTO');
            }
        }
        foreach ($videos as $v) {
            if (!$v instanceof OfferMediaFileDTO) {
                throw new InvalidArgumentException('videos must contain OfferMediaFileDTO');
            }
        }

        $this->firstVideoAsCover = $firstVideoAsCover;
        $this->manuals = $manuals;
        $this->pictures = $pictures;
        $this->videos = $videos;
    }

            /**
     *
     * @param array $data
     * @return self
     * @throws DtoMappingException
     */
    public static function fromArray(array $data): self
    {
        $manuals = [];
        foreach($data['manuals'] ?? [] as $manual){
            $manuals[] = OfferMediaFileDTO::fromArray($manual);
        }
        $pictures = [];
        foreach($data['pictures'] ?? [] as $picture){
            $pictures[] = OfferMediaFileDTO::fromArray($picture);
        }
        $videos = [];
        foreach($data['videos'] ?? [] as $video){
            $videos[] = OfferMediaFileDTO::fromArray($video);
        }

        return new self(
            $manuals,
            $pictures,
            $videos,
            $data['firstVideoAsCover'] ?? false
        );
    }
}
