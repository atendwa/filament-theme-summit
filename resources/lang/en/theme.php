<?php

declare(strict_types=1);

return [
    'appearance' => [
        'title' => 'Appearance',
        'subheading' => 'What you try is shown at once. Save it, and everyone sees it.',
        'save' => 'Save',
        'saved' => 'Saved for everyone',
        'reset' => 'Back to the defaults',
        'restored' => 'The defaults are back',
        'theme' => [
            'title' => 'Theme',
            'description' => 'Only in local development, and only in your browser: each theme keeps its own colour and fonts.',
        ],
        'colour' => [
            'title' => 'Colour',
            'description' => 'The theme works every shade out from one colour, so that text stays readable whatever you pick.',
            'original' => 'Original',
            'ocean' => 'Ocean',
            'lagoon' => 'Lagoon',
            'forest' => 'Forest',
            'copper' => 'Copper',
            'rose' => 'Rose',
            'plum' => 'Plum',
            'violet' => 'Violet',
            'graphite' => 'Graphite',
            'custom' => 'Your own',
        ],
        'fonts' => [
            'title' => 'Fonts',
            'description' => 'One for headings and large figures, and one for everything else. They come from your own server.',
            'heading' => 'Headings and figures',
            'body' => 'Text',
            'placeholder' => 'The font of the theme',
        ],
        'sample' => [
            'title' => 'Forty-two orders left today',
            'text' => 'Headings carry the character of a page, and text has to be easy to read for a whole day. Look at letters that resemble each other, such as Il1 and O0, and at figures: 1,204,377 and 98.6%.',
        ],
    ],

    'switch' => [
        'title' => 'Theme',
        'mode' => 'Light or dark',
    ],

    'errors' => [
        'code' => 'Error :code',
        'home' => 'Go to the first page',
        'login' => 'Sign in',
        'back' => 'Go back',
        'retry' => 'Try again',
        'wait' => 'Try again in :time.',
        '401' => ['title' => 'Please sign in', 'text' => 'You have to be signed in to see this page.'],
        '403' => ['title' => 'This page is not open to you', 'text' => 'Your account may not see it. If you need it for your work, ask an administrator.'],
        '404' => ['title' => 'This page does not exist', 'text' => 'The address may be wrong, or the page was moved or deleted.'],
        '419' => ['title' => 'This page was open too long', 'text' => 'For your safety it no longer accepts changes. Open it again and repeat the last step.'],
        '429' => ['title' => 'That was too fast', 'text' => 'Too many requests came from you in a short time.'],
        '503' => ['title' => 'We will be right back', 'text' => 'The application is being updated. Nothing is lost.'],
        'server' => ['title' => 'Something broke on our side', 'text' => 'It is not your fault. Try again in a moment.'],
        'request' => ['title' => 'This did not work', 'text' => 'The application did not understand the request.'],
    ],
];
