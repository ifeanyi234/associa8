<?php
/**
 * Subscription plans shown on the homepage, pricing page and signup form.
 * Keys match the `pricing` values stored in `org-info` (basic / professional / elite).
 * Every listed feature corresponds to a module that exists in the product.
 *
 * price       Monthly price in Nigerian naira (charged through Paystack in kobo).
 * trial_days  Free days before the first payment is due (0 = pay to activate).
 */
return [
    'basic' => [
        'name' => 'Basic',
        'price' => 2500,
        'trial_days' => 30,
        'blurb' => 'For a single society or club getting its records in order.',
        'features' => [
            'Up to 100 members',
            'Member registry & directory',
            'Titles and offices',
            'Attendance records',
            'Document library',
            'Member self-service portal',
        ],
    ],
    'professional' => [
        'name' => 'Professional',
        'price' => 5450,
        'trial_days' => 0,
        'featured' => true,
        'blurb' => 'For fraternities and associations with chapters and an intake process.',
        'features' => [
            'Everything in Basic',
            'Zones & sub-zones for chapters and regions',
            'Admissions pipeline with CBT entrance exams',
            'Annual dues, levies & online payments',
            'Events with bookings and waitlists',
            'Zonal admin roles',
        ],
    ],
    'elite' => [
        'name' => 'Elite',
        'price' => 12500,
        'trial_days' => 0,
        'blurb' => 'For national bodies running every chapter and office on one platform.',
        'features' => [
            'Everything in Professional',
            'Sub-zonal admin roles for local chapters',
            'Bulk applicant and exam-question imports',
            'Member–secretariat messaging',
            'Suspension & reinstatement records',
            'Priority onboarding support',
        ],
    ],
];
