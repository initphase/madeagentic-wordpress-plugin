=== MadeAgentic AI Receptionist ===
Contributors: initphase
Tags: ai receptionist, ai chatbot, chatbot, answering service, live chat
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

AI receptionist for your website and phone. Adds your MadeAgentic website chatbot to every page with one line.

== Description ==

AI receptionist for your website and phone. This plugin adds your MadeAgentic website chatbot to your WordPress site, so visitors get answers, enquiries get qualified, and good fits get a booked call in the chat.

The plugin is free and has no locked features. You connect it to your MadeAgentic agent, and the plan limits live in the service:

* 30-day trial with Core, no card.
* Then Free: up to 10 chats a month on the website, with the "Get your own AI receptionist" link under the widget.
* Core (the paid plan) removes the link and has no chat limit.

The phone part is on the paid plan. It is not in the trial and not on Free. On a call the agent answers, asks what matters, takes the caller's name and number and offers a callback. It does not book calls, transfer to a person, send texts or take voicemail.

Source code is maintained at https://github.com/initphase/madeagentic-wordpress-plugin.

== Installation ==

1. In WordPress, go to Plugins > Add New and install "MadeAgentic AI Receptionist", or upload the plugin zip.
2. Activate the plugin.
3. Open Settings > AI Receptionist.
4. Click "Build my agent from this site" to open the builder with your site URL filled in, or paste an agent ID you already have.
5. Save. The widget shows on every page, except the pages you select to exclude.

== Frequently Asked Questions ==

= Where do I find my agent ID? =

In your MadeAgentic dashboard, in the settings of the agent you want on this site. It starts with ag_.

= Does the plugin work without an account? =

No. The plugin loads the widget of the agent you connect. The agent runs on MadeAgentic, and you need an agent ID from your account.

= Can I hide the widget on some pages? =

Yes. Select the pages under Settings > AI Receptionist, in "Pages without the widget".

= Is the widget locked behind a plan? =

No. Every feature of the plugin is available to you. Chat limits are part of the MadeAgentic service: 30 days of Core, then Free with 10 chats a month, or Core for no chat limit. The phone is on the paid plan.

= Does it book on phone calls? =

No. On calls the agent answers, qualifies and offers a callback. It does not book, transfer, send texts or take voicemail. The widget in the chat can book calls.

== Screenshots ==

1. The widget on a demo site.
2. The settings page in WordPress.

== Changelog ==

= 1.0.0 =
* First version. Connect an agent, show the widget on every page, exclude pages.

== Upgrade Notice ==

= 1.0.0 =
First version.

== External services ==

This plugin connects to MadeAgentic, a service operated by Initphase Pte. Ltd. (UEN 202615594C), 160 Robinson Road, #14-04 Singapore Business Federation Center, Singapore 068914.

It loads the widget script from https://cdn.madeagentic.com/widget.js when a page is shown, and the widget talks to https://core.madeagentic.com.

What is sent:

* Your agent ID, which is public.
* The address of the page the visitor is on.
* What the visitor writes in the chat, and the voice audio of the conversation, to answer it.

MadeAgentic answers from the knowledge you give the agent. Conversations are kept as text; voice audio is not recorded. Data is deleted within 90 days after an account closes.

Terms: https://madeagentic.com/legal/terms
Privacy: https://madeagentic.com/legal/privacy
