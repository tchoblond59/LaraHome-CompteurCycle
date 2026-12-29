<?php

namespace Tchoblond59\CompteurCycle;

use LaraHome\Contracts\Data\PluginDefinition;
use LaraHome\Contracts\Data\WidgetDefinition;
use LaraHome\Contracts\Plugins\ProvidesSettings;
use LaraHome\Contracts\Messages\MessageDescription;
use LaraHome\Contracts\Messages\MessageFrame;
use LaraHome\Contracts\Messages\MessageMatch;
use LaraHome\Contracts\Messages\Severity;
use LaraHome\Contracts\Plugins\ProvidesMessageDescriptions;
use LaraHome\Contracts\Plugins\ProvidesMessageHandlers;
use LaraHome\Contracts\Widgets\ProvidesWidgets;

final class CompteurCyclePlugin implements ProvidesMessageDescriptions, ProvidesWidgets, ProvidesSettings, ProvidesMessageHandlers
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

    public function describeMessage(MessageFrame $frame): ?MessageDescription
    {
        if ($frame->command !== 1 || $frame->deviceType !== self::TYPE) {
            return null;
        }

        $title = match ($frame->type) {
            24 => 'Ouverture de la porte',
            25 => 'Fermeture de la porte',
            27 => 'Porte ouverte',
            28 => 'Porte fermée',
            100 => 'Erreur du compteur de cycles',
            203 => ctype_digit($frame->value) && (int) $frame->value <= 2147483647
                ? "Cycles rapportés par le module · {$frame->value}" : null,
            default => null,
        };

        return $title === null ? null : new MessageDescription(
            $title,
            MessageMatch::AssociatedSensor,
            'repeat',
            $frame->type === 100 ? Severity::Error : Severity::Info,
        );
    }
}
