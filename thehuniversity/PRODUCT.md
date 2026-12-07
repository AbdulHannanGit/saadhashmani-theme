# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Stack

Plain static HTML/CSS/JS, built here first (confirmed by the user). It is then rebuilt section by section in Elementor Pro on a temporary WordPress site (Hostinger, connected through the Novamira CLI) and deployed to the live thehuniversity.com later. So: simple semantic sections, tokens as CSS variables, no framework-only patterns that Elementor cannot reproduce.

## Users

People, mainly in Pakistan and the wider South Asian diaspora, who want to earn online and are starting from little. They arrive from Saad Hashmani's social media and podcasts, on phones first. The job: pick a skill (e-commerce, freelancing, crypto, video editing, immigration), learn it step by step, get live help, and start earning.

## Product Purpose

The H University (thehuniversity.com) is an online academy led by Saad Hashmani: 100+ video courses and structured tutorials, daily live sessions with trainers he hand-picks, and a community, aimed at helping students make money online. Success is a visitor creating an account (Sign up / Enroll) and starting a course.

## Positioning

Saad Hashmani's own platform and personal brand: taught by working practitioners he picked himself, free for students in Pakistan, paid for by him and backers, with daily live sessions and an existing community. Tagline on the logo: "Charting Excellence Shaping Future". Current page title: "Empowering Minds, Igniting Futures".

## Operating Context

- Current site is WordPress (LiteSpeed cache, Stripe, WPForms). Login and sign-up live on the existing platform; the redesign is the public marketing site, so sign-up and login links must keep pointing to the existing flows (URLs to be confirmed).
- Menu today: New Information, Professions, Live Sessions, Learn Quran, Login, Sign Up. Actions: Sign up now, Donate now.
- Footer links: Terms & Conditions, Privacy Policy, Cancellation of Subscription Policy; support email info@thehuniversity.com.
- Required disclaimer today: teaching is for education only; the team does not guarantee profits or financial success.

## Capabilities and Constraints

Courses listed on the current site: Amazon Private Label, Amazon Wholesale, Crypto, Shopify, TikTok Shop, Video Editing, Client Acquisition, Immigration, Daraz, Anthropic AI Course (free Anthropic courses with certificates). "More new skills coming soon."
Features: 100+ video courses, daily live sessions, community, aptitude tests, cancel anytime.
Stated pricing: "$20/month forever"; courses free in Pakistan (per the FAQ).
Open decisions (to confirm with the owner before the live site, not invented here):
- Member count: confirmed by the owner as "300,000+" (the live page also says "200,000+ students" in one place; the new site uses 300,000+ only).
- Income and instructor claims ("earn $10k/month", "millionaire coaches/mentors") and the funding claims in the FAQ need the owner's confirmation and sit beside the disclaimer. The redesign should not make earnings promises beyond what he can support.
- Menu: the owner chose to keep none of the old entries (New Information, Professions, Live Sessions, Learn Quran). The new menu is Courses, Pricing, FAQ, Log in, Sign up. Live sessions stay described on the page as a feature. Sign-up is https://thehuniversity.com/plans/reg/, login https://thehuniversity.com/login/.

## Brand Commitments

Keep the current logo and brand colours (user's decision). Logo: gold heraldic eagle with a crown and an "H" shield, the wordmark "H UNIVERSITY" in gold serif capitals and the line "Charting Excellence Shaping Future" (assets/The-H-University-Logo-Option-2.png, transparent PNG; assets/cropped-cropped-H-Icon.png is the favicon). Colours observed on the live site: gold #bb9040 / #c3984a / #ad8b3a on deep navy-black #06111b, with grey #b0b2b6 and white; fonts Inter and General Sans.

## Evidence on Hand

Snapshot of the current homepage HTML in docs/current-site-snapshot.html. Course thumbnails exist on the live site under wp-content/uploads/2024/10 (Private Label, Wholesale, Crypto Trading, TikTok). No student testimonials or case studies are on the page; none may be invented.

## Product Principles

1. Honest ambition: show the real courses, the real teacher and the real price; no invented numbers, testimonials or income proof.
2. Phone first: most visitors come from social media on mobile.
3. One clear action: create an account, with the education-only disclaimer kept visible.
4. Premium and trustworthy, not hype: the gold crest sets an academy tone, so urgency and fear copy from the current page ("times is not on your side") is retired.
5. Everything must rebuild cleanly in Elementor Pro.

## Accessibility & Inclusion

Many visitors are on mid-range phones and slow connections: light images, readable contrast of gold on dark, large tap targets. English today; Urdu support may follow and is not decided.
