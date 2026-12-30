<?php

namespace Tests\Feature;

use App\Http\Requests\Admin\SubCategoryAddRequest;
use App\Http\Requests\Admin\SubCategoryUpdateRequest;
use Illuminate\Support\ViewErrorBag;
use Tests\Support\BuildsTheSettingsTable;
use Tests\TestCase;

/**
 * Sub-categories and sub-sub-categories carry their own icon.
 *
 * The dashboard only ever offered the upload for a top-level category — the field was wrapped in a
 * `$categoryType == 'category'` guard — so every level below it was stuck with the `def.png`
 * placeholder and the storefront's category strip fell back to letter chips for all of them.
 */
class CategoryIconTest extends TestCase
{
    use BuildsTheSettingsTable;

    protected function setUp(): void
    {
        parent::setUp();
        $this->buildTheSettingsTable();
    }

    /** @return array<string, string> the form a category of each level is made with, which is the one it is changed with too */
    private function renderedForms(): array
    {
        return array_map(static fn (int $level): string => view('admin-views.category.partials._fields', [
            'height' => $level,
            'category' => null,
            'languages' => ['en'],
            'defaultLanguage' => 'en',
            'categoryWiseTax' => false,
            'taxVats' => collect(),
            'parentCategories' => collect(),
            'errors' => new ViewErrorBag(),
        ])->render(), ['category' => 0, 'sub_category' => 1, 'sub_sub_category' => 2]);
    }

    private function iconUploadIn(string $form): string
    {
        $this->assertSame(1, preg_match('/<input type="file"[^>]*name="image" id="category-image"[^>]*>/s', $form, $input));

        return $input[0];
    }

    public function test_the_icon_upload_is_no_longer_gated_on_the_category_being_top_level(): void
    {
        foreach ($this->renderedForms() as $form) {
            $this->iconUploadIn($form);
        }

        // The page a category is changed on and the three lists it is made on all take that one form.
        $maker = file_get_contents(resource_path('views/admin-views/category/partials/_maker.blade.php'));
        $edit = file_get_contents(resource_path('views/admin-views/category/category-edit.blade.php'));
        $this->assertStringContainsString('category.partials._fields', $maker);
        $this->assertStringContainsString('category.partials._fields', $edit);
        foreach (['view', 'sub-category-view', 'sub-sub-category-view'] as $list) {
            $this->assertStringContainsString('category.partials._maker', file_get_contents(resource_path("views/admin-views/category/{$list}.blade.php")));
        }
    }

    public function test_every_category_form_still_posts_the_icon_under_the_same_field_name(): void
    {
        // The service maps `image` -> `icon` for any category; a renamed field would save nothing.
        $this->assertSame(3, substr_count(implode($this->renderedForms()), 'name="image" id="category-image"'));
    }

    public function test_the_icon_is_required_only_for_a_main_category(): void
    {
        $required = array_map(fn (string $form): bool => (bool) preg_match('/\srequired\b/', $this->iconUploadIn($form)), $this->renderedForms());

        $this->assertSame(['category' => true, 'sub_category' => false, 'sub_sub_category' => false], $required);
    }

    public function test_an_icon_uploaded_on_a_sub_category_is_validated_like_any_other(): void
    {
        // It used to reach the disk with no rule at all on the add path, and with a hand-written
        // mime list on the update path that rejected the .webp the uploader itself produces.
        // The shared image-rule helper mixes strings with Rule objects, so flattening describes
        // each entry by what it is rather than assuming everything casts to a string.
        $flatten = static fn (mixed $rule): string => implode('|', array_map(
            static fn (mixed $item): string => is_string($item) ? $item : get_debug_type($item),
            is_array($rule) ? $rule : [$rule],
        ));

        $addRules = (new SubCategoryAddRequest())->rules();
        $this->assertArrayHasKey('image', $addRules);
        $this->assertStringContainsString('nullable', $flatten($addRules['image']));
        $this->assertStringContainsString('image', $flatten($addRules['image']));

        $updateRules = (new SubCategoryUpdateRequest())->rules();
        $this->assertArrayHasKey('image', $updateRules);
        $this->assertStringContainsString('nullable', $flatten($updateRules['image']));
        $this->assertStringNotContainsString('mimes:jpg,jpeg,png|max:', $flatten($updateRules['image']));
    }

    public function test_the_sub_category_lists_show_the_icon_column(): void
    {
        foreach (['sub-category-view', 'sub-sub-category-view'] as $view) {
            $blade = file_get_contents(resource_path("views/admin-views/category/{$view}.blade.php"));

            $this->assertStringContainsString('category.partials._leaf-picture', $blade, "{$view} does not show the icon");
        }

        $iconOf = static fn (array $category): string => view('admin-views.category.partials._leaf-picture', ['category' => $category])->render();
        $this->assertStringContainsString(
            'src="https://cdn/real.webp"',
            $iconOf(['defaultname' => 'Serums', 'icon' => 'real.webp', 'icon_full_url' => ['path' => 'https://cdn/real.webp']]),
        );

        // A category with no artwork gets a slot with its first letter, not a grey placeholder image that reads as broken.
        $withoutArtwork = $iconOf(['defaultname' => 'Serums', 'icon' => 'def.png', 'icon_full_url' => ['path' => 'https://cdn/def.png']]);
        $this->assertStringNotContainsString('<img', $withoutArtwork);
        $this->assertStringContainsString('>S</span>', $withoutArtwork);
    }

    public function test_a_category_without_a_real_icon_resolves_to_null_rather_than_a_placeholder_image(): void
    {
        $this->assertNull(category_icon_url(['icon' => 'def.png', 'icon_full_url' => ['path' => 'https://cdn/def.png']]));
        $this->assertNull(category_icon_url(['icon' => null]));
        $this->assertSame(
            'https://cdn/real.webp',
            category_icon_url(['icon' => 'real.webp', 'icon_full_url' => ['path' => 'https://cdn/real.webp']]),
        );
    }
}
