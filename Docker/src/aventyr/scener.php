<?php
// All text och alla val i spelet.
// Nyckeln i 'val' är id:t på den scen man hamnar i, t.ex. 'skogen'.
$scener = [
    'start' => [
        'titel' => 'Vid skogsbrynet',
        'text'  => 'Du står vid kanten av en mörk skog. En stig leder in bland träden och en annan följer ån.',
        'val'   => [
            'skogen' => 'Gå in i skogen',
            'an'     => 'Följ ån',
        ],
    ],
    'skogen' => [
        'titel' => 'I skogen',
        'text'  => 'Det är tyst och mörkt. Längre fram ser du ingången till en grotta.',
        'val'   => [
            'grottan' => 'Gå in i grottan',
            'start'   => 'Gå tillbaka',
        ],
    ],
    'an' => [
        'titel' => 'Vid ån',
        'text'  => 'Vattnet forsar förbi. På andra sidan ån ser du en öppning i berget.',
        'val'   => [
            'grottan' => 'Vada över till öppningen',
            'start'   => 'Gå tillbaka',
        ],
    ],
    'grottan' => [
        'titel' => 'I grottan',
        'text'  => 'Det droppar från taket och luften är kall. Du ser två utgångar, en mot skogen och en mot ån.',
        'val'   => [
            'skogen' => 'Gå ut i skogen',
            'an'     => 'Gå ut till ån',
        ],
    ],
    // Fyll på med fler scener här
];
