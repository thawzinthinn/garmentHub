<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use App\Services\AccessRequests;
use App\Support\AdminDashboardAccess;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class OAuthController extends Controller
{
    public function __construct(private readonly AccessRequests $accessRequests)
    {
        parent::__construct($accessRequests);
    }

    // -------------------
    // Google OAuth
    // -------------------
    public function redirectToGoogle(Request $request)
    {
        if ($request->filled('account_type')) {
            $data = validator($request->query(), [
                'account_type' => ['required', Rule::in(['business_owner', 'supplier', 'employee'])],
                'business_owner_id' => [
                    'required_if:account_type,employee',
                    'nullable',
                    'integer',
                    Rule::exists('users', 'id')->where(function ($query): void {
                        $query->where('account_type', 'business_owner')
                            ->orWhereIn('id', DB::table('model_has_roles as assignments')
                                ->join('roles', 'roles.id', '=', 'assignments.role_id')
                                ->where('assignments.model_type', User::class)
                                ->where('roles.name', 'business_owner')
                                ->select('assignments.model_id'));
                    }),
                ],
            ])->validate();
            $request->session()->put('oauth_registration', $data);
        }
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $providerUser = Socialite::driver('google')->user();

            // Only use Google's email to sign in or link an existing account
            // when Google has confirmed ownership of that address.
            $emailVerified = $providerUser->user['email_verified']
                ?? $providerUser->user['verified_email']
                ?? false;

            if (! filter_var($emailVerified, FILTER_VALIDATE_BOOLEAN)) {
                return redirect()->route('login')
                    ->withErrors(['oauth' => 'Google must verify your email address before you can sign in.']);
            }

            return $this->loginOrRegister($providerUser, 'google');
        } catch (Throwable $exception) {
            report($exception);

            return redirect()->route('login')
                ->withErrors(['oauth' => 'Google sign-in could not be completed. Please try again.']);
        }
    }

    // -------------------
    // GitHub OAuth
    // -------------------
    public function redirectToGithub()
    {
        return Socialite::driver('github')->redirect();
    }

    public function handleGithubCallback()
    {
        try {
            $providerUser = Socialite::driver('github')->user();

            return $this->loginOrRegister($providerUser, 'github');
        } catch (Throwable $exception) {
            report($exception);

            return redirect()->route('login')
                ->withErrors(['oauth' => 'GitHub sign-in could not be completed. Please try again.']);
        }
    }

    // -------------------
    // Login or register user
    // -------------------
    private function loginOrRegister($providerUser, $provider)
    {
        $email = strtolower(trim((string) $providerUser->email));

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return redirect()->route('login')
                ->withErrors(['oauth' => 'This provider account did not return an email address.']);
        }

        $user = User::where('email', $email)->first();

        if ($user) {
            $action = 'login';
        } else {
            $name = trim((string) ($providerUser->name ?: $providerUser->nickname ?: strstr($email, '@', true)));

            if (! session()->has('oauth_registration')) {
                session()->put('oauth_profile', ['name' => $name, 'email' => $email]);
                return redirect()->route('register')->with('status', 'Choose your account type, then continue with Google.');
            }

            // Match the public registration default and create a usable RBAC
            // account for first-time Google sign-ins.
            $registration = session()->pull('oauth_registration');
            session()->forget('oauth_profile');
            $user = DB::transaction(function () use ($name, $email, $registration): User {
                $newUser = User::create([
                    'name' => $name !== '' ? $name : 'Google user',
                    'email' => $email,
                    'password' => Hash::make(Str::random(40)),
                ]);
                $newUser->forceFill([
                    'account_type' => $registration['account_type'],
                    'email_verified_at' => now(),
                ])->save();

                $roleName = match ($registration['account_type']) {
                    'supplier' => 'Supplier', 'employee' => 'employer', default => 'business_owner',
                };
                $role = Role::query()
                    ->where('name', $roleName)
                    ->where('guard_name', 'web')
                    ->first();

                if ($role) {
                    $newUser->assignRole($role);
                }

                if ($registration['account_type'] === 'employee') {
                    $this->accessRequests->requestToJoin(
                        (int) $newUser->getKey(),
                        (int) ($registration['business_owner_id'] ?? 0)
                    );
                }

                return $newUser;
            });
            $action = 'register';
        }

        session([
            'login_method' => $provider,
            'login_action' => $action,
        ]);

        if ($user->two_factor_enabled) {
            session()->regenerate();
            session(['2fa:web:user:id' => $user->id]);

            return redirect()->route('twofactor.verify');
        }
        Auth::login($user);
        session()->regenerate();

        return redirect()->to(AdminDashboardAccess::dashboardUrlFor($user));
    }
}
