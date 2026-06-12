<?php

declare(strict_types=1);

namespace Raulnunezcarrero\SymfonyHtmxBundle\Tests\Twig;

use PHPUnit\Framework\TestCase;
use Raulnunezcarrero\SymfonyHtmxBundle\Http\HtmxRequest;
use Raulnunezcarrero\SymfonyHtmxBundle\Twig\HtmxExtension;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;

final class HtmxExtensionTest extends TestCase
{
    private HtmxExtension $extension;

    protected function setUp(): void
    {
        $requestStack = new RequestStack();
        $htmxRequest = new HtmxRequest($requestStack);
        $this->extension = new HtmxExtension($htmxRequest);
    }

    public function testHxGetGeneratesAttributesWithTarget(): void
    {
        $result = $this->extension->hxGet('/users', '#list');

        $this->assertSame('hx-get="/users" hx-target="#list"', $result);
    }

    public function testHxGetGeneratesAttributesWithoutTarget(): void
    {
        $result = $this->extension->hxGet('/users');

        $this->assertSame('hx-get="/users"', $result);
    }

    public function testHxPostGeneratesAttributesWithTarget(): void
    {
        $result = $this->extension->hxPost('/save', '#form-result');

        $this->assertSame('hx-post="/save" hx-target="#form-result"', $result);
    }

    public function testHxPostGeneratesAttributesWithoutTarget(): void
    {
        $result = $this->extension->hxPost('/save');

        $this->assertSame('hx-post="/save"', $result);
    }

    public function testHxGetEscapesSpecialCharacters(): void
    {
        $result = $this->extension->hxGet('/users?foo="bar"', '#list" onclick="alert(1)');

        $this->assertSame('hx-get="/users?foo=&quot;bar&quot;" hx-target="#list&quot; onclick=&quot;alert(1)"', $result);
    }

    public function testHtmxIsRequestFunctionIsRegistered(): void
    {
        $functions = $this->extension->getFunctions();
        $names = array_map(static fn ($function) => $function->getName(), $functions);

        $this->assertContains('htmx_is_request', $names);
        $this->assertContains('hx_get', $names);
        $this->assertContains('hx_post', $names);
    }

    public function testHtmxIsRequestDelegatesToHtmxRequestService(): void
    {
        $request = Request::create('/');
        $request->headers->set('HX-Request', 'true');

        $requestStack = new RequestStack();
        $requestStack->push($request);

        $extension = new HtmxExtension(new HtmxRequest($requestStack));
        $functions = $extension->getFunctions();

        $htmxIsRequest = null;
        foreach ($functions as $function) {
            if ('htmx_is_request' === $function->getName()) {
                $htmxIsRequest = $function;
                break;
            }
        }

        $this->assertNotNull($htmxIsRequest);
        $this->assertTrue(($htmxIsRequest->getCallable())());
    }
}
