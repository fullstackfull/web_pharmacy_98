<?php

namespace Tests\Feature\MyFatoorah;

use Tests\TestCase;

/** A deployment that says nothing about MyFatoorah neither takes a payment with it nor sweeps its account. */
class TheGatewayShipsOffTest extends TestCase
{
    private const SWITCHES = ['MYFATOORAH_ENABLED', 'MYFATOORAH_SCHEDULE_ENABLED', 'MYFATOORAH_VERIFY_WHEN_DISABLED'];

    public function test_a_deployment_that_says_nothing_has_the_gateway_and_its_sweep_off(): void
    {
        $shipped = $this->configOfADeploymentThatSaysNothing();

        $this->assertFalse($shipped['enabled']);
        $this->assertFalse($shipped['schedule_enabled']);
        $this->assertTrue($shipped['verify_when_disabled'], 'a payment already on its way can still be asked about');
    }

    /** phpunit.xml says "off" for every other test, so the file is read here without those lines. */
    private function configOfADeploymentThatSaysNothing(): array
    {
        $server = $_SERVER;
        $environment = $_ENV;
        $process = [];
        foreach (self::SWITCHES as $name) {
            $process[$name] = getenv($name);
            unset($_SERVER[$name], $_ENV[$name]);
            putenv($name);
        }

        try {
            return require config_path('myfatoorah.php');
        } finally {
            $_SERVER = $server;
            $_ENV = $environment;
            foreach (array_filter($process, is_string(...)) as $name => $value) {
                putenv("{$name}={$value}");
            }
        }
    }
}
