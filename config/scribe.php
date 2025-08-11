<?php

return [
    /*
     * The HTML <title> for the generated documentation. If this is empty, Scribe will infer it from config('app.name').
     */
    'title' => 'ALERT - API Documentation',

    /*
     * A short description of your API. Will be included in the docs webpage, Postman collection and OpenAPI spec.
     */
    'description' => 'Documentação completa das APIs do sistema ALERT - Sistema de Gestão Política',

    /*
     * Tell Scribe what you want to be displayed in the introduction section. You can use markdown.
     */
    'intro_text' => <<<INTRO
# ALERT - Sistema de Gestão Política

Esta documentação descreve todas as APIs disponíveis no sistema ALERT, utilizado para gestão política, controle de apoiadores, processos e projetos.

## Autenticação

A maioria das APIs requer autenticação. Use o token Bearer no header `Authorization`:

```
Authorization: Bearer {seu_token}
```

## Base URL

```
http://localhost:8000/api
```

## Códigos de Status

- `200` - Sucesso
- `201` - Criado com sucesso
- `400` - Erro de validação
- `401` - Não autorizado
- `404` - Não encontrado
- `422` - Erro de validação
- `500` - Erro interno do servidor
INTRO,

    /*
     * Example requests for endpoints that don't have a @unauthenticated or @authenticated annotation.
     * By default, Scribe will use faker to generate values for parameters. You can use the @example or @bodyparam annotations to provide real examples.
     * Please see https://scribe.knuckles.wtf/laravel/reference/attributes#example for more details.
     */
    'faker_seed' => null,

    /*
     * Settings for `@group` and `@groupName` annotations.
     */
    'default_group' => 'Endpoints',

    /*
     * Custom logo path. This will be used instead of the default one at the top left of the docs.
     * For example, you can use the logo of your company to make the docs more professional.
     * This should be an absolute path to an image file. Set to false to not use a custom logo.
     */
    'logo' => false,

    /*
     * The last_updated text displayed in the docs. You can use {date} to show the current date.
     */
    'last_updated' => 'Última atualização: {date}',

    /*
     * Tell Scribe to use a different theme for the docs. Available options:
     * - elements (default) - the classic Scribe theme
     * - stripe - a more modern theme with a cleaner design
     */
    'theme' => 'elements',

    /*
     * The routes for which documentation will be generated. You can use groups (as in @group) or @hideFromAPIDocumentation, or you can use the '*' wildcard to set a default for all routes.
     */
    'routes' => [
        [
            'match' => [
                'domains' => ['*'],
                'prefixes' => ['api/*'],
                'versions' => ['v1'],
            ],
            'include' => [
                // 'users.index', 'healthcheck*'
            ],
            'exclude' => [
                // 'users.create', 'admin.*'
            ],
            'apply' => [
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                ],
                'response_calls' => [
                    'methods' => ['GET'],
                    'config' => [
                        'app.env' => 'documentation',
                    ],
                    'queryParams' => [
                        // 'limit' => 5,
                    ],
                    'bodyParams' => [
                        // 'email' => 'john@example.com',
                    ],
                ],
            ],
        ],
    ],

    /*
     * The type of documentation output to generate.
     * - "static" will generate a static HTMl page in the public/docs folder,
     * - "laravel" will generate the documentation as a Blade view,
     * so you can add routing and authentication.
     */
    'type' => 'static',

    /*
     * Settings for the static type output.
     */
    'static' => [
        /*
         * HTML documentation, assets and Postman collection will be generated to this folder.
         * Source Markdown will be written to resources/docs.
         */
        'output_path' => 'public/docs',
    ],

    /*
     * Settings for the laravel type output.
     */
    'laravel' => [
        /*
         * Whether to automatically create a docs endpoint for you to view the generated
         * documentation. If this is false, you can still set up routing manually.
         */
        'add_routes' => true,

        /*
         * URL path to use for the docs endpoint (if `add_routes` is true).
         * By default, `/docs` will show your HTML docs, and `/docs.json` will show your JSON.
         */
        'docs_url' => '/docs',

        /*
         * Middleware to attach to the docs endpoint (if `add_routes` is true).
         */
        'middleware' => [
            'auth',
        ],
    ],

    /*
     * How is your API authenticated? This information will be displayed in the displayed in the docs.
     * Available options: bearer, basic, apikey, cookie, and false.
     */
    'auth' => [
        'enabled' => true,
        'default' => false,
        'in' => 'bearer',
        'name' => 'Authorization',
        'use_value' => env('SCRIBE_AUTH_KEY'),
        'placeholder' => '{YOUR_AUTH_KEY}',
        'extra_info' => 'Você pode recuperar seu token fazendo login em `/api/login`.',
    ],

    /*
     * Text to place in the "Example" section of each endpoint. Markdown and HTML are supported.
     */
    'example_languages' => [
        'bash',
        'javascript',
    ],

    /*
     * Postman collection configuration.
     */
    'postman' => [
        'enabled' => true,
        'overrides' => [
            'info.version' => '1.0.0',
        ],
    ],

    /*
     * OpenAPI configuration.
     */
    'openapi' => [
        'enabled' => true,
        'overrides' => [
            'info.version' => '1.0.0',
        ],
    ],

    /*
     * The strategies Scribe will use to extract information about your routes at each stage.
     * If you create or install a custom strategy, add it here.
     */
    'strategies' => [
        'metadata' => [
            \Knuckles\Scribe\Extracting\Strategies\Metadata\GetFromDocBlocks::class,
        ],
        'urlParameters' => [
            \Knuckles\Scribe\Extracting\Strategies\UrlParameters\GetFromLumenRouteParams::class,
            \Knuckles\Scribe\Extracting\Strategies\UrlParameters\GetFromLaravelRouteParams::class,
            \Knuckles\Scribe\Extracting\Strategies\UrlParameters\GetFromLumenControllerMethod::class,
            \Knuckles\Scribe\Extracting\Strategies\UrlParameters\GetFromLaravelControllerMethod::class,
            \Knuckles\Scribe\Extracting\Strategies\UrlParameters\GetFromModelBindings::class,
            \Knuckles\Scribe\Extracting\Strategies\UrlParameters\GetFromFormRequest::class,
            \Knuckles\Scribe\Extracting\Strategies\UrlParameters\GetFromInlineValidator::class,
        ],
        'queryParameters' => [
            \Knuckles\Scribe\Extracting\Strategies\QueryParameters\GetFromFormRequest::class,
            \Knuckles\Scribe\Extracting\Strategies\QueryParameters\GetFromInlineValidator::class,
            \Knuckles\Scribe\Extracting\Strategies\QueryParameters\GetFromControllerMethod::class,
        ],
        'headers' => [
            \Knuckles\Scribe\Extracting\Strategies\Headers\GetFromRouteRules::class,
            \Knuckles\Scribe\Extracting\Strategies\Headers\GetFromFormRequest::class,
        ],
        'bodyParameters' => [
            \Knuckles\Scribe\Extracting\Strategies\BodyParameters\GetFromFormRequest::class,
            \Knuckles\Scribe\Extracting\Strategies\BodyParameters\GetFromInlineValidator::class,
            \Knuckles\Scribe\Extracting\Strategies\BodyParameters\GetFromControllerMethod::class,
        ],
        'responses' => [
            \Knuckles\Scribe\Extracting\Strategies\Responses\UseTransformerTags::class,
            \Knuckles\Scribe\Extracting\Strategies\Responses\UseApiResourceTags::class,
            \Knuckles\Scribe\Extracting\Strategies\Responses\UseResponseTag::class,
            \Knuckles\Scribe\Extracting\Strategies\Responses\UseResponseFileTag::class,
            \Knuckles\Scribe\Extracting\Strategies\Responses\ResponseCalls::class,
        ],
        'responseFields' => [
            \Knuckles\Scribe\Extracting\Strategies\ResponseFields\GetFromResponseFileTag::class,
            \Knuckles\Scribe\Extracting\Strategies\ResponseFields\GetFromTransformerTags::class,
            \Knuckles\Scribe\Extracting\Strategies\ResponseFields\GetFromApiResourceTags::class,
            \Knuckles\Scribe\Extracting\Strategies\ResponseFields\GetFromJsonResourceTags::class,
        ],
    ],

    /*
     * Configure custom responses for the example API calls that Scribe makes.
     * This is useful if you want example response calls to show certain states that your API can return.
     *
     * You can also specify what should happen in the `Responses` section of the generated docs.
     */
    'response_calls' => [
        /*
         * Settings for `@response` calls that Scribe makes, and the `@responseFile` calls that you make.
         */
        'methods' => ['GET'],

        'config' => [
            'app.env' => 'documentation',
            'app.debug' => false,
        ],

        /*
         * Apply these response call settings to routes that match these conditions.
         */
        'apply' => [
            'routes' => [
                /*
                 * Settings for routes that match these conditions.
                 */
                [
                    'match' => [
                        'domains' => ['*'],
                        'prefixes' => ['*'],
                        'versions' => ['*'],
                    ],
                    'include' => [
                        // 'users.index', 'healthcheck*'
                    ],
                    'exclude' => [
                        // 'users.create', 'admin.*'
                    ],
                    'apply' => [
                        'headers' => [
                            'Content-Type' => 'application/json',
                            'Accept' => 'application/json',
                        ],
                        'response_calls' => [
                            'methods' => ['GET'],
                            'config' => [
                                'app.env' => 'documentation',
                            ],
                            'queryParams' => [
                                // 'limit' => 5,
                            ],
                            'bodyParams' => [
                                // 'email' => 'john@example.com',
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ],

    /*
     * Settings for `@responseFile` calls that you make.
     */
    'response_file' => [
        /*
         * Settings for `@responseFile` calls that you make.
         */
        'methods' => ['GET'],

        'config' => [
            'app.env' => 'documentation',
            'app.debug' => false,
        ],

        /*
         * Apply these response file settings to routes that match these conditions.
         */
        'apply' => [
            'routes' => [
                /*
                 * Settings for routes that match these conditions.
                 */
                [
                    'match' => [
                        'domains' => ['*'],
                        'prefixes' => ['*'],
                        'versions' => ['*'],
                    ],
                    'include' => [
                        // 'users.index', 'healthcheck*'
                    ],
                    'exclude' => [
                        // 'users.create', 'admin.*'
                    ],
                    'apply' => [
                        'headers' => [
                            'Content-Type' => 'application/json',
                            'Accept' => 'application/json',
                        ],
                        'response_file' => [
                            'methods' => ['GET'],
                            'config' => [
                                'app.env' => 'documentation',
                            ],
                            'queryParams' => [
                                // 'limit' => 5,
                            ],
                            'bodyParams' => [
                                // 'email' => 'john@example.com',
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ],

    /*
     * How do you want your docs to be generated? Try them out to see which you like.
     * The "attributes" strategy will look for @group, @authenticated, etc annotations on your routes.
     * The "auto" strategy will group endpoints by controller, then by method name.
     */
    'routes_filter' => 'attributes',

    /*
     * When using the "attributes" strategy for grouping, Scribe will look for these annotations on your routes at `@group`, `@authenticated`, etc.
     * When using the "auto" strategy, Scribe will use the controller name and method name to group endpoints.
     */
    'group_options' => [
        'order' => [
            'default' => 999,
            'authentication' => 1000,
            'users' => 1001,
            'processos' => 1002,
            'projetos' => 1003,
            'apoiadores' => 1004,
        ],
    ],

    /*
     * Custom logo path. This will be used instead of the default one at the top left of the docs.
     * For example, you can use the logo of your company to make the docs more professional.
     * This should be an absolute path to an image file. Set to false to not use a custom logo.
     */
    'logo' => false,

    /*
     * The last_updated text displayed in the docs. You can use {date} to show the current date.
     */
    'last_updated' => 'Última atualização: {date}',

    /*
     * Tell Scribe to use a different theme for the docs. Available options:
     * - elements (default) - the classic Scribe theme
     * - stripe - a more modern theme with a cleaner design
     */
    'theme' => 'elements',

    /*
     * Settings for the static type output.
     */
    'static' => [
        /*
         * HTML documentation, assets and Postman collection will be generated to this folder.
         * Source Markdown will be written to resources/docs.
         */
        'output_path' => 'public/docs',
    ],

    /*
     * Settings for the laravel type output.
     */
    'laravel' => [
        /*
         * Whether to automatically create a docs endpoint for you to view the generated
         * documentation. If this is false, you can still set up routing manually.
         */
        'add_routes' => true,

        /*
         * URL path to use for the docs endpoint (if `add_routes` is true).
         * By default, `/docs` will show your HTML docs, and `/docs.json` will show your JSON.
         */
        'docs_url' => '/docs',

        /*
         * Middleware to attach to the docs endpoint (if `add_routes` is true).
         */
        'middleware' => [
            'auth',
        ],
    ],

    /*
     * How is your API authenticated? This information will be displayed in the displayed in the docs.
     * Available options: bearer, basic, apikey, cookie, and false.
     */
    'auth' => [
        'enabled' => true,
        'default' => false,
        'in' => 'bearer',
        'name' => 'Authorization',
        'use_value' => env('SCRIBE_AUTH_KEY'),
        'placeholder' => '{YOUR_AUTH_KEY}',
        'extra_info' => 'Você pode recuperar seu token fazendo login em `/api/login`.',
    ],

    /*
     * Text to place in the "Example" section of each endpoint. Markdown and HTML are supported.
     */
    'example_languages' => [
        'bash',
        'javascript',
    ],

    /*
     * Postman collection configuration.
     */
    'postman' => [
        'enabled' => true,
        'overrides' => [
            'info.version' => '1.0.0',
        ],
    ],

    /*
     * OpenAPI configuration.
     */
    'openapi' => [
        'enabled' => true,
        'overrides' => [
            'info.version' => '1.0.0',
        ],
    ],
]; 