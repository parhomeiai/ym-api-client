<?php

namespace Escorp\YmApiClient\Dto\Orders;

use Escorp\YmApiClient\Exceptions\DtoMappingException;

/**
 * Статус валидации маркировки
 */
class ValidationStatusDTO {

    /**
     * Код маркировки
     * @var string
     */
    public string $value;

    /**
     * Статус проверки кода маркировки
     * @var string
     */
    public string $status;

    /**
     * Детализация ошибки при проверке кода маркировки
     * @var string
     */
    public string $substatus;

    /**
     * Идентификатор запроса проверки кода маркировки в ЦРПТ, на основании которой принято решение о продаже товара.
     * @var string
     */
    public string $crptRequestId;

    /**
     * Время проверки кода маркировки в ЦРПТ, на основании которой принято решение о продаже товара.
     * @var string
     */
    public string $crptRequestDateTime;

    /**
     *
     * @param string $value
     * @param string $status
     * @param string $substatus
     * @param string $crptRequestId
     * @param string $crptRequestDateTime
     */
    function __construct(string $value, string $status, string $substatus, string $crptRequestId, string $crptRequestDateTime) {
        $this->value = $value;
        $this->status = $status;
        $this->substatus = $substatus;
        $this->crptRequestId = $crptRequestId;
        $this->crptRequestDateTime = $crptRequestDateTime;
    }



    /**
     *
     * @param array $data
     * @return self
     * @throws DtoMappingException
     */
    public static function fromArray(array $data): self
    {
        foreach (['status', 'value'] as $key) {
            if (!array_key_exists($key, $data)) {
                throw new DtoMappingException("ValidationStatusDTO: missing field '{$key}'");
            }
        }

        return new self(
            $data['value'],
            $data['status'],
            $data['substatus'] ?? null,
            $data['crptRequestId'] ?? null,
            $data['crptRequestDateTime'] ?? null
        );
    }
}
