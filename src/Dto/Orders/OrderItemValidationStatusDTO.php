<?php

namespace Escorp\YmApiClient\Dto\Orders;

/**
 * Товар в заказе
 */
class OrderItemValidationStatusDTO {

    /**
     * Идентификатор товара в заказе.
     * @var int
     */
    public int $id;

    /**
     * Информация по проверке УИНов.
     * @var array
     */
    public array $uin;

    /**
     * Информация по проверке кодов маркировки в системе «Честный ЗНАК»
     * @var array
     */
    public array $cis;

    function __construct(int $id, array $uin, array $cis)
    {
        if($uin){
            foreach ($uin as $u) {
                if (!$u instanceof ValidationStatusDTO) {
                    throw new InvalidArgumentException('uin must contain ValidationStatusDTO');
                }
            }
        }
        if($cis){
            foreach ($cis as $c) {
                if (!$c instanceof ValidationStatusDTO) {
                    throw new InvalidArgumentException('cis must contain ValidationStatusDTO');
                }
            }
        }

        $this->id = $id;
        $this->uin = $uin;
        $this->cis = $cis;
    }

    /**
     *
     * @param array $data
     * @return self
     * @throws DtoMappingException
     */
    public static function fromArray(array $data): self
    {
        foreach (['id'] as $key) {
            if (!array_key_exists($key, $data)) {
                throw new DtoMappingException("OrderItemValidationStatusDTO: missing field '{$key}'");
            }
        }

        $cis = [];
        foreach ($data['cis'] ?? [] as $c) {
            $cis[] = ValidationStatusDTO::fromArray($c);
        }

        $uin = [];
        foreach ($data['uin'] ?? [] as $u) {
            $uin[] = ValidationStatusDTO::fromArray($u);
        }

        return new self(
            (int)$data['id'],
            $uin,
            $cis
        );
    }
}
