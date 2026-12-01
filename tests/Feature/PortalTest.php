<?php

namespace Tests\Feature;

use App\Mail\ReportAdminMail;
use App\Models\Category;
use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PortalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_guest_can_view_top_page_with_form(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('バグ報告')
            ->assertSee('進行不能バグ');
    }

    public function test_guest_can_post_report_and_admin_mail_is_sent(): void
    {
        Mail::fake();
        $category = Category::first();

        $this->post('/reports', [
            'category_id' => $category->id,
            'player_name' => 'テスト太郎',
            'title' => '壁をすり抜ける',
            'body' => 'ジャンプ中に壁に触るとすり抜けます。',
        ])->assertRedirect('/');

        $this->assertDatabaseHas('reports', ['title' => '壁をすり抜ける', 'status' => 0]);
        Mail::assertSent(ReportAdminMail::class);
    }

    public function test_post_requires_validation(): void
    {
        $this->post('/reports', [])->assertSessionHasErrors(['category_id', 'player_name', 'title', 'body']);
    }

    public function test_status_cannot_be_forged_by_mass_assignment(): void
    {
        Mail::fake();
        $category = Category::first();

        $this->post('/reports', [
            'category_id' => $category->id,
            'player_name' => '攻撃者',
            'title' => '改ざんテスト',
            'body' => 'status=1 で送っても未対応になるはず。',
            'status' => 1,
        ]);

        $this->assertDatabaseHas('reports', ['title' => '改ざんテスト', 'status' => 0]);
    }

    public function test_status_is_not_mass_assignable_on_model(): void
    {
        $category = Category::first();

        // $fillable に status を含めていないため、Model への直接の一括代入でも
        // status は無視され、デフォルトの未対応（0）で登録される。
        $report = Report::create([
            'category_id' => $category->id,
            'player_name' => '直接登録',
            'title' => 'モデル直行テスト',
            'body' => 'status=1 を直接渡しても未対応になるはず。',
            'status' => 1,
        ]);

        $this->assertSame(0, $report->fresh()->status);
    }

    public function test_guest_cannot_access_admin(): void
    {
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_admin_can_view_stats_update_and_delete(): void
    {
        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        $report = Report::where('status', 0)->firstOrFail();

        $this->actingAs($admin)->get('/admin')
            ->assertOk()
            ->assertSee('総報告件数')
            ->assertSee($report->title);

        $this->actingAs($admin)
            ->patch("/admin/reports/{$report->id}", ['status' => 1])
            ->assertRedirect();
        $this->assertSame(1, $report->fresh()->status);

        $this->actingAs($admin)->delete("/admin/reports/{$report->id}")->assertRedirect();
        $this->assertDatabaseMissing('reports', ['id' => $report->id]);
    }

    public function test_admin_list_shows_newest_first_in_id_order(): void
    {
        $category = Category::first();
        foreach (['並び確認A', '並び確認B', '並び確認C'] as $title) {
            Report::create([
                'category_id' => $category->id,
                'player_name' => '順番テスト',
                'title' => $title,
                'body' => '並び順の確認用です。',
            ]);
        }

        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        // 同じ作成時刻でも ID の大きいもの（新しいもの）から順に並ぶこと
        $this->actingAs($admin)->get('/admin')
            ->assertOk()
            ->assertSeeInOrder(['並び確認C', '並び確認B', '並び確認A']);
    }

    public function test_xss_payload_is_escaped_on_admin_page(): void
    {
        Mail::fake();
        $category = Category::first();
        $this->post('/reports', [
            'category_id' => $category->id,
            'player_name' => 'xss',
            'title' => '<script>alert(1)</script>',
            'body' => 'xss test',
        ]);

        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        $response = $this->actingAs($admin)->get('/admin')->assertOk();
        $response->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false);
        $response->assertDontSee('<script>alert(1)</script>', false);
    }
}
