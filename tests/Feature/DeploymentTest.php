<?php
namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\{TestCase, RefreshDatabase};
use Illuminate\Http\UploadedFile;
use PHPUnit\Framework\Attributes\DataProvider;

class DeploymentTest extends TestCase
{
    use RefreshDatabase;

    public static function mounts(): array
    {
        return [
            'local'=>['http://localhost:8000',''],
            'alias'=>['http://planner.test','/finance-planner'],
            'secure root'=>['https://finance.example.com',''],
            'secure alias'=>['https://example.com','/finance-planner'],
            'nested alias'=>['https://example.org','/apps/budget'],
        ];
    }

    // The framework test client trims trailing slashes. Preserve Apache's
    // directory URL so Symfony sees /mount/ when resolving the dashboard.
    protected function prepareUrlForRequest($uri)
    {
        return $uri;
    }

    private function mount(string $origin, string $prefix): string
    {
        // Simulate Apache rewriting the public URL to the front controller.
        // Each request below supplies the full external URI, independent of APP_URL.
        $this->withServerVariables([
            'SCRIPT_NAME'=>$prefix.'/index.php',
            'PHP_SELF'=>$prefix.'/index.php',
            'SCRIPT_FILENAME'=>'/var/www/planner/public/index.php',
            'DOCUMENT_ROOT'=>'/var/www/html',
        ]);
        config([
            'app.allow_registration'=>true,
            'session.path'=>$prefix ?: '/',
            'session.secure'=>str_starts_with($origin,'https:'),
            'session.domain'=>null,
        ]);
        return $origin.$prefix;
    }

    #[DataProvider('mounts')]
    public function test_login_and_session_redirects(string $origin, string $prefix): void
    {
        $root=$this->mount($origin,$prefix);
        $login=$root.'/login';
        $target=$root.'/journal?month=2026-02';
        $credentials=['email'=>'alex@example.org','password'=>'Example123!'];
        $user=User::create(['name'=>'Alex']+$credentials);
        $this->get($target)->assertRedirect($login)->assertSessionHas('url.intended',$target);
        $page=$this->get($login)->assertOk()
            ->assertSee('action="'.$login.'"',false)
            ->assertSee('href="'.$login.'?join=1"',false)
            ->assertSee('href="'.$root.'/assets/pop.css?v=5"',false)
            ->assertSee('src="'.$root.'/assets/navigation.js"',false)
            ->assertSee('href="'.$root.'/favicon.svg"',false)
            ->assertSee('name="_token"',false);
        $this->assertSame($prefix,request()->getBasePath());
        $cookie=$page->getCookie(config('session.cookie'));
        $this->assertSame($prefix ?: '/',$cookie->getPath());
        $this->assertSame(str_starts_with($origin,'https:'),$cookie->isSecure());
        $this->assertTrue($cookie->isHttpOnly());
        $this->assertSame($prefix ?: '/',$page->getCookie('XSRF-TOKEN',false)->getPath());

        $this->from($login)->post($login,[])->assertRedirect($login)->assertSessionHasErrors(['email','password']);
        $this->post($login,['password'=>'wrong']+$credentials)->assertRedirect($login)->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->post($login,$credentials)->assertRedirect($target);
        $this->assertAuthenticatedAs($user);
        $this->get($login)->assertRedirect($root);
        $this->post($root.'/logout')->assertRedirect($login);
        $this->assertGuest();
        $this->post($login,$credentials)->assertRedirect($root);
    }

    #[DataProvider('mounts')]
    public function test_registration_and_welcome(string $origin, string $prefix): void
    {
        $root=$this->mount($origin,$prefix);
        $this->get($root.'/login?join=1')->assertOk()
            ->assertSee('action="'.$root.'/register"',false)->assertSee('href="'.$root.'/login"',false);
        $this->post($root.'/register',[
            'name'=>'Alex','email'=>'alex@example.org','password'=>'Example123!','password_confirmation'=>'Example123!',
        ])->assertRedirect($root.'/welcome/appearance');
        $this->get($root.'/welcome/appearance')->assertOk()->assertSee('action="'.$root.'/welcome/appearance"',false);
        $this->post($root.'/welcome/appearance',['theme'=>'system'])->assertRedirect($root);
        $this->post($root.'/logout')->assertRedirect($root.'/login');
        config(['app.allow_registration'=>false]);
        $this->get($root.'/login?join=1')->assertDontSee('action="'.$root.'/register"',false);
        $this->post($root.'/register')->assertForbidden();
    }

