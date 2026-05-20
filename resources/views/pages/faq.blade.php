@extends('layouts.storefront', ['title' => 'EchoMart | FAQ'])

@section('content')
    <div class="page-header" style="text-align: center; padding: 60px 20px; background: linear-gradient(135deg, var(--bg) 0%, rgba(200, 93, 46, 0.05) 100%); border-bottom: 1px solid var(--line);">
        <span class="eyebrow" style="margin-bottom: 12px; display: inline-block;">Help Center</span>
        <h1 style="font-size: clamp(2rem, 4vw, 3rem); margin: 0 0 16px;">Frequently Asked Questions</h1>
        <p class="lead" style="max-width: 600px; margin: 0 auto;">Find answers to our most common questions below. If you can't find what you're looking for, feel free to contact us.</p>
    </div>

    <section style="max-width: 800px; margin: 40px auto 80px; padding: 0 20px;">
        
        <div style="margin-bottom: 40px;">
            <h2 style="font-size: 1.5rem; margin-bottom: 20px; border-bottom: 1px solid var(--line); padding-bottom: 10px;">Orders & Shipping</h2>
            
            <div class="faq-item" style="margin-bottom: 16px; border: 1px solid var(--line); border-radius: 12px; background: var(--surface-strong); overflow: hidden;">
                <details style="padding: 20px; cursor: pointer;">
                    <summary style="font-weight: 600; font-size: 1.1rem; list-style: none; display: flex; justify-content: space-between; align-items: center;">
                        How long does shipping take?
                        <span style="color: var(--accent);">+</span>
                    </summary>
                    <p style="margin: 16px 0 0; color: var(--muted); line-height: 1.6; border-top: 1px solid var(--line); padding-top: 16px;">Standard shipping takes 3-5 business days. Expedited shipping is available at checkout and usually takes 1-2 business days.</p>
                </details>
            </div>

            <div class="faq-item" style="margin-bottom: 16px; border: 1px solid var(--line); border-radius: 12px; background: var(--surface-strong); overflow: hidden;">
                <details style="padding: 20px; cursor: pointer;">
                    <summary style="font-weight: 600; font-size: 1.1rem; list-style: none; display: flex; justify-content: space-between; align-items: center;">
                        Do you ship internationally?
                        <span style="color: var(--accent);">+</span>
                    </summary>
                    <p style="margin: 16px 0 0; color: var(--muted); line-height: 1.6; border-top: 1px solid var(--line); padding-top: 16px;">Yes, we ship to over 50 countries worldwide. International shipping rates and times vary depending on the destination.</p>
                </details>
            </div>
            
            <div class="faq-item" style="margin-bottom: 16px; border: 1px solid var(--line); border-radius: 12px; background: var(--surface-strong); overflow: hidden;">
                <details style="padding: 20px; cursor: pointer;">
                    <summary style="font-weight: 600; font-size: 1.1rem; list-style: none; display: flex; justify-content: space-between; align-items: center;">
                        How can I track my order?
                        <span style="color: var(--accent);">+</span>
                    </summary>
                    <p style="margin: 16px 0 0; color: var(--muted); line-height: 1.6; border-top: 1px solid var(--line); padding-top: 16px;">Once your order ships, you will receive an email with a tracking number and a link to view the status of your delivery.</p>
                </details>
            </div>
        </div>

        <div style="margin-bottom: 40px;">
            <h2 style="font-size: 1.5rem; margin-bottom: 20px; border-bottom: 1px solid var(--line); padding-bottom: 10px;">Returns & Exchanges</h2>
            
            <div class="faq-item" style="margin-bottom: 16px; border: 1px solid var(--line); border-radius: 12px; background: var(--surface-strong); overflow: hidden;">
                <details style="padding: 20px; cursor: pointer;">
                    <summary style="font-weight: 600; font-size: 1.1rem; list-style: none; display: flex; justify-content: space-between; align-items: center;">
                        What is your return policy?
                        <span style="color: var(--accent);">+</span>
                    </summary>
                    <p style="margin: 16px 0 0; color: var(--muted); line-height: 1.6; border-top: 1px solid var(--line); padding-top: 16px;">We accept returns within 30 days of purchase. Items must be unworn, unwashed, and in their original packaging.</p>
                </details>
            </div>

            <div class="faq-item" style="margin-bottom: 16px; border: 1px solid var(--line); border-radius: 12px; background: var(--surface-strong); overflow: hidden;">
                <details style="padding: 20px; cursor: pointer;">
                    <summary style="font-weight: 600; font-size: 1.1rem; list-style: none; display: flex; justify-content: space-between; align-items: center;">
                        How do I start a return?
                        <span style="color: var(--accent);">+</span>
                    </summary>
                    <p style="margin: 16px 0 0; color: var(--muted); line-height: 1.6; border-top: 1px solid var(--line); padding-top: 16px;">You can initiate a return by contacting our support team via the Contact Us page with your order number.</p>
                </details>
            </div>
        </div>

        <div style="text-align: center; margin-top: 60px; padding: 40px; background: var(--surface-strong); border-radius: 16px; border: 1px solid var(--line);">
            <h3 style="margin-bottom: 16px;">Still have questions?</h3>
            <p style="color: var(--muted); margin-bottom: 24px;">We're always happy to help.</p>
            <a class="cta" href="{{ route('contact') }}">Contact Support</a>
        </div>

    </section>

    <style>
        details > summary::-webkit-details-marker {
            display: none;
        }
        details[open] summary span {
            transform: rotate(45deg);
            transition: transform 0.2s;
        }
        details summary span {
            transition: transform 0.2s;
            font-size: 1.5rem;
            line-height: 1;
        }
    </style>
@endsection
