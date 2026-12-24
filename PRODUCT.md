# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Users

Guests of a cafe who want to ask about the menu, seating, facilities or policies, and to request a table. Their primary job is talking with the AI. Cafe owners and staff manage the content, reservations and handed-over conversations in the admin panel.

The project is a portfolio/demo piece, so people evaluating the author's work are also an audience.

## Product Purpose

An interactive cafe site in which conversation with an AI is the centre of the experience. Menu items, seating areas and availability appear from within the conversation.

## Positioning

The AI answers from controlled cafe data through a whitelist of tools. Prices without a tool source are rejected, and reservation requests are confirmed by a person.

## Operating Context

- Guests use the site without logging in; each cafe lives at its own URL slug.
- Staff review reservations and reply to handed-over conversations in `/admin`.
- The chat needs an OpenAI-compatible LLM server with function calling.

## Capabilities and Constraints

- Must remain: three languages (Indonesian, English, Japanese), the coffee machine simulator, and multiple cafes in one application.
- The domain stays a cafe; the database and business logic are kept.
- The coffee machine is a labelled simulation without payment or a physical device.
- The AI repeats allergen data and never declares a dish safe.
- Product name: Dear Coffee (slug `dear-coffee`).
- Scene intros are static text: no typing effect, narrator avatar or read-aloud button.
- The AI does not speak its replies (text-to-speech removed). Voice input through the microphone stays.
- Interface sound effects stay, always user-triggered and mutable.

## Brand Commitments

- The name is Dear Coffee, with a new visual identity distinct from Cafe AI.
- No guide character.
- Easy for anyone, including non-technical guests: familiar website behaviour (header navigation, normal scrolling, an obvious chat input). The user rejected a tiled-floor design as too unconventional and confusing, then a plain cream-and-brown cafe site as too generic. The look must be recognisably its own without making guests learn anything.
- No tile motif. The admin panel is a plain, standard one.
- Guest pages and the admin panel are both redesigned.

## Evidence on Hand

- Demo menu, seating and knowledge content in `database/seeders`.
- Interface copy in `lang/{id,en,ja}`.
- Menu, seating and scene illustrations in `public/images`, inherited from Cafe AI.
- The cafe is fictional. There are no real customers, testimonials or usage figures; do not fabricate them.

## Product Principles

- Conversation leads; browsing pages support it.
- Facts come from cafe data, not from the model.
- A person confirms every reservation request.
- Demonstration content is honest about being a demonstration.
