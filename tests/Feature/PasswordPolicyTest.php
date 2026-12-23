<?php
namespace Tests\Feature;

use Illuminate\Foundation\Testing\{TestCase,RefreshDatabase};
use PHPUnit\Framework\Attributes\DataProvider;

class PasswordPolicyTest extends TestCase
{
    use RefreshDatabase;

    public static function invalidPasswords(): array
    {
        return [
            'seven characters'=>['Aa1!abc'],
            'missing uppercase'=>['abcdef1!'],
            'missing digit'=>['Abcdefg!'],
            'missing symbol'=>['Abcdef12'],
            'space is not a symbol'=>['Abcdef 1'],
            'no letters'=>['1234567!'],
        ];
    }

    #[DataProvider('invalidPasswords')]
    public function test_invalid_password_is_rejected(string $password): void
    {
        $this->post('/register', [
            'name'=>'Tester','email'=>'tester@example.org',
            'password'=>$password,'password_confirmation'=>$password,
        ])->assertSessionHasErrors('password');
        $this->assertDatabaseCount('users',0);
    }

    public function test_eight_characters_with_uppercase_digit_and_symbol_are_enough(): void
    {
        $this->get('/login?join=1')->assertSee('at least 8 characters')->assertDontSee('12 characters');
        $this->post('/register', [
            'name'=>'Tester','email'=>'tester@example.org',
            'password'=>'ABCDEF1#','password_confirmation'=>'ABCDEF1#',
        ])->assertRedirect('/welcome/appearance');
        $this->assertAuthenticated();
    }
}
