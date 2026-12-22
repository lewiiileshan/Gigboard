<?php
namespace App\Controllers;

use App\Core\{Auth, View};
use App\Models\FreelancerProfile;

/** Signed-in marketplace view for freelancer profiles. */
class FreelancerController
{
    public function show(int $id): void
    {
        $viewer = Auth::requireLogin();
        $profile = FreelancerProfile::find($id) ?? abort(404, 'Freelancer not found');
        $skills = array_values(array_filter(array_map('trim', explode(',', $profile['skills'] ?? ''))));
        $portfolioUrl = trim((string) ($profile['portfolio_url'] ?? ''));
        $scheme = strtolower((string) parse_url($portfolioUrl, PHP_URL_SCHEME));
        if ($portfolioUrl !== '' && (
            !filter_var($portfolioUrl, FILTER_VALIDATE_URL)
            || !in_array($scheme, ['http', 'https'], true)
        )) {
            $portfolioUrl = '';
        }

        View::render('freelancers/show', [
            'title' => $profile['name'],
            'nav' => 'gigs',
            'profile' => $profile,
            'skills' => $skills,
            'portfolioUrl' => $portfolioUrl,
            'isOwner' => (int) $viewer['id'] === (int) $profile['id'],
        ]);
    }
}
