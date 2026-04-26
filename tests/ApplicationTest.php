<?php
namespace Tests;

use App\Application;

class ApplicationTest
{
    public function testApplicationRuns(): void
    {
        $app = new Application();
        ob_start();
        $app->run();
        $output = ob_get_clean();
        assert(str_contains($output, 'Portfolio Theme Starter'), 'Output should contain app name');
        echo "✅ testApplicationRuns passed\n";
    }
}
