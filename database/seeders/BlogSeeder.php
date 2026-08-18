<?php 

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\StaticPage;

class BlogSeeder extends Seeder
{
    public function run()
    {
        $posts = [
            [
                'page_name' => 'blog/optimize-token-usage-coding-agents',
                'meta_title' => 'How to Optimize Token Usage in AI Coding Agents: A Practical Developer\'s Guide - Toolzy Blog',
                'meta_description' => 'Learn how to reduce token consumption in AI coding agents using context engineering, prompt optimization, tool management, model selection, and workflow design. Discover practical techniques to lower costs, improve response speed, and increase development efficiency.',
                'meta_keywords' => 'optimize token usage, AI coding agents, context engineering, LLM cost reduction, prompt optimization, AI developer workflows, token efficiency, Claude Code, Cursor optimization',
                'json_ld' => json_encode([
                    '@context' => 'https://schema.org',
                    '@graph' => [
                        [
                            '@type' => 'BlogPosting',
                            '@id' => url('/blog/optimize-token-usage-coding-agents'),
                            'url' => url('/blog/optimize-token-usage-coding-agents'),
                            'headline' => 'How to Optimize Token Usage in AI Coding Agents: A Practical Developer\'s Guide',
                            'description' => 'Learn how to reduce token consumption in AI coding agents using context engineering, prompt optimization, tool management, model selection, and workflow design. Discover practical techniques to lower costs, improve response speed, and increase development efficiency.',
                            'inLanguage' => 'en',
                            'keywords' => 'optimize token usage, AI coding agents, context engineering, LLM cost reduction, prompt optimization, AI developer workflows',
                            'articleSection' => 'AI & Developer Tools',
                            'mainEntityOfPage' => url('/blog/optimize-token-usage-coding-agents'),
                            'author' => [
                                '@type' => 'Organization',
                                'name' => 'Toolzy Team',
                                'url' => url('/')
                            ],
                            'publisher' => [
                                '@type' => 'Organization',
                                'name' => 'Toolzy',
                                'url' => url('/'),
                                'logo' => url('/images/logo.webp')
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
                                    'name' => 'Blog',
                                    'item' => url('/blog')
                                ],
                                [
                                    '@type' => 'ListItem',
                                    'position' => 3,
                                    'name' => 'Optimize Token Usage in AI Coding Agents',
                                    'item' => url('/blog/optimize-token-usage-coding-agents')
                                ]
                            ]
                        ]
                    ]
                ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            ],
            [
                'page_name' => 'blog/context-engineering-ai-agents',
                'meta_title' => 'Context Engineering: How to Give AI Agents the Right Information - Toolzy Blog',
                'meta_description' => 'Learn how context engineering helps AI agents access the right information at the right time. Discover practical strategies for context retrieval, memory, tools, compaction, RAG, and reliable agent design.',
                'meta_keywords' => 'context engineering, AI agents, prompt engineering vs context engineering, LLM memory, context compaction, just in time retrieval, agentic workflows, RAG, tool context',
                'json_ld' => json_encode([
                    '@context' => 'https://schema.org',
                    '@graph' => [
                        [
                            '@type' => 'BlogPosting',
                            '@id' => url('/blog/context-engineering-ai-agents'),
                            'url' => url('/blog/context-engineering-ai-agents'),
                            'headline' => 'Context Engineering: How to Give AI Agents the Right Information',
                            'description' => 'Learn how context engineering helps AI agents access the right information at the right time. Discover practical strategies for context retrieval, memory, tools, compaction, RAG, and reliable agent design.',
                            'inLanguage' => 'en',
                            'keywords' => 'context engineering, AI agents, prompt engineering vs context engineering, LLM memory, context compaction, just in time retrieval, agentic workflows',
                            'articleSection' => 'AI & Agentic Systems',
                            'mainEntityOfPage' => url('/blog/context-engineering-ai-agents'),
                            'author' => [
                                '@type' => 'Organization',
                                'name' => 'Toolzy Team',
                                'url' => url('/')
                            ],
                            'publisher' => [
                                '@type' => 'Organization',
                                'name' => 'Toolzy',
                                'url' => url('/'),
                                'logo' => url('/images/logo.webp')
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
                                    'name' => 'Blog',
                                    'item' => url('/blog')
                                ],
                                [
                                    '@type' => 'ListItem',
                                    'position' => 3,
                                    'name' => 'Context Engineering: How to Give AI Agents the Right Information',
                                    'item' => url('/blog/context-engineering-ai-agents')
                                ]
                            ]
                        ],
                        [
                            '@type' => 'FAQPage',
                            'mainEntity' => [
                                [
                                    '@type' => 'Question',
                                    'name' => 'What is context engineering in AI?',
                                    'acceptedAnswer' => [
                                        '@type' => 'Answer',
                                        'text' => 'Context engineering is the process of selecting, organizing, retrieving, transforming, and managing the information provided to an AI model so that an agent has the right information to complete its task.'
                                    ]
                                ],
                                [
                                    '@type' => 'Question',
                                    'name' => 'Why is context engineering important for AI agents?',
                                    'acceptedAnswer' => [
                                        '@type' => 'Answer',
                                        'text' => 'AI agents perform multi-step tasks and continuously generate new information. Without effective context management, agents can become overwhelmed by irrelevant, outdated, or redundant information.'
                                    ]
                                ],
                                [
                                    '@type' => 'Question',
                                    'name' => 'What is the difference between prompt engineering and context engineering?',
                                    'acceptedAnswer' => [
                                        '@type' => 'Answer',
                                        'text' => 'Prompt engineering focuses primarily on designing instructions for an AI model. Context engineering manages the broader information environment, including prompts, memory, tools, retrieved data, conversation history, task state, and external resources.'
                                    ]
                                ],
                                [
                                    '@type' => 'Question',
                                    'name' => 'What is context compaction?',
                                    'acceptedAnswer' => [
                                        '@type' => 'Answer',
                                        'text' => 'Context compaction is the process of reducing a large accumulated context into a smaller representation that preserves the information necessary for an agent to continue working effectively.'
                                    ]
                                ]
                            ]
                        ]
                    ]
                ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            ],
            [
                'page_name' => 'blog/trending-ai-blog-topics-2026',
                'meta_title' => 'Trending AI Blog Topics to Write About in 2026: 50 Ideas That Can Drive Traffic - Toolzy Blog',
                'meta_description' => 'Discover 50 trending AI blog topics to write about in 2026, from agentic AI and AI coding agents to AI search, multimodal models, AI security, regulation, robotics, and the future of work.',
                'meta_keywords' => 'trending AI blog topics, AI blog topics 2026, AI topics to write about, trending AI topics, artificial intelligence blog ideas, AI content ideas, AI writing topics, AI trends 2026, AI article ideas, generative AI topics, agentic AI topics, AI technology trends, AI content strategy',
                'json_ld' => json_encode([
                    '@context' => 'https://schema.org',
                    '@graph' => [
                        [
                            '@type' => 'BlogPosting',
                            '@id' => url('/blog/trending-ai-blog-topics-2026'),
                            'url' => url('/blog/trending-ai-blog-topics-2026'),
                            'headline' => 'Trending AI Blog Topics to Write About in 2026: 50 Ideas That Can Drive Traffic',
                            'description' => 'Discover 50 trending AI blog topics to write about in 2026, from agentic AI and AI coding agents to AI search, multimodal models, AI security, regulation, robotics, and the future of work.',
                            'inLanguage' => 'en',
                            'keywords' => 'trending AI blog topics, AI blog topics 2026, AI topics to write about, trending AI topics, artificial intelligence blog ideas, AI content ideas, generative AI topics, agentic AI topics',
                            'articleSection' => 'AI Trends & Content Strategy',
                            'mainEntityOfPage' => url('/blog/trending-ai-blog-topics-2026'),
                            'author' => [
                                '@type' => 'Organization',
                                'name' => 'Toolzy Team',
                                'url' => url('/')
                            ],
                            'publisher' => [
                                '@type' => 'Organization',
                                'name' => 'Toolzy',
                                'url' => url('/'),
                                'logo' => url('/images/logo.webp')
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
                                    'name' => 'Blog',
                                    'item' => url('/blog')
                                ],
                                [
                                    '@type' => 'ListItem',
                                    'position' => 3,
                                    'name' => 'Trending AI Blog Topics to Write About in 2026',
                                    'item' => url('/blog/trending-ai-blog-topics-2026')
                                ]
                            ]
                        ],
                        [
                            '@type' => 'FAQPage',
                            'mainEntity' => [
                                [
                                    '@type' => 'Question',
                                    'name' => 'What are the best AI blog topics to write about in 2026?',
                                    'acceptedAnswer' => [
                                        '@type' => 'Answer',
                                        'text' => 'The highest-performing topics center on agentic AI, AI coding agents, answer engine optimization (AEO), multimodal audio/video workflows, local small language models (SLMs), enterprise AI security, and global AI regulation compliance.'
                                    ]
                                ],
                                [
                                    '@type' => 'Question',
                                    'name' => 'Is AI still a profitable niche for blogging in 2026?',
                                    'acceptedAnswer' => [
                                        '@type' => 'Answer',
                                        'text' => 'Yes, but success requires vertical specialization. High-intent topics focusing on developer workflows, enterprise compliance, and technical implementation command significantly higher ad rates, affiliate earnings, and consulting leads than generic introductory AI overviews.'
                                    ]
                                ],
                                [
                                    '@type' => 'Question',
                                    'name' => 'What AI topics are trending right now?',
                                    'acceptedAnswer' => [
                                        '@type' => 'Answer',
                                        'text' => 'Key trending topics include autonomous coding agents, Model Context Protocol (MCP) tools, prompt injection defenses, EU AI Act compliance milestones, test-time reasoning models, and real-time voice-to-voice streaming agents.'
                                    ]
                                ],
                                [
                                    '@type' => 'Question',
                                    'name' => 'How do I find trending AI keywords with low competition?',
                                    'acceptedAnswer' => [
                                        '@type' => 'Answer',
                                        'text' => 'Monitor developer GitHub repositories, Discord communities, and arXiv preprints. Newly coined protocols, tool integrations, and framework updates experience rapid search spikes before traditional keyword tools register high competition scores.'
                                    ]
                                ],
                                [
                                    '@type' => 'Question',
                                    'name' => 'Should I write about breaking AI news or evergreen guides?',
                                    'acceptedAnswer' => [
                                        '@type' => 'Answer',
                                        'text' => 'You should combine both. Use breaking news to capture immediate search surges and brand attention, but anchor those stories back to evergreen pillar guides that generate sustainable organic search traffic for years.'
                                    ]
                                ]
                            ]
                        ]
                    ]
                ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            ],
        ];

        $urls = [];
        StaticPage::withoutEvents(function () use ($posts, &$urls) {
            foreach ($posts as $post) {
                StaticPage::updateOrCreate(
                    ['page_name' => $post['page_name']],
                    $post
                );
                
                $urls[] = url('/' . $post['page_name']);
            }
        });

        if (!empty($urls)) {
            foreach (array_chunk($urls, 100) as $batch) {
                \App\Jobs\SubmitIndexNowJob::dispatch($batch);
            }
        }
    }
}
