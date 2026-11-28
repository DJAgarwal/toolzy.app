<?php 

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ToolSeeder extends Seeder
{
    public function run()
    {
        $pages = [  
            [
                'page_name' => 'image-converter',
                'category' => 'Image Tools',
                'meta_title' => 'Online Image Converter - Toolzy',
                'meta_description' => 'Convert images to JPG, PNG, WebP, BMP, GIF, and more instantly with Toolzy’s free Image Converter. Batch process, reorder, resize, add watermarks, and preview images—all securely in your browser with no uploads or signups required. Fast, private, and easy to use.',
                'json_ld' => json_encode([
                    '@context' => 'https://schema.org',
                    '@graph' => [
                        [
                            '@type' => 'WebPage',
                            '@id' => url('/tools/image-converter'),
                            'name' => 'Online Image Converter - Toolzy',
                            'url' => url('/tools/image-converter'),
                            'description' => 'Convert images to JPG, PNG, WebP, BMP, GIF, and more instantly with Toolzy’s free Image Converter. Batch process, reorder, resize, add watermarks, and preview images—all securely in your browser with no uploads or signups required. Fast, private, and easy to use.',
                            'inLanguage' => 'en',
                            'mainEntityOfPage' => url('/tools/image-converter')
                        ],
                        [
                            '@type' => 'Organization',
                            'name' => 'Toolzy',
                            'url' => url('/'),
                            'logo' => url('/images/logo.webp'),
                            'contactPoint' => [
                                '@type' => 'ContactPoint',
                                'contactType' => 'Customer Support',
                                'email' => 'dheerajagarwal1995@gmail.com',
                                'availableLanguage' => 'en'
                            ],
                            'sameAs' => [
                                'https://twitter.com/Toolzy',
                                'https://facebook.com/Toolzy'
                            ]
                        ],
                        [
                            "@type"=> "BreadcrumbList",
                            "itemListElement"=> [
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 1,
                                    "name"=> "Home",
                                    "item"=> url('/')
                                ],
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 2,
                                    "name"=> "Tools",
                                    "item"=> url('/tools')
                                ],
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 3,
                                    "name"=> "Image Converter",
                                    "item"=> url('/tools/image-converter')
                                ]
                            ]
                        ],
                        [
                            "@type"=> "SoftwareApplication",
                            "name"=> "Image Converter",
                            "operatingSystem"=> "All",
                            "applicationCategory"=> "UtilitiesApplication",
                            "description"=> "Convert images to JPG, PNG, WebP, BMP, GIF, and more instantly with Toolzy’s free Image Converter. Batch process, reorder, resize, add watermarks, and preview images—all securely in your browser with no uploads or signups required. Fast, private, and easy to use.",
                            "offers"=> [
                            "@type"=> "Offer",
                            "price"=> "0",
                            "priceCurrency"=> "USD"
                            ]
                        ]
                    ]
                ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            ],
            [
                'page_name' => 'image-compressor',
                'category' => 'Image Tools',
                'meta_title' => 'Online Image Compressor - Toolzy',
                'meta_description' => 'Compress images online instantly with Toolzy. Reduce JPG, PNG, WebP, and AVIF file sizes without quality loss. Fast, free, secure, no uploads—works 100% in your browser. Perfect for web, social, and government forms.',
                'json_ld' => json_encode([
                    '@context' => 'https://schema.org',
                    '@graph' => [
                        [
                            '@type' => 'WebPage',
                            '@id' => url('/tools/image-compressor'),
                            'name' => 'Online Image Compressor - Toolzy',
                            'url' => url('/tools/image-compressor'),
                            'description' => 'Compress images online instantly with Toolzy. Reduce JPG, PNG, WebP, and AVIF file sizes without quality loss. Fast, free, secure, no uploads—works 100% in your browser. Perfect for web, social, and government forms.',
                            'inLanguage' => 'en',
                            'mainEntityOfPage' => url('/tools/image-compressor')
                        ],
                        [
                            '@type' => 'Organization',
                            'name' => 'Toolzy',
                            'url' => url('/'),
                            'logo' => url('/images/logo.webp'),
                            'contactPoint' => [
                                '@type' => 'ContactPoint',
                                'contactType' => 'Customer Support',
                                'email' => 'dheerajagarwal1995@gmail.com',
                                'availableLanguage' => 'en'
                            ],
                            'sameAs' => [
                                'https://twitter.com/Toolzy',
                                'https://facebook.com/Toolzy'
                            ]
                        ],
                        [
                            "@type"=> "BreadcrumbList",
                            "itemListElement"=> [
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 1,
                                    "name"=> "Home",
                                    "item"=> url('/')
                                ],
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 2,
                                    "name"=> "Tools",
                                    "item"=> url('/tools')
                                ],
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 3,
                                    "name"=> "Image Compressor",
                                    "item"=> url('/tools/image-compressor')
                                ]
                            ]
                        ],
                        [
                            "@type"=> "SoftwareApplication",
                            "name"=> "Image Compressor",
                            "operatingSystem"=> "All",
                            "applicationCategory"=> "UtilitiesApplication",
                            "description"=> "Compress images online instantly with Toolzy. Reduce JPG, PNG, WebP, and AVIF file sizes without quality loss. Fast, free, secure, no uploads—works 100% in your browser. Perfect for web, social, and government forms.",
                            "offers"=> [
                            "@type"=> "Offer",
                            "price"=> "0",
                            "priceCurrency"=> "USD"
                            ]
                        ]
                    ]
                ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            ], 
            [
                'page_name' => 'pdf-file-merger',
                'category' => 'PDF & Document Tools',
                'meta_title' => 'Online PDF File Merger - Toolzy',
                'meta_description' => 'Easily merge multiple PDF files into one with Toolzy’s free online PDF File Merger. Fast, secure, private and no watermark. Combine PDFs in seconds.',
                'json_ld' => json_encode([
                    '@context' => 'https://schema.org',
                    '@graph' =>[
                        [
                            '@type' => 'WebPage',
                            '@id' => url('/tools/pdf-file-merger'),
                            'name' => 'Online PDF File Merger - Toolzy',
                            'url' => url('/tools/pdf-file-merger'),
                            'description' => 'Toolzy’s PDF File Merger allows you to easily combine multiple PDF documents into one seamless file. No installation, no watermark, private and 100% free.',
                            'inLanguage' => 'en',
                            'mainEntityOfPage' => url('/tools/pdf-file-merger')
                        ],
                        [
                            '@type' => 'Organization',
                            'name' => 'Toolzy',
                            'url' => url('/'),
                            'logo' => url('/images/logo.webp'),
                            'contactPoint' => [
                                '@type' => 'ContactPoint',
                                'contactType' => 'Customer Support',
                                'email' => 'dheerajagarwal1995@gmail.com',
                                'availableLanguage' => 'en'
                            ],
                            'sameAs' => [
                                'https://twitter.com/Toolzy',
                                'https://facebook.com/Toolzy'
                            ]
                        ],
                        [
                            "@type"=> "BreadcrumbList",
                            "itemListElement"=> [
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 1,
                                    "name"=> "Home",
                                    "item"=> url('/')
                                ],
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 2,
                                    "name"=> "Tools",
                                    "item"=> url('/tools')
                                ],
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 3,
                                    "name"=> "Pdf File Merger",
                                    "item"=> url('/tools/pdf-file-merger')
                                ]
                            ]
                        ],
                        [
                            "@type"=> "SoftwareApplication",
                            "name"=> "Pdf File Merger",
                            "operatingSystem"=> "All",
                            "applicationCategory"=> "UtilitiesApplication",
                            "description"=> "Toolzy’s PDF File Merger allows you to easily combine multiple PDF documents into one seamless file. No installation, no watermark, private and 100% free.",
                            "offers"=> [
                            "@type"=> "Offer",
                            "price"=> "0",
                            "priceCurrency"=> "USD"
                            ]
                        ]
                    ]
                ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            ],
            [
                'page_name' => 'text-file-merger',
                'category' => 'PDF & Document Tools',
                'meta_title' => 'Online Text File Merger - Toolzy',
                'meta_description' => 'Merge multiple files into one seamlessly with Toolzy’s free online Text File Merger. Quickly combine your documents without any software installation.',
                'json_ld' => json_encode([
                    '@context' => 'https://schema.org',
                    '@graph' =>[
                        [
                            '@type' => 'WebPage',
                            '@id' => url('/tools/text-file-merger'),
                            'name' => 'Online Text File Merger - Toolzy',
                            'url' => url('/tools/text-file-merger'),
                            'description' => 'Toolzy’s Text File Merger tool allows you to combine multiple text files into a single file effortlessly. Perfect for organizing documents or simplifying file management.',
                            'inLanguage' => 'en',
                            'mainEntityOfPage' => url('/tools/text-file-merger')
                        ],
                        [
                            '@type' => 'Organization',
                            'name' => 'Toolzy',
                            'url' => url('/'),
                            'logo' => url('/images/logo.webp'),
                            'contactPoint' => [
                                '@type' => 'ContactPoint',
                                'contactType' => 'Customer Support',
                                'email' => 'dheerajagarwal1995@gmail.com',
                                'availableLanguage' => 'en'
                            ],
                            'sameAs' => [
                                'https://twitter.com/Toolzy',
                                'https://facebook.com/Toolzy'
                            ]
                        ],
                        [
                            "@type"=> "BreadcrumbList",
                            "itemListElement"=> [
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 1,
                                    "name"=> "Home",
                                    "item"=> url('/')
                                ],
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 2,
                                    "name"=> "Tools",
                                    "item"=> url('/tools')
                                ],
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 3,
                                    "name"=> "Text File Merger",
                                    "item"=> url('/tools/text-file-merger')
                                ]
                            ]
                        ],
                        [
                            "@type"=> "SoftwareApplication",
                            "name"=> "Text File Merger",
                            "operatingSystem"=> "All",
                            "applicationCategory"=> "UtilitiesApplication",
                            "description"=> "Toolzy’s Text File Merger tool allows you to combine multiple text files into a single file effortlessly. Perfect for organizing documents or simplifying file management.",
                            "offers"=> [
                            "@type"=> "Offer",
                            "price"=> "0",
                            "priceCurrency"=> "USD"
                            ]
                        ]
                    ]
                ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            ],
            [
                'page_name' => 'qr-code-generator',
                'category' => 'Miscellaneous',
                'meta_title' => 'Online QR Code Generator - Toolzy',
                'meta_description' => 'Generate QR codes easily with Toolzy’s free QR Code Generator. Convert any text, URL, or other information into a scannable QR code for seamless sharing and access.',
                'json_ld' => json_encode([
                    '@context' => 'https://schema.org',
                    '@graph' =>[
                        [
                            '@type' => 'WebPage',
                            '@id' => url('/tools/qr-code-generator'),
                            'name' => 'Online QR Code Generator - Toolzy',
                            'url' => url('/tools/qr-code-generator'),
                            'description' => 'Toolzy’s QR Code Generator creates scannable QR codes for URLs, text, or any other information to enhance digital accessibility and sharing.',
                            'inLanguage' => 'en',
                            'mainEntityOfPage' => url('/tools/qr-code-generator')
                        ],
                        [
                            '@type' => 'Organization',
                            'name' => 'Toolzy',
                            'url' => url('/'),
                            'logo' => url('/images/logo.webp'),
                            'contactPoint' => [
                                '@type' => 'ContactPoint',
                                'contactType' => 'Customer Support',
                                'email' => 'dheerajagarwal1995@gmail.com',
                                'availableLanguage' => 'en'
                            ],
                            'sameAs' => [
                                'https://twitter.com/Toolzy',
                                'https://facebook.com/Toolzy'
                            ]
                        ],
                        [
                            "@type"=> "BreadcrumbList",
                            "itemListElement"=> [
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 1,
                                    "name"=> "Home",
                                    "item"=> url('/')
                                ],
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 2,
                                    "name"=> "Tools",
                                    "item"=> url('/tools')
                                ],
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 3,
                                    "name"=> "QR Code Generator",
                                    "item"=> url('/tools/qr-code-generator')
                                ]
                            ]
                        ],
                        [
                            "@type"=> "SoftwareApplication",
                            "name"=> "QR Code Generator",
                            "operatingSystem"=> "All",
                            "applicationCategory"=> "UtilitiesApplication",
                            "description"=> "Toolzy’s QR Code Generator creates scannable QR codes for URLs, text, or any other information to enhance digital accessibility and sharing.",
                            "offers"=> [
                            "@type"=> "Offer",
                            "price"=> "0",
                            "priceCurrency"=> "USD"
                            ]
                        ]
                    ]
                ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            ],
            [
                'page_name' => 'online-notepad',
                'category' => 'Text Utilities',
                'meta_title' => 'Online Notepad - Toolzy',
                'meta_description' => 'Create and save notes easily with Toolzy’s free Online Notepad. Perfect for jotting down ideas, making lists, and keeping track of your thoughts on the go.',
                'json_ld' => json_encode([
                    '@context' => 'https://schema.org',
                    '@graph' =>[
                        [
                            '@type' => 'WebPage',
                            '@id' => url('/tools/online-notepad'),
                            'name' => 'Online Notepad - Toolzy',
                            'url' => url('/tools/online-notepad'),
                            'description' => 'Toolzy’s Online Notepad lets you create, edit, and save notes instantly, making it a convenient and efficient tool for taking quick notes and keeping your thoughts organized.',
                            'inLanguage' => 'en',
                            'mainEntityOfPage' => url('/tools/online-notepad')
                        ],
                        [
                            '@type' => 'Organization',
                            'name' => 'Toolzy',
                            'url' => url('/'),
                            'logo' => url('/images/logo.webp'),
                            'contactPoint' => [
                                '@type' => 'ContactPoint',
                                'contactType' => 'Customer Support',
                                'email' => 'dheerajagarwal1995@gmail.com',
                                'availableLanguage' => 'en'
                            ],
                            'sameAs' => [
                                'https://twitter.com/Toolzy',
                                'https://facebook.com/Toolzy'
                            ]
                        ],
                        [
                            "@type"=> "BreadcrumbList",
                            "itemListElement"=> [
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 1,
                                    "name"=> "Home",
                                    "item"=> url('/')
                                ],
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 2,
                                    "name"=> "Tools",
                                    "item"=> url('/tools')
                                ],
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 3,
                                    "name"=> "Online Notepad",
                                    "item"=> url('/tools/online-notepad')
                                ]
                            ]
                        ],
                        [
                            "@type"=> "SoftwareApplication",
                            "name"=> "Online Notepad",
                            "operatingSystem"=> "All",
                            "applicationCategory"=> "UtilitiesApplication",
                            "description"=> "Toolzy’s Online Notepad lets you create, edit, and save notes instantly, making it a convenient and efficient tool for taking quick notes and keeping your thoughts organized.",
                            "offers"=> [
                            "@type"=> "Offer",
                            "price"=> "0",
                            "priceCurrency"=> "USD"
                            ]
                        ]
                    ]
                ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            ],
            [
                'page_name' => 'base64-encoder-decoder',
                'category' => 'Developer & SEO Tools',
                'meta_title' => 'Online Base64 Encoder and Decoder - Toolzy',
                'meta_description' => 'Easily encode and decode Base64 with Toolzy’s free online Base64 Encoder and Decoder. Quickly convert text and files to Base64 and vice versa for secure transmission and storage.',
                'json_ld' => json_encode([
                    '@context' => 'https://schema.org',
                    '@graph' =>[
                        [
                            '@type' => 'WebPage',
                            '@id' => url('/tools/base64-encoder-decoder'),
                            'name' => 'Online Base64 Encoder and Decoder - Toolzy',
                            'url' => url('/tools/base64-encoder-decoder'),
                            'description' => 'Toolzy’s Base64 Encoder and Decoder allows you to quickly encode and decode Base64 strings. Perfect for encoding data for secure transmission or decoding encoded data for easier access.',
                            'inLanguage' => 'en',
                            'mainEntityOfPage' => url('/tools/base64-encoder-decoder')
                        ],
                        [
                            '@type' => 'Organization',
                            'name' => 'Toolzy',
                            'url' => url('/'),
                            'logo' => url('/images/logo.webp'),
                            'contactPoint' => [
                                '@type' => 'ContactPoint',
                                'contactType' => 'Customer Support',
                                'email' => 'dheerajagarwal1995@gmail.com',
                                'availableLanguage' => 'en'
                            ],
                            'sameAs' => [
                                'https://twitter.com/Toolzy',
                                'https://facebook.com/Toolzy'
                            ]
                        ],
                        [
                            "@type"=> "BreadcrumbList",
                            "itemListElement"=> [
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 1,
                                    "name"=> "Home",
                                    "item"=> url('/')
                                ],
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 2,
                                    "name"=> "Tools",
                                    "item"=> url('/tools')
                                ],
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 3,
                                    "name"=> "Base64 Encoder Decoder",
                                    "item"=> url('/tools/base64-encoder-decoder')
                                ]
                            ]
                        ],
                        [
                            "@type"=> "SoftwareApplication",
                            "name"=> "Base64 Encoder Decoder",
                            "operatingSystem"=> "All",
                            "applicationCategory"=> "UtilitiesApplication",
                            "description"=> "Toolzy’s Base64 Encoder and Decoder allows you to quickly encode and decode Base64 strings. Perfect for encoding data for secure transmission or decoding encoded data for easier access.",
                            "offers"=> [
                            "@type"=> "Offer",
                            "price"=> "0",
                            "priceCurrency"=> "USD"
                            ]
                        ]
                    ]
                ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            ],            
            [
                'page_name' => 'json-formatter-validator',
                'category' => 'Developer & SEO Tools',
                'meta_title' => 'Online JSON Formatter and Validator - Toolzy',
                'meta_description' => 'Toolzy’s JSON Formatter and Validator helps you format and validate JSON data instantly. Ensure your JSON is properly structured and error-free with this easy-to-use online tool.',
                'json_ld' => json_encode([
                    '@context' => 'https://schema.org',
                    '@graph' =>[
                        [
                            '@type' => 'WebPage',
                            '@id' => url('/tools/json-formatter-validator'),
                            'name' => 'Online JSON Formatter and Validator - Toolzy',
                            'url' => url('/tools/json-formatter-validator'),
                            'description' => 'Toolzy’s JSON Formatter and Validator helps you format and validate JSON data to ensure it’s properly structured and error-free.',
                            'inLanguage' => 'en',
                            'mainEntityOfPage' => url('/tools/json-formatter-validator')
                        ],
                        [
                            '@type' => 'Organization',
                            'name' => 'Toolzy',
                            'url' => url('/'),
                            'logo' => url('/images/logo.webp'),
                            'contactPoint' => [
                                '@type' => 'ContactPoint',
                                'contactType' => 'Customer Support',
                                'email' => 'dheerajagarwal1995@gmail.com',
                                'availableLanguage' => 'en'
                            ],
                            'sameAs' => [
                                'https://twitter.com/Toolzy',
                                'https://facebook.com/Toolzy'
                            ]
                        ],
                        [
                            "@type"=> "BreadcrumbList",
                            "itemListElement"=> [
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 1,
                                    "name"=> "Home",
                                    "item"=> url('/')
                                ],
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 2,
                                    "name"=> "Tools",
                                    "item"=> url('/tools')
                                ],
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 3,
                                    "name"=> "Json Formatter Validator",
                                    "item"=> url('/tools/json-formatter-validator')
                                ]
                            ]
                        ],
                        [
                            "@type"=> "SoftwareApplication",
                            "name"=> "Json Formatter Validator",
                            "operatingSystem"=> "All",
                            "applicationCategory"=> "UtilitiesApplication",
                            "description"=> "Toolzy’s JSON Formatter and Validator helps you format and validate JSON data to ensure it’s properly structured and error-free.",
                            "offers"=> [
                            "@type"=> "Offer",
                            "price"=> "0",
                            "priceCurrency"=> "USD"
                            ]
                        ]
                    ]
                ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            ],
            [
                'page_name' => 'random-password-generator',
                'category' => 'Security',
                'meta_title' => 'Online Random Password Generator - Toolzy',
                'meta_description' => 'Generate strong, secure random passwords with Toolzy’s free online Password Generator. Perfect for improving your online security quickly and easily.',
                'json_ld' => json_encode([
                    '@context' => 'https://schema.org',
                    '@graph' =>[
                        [
                            '@type' => 'WebPage',
                            '@id' => url('/tools/random-password-generator'),
                            'name' => 'Online Random Password Generator - Toolzy',
                            'url' => url('/tools/random-password-generator'),
                            'description' => 'Toolzy’s Random Password Generator creates strong and secure passwords instantly to help keep your online accounts safe and protected.',
                            'inLanguage' => 'en',
                            'mainEntityOfPage' => url('/tools/random-password-generator')
                        ],
                        [
                            '@type' => 'Organization',
                            'name' => 'Toolzy',
                            'url' => url('/'),
                            'logo' => url('/images/logo.webp'),
                            'contactPoint' => [
                                '@type' => 'ContactPoint',
                                'contactType' => 'Customer Support',
                                'email' => 'dheerajagarwal1995@gmail.com',
                                'availableLanguage' => 'en'
                            ],
                            'sameAs' => [
                                'https://twitter.com/Toolzy',
                                'https://facebook.com/Toolzy'
                            ]
                        ],
                        [
                            "@type"=> "BreadcrumbList",
                            "itemListElement"=> [
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 1,
                                    "name"=> "Home",
                                    "item"=> url('/')
                                ],
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 2,
                                    "name"=> "Tools",
                                    "item"=> url('/tools')
                                ],
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 3,
                                    "name"=> "Random Password Generator",
                                    "item"=> url('/tools/random-password-generator')
                                ]
                            ]
                        ],
                        [
                            "@type"=> "SoftwareApplication",
                            "name"=> "Random Password Generator",
                            "operatingSystem"=> "All",
                            "applicationCategory"=> "UtilitiesApplication",
                            "description"=> "Toolzy’s Random Password Generator creates strong and secure passwords instantly to help keep your online accounts safe and protected.",
                            "offers"=> [
                            "@type"=> "Offer",
                            "price"=> "0",
                            "priceCurrency"=> "USD"
                            ]
                        ]
                    ]
                ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            ],  
            [
                'page_name' => 'word-character-counter',
                'category' => 'Text Utilities',
                'meta_title' => 'Online Word and Character Counter - Toolzy',
                'meta_description' => 'Use Toolzy’s Word and Character Counter to quickly calculate the number of words and characters in your text. Perfect for writing, editing, and content analysis.',
                'json_ld' => json_encode([
                    '@context' => 'https://schema.org',
                    '@graph' =>[
                        [
                            '@type' => 'WebPage',
                            '@id' => url('/tools/word-character-counter'),
                            'name' => 'Online Word and Character Counter - Toolzy',
                            'url' => url('/tools/word-character-counter'),
                            'description' => 'Toolzy’s Word and Character Counter helps you calculate word and character counts instantly. Useful for writers, editors, and anyone in need of text analysis.',
                            'inLanguage' => 'en',
                            'mainEntityOfPage' => url('/tools/word-character-counter')
                        ],
                        [
                            '@type' => 'Organization',
                            'name' => 'Toolzy',
                            'url' => url('/'),
                            'logo' => url('/images/logo.webp'),
                            'contactPoint' => [
                                '@type' => 'ContactPoint',
                                'contactType' => 'Customer Support',
                                'email' => 'dheerajagarwal1995@gmail.com',
                                'availableLanguage' => 'en'
                            ],
                            'sameAs' => [
                                'https://twitter.com/Toolzy',
                                'https://facebook.com/Toolzy'
                            ]
                        ],
                        [
                            "@type"=> "BreadcrumbList",
                            "itemListElement"=> [
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 1,
                                    "name"=> "Home",
                                    "item"=> url('/')
                                ],
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 2,
                                    "name"=> "Tools",
                                    "item"=> url('/tools')
                                ],
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 3,
                                    "name"=> "Word Character Counter",
                                    "item"=> url('/tools/word-character-counter')
                                ]
                            ]
                        ],
                        [
                            "@type"=> "SoftwareApplication",
                            "name"=> "Word Character Counter",
                            "operatingSystem"=> "All",
                            "applicationCategory"=> "UtilitiesApplication",
                            "description"=> "Toolzy’s Word and Character Counter helps you calculate word and character counts instantly. Useful for writers, editors, and anyone in need of text analysis.",
                            "offers"=> [
                            "@type"=> "Offer",
                            "price"=> "0",
                            "priceCurrency"=> "USD"
                            ]
                        ]
                    ]
                ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            ],     
            [
                'page_name' => 'text-case-converter',
                'category' => 'Text Utilities',
                'meta_title' => 'Online Text Case Converter - Toolzy',
                'meta_description' => 'Instantly convert your text to uppercase, lowercase, sentence case, capitalized case, or toggle case with Toolzy’s free Text Case Converter. Easy, fast, and online.',
                'json_ld' => json_encode([
                    '@context' => 'https://schema.org',
                    '@graph' =>[
                        [
                            '@type' => 'WebPage',
                            '@id' => url('/tools/text-case-converter'),
                            'name' => 'Online Text Case Converter - Toolzy',
                            'url' => url('/tools/text-case-converter'),
                            'description' => 'Use Toolzy’s Text Case Converter to quickly switch your text between uppercase, lowercase, capitalized case, sentence case, and toggle case. Simplify your text formatting easily.',
                            'inLanguage' => 'en',
                            'mainEntityOfPage' => url('/tools/text-case-converter')
                        ],
                        [
                            '@type' => 'Organization',
                            'name' => 'Toolzy',
                            'url' => url('/'),
                            'logo' => url('/images/logo.webp'),
                            'contactPoint' => [
                                '@type' => 'ContactPoint',
                                'contactType' => 'Customer Support',
                                'email' => 'dheerajagarwal1995@gmail.com',
                                'availableLanguage' => 'en'
                            ],
                            'sameAs' => [
                                'https://twitter.com/Toolzy',
                                'https://facebook.com/Toolzy'
                            ]
                        ],
                        [
                            "@type"=> "BreadcrumbList",
                            "itemListElement"=> [
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 1,
                                    "name"=> "Home",
                                    "item"=> url('/')
                                ],
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 2,
                                    "name"=> "Tools",
                                    "item"=> url('/tools')
                                ],
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 3,
                                    "name"=> "Text Case Converter",
                                    "item"=> url('/tools/text-case-converter')
                                ]
                            ]
                        ],
                        [
                            "@type"=> "SoftwareApplication",
                            "name"=> "Text Case Converter",
                            "operatingSystem"=> "All",
                            "applicationCategory"=> "UtilitiesApplication",
                            "description"=> "Use Toolzy’s Text Case Converter to quickly switch your text between uppercase, lowercase, capitalized case, sentence case, and toggle case. Simplify your text formatting easily.",
                            "offers"=> [
                            "@type"=> "Offer",
                            "price"=> "0",
                            "priceCurrency"=> "USD"
                            ]
                        ]
                    ]
                ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            ], 
            [
                'page_name' => 'url-encoder-decoder',
                'category' => 'Developer & SEO Tools',
                'meta_title' => 'Online URL Encoder and Decoder - Toolzy',
                'meta_description' => 'Easily encode and decode URLs with Toolzy’s free online URL Encoder and Decoder tool. Simplify URL encoding and decoding for your web development needs.',
                'json_ld' => json_encode([
                    '@context' => 'https://schema.org',
                    '@graph' =>[
                        [
                            '@type' => 'WebPage',
                            '@id' => url('/tools/url-encoder-decoder'),
                            'name' => 'Online URL Encoder and Decoder - Toolzy',
                            'url' => url('/tools/url-encoder-decoder'),
                            'description' => 'Toolzy’s URL Encoder and Decoder tool helps you quickly and accurately encode and decode URLs for your web applications.',
                            'inLanguage' => 'en',
                            'mainEntityOfPage' => url('/tools/url-encoder-decoder')
                        ],
                        [
                            '@type' => 'Organization',
                            'name' => 'Toolzy',
                            'url' => url('/'),
                            'logo' => url('/images/logo.webp'),
                            'contactPoint' => [
                                '@type' => 'ContactPoint',
                                'contactType' => 'Customer Support',
                                'email' => 'dheerajagarwal1995@gmail.com',
                                'availableLanguage' => 'en'
                            ],
                            'sameAs' => [
                                'https://twitter.com/Toolzy',
                                'https://facebook.com/Toolzy'
                            ]
                        ],
                        [
                            "@type"=> "BreadcrumbList",
                            "itemListElement"=> [
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 1,
                                    "name"=> "Home",
                                    "item"=> url('/')
                                ],
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 2,
                                    "name"=> "Tools",
                                    "item"=> url('/tools')
                                ],
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 3,
                                    "name"=> "Url Encoder Decoder",
                                    "item"=> url('/tools/url-encoder-decoder')
                                ]
                            ]
                        ],
                        [
                            "@type"=> "SoftwareApplication",
                            "name"=> "Url Encoder Decoder",
                            "operatingSystem"=> "All",
                            "applicationCategory"=> "UtilitiesApplication",
                            "description"=> "Toolzy’s URL Encoder and Decoder tool helps you quickly and accurately encode and decode URLs for your web applications.",
                            "offers"=> [
                            "@type"=> "Offer",
                            "price"=> "0",
                            "priceCurrency"=> "USD"
                            ]
                        ]
                    ]
                ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            ],
            
            [
                'page_name' => 'text-to-slug-generator',
                'category' => 'Developer & SEO Tools',
                'meta_title' => 'Online Text to Slug Generator - Toolzy',
                'meta_description' => 'Generate SEO-friendly slugs for your content with Toolzy’s free Text to Slug Generator. Convert your text into clean, readable slugs for better URL optimization.',
                'json_ld' => json_encode([
                    '@context' => 'https://schema.org',
                    '@graph' =>[
                        [
                            '@type' => 'WebPage',
                            '@id' => url('/tools/text-to-slug-generator'),
                            'name' => 'Online Text to Slug Generator - Toolzy',
                            'url' => url('/tools/text-to-slug-generator'),
                            'description' => 'Toolzy’s Text to Slug Generator converts your content into SEO-friendly slugs to help optimize URLs for better search engine ranking and readability.',
                            'inLanguage' => 'en',
                            'mainEntityOfPage' => url('/tools/text-to-slug-generator')
                        ],
                        [
                            '@type' => 'Organization',
                            'name' => 'Toolzy',
                            'url' => url('/'),
                            'logo' => url('/images/logo.webp'),
                            'contactPoint' => [
                                '@type' => 'ContactPoint',
                                'contactType' => 'Customer Support',
                                'email' => 'dheerajagarwal1995@gmail.com',
                                'availableLanguage' => 'en'
                            ],
                            'sameAs' => [
                                'https://twitter.com/Toolzy',
                                'https://facebook.com/Toolzy'
                            ]
                        ],
                        [
                            "@type"=> "BreadcrumbList",
                            "itemListElement"=> [
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 1,
                                    "name"=> "Home",
                                    "item"=> url('/')
                                ],
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 2,
                                    "name"=> "Tools",
                                    "item"=> url('/tools')
                                ],
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 3,
                                    "name"=> "Text To Slug Generator",
                                    "item"=> url('/tools/text-to-slug-generator')
                                ]
                            ]
                        ],
                        [
                            "@type"=> "SoftwareApplication",
                            "name"=> "Text To Slug Generator",
                            "operatingSystem"=> "All",
                            "applicationCategory"=> "UtilitiesApplication",
                            "description"=> "Toolzy’s Text to Slug Generator converts your content into SEO-friendly slugs to help optimize URLs for better search engine ranking and readability.",
                            "offers"=> [
                            "@type"=> "Offer",
                            "price"=> "0",
                            "priceCurrency"=> "USD"
                            ]
                        ]
                    ]
                ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            ],   
            [
                'page_name' => 'remove-duplicate-lines',
                'category' => 'Text Utilities',
                'meta_title' => 'Online Remove Duplicate Lines from Text - Toolzy',
                'meta_description' => 'Easily remove duplicate lines from any text with Toolzy’s online Duplicate Line Remover. Fast, simple, and effective for cleaning up your text.',
                'json_ld' => json_encode([
                    '@context' => 'https://schema.org',
                    '@graph' => [
                        [
                            '@type' => 'WebPage',
                            '@id' => url('/tools/remove-duplicate-lines'),
                            'name' => 'Online Remove Duplicate Lines from Text - Toolzy',
                            'url' => url('/tools/remove-duplicate-lines'),
                            'description' => 'Toolzy’s Remove Duplicate Lines Tool helps you clean up your text by deleting repeated lines quickly and easily.',
                            'inLanguage' => 'en',
                            'mainEntityOfPage' => url('/tools/remove-duplicate-lines')
                        ],
                        [
                            '@type' => 'Organization',
                            'name' => 'Toolzy',
                            'url' => url('/'),
                            'logo' => url('/images/logo.webp'),
                            'contactPoint' => [
                                '@type' => 'ContactPoint',
                                'contactType' => 'Customer Support',
                                'email' => 'dheerajagarwal1995@gmail.com',
                                'availableLanguage' => 'en'
                            ],
                            'sameAs' => [
                                'https://twitter.com/Toolzy',
                                'https://facebook.com/Toolzy'
                            ]
                        ],
                        [
                            "@type"=> "BreadcrumbList",
                            "itemListElement"=> [
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 1,
                                    "name"=> "Home",
                                    "item"=> url('/')
                                ],
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 2,
                                    "name"=> "Tools",
                                    "item"=> url('/tools')
                                ],
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 3,
                                    "name"=> "Remove Duplicate Lines",
                                    "item"=> url('/tools/remove-duplicate-lines')
                                ]
                            ]
                        ],
                        [
                            "@type"=> "SoftwareApplication",
                            "name"=> "Remove Duplicate Lines",
                            "operatingSystem"=> "All",
                            "applicationCategory"=> "UtilitiesApplication",
                            "description"=> "Toolzy’s Remove Duplicate Lines Tool helps you clean up your text by deleting repeated lines quickly and easily.",
                            "offers"=> [
                            "@type"=> "Offer",
                            "price"=> "0",
                            "priceCurrency"=> "USD"
                            ]
                        ]
                    ]
                ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            ],
            [
                'page_name' => 'jwt-decoder',
                'category' => 'Developer & SEO Tools',
                'meta_title' => 'Online JWT Decoder & Validator - Toolzy',
                'meta_description' => 'Decode and validate JWT tokens instantly in your browser. View claims, expiration dates, headers, payloads, and verify signatures securely without uploading data.',
                'json_ld' => json_encode([
                    '@context' => 'https://schema.org',
                    '@graph' => [
                        [
                            '@type' => 'WebPage',
                            '@id' => url('/tools/jwt-decoder'),
                            'name' => 'Online JWT Decoder & Validator - Toolzy',
                            'url' => url('/tools/jwt-decoder'),
                            'description' => 'Decode and validate JWT tokens instantly in your browser. View claims, expiration dates, headers, payloads, and verify signatures securely without uploading data.',
                            'inLanguage' => 'en',
                            'mainEntityOfPage' => url('/tools/jwt-decoder')
                        ],
                        [
                            '@type' => 'Organization',
                            'name' => 'Toolzy',
                            'url' => url('/'),
                            'logo' => url('/images/logo.webp'),
                            'contactPoint' => [
                                '@type' => 'ContactPoint',
                                'contactType' => 'Customer Support',
                                'email' => 'dheerajagarwal1995@gmail.com',
                                'availableLanguage' => 'en'
                            ],
                            'sameAs' => [
                                'https://twitter.com/Toolzy',
                                'https://facebook.com/Toolzy'
                            ]
                        ],
                        [
                            "@type"=> "BreadcrumbList",
                            "itemListElement"=> [
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 1,
                                    "name"=> "Home",
                                    "item"=> url('/')
                                ],
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 2,
                                    "name"=> "Tools",
                                    "item"=> url('/tools')
                                ],
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 3,
                                    "name"=> "JWT Decoder",
                                    "item"=> url('/tools/jwt-decoder')
                                ]
                            ]
                        ],
                        [
                            "@type"=> "SoftwareApplication",
                            "name"=> "JWT Decoder & Validator",
                            "operatingSystem"=> "All",
                            "applicationCategory"=> "DeveloperApplication",
                            "description"=> "Decode and validate JWT tokens instantly in your browser. View claims, expiration dates, headers, payloads, and verify signatures securely without uploading data.",
                            "offers"=> [
                                "@type"=> "Offer",
                                "price"=> "0",
                                "priceCurrency"=> "USD"
                            ]
                        ]
                    ]
                ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            ],
            [
                'page_name' => 'regex-tester',
                'category' => 'Developer & SEO Tools',
                'meta_title' => 'Online Live Regex Match Tester and Validator - Toolzy',
                'meta_description' => 'Test regular expressions instantly in your browser. Validate regex patterns, highlight matches, inspect capture groups, and debug expressions with live results.',
                'json_ld' => json_encode([
                    '@context' => 'https://schema.org',
                    '@graph' => [
                        [
                            '@type' => 'WebPage',
                            '@id' => url('/tools/regex-tester'),
                            'name' => 'Online Live Regex Match Tester and Validator - Toolzy',
                            'url' => url('/tools/regex-tester'),
                            'description' => 'Test regular expressions instantly in your browser. Validate regex patterns, highlight matches, inspect capture groups, and debug expressions with live results.',
                            'inLanguage' => 'en',
                            'mainEntityOfPage' => url('/tools/regex-tester')
                        ],
                        [
                            '@type' => 'Organization',
                            'name' => 'Toolzy',
                            'url' => url('/'),
                            'logo' => url('/images/logo.webp'),
                            'contactPoint' => [
                                '@type' => 'ContactPoint',
                                'contactType' => 'Customer Support',
                                'email' => 'dheerajagarwal1995@gmail.com',
                                'availableLanguage' => 'en'
                            ],
                            'sameAs' => [
                                'https://twitter.com/Toolzy',
                                'https://facebook.com/Toolzy'
                            ]
                        ],
                        [
                            "@type"=> "BreadcrumbList",
                            "itemListElement"=> [
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 1,
                                    "name"=> "Home",
                                    "item"=> url('/')
                                ],
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 2,
                                    "name"=> "Tools",
                                    "item"=> url('/tools')
                                ],
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 3,
                                    "name"=> "Regex Tester & Validator",
                                    "item"=> url('/tools/regex-tester')
                                ]
                            ]
                        ],
                        [
                            "@type"=> "SoftwareApplication",
                            "name"=> "Regex Tester & Validator",
                            "operatingSystem"=> "All",
                            "applicationCategory"=> "DeveloperApplication",
                            "description"=> "Test regular expressions instantly in your browser. Validate regex patterns, highlight matches, inspect capture groups, and debug expressions with live results.",
                            "offers"=> [
                                "@type"=> "Offer",
                                "price"=> "0",
                                "priceCurrency"=> "USD"
                            ]
                        ]
                    ]
                ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            ],
            [
                'page_name' => 'uuid-generator',
                'category' => 'Developer & SEO Tools',
                'meta_title' => 'Online UUID v1 v4 Bulk Generator - Toolzy',
                'meta_description' => 'Generate UUIDs instantly in your browser. Supports UUID v1 and v4, bulk generation, duplicate checking, export options, and developer-friendly formatting.',
                'json_ld' => json_encode([
                    '@context' => 'https://schema.org',
                    '@graph' => [
                        [
                            '@type' => 'WebPage',
                            '@id' => url('/tools/uuid-generator'),
                            'name' => 'Online UUID v1 v4 Bulk Generator - Toolzy',
                            'url' => url('/tools/uuid-generator'),
                            'description' => 'Generate UUIDs instantly in your browser. Supports UUID v1 and v4, bulk generation, duplicate checking, export options, and developer-friendly formatting.',
                            'inLanguage' => 'en',
                            'mainEntityOfPage' => url('/tools/uuid-generator')
                        ],
                        [
                            '@type' => 'Organization',
                            'name' => 'Toolzy',
                            'url' => url('/'),
                            'logo' => url('/images/logo.webp'),
                            'contactPoint' => [
                                '@type' => 'ContactPoint',
                                'contactType' => 'Customer Support',
                                'email' => 'dheerajagarwal1995@gmail.com',
                                'availableLanguage' => 'en'
                            ],
                            'sameAs' => [
                                'https://twitter.com/Toolzy',
                                'https://facebook.com/Toolzy'
                            ]
                        ],
                        [
                            "@type"=> "BreadcrumbList",
                            "itemListElement"=> [
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 1,
                                    "name"=> "Home",
                                    "item"=> url('/')
                                ],
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 2,
                                    "name"=> "Tools",
                                    "item"=> url('/tools')
                                ],
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 3,
                                    "name"=> "UUID Generator",
                                    "item"=> url('/tools/uuid-generator')
                                ]
                            ]
                        ],
                        [
                            "@type"=> "SoftwareApplication",
                            "name"=> "UUID Generator",
                            "operatingSystem"=> "All",
                            "applicationCategory"=> "DeveloperApplication",
                            "description"=> "Generate UUIDs instantly in your browser. Supports UUID v1 and v4, bulk generation, duplicate checking, export options, and developer-friendly formatting.",
                            "offers"=> [
                                "@type"=> "Offer",
                                "price"=> "0",
                                "priceCurrency"=> "USD"
                            ]
                        ]
                    ]
                ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            ],
            [
                'page_name' => 'timestamp-converter',
                'category' => 'Developer & SEO Tools',
                'meta_title' => 'Online Unix Timestamp Converter & Epoch Time Tool - Toolzy',
                'meta_description' => 'Convert Unix timestamps to human-readable dates and dates to timestamps instantly. Supports UTC, local time, milliseconds, timezone conversion, and analysis.',
                'json_ld' => json_encode([
                    '@context' => 'https://schema.org',
                    '@graph' => [
                        [
                            '@type' => 'WebPage',
                            '@id' => url('/tools/timestamp-converter'),
                            'name' => 'Online Unix Timestamp Converter & Epoch Time Tool - Toolzy',
                            'url' => url('/tools/timestamp-converter'),
                            'description' => 'Convert Unix timestamps to human-readable dates and dates to timestamps instantly. Supports UTC, local time, milliseconds, timezone conversion, and analysis.',
                            'inLanguage' => 'en',
                            'mainEntityOfPage' => url('/tools/timestamp-converter')
                        ],
                        [
                            '@type' => 'Organization',
                            'name' => 'Toolzy',
                            'url' => url('/'),
                            'logo' => url('/images/logo.webp'),
                            'contactPoint' => [
                                '@type' => 'ContactPoint',
                                'contactType' => 'Customer Support',
                                'email' => 'dheerajagarwal1995@gmail.com',
                                'availableLanguage' => 'en'
                            ],
                            'sameAs' => [
                                'https://twitter.com/Toolzy',
                                'https://facebook.com/Toolzy'
                            ]
                        ],
                        [
                            "@type"=> "BreadcrumbList",
                            "itemListElement"=> [
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 1,
                                    "name"=> "Home",
                                    "item"=> url('/')
                                ],
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 2,
                                    "name"=> "Tools",
                                    "item"=> url('/tools')
                                ],
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 3,
                                    "name"=> "Unix Timestamp Converter",
                                    "item"=> url('/tools/timestamp-converter')
                                ]
                            ]
                        ],
                        [
                            "@type"=> "SoftwareApplication",
                            "name"=> "Unix Timestamp Converter",
                            "operatingSystem"=> "All",
                            "applicationCategory"=> "DeveloperApplication",
                            "description"=> "Convert Unix timestamps to human-readable dates and dates to timestamps instantly. Supports UTC, local time, milliseconds, timezone conversion, and analysis.",
                            "offers"=> [
                                "@type"=> "Offer",
                                "price"=> "0",
                                "priceCurrency"=> "USD"
                            ]
                        ]
                    ]
                ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            ],
            [
                'page_name' => 'json-csv-converter',
                'category' => 'Developer & SEO Tools',
                'meta_title' => 'Online Free JSON to CSV & CSV to JSON Converter - Toolzy',
                'meta_description' => 'Convert JSON to CSV and CSV to JSON instantly in your browser. Supports nested objects, arrays, file uploads, data validation, and downloadable exports.',
                'json_ld' => json_encode([
                    '@context' => 'https://schema.org',
                    '@graph' => [
                        [
                            '@type' => 'WebPage',
                            '@id' => url('/tools/json-csv-converter'),
                            'name' => 'Online Free JSON to CSV & CSV to JSON Converter - Toolzy',
                            'url' => url('/tools/json-csv-converter'),
                            'description' => 'Convert JSON to CSV and CSV to JSON instantly in your browser. Supports nested objects, arrays, file uploads, data validation, and downloadable exports.',
                            'inLanguage' => 'en',
                            'mainEntityOfPage' => url('/tools/json-csv-converter')
                        ],
                        [
                            '@type' => 'Organization',
                            'name' => 'Toolzy',
                            'url' => url('/'),
                            'logo' => url('/images/logo.webp'),
                            'contactPoint' => [
                                '@type' => 'ContactPoint',
                                'contactType' => 'Customer Support',
                                'email' => 'dheerajagarwal1995@gmail.com',
                                'availableLanguage' => 'en'
                            ],
                            'sameAs' => [
                                'https://twitter.com/Toolzy',
                                'https://facebook.com/Toolzy'
                            ]
                        ],
                        [
                            "@type"=> "BreadcrumbList",
                            "itemListElement"=> [
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 1,
                                    "name"=> "Home",
                                    "item"=> url('/')
                                ],
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 2,
                                    "name"=> "Tools",
                                    "item"=> url('/tools')
                                ],
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 3,
                                    "name"=> "JSON ↔ CSV Converter",
                                    "item"=> url('/tools/json-csv-converter')
                                ]
                            ]
                        ],
                        [
                            "@type"=> "SoftwareApplication",
                            "name"=> "JSON ↔ CSV Converter",
                            "operatingSystem"=> "All",
                            "applicationCategory"=> "DeveloperApplication",
                            "description"=> "Convert JSON to CSV and CSV to JSON instantly in your browser. Supports nested objects, arrays, file uploads, data validation, and downloadable exports.",
                            "offers"=> [
                                "@type"=> "Offer",
                                "price"=> "0",
                                "priceCurrency"=> "USD"
                            ]
                        ]
                    ]
                ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            ],
            [
                'page_name' => 'cron-generator',
                'category' => 'Developer & SEO Tools',
                'meta_title' => 'Online Cron Expression Generator & Validator - Toolzy',
                'meta_description' => 'Build, validate, parse, and understand cron expressions instantly. Generate cron schedules, preview next run times, and convert cron syntax into human-readable descriptions.',
                'json_ld' => json_encode([
                    '@context' => 'https://schema.org',
                    '@graph' => [
                        [
                            '@type' => 'WebPage',
                            '@id' => url('/tools/cron-generator'),
                            'name' => 'Online Cron Expression Generator & Validator - Toolzy',
                            'url' => url('/tools/cron-generator'),
                            'description' => 'Build, validate, parse, and understand cron expressions instantly. Generate cron schedules, preview next run times, and convert cron syntax into human-readable descriptions.',
                            'inLanguage' => 'en',
                            'mainEntityOfPage' => url('/tools/cron-generator')
                        ],
                        [
                            '@type' => 'Organization',
                            'name' => 'Toolzy',
                            'url' => url('/'),
                            'logo' => url('/images/logo.webp'),
                            'contactPoint' => [
                                '@type' => 'ContactPoint',
                                'contactType' => 'Customer Support',
                                'email' => 'dheerajagarwal1995@gmail.com',
                                'availableLanguage' => 'en'
                            ],
                            'sameAs' => [
                                'https://twitter.com/Toolzy',
                                'https://facebook.com/Toolzy'
                            ]
                        ],
                        [
                            "@type"=> "BreadcrumbList",
                            "itemListElement"=> [
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 1,
                                    "name"=> "Home",
                                    "item"=> url('/')
                                ],
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 2,
                                    "name"=> "Tools",
                                    "item"=> url('/tools')
                                ],
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 3,
                                    "name"=> "Cron Expression Generator",
                                    "item"=> url('/tools/cron-generator')
                                ]
                            ]
                        ],
                        [
                            "@type"=> "SoftwareApplication",
                            "name"=> "Cron Expression Generator",
                            "operatingSystem"=> "All",
                            "applicationCategory"=> "DeveloperApplication",
                            "description"=> "Build, validate, parse, and understand cron expressions instantly. Generate cron schedules, preview next run times, and convert cron syntax into human-readable descriptions.",
                            "offers"=> [
                                "@type"=> "Offer",
                                "price"=> "0",
                                "priceCurrency"=> "USD"
                            ]
                        ]
                    ]
                ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            ],
            [
                'page_name' => 'json-diff-checker',
                'category' => 'Developer & SEO Tools',
                'meta_title' => 'Online JSON Diff Checker & Compare Tool - Toolzy',
                'meta_description' => 'Compare two JSON documents instantly in your browser. Detect changed values, added fields, removed fields, and structural differences with side-by-side reports.',
                'json_ld' => json_encode([
                    '@context' => 'https://schema.org',
                    '@graph' => [
                        [
                            '@type' => 'WebPage',
                            '@id' => url('/tools/json-diff-checker'),
                            'name' => 'Online JSON Diff Checker & Compare Tool - Toolzy',
                            'url' => url('/tools/json-diff-checker'),
                            'description' => 'Compare two JSON documents instantly in your browser. Detect changed values, added fields, removed fields, and structural differences with side-by-side reports.',
                            'inLanguage' => 'en',
                            'mainEntityOfPage' => url('/tools/json-diff-checker')
                        ],
                        [
                            '@type' => 'Organization',
                            'name' => 'Toolzy',
                            'url' => url('/'),
                            'logo' => url('/images/logo.webp'),
                            'contactPoint' => [
                                '@type' => 'ContactPoint',
                                'contactType' => 'Customer Support',
                                'email' => 'dheerajagarwal1995@gmail.com',
                                'availableLanguage' => 'en'
                            ],
                            'sameAs' => [
                                'https://twitter.com/Toolzy',
                                'https://facebook.com/Toolzy'
                            ]
                        ],
                        [
                            "@type"=> "BreadcrumbList",
                            "itemListElement"=> [
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 1,
                                    "name"=> "Home",
                                    "item"=> url('/')
                                ],
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 2,
                                    "name"=> "Tools",
                                    "item"=> url('/tools')
                                ],
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 3,
                                    "name"=> "JSON Diff Checker",
                                    "item"=> url('/tools/json-diff-checker')
                                ]
                            ]
                        ],
                        [
                            "@type"=> "SoftwareApplication",
                            "name"=> "JSON Diff Checker",
                            "operatingSystem"=> "All",
                            "applicationCategory"=> "DeveloperApplication",
                            "description"=> "Compare two JSON documents instantly in your browser. Detect changed values, added fields, removed fields, and structural differences with side-by-side reports.",
                            "offers"=> [
                                "@type"=> "Offer",
                                "price"=> "0",
                                "priceCurrency"=> "USD"
                            ]
                        ]
                    ]
                ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            ],
            [
                'page_name' => 'hash-generator',
                'category' => 'Developer & SEO Tools',
                'meta_title' => 'Online Hash Generator & Checker (MD5, SHA1, SHA256, SHA512) - Toolzy',
                'meta_description' => 'Generate and verify cryptographic hashes instantly. Supports MD5, SHA1, SHA256, SHA512, file hashing, checksum verification, and secure browser-based processing.',
                'json_ld' => json_encode([
                    '@context' => 'https://schema.org',
                    '@graph' => [
                        [
                            '@type' => 'WebPage',
                            '@id' => url('/tools/hash-generator'),
                            'name' => 'Online Hash Generator & Checker (MD5, SHA1, SHA256, SHA512) - Toolzy',
                            'url' => url('/tools/hash-generator'),
                            'description' => 'Generate and verify cryptographic hashes instantly. Supports MD5, SHA1, SHA256, SHA512, file hashing, checksum verification, and secure browser-based processing.',
                            'inLanguage' => 'en',
                            'mainEntityOfPage' => url('/tools/hash-generator')
                        ],
                        [
                            '@type' => 'Organization',
                            'name' => 'Toolzy',
                            'url' => url('/'),
                            'logo' => url('/images/logo.webp'),
                            'contactPoint' => [
                                '@type' => 'ContactPoint',
                                'contactType' => 'Customer Support',
                                'email' => 'dheerajagarwal1995@gmail.com',
                                'availableLanguage' => 'en'
                            ],
                            'sameAs' => [
                                'https://twitter.com/Toolzy',
                                'https://facebook.com/Toolzy'
                            ]
                        ],
                        [
                            "@type"=> "BreadcrumbList",
                            "itemListElement"=> [
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 1,
                                    "name"=> "Home",
                                    "item"=> url('/')
                                ],
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 2,
                                    "name"=> "Tools",
                                    "item"=> url('/tools')
                                ],
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 3,
                                    "name"=> "Hash Generator",
                                    "item"=> url('/tools/hash-generator')
                                ]
                            ]
                        ],
                        [
                            "@type"=> "SoftwareApplication",
                            "name"=> "Hash Generator & Checker",
                            "operatingSystem"=> "All",
                            "applicationCategory"=> "DeveloperApplication",
                            "description"=> "Generate and verify cryptographic hashes instantly. Supports MD5, SHA1, SHA256, SHA512, file hashing, checksum verification, and secure browser-based processing.",
                            "offers"=> [
                                "@type"=> "Offer",
                                "price"=> "0",
                                "priceCurrency"=> "USD"
                            ]
                        ]
                    ]
                ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            ],
            [
                'page_name' => 'sql-formatter',
                'category' => 'Developer & SEO Tools',
                'meta_title' => 'Online SQL Formatter, Beautifier & Validator - Toolzy',
                'meta_description' => 'Format, beautify, minify, and validate SQL queries instantly in your browser. Supports MySQL, PostgreSQL, SQL Server, syntax highlighting, and query analysis.',
                'json_ld' => json_encode([
                    '@context' => 'https://schema.org',
                    '@graph' => [
                        [
                            '@type' => 'WebPage',
                            '@id' => url('/tools/sql-formatter'),
                            'name' => 'Online SQL Formatter, Beautifier & Validator - Toolzy',
                            'url' => url('/tools/sql-formatter'),
                            'description' => 'Format, beautify, minify, and validate SQL queries instantly in your browser. Supports MySQL, PostgreSQL, SQL Server, syntax highlighting, and query analysis.',
                            'inLanguage' => 'en',
                            'mainEntityOfPage' => url('/tools/sql-formatter')
                        ],
                        [
                            '@type' => 'Organization',
                            'name' => 'Toolzy',
                            'url' => url('/'),
                            'logo' => url('/images/logo.webp'),
                            'contactPoint' => [
                                '@type' => 'ContactPoint',
                                'contactType' => 'Customer Support',
                                'email' => 'dheerajagarwal1995@gmail.com',
                                'availableLanguage' => 'en'
                            ],
                            'sameAs' => [
                                'https://twitter.com/Toolzy',
                                'https://facebook.com/Toolzy'
                            ]
                        ],
                        [
                            "@type"=> "BreadcrumbList",
                            "itemListElement"=> [
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 1,
                                    "name"=> "Home",
                                    "item"=> url('/')
                                ],
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 2,
                                    "name"=> "Tools",
                                    "item"=> url('/tools')
                                ],
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 3,
                                    "name"=> "SQL Formatter",
                                    "item"=> url('/tools/sql-formatter')
                                ]
                            ]
                        ],
                        [
                            "@type"=> "SoftwareApplication",
                            "name"=> "SQL Formatter & Validator",
                            "operatingSystem"=> "All",
                            "applicationCategory"=> "DeveloperApplication",
                            "description"=> "Format, beautify, minify, and validate SQL queries instantly in your browser. Supports MySQL, PostgreSQL, SQL Server, syntax highlighting, and query analysis.",
                            "offers"=> [
                                "@type"=> "Offer",
                                "price"=> "0",
                                "priceCurrency"=> "USD"
                            ]
                        ]
                    ]
                ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            ],
            [
                'page_name' => 'xml-formatter',
                'category' => 'Developer & SEO Tools',
                'meta_title' => 'Online XML Formatter, Validator & Beautifier - Toolzy',
                'meta_description' => 'Format, beautify, validate, minify, and analyze XML documents instantly. Supports XML validation, tree view visualization, and downloadable exports.',
                'json_ld' => json_encode([
                    '@context' => 'https://schema.org',
                    '@graph' => [
                        [
                            '@type' => 'WebPage',
                            '@id' => url('/tools/xml-formatter'),
                            'name' => 'XML Formatter, Validator & Beautifier Online - Free | Toolzy',
                            'url' => url('/tools/xml-formatter'),
                            'description' => 'Format, beautify, validate, minify, and analyze XML documents instantly. Supports XML validation, tree view visualization, and downloadable exports.',
                            'inLanguage' => 'en',
                            'mainEntityOfPage' => url('/tools/xml-formatter')
                        ],
                        [
                            '@type' => 'Organization',
                            'name' => 'Toolzy',
                            'url' => url('/'),
                            'logo' => url('/images/logo.webp'),
                            'contactPoint' => [
                                '@type' => 'ContactPoint',
                                'contactType' => 'Customer Support',
                                'email' => 'dheerajagarwal1995@gmail.com',
                                'availableLanguage' => 'en'
                            ],
                            'sameAs' => [
                                'https://twitter.com/Toolzy',
                                'https://facebook.com/Toolzy'
                            ]
                        ],
                        [
                            "@type"=> "BreadcrumbList",
                            "itemListElement"=> [
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 1,
                                    "name"=> "Home",
                                    "item"=> url('/')
                                ],
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 2,
                                    "name"=> "Tools",
                                    "item"=> url('/tools')
                                ],
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 3,
                                    "name"=> "XML Formatter",
                                    "item"=> url('/tools/xml-formatter')
                                ]
                            ]
                        ],
                        [
                            "@type"=> "SoftwareApplication",
                            "name"=> "XML Formatter & Validator",
                            "operatingSystem"=> "All",
                            "applicationCategory"=> "DeveloperApplication",
                            "description"=> "Format, beautify, validate, minify, and analyze XML documents instantly. Supports XML validation, tree view visualization, and downloadable exports.",
                            "offers"=> [
                                "@type"=> "Offer",
                                "price"=> "0",
                                "priceCurrency"=> "USD"
                            ]
                        ]
                    ]
                ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            ],
            [
                'page_name' => 'javascript-formatter',
                'category' => 'Developer & SEO Tools',
                'meta_title' => 'JavaScript Formatter, Beautifier & Minifier - Free JS Tool | Toolzy',
                'meta_description' => 'Format, beautify, minify, validate, and analyze JavaScript instantly in your browser. Improve readability, reduce file size, inspect code structure, and optimize scripts.',
                'json_ld' => json_encode([
                    '@context' => 'https://schema.org',
                    '@graph' => [
                        [
                            '@type' => 'WebPage',
                            '@id' => url('/tools/javascript-formatter'),
                            'name' => 'JavaScript Formatter, Beautifier & Minifier - Free JS Tool | Toolzy',
                            'url' => url('/tools/javascript-formatter'),
                            'description' => 'Format, beautify, minify, validate, and analyze JavaScript instantly in your browser. Improve readability, reduce file size, inspect code structure, and optimize scripts.',
                            'inLanguage' => 'en',
                            'mainEntityOfPage' => url('/tools/javascript-formatter')
                        ],
                        [
                            '@type' => 'Organization',
                            'name' => 'Toolzy',
                            'url' => url('/'),
                            'logo' => url('/images/logo.webp'),
                            'contactPoint' => [
                                '@type' => 'ContactPoint',
                                'contactType' => 'Customer Support',
                                'email' => 'dheerajagarwal1995@gmail.com',
                                'availableLanguage' => 'en'
                            ],
                            'sameAs' => [
                                'https://twitter.com/Toolzy',
                                'https://facebook.com/Toolzy'
                            ]
                        ],
                        [
                            "@type"=> "BreadcrumbList",
                            "itemListElement"=> [
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 1,
                                    "name"=> "Home",
                                    "item"=> url('/')
                                ],
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 2,
                                    "name"=> "Tools",
                                    "item"=> url('/tools')
                                ],
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 3,
                                    "name"=> "JavaScript Formatter",
                                    "item"=> url('/tools/javascript-formatter')
                                ]
                            ]
                        ],
                        [
                            "@type"=> "SoftwareApplication",
                            "name"=> "JavaScript Formatter & Minifier",
                            "operatingSystem"=> "All",
                            "applicationCategory"=> "DeveloperApplication",
                            "description"=> "Format, beautify, minify, validate, and analyze JavaScript instantly in your browser. Improve readability, reduce file size, inspect code structure, and optimize scripts.",
                            "offers"=> [
                                "@type"=> "Offer",
                                "price"=> "0",
                                "priceCurrency"=> "USD"
                            ],
                            "publisher" => [
                                "@type" => "Organization",
                                "name" => "Toolzy",
                                "url" => url('/')
                            ]
                        ]
                    ]
                ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            ],                                                                                   
            [
                'page_name' => 'css-formatter',
                'category' => 'Developer & SEO Tools',
                'meta_title' => 'CSS Formatter, Beautifier & Minifier - Free Online CSS Tool | Toolzy',
                'meta_description' => 'Format, beautify, minify, and analyze CSS instantly in your browser. Improve readability, reduce file size, validate structure, and optimize stylesheets.',
                'json_ld' => json_encode([
                    '@context' => 'https://schema.org',
                    '@graph' => [
                        [
                            '@type' => 'WebPage',
                            '@id' => url('/tools/css-formatter'),
                            'name' => 'CSS Formatter, Beautifier & Minifier - Toolzy',
                            'url' => url('/tools/css-formatter'),
                            'description' => 'A comprehensive CSS tool to format, minify, and analyze stylesheets directly in your browser.',
                            'inLanguage' => 'en',
                            'mainEntityOfPage' => url('/tools/css-formatter')
                        ],
                        [
                            '@type' => 'SoftwareApplication',
                            'name' => 'CSS Formatter & Minifier',
                            'operatingSystem' => 'All',
                            'applicationCategory' => 'DeveloperApplication',
                            'description' => 'Format, beautify, minify, and analyze CSS instantly in your browser.',
                            'offers' => [
                                '@type' => 'Offer',
                                'price' => '0',
                                'priceCurrency' => 'USD'
                            ],
                            'publisher' => [
                                '@type' => 'Organization',
                                'name' => 'Toolzy',
                                'url' => url('/')
                            ]
                        ],
                        [
                            "@type"=> "BreadcrumbList",
                            "itemListElement"=> [
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 1,
                                    "name"=> "Home",
                                    "item"=> url('/')
                                ],
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 2,
                                    "name"=> "Tools",
                                    "item"=> url('/tools')
                                ],
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 3,
                                    "name"=> "CSS Formatter",
                                    "item"=> url('/tools/css-formatter')
                                ]
                            ]
                        ]
                    ]
                ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            ],
            [
                'page_name' => 'html-formatter',
                'category' => 'Developer & SEO Tools',
                'meta_title' => 'HTML Formatter, Beautifier & Minifier - Free Online HTML Tool | Toolzy',
                'meta_description' => 'Format, beautify, minify, validate, and analyze HTML instantly in your browser. Improve readability, reduce file size, inspect structure, and optimize markup.',
                'json_ld' => json_encode([
                    '@context' => 'https://schema.org',
                    '@graph' => [
                        [
                            '@type' => 'WebPage',
                            '@id' => url('/tools/html-formatter'),
                            'name' => 'HTML Formatter, Beautifier & Minifier - Toolzy',
                            'url' => url('/tools/html-formatter'),
                            'description' => 'A comprehensive HTML tool to format, minify, and analyze web markup directly in your browser.',
                            'inLanguage' => 'en',
                            'mainEntityOfPage' => url('/tools/html-formatter')
                        ],
                        [
                            '@type' => 'SoftwareApplication',
                            'name' => 'HTML Formatter & Minifier',
                            'operatingSystem' => 'All',
                            'applicationCategory' => 'DeveloperApplication',
                            'description' => 'Format, beautify, minify, and analyze HTML instantly in your browser.',
                            'offers' => [
                                '@type' => 'Offer',
                                'price' => '0',
                                'priceCurrency' => 'USD'
                            ],
                            'publisher' => [
                                '@type' => 'Organization',
                                'name' => 'Toolzy',
                                'url' => url('/')
                            ]
                        ],
                        [
                            "@type"=> "BreadcrumbList",
                            "itemListElement"=> [
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 1,
                                    "name"=> "Home",
                                    "item"=> url('/')
                                ],
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 2,
                                    "name"=> "Tools",
                                    "item"=> url('/tools')
                                ],
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 3,
                                    "name"=> "HTML Formatter",
                                    "item"=> url('/tools/html-formatter')
                                ]
                            ]
                        ]
                    ]
                ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            ],
            [
                'page_name' => 'lorem-ipsum-generator',
                'category' => 'Developer & SEO Tools',
                'meta_title' => 'Lorem Ipsum & Free Placeholder Text Generator - Toolzy',
                'meta_description' => 'Generate Lorem Ipsum placeholder text instantly. Create words, sentences, paragraphs, lists, HTML content, and realistic mock content directly in your browser.',
                'json_ld' => json_encode([
                    '@context' => 'https://schema.org',
                    '@graph' => [
                        [
                            '@type' => 'WebPage',
                            '@id' => url('/tools/lorem-ipsum-generator'),
                            'name' => 'Lorem Ipsum & Free Placeholder Text Generator - Toolzy',
                            'url' => url('/tools/lorem-ipsum-generator'),
                            'description' => 'Generate Lorem Ipsum placeholder text instantly. Create words, sentences, paragraphs, lists, HTML content, and realistic mock content directly in your browser.',
                            'inLanguage' => 'en',
                            'mainEntityOfPage' => url('/tools/lorem-ipsum-generator')
                        ],
                        [
                            '@type' => 'Organization',
                            'name' => 'Toolzy',
                            'url' => url('/'),
                            'logo' => url('/images/logo.webp'),
                            'contactPoint' => [
                                '@type' => 'ContactPoint',
                                'contactType' => 'Customer Support',
                                'email' => 'dheerajagarwal1995@gmail.com',
                                'availableLanguage' => 'en'
                            ],
                            'sameAs' => [
                                'https://twitter.com/Toolzy',
                                'https://facebook.com/Toolzy'
                            ]
                        ],
                        [
                            "@type"=> "BreadcrumbList",
                            "itemListElement"=> [
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 1,
                                    "name"=> "Home",
                                    "item"=> url('/')
                                ],
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 2,
                                    "name"=> "Tools",
                                    "item"=> url('/tools')
                                ],
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 3,
                                    "name"=> "Lorem Ipsum Generator",
                                    "item"=> url('/tools/lorem-ipsum-generator')
                                ]
                            ]
                        ],
                        [
                            "@type"=> "SoftwareApplication",
                            "name"=> "Lorem Ipsum Generator",
                            "operatingSystem"=> "All",
                            "applicationCategory"=> "DeveloperApplication",
                            "description"=> "Generate Lorem Ipsum placeholder text instantly. Create words, sentences, paragraphs, lists, HTML content, and realistic mock content directly in your browser.",
                            "offers"=> [
                                "@type"=> "Offer",
                                "price"=> "0",
                                "priceCurrency"=> "USD"
                            ],
                            "publisher" => [
                                "@type" => "Organization",
                                "name" => "Toolzy",
                                "url" => url('/')
                            ]
                        ]
                    ]
                ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            ],
            [
                'page_name' => 'text-whitespace-remover',
                'category' => 'Text Utilities',
                'meta_title' => 'Remove Spaces From Text - Free Whitespace Remover & Cleaner - Toolzy',
                'meta_description' => 'Remove spaces, tabs, line breaks, and extra whitespace from text instantly. Clean copied content, normalize formatting, and process text directly in your browser.',
                'json_ld' => json_encode([
                    '@context' => 'https://schema.org',
                    '@graph' => [
                        [
                            '@type' => 'WebPage',
                            '@id' => url('/tools/text-whitespace-remover'),
                            'name' => 'Remove Spaces From Text - Free Whitespace Remover & Cleaner - Toolzy',
                            'url' => url('/tools/text-whitespace-remover'),
                            'description' => 'Remove spaces, tabs, line breaks, and extra whitespace from text instantly. Clean copied content, normalize formatting, and process text directly in your browser.',
                            'inLanguage' => 'en',
                            'mainEntityOfPage' => url('/tools/text-whitespace-remover')
                        ],
                        [
                            '@type' => 'Organization',
                            'name' => 'Toolzy',
                            'url' => url('/'),
                            'logo' => url('/images/logo.webp'),
                            'contactPoint' => [
                                '@type' => 'ContactPoint',
                                'contactType' => 'Customer Support',
                                'email' => 'dheerajagarwal1995@gmail.com',
                                'availableLanguage' => 'en'
                            ],
                            'sameAs' => [
                                'https://twitter.com/Toolzy',
                                'https://facebook.com/Toolzy'
                            ]
                        ],
                        [
                            "@type"=> "BreadcrumbList",
                            "itemListElement"=> [
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 1,
                                    "name"=> "Home",
                                    "item"=> url('/')
                                ],
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 2,
                                    "name"=> "Tools",
                                    "item"=> url('/tools')
                                ],
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 3,
                                    "name"=> "Text Whitespace Remover & Cleaner",
                                    "item"=> url('/tools/text-whitespace-remover')
                                ]
                            ]
                        ],
                        [
                            "@type"=> "SoftwareApplication",
                            "name"=> "Text Whitespace Remover & Cleaner",
                            "operatingSystem"=> "All",
                            "applicationCategory"=> "DeveloperApplication",
                            "description"=> "Remove spaces, tabs, line breaks, and extra whitespace from text instantly. Clean copied content, normalize formatting, and process text directly in your browser.",
                            "offers"=> [
                                "@type"=> "Offer",
                                "price"=> "0",
                                "priceCurrency"=> "USD"
                            ],
                            "publisher" => [
                                "@type" => "Organization",
                                "name" => "Toolzy",
                                "url" => url('/')
                            ]
                        ]
                    ]
                ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            ],
            [
                'page_name' => 'sql-index-recommendation',
                'category' => 'Advanced Developer Tools',
                'meta_title' => 'AI SQL Index Recommendation - Optimize Queries Instantly - Toolzy',
                'meta_description' => 'Leverage AI-driven analysis to optimize your SQL queries. Get intelligent index recommendations, performance insights, and automated optimization suggestions instantly. Supports MySQL, MariaDB, and PostgreSQL.',
                'json_ld' => json_encode([
                    '@context' => 'https://schema.org',
                    '@graph' => [
                        [
                            '@type' => 'WebPage',
                            '@id' => url('/tools/sql-index-recommendation'),
                            'name' => 'AI SQL Index Recommendation Tool - Toolzy',
                            'url' => url('/tools/sql-index-recommendation'),
                            'description' => 'Leverage AI-driven analysis to optimize your SQL queries. Get intelligent index recommendations, performance insights, and automated optimization suggestions instantly.',
                            'inLanguage' => 'en',
                            'mainEntityOfPage' => url('/tools/sql-index-recommendation')
                        ],
                        [
                            '@type' => 'SoftwareApplication',
                            'name' => 'AI SQL Index Recommendation Tool',
                            'operatingSystem' => 'All',
                            'applicationCategory' => 'DeveloperApplication',
                            'description' => 'Advanced AI-powered analysis for SQL queries to provide intelligent index recommendations and performance optimizations.',
                            'offers' => [
                                '@type' => 'Offer',
                                'price' => '0',
                                'priceCurrency' => 'USD'
                            ],
                            'publisher' => [
                                '@type' => 'Organization',
                                'name' => 'Toolzy',
                                'url' => url('/')
                            ]
                        ],
                        [
                            "@type"=> "BreadcrumbList",
                            "itemListElement"=> [
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 1,
                                    "name"=> "Home",
                                    "item"=> url('/')
                                ],
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 2,
                                    "name"=> "Tools",
                                    "item"=> url('/tools')
                                ],
                                [
                                    "@type"=> "ListItem",
                                    "position"=> 3,
                                    "name"=> "AI SQL Index Recommendation",
                                    "item"=> url('/tools/sql-index-recommendation')
                                ]
                            ]
                        ]
                    ]
                ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            ],
            [
                'page_name' => 'api-request-tester',
                'category' => 'Advanced Developer Tools',
                'meta_title' => 'API Request Tester & Performance Analyzer | Toolzy',
                'meta_description' => 'Test REST APIs online with GET, POST, PUT, PATCH, DELETE, authentication, headers, response analysis, performance metrics, and code generation. Browser-based and privacy-focused.',
                'meta_keywords' => 'API request tester, REST API tester, HTTP request tester, API inspector, API debugger, API response viewer, Postman alternative online, REST client, browser API client, cURL importer, API performance analyzer',
                'json_ld' => json_encode([
                    '@context' => 'https://schema.org',
                    '@graph' => [
                        [
                            '@type' => 'WebPage',
                            '@id' => url('/tools/api-request-tester'),
                            'name' => 'API Request Tester & Performance Analyzer | Toolzy',
                            'url' => url('/tools/api-request-tester'),
                            'description' => 'Test REST APIs online with GET, POST, PUT, PATCH, DELETE, authentication, headers, response analysis, performance metrics, and code generation. Browser-based and privacy-focused.',
                            'inLanguage' => 'en',
                            'mainEntityOfPage' => url('/tools/api-request-tester')
                        ],
                        [
                            '@type' => 'SoftwareApplication',
                            'name' => 'API Request Tester & Performance Analyzer',
                            'operatingSystem' => 'Any',
                            'applicationCategory' => 'DeveloperApplication',
                            'url' => url('/tools/api-request-tester'),
                            'description' => 'A browser-based REST API request client and performance analyzer. Test APIs with custom headers, authentication, payload formatters, local request history, and automated code generation.',
                            'offers' => [
                                '@type' => 'Offer',
                                'price' => '0',
                                'priceCurrency' => 'USD'
                            ],
                            'featureList' => [
                                '100% Client-Side Direct Execution (Zero Proxy)',
                                'REST API Request Crafting (GET, POST, PUT, PATCH, DELETE, HEAD, OPTIONS)',
                                'Interactive Query Parameters & Headers Manager',
                                'Multiple Auth Modes (Bearer, Basic, API Key, Custom, JWT Decoder)',
                                'JSON & XML Formatters, Tree Viewers, & Schema Validation',
                                'Sandboxed HTML Preview & File Viewer',
                                'Real-time High-Resolution Performance Dashboard & Timing Breakdown',
                                'cURL, Postman Collection, & OpenAPI Import / Export',
                                'Code Snippet Generation for 10 Languages (cURL, JS Fetch, Axios, PHP, Python, Go, Java, C#)',
                                'Local Request History & Collections Manager'
                            ]
                        ],
                        [
                            '@type' => 'Organization',
                            'name' => 'Toolzy',
                            'url' => url('/'),
                            'logo' => url('/images/logo.webp'),
                            'contactPoint' => [
                                '@type' => 'ContactPoint',
                                'contactType' => 'Customer Support',
                                'email' => 'dheerajagarwal1995@gmail.com',
                                'availableLanguage' => 'en'
                            ]
                        ],
                        [
                            '@type' => 'BreadcrumbList',
                            'itemListElement' => [
                                [
                                    '@type' => 'ListItem',
                                    'position' => 1,
                                    'name' => 'Home',
                                    'item' => url('/')
                                ],
                                [
                                    '@type' => 'ListItem',
                                    'position' => 2,
                                    'name' => 'Tools',
                                    'item' => url('/tools')
                                ],
                                [
                                    '@type' => 'ListItem',
                                    'position' => 3,
                                    'name' => 'API Request Tester & Performance Analyzer',
                                    'item' => url('/tools/api-request-tester')
                                ]
                            ]
                        ]
                    ]
                ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            ],
            [
                'page_name' => 'laravel-eloquent-query-analyzer',
                'category' => 'Advanced Developer Tools',
                'meta_title' => 'Laravel Eloquent Query Analyzer & Optimizer | Toolzy',
                'meta_description' => 'Analyze Laravel Eloquent queries for N+1 problems, eager loading, indexing opportunities, inefficient patterns, memory usage, pagination, joins, and performance improvements—all in your browser.',
                'meta_keywords' => 'Laravel Eloquent Query Analyzer, Laravel Query Optimizer, Laravel Performance Analyzer, Optimize Eloquent Queries, Laravel N+1 Detector, Laravel Database Performance Tool, Eloquent Analyzer, Laravel ORM Optimizer',
                'json_ld' => json_encode([
                    '@context' => 'https://schema.org',
                    '@graph' => [
                        [
                            '@type' => 'WebPage',
                            '@id' => url('/tools/laravel-eloquent-query-analyzer'),
                            'name' => 'Laravel Eloquent Query Analyzer & Optimizer | Toolzy',
                            'url' => url('/tools/laravel-eloquent-query-analyzer'),
                            'description' => 'Analyze Laravel Eloquent queries for N+1 problems, eager loading, indexing opportunities, inefficient patterns, memory usage, pagination, joins, and performance improvements—all in your browser.',
                            'inLanguage' => 'en',
                            'mainEntityOfPage' => url('/tools/laravel-eloquent-query-analyzer')
                        ],
                        [
                            '@type' => 'SoftwareApplication',
                            'name' => 'Laravel Eloquent Query Analyzer & Optimizer',
                            'operatingSystem' => 'Any',
                            'applicationCategory' => 'DeveloperApplication',
                            'url' => url('/tools/laravel-eloquent-query-analyzer'),
                            'description' => 'A 100% browser-based static analysis tool for Laravel Eloquent queries, models, and relationships. Detect N+1 query bottlenecks, missing eager loading, unindexed queries, memory bloat, and pagination issues instantly.',
                            'offers' => [
                                '@type' => 'Offer',
                                'price' => '0',
                                'priceCurrency' => 'USD'
                            ],
                            'featureList' => [
                                '100% Client-Side Static Analysis (Zero Code Execution / Upload)',
                                'Laravel Eloquent Model & Relationship Inspection',
                                'N+1 Query Bottleneck & Missing Eager Loading Detection',
                                'Index Recommendations & Unindexed Query Pattern Warnings',
                                'Memory Bloat & High-Volume Data Fetch Alerts',
                                'Offset vs Cursor Pagination Performance Analysis',
                                'Multi-Database Dialect Support (MySQL, PostgreSQL, SQLite, SQL Server, MongoDB)',
                                'Side-by-Side Code Refactoring & Optimization Comparison'
                            ]
                        ],
                        [
                            '@type' => 'Organization',
                            'name' => 'Toolzy',
                            'url' => url('/'),
                            'logo' => url('/images/logo.webp'),
                            'contactPoint' => [
                                '@type' => 'ContactPoint',
                                'contactType' => 'Customer Support',
                                'email' => 'dheerajagarwal1995@gmail.com',
                                'availableLanguage' => 'en'
                            ]
                        ],
                        [
                            '@type' => 'BreadcrumbList',
                            'itemListElement' => [
                                [
                                    '@type' => 'ListItem',
                                    'position' => 1,
                                    'name' => 'Home',
                                    'item' => url('/')
                                ],
                                [
                                    '@type' => 'ListItem',
                                    'position' => 2,
                                    'name' => 'Tools',
                                    'item' => url('/tools')
                                ],
                                [
                                    '@type' => 'ListItem',
                                    'position' => 3,
                                    'name' => 'Laravel Eloquent Query Analyzer',
                                    'item' => url('/tools/laravel-eloquent-query-analyzer')
                                ]
                            ]
                        ]
                    ]
                ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            ],
            [
                'page_name' => 'instagram-video-downloader',
                'category' => 'Media & Downloader Tools',
                'meta_title' => 'Instagram Video Downloader - Download Reels & Videos | Toolzy',
                'meta_description' => 'Download Instagram Reels and public Instagram videos online with Toolzy. Paste the Instagram link and download videos quickly using a clean and easy interface.',
                'json_ld' => json_encode([
                    '@context' => 'https://schema.org',
                    '@graph' => [
                        [
                            '@type' => 'WebPage',
                            '@id' => url('/tools/instagram-video-downloader'),
                            'name' => 'Instagram Video Downloader - Download Reels & Videos | Toolzy',
                            'url' => url('/tools/instagram-video-downloader'),
                            'description' => 'Download Instagram Reels and public Instagram videos online with Toolzy. Paste the Instagram link and download videos quickly using a clean and easy interface.',
                            'inLanguage' => 'en',
                            'mainEntityOfPage' => url('/tools/instagram-video-downloader')
                        ],
                        [
                            '@type' => 'Organization',
                            'name' => 'Toolzy',
                            'url' => url('/'),
                            'logo' => url('/images/logo.webp'),
                            'contactPoint' => [
                                '@type' => 'ContactPoint',
                                'contactType' => 'Customer Support',
                                'email' => 'dheerajagarwal1995@gmail.com',
                                'availableLanguage' => 'en'
                            ]
                        ],
                        [
                            '@type' => 'BreadcrumbList',
                            'itemListElement' => [
                                [
                                    '@type' => 'ListItem',
                                    'position' => 1,
                                    'name' => 'Home',
                                    'item' => url('/')
                                ],
                                [
                                    '@type' => 'ListItem',
                                    'position' => 2,
                                    'name' => 'Tools',
                                    'item' => url('/tools')
                                ],
                                [
                                    '@type' => 'ListItem',
                                    'position' => 3,
                                    'name' => 'Instagram Video Downloader',
                                    'item' => url('/tools/instagram-video-downloader')
                                ]
                            ]
                        ],
                        [
                            '@type' => 'SoftwareApplication',
                            'name' => 'Instagram Video Downloader',
                            'operatingSystem' => 'All',
                            'applicationCategory' => 'UtilitiesApplication',
                            'description' => 'Download Instagram Reels and public Instagram videos online with Toolzy. Paste the Instagram link and download videos quickly using a clean and easy interface.',
                            'offers' => [
                                '@type' => 'Offer',
                                'price' => '0',
                                'priceCurrency' => 'USD'
                            ]
                        ],
                        [
                            '@type' => 'FAQPage',
                            'mainEntity' => [
                                [
                                    '@type' => 'Question',
                                    'name' => 'How do I download an Instagram video?',
                                    'acceptedAnswer' => [
                                        '@type' => 'Answer',
                                        'text' => 'Copy the URL of the Instagram Reel or video, paste it into Toolzy Instagram Video Downloader, click Download Video, select your resolution, and save the MP4 file to your device.'
                                    ]
                                ],
                                [
                                    '@type' => 'Question',
                                    'name' => 'Can I download Instagram Reels?',
                                    'acceptedAnswer' => [
                                        '@type' => 'Answer',
                                        'text' => 'Yes! Toolzy fully supports downloading public Instagram Reels in high definition.'
                                    ]
                                ],
                                [
                                    '@type' => 'Question',
                                    'name' => 'Does this work on mobile?',
                                    'acceptedAnswer' => [
                                        '@type' => 'Answer',
                                        'text' => 'Yes, Toolzy Instagram Video Downloader is fully optimized for iOS, Android, and all modern mobile web browsers.'
                                    ]
                                ],
                                [
                                    '@type' => 'Question',
                                    'name' => 'Do I need an account?',
                                    'acceptedAnswer' => [
                                        '@type' => 'Answer',
                                        'text' => 'No account or sign-up is required to download Instagram videos with Toolzy.'
                                    ]
                                ],
                                [
                                    '@type' => 'Question',
                                    'name' => 'Are private videos supported?',
                                    'acceptedAnswer' => [
                                        '@type' => 'Answer',
                                        'text' => 'No, only publicly accessible Instagram Reels and videos are supported.'
                                    ]
                                ],
                                [
                                    '@type' => 'Question',
                                    'name' => 'Is this tool free?',
                                    'acceptedAnswer' => [
                                        '@type' => 'Answer',
                                        'text' => 'Yes, this tool is 100% free to use with unlimited downloads.'
                                    ]
                                ]
                            ]
                        ]
                    ]
                ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            ],
            [
                'page_name' => 'word-by-word-video-caption-generator',
                'category' => 'AI Tools',
                'meta_title' => 'Free AI Word-by-Word Video Caption Generator - Auto Subtitles for Reels & TikTok | Toolzy',
                'meta_description' => 'Create viral word-by-word animated captions for TikTok, Instagram Reels, and YouTube Shorts 100% free in your browser. Powered by local Whisper AI with dynamic yellow word highlighting, zero video uploads, and no watermarks.',
                'meta_keywords' => 'ai caption generator, word by word captions, auto subtitle generator, viral video subtitles, tiktok captions, instagram reels subtitles, youtube shorts captions, animated captions online, dynamic subtitle generator, yellow highlight captions, speech to text video subtitles, free auto captions no watermark, private video captioning, whisper ai online, burn subtitles into mp4',
                'json_ld' => json_encode([
                    '@context' => 'https://schema.org',
                    '@graph' => [
                        [
                            '@type' => 'WebPage',
                            '@id' => url('/tools/word-by-word-video-caption-generator'),
                            'name' => 'Free AI Word-by-Word Video Caption Generator - Auto Subtitles for Reels & TikTok | Toolzy',
                            'url' => url('/tools/word-by-word-video-caption-generator'),
                            'description' => 'Create viral word-by-word animated captions for TikTok, Instagram Reels, and YouTube Shorts 100% free in your browser. Powered by local Whisper AI with dynamic yellow word highlighting, zero video uploads, and no watermarks.',
                            'inLanguage' => 'en',
                            'mainEntityOfPage' => url('/tools/word-by-word-video-caption-generator')
                        ],
                        [
                            '@type' => 'Organization',
                            'name' => 'Toolzy',
                            'url' => url('/'),
                            'logo' => url('/images/logo.webp'),
                            'contactPoint' => [
                                '@type' => 'ContactPoint',
                                'contactType' => 'Customer Support',
                                'email' => 'dheerajagarwal1995@gmail.com',
                                'availableLanguage' => 'en'
                            ],
                            'sameAs' => [
                                'https://twitter.com/Toolzy',
                                'https://facebook.com/Toolzy'
                            ]
                        ],
                        [
                            '@type' => 'BreadcrumbList',
                            'itemListElement' => [
                                [
                                    '@type' => 'ListItem',
                                    'position' => 1,
                                    'name' => 'Home',
                                    'item' => url('/')
                                ],
                                [
                                    '@type' => 'ListItem',
                                    'position' => 2,
                                    'name' => 'Tools',
                                    'item' => url('/tools')
                                ],
                                [
                                    '@type' => 'ListItem',
                                    'position' => 3,
                                    'name' => 'Word-by-Word Video Caption Generator',
                                    'item' => url('/tools/word-by-word-video-caption-generator')
                                ]
                            ]
                        ],
                        [
                            '@type' => 'SoftwareApplication',
                            'name' => 'AI Word-by-Word Video Caption Generator',
                            'operatingSystem' => 'All',
                            'applicationCategory' => 'MultimediaApplication',
                            'description' => 'In-browser AI tool that transcribes video speech, computes word-level timestamps, and burns dynamic animated subtitles into MP4 videos with zero server uploads.',
                            'offers' => [
                                '@type' => 'Offer',
                                'price' => '0',
                                'priceCurrency' => 'USD'
                            ]
                        ],
                        [
                            '@type' => 'FAQPage',
                            'mainEntity' => [
                                [
                                    '@type' => 'Question',
                                    'name' => 'Does this tool download anything dangerous or install software on my computer?',
                                    'acceptedAnswer' => [
                                        '@type' => 'Answer',
                                        'text' => 'No. Toolzy does not install any software, executable files (.exe, .pkg, .dmg), browser extensions, or background apps. Everything runs strictly inside your web browser’s sandboxed environment, exactly like opening any standard web page.'
                                    ]
                                ],
                                [
                                    '@type' => 'Question',
                                    'name' => 'Why does the tool download an AI model, and does it take up space on my hard drive?',
                                    'acceptedAnswer' => [
                                        '@type' => 'Answer',
                                        'text' => 'To transcribe speech directly on your device without sending your private video to a remote server, your browser temporarily caches an open-source OpenAI Whisper AI neural network model. This works just like standard browser caching for web images, fonts, and scripts.'
                                    ]
                                ],
                                [
                                    '@type' => 'Question',
                                    'name' => 'How do I delete or remove the AI model files from my device?',
                                    'acceptedAnswer' => [
                                        '@type' => 'Answer',
                                        'text' => 'You can remove the model at any time by clicking the "Clear Model Cache Now" button in the Caption Options drawer, or toggle off "Keep AI model in browser cache" to auto-wipe it after processing.'
                                    ]
                                ],
                                [
                                    '@type' => 'Question',
                                    'name' => 'Is my video or audio ever uploaded to your servers or shared with third parties?',
                                    'acceptedAnswer' => [
                                        '@type' => 'Answer',
                                        'text' => 'Never. Neither your video file, audio track, nor transcribed text is ever transmitted to Toolzy servers, OpenAI, or any third-party cloud. All processing happens 100% locally on your machine.'
                                    ]
                                ],
                                [
                                    '@type' => 'Question',
                                    'name' => 'Can I generate captions offline once the model has been downloaded?',
                                    'acceptedAnswer' => [
                                        '@type' => 'Answer',
                                        'text' => 'Yes. Once the Whisper AI speech model and video rendering engine are stored in your browser cache, you can continue transcribing and creating captioned videos even without an active internet connection.'
                                    ]
                                ],
                                [
                                    '@type' => 'Question',
                                    'name' => 'What video formats and aspect ratios are supported?',
                                    'acceptedAnswer' => [
                                        '@type' => 'Answer',
                                        'text' => 'Toolzy supports popular video formats including MP4, WebM, and MOV (QuickTime), across vertical 9:16 (Reels/TikTok/Shorts), 1:1 square, and 16:9 widescreen formats.'
                                    ]
                                ],
                                [
                                    '@type' => 'Question',
                                    'name' => 'Is this caption tool completely free, and does it add a watermark?',
                                    'acceptedAnswer' => [
                                        '@type' => 'Answer',
                                        'text' => 'Yes, Toolzy is 100% free with zero watermarks, no limits, no credit card requirements, and no account sign-up needed.'
                                    ]
                                ]
                            ]
                        ]
                    ]
                ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            ],
            [
                'page_name' => 'rag-chunking-llm-tokenizer-workbench',
                'category' => 'AI Tools',
                'meta_title' => 'RAG Chunking Visualizer, LLM Tokenizer & Context Budget Workbench | Toolzy',
                'meta_description' => 'Free client-side RAG chunking visualizer, multi-model LLM tokenizer, prompt-caching cost calculator, and MCP context window budget analyzer. Export JSON/JSONL with zero uploads.',
                'meta_keywords' => 'RAG chunking visualizer, LLM tokenizer, token counter, prompt caching cost calculator, context window budget, MCP tool schema tokens, JSONL chunk export',
                'json_ld' => json_encode([
                    '@context' => 'https://schema.org',
                    '@graph' => [
                        [
                            '@type' => 'WebPage',
                            '@id' => url('/tools/rag-chunking-llm-tokenizer-workbench'),
                            'name' => 'RAG Chunking Visualizer, LLM Tokenizer & Context Budget Workbench | Toolzy',
                            'url' => url('/tools/rag-chunking-llm-tokenizer-workbench'),
                            'description' => 'Free client-side RAG chunking visualizer, multi-model LLM tokenizer, prompt-caching cost calculator, and MCP context window budget analyzer.',
                            'inLanguage' => 'en',
                            'mainEntityOfPage' => url('/tools/rag-chunking-llm-tokenizer-workbench')
                        ],
                        [
                            '@type' => 'Organization',
                            'name' => 'Toolzy',
                            'url' => url('/'),
                            'logo' => url('/images/logo.webp')
                        ],
                        [
                            '@type' => 'BreadcrumbList',
                            'itemListElement' => [
                                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
                                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Tools', 'item' => url('/tools')],
                                ['@type' => 'ListItem', 'position' => 3, 'name' => 'RAG Chunking & LLM Tokenizer Workbench', 'item' => url('/tools/rag-chunking-llm-tokenizer-workbench')]
                            ]
                        ],
                        [
                            '@type' => 'SoftwareApplication',
                            'name' => 'RAG Chunking Visualizer & LLM Tokenizer Workbench',
                            'operatingSystem' => 'All',
                            'applicationCategory' => 'DeveloperApplication',
                            'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'USD']
                        ],
                        [
                            '@type' => 'FAQPage',
                            'mainEntity' => [
                                [
                                    '@type' => 'Question',
                                    'name' => 'Does this tokenizer and chunking workbench send my prompts or documents to any server?',
                                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'No. Everything executes 100% locally inside your browser using JavaScript. Your documentation and code snippets never leave your device.']
                                ],
                                [
                                    '@type' => 'Question',
                                    'name' => 'What is the best chunking strategy for RAG pipelines?',
                                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'For technical docs and Markdown guides, recursive structure-aware splitting with 10-15% overlap and contextual headers delivers stronger retrieval recall than fixed-size slicing.']
                                ],
                                [
                                    '@type' => 'Question',
                                    'name' => 'Can I export the generated chunks directly for ChromaDB, pgvector, or Python?',
                                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Yes. Copy formatted JSON or download a ready-to-ingest .jsonl file containing chunk text, section headers, and token counts.']
                                ]
                            ]
                        ]
                    ]
                ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            ],
            [
                'page_name' => 'sql-explain-analyze-visualizer',
                'category' => 'Advanced Developer Tools',
                'meta_title' => 'SQL EXPLAIN ANALYZE Visualizer & Query Bottleneck Analyzer | Toolzy',
                'meta_description' => 'Visualize PostgreSQL and MySQL EXPLAIN ANALYZE plans as an interactive execution tree. Detect sequential scans, disk sort spills, row estimate skew, and generate CREATE INDEX fixes.',
                'meta_keywords' => 'SQL EXPLAIN ANALYZE visualizer, PostgreSQL explain json viewer, MySQL explain analyzer, seq scan index recommendation, query execution plan tree',
                'json_ld' => json_encode([
                    '@context' => 'https://schema.org',
                    '@graph' => [
                        [
                            '@type' => 'WebPage',
                            '@id' => url('/tools/sql-explain-analyze-visualizer'),
                            'name' => 'SQL EXPLAIN ANALYZE Visualizer & Query Bottleneck Analyzer | Toolzy',
                            'url' => url('/tools/sql-explain-analyze-visualizer'),
                            'description' => 'Visualize PostgreSQL and MySQL EXPLAIN ANALYZE plans as an interactive tree and detect sequential scans, disk spills, and row skew.',
                            'inLanguage' => 'en',
                            'mainEntityOfPage' => url('/tools/sql-explain-analyze-visualizer')
                        ],
                        [
                            '@type' => 'Organization',
                            'name' => 'Toolzy',
                            'url' => url('/'),
                            'logo' => url('/images/logo.webp')
                        ],
                        [
                            '@type' => 'BreadcrumbList',
                            'itemListElement' => [
                                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
                                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Tools', 'item' => url('/tools')],
                                ['@type' => 'ListItem', 'position' => 3, 'name' => 'SQL EXPLAIN ANALYZE Visualizer', 'item' => url('/tools/sql-explain-analyze-visualizer')]
                            ]
                        ],
                        [
                            '@type' => 'SoftwareApplication',
                            'name' => 'SQL EXPLAIN ANALYZE Visualizer',
                            'operatingSystem' => 'All',
                            'applicationCategory' => 'DeveloperApplication',
                            'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'USD']
                        ],
                        [
                            '@type' => 'FAQPage',
                            'mainEntity' => [
                                [
                                    '@type' => 'Question',
                                    'name' => 'Which EXPLAIN formats are supported?',
                                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'PostgreSQL EXPLAIN (ANALYZE, BUFFERS, FORMAT JSON), PostgreSQL plain-text EXPLAIN ANALYZE, MySQL EXPLAIN FORMAT=JSON, and MySQL tabular EXPLAIN output.']
                                ],
                                [
                                    '@type' => 'Question',
                                    'name' => 'Is my SQL plan or table schema uploaded to Toolzy servers?',
                                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Never. All parsing, bottleneck detection, and index recommendation logic runs entirely in your browser.']
                                ]
                            ]
                        ]
                    ]
                ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            ],
            [
                'page_name' => 'video-silence-remover-smart-clipper',
                'category' => 'Media & Downloader Tools',
                'meta_title' => 'Free Video Silence Remover & 9:16 Smart Clip Studio (No Watermark) | Toolzy',
                'meta_description' => 'Automatically detect and cut silent pauses from MP4, MOV, and WebM videos 100% in your browser using Web Audio API and FFmpeg.wasm. Export clean MP4s or 9:16 Shorts with zero watermarks.',
                'meta_keywords' => 'video silence remover online, remove dead air from video free, auto jump cut video browser, ffmpeg wasm video clipper, 16:9 to 9:16 blurred background shorts',
                'json_ld' => json_encode([
                    '@context' => 'https://schema.org',
                    '@graph' => [
                        [
                            '@type' => 'WebPage',
                            '@id' => url('/tools/video-silence-remover-smart-clipper'),
                            'name' => 'Free Video Silence Remover & 9:16 Smart Clip Studio | Toolzy',
                            'url' => url('/tools/video-silence-remover-smart-clipper'),
                            'description' => 'Automatically cut silent pauses from videos 100% in your browser using Web Audio API and FFmpeg.wasm with zero watermarks.',
                            'inLanguage' => 'en',
                            'mainEntityOfPage' => url('/tools/video-silence-remover-smart-clipper')
                        ],
                        [
                            '@type' => 'Organization',
                            'name' => 'Toolzy',
                            'url' => url('/'),
                            'logo' => url('/images/logo.webp')
                        ],
                        [
                            '@type' => 'BreadcrumbList',
                            'itemListElement' => [
                                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
                                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Tools', 'item' => url('/tools')],
                                ['@type' => 'ListItem', 'position' => 3, 'name' => 'Video Silence Remover & Smart Clipper', 'item' => url('/tools/video-silence-remover-smart-clipper')]
                            ]
                        ],
                        [
                            '@type' => 'SoftwareApplication',
                            'name' => 'Video Silence Remover & 9:16 Smart Clip Studio',
                            'operatingSystem' => 'All',
                            'applicationCategory' => 'MultimediaApplication',
                            'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'USD']
                        ],
                        [
                            '@type' => 'FAQPage',
                            'mainEntity' => [
                                [
                                    '@type' => 'Question',
                                    'name' => 'Are my videos uploaded to a cloud server?',
                                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'No. Audio decoding, waveform silence detection, and FFmpeg WebAssembly MP4 rendering all execute locally inside your browser sandbox.']
                                ],
                                [
                                    '@type' => 'Question',
                                    'name' => 'Does this tool add watermarks to exported MP4s?',
                                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Never. Every exported MP4 clip is 100% clean and watermark-free, completely free with no account required.']
                                ]
                            ]
                        ]
                    ]
                ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            ],
            [
                'page_name' => 'local-browser-rag-pdf-search',
                'category' => 'AI Tools',
                'meta_title' => 'Private In-Browser PDF & Document RAG Search Engine (Offline + Ollama) | Toolzy',
                'meta_description' => 'Index and search private PDFs, Markdown, and text docs 100% locally in your browser with BM25 + MiniLM vector embeddings via RRF and optional local Ollama Q&A.',
                'meta_keywords' => 'in-browser RAG PDF search, chat with PDF offline browser, local vector search Transformers.js, hybrid BM25 RRF search, Ollama browser RAG',
                'json_ld' => json_encode([
                    '@context' => 'https://schema.org',
                    '@graph' => [
                        [
                            '@type' => 'WebPage',
                            '@id' => url('/tools/local-browser-rag-pdf-search'),
                            'name' => 'Private In-Browser PDF & Document RAG Search Engine | Toolzy',
                            'url' => url('/tools/local-browser-rag-pdf-search'),
                            'description' => 'Index and search private PDFs and docs 100% locally in your browser with hybrid BM25 + neural embeddings and optional Ollama Q&A.',
                            'inLanguage' => 'en',
                            'mainEntityOfPage' => url('/tools/local-browser-rag-pdf-search')
                        ],
                        [
                            '@type' => 'Organization',
                            'name' => 'Toolzy',
                            'url' => url('/'),
                            'logo' => url('/images/logo.webp')
                        ],
                        [
                            '@type' => 'BreadcrumbList',
                            'itemListElement' => [
                                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
                                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Tools', 'item' => url('/tools')],
                                ['@type' => 'ListItem', 'position' => 3, 'name' => 'Private In-Browser RAG PDF Search', 'item' => url('/tools/local-browser-rag-pdf-search')]
                            ]
                        ],
                        [
                            '@type' => 'SoftwareApplication',
                            'name' => 'Private In-Browser PDF & Document RAG Search Engine',
                            'operatingSystem' => 'All',
                            'applicationCategory' => 'DeveloperApplication',
                            'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'USD']
                        ],
                        [
                            '@type' => 'FAQPage',
                            'mainEntity' => [
                                [
                                    '@type' => 'Question',
                                    'name' => 'Do my PDFs or private documents ever leave my browser?',
                                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'No. PDF parsing, chunking, BM25 indexing, and optional neural embeddings all run locally inside your browser tab.']
                                ],
                                [
                                    '@type' => 'Question',
                                    'name' => 'How do I connect my local Ollama server to answer questions?',
                                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Run Ollama locally on port 11434 (with OLLAMA_ORIGINS="*" if needed for browser CORS), enter your model name, and click Ask Local Ollama.']
                                ]
                            ]
                        ]
                    ]
                ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            ],
            [
                'page_name' => 'docker-nginx-security-linter',
                'category' => 'Advanced Developer Tools',
                'meta_title' => 'Dockerfile, Docker Compose & Nginx Security Linter | Toolzy',
                'meta_description' => 'Audit Dockerfile, docker-compose.yml, and nginx.conf files in your browser for root users, leaked secrets, exposed DB ports, weak TLS, and missing security headers.',
                'meta_keywords' => 'Dockerfile security linter, docker-compose security checker, nginx.conf security audit, HSTS CSP header checker, container hardening tool',
                'json_ld' => json_encode([
                    '@context' => 'https://schema.org',
                    '@graph' => [
                        [
                            '@type' => 'WebPage',
                            '@id' => url('/tools/docker-nginx-security-linter'),
                            'name' => 'Dockerfile, Docker Compose & Nginx Security Linter | Toolzy',
                            'url' => url('/tools/docker-nginx-security-linter'),
                            'description' => 'Client-side security and performance linter for Dockerfile, docker-compose.yml, and nginx.conf.',
                            'inLanguage' => 'en',
                            'mainEntityOfPage' => url('/tools/docker-nginx-security-linter')
                        ],
                        [
                            '@type' => 'Organization',
                            'name' => 'Toolzy',
                            'url' => url('/'),
                            'logo' => url('/images/logo.webp')
                        ],
                        [
                            '@type' => 'BreadcrumbList',
                            'itemListElement' => [
                                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
                                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Tools', 'item' => url('/tools')],
                                ['@type' => 'ListItem', 'position' => 3, 'name' => 'Docker & Nginx Security Linter', 'item' => url('/tools/docker-nginx-security-linter')]
                            ]
                        ],
                        [
                            '@type' => 'SoftwareApplication',
                            'name' => 'Dockerfile, Docker Compose & Nginx Security Linter',
                            'operatingSystem' => 'All',
                            'applicationCategory' => 'DeveloperApplication',
                            'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'USD']
                        ],
                        [
                            '@type' => 'FAQPage',
                            'mainEntity' => [
                                [
                                    '@type' => 'Question',
                                    'name' => 'Is it safe to paste internal Dockerfiles or Nginx configs here?',
                                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Yes. All parsing and security checks execute 100% client-side in your browser with zero server transmission.']
                                ],
                                [
                                    '@type' => 'Question',
                                    'name' => 'Why should database ports in docker-compose.yml use 127.0.0.1?',
                                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Binding 5432:5432 exposes the port on 0.0.0.0 across all interfaces; binding 127.0.0.1:5432:5432 restricts access strictly to localhost.']
                                ]
                            ]
                        ]
                    ]
                ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            ],
            [
                'page_name' => 'pdf-pii-redactor-ocr-sanitizer',
                'category' => 'PDF & Document Tools',
                'meta_title' => 'Free Offline PDF PII Redactor & OCR Sanitizer (No Upload) | Toolzy',
                'meta_description' => 'Permanently redact emails, phones, SSNs, credit cards, and API keys from PDFs 100% in your browser. Supports Tesseract.js OCR for scanned PDFs and irreversibly rasterizes pages with metadata stripped.',
                'meta_keywords' => 'redact PDF offline free, PDF PII redactor no upload, permanent PDF blackout tool, PDF OCR redaction browser, strip PDF metadata',
                'json_ld' => json_encode([
                    '@context' => 'https://schema.org',
                    '@graph' => [
                        [
                            '@type' => 'WebPage',
                            '@id' => url('/tools/pdf-pii-redactor-ocr-sanitizer'),
                            'name' => 'Free Offline PDF PII Redactor & OCR Sanitizer | Toolzy',
                            'url' => url('/tools/pdf-pii-redactor-ocr-sanitizer'),
                            'description' => 'Permanently redact PII and secrets from digital or scanned PDFs 100% in-browser with irreversible pixel rasterization and metadata stripping.',
                            'inLanguage' => 'en',
                            'mainEntityOfPage' => url('/tools/pdf-pii-redactor-ocr-sanitizer')
                        ],
                        [
                            '@type' => 'Organization',
                            'name' => 'Toolzy',
                            'url' => url('/'),
                            'logo' => url('/images/logo.webp')
                        ],
                        [
                            '@type' => 'BreadcrumbList',
                            'itemListElement' => [
                                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
                                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Tools', 'item' => url('/tools')],
                                ['@type' => 'ListItem', 'position' => 3, 'name' => 'PDF PII Redactor & OCR Sanitizer', 'item' => url('/tools/pdf-pii-redactor-ocr-sanitizer')]
                            ]
                        ],
                        [
                            '@type' => 'SoftwareApplication',
                            'name' => 'PDF PII Redactor & OCR Sanitizer',
                            'operatingSystem' => 'All',
                            'applicationCategory' => 'BusinessApplication',
                            'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'USD']
                        ],
                        [
                            '@type' => 'FAQPage',
                            'mainEntity' => [
                                [
                                    '@type' => 'Question',
                                    'name' => 'Can someone copy-paste or uncover the text underneath the black boxes?',
                                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'No. Toolzy renders each page into pixels, paints permanent black pixels over every redacted box, and exports a flattened PDF with zero underlying text layer or metadata.']
                                ],
                                [
                                    '@type' => 'Question',
                                    'name' => 'Does it work on scanned PDFs or photos saved as PDF?',
                                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Yes. Click OCR This Page or OCR All Pages to run Tesseract.js optical character recognition directly in your browser or draw manual blackout boxes directly on the canvas.']
                                ]
                            ]
                        ]
                    ]
                ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            ],
            [
                'page_name' => 'ai-prompt-injection-secret-scanner',
                'category' => 'AI Tools',
                'meta_title' => 'AI Prompt Injection & Secret Leak Scanner (Client-Side) | Toolzy',
                'meta_description' => 'Scan LLM prompts, RAG documents, and logs locally for jailbreak overrides, hidden Markdown exfiltration, zero-width Unicode smuggling, Base64 payloads, and leaked API keys.',
                'meta_keywords' => 'prompt injection scanner, LLM secret leak detector, jailbreak detector, sanitize AI prompts, Shannon entropy secret scanner, hidden unicode checker',
                'json_ld' => json_encode([
                    '@context' => 'https://schema.org',
                    '@graph' => [
                        [
                            '@type' => 'WebPage',
                            '@id' => url('/tools/ai-prompt-injection-secret-scanner'),
                            'name' => 'AI Prompt Injection & Secret Leak Scanner | Toolzy',
                            'url' => url('/tools/ai-prompt-injection-secret-scanner'),
                            'description' => 'Audit LLM prompts and RAG chunks locally for prompt injections, zero-width Unicode smuggling, Base64 payloads, and API keys.',
                            'inLanguage' => 'en',
                            'mainEntityOfPage' => url('/tools/ai-prompt-injection-secret-scanner')
                        ],
                        [
                            '@type' => 'Organization',
                            'name' => 'Toolzy',
                            'url' => url('/'),
                            'logo' => url('/images/logo.webp')
                        ],
                        [
                            '@type' => 'BreadcrumbList',
                            'itemListElement' => [
                                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
                                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Tools', 'item' => url('/tools')],
                                ['@type' => 'ListItem', 'position' => 3, 'name' => 'AI Prompt Injection & Secret Leak Scanner', 'item' => url('/tools/ai-prompt-injection-secret-scanner')]
                            ]
                        ],
                        [
                            '@type' => 'SoftwareApplication',
                            'name' => 'AI Prompt Injection & Secret Leak Scanner',
                            'operatingSystem' => 'All',
                            'applicationCategory' => 'SecurityApplication',
                            'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'USD']
                        ]
                    ]
                ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            ],
            [
                'page_name' => 'ai-background-remover',
                'category' => 'AI Tools',
                'meta_title' => 'Free AI Background Remover Offline - Transparent PNG | Toolzy',
                'meta_description' => 'Remove photo backgrounds 100% locally in your browser using AI neural segmentation or instant 0-MB corner color key. Full-res PNG & WebP export with zero watermarks.',
                'meta_keywords' => 'free AI background remover, offline background remover, transparent PNG maker no upload, remove background no watermark, local ONNX background removal',
                'json_ld' => json_encode([
                    '@context' => 'https://schema.org',
                    '@graph' => [
                        [
                            '@type' => 'WebPage',
                            '@id' => url('/tools/ai-background-remover'),
                            'name' => 'Free AI Background Remover Offline | Toolzy',
                            'url' => url('/tools/ai-background-remover'),
                            'description' => 'Remove image backgrounds locally in your browser with full-resolution PNG and WebP export and zero watermarks.',
                            'inLanguage' => 'en',
                            'mainEntityOfPage' => url('/tools/ai-background-remover')
                        ],
                        [
                            '@type' => 'Organization',
                            'name' => 'Toolzy',
                            'url' => url('/'),
                            'logo' => url('/images/logo.webp')
                        ],
                        [
                            '@type' => 'BreadcrumbList',
                            'itemListElement' => [
                                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
                                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Tools', 'item' => url('/tools')],
                                ['@type' => 'ListItem', 'position' => 3, 'name' => 'AI Background Remover', 'item' => url('/tools/ai-background-remover')]
                            ]
                        ],
                        [
                            '@type' => 'SoftwareApplication',
                            'name' => 'Free AI Background Remover',
                            'operatingSystem' => 'All',
                            'applicationCategory' => 'MultimediaApplication',
                            'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'USD']
                        ]
                    ]
                ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            ],
            [
                'page_name' => 'llm-schema-toon-optimizer',
                'category' => 'AI Tools',
                'meta_title' => 'JSON to TOON, JSON Schema, Zod & Pydantic Converter | Toolzy',
                'meta_description' => 'Convert verbose JSON into compact TOON (Token-Oriented Object Notation) to cut LLM tokens by up to 60%, or generate strict JSON Schema, Zod TypeScript, and Pydantic v2 models.',
                'meta_keywords' => 'JSON to TOON converter, Token-Oriented Object Notation, LLM token optimizer, JSON to Zod schema, JSON to Pydantic v2, OpenAI structured output schema',
                'json_ld' => json_encode([
                    '@context' => 'https://schema.org',
                    '@graph' => [
                        [
                            '@type' => 'WebPage',
                            '@id' => url('/tools/llm-schema-toon-optimizer'),
                            'name' => 'JSON to TOON, JSON Schema, Zod & Pydantic Converter | Toolzy',
                            'url' => url('/tools/llm-schema-toon-optimizer'),
                            'description' => 'Compress JSON into TOON format to save LLM tokens and auto-generate strict JSON Schema, Zod, and Pydantic v2 definitions.',
                            'inLanguage' => 'en',
                            'mainEntityOfPage' => url('/tools/llm-schema-toon-optimizer')
                        ],
                        [
                            '@type' => 'Organization',
                            'name' => 'Toolzy',
                            'url' => url('/'),
                            'logo' => url('/images/logo.webp')
                        ],
                        [
                            '@type' => 'BreadcrumbList',
                            'itemListElement' => [
                                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
                                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Tools', 'item' => url('/tools')],
                                ['@type' => 'ListItem', 'position' => 3, 'name' => 'JSON to TOON & LLM Schema Optimizer', 'item' => url('/tools/llm-schema-toon-optimizer')]
                            ]
                        ],
                        [
                            '@type' => 'SoftwareApplication',
                            'name' => 'JSON to TOON & LLM Schema Optimizer',
                            'operatingSystem' => 'All',
                            'applicationCategory' => 'DeveloperApplication',
                            'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'USD']
                        ]
                    ]
                ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            ],
            [
                'page_name' => 'exif-metadata-viewer-privacy-stripper',
                'category' => 'Image Tools',
                'meta_title' => 'EXIF Metadata Viewer & GPS Privacy Stripper (No Upload) | Toolzy',
                'meta_description' => 'Inspect hidden EXIF camera tags, GPS coordinates, and PNG chunks locally in your browser, then remove all tracking metadata losslessly for single photos or ZIP batches.',
                'meta_keywords' => 'EXIF metadata viewer, remove EXIF data online, strip GPS from photo, image metadata remover no upload, lossless EXIF remover',
                'json_ld' => json_encode([
                    '@context' => 'https://schema.org',
                    '@graph' => [
                        [
                            '@type' => 'WebPage',
                            '@id' => url('/tools/exif-metadata-viewer-privacy-stripper'),
                            'name' => 'EXIF Metadata Viewer & GPS Privacy Stripper | Toolzy',
                            'url' => url('/tools/exif-metadata-viewer-privacy-stripper'),
                            'description' => 'Inspect camera EXIF and GPS coordinates locally and strip sensitive metadata in one click.',
                            'inLanguage' => 'en',
                            'mainEntityOfPage' => url('/tools/exif-metadata-viewer-privacy-stripper')
                        ],
                        [
                            '@type' => 'Organization',
                            'name' => 'Toolzy',
                            'url' => url('/'),
                            'logo' => url('/images/logo.webp')
                        ],
                        [
                            '@type' => 'BreadcrumbList',
                            'itemListElement' => [
                                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
                                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Tools', 'item' => url('/tools')],
                                ['@type' => 'ListItem', 'position' => 3, 'name' => 'EXIF Metadata Viewer & GPS Stripper', 'item' => url('/tools/exif-metadata-viewer-privacy-stripper')]
                            ]
                        ],
                        [
                            '@type' => 'SoftwareApplication',
                            'name' => 'EXIF Metadata Viewer & GPS Privacy Stripper',
                            'operatingSystem' => 'All',
                            'applicationCategory' => 'UtilitiesApplication',
                            'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'USD']
                        ]
                    ]
                ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            ],
            [
                'page_name' => 'svg-optimizer-jsx-converter',
                'category' => 'Image Tools',
                'meta_title' => 'SVG Optimizer, Path Cleaner & React JSX Converter | Toolzy',
                'meta_description' => 'Clean, sanitize, and minify Figma or Illustrator SVGs locally in your browser. Round decimal precision, toggle currentColor, and export React TSX, CSS Data URI, and Vue 3 SFC.',
                'meta_keywords' => 'SVG optimizer online, SVG to React JSX, SVG cleaner sanitizer, Figma SVG minifier, SVG to CSS data URI, SVG to currentColor',
                'json_ld' => json_encode([
                    '@context' => 'https://schema.org',
                    '@graph' => [
                        [
                            '@type' => 'WebPage',
                            '@id' => url('/tools/svg-optimizer-jsx-converter'),
                            'name' => 'SVG Optimizer & React JSX Converter | Toolzy',
                            'url' => url('/tools/svg-optimizer-jsx-converter'),
                            'description' => 'Optimize, sanitize, and convert SVGs to React JSX, CSS Data URI, and Vue 3 templates locally in your browser.',
                            'inLanguage' => 'en',
                            'mainEntityOfPage' => url('/tools/svg-optimizer-jsx-converter')
                        ],
                        [
                            '@type' => 'Organization',
                            'name' => 'Toolzy',
                            'url' => url('/'),
                            'logo' => url('/images/logo.webp')
                        ],
                        [
                            '@type' => 'BreadcrumbList',
                            'itemListElement' => [
                                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
                                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Tools', 'item' => url('/tools')],
                                ['@type' => 'ListItem', 'position' => 3, 'name' => 'SVG Optimizer & JSX Converter', 'item' => url('/tools/svg-optimizer-jsx-converter')]
                            ]
                        ],
                        [
                            '@type' => 'SoftwareApplication',
                            'name' => 'SVG Optimizer & React JSX Converter',
                            'operatingSystem' => 'All',
                            'applicationCategory' => 'DeveloperApplication',
                            'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'USD']
                        ]
                    ]
                ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            ],
            [
                'page_name' => 'screen-webcam-recorder-no-watermark',
                'category' => 'Media & Downloader Tools',
                'meta_title' => 'Free Online Screen, Webcam & Mic Recorder (No Watermark) | Toolzy',
                'meta_description' => 'Record your screen, tab, webcam PiP bubble, and microphone audio free in your browser with zero watermarks and zero time limits. Download WebM or convert to MP4 via FFmpeg WASM.',
                'meta_keywords' => 'online screen recorder no watermark, free screen and webcam recorder, browser screen capture to MP4, no download screen recorder, PiP webcam screen recorder',
                'json_ld' => json_encode([
                    '@context' => 'https://schema.org',
                    '@graph' => [
                        [
                            '@type' => 'WebPage',
                            '@id' => url('/tools/screen-webcam-recorder-no-watermark'),
                            'name' => 'Free Online Screen, Webcam & Mic Recorder | Toolzy',
                            'url' => url('/tools/screen-webcam-recorder-no-watermark'),
                            'description' => 'Capture screen, webcam overlay, and mixed audio directly in browser with WebM and local MP4 export.',
                            'inLanguage' => 'en',
                            'mainEntityOfPage' => url('/tools/screen-webcam-recorder-no-watermark')
                        ],
                        [
                            '@type' => 'Organization',
                            'name' => 'Toolzy',
                            'url' => url('/'),
                            'logo' => url('/images/logo.webp')
                        ],
                        [
                            '@type' => 'BreadcrumbList',
                            'itemListElement' => [
                                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
                                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Tools', 'item' => url('/tools')],
                                ['@type' => 'ListItem', 'position' => 3, 'name' => 'Screen & Webcam Recorder', 'item' => url('/tools/screen-webcam-recorder-no-watermark')]
                            ]
                        ],
                        [
                            '@type' => 'SoftwareApplication',
                            'name' => 'Free Online Screen & Webcam Recorder',
                            'operatingSystem' => 'All',
                            'applicationCategory' => 'MultimediaApplication',
                            'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'USD']
                        ]
                    ]
                ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            ],
            [
                'page_name' => 'pdf-splitter-extractor-rotator',
                'category' => 'PDF & Document Tools',
                'meta_title' => 'Offline PDF Splitter, Page Extractor & Rotator (No Upload) | Toolzy',
                'meta_description' => 'Visually split, extract pages by range, rotate 90°, reorder, duplicate, or delete PDF pages losslessly in your browser with zero uploads and instant ZIP page splitting.',
                'meta_keywords' => 'split PDF offline, extract PDF pages no upload, rotate PDF pages browser, reorder PDF pages free, split PDF to ZIP',
                'json_ld' => json_encode([
                    '@context' => 'https://schema.org',
                    '@graph' => [
                        [
                            '@type' => 'WebPage',
                            '@id' => url('/tools/pdf-splitter-extractor-rotator'),
                            'name' => 'Offline PDF Splitter, Extractor & Rotator | Toolzy',
                            'url' => url('/tools/pdf-splitter-extractor-rotator'),
                            'description' => 'Split, extract, rotate, and reorder PDF pages visually inside your browser with zero uploads.',
                            'inLanguage' => 'en',
                            'mainEntityOfPage' => url('/tools/pdf-splitter-extractor-rotator')
                        ],
                        [
                            '@type' => 'Organization',
                            'name' => 'Toolzy',
                            'url' => url('/'),
                            'logo' => url('/images/logo.webp')
                        ],
                        [
                            '@type' => 'BreadcrumbList',
                            'itemListElement' => [
                                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
                                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Tools', 'item' => url('/tools')],
                                ['@type' => 'ListItem', 'position' => 3, 'name' => 'PDF Splitter, Extractor & Rotator', 'item' => url('/tools/pdf-splitter-extractor-rotator')]
                            ]
                        ],
                        [
                            '@type' => 'SoftwareApplication',
                            'name' => 'Offline PDF Splitter, Extractor & Rotator',
                            'operatingSystem' => 'All',
                            'applicationCategory' => 'UtilitiesApplication',
                            'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'USD']
                        ]
                    ]
                ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            ],
            [
                'page_name' => 'markdown-html-to-clean-pdf',
                'category' => 'PDF & Document Tools',
                'meta_title' => 'Markdown & HTML to Clean Vector PDF & Invoice Studio | Toolzy',
                'meta_description' => 'Convert Markdown and HTML into crisp, selectable-text A4 or Letter PDFs with invoice, README, and CV templates—100% browser-side with zero watermarks.',
                'meta_keywords' => 'markdown to PDF free, HTML to PDF no watermark, markdown invoice generator PDF, clean CV markdown to PDF, vector PDF export browser',
                'json_ld' => json_encode([
                    '@context' => 'https://schema.org',
                    '@graph' => [
                        [
                            '@type' => 'WebPage',
                            '@id' => url('/tools/markdown-html-to-clean-pdf'),
                            'name' => 'Markdown & HTML to Clean PDF Studio | Toolzy',
                            'url' => url('/tools/markdown-html-to-clean-pdf'),
                            'description' => 'Create clean vector-text PDFs and styled HTML from Markdown or HTML templates with zero watermarks.',
                            'inLanguage' => 'en',
                            'mainEntityOfPage' => url('/tools/markdown-html-to-clean-pdf')
                        ],
                        [
                            '@type' => 'Organization',
                            'name' => 'Toolzy',
                            'url' => url('/'),
                            'logo' => url('/images/logo.webp')
                        ],
                        [
                            '@type' => 'BreadcrumbList',
                            'itemListElement' => [
                                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
                                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Tools', 'item' => url('/tools')],
                                ['@type' => 'ListItem', 'position' => 3, 'name' => 'Markdown & HTML to Clean PDF Studio', 'item' => url('/tools/markdown-html-to-clean-pdf')]
                            ]
                        ],
                        [
                            '@type' => 'SoftwareApplication',
                            'name' => 'Markdown & HTML to Clean PDF Studio',
                            'operatingSystem' => 'All',
                            'applicationCategory' => 'BusinessApplication',
                            'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'USD']
                        ]
                    ]
                ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            ],
            [
                'page_name' => 'ssh-key-env-secret-entropy-generator',
                'category' => 'Security',
                'meta_title' => 'SSH Keypair, .env Secret & Passphrase Entropy Generator | Toolzy',
                'meta_description' => 'Generate Ed25519/ECDSA/RSA OpenSSH keypairs with SHA-256 fingerprints, Laravel APP_KEY & JWT .env secrets, Diceware passphrases, and password entropy offline via Web Crypto.',
                'meta_keywords' => 'Ed25519 SSH key generator browser, Laravel APP_KEY generator, .env secret generator, diceware passphrase generator, password entropy crack time calculator',
                'json_ld' => json_encode([
                    '@context' => 'https://schema.org',
                    '@graph' => [
                        [
                            '@type' => 'WebPage',
                            '@id' => url('/tools/ssh-key-env-secret-entropy-generator'),
                            'name' => 'SSH Keypair, .env Secret & Passphrase Generator | Toolzy',
                            'url' => url('/tools/ssh-key-env-secret-entropy-generator'),
                            'description' => 'Generate OpenSSH Ed25519/RSA keypairs, .env secrets, Diceware passphrases, and analyze password entropy locally via Web Crypto.',
                            'inLanguage' => 'en',
                            'mainEntityOfPage' => url('/tools/ssh-key-env-secret-entropy-generator')
                        ],
                        [
                            '@type' => 'Organization',
                            'name' => 'Toolzy',
                            'url' => url('/'),
                            'logo' => url('/images/logo.webp')
                        ],
                        [
                            '@type' => 'BreadcrumbList',
                            'itemListElement' => [
                                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
                                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Tools', 'item' => url('/tools')],
                                ['@type' => 'ListItem', 'position' => 3, 'name' => 'SSH Key, .env Secret & Entropy Generator', 'item' => url('/tools/ssh-key-env-secret-entropy-generator')]
                            ]
                        ],
                        [
                            '@type' => 'SoftwareApplication',
                            'name' => 'SSH Keypair, .env Secret & Entropy Generator',
                            'operatingSystem' => 'All',
                            'applicationCategory' => 'SecurityApplication',
                            'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'USD']
                        ]
                    ]
                ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            ],
            [
                'page_name' => 'curl-openapi-code-generator',
                'category' => 'Advanced Developer Tools',
                'meta_title' => 'cURL & OpenAPI to Fetch, Laravel Http, Python & TS Converter | Toolzy',
                'meta_description' => 'Convert cURL commands and OpenAPI 3.0 JSON specs into JavaScript Fetch, PHP Laravel Http facade, Python requests, Axios, Go net/http, and TypeScript interfaces locally.',
                'meta_keywords' => 'cURL to fetch, cURL to PHP Laravel Http, cURL to Python requests, OpenAPI to TypeScript code generator, Swagger client code generator',
                'json_ld' => json_encode([
                    '@context' => 'https://schema.org',
                    '@graph' => [
                        [
                            '@type' => 'WebPage',
                            '@id' => url('/tools/curl-openapi-code-generator'),
                            'name' => 'cURL & OpenAPI Code Generator | Toolzy',
                            'url' => url('/tools/curl-openapi-code-generator'),
                            'description' => 'Convert cURL commands and OpenAPI 3.0 specs into Fetch, Laravel Http, Python, Axios, Go, and TypeScript client code.',
                            'inLanguage' => 'en',
                            'mainEntityOfPage' => url('/tools/curl-openapi-code-generator')
                        ],
                        [
                            '@type' => 'Organization',
                            'name' => 'Toolzy',
                            'url' => url('/'),
                            'logo' => url('/images/logo.webp')
                        ],
                        [
                            '@type' => 'BreadcrumbList',
                            'itemListElement' => [
                                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
                                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Tools', 'item' => url('/tools')],
                                ['@type' => 'ListItem', 'position' => 3, 'name' => 'cURL & OpenAPI Code Generator', 'item' => url('/tools/curl-openapi-code-generator')]
                            ]
                        ],
                        [
                            '@type' => 'SoftwareApplication',
                            'name' => 'cURL & OpenAPI Code Generator',
                            'operatingSystem' => 'All',
                            'applicationCategory' => 'DeveloperApplication',
                            'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'USD']
                        ]
                    ]
                ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            ],
        ];
        $urls = [];
        \App\Models\Tool::withoutEvents(function () use ($pages, &$urls) {
            foreach ($pages as $page) {
                \App\Models\Tool::updateOrCreate(
                    ['page_name' => $page['page_name']],
                    $page
                );
                \Illuminate\Support\Facades\Cache::forget('metadata_' . $page['page_name']);
                $urls[] = url('/tools/' . $page['page_name']);
            }
            \Illuminate\Support\Facades\Cache::forget(\App\Models\Tool::HOME_INDEX_CACHE_KEY);
        });

        if (!empty($urls)) {
            foreach (array_chunk($urls, 100) as $batch) {
                \App\Jobs\SubmitIndexNowJob::dispatch($batch);
            }
        }
    }
}
