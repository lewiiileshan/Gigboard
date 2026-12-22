<?php
namespace App\Controllers;

use App\Core\{Auth, Session, Url, View};
use App\Models\FreelancerProfile;
use App\Models\User;

/** Account details and the signed-in user's profile editor. */
class AccountController
{
    public function index(): void
    {
        $user = Auth::requireLogin();
        View::render('account/index', ['title' => 'Account', 'nav' => 'account', 'user' => $user]);
    }

    public function edit(): void
    {
        $user = Auth::requireLogin();
        View::render('account/edit', [
            'title' => 'Edit profile',
            'nav' => 'account',
            'user' => $user,
            'profile' => $user['role'] === 'freelancer'
                ? (FreelancerProfile::forEdit((int) $user['id']) ?? [])
                : [],
        ]);
    }

    public function update(): void
    {
        $user = Auth::requireLogin();
        Session::checkCsrf();

        $name = $this->text($_POST, 'name');
        $phone = $this->text($_POST, 'phone');
        $bio = $this->text($_POST, 'bio');
        $skills = $this->text($_POST, 'skills');
        $rate = $this->text($_POST, 'hourly_rate');
        $portfolio = $this->text($_POST, 'portfolio_url');
        $error = null;

        if (mb_strlen($name) < 2 || mb_strlen($name) > 100) {
            $error = 'Enter a name between 2 and 100 characters.';
        } elseif ($phone !== '' && !preg_match('/^\+?[0-9 ]{9,15}$/', $phone)) {
            $error = 'Enter a valid phone number or leave it blank.';
        } elseif ($user['role'] === 'freelancer' && mb_strlen($bio) > 2000) {
            $error = 'Your introduction must be 2000 characters or fewer.';
        } elseif ($user['role'] === 'freelancer' && mb_strlen($skills) > 255) {
            $error = 'Skills must be 255 characters or fewer.';
        } elseif ($user['role'] === 'freelancer' && $rate !== '' && (!is_numeric($rate) || $rate <= 0 || $rate > 1000000)) {
            $error = 'Enter an hourly rate between KES 1 and KES 1,000,000, or leave it blank.';
        } elseif ($user['role'] === 'freelancer' && $portfolio !== '' && (
            mb_strlen($portfolio) > 255
            || !filter_var($portfolio, FILTER_VALIDATE_URL)
            || !in_array(strtolower((string) parse_url($portfolio, PHP_URL_SCHEME)), ['http', 'https'], true)
        )) {
            $error = 'Enter a valid http or https portfolio URL, or leave it blank.';
        }

        if ($error) {
            Session::keepOld([
                'name' => $name, 'phone' => $phone, 'bio' => $bio, 'skills' => $skills,
                'hourly_rate' => $rate, 'portfolio_url' => $portfolio,
            ]);
            Session::flash('error', $error);
            Url::redirect('/account/edit');
        }

        User::updateProfile((int) $user['id'], $name, $phone !== '' ? $phone : null);
        if ($user['role'] === 'freelancer') {
            FreelancerProfile::save((int) $user['id'], [
                'bio' => $bio !== '' ? $bio : null,
                'skills' => $skills !== '' ? $skills : null,
                'hourly_rate' => $rate !== '' ? round((float) $rate, 2) : null,
                'portfolio_url' => $portfolio !== '' ? $portfolio : null,
            ]);
        }

        Session::clearOld();
        Session::flash('success', 'Your profile has been updated.');
        Url::redirect('/account');
    }

    private function text(array $source, string $key): string
    {
        $value = $source[$key] ?? '';
        return is_string($value) ? trim($value) : '';
    }
}
