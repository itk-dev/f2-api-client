<?php

declare(strict_types=1);

namespace ItkDev\F2ApiClient\Model;

final class PartyReference extends AbstractF2Item
{
    // @see resources/f2-rest-docs/f2-rest-docs-v13s.html#38
    public ?string $email = null;
    // The login name of an F2 user
    public ?string $login = null;
    // Party number as found in the F2 party registry.
    public ?int $partyNo = null;

    #[\Override]
    public function __toString(): string
    {
        return sprintf('PartyReference %s (%s)', $this->login, $this->partyNo);
    }

    #[\Override]
    public function apiSerialize(): array
    {
        return array_filter([
            'Email' => $this->email,
            'Login' => $this->login,
            'PartyNo' => $this->partyNo,
        ]);
    }
}
