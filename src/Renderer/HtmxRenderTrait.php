<?php

namespace Raulnunezcarrero\SymfonyHtmxBundle\Renderer;

use Raulnunezcarrero\SymfonyHtmxBundle\Http\HtmxRequest;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;

trait HtmxRenderTrait
{
    public function renderHtmx(
        string $fullTemplate,
        string $partialTemplate,
        array $parameters = [],
    ): Response {
        /** @var HtmxRequest $htmx */
        $htmx = $this->container->get(HtmxRequest::class);

        return $this->render(
            $htmx->isHtmx() ? $partialTemplate : $fullTemplate,
            $parameters,
        );
    }
}
