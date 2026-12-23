<template>
    <div class="bloghub-home overflow-clip">
        <Section variant="ink" class="hero bg-[#202628] text-[#faf8f4]">
            <div
                class="
                    intro grid grid-cols-1 items-start gap-[24px] pt-[27px] pb-[36px]
                    min-[768px]:pt-[60px] min-[901px]:grid-cols-[1.15fr_1fr] min-[901px]:gap-[5%]
                    min-[901px]:pb-[140px] min-[1151px]:pt-[70px] min-[1600px]:pt-[100px]
                "
            >
                <div>
                    <Eyebrow>Give your readers a voice</Eyebrow>
                    <h1
                        class="
                            mt-[26px] mb-[20px] text-[clamp(48px,6vw,92px)] leading-[1.02] font-[850]
                            tracking-[-0.05em] text-balance min-[768px]:mt-[20px]
                        "
                    >
                        Beyond the
                        <br />
                        <span class="text-[#ff994f]">blog post.</span>
                    </h1>

                    <p class="lead max-w-[46ch] text-[19px] leading-[1.55]">
                        Extend RainLab.Blog with custom fields, reader comments and archives by author,
                        date or tag in October CMS.
                    </p>

                    <div class="actions mt-[30px] flex flex-wrap gap-[14px]">
                        <Button :href="withBase('/guide/start.html')">
                            Get started
                            <IconArrowRight :size="19" />
                        </Button>
                        <Button variant="outline" :href="withBase('/reference/overview.html')">
                            References
                        </Button>
                    </div>
                    <InstallCommand command="php artisan plugin:install RatMD.BlogHub" />
                </div>
                <svg
                    class="art m-auto w-full max-w-[380px] min-[901px]:max-w-[520px]"
                    viewBox="0 0 510 405"
                    fill="none"
                    aria-hidden="true"
                >
                    <g stroke="#101416" stroke-width="4" stroke-linejoin="round">
                        <g transform="rotate(-8 237 202)">
                            <rect x="83" y="46" width="320" height="318" rx="14" fill="#101416" />
                            <rect x="73" y="35" width="320" height="318" rx="14" fill="#fff9ee" />
                            <path d="M75 85H391" />
                            <circle
                                v-for="x in [100, 123, 146]"
                                :key="x"
                                :cx="x"
                                cy="61"
                                r="6"
                                fill="#ff994f"
                            />
                            <path d="M104 115H340M104 135H244" stroke-width="12" />
                            <rect x="104" y="162" width="115" height="93" rx="4" fill="#57d8c0" />
                            <circle cx="185" cy="190" r="14" fill="#fae830" />
                            <path
                                d="M105 232L142 193 174 228 191 214 218 239V254H105Z"
                                fill="#202628"
                            />
                            <path
                                d="M241 169H358M241 189H336M241 209H358M241 229H302M104 280H349M104 301H271"
                                stroke-width="7"
                            />
                        </g>
                        <g transform="rotate(7 385 124)">
                            <path
                                d="M317 53H459Q482 53 482 76V147Q482 169 459 169H395L348 206V169H317Q296 169 296 147V76Q296 53 317 53Z"
                                fill="#101416"
                            />
                            <path
                                d="M309 44H451Q474 44 474 67V138Q474 160 451 160H387L340 197V160H309Q288 160 288 138V67Q288 44 309 44Z"
                                fill="#ff994f"
                            />
                            <circle
                                v-for="x in [339, 381, 423]"
                                :key="x"
                                :cx="x"
                                cy="102"
                                r="10"
                                fill="#101416"
                            />
                        </g>
                        <g transform="rotate(9 354 301)">
                            <path d="M254 310L296 268H456V352H296Z" fill="#101416" />
                            <path d="M248 302L290 260H450V344H290Z" fill="#fae830" />
                            <circle cx="284" cy="302" r="7" fill="#202628" />
                            <text
                                x="310"
                                y="314"
                                fill="#101416"
                                stroke="none"
                                font-size="35"
                                font-weight="850"
                            >
                                #twig
                            </text>
                        </g>
                    </g>
                    <path
                        d="M29 61H63M46 44V78M429 220H465M447 202V238M63 343H87M75 331V355"
                        stroke="#57d8c0"
                        stroke-width="5"
                    />
                </svg>
            </div>
        </Section>

        <Section edge-top class="paths pt-[60px] pb-[clamp(40px,5vw,64px)]">
            <Eyebrow>Practical guides</Eyebrow>
            <h2
                class="
                    my-[20px] text-[clamp(36px,4vw,62px)] leading-[1.02] font-[850] tracking-[-0.05em]
                    text-balance
                "
            >
                What would you like to build?
            </h2>

            <div
                class="
                    cards mt-[36px] grid grid-cols-1 gap-[24px] min-[901px]:grid-cols-3
                    min-[901px]:gap-[26px]
                "
            >
                <Card v-for="item in guides" :key="item.slug" shadow="hover">
                    <CardIcon><component :is="item.icon" :size="32" aria-hidden="true" /></CardIcon>

                    <CardHeader>
                        <CardTitle as="h3">{{ item.title }}</CardTitle>
                        <CardDescription>{{ item.text }}</CardDescription>
                    </CardHeader>

                    <CardFooter>
                        <Button :href="withBase('/' + item.slug + '.html')" size="sm" soft>
                            {{ item.action }}
                            <IconArrowRight :size="16" />
                        </Button>
                    </CardFooter>
                </Card>
            </div>
            <div
                class="
                    features mt-[36px] grid grid-cols-1 gap-[24px] min-[901px]:grid-cols-3
                    min-[901px]:gap-[26px]
                "
            >
                <section
                    v-for="group in features"
                    :key="group.title"
                    class="border-t border-solid border-(--vp-c-divider) pt-[24px]"
                >
                    <h3 class="text-[21px] font-extrabold tracking-[-0.03em]">{{ group.title }}</h3>
                    <ul class="mt-[16px] list-none p-0">
                        <li
                            v-for="item in group.items"
                            :key="item.href"
                            class="my-[10px] flex gap-[10px] text-[15px] leading-[1.5]"
                        >
                            <IconCheck
                                class="mt-[2px] flex-none text-(--vp-c-brand-1)"
                                :size="19"
                                aria-hidden="true"
                            />
                            <a
                                class="
                                    hover:text-(--vp-c-brand-1) hover:underline
                                    focus-visible:text-(--vp-c-brand-1) focus-visible:underline
                                "
                                :href="withBase(item.href)"
                            >
                                {{ item.label }}
                            </a>
                        </li>
                    </ul>
                </section>
            </div>
        </Section>

        <CallToAction>
            <CallToActionContent>
                <CallToActionTitle>
                    Got a nose for bugs?
                    <br />
                    Run with the rats.
                </CallToActionTitle>
                <CallToActionDescription>
                    Share a tricky Twig example, report a bug or contribute a fix.
                </CallToActionDescription>
            </CallToActionContent>
            <div class="actions flex flex-wrap gap-[14px]">
                <Button href="https://github.com/RatMD/bloghub-plugin" variant="dark">
                    <IconBrandGithub :size="21" aria-hidden="true" />
                    View BlogHub on GitHub
                </Button>
                <Button href="https://rat.md/join-the-rats" variant="light-outline">
                    Join the rats
                </Button>
            </div>
        </CallToAction>
    </div>
