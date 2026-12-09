<?php

namespace Escorp\YmApiClient\Dto\Products;

use Escorp\YmApiClient\Exceptions\DtoMappingException;

/**
 * Временной отрезок с комментарием
 */
class TimePeriodDTO {

    /**
     * Продолжительность в указанных единицах.
     * @var int
     */
    public int $timePeriod;

    /**
     * Единица измерения
     * @var string
     */
    public string $timeUnit;

    /**
     * Комментарий
     * @var string|null
     */
    public ?string $comment;

    /**
     *
     * @param int $timePeriod
     * @param string $timeUnit
     * @param string|null $comment
     */
    function __construct(int $timePeriod, string $timeUnit, ?string $comment) {
        $this->timePeriod = $timePeriod;
        $this->timeUnit = $timeUnit;
        $this->comment = $comment;
    }

        /**
     *
     * @param array $data
     * @return self
     * @throws DtoMappingException
     */
    public static function fromArray(array $data): self
    {
        foreach (['timePeriod', 'timeUnit'] as $key) {
            if (!array_key_exists($key, $data)) {
                throw new DtoMappingException("TimePeriodDTO: missing field '{$key}'");
            }
        }

        return new self(
            (int)$data['timePeriod'],
            $data['timeUnit'],
            $data['comment'] ?? null
        );
    }
}
