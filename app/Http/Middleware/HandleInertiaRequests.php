<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'app' => [
                'name' => config('app.name'),
                'url' => config('app.url'),
            ],
            'flash' => [
                'contact_status' => fn () => $request->session()->get('contact_status'),
            ],
            'chat' => [
                'enabled' => filled(config('services.openrouter.key')),
                'endpoint' => route('chat.store'),
            ],
        ];
    }
}
