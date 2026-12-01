<?php

// CLOTHCARE - DATA STORAGE
// MODUL 1: VARIABEL, TIPE DATA, DAN ARRAY
// Menyimpan data jenis bahan pakaian.
$fabrics = [
    "cotton" => [
        "name" => "Cotton",
        "description" => "Soft, breathable, and comfortable for everyday clothing.",
        "characteristics" => [
            "Soft and comfortable",
            "Highly breathable",
            "Absorbs moisture well"
        ],
        "washing" => "Wash with normal detergent using cold or warm water.",
        "drying" => "Can be air-dried or tumble-dried at moderate temperature.",
        "ironing" => "Iron at medium to high temperature."
    ],

    "denim" => [
        "name" => "Denim",
        "description" => "Strong and durable fabric commonly used for jeans.",
        "characteristics" => [
            "Strong and durable",
            "Thick texture",
            "Suitable for everyday wear"
        ],
        "washing" => "Wash inside out using cold water.",
        "drying" => "Air-dry to help maintain its shape and color.",
        "ironing" => "Iron at medium temperature if needed."
    ],

    "wool" => [
        "name" => "Wool",
        "description" => "Warm fabric that needs gentle washing and special care.",
        "characteristics" => [
            "Warm and insulating",
            "Soft texture",
            "Can shrink if exposed to high heat"
        ],
        "washing" => "Hand wash gently using cold water and wool detergent.",
        "drying" => "Lay flat to dry. Avoid hanging when wet.",
        "ironing" => "Use low temperature with a protective cloth."
    ],

    "silk" => [
        "name" => "Silk",
        "description" => "Smooth and delicate fabric that requires careful handling.",
        "characteristics" => [
            "Smooth and lightweight",
            "Naturally shiny",
            "Delicate fibers"
        ],
        "washing" => "Hand wash gently using cold water and mild detergent.",
        "drying" => "Air-dry away from direct sunlight.",
        "ironing" => "Iron at low temperature while the fabric is slightly damp."
    ]
];

// MODUL 1: ARRAY 
// Menyimpan kategori dan informasi simbol perawatan pakaian.
$careSymbols = [
    [
        "category" => "Washing",
        "symbols" => [
            [
                "symbol" => "Machine Wash",
                "image" => "images/washing/machine-wash.png",
                "meaning" => "Machine wash allowed.",
                "description" => "The garment can be washed using a washing machine."
            ],
            [
                "symbol" => "Hand Wash",
                "image" => "images/washing/hand-wash.png",
                "meaning" => "Hand wash only.",
                "description" => "Wash gently by hand using water."
            ],
            [
                "symbol" => "Do Not Wash",
                "image" => "images/washing/do-not-wash.png",
                "meaning" => "Washing is prohibited.",
                "description" => "The garment should not be washed with water."
            ]
        ]
    ],
    [
        "category" => "Bleaching",
        "symbols" => [
            [
                "symbol" => "Bleaching Allowed",
                "image" => "images/bleaching/bleaching-allowed.png",
                "meaning" => "Bleaching is allowed.",
                "description" => "The garment can be treated with suitable bleaching agents."
            ],
            [
                "symbol" => "Do Not Bleach",
                "image" => "images/bleaching/do-not-bleach.png",
                "meaning" => "Do not use bleach.",
                "description" => "Avoid using bleaching agents to prevent damage to the fabric."
            ],
            [
                "symbol" => "Non-Chlorine Bleach Only",
                "image" => "images/bleaching/non-chlorine-bleach-only.png",
                "meaning" => "Only non-chlorine bleach is allowed.",
                "description" => "Use oxygen-based or other non-chlorine bleach when needed."
            ]
        ]
    ],    
    [
        "category" => "Drying",
        "symbols" => [
            [
                "symbol" => "Tumble Dry Allowed",
                "image" => "images/drying/tumble-dry-allowed.png",
                "meaning" => "Tumble drying is allowed.",
                "description" => "The garment can be dried using a tumble dryer."
            ],
            [
                "symbol" => "Do Not Tumble Dry",
                "image" => "images/drying/do-not-tumble-dry.png",
                "meaning" => "Tumble drying is prohibited.",
                "description" => "Do not use a tumble dryer to dry this garment."
            ],
            [
                "symbol" => "Line Dry",
                "image" => "images/drying/line-dry.png",
                "meaning" => "Dry by hanging on a clothesline.",
                "description" => "Hang the garment on a clothesline and let it air-dry."
            ],
            [
                "symbol" => "Dry Flat",
                "image" => "images/drying/dry-flat.png",
                "meaning" => "Dry in a flat position.",
                "description" => "Lay the garment flat on a suitable surface until it dries."
            ]
        ]
    ],
    [
        "category" => "Ironing",
        "symbols" => [
            [
                "symbol" => "Low Temperature",
                "image" => "images/ironing/low-temperature.png",
                "meaning" => "Iron at low temperature.",
                "description" => "Use a low heat setting, with a maximum temperature of 110°C."
            ],
            [
                "symbol" => "Medium Temperature",
                "image" => "images/ironing/medium-temperature.png",
                "meaning" => "Iron at medium temperature.",
                "description" => "Use a medium heat setting, with a maximum temperature of 150°C."
            ],
            [
                "symbol" => "High Temperature",
                "image" => "images/ironing/high-temperature.png",
                "meaning" => "Iron at high temperature.",
                "description" => "Use a high heat setting, with a maximum temperature of 200°C."
            ],
            [
                "symbol" => "Do Not Steam",
                "image" => "images/ironing/do-not-steam.png",
                "meaning" => "Do not use steam.",
                "description" => "Avoid using the steam function when ironing the garment."
            ],
            [
                "symbol" => "Do Not Iron",
                "image" => "images/ironing/do-not-iron.png",
                "meaning" => "Ironing is prohibited.",
                "description" => "Do not iron the garment, as heat may damage the fabric."
            ]
        ]
    ],    
    [
        "category" => "Dry Cleaning",
        "symbols" => [
            [
                "symbol" => "Dry Clean",
                "image" => "images/dry-cleaning/dry-clean.png",
                "meaning" => "Professional dry cleaning is allowed.",
                "description" => "The garment can be cleaned using a suitable professional dry cleaning process."
            ],
            [
                "symbol" => "Do Not Dry Clean",
                "image" => "images/dry-cleaning/do-not-dry-clean.png",
                "meaning" => "Dry cleaning is prohibited.",
                "description" => "Do not take the garment through a dry cleaning process."
            ],
            [
                "symbol" => "Professional Dry Clean",
                "image" => "images/dry-cleaning/professional-dry-clean.png",
                "meaning" => "Professional dry cleaning with specific requirements.",
                "description" => "The letter inside the circle indicates the permitted dry cleaning process and solvents."
            ]
        ]
    ], 
];

