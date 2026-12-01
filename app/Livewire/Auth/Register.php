<?php

namespace App\Livewire\Auth;

use App\Mail\AppMail;
use App\Models\User;
use App\Services\BonusService;
use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class Register extends Component
{

    public $first_name;

    public $last_name;

    public $email;

    public $phone;

    public $country;

    public $gender;

    public $password;

    public $password_confirmation;



    public function register()
    {
        $validated = $this->validate([
            'first_name' => ['required', 'string', 'max:255', 'min:3'],
            'last_name' => ['required', 'string', 'max:255', 'min:3'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'phone' => ['required','min:8','max:13','unique:'.User::class],
            'country' => ['required', 'string'],
            'gender' => ['required', 'string'],
            'password' => ['required',  'confirmed','min:6'],
        ]);

        $referralCode = session('registration_referral_code');
        $referrer = $referralCode
            ? User::where('referral_code', $referralCode)->where('role', 0)->first()
            : null;

        [$insert, $welcomeAward, $referralAward] = DB::transaction(function () use ($validated, $referrer) {
            $user = User::create([
                'first_name' => $validated['first_name'],
                'last_name' => $validated['last_name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'balance' => 0,
                'earnings_balance' => 0,
                'sub_balance' => 0,
                'password' => $validated['password'],
                'gender' => $validated['gender'],
                'country' => $validated['country'],
                'verify_status' => 0,
                'role' => 0,
                'account_status' => 'None',
                'referral_code' => User::generateReferralCode(),
                'referred_by' => $referrer?->id,
            ]);

            $bonusService = app(BonusService::class);
            $welcome = $bonusService->awardConfigured('welcome', $user);
            $referral = $referrer
                ? $bonusService->awardConfigured('referral', $referrer, $user)
                : null;

            return [$user, $welcome, $referral];
        });

        if (!$insert) {
            session()->flash('error', 'An error occurred please try again');
            return redirect('/register');
        }

        $app = config('app.name');
        $userEmail = $validated['email'];
        $full_name = $validated['last_name'] . ' ' . $validated['first_name'];
        $subject = 'Welcome Notification';
        $welcomeBonusMessage = $welcomeAward
            ? 'Your configured welcome bonus of $' . number_format((float) $welcomeAward->amount, 2)
                . ' has been credited to your '
                . ($welcomeAward->destination === 'total_earnings' ? 'Total Earnings' : 'Total Balance') . '.'
            : 'No welcome bonus is currently available for new accounts.';

        $bodyUser = [
            'name' => $full_name,
            'title' => 'Registration',
            'message' => "Welcome to $app. Your account is ready. $welcomeBonusMessage<br><br>"
                . 'Sign in using the email address you registered and the password you chose.',
        ];
        $bodyAdmin = [
            'name' => 'Admin',
            'title' => 'Registration',
            'message' => "A user named $full_name successfully created an account on $app.",
        ];

        try {
            Mail::to($userEmail)->send(new AppMail($subject, $bodyUser));
            Mail::to(config('app.Admin_email'))->send(new AppMail($subject, $bodyAdmin));
        } catch (\Throwable $exception) {
            report($exception);
        }

        if ($referralAward) {
            app(BonusService::class)->emailAward($referralAward, 'Referral bonus credited', 'Referral bonus');
        }

        session()->forget('registration_referral_code');
        session()->flash('success', 'Account created successfully. Check your email for more information.');

        return $this->redirect('/login');
    }

    public function render()
    {
        return view('livewire.auth.register');
    }
}
