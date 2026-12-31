<?php

declare(strict_types=1);

use Filament\Panel;
use Filament\View\PanelsRenderHook;
use Happenv\FilamentPresence\Contracts\DerivesRoomKey;
use Happenv\FilamentPresence\FilamentPresencePlugin;
use Happenv\FilamentPresence\Support\RoomKey;
use Illuminate\Http\Request;
use Livewire\Component;
use Livewire\Mechanisms\HandleComponents\HandleComponents;

it('hooks the indicator in after the page heading', function (): void {
    $panel = Panel::make()->id('admin');

    FilamentPresencePlugin::make()->register($panel);

    // PAGE_HEADER_HEADING_AFTER is the reason for the Filament floor in
    // composer.json (4.11 / 5.6): older releases do not have the hook.
    $renderHooks = (fn (): array => $this->renderHooks)->call($panel);

    expect($renderHooks)->toHaveKey(PanelsRenderHook::PAGE_HEADER_HEADING_AFTER)
        ->and(FilamentPresencePlugin::make()->getId())->toBe('happenv-filament-presence');
});

it('is visible unless a hideWhen condition holds', function (): void {
    $plugin = FilamentPresencePlugin::make();

    expect($plugin->isHidden())->toBeFalse()
        ->and($plugin->hideWhen(fn (): bool => true)->isHidden())->toBeTrue()
        ->and($plugin->hideWhen(fn (): bool => false)->isHidden())->toBeFalse();
});

it('renders no indicator while hidden', function (): void {
    $plugin = FilamentPresencePlugin::make()->hideWhen(fn (): bool => true);

    $render = new ReflectionMethod($plugin, 'render');

    expect($render->invoke($plugin))->toBe('');
});

describe('the key in the channel name', function (): void {
    $carrier = function (string $path): array {
        app()->instance('request', Request::create('https://app.test' . $path));

        $plugin = FilamentPresencePlugin::make();

        // The hook renders inside a page, which the plugin asks for its heading.
        HandleComponents::$componentStack[] = new class extends Component {};

        try {
            $html = (new ReflectionMethod($plugin, 'render'))->invoke($plugin);
        } finally {
            array_pop(HandleComponents::$componentStack);
        }

        preg_match('/<script type="application\/json" data-filament-presence-config[^>]*>(.*?)<\/script>/s', (string) $html, $matches);

        return json_decode($matches[1], true);
    };

    $ownDeriver = new class implements DerivesRoomKey
    {
        public function roomKey(string $path): string
        {
            return 'record-5';
        }
    };

    it('cannot be worked out from the address of the page', function () use ($carrier): void {
        $config = $carrier('/admin/orders/5/edit');

        config()->set('app.key', 'another-key');
        $elsewhere = $carrier('/admin/orders/5/edit');

        expect($config['channel'])->toMatch('/^filament-presence\.[a-f0-9]{40}$/')
            ->and($config['channel'])->not->toContain($config['roomKey'])
            ->and($elsewhere['channel'])->not->toBe($config['channel'])
            // The session log keeps its key, so earlier visits still match.
            ->and($config['roomKey'])->toBe(RoomKey::for('/admin/orders/5/edit'))
            ->and($elsewhere['roomKey'])->toBe($config['roomKey']);
    });

    it('is the same for everyone on a page and differs between pages', function () use ($carrier): void {
        expect($carrier('/admin/orders/5/edit')['channel'])->toBe($carrier('/admin/orders/5/edit?tab=items')['channel'])
            ->and($carrier('/admin/orders/5/edit')['channel'])->not->toBe($carrier('/admin/orders/6/edit')['channel']);
    });

    it('is protected on the bundled channel for a custom room key too', function () use ($carrier, $ownDeriver): void {
        app()->instance(DerivesRoomKey::class, $ownDeriver);

        expect($carrier('/admin/orders/5/edit')['channel'])->toBe('filament-presence.' . RoomKey::forChannel('record-5'));
    });

    it('reaches a host with its own keys and its own channel as derived', function () use ($carrier, $ownDeriver): void {
        app()->instance(DerivesRoomKey::class, $ownDeriver);
        config()->set('filament-presence.register_default_channel', false);

        expect($carrier('/admin/orders/5/edit')['channel'])->toBe('filament-presence.record-5');
    });
});
