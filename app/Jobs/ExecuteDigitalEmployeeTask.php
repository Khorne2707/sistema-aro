<?php

namespace App\Jobs;

use App\DigitalEmployees\Tasks\AutoReplyChatTask;
use App\DigitalEmployees\Tasks\DraftCampaignCopyTask;
use App\DigitalEmployees\Tasks\DraftMessageTemplateTask;
use App\DigitalEmployees\Tasks\DraftProposalTask;
use App\Models\DigitalEmployeeTask;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;

class ExecuteDigitalEmployeeTask implements ShouldQueue
{
    use Queueable, SerializesModels;

    protected const HANDLERS = [
        'draft_message_template' => DraftMessageTemplateTask::class,
        'draft_proposal' => DraftProposalTask::class,
        'draft_campaign_copy' => DraftCampaignCopyTask::class,
        'auto_reply_chat' => AutoReplyChatTask::class,
    ];

    public function __construct(protected DigitalEmployeeTask $task)
    {
    }

    public function handle(): void
    {
        $this->task->update(['status' => 'running']);

        $employee = $this->task->digitalEmployee;
        $handlerClass = self::HANDLERS[$employee->task_type] ?? null;

        if (! $handlerClass) {
            $this->task->update(['status' => 'failed']);

            $this->task->execution()->create([
                'team_id' => $this->task->team_id,
                'error_message' => "Tipo de tarea desconocido: {$employee->task_type}",
            ]);

            return;
        }

        $handler = app($handlerClass);
        $prompt = $handler->buildPrompt($this->task);

        $start = microtime(true);

        $response = Http::withHeaders([
            'x-api-key' => config('services.anthropic.api_key'),
            'anthropic-version' => '2023-06-01',
        ])->post('https://api.anthropic.com/v1/messages', [
            'model' => $employee->model,
            'max_tokens' => 1024,
            'system' => $employee->system_prompt,
            'messages' => [
                ['role' => 'user', 'content' => $prompt],
            ],
        ]);

        $durationMs = (int) ((microtime(true) - $start) * 1000);

        if ($response->failed()) {
            $this->task->update(['status' => 'failed']);

            $this->task->execution()->create([
                'team_id' => $this->task->team_id,
                'prompt_sent' => $prompt,
                'duration_ms' => $durationMs,
                'error_message' => $response->json('error.message') ?? $response->body(),
            ]);

            return;
        }

        $responseText = collect($response->json('content'))
            ->where('type', 'text')
            ->pluck('text')
            ->implode("\n");

        $this->task->execution()->create([
            'team_id' => $this->task->team_id,
            'prompt_sent' => $prompt,
            'response_received' => $responseText,
            'input_tokens' => $response->json('usage.input_tokens'),
            'output_tokens' => $response->json('usage.output_tokens'),
            'duration_ms' => $durationMs,
        ]);

        $handler->handleResponse($this->task, $responseText);

        $this->task->update(['status' => 'completed']);
    }
}
