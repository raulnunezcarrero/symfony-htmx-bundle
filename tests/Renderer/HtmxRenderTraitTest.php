<?php

declare(strict_types=1);

namespace Raulnunezcarrero\SymfonyHtmxBundle\Tests\Renderer;

use PHPUnit\Framework\TestCase;
use Raulnunezcarrero\SymfonyHtmxBundle\Http\HtmxRequest;
use Raulnunezcarrero\SymfonyHtmxBundle\Renderer\HtmxRenderTrait;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Container;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Response;

final class HtmxRenderTraitTest extends TestCase
{
    public function testRenderHtmxUsesPartialTemplateWhenHtmxRequest(): void
    {
        $controller = $this->createController(isHtmx: true);

        $controller->callRenderHtmx(
            'users/index.html.twig',
            'users/_list.html.twig',
            ['users' => []],
        );

        $this->assertSame('users/_list.html.twig', $controller->renderedTemplate);
    }

    public function testRenderHtmxUsesFullTemplateWhenNotHtmxRequest(): void
    {
        $controller = $this->createController(isHtmx: false);

        $controller->callRenderHtmx(
            'users/index.html.twig',
            'users/_list.html.twig',
            ['users' => []],
        );

        $this->assertSame('users/index.html.twig', $controller->renderedTemplate);
    }

    private function createController(bool $isHtmx): HtmxRenderTraitTestController
    {
        $request = Request::create('/');
        if ($isHtmx) {
            $request->headers->set('HX-Request', 'true');
        }

        $requestStack = new RequestStack();
        $requestStack->push($request);

        return new HtmxRenderTraitTestController(new HtmxRequest($requestStack));
    }
}

/**
 * @internal
 */
final class HtmxRenderTraitTestController extends AbstractController
{
    use HtmxRenderTrait;

    public string $renderedTemplate = '';

    public function __construct(
        private readonly HtmxRequest $htmxRequest,
    ) {
        $container = new Container();
        $container->set(HtmxRequest::class, $this->htmxRequest);
        $this->setContainer($container);
    }

    /**
     * @param array<string, mixed> $parameters
     */
    public function callRenderHtmx(string $fullTemplate, string $partialTemplate, array $parameters = []): Response
    {
        return $this->renderHtmx($fullTemplate, $partialTemplate, $parameters);
    }

    protected function render(string $view, array $parameters = [], ?Response $response = null): Response
    {
        $this->renderedTemplate = $view;

        return new Response();
    }
}
