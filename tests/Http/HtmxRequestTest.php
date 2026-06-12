<?php

declare(strict_types=1);

namespace Raulnunezcarrero\SymfonyHtmxBundle\Tests\Http;

use PHPUnit\Framework\TestCase;
use Raulnunezcarrero\SymfonyHtmxBundle\Http\HtmxRequest;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;

final class HtmxRequestTest extends TestCase
{
    public function testIsHtmxReturnsTrueWhenHxRequestHeaderIsTrue(): void
    {
        $request = Request::create('/');
        $request->headers->set('HX-Request', 'true');

        $htmxRequest = $this->createHtmxRequest($request);

        $this->assertTrue($htmxRequest->isHtmx());
    }

    public function testIsHtmxReturnsFalseWhenHxRequestHeaderIsMissing(): void
    {
        $request = Request::create('/');

        $htmxRequest = $this->createHtmxRequest($request);

        $this->assertFalse($htmxRequest->isHtmx());
    }

    public function testIsHtmxReturnsFalseWhenNoCurrentRequest(): void
    {
        $htmxRequest = new HtmxRequest(new RequestStack());

        $this->assertFalse($htmxRequest->isHtmx());
    }

    public function testTargetReturnsHxTargetHeader(): void
    {
        $request = Request::create('/');
        $request->headers->set('HX-Target', '#users');

        $htmxRequest = $this->createHtmxRequest($request);

        $this->assertSame('#users', $htmxRequest->target());
    }

    public function testTriggerReturnsHxTriggerHeader(): void
    {
        $request = Request::create('/');
        $request->headers->set('HX-Trigger', 'load-button');

        $htmxRequest = $this->createHtmxRequest($request);

        $this->assertSame('load-button', $htmxRequest->trigger());
    }

    private function createHtmxRequest(Request $request): HtmxRequest
    {
        $requestStack = new RequestStack();
        $requestStack->push($request);

        return new HtmxRequest($requestStack);
    }
}
