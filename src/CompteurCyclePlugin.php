<?php

namespace Tchoblond59\CompteurCycle;

use LaraHome\Contracts\Data\PluginDefinition;
use LaraHome\Contracts\Data\WidgetDefinition;
use LaraHome\Contracts\Plugins\ProvidesSettings;
use LaraHome\Contracts\Plugins\ProvidesMessageHandlers;
use LaraHome\Contracts\Widgets\ProvidesWidgets;

final class CompteurCyclePlugin implements ProvidesWidgets, ProvidesSettings, ProvidesMessageHandlers
{
    public const ID = 'tchoblond59/compteurcycle';
    public const TYPE = self::ID.':counter';

    public function definition(): PluginDefinition
    {
        return new PluginDefinition(self::ID, 'CompteurCycle', 'Compteur de cycles MySensors');
    }

    public function devices(): array
    {
        return ['counter' => CycleDevice::class];
    }

    public function widgets(): array
    {
        return [new WidgetDefinition('counter', 'Compteur de cycles', 'cycles', stateKey: 'cycles')];
    }

    public function settingsRoutes(): array
    {
        return ['counter' => 'settings.'.self::TYPE];
    }

    public function messageHandlers(): array
    {
        return [CycleListener::class];
    }
}
