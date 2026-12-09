<?php

namespace Escorp\YmApiClient\Dto\Products;

/**
 * Единица измерения.
 */
class WeightDimensionsDTO {

    /**
     * Длина упаковки в см.
     * @var float
     */
    public float $length;

    /**
     * Ширина упаковки в см.
     * @var float
     */
    public float $width;

    /**
     * Высота упаковки в см.
     * @var float
     */
    public float $height;

    /**
     * Вес товара в кг с учетом упаковки (брутто).
     * @var float
     */
    public float $weight;


    /**
     *
     * @param float $length
     * @param float $width
     * @param float $height
     * @param float $weight
     */
    function __construct(float $length, float $width, float $height, float $weight) {
        $this->length = $length;
        $this->width = $width;
        $this->height = $height;
        $this->weight = $weight;
    }

        /**
     *
     * @param array $data
     * @return self
     * @throws DtoMappingException
     */
    public static function fromArray(array $data): self
    {
        foreach (['length', 'width', 'height', 'weight'] as $key) {
            if (!array_key_exists($key, $data)) {
                throw new DtoMappingException("WeightDimensionsDTO: missing field '{$key}'");
            }
        }

        return new self(
            (float)$data['length'],
            (float)$data['width'],
            (float)$data['height'],
            (float)$data['weight']
        );
    }
}
