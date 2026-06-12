# Symfony HTMX Bundle

Makes it easy to use [HTMX](https://htmx.org/) in Symfony applications with request detection, Twig helpers, and partial rendering.

**Current version:** v0.1

## Installation

```bash
composer require raulnunezcarrero/symfony-htmx-bundle
```

Register the bundle in `config/bundles.php`:

```php
return [
    // ...
    Raulnunezcarrero\SymfonyHtmxBundle\SymfonyHtmxBundle::class => ['all' => true],
];
```

## Basic usage

This bundle provides three main features:

1. **HTMX request detection** — know whether the current request comes from HTMX.
2. **Twig helpers** — generate `hx-get` and `hx-post` attributes safely.
3. **Partial rendering** — return a full template or a fragment depending on the request type.

## Detect HTMX requests

Inject the `HtmxRequest` service into your controllers or services:

```php
use Raulnunezcarrero\SymfonyHtmxBundle\Http\HtmxRequest;

final class UserController extends AbstractController
{
    public function __construct(
        private readonly HtmxRequest $htmx,
    ) {}

    #[Route('/users', name: 'user_list')]
    public function list(): Response
    {
        if ($this->htmx->isHtmx()) {
            // HTMX partial request
        }

        // ...
    }
}
```

Available methods:

| Method       | Description                                      |
|--------------|--------------------------------------------------|
| `isHtmx()`   | `true` when the `HX-Request` header is `"true"`  |
| `target()`   | Value of the `HX-Target` header                    |
| `trigger()`  | Value of the `HX-Trigger` header                   |

In Twig you can also use the `htmx_is_request()` function:

```twig
{% if htmx_is_request() %}
    {# Content for HTMX requests only #}
{% endif %}
```

## Twig helpers

Generate safely escaped HTMX attributes:

```twig
<button {{ hx_get(path('user_list'), '#users') }}>
    Load users
</button>

<form {{ hx_post(path('user_save'), '#form-result') }}>
    {# form fields #}
</form>

<div id="users"></div>
<div id="form-result"></div>
```

Generated output:

```html
<button hx-get="/users" hx-target="#users">
    Load users
</button>
```

Available functions:

| Function               | Description                               |
|------------------------|-------------------------------------------|
| `htmx_is_request()`    | Detects whether the request is from HTMX  |
| `hx_get(url, target)`  | Generates `hx-get` attributes (+ `hx-target`) |
| `hx_post(url, target)` | Generates `hx-post` attributes (+ `hx-target`) |

## Partial rendering

Use the `HtmxRenderTrait` in your controllers to automatically render either the full template or a partial:

```php
use Raulnunezcarrero\SymfonyHtmxBundle\Renderer\HtmxRenderTrait;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class UserController extends AbstractController
{
    use HtmxRenderTrait;

    #[Route('/users', name: 'user_list')]
    public function users(): Response
    {
        $users = []; // fetch your data

        return $this->renderHtmx(
            'users/index.html.twig',   // full template (normal navigation)
            'users/_list.html.twig',   // partial (HTMX request)
            ['users' => $users],
        );
    }
}
```

**Full template** (`users/index.html.twig`):

```twig
{% extends 'base.html.twig' %}

{% block body %}
    <h1>Users</h1>
    <div id="users">
        {% include 'users/_list.html.twig' %}
    </div>
{% endblock %}
```

**Partial** (`users/_list.html.twig`):

```twig
<ul>
    {% for user in users %}
        <li>{{ user.name }}</li>
    {% endfor %}
</ul>
```

When HTMX makes the request, the controller returns only the partial. On normal navigation, it returns the full page with layout.

## Full example

See [docs/examples.md](docs/examples.md) for a complete flow with controller, templates, and an HTMX button.

## Development

You do not need PHP or Composer installed locally. Use Docker:

```bash
# Install dependencies
make install

# Run tests
make test
```

Or with Docker Compose directly:

```bash
docker-compose run --rm php composer install
docker-compose run --rm php ./vendor/bin/phpunit
```

To open a shell inside the container:

```bash
make shell
```

If you prefer a local PHP setup:

```bash
composer install
./vendor/bin/phpunit
```

## Roadmap

### v0.1 (current)

- [x] HTMX detector (`HtmxRequest`)
- [x] Twig helpers: `hx_get`, `hx_post`, `htmx_is_request`
- [x] `renderHtmx()` controller trait
- [x] README + tests

### v0.2 (planned)

Support for additional HTMX Twig helpers:

- [ ] `hx_put`
- [ ] `hx_patch`
- [ ] `hx_delete`
- [ ] `hx_trigger`
- [ ] `hx_swap`
- [ ] `hx_confirm`

### v0.3 (planned)

- [ ] Symfony form integration
- [ ] Validation error handling with partials
- [ ] Live search example

### v0.4 (planned)

- [ ] Reusable Twig components
- [ ] Inspired by [Symfony UX Twig Components](https://symfony.com/bundles/ux-twig-component/current/index.html) — reusable components with a PHP class + template

### v1.0 (planned)

- [ ] Stable API
- [ ] Complete documentation
- [ ] Demo application
- [ ] Packagist publication

## License

MIT — see [LICENSE](LICENSE).
