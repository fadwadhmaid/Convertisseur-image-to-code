<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use WebSocket\Client;

class CallFastAPIWebSocket extends Command
{
    protected $signature = 'fastapi:generate-code';
    protected $description = 'Appelle FastAPI en WebSocket pour générer du code';

  
    public function handle()
    {
        $params = [
            'stack' => 'vue',
            'input_mode' => 'text',
            'openai_api_key' => env('OPENAI_API_KEY'),
            'openai_base_url' => null,
            'anthropic_api_key' => null,
            'should_generate_images' => false,
            'generation_type' => 'create',
        ];

        $client = new Client("ws://127.0.0.1:8000/generate-code");

        $client->send(json_encode($params));

        while (true) {
            try {
                $response = $client->receive();
                $message = json_decode($response, true);

                switch ($message['type']) {
                    case 'status':
                        $this->info("[STATUS][{$message['variantIndex']}] " . $message['value']);
                        break;
                    case 'chunk':
                        $this->line("[CHUNK][{$message['variantIndex']}] " . $message['value']);
                        break;
                    case 'setCode':
                        $this->info("[FINAL CODE][{$message['variantIndex']}] " . substr($message['value'], 0, 100) . "...");
                        break;
                    case 'error':
                        $this->error("[ERROR] " . $message['value']);
                        break 2;
                }
            } catch (\Exception $e) {
                $this->error("WebSocket error: " . $e->getMessage());
                break;
            }
        }

        $client->close();

    }}