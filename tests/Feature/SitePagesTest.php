<?php

namespace Tests\Feature;

use Tests\TestCase;

class SitePagesTest extends TestCase
{
    public function test_content_pages_load(): void
    {
        foreach (array_keys(config('university.pages')) as $page) {
            $this->get("/$page")->assertOk()->assertSee(config("university.pages.$page.title"));
        }
    }

    public function test_every_department_page_loads(): void
    {
        foreach (config('university.faculties') as $fs => $f) {
            foreach ($f['departments'] as $ds => $d) {
                $this->get("/departments/$fs/$ds")->assertOk()->assertSee('Department of ' . $d['name'], false);
            }
        }
    }

    public function test_home_shows_dean_welcome(): void
    {
        $this->get('/')->assertOk()->assertSee('Prof. Sylvester Onyeoma');
    }

    public function test_unknown_department_is_404(): void
    {
        $this->get('/departments/arts/law')->assertNotFound();
    }
}