    #[DataProvider('mounts')]
    public function test_navigation_forms_assets_and_queries(string $origin, string $prefix): void
    {
        $root=$this->mount($origin,$prefix);
        $user=User::create(['name'=>'Alex','email'=>'alex@example.org','password'=>'Example123!']);
        $this->actingAs($user);
        $reports=$this->get($root.'/reports?month=2026-05')->assertOk();
        foreach (['journal?month=2026-05','reports?month=2026-04','reports?month=2026-06',
            'reports/year?year=2026','reports/pdf?month=2026-05','profile','settings','guides'] as $link) {
            $reports->assertSee('href="'.$root.'/'.$link.'"',false);
        }
        $reports->assertSee('src="'.$root.'/assets/bunny.png"',false)
            ->assertSee('action="'.$root.'/logout"',false);
        $this->get($root.'/reports/year?year=2026')->assertOk()
            ->assertSee('href="'.$root.'/reports/year/pdf?year=2026"',false)
            ->assertSee('href="'.$root.'/reports?month=2026-05"',false);
        $this->get($root.'/receipts/import')->assertOk()
            ->assertSee('href="'.$root.'/receipt-template.csv"',false);
        $file=UploadedFile::fake()->createWithContent('receipts.csv',
            "date,merchant,description,category,amount,currency\n2026-05-06,Cafe,Tea,Food,3.50,MYR\n");
        $this->post($root.'/receipts/import',['csv'=>$file])->assertOk()
            ->assertSee('action="'.$root.'/receipts/import/confirm"',false);
        $this->post($root.'/receipts/import/confirm',['token'=>session('receipt_import.token')])
            ->assertRedirect($root.'/journal?month=2026-05');
        $id=$user->transactions()->sole()->id;
        $this->get($root.'/entry/'.$id)->assertOk()->assertSee('action="'.$root.'/entry/'.$id.'"',false);

        foreach (['/','/journal','/bills','/plan','/entry','/settings','/profile','/password','/guides',
            '/receipts/import','/reports','/reports/year'] as $path) {
            $html=$this->get($root.$path)->assertOk()->getContent();
            preg_match_all('/\b(?:href|src|action)="([^"#]+)"/',$html,$matches);
            foreach(array_unique($matches[1]) as $url) {
                $this->assertMatchesRegularExpression('~^'.preg_quote($root,'~').'($|[/?])~',$url);
                if ($prefix!=='') $this->assertStringNotContainsString($prefix.$prefix,$url);
            }
        }
    }

    public function test_csrf_and_expired_session_under_alias(): void
    {
        $root=$this->mount('https://example.org','/apps/budget');
        // Enable Laravel's actual CSRF check, normally bypassed during tests.
        $this->app['env']='local';
        $login=$root.'/login';
        $page=$this->get($login)->assertOk();
        $cookie=$page->getCookie(config('session.cookie'));
        $this->withCookie($cookie->getName(),$cookie->getValue());
        $token=session()->token();
        $this->post($login,['_token'=>$token,'email'=>'alex','password'=>'wrong'])
            ->assertRedirect($login)->assertSessionHasErrors('email');
        $this->actingAs(User::create(['name'=>'Alex','email'=>'alex@example.org','password'=>'Example123!']));
        $this->get($root.'/settings')->assertOk();
        session()->invalidate();
        $this->app['auth']->forgetGuards();
        session()->regenerateToken();
        $this->get($root.'/settings')->assertRedirect($login);
        $this->post($login,['_token'=>$token])->assertStatus(419);
    }
}
