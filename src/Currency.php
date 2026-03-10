<?php

declare(strict_types=1);

namespace Multicoin\AddressValidator;

use Multicoin\AddressValidator\Contracts\CurrencyInterface;
use Multicoin\AddressValidator\Contracts\ValidatorInterface;

/**
 * Currency configuration implementation
 */
class Currency implements CurrencyInterface
{
    /** @var string */
    private string $name;

    /** @var string */
    private string $symbol;

    /** @var ValidatorInterface */
    private ValidatorInterface $validator;

    /** @var array<string, mixed> */
    private array $config;

    /**
     * @param string $name
     * @param string $symbol
     * @param ValidatorInterface $validator
     * @param array<string, mixed> $config
     */
    public function __construct(
        string $name,
        string $symbol,
        ValidatorInterface $validator,
        array $config = []
    ) {
        $this->name = $name;
        $this->symbol = $symbol;
        $this->validator = $validator;
        $this->config = $config;
    }

    /**
     * {@inheritdoc}
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * {@inheritdoc}
     */
    public function getSymbol(): string
    {
        return $this->symbol;
    }

    /**
     * {@inheritdoc}
     */
    public function getValidator(): ValidatorInterface
    {
        return $this->validator;
    }

    /**
     * {@inheritdoc}
     */
    public function getConfig(): array
    {
        return $this->config;
    }
}