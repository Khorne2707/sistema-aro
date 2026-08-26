<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Contact;
use App\Models\PlatformSetting;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response as HttpResponse;

class MetaLeadsWebhookController extends Controller
{
    public function verify(Request $request): Response
    {
        $expectedToken = config('services.meta.verify_token');

        if (
            $request->query('hub_mode') === 'subscribe'
            && blank($expectedToken) === false
            && hash_equals($expectedToken, (string) $request->query('hub_verify_token'))
        ) {
            return response((string) $request->query('hub_challenge'));
        }

        abort(HttpResponse::HTTP_FORBIDDEN);
    }

    public function handle(Request $request): Response
    {
        if (! $this->hasValidSignature($request)) {
            abort(HttpResponse::HTTP_FORBIDDEN);
        }

        foreach ($request->input('entry', []) as $entry) {
            foreach ($entry['changes'] ?? [] as $change) {
                if (($change['field'] ?? null) !== 'leadgen') {
                    continue;
                }

                $this->processLead($change['value'] ?? []);
            }
        }

        return response()->noContent();
    }

    protected function hasValidSignature(Request $request): bool
    {
        $appSecret = PlatformSetting::get('meta_app_secret');
        $signatureHeader = $request->header('X-Hub-Signature-256', '');

        if (blank($appSecret) || ! str_starts_with($signatureHeader, 'sha256=')) {
            return false;
        }

        $expected = 'sha256='.hash_hmac('sha256', $request->getContent(), $appSecret);

        return hash_equals($expected, $signatureHeader);
    }

    protected function processLead(array $value): void
    {
        $pageId = $value['page_id'] ?? null;
        $leadgenId = $value['leadgen_id'] ?? null;

        if (! $pageId || ! $leadgenId) {
            return;
        }

        $team = Team::where('meta_page_id', (string) $pageId)->first();

        if (! $team || ! $team->meta_page_access_token) {
            return;
        }

        if (Contact::where('team_id', $team->id)->where('external_id', (string) $leadgenId)->exists()) {
            return;
        }

        $fields = $this->fetchLeadFields($leadgenId, $team->meta_page_access_token);

        if ($fields === null) {
            return;
        }

        $formName = $value['form_name'] ?? 'Meta Ads';

        $contact = Contact::create([
            'team_id' => $team->id,
            'name' => $fields['full_name'] ?? 'Lead de Meta Ads',
            'email' => $fields['email'] ?? null,
            'phone' => $fields['phone_number'] ?? null,
            'external_id' => (string) $leadgenId,
            'source' => "Meta Ads — {$formName}",
        ]);

        $extraFields = collect($fields)->except(['full_name', 'email', 'phone_number']);

        if ($extraFields->isNotEmpty()) {
            Activity::create([
                'team_id' => $team->id,
                'subject_type' => Contact::class,
                'subject_id' => $contact->id,
                'type' => 'nota',
                'notes' => "Respuestas del formulario \"{$formName}\":\n".
                    $extraFields->map(fn ($answer, $question) => "- {$question}: {$answer}")->implode("\n"),
                'completed_at' => now(),
            ]);
        }

        $firstStage = $team->pipelines()->first()?->stages()->first();

        if ($firstStage) {
            $contact->deals()->create([
                'team_id' => $team->id,
                'pipeline_stage_id' => $firstStage->id,
                'title' => "{$contact->name} — {$formName}",
                'status' => 'open',
            ]);
        }
    }

    protected function fetchLeadFields(string $leadgenId, string $pageAccessToken): ?array
    {
        $response = Http::get("https://graph.facebook.com/v21.0/{$leadgenId}", [
            'access_token' => $pageAccessToken,
        ]);

        if (! $response->successful()) {
            Log::warning('No se pudo obtener el lead de Meta Ads.', [
                'leadgen_id' => $leadgenId,
                'error' => $response->body(),
            ]);

            return null;
        }

        return collect($response->json('field_data', []))
            ->mapWithKeys(fn ($item) => [$item['name'] => $item['values'][0] ?? null])
            ->all();
    }
}
