<?php

namespace App\Factory;

use App\Entity\Registration;
use Zenstruck\Foundry\Persistence\PersistentProxyObjectFactory;

final class RegistrationFactory extends PersistentProxyObjectFactory
{
    public static function class(): string
    {
        return Registration::class;
    }

    protected function defaults(): array|callable
    {
        return [
            'event' => EventFactory::randomOrCreate(),
            'member' => MemberFactory::randomOrCreate(),
            'present' => self::faker()->boolean(),
            'registeredAt' => self::faker()->dateTime(),
        ];
    }

    protected function initialize(): static
    {
        return $this;
    }
}