</template>

<script lang="ts">
import type { Component } from 'vue';

interface GuideCard {
    icon: Component;
    title: string;
    slug: string;
    action: string;
    text: string;
}

interface FeatureGroup {
    title: string;
    items: { label: string; href: string }[];
}
</script>

<script lang="ts" setup>
import { withBase } from 'vitepress';
import InstallCommand from './InstallCommand.vue';
import { Button, Eyebrow, Section } from '@rat.md/fur';
import { Card, CardIcon, CardHeader, CardTitle, CardDescription, CardFooter } from '@rat.md/fur/card';
import {
    CallToAction,
    CallToActionContent,
    CallToActionDescription,
    CallToActionTitle,
} from '@rat.md/fur/call-to-action';
import {
    IconArrowRight,
    IconBrandGithub,
    IconCheck,
    IconMessageCircle,
    IconTags,
    IconForms,
} from '@tabler/icons-vue';

const guides: GuideCard[] = [
    {
        icon: IconForms,
        title: 'Custom fields',
        slug: 'guide/fields',
        action: 'Add a subtitle',
        text: 'Give editors a subtitle field, then display it below the headline in Twig.',
    },
    {
        icon: IconMessageCircle,
        title: 'Comments',
        slug: 'guide/discussion',
        action: 'Set up moderation',
        text: 'Decide who can reply, review guest comments and keep the conversation on topic.',
    },
    {
        icon: IconTags,
        title: 'Archives',
        slug: 'guide/archives',
        action: 'Build an archive',
        text: 'Help readers find another piece by the same author or follow a favourite subject.',
    },
];

const features: FeatureGroup[] = [
    {
        title: 'For editors',
        items: [
            {
                label: 'Give authors a public profile',
                href: '/guide/archives.html#give-an-author-a-public-url',
            },
            { label: 'Highlight promoted tags', href: '/reference/tags.html' },
            { label: 'Compare post statistics', href: '/reference/dashboard.html' },
        ],
    },
    {
        title: 'For moderators',
        items: [
            {
                label: 'Choose who can reply per post',
                href: '/guide/discussion.html#choose-a-policy-for-the-post',
            },
            {
                label: 'Review guest comments before publication',
                href: '/guide/discussion.html#review-a-reply',
            },
            { label: 'Pin favourite replies', href: '/reference/comment-section.html' },
        ],
    },
    {
        title: 'For theme developers',
        items: [
            { label: 'Display reading time in Twig', href: '/reference/posts.html#article-details' },
            { label: 'Suggest related articles', href: '/reference/posts.html#what-to-read-next' },
            { label: 'Seed demo posts with featured images', href: '/guide/import.html' },
        ],
    },
];
</script>

<style scoped>
.rat-call-to-action {
    --section-background: #a63e0e;
    --section-foreground: white;
}

:global(.Layout:has(.bloghub-home) > .VPFooter) {
    margin-top: 0;
}
</style>