// MODUL 1: ARRAY
// Menyimpan jenis noda dan panduan penanganannya berdasarkan jenis bahan pakaian.
$stains = [
    "coffee" => [
        "name" => "Coffee",
        "description" => "Coffee stains can leave brown marks on clothing.",

        "treatment" => [
            "cotton" => "Rinse with cold water, then gently apply liquid detergent before washing.",
            "denim" => "Blot the stain with a clean cloth and wash with cold water.",
            "wool" => "Gently blot with a damp cloth and use a detergent suitable for wool.",
            "silk" => "Blot carefully with a clean cloth and seek professional cleaning if needed."
        ]
    ],

    "oil" => [
        "name" => "Oil",
        "description" => "Oil stains can leave greasy marks on fabric.",

        "treatment" => [
            "cotton" => "Apply a small amount of liquid detergent to the stain, then wash normally.",
            "denim" => "Blot excess oil and gently apply detergent before washing.",
            "wool" => "Blot carefully without rubbing and consider professional cleaning.",
            "silk" => "Avoid rubbing or applying harsh products. Seek professional cleaning."
        ]
    ],

    "ink" => [
        "name" => "Ink",
        "description" => "Ink stains can leave visible marks that are difficult to remove.",

        "treatment" => [
            "cotton" => "Blot gently with a clean cloth and use a suitable stain remover after testing it.",
            "denim" => "Blot the stain carefully and use a fabric-safe stain remover.",
            "wool" => "Avoid rubbing and consult a professional cleaner.",
            "silk" => "Do not rub or use strong chemicals. Seek professional cleaning."
        ]
    ],

    "mud" => [
        "name" => "Mud",
        "description" => "Mud stains can leave dirt and soil marks on clothing.",

        "treatment" => [
            "cotton" => "Let the mud dry, brush off loose dirt, then wash with detergent.",
            "denim" => "Allow the mud to dry, remove loose dirt, and wash with cold water.",
            "wool" => "Let the mud dry and gently remove loose dirt without scrubbing.",
            "silk" => "Avoid scrubbing. Gently blot and seek professional cleaning if needed."
        ]
    ],

    "blood" => [
        "name" => "Blood",
        "description" => "Blood stains contain proteins that can set into fabric when exposed to heat.",

        "treatment" => [
            "cotton" => "Rinse with cold water and apply a suitable detergent before washing.",
            "denim" => "Rinse with cold water and gently treat with liquid detergent.",
            "wool" => "Blot gently with cold water and use a wool-safe detergent.",
            "silk" => "Avoid rubbing or using hot water. Seek professional cleaning if needed."
        ]
    ]
];

?>