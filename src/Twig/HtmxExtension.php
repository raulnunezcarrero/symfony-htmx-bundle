<?php

namespace Raulnunezcarrero\SymfonyHtmxBundle\Twig;

use Raulnunezcarrero\SymfonyHtmxBundle\Http\HtmxRequest;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

final class HtmxExtension extends AbstractExtension
{
    public function __construct(
        private readonly HtmxRequest $htmxRequest,
    ) {
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction('htmx_is_request', [$this->htmxRequest, 'isHtmx']),
            new TwigFunction('hx_get', [$this, 'hxGet'], ['is_safe' => ['html']]),
            new TwigFunction('hx_post', [$this, 'hxPost'], ['is_safe' => ['html']]),
        ];
    }

    public function hxGet(string $url, ?string $target = null): string
    {
        return $this->attributes('hx-get', $url, $target);
    }

    public function hxPost(string $url, ?string $target = null): string
    {
        return $this->attributes('hx-post', $url, $target);
    }

    private function attributes(string $method, string $url, ?string $target): string
    {
        $attrs = sprintf('%s="%s"', $method, htmlspecialchars($url, ENT_QUOTES));

        if ($target) {
            $attrs .= sprintf(' hx-target="%s"', htmlspecialchars($target, ENT_QUOTES));
        }

        return $attrs;
    }
}
