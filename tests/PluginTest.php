<?php

namespace PluginTests;

use Tchoblond59\CompteurCycle\CompteurCyclePlugin;

class PluginTest extends TestCase
{
    public function testSettingsAndCommandsUseIndependentPlugin(): void
    {
        $sensor = $this->sensor(CompteurCyclePlugin::TYPE);
        $widget = $this->widget($sensor);
        $url = "/widgets/cycles/$widget->id";
        $this->get($url)->assertOk();
        $this->post("$url/config")->assertRedirect();
        $this->post("$url/config")->assertRedirect();
        $this->assertDatabaseCount('compteur_cycle_configs', 1);
        $this->expectPublications([['plugin-tests/42/1/2/0/209', '1']]);
        $this->postJson("/dashboard/$widget->dashboard_id/widget/$widget->id/action", ['action' => 'stop'])
            ->assertJsonPath('status', 'sent');
    }

    public function testFrameDescriptionRequiresASetMessage(): void
    {
        $plugin = new \Tchoblond59\CompteurCycle\CompteurCyclePlugin();
        $frame = fn (int $command) => new \LaraHome\Contracts\Messages\MessageFrame(
            1, 2, $command, 203, 0, '0', $plugin::TYPE
        );
        self::assertSame('Cycles rapportés par le module · 0', $plugin->describeMessage($frame(1))?->title);
        self::assertNull($plugin->describeMessage($frame(2)));
    }
}
