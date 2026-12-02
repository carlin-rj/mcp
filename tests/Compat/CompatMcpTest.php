<?php

namespace Tests\McpCompat;

require_once __DIR__.'/CompatTestCase.php';

use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Http\Request as HttpRequest;
use Illuminate\JsonSchema\JsonSchema as JsonSchemaFactory;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Uri;
use Laravel\Mcp\Client\OAuth\AuthServerDiscovery;
use Laravel\Mcp\Client\OAuth\OAuthClient;
use Laravel\Mcp\Client\OAuth\OAuthConfig;
use Laravel\Mcp\Facades\Mcp;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Transport\HttpTransport;

class CompatMcpTest extends CompatTestCase
{
    public function test_mcp_tool_schema_and_interacts_with_data_request_work_across_versions(): void
    {
        $tool = new class extends Tool
        {
            protected string $name = 'greet_user';

            protected string $description = 'Greet a user by name.';

            public function handle(Request $request): Response
            {
                return Response::text('Hello, '.$request->string('name')->toString());
            }

            public function schema(JsonSchema $schema): array
            {
                return [
                    'name' => $schema->string()->min(1)->required(),
                    'tags' => $schema->array()->items($schema->string()),
                ];
            }
        };

        $payload = $tool->toArray();
        $this->assertSame('greet_user', $payload['name']);
        $this->assertSame('object', $payload['inputSchema']['type']);

        $rules = JsonSchemaFactory::rules($payload['inputSchema']);
        $this->assertTrue(Validator::make(['name' => 'Ada', 'tags' => ['php']], $rules)->passes());
        $this->assertTrue(Validator::make(['name' => '', 'tags' => ['assoc' => 'no']], $rules)->fails());

        $response = $tool->handle(new Request(['name' => 'Laravel 8']));
        $this->assertSame('Hello, Laravel 8', (string) $response->content());
    }

    public function test_mcp_web_server_handles_initialize_tools_list_and_call_tool(): void
    {
        Mcp::web('/mcp/compat', CompatTestServer::class);

        $initResponse = $this->postJson('/mcp/compat', [
            'jsonrpc' => '2.0',
            'id' => 1,
            'method' => 'initialize',
            'params' => [
                'protocolVersion' => '2025-03-26',
                'capabilities' => [],
                'clientInfo' => ['name' => 'compat-test', 'version' => '1.0.0'],
            ],
        ]);

        $initResponse->assertOk();
        $initData = $initResponse->json();
        $this->assertSame('Compat MCP Server', $initData['result']['serverInfo']['name']);

        $callResponse = $this->postJson('/mcp/compat', [
            'jsonrpc' => '2.0',
            'id' => 2,
            'method' => 'tools/call',
            'params' => [
                'name' => 'sum_numbers',
                'arguments' => ['a' => 7, 'b' => 5],
            ],
        ]);

        $callResponse->assertOk();
        $callData = $callResponse->json();
        $this->assertSame('12', $callData['result']['content'][0]['text'] ?? null);
    }

    public function test_http_transport_sse_streaming_and_uri_compat_work(): void
    {
        $transport = new HttpTransport(HttpRequest::create('/mcp/stream', 'POST'));
        $transport->stream(function (): iterable {
            yield json_encode(['jsonrpc' => '2.0', 'id' => 1, 'result' => ['ok' => true]]);
        });

        $streamResponse = $transport->run();
        $this->assertStringContainsString('text/event-stream', (string) $streamResponse->headers->get('Content-Type'));

        $uri = Uri::of('https://auth.example.com/authorize#frag')->withQuery(['client_id' => 'abc', 'scope' => 'mcp:use']);
        $this->assertSame('https://auth.example.com/authorize?client_id=abc&scope=mcp%3Ause#frag', (string) $uri);

        Http::fake([
            'https://resource.example.com/.well-known/oauth-protected-resource*' => Http::response([
                'resource' => 'https://resource.example.com/mcp',
                'authorization_servers' => ['https://auth.example.com'],
            ]),
            'https://auth.example.com/.well-known/oauth-authorization-server*' => Http::response([
                'issuer' => 'https://auth.example.com',
                'authorization_endpoint' => 'https://auth.example.com/authorize',
                'token_endpoint' => 'https://auth.example.com/token',
                'code_challenge_methods_supported' => ['S256'],
            ]),
        ]);

        $discovery = new class extends AuthServerDiscovery
        {
            protected function resolve(string $host): array
            {
                return ['93.184.216.34'];
            }
        };

        $client = new OAuthClient(
            config: new OAuthConfig(clientId: 'client-123', redirectUri: 'http://localhost/callback'),
            resourceUrl: 'https://resource.example.com/mcp',
            discovery: $discovery,
        );

        $redirect = $client->redirect();
        $this->assertStringContainsString('https://auth.example.com/authorize?', $redirect->getTargetUrl());
        $this->assertStringContainsString('client_id=client-123', $redirect->getTargetUrl());
    }

    public function test_console_commands_register_with_names_and_descriptions(): void
    {
        $commands = Artisan::all();

        foreach ([
            'mcp:start',
            'mcp:inspector',
            'make:mcp-server',
            'make:mcp-tool',
            'make:mcp-prompt',
            'make:mcp-resource',
            'make:mcp-app-resource',
            'make:mcp-skill',
        ] as $commandName) {
            $this->assertArrayHasKey($commandName, $commands);
            $this->assertNotSame('', $commands[$commandName]->getDescription());
        }

        $exitCode = Artisan::call('mcp:start', ['handle' => 'nonexistent-server']);
        $this->assertSame(1, $exitCode);
    }
}

class CompatSumTool extends Tool
{
    protected string $name = 'sum_numbers';

    protected string $description = 'Add two integers.';

    public function handle(Request $request): Response
    {
        return Response::text((string) ($request->integer('a') + $request->integer('b')));
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'a' => $schema->integer()->required(),
            'b' => $schema->integer()->required(),
        ];
    }
}

class CompatTestServer extends Server
{
    protected string $name = 'Compat MCP Server';

    /** @var array<int, class-string<Tool>> */
    protected array $tools = [
        CompatSumTool::class,
    ];
}
