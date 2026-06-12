<?php

namespace Raulnunezcarrero\SymfonyHtmxBundle\Http;

use Symfony\Component\HttpFoundation\RequestStack;

final readonly class HtmxRequest
{
    public function __construct(
        private RequestStack $requestStack,
    ) {
    }

    public function isHtmx(): bool
    {
        return $this->requestStack
            ->getCurrentRequest()
            ?->headers
            ->get('HX-Request') === 'true';
    }

    public function target(): ?string
    {
        return $this->requestStack
            ->getCurrentRequest()
            ?->headers
            ->get('HX-Target');
    }

    public function trigger(): ?string
    {
        return $this->requestStack
            ->getCurrentRequest()
            ?->headers
            ->get('HX-Trigger');
    }
}
