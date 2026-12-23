<?php

$ledLightTherapy = ['name' => 'LED Light Therapy Treatment (optional add-on)', 'price' => '$25'];

return [
    'facials' => [
        'title' => 'Facial treatments',
        'intro' => 'Thoughtful treatments for hydration, clarity, renewal and a healthy-looking glow.',
        'groups' => [[
            'title' => 'Facials',
            'wide' => true,
            'items' => [
                ['name' => 'Express Facial', 'duration' => '30 min', 'price' => '$50'],
                ['name' => 'Customized Facial', 'duration' => '60 min', 'price' => '$80'],
                ['name' => 'Relaxation Facial', 'duration' => '60 min', 'price' => '$99'],
                ['name' => 'Clarifying (Acne) Facial', 'duration' => '60 min', 'price' => '$120'],
                ['name' => 'Anti-Aging Facial', 'duration' => '60 min', 'price' => '$120'],
                ['name' => 'Back Facial', 'duration' => '60 min', 'price' => '$99'],
                ['name' => 'Face Bleach', 'duration' => '20 min', 'price' => '$25'],
                ['name' => 'Face and Neck Bleach', 'duration' => '25 min', 'price' => '$30'],
                $ledLightTherapy,
            ],
        ], [
            'title' => 'HydraFacial',
            'wide' => true,
            'square_category' => 'HydraFacial',
            'items' => [
                ['name' => 'Signature HydraFacial', 'duration' => '45 min', 'price' => '$130'],
                ['name' => 'Deluxe HydraFacial', 'duration' => '60 min', 'price' => '$140'],
                ['name' => 'Platinum HydraFacial', 'duration' => '1 hr 15 min', 'price' => '$150'],
            ],
        ]],
    ],
    'body-treatments' => [
        'title' => 'Body treatments',
        'intro' => 'Restorative rituals designed to soften, soothe and bring the body back into balance.',
        'groups' => [[
            'title' => 'Body treatments',
            'wide' => true,
            'items' => [
                ['name' => 'Body Glow', 'duration' => '45 min', 'price' => '$125'],
                ['name' => 'Body Wrap', 'duration' => '1 hr 30 min', 'price' => '$165'],
            ],
        ]],
    ],
    'dermaplaning' => [
        'title' => 'Dermaplaning pricing',
        'intro' => 'Choose focused exfoliation or combine dermaplaning with a complete facial.',
        'groups' => [[
            'title' => 'Dermaplaning',
            'wide' => true,
            'items' => [
                ['name' => 'Dermaplaning', 'duration' => '40 min', 'price' => '$85'],
                ['name' => 'Dermaplaning Facial', 'duration' => '1 hr 15 min', 'price' => '$125'],
            ],
        ]],
    ],
    'micro-needling' => [
        'title' => 'Microneedling pricing',
        'intro' => 'A focused treatment with time for preparation and aftercare guidance.',
        'groups' => [[
            'title' => 'Microneedling',
            'wide' => true,
            'items' => [
                ['name' => 'Full Face', 'price' => '$375'],
                ['name' => 'Full Face & Neck', 'price' => '$400'],
                $ledLightTherapy,
            ],
        ]],
    ],
    'microdermabrasion' => [
        'title' => 'Microdermabrasion pricing',
        'intro' => 'A diamond-tip exfoliation facial designed to reveal a smoother surface.',
        'groups' => [[
            'title' => 'Microdermabrasion',
            'wide' => true,
            'items' => [
                ['name' => 'Diamond Microdermabrasion Facial', 'duration' => '1 hr 15 min', 'price' => '$130'],
            ],
        ]],
    ],
    'massage' => [
        'title' => 'Massage and restorative care',
        'intro' => 'Choose a treatment length that gives you space to unwind and reset.',
        'groups' => [[
            'title' => 'Massage',
            'wide' => true,
            'items' => [
                ['name' => 'Relaxation Massage by Esthetician', 'duration' => '30 min', 'price' => '$50'],
                ['name' => 'Relaxation Massage by Esthetician', 'duration' => '60 min', 'price' => '$70'],
                ['name' => 'Hot Stone Massage', 'duration' => '30 min', 'price' => '$60'],
                ['name' => 'Hot Stone Massage', 'duration' => '60 min', 'price' => '$80'],
                ['name' => 'Foot Massage', 'duration' => '30 min', 'price' => '$50'],
                ['name' => 'Foot Massage', 'duration' => '60 min', 'price' => '$70'],
            ],
        ]],
    ],
    'japanese-head-spa' => [
        'title' => 'Japanese Head Spa pricing',
        'intro' => 'Choose a 45- or 60-minute appointment.',
        'groups' => [[
            'title' => 'Japanese Head Spa',
            'wide' => true,
            'items' => [
                ['name' => 'Japanese Head Spa', 'duration' => '45 min', 'price' => '$99'],
                ['name' => 'Japanese Head Spa', 'duration' => '60 min', 'price' => '$125'],
            ],
        ]],
    ],
    'makeup' => [
        'title' => 'Makeup application',
        'intro' => 'Professional application tailored to your features, style and occasion.',
        'groups' => [[
            'title' => 'Makeup',
            'wide' => true,
            'items' => [
                ['name' => 'Makeup Application', 'duration' => '45 min', 'price' => '$85+'],
            ],
        ]],
    ],
    'waxing' => [
        'title' => 'Waxing',
        'intro' => 'Precise hair removal with time allowed for careful, comfortable service.',
        'groups' => [[
            'title' => 'Waxing',
            'wide' => true,
            'items' => [
                ['name' => 'Eyebrows', 'duration' => '10 min', 'price' => '$18'],
                ['name' => 'Upper Lip', 'duration' => '5 min', 'price' => '$10'],
                ['name' => 'Eyebrow and Upper Lip', 'duration' => '15 min', 'price' => '$25'],
                ['name' => 'Chin', 'duration' => '10 min', 'price' => '$10'],
                ['name' => 'Neck', 'duration' => '10 min', 'price' => '$10'],
                ['name' => 'Sideburns', 'duration' => '10 min', 'price' => '$10'],
                ['name' => 'Full Face (Including Eyebrow Wax)', 'duration' => '25 min', 'price' => '$35'],
                ['name' => 'Under Arm', 'duration' => '10 min', 'price' => '$18'],
                ['name' => 'Half Arms', 'duration' => '12 min', 'price' => '$20'],
                ['name' => 'Full Arms', 'duration' => '15 min', 'price' => '$35'],
                ['name' => 'Chest', 'duration' => '15 min', 'price' => '$35'],
                ['name' => 'Shoulders', 'duration' => '10 min', 'price' => '$25'],
                ['name' => 'Lower Back', 'duration' => '15 min', 'price' => '$30'],
                ['name' => 'Full Back', 'duration' => '25 min', 'price' => '$55'],
                ['name' => 'Stomach', 'duration' => '10 min', 'price' => '$25'],
                ['name' => 'Lower Legs', 'duration' => '15 min', 'price' => '$30'],
                ['name' => 'Full Legs', 'duration' => '30 min', 'price' => '$55'],
                ['name' => 'Bikini (Women Only)', 'duration' => '15 min', 'price' => '$30'],
                ['name' => 'French Bikini (Women Only)', 'duration' => '15 min', 'price' => '$40'],
                ['name' => 'Brazilian (Women Only)', 'duration' => '25 min', 'price' => '$65'],
                ['name' => 'Buttocks (Women Only)', 'duration' => '20 min', 'price' => '$25'],
            ],
        ]],
    ],
    'threading' => [
        'title' => 'Threading',
        'intro' => 'Clean, detailed shaping using the traditional cotton-thread technique.',
        'groups' => [[
            'title' => 'Threading',
            'wide' => true,
            'items' => [
                ['name' => 'Eyebrows', 'duration' => '8 min', 'price' => '$10'],
                ['name' => 'Upper Lip', 'duration' => '5 min', 'price' => '$5'],
                ['name' => 'Eyebrows and Upper Lip', 'duration' => '15 min', 'price' => '$12'],
                ['name' => 'Chin', 'duration' => '5 min', 'price' => '$10'],
                ['name' => 'Sideburns', 'duration' => '10 min', 'price' => '$12'],
                ['name' => 'Forehead', 'duration' => '5 min', 'price' => '$7'],
                ['name' => 'Neck', 'duration' => '7 min', 'price' => '$10'],
                ['name' => 'Full Face (Including Eyebrows)', 'duration' => '20 min', 'price' => '$30'],
            ],
        ]],
    ],
    'tinting' => [
        'title' => 'Tinting and lifting',
        'intro' => 'Subtle definition and lasting polish for brows and lashes.',
        'groups' => [[
            'title' => 'Tinting and lifting',
            'wide' => true,
            'items' => [
                ['name' => 'Eyebrow Tint', 'duration' => '10 min', 'price' => '$20'],
                ['name' => 'Eyelash Tint', 'duration' => '30 min', 'price' => '$30'],
                ['name' => 'Eyebrow and Eyelash Tint', 'duration' => '45 min', 'price' => '$45'],
                ['name' => 'Eyebrow Lamination', 'duration' => '45 min', 'price' => '$55'],
                ['name' => 'Eyelash Lift', 'duration' => '60 min', 'price' => '$65'],
                ['name' => 'Eyebrow Lamination and Tint', 'duration' => '60 min', 'price' => '$70'],
                ['name' => 'Eyelash Lift and Tint', 'duration' => '1 hr 10 min', 'price' => '$85'],
            ],
        ]],
    ],
    'nails' => [
        'title' => 'Nail services',
        'intro' => 'Polished essentials, restorative care and elevated finishing touches for hands and feet.',
        'groups' => [
            [
                'title' => 'Nail services',
                'wide' => true,
                'items' => [
                    ['name' => 'Express Manicure', 'duration' => '20 min', 'price' => '$28'],
                    ['name' => 'Classic Manicure with Polish', 'duration' => '35 min', 'price' => '$35'],
                    ['name' => 'Shellac Manicure', 'duration' => '45 min', 'price' => '$42'],
                    ['name' => 'Spa Manicure with Polish', 'duration' => '45 min', 'price' => '$45'],
                    ['name' => 'Royal Manicure with Polish', 'duration' => '50 min', 'price' => '$55'],
                    ['name' => 'Gel X Full Set', 'duration' => '1 hr 15 min', 'price' => '$65'],
                    ['name' => 'Liquid Gel Full Set', 'duration' => '1 hr 15 min', 'price' => '$90'],
                    ['name' => 'Liquid Gel Fill', 'duration' => '60 min', 'price' => '$60'],
                    ['name' => 'Fresh Gel Overlay', 'duration' => '60 min', 'price' => '$60'],
                    ['name' => 'Gel Overlay Fill', 'duration' => '1 hr 15 min', 'price' => '$65'],
                    ['name' => 'Gel Removal', 'duration' => '30 min', 'price' => '$28'],
                    ['name' => 'Shellac Removal', 'duration' => '15 min', 'price' => '$12'],
                    ['name' => 'Shellac Removal and Treatment', 'duration' => '25 min', 'price' => '$28'],
                    ['name' => 'Acrylic Removal', 'duration' => '30 min', 'price' => '$30'],
                    ['name' => 'Express Pedicure', 'duration' => '30 min', 'price' => '$35'],
                    ['name' => 'Classic Pedicure with Polish', 'duration' => '45 min', 'price' => '$45'],
                    ['name' => 'Shellac Pedicure', 'duration' => '60 min', 'price' => '$52'],
                    ['name' => 'Spa Pedicure with Polish', 'duration' => '60 min', 'price' => '$58'],
                    ['name' => 'Royal Pedicure with Polish', 'duration' => '1 hr 5 min', 'price' => '$65'],
                ],
            ],
            [
                'title' => 'Nail add-ons',
                'items' => [
                    ['name' => 'French Tips (Regular Polish)', 'duration' => '10 min', 'price' => '$12'],
                    ['name' => 'French Tips (Gel Polish)', 'duration' => '10 min', 'price' => '$15'],
                    ['name' => 'Nail Art (Regular Polish)', 'duration' => '10 min', 'price' => '$8+'],
                    ['name' => 'Nail Art (Gel Polish)', 'duration' => '10 min', 'price' => '$10+'],
                    ['name' => 'Cat Eye (Gel Only)', 'duration' => '10 min', 'price' => '$15'],
                    ['name' => 'Paraffin Wax Treatment', 'duration' => '15 min', 'price' => '$12'],
                    ['name' => 'Hot Stone Massage', 'duration' => '15 min', 'price' => '$20'],
                    ['name' => 'Nail Repair (Regular Polish)', 'price' => '$10'],
                    ['name' => 'Nail Repair (Gel Polish)', 'price' => '$15'],
                ],
            ],
            [
                'title' => 'Combos',
                'items' => [
                    ['name' => 'Express Mani/Pedi', 'duration' => '60 min', 'price' => '$55'],
                    ['name' => 'Classic Mani/Pedi', 'duration' => '1 hr 20 min', 'price' => '$70'],
                    ['name' => 'Spa Mani/Pedi', 'duration' => '1 hr 45 min', 'price' => '$92'],
                    ['name' => 'Royal Mani/Pedi', 'duration' => '1 hr 30 min', 'price' => '$99'],
                    ['name' => 'Shellac Mani/Pedi', 'duration' => '1 hr 45 min', 'price' => '$85'],
                ],
            ],
            [
                'title' => 'Kids services',
                'note' => 'For children under 10.',
                'items' => [
                    ['name' => 'Regular Manicure', 'duration' => '20 min', 'price' => '$20'],
                    ['name' => 'Shellac Manicure', 'duration' => '25 min', 'price' => '$30'],
                    ['name' => 'Regular Pedicure', 'duration' => '30 min', 'price' => '$30'],
                    ['name' => 'Shellac Pedicure', 'duration' => '35 min', 'price' => '$35'],
                    ['name' => 'Regular Mani/Pedi', 'duration' => '60 min', 'price' => '$45'],
                    ['name' => 'Shellac Mani/Pedi', 'duration' => '1 hr 5 min', 'price' => '$60'],
                    ['name' => 'Kids Nail Art', 'price' => 'Complimentary'],
                ],
            ],
        ],
    ],
    'nail-recovery' => [
        'title' => 'Gel and nail recovery services',
        'intro' => 'Removal, overlays and maintenance for a polished finish.',
        'groups' => [[
            'title' => 'Nail recovery',
            'wide' => true,
            'items' => [
                ['name' => 'Liquid Gel Full Set', 'duration' => '1 hr 15 min', 'price' => '$90'],
                ['name' => 'Liquid Gel Fill', 'duration' => '60 min', 'price' => '$60'],
                ['name' => 'Fresh Gel Overlay', 'duration' => '60 min', 'price' => '$60'],
                ['name' => 'Gel Overlay Fill', 'duration' => '1 hr 15 min', 'price' => '$65'],
                ['name' => 'Gel Removal', 'duration' => '30 min', 'price' => '$28'],
                ['name' => 'Shellac Removal', 'duration' => '15 min', 'price' => '$12'],
                ['name' => 'Shellac Removal and Treatment', 'duration' => '25 min', 'price' => '$28'],
                ['name' => 'Acrylic Removal', 'duration' => '30 min', 'price' => '$30'],
            ],
        ]],
    ],
];
