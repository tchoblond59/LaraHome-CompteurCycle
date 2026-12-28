<?php

namespace Tchoblond59\CompteurCycle;

use App\Mqtt\MqttSender;
use App\Mqtt\MSMessage;

use App\Sensor;
use Tchoblond59\CompteurCycle\Models\CompteurCycleConfig;

final class CycleCounter extends Sensor
{
    private const TYPES = ['temps_ouverture' => 201, 'interval_cyclage' => 199, 'nb_erreurs_max' => 200, 'cycle' => 204];

    public function config()
    {
        return $this->hasOne(CompteurCycleConfig::class, 'sensor_id');
    }

    public function sendConfig(): void
    {
        foreach (['temps_ouverture', 'interval_cyclage', 'nb_erreurs_max'] as $setting) {
            $this->publish(self::TYPES[$setting], $this->config->{$setting});
        }
    }

    public function sendStart($valeur): void
    {
        $this->publish($valeur, 1);
    }

    public function sendCycle($valeur): void
    {
        $this->publish(self::TYPES['cycle'], $valeur);
    }

    private function publish(int $type, int|string $value): void
    {
        $message = new MSMessage();
        $message->fromScratch($this->node_address, $this->sensor_address, 2, 0, $type);
        $message->setMessage($value);
        MqttSender::sendMessage($message);
    }
}
