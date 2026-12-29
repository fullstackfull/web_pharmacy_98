<?php

namespace Tests\Support;

use App\Enums\GlobalConstant;

/** The two forms of a role share one list of boxes; a right that is not among them can be given to nobody. */
trait ReadsWhatTheRoleFormsOffer
{
    /** @param list<string> $capabilities */
    private function assertBothRoleFormsOffer(array $capabilities): void
    {
        foreach (['create', 'edit'] as $form) {
            $this->assertStringContainsString(
                'custom-role.partials._rights',
                file_get_contents(resource_path("views/admin-views/custom-role/{$form}.blade.php")),
                $form,
            );
        }

        $boxes = view('admin-views.custom-role.partials._rights', [
            'held' => [],
            'employeeRolePermission' => GlobalConstant::EMPLOYEE_ROLE_MODULE_PERMISSION,
        ])->render();

        $this->assertNotSame([], $capabilities);
        foreach ($capabilities as $capability) {
            $this->assertStringContainsString(
                'name="modules[]" value="' . $capability . '"',
                $boxes,
                "{$capability} is enforced but cannot be granted",
            );
        }
    }
}
