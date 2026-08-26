<?php

namespace App\Services;

use App\Models\Team;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class ChatwootService
{
    protected string $baseUrl;

    protected string $platformToken;

    public function __construct()
    {
        $this->baseUrl = rtrim(config('services.chatwoot.url'), '/');
        $this->platformToken = config('services.chatwoot.platform_token');
    }

    protected function client()
    {
        return Http::baseUrl("{$this->baseUrl}/platform/api/v1")
            ->withHeaders(['api_access_token' => $this->platformToken])
            ->acceptJson();
    }

    public function createAccount(string $name): int
    {
        $response = $this->client()->post('/accounts', ['name' => $name]);

        if ($response->failed()) {
            throw new RuntimeException('No se pudo crear la cuenta de Chatwoot: '.$response->body());
        }

        return $response->json('id');
    }

    public function createAgentUser(string $name, string $email): int
    {
        $response = $this->client()->post('/users', [
            'name' => $name,
            'email' => $email,
            'password' => Str::password(24),
        ]);

        if ($response->failed()) {
            throw new RuntimeException('No se pudo crear el usuario de Chatwoot: '.$response->body());
        }

        return $response->json('id');
    }

    public function addUserToAccount(int $accountId, int $userId, string $role = 'administrator'): void
    {
        $response = $this->client()->post("/accounts/{$accountId}/account_users", [
            'user_id' => $userId,
            'role' => $role,
        ]);

        if ($response->failed()) {
            throw new RuntimeException('No se pudo vincular el usuario a la cuenta de Chatwoot: '.$response->body());
        }
    }

    public function generateSsoLink(int $userId): string
    {
        $response = $this->client()->get("/users/{$userId}/login");

        if ($response->failed()) {
            throw new RuntimeException('No se pudo generar el enlace de acceso a Chatwoot: '.$response->body());
        }

        return $response->json('url');
    }

    public function provisionForTeam(Team $team, User $user): Team
    {
        $accountId = $this->createAccount($team->name);
        $chatwootUserId = $this->createAgentUser($user->name, $user->email);

        $this->addUserToAccount($accountId, $chatwootUserId);

        $team->forceFill([
            'chatwoot_account_id' => $accountId,
            'chatwoot_agent_user_id' => $chatwootUserId,
        ])->save();

        return $team;
    }
}
