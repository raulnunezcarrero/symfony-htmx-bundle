# Examples

## Full flow: user list with HTMX

### 1. Controller

```php
<?php

namespace App\Controller;

use Raulnunezcarrero\SymfonyHtmxBundle\Renderer\HtmxRenderTrait;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class UserController extends AbstractController
{
    use HtmxRenderTrait;

    #[Route('/users', name: 'user_list')]
    public function list(): Response
    {
        $users = [
            ['id' => 1, 'name' => 'Ana'],
            ['id' => 2, 'name' => 'Luis'],
        ];

        return $this->renderHtmx(
            'users/index.html.twig',
            'users/_list.html.twig',
            ['users' => $users],
        );
    }
}
```

### 2. Full template

```twig
{# templates/users/index.html.twig #}
{% extends 'base.html.twig' %}

{% block title %}Users{% endblock %}

{% block body %}
    <h1>Users</h1>

    <button {{ hx_get(path('user_list'), '#users') }}>
        Reload
    </button>

    <div id="users">
        {% include 'users/_list.html.twig' %}
    </div>
{% endblock %}
```

### 3. Partial

```twig
{# templates/users/_list.html.twig #}
<ul>
    {% for user in users %}
        <li>{{ user.name }}</li>
    {% else %}
        <li>No users found.</li>
    {% endfor %}
</ul>
```

### 4. Base layout with HTMX

Make sure to include the HTMX library in your layout:

```twig
{# templates/base.html.twig #}
<!DOCTYPE html>
<html>
<head>
    <script src="https://unpkg.com/htmx.org@2.0.4"></script>
</head>
<body>
    {% block body %}{% endblock %}
</body>
</html>
```

## Detection in services

```php
use Raulnunezcarrero\SymfonyHtmxBundle\Http\HtmxRequest;

final class UserService
{
    public function __construct(
        private readonly HtmxRequest $htmx,
    ) {}

    public function shouldReturnPartial(): bool
    {
        return $this->htmx->isHtmx();
    }
}
```

## Twig conditional

```twig
{% if htmx_is_request() %}
    <span class="badge">Updated via HTMX</span>
{% endif %}
```

## Form with hx_post

```twig
<form {{ hx_post(path('user_create'), '#user-form') }} method="post">
    <input type="text" name="name" required>
    <button type="submit">Create user</button>
</form>

<div id="user-form"></div>
```
