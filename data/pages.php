<?php

function fabius_editorial_pages(): array
{
    $assets = 'assets/images/shoot/';

    return [
        'house' => [
            'eyebrow' => 'The House of FABIUS',
            'title' => 'Every Legacy<br>Begins With Time',
            'description' => 'Discover the purpose, perspective and quiet confidence behind FABIUS.',
            'hero' => $assets . 'revisions/editorial-house.jpg',
            'intro_title' => 'Where Time<br><em>Becomes Legacy</em>',
            'intro' => [
                'Before history was written, time was observed. Across centuries and civilizations, humanity has sought not only to measure time, but to give meaning to it.',
                'That belief inspired FABIUS: a modern Indian watch house shaped by timeless craftsmanship, refined design and an enduring respect for life’s defining moments.',
            ],
            'quote' => 'A watch should remind you of where you’ve been, celebrate where you are, and inspire you to embrace where you’re going.',
            'sections' => [
                ['number' => '01', 'title' => 'Born With Purpose', 'body' => ['FABIUS was created for individuals who value precision, purpose and enduring style. Each timepiece is conceived as a companion to achievements, celebrations and quiet personal triumphs.', 'Rooted in India’s growing appreciation for luxury and guided by a global design perspective, the house brings together contemporary expression and timeless character.']],
                ['number' => '02', 'title' => 'Designed for Generations', 'body' => ['Every curve, dial, movement and finish reflects a commitment to quality, authenticity and thoughtful attention to detail.', 'The ambition is simple: to create watches worthy of being worn today and cherished for generations to come.']],
                ['number' => '03', 'title' => 'Our Promise', 'body' => ['FABIUS speaks with quiet confidence. We believe luxury is found in thoughtful design, reliable performance, transparent practices and attentive customer support, never in excess for its own sake.']],
            ],
            'links' => [['label' => 'Our Philosophy', 'href' => 'our-philosophy.php'], ['label' => 'Craftsmanship', 'href' => 'craftsmanship.php'], ['label' => 'The Art of Timekeeping', 'href' => 'art-of-timekeeping.php']],
        ],
        'philosophy' => [
            'eyebrow' => 'The House of FABIUS', 'title' => 'Our<br>Philosophy',
            'description' => 'True luxury is measured by the meaning a timepiece carries.',
            'hero' => $assets . 'revisions/editorial-philosophy.jpg',
            'intro_title' => 'Time Is Life’s Most<br><em>Valuable Possession</em>',
            'intro' => ['Every second holds an opportunity, every milestone tells a story, and every achievement deserves to be remembered.', 'FABIUS celebrates life’s defining moments through timepieces designed to accompany every journey and become treasured keepsakes for generations to come.'],
            'quote' => 'Luxury is not only the object. It is the emotion it carries, the precision behind its creation and the legacy it leaves.',
            'sections' => [
                ['number' => '01', 'title' => 'Timeless Craftsmanship', 'body' => ['Meticulous attention to proportion, materials and finish gives each timepiece a refined presence that transcends passing trends.']],
                ['number' => '02', 'title' => 'Elegant Design', 'body' => ['Minimal and versatile aesthetics allow a FABIUS timepiece to transition effortlessly between life’s milestones and everyday moments.']],
                ['number' => '03', 'title' => 'Precision & Trust', 'body' => ['A commitment to reliable performance, transparent product information and attentive after-sales support forms the foundation of lasting customer relationships.']],
                ['number' => '04', 'title' => 'A Legacy of Its Own', 'body' => ['A meaningful timepiece gathers stories along its journey, becoming more personal and cherished with every passing year.']],
            ],
            'links' => [['label' => 'Explore the House', 'href' => 'house-of-fabius.php'], ['label' => 'Discover Craftsmanship', 'href' => 'craftsmanship.php']],
        ],
        'craftsmanship' => [
            'eyebrow' => 'Made With Intention', 'title' => 'The Discipline of<br>Craftsmanship',
            'description' => 'Precision engineering, refined finishing and carefully selected materials come together to create timepieces designed for lasting appeal.',
            'hero' => $assets . 'revisions/editorial-craftsmanship.jpg',
            'intro_title' => 'Every Detail Has<br><em>A Purpose</em>',
            'intro' => ['Craftsmanship begins with proportion: the relationship between case, dial, movement and the wrist. It continues through the clarity of the crystal, the character of each finish and the way every component works as one.', 'FABIUS pairs expressive design with practical durability, from sapphire crystal and stainless steel architecture to carefully selected automatic and quartz movements.'],
            'sections' => [
                ['number' => '01', 'title' => 'Sapphire Clarity', 'body' => ['Sapphire crystal offers excellent transparency and strong resistance to everyday scratches, helping preserve a clear view of the dial beneath.']],
                ['number' => '02', 'title' => 'Considered Materials', 'body' => ['Stainless steel cases, carefully selected leather straps and integrated bracelets bring together visual appeal, wearing comfort and durability.']],
                ['number' => '03', 'title' => 'Refined Finishing', 'body' => ['Polished accents, applied markers and carefully finished surfaces create visual contrast and character without unnecessary ornamentation.']],
                ['number' => '04', 'title' => 'Purposeful Testing', 'body' => ['Product specifications provide clarity on the movement, water resistance and construction of each timepiece. Following the recommended care and service guidelines helps maintain its performance over time.']],
            ],
            'links' => [['label' => 'Explore Resolute', 'href' => 'mens-watches.php'], ['label' => 'Explore Lumina', 'href' => 'womens-watches.php'], ['label' => 'Care Guide', 'href' => 'watch-care-guide.php']],
        ],
        'timekeeping' => [
            'eyebrow' => 'The Art of Timekeeping', 'title' => 'Mechanics,<br>Made Meaningful',
            'description' => 'Two distinct approaches to timekeeping, brought together by thoughtful engineering and considered design.',
            'hero' => $assets . 'revisions/editorial-timekeeping.jpg',
            'intro_title' => 'A Movement for<br><em>Every Rhythm</em>',
            'intro' => ['Mechanical and quartz movements represent two distinct approaches to timekeeping. One brings time to life through an intricate system of moving components; the other delivers dependable precision through electronically regulated timekeeping.', 'Neither is defined by complexity alone. The right movement is the one that best suits the wearer’s lifestyle, preferences and relationship with time.'],
            'sections' => [
                ['number' => '01', 'title' => 'Automatic', 'body' => ['An automatic movement is powered by the natural motion of the wearer’s wrist, eliminating the need for manual winding during regular wear. In the Resolute collection, skeleton architecture brings the intricate mechanics into view, making the movement part of the design itself.']],
                ['number' => '02', 'title' => 'Quartz Slim', 'body' => ['Quartz movements offer dependable accuracy and convenient everyday timekeeping. The Lumina collection combines slim quartz technology with elegant 30mm proportions and luminous mother-of-pearl dials.']],
                ['number' => '03', 'title' => 'Beyond Measurement', 'body' => ['A timepiece becomes meaningful through the moments it accompanies: the meetings that shape our journeys, the celebrations that mark our milestones and the memories we carry through life.']],
            ],
            'links' => [['label' => 'Explore Resolute', 'href' => 'mens-watches.php'], ['label' => 'Explore Lumina', 'href' => 'womens-watches.php']],
        ],
        'care' => [
            'eyebrow' => 'Care & Service', 'title' => 'Watch Care<br>Guide',
            'description' => 'Simple rituals that help preserve the appearance and performance of your timepiece.',
            'hero' => $assets . 'revisions/editorial-care.jpg',
            'intro_title' => 'Preserve What<br><em>Accompanies You</em>',
            'intro' => ['A fine watch is designed to be worn. Thoughtful everyday care protects its finish, movement, strap and water resistance so it can continue marking meaningful moments.'],
            'sections' => [
                ['number' => '01', 'title' => 'Daily Care', 'body' => ['Wipe the case and crystal with a clean, soft, dry cloth after wear. Avoid abrasive materials, solvents, cosmetics and prolonged exposure to perspiration.']],
                ['number' => '02', 'title' => 'Water & Moisture', 'body' => ['Water resistance is not permanent and may be affected by impact, ageing seals or an unsecured crown. Never operate the crown in water. Leather straps should be kept dry even when the watch case is water resistant.']],
                ['number' => '03', 'title' => 'Magnetism & Impact', 'body' => ['Keep the watch away from strong magnetic fields and avoid shocks, drops or intense vibration. If timekeeping changes unexpectedly, arrange an assessment.']],
                ['number' => '04', 'title' => 'Automatic Ownership', 'body' => ['Wear naturally or wind only as instructed for the specific movement. If the watch has stopped, set it carefully and allow regular motion to restore its reserve.']],
                ['number' => '05', 'title' => 'Quartz Ownership', 'body' => ['Have a depleted battery replaced promptly by an appropriate service professional to reduce the risk of leakage or movement damage.']],
                ['number' => '06', 'title' => 'Storage', 'body' => ['Store the watch separately in its box, away from direct sunlight, humidity and extreme temperature changes. Close the clasp or lay leather straps flat without forcing a tight bend.']],
            ],
            'note' => 'These are general care principles. Always follow the specifications and instructions supplied with your exact FABIUS model.',
            'links' => [['label' => 'Warranty & Service', 'href' => 'warranty-service.php'], ['label' => 'Frequently Asked Questions', 'href' => 'faqs.php']],
        ],
        'warranty' => [
            'eyebrow' => 'Care & Service', 'title' => 'Warranty<br>& Service',
            'description' => 'Clear guidance for ownership, assessment and after-sales support.',
            'hero' => $assets . 'revisions/editorial-warranty.jpg',
            'intro_title' => 'Support Beyond<br><em>The First Moment</em>',
            'intro' => ['A lasting timepiece deserves attentive support. Keep your proof of purchase, authentication information and warranty card together, as these may be required when requesting an assessment.'],
            'sections' => [
                ['number' => '01', 'title' => 'Before Requesting Service', 'body' => ['Keep your purchase details handy, including the model name, purchase date and order information. A brief description of the issue, along with clear photographs where applicable, can help the customer support team understand your concern.']],
                ['number' => '02', 'title' => 'Warranty Assessment', 'body' => ['Warranty eligibility is subject to the terms and conditions applicable to the product, proof of purchase and technical assessment. Accidental damage, misuse, normal wear and tear, or unauthorised repairs may fall outside warranty coverage, depending on the applicable warranty terms.']],
                ['number' => '03', 'title' => 'Purchase, Service & Warranty Support', 'body' => ['All FABIUS purchases are completed through the official IndieKonnect portal. For purchase-related queries, order information, returns, service requests or warranty assistance, customers should contact IndieKonnect Customer Support through the portal.']],
                ['number' => '04', 'title' => 'Preserving Your Timepiece', 'body' => ['Follow the recommended care and maintenance guidelines to preserve your watch’s appearance and performance. Always contact IndieKonnect Customer Support before seeking repairs or replacements to ensure that the appropriate service process is followed.']],
            ],
            'note' => 'Final warranty duration, exclusions, service addresses and turnaround commitments must be confirmed in the warranty documentation supplied with each product.',
            'links' => [['label' => 'Contact FABIUS', 'href' => 'contact.php'], ['label' => 'Visit IndieKonnect ↗', 'href' => 'https://www.indiekonnect.com/', 'external' => true]],
        ],
        'contact' => [
            'eyebrow' => 'Contact FABIUS', 'title' => 'Begin A<br>Conversation',
            'description' => 'Product guidance, brand enquiries and customer support routes.',
            'hero' => $assets . 'revisions/editorial-contact.jpg',
            'intro_title' => 'The Right Route,<br><em>Without Delay</em>',
            'intro' => ['Choose the enquiry route that best matches your request. Purchase, payment, delivery and retailer-return questions should be directed to IndieKonnect, where the transaction is completed.'],
            'sections' => [
                ['number' => '01', 'title' => 'Product Guidance', 'body' => ['Explore specifications on each product page or search the collection by model, movement and colour.']],
                ['number' => '02', 'title' => 'Orders & Delivery', 'body' => ['For an existing purchase, contact IndieKonnect with your order reference so its retail support team can access the transaction.']],
                ['number' => '03', 'title' => 'Warranty & Service', 'body' => ['Review the warranty guidance and prepare your model details, purchase record and photographs before requesting an assessment.']],
            ],
            'links' => [['label' => 'Retail Support ↗', 'href' => 'https://www.indiekonnect.com/', 'external' => true], ['label' => 'Warranty & Service', 'href' => 'warranty-service.php']],
        ],
        'partner' => [
            'eyebrow' => 'Partnerships',
            'title' => 'Become A<br>Partner',
            'description' => 'Begin a conversation about representing FABIUS and its collections.',
            'hero' => $assets . 'editorial/partner.webp',
            'intro_title' => 'Shared Standards,<br><em>Lasting Relationships</em>',
            'intro' => [
                'FABIUS welcomes thoughtful partnership enquiries from organisations that value considered design, dependable service and enduring customer relationships.',
                'Tell us about your business, market and proposed collaboration so the appropriate team can review the opportunity.',
            ],
            'sections' => [
                ['number' => '01', 'title' => 'Brand Alignment', 'body' => ['We seek partners whose customer experience and presentation reflect the precision, confidence and considered character of FABIUS.']],
                ['number' => '02', 'title' => 'Your Proposal', 'body' => ['Include your business profile, location, relevant experience and the nature of the partnership you would like to explore.']],
                ['number' => '03', 'title' => 'Begin the Conversation', 'body' => ['Submit your enquiry through the official contact route. Each proposal is reviewed individually, and suitable opportunities will receive a direct response.']],
            ],
            'links' => [['label' => 'Contact FABIUS', 'href' => 'contact.php'], ['label' => 'Explore Collections', 'href' => 'collections.php']],
        ],
        'privacy' => [
            'eyebrow' => 'Legal', 'title' => 'Privacy<br>Policy',
            'description' => 'Understanding how privacy is approached across the FABIUS website and retail experience.',
            'hero' => $assets . 'revisions/editorial-privacy.jpg', 'compact' => true,
            'intro_title' => 'Privacy With<br><em>Clarity</em>',
            'intro' => ['The FABIUS website is designed to showcase our brand, collections and products. All purchases and related customer transactions are completed through our authorised retail partner, IndieKonnect.'],
            'sections' => [
                ['title' => 'Information & Privacy', 'body' => ['Any information submitted through the FABIUS website for enquiries or communication will be used for the purpose of responding to your requests.']],
                ['title' => 'Retail Partner Privacy', 'body' => ['All purchase-related information, including customer details, order information and payment details, is handled by IndieKonnect in accordance with its applicable privacy practices.', 'For details about how your personal information is collected, used and protected during purchases, please refer to the Privacy Policy available on the IndieKonnect retail portal.']],
            ],
            'note' => 'For all purchase-related privacy queries, please refer to our retail partner, IndieKonnect.',
        ],
        'terms' => [
            'eyebrow' => 'Legal', 'title' => 'Terms &<br>Conditions', 'description' => 'Terms governing the use of the FABIUS website.',
            'hero' => $assets . 'home/hero-03.webp', 'compact' => true,
            'intro_title' => 'A Clear<br><em>Digital Experience</em>',
            'intro' => ['By accessing and using this website, visitors agree to use its content and features lawfully. The FABIUS website serves as a platform for showcasing our brand, collections and products. All purchases are completed through our authorised retail partner, IndieKonnect.'],
            'sections' => [
                ['title' => 'Showcase Scope', 'body' => ['Product pages provide general information, descriptions and technical specifications. Product availability, final pricing, payments and order processing are managed through the IndieKonnect retail portal.']],
                ['title' => 'Accuracy & Availability', 'body' => ['We make every effort to keep the information on this website accurate and up to date. However, product images, colours and specifications may vary depending on display settings or product updates. Please refer to the relevant product listing on IndieKonnect for the latest purchase information.']],
                ['title' => 'Intellectual Property', 'body' => ['All brand names, logos, text, images, graphics and other content on this website are the property of their respective owners and may not be reproduced, distributed or commercially used without prior authorisation.']],
                ['title' => 'External Services', 'body' => ['This website may contain links to IndieKonnect and other external platforms. These platforms operate independently and are governed by their respective terms, policies and processes.']],
                ['title' => 'Acceptable Use', 'body' => ['Visitors must not misuse this website, attempt unauthorised access, interfere with its security or functionality, or reproduce its content without permission.']],
            ],
            'note' => 'All purchases, payments, order processing, returns and refunds are governed by the applicable terms and policies of our authorised retail partner, IndieKonnect.',
        ],
        'shipping' => [
            'eyebrow' => 'Client Care', 'title' => 'Shipping<br>Policy', 'description' => 'Understanding how delivery works when purchasing a FABIUS timepiece.',
            'hero' => $assets . 'revisions/editorial-shipping-premium.jpg',
            'hero_mobile' => $assets . 'revisions/editorial-shipping-premium-mobile.jpg',
            'compact' => true,
            'intro_title' => 'Purchasing Through<br><em>Our Retail Portal</em>',
            'intro' => ['The FABIUS website serves as a brand showcase and does not directly accept or fulfil orders. When you select an option to purchase a timepiece, you will be redirected to IndieKonnect, the authorised retail platform where you can view product availability, applicable charges, delivery options and estimated timelines.'],
            'sections' => [
                ['title' => 'Order Confirmation', 'body' => ['All order confirmations and transaction references are issued by IndieKonnect. Please retain your order confirmation, invoice and transaction details for any delivery-related enquiries or customer support requests.']],
                ['title' => 'Delivery Estimates', 'body' => ['Estimated delivery timelines may vary depending on the delivery location, product availability, order verification and courier operations. The applicable delivery estimate and shipping charges, if any, will be displayed on the IndieKonnect retail portal during the checkout process.']],
                ['title' => 'Address & Tracking', 'body' => ['For address-related requests, delivery updates or shipment tracking enquiries, please contact IndieKonnect through its customer support channels. Since all orders are processed through IndieKonnect, FABIUS does not directly manage or modify retail order records.']],
                ['title' => 'Inspecting Delivery', 'body' => ['Please examine the parcel upon arrival and retain the original packaging, product documentation and purchase invoice.', 'In case of receiving an incorrect, damaged or short-shipped product, notify IndieKonnect within seven (7) working days of receipt through its customer support channel at customercare@indiekonnect.com.', 'Please include your order or invoice number, photographs of the product, packaging and shipping label, along with the completed return or exchange form, as applicable.']],
            ],
            'note' => 'All purchases, order fulfilment, shipping, delivery-related enquiries and after-sales support are managed through IndieKonnect. For information regarding returns, replacements, refunds and applicable terms and conditions, please refer to the Return & Refund Policy published on the IndieKonnect retail portal.',
            'links' => [['label' => 'Visit IndieKonnect ↗', 'href' => 'https://www.indiekonnect.com/', 'external' => true], ['label' => 'Returns & Exchanges', 'href' => 'returns-exchanges.php']],
        ],
        'returns' => [
            'eyebrow' => 'Client Care', 'title' => 'Returns &<br>Exchanges', 'description' => 'Understanding the process for return, replacement and refund requests when purchasing a FABIUS timepiece.',
            'hero' => $assets . 'revisions/editorial-returns.jpg', 'compact' => true,
            'intro_title' => 'Start With The<br><em>Retailer of Record</em>',
            'intro' => ['All FABIUS purchases are completed through IndieKonnect, the authorised retail platform. Return eligibility, replacement requests and refund processing are therefore handled by IndieKonnect in accordance with its published Return & Refund Policy.'],
            'sections' => [
                ['title' => 'Before Making a Request', 'body' => ['Keep your original purchase invoice, order reference, product packaging, accessories and documentation safely. All returned products are subject to quality inspection upon receipt at the Company’s warehouse to determine their eligibility for return or replacement.']],
                ['title' => 'Retail Return Requests', 'body' => ['For incorrect, damaged or short-shipped products, notify IndieKonnect within seven (7) working days of receiving your order by contacting customercare@indiekonnect.com.', 'Please provide your order or invoice number, photographs of the product, packaging and shipping label, along with the completed product return or exchange form.', 'Follow the return authorisation and shipping instructions provided by IndieKonnect. Do not send a product to an address that has not been confirmed by the customer support team.']],
                ['title' => 'Replacement Requests', 'body' => ['Where a product is found to be incorrect, damaged or short-shipped, IndieKonnect will verify the request and arrange for the correct or replacement product to be dispatched within seven (7) working days of receiving the returned product at its warehouse.', 'Where preferred, an eligible customer may opt for a refund in accordance with the applicable Return & Refund Policy.']],
                ['title' => 'Fault or Performance Concern', 'body' => ['A suspected manufacturing defect or performance-related issue may require technical assessment rather than a standard return request.', 'For concerns relating to product functionality, maintenance or warranty coverage, please refer to the Warranty & Service guidelines and contact IndieKonnect through its official customer support channel.']],
                ['title' => 'Refund Processing', 'body' => ['Approved refunds are generally processed within fifteen (15) working days of receipt and verification of the returned product(s) at the Company’s warehouse.', 'Refunds are credited to the original mode of payment or, where that is not feasible, to the registered bank account. Where neither option is feasible, the Company may issue a refund through demand draft.', 'Any applicable deductions or adjustments will be communicated during the refund process, in accordance with IndieKonnect’s Return & Refund Policy.']],
            ],
            'note' => 'All return, replacement and refund requests are subject to the applicable terms and conditions of IndieKonnect’s Return & Refund Policy. FABIUS does not independently process returns, exchanges or refunds. For assistance with a purchase, please contact IndieKonnect at customercare@indiekonnect.com. For complete details, please refer to the Return & Refund Policy published on the IndieKonnect retail portal.',
            'links' => [['label' => 'Retail Support ↗', 'href' => 'https://www.indiekonnect.com/', 'external' => true], ['label' => 'Warranty & Service', 'href' => 'warranty-service.php']],
        ],
        'faqs' => [
            'eyebrow' => 'Care & Service', 'title' => 'Frequently Asked<br>Questions', 'description' => 'Essential guidance for discovering, purchasing and caring for FABIUS.',
            'hero' => $assets . 'revisions/editorial-faqs.jpg', 'compact' => true,
            'intro_title' => 'Answers With<br><em>Clarity</em>',
            'intro' => ['Find concise answers to common questions about collections, movements, purchasing and ownership.'],
            'faqs' => [
                ['q' => 'Can I purchase directly from this website?', 'a' => 'No. This is the official FABIUS showcase experience. Product acquisition is completed through IndieKonnect, our linked retail portal.'],
                ['q' => 'What is the difference between automatic and quartz?', 'a' => 'Automatic watches use a mechanical movement powered through motion and stored energy. Quartz watches use an electronic oscillator and battery for dependable, low-maintenance accuracy.'],
                ['q' => 'Where can I find specifications?', 'a' => 'Each product page lists its movement, case size, materials, water resistance, crystal and other available specifications.'],
                ['q' => 'Are FABIUS watches water resistant?', 'a' => 'Current models display their rated water resistance on the product page. Water resistance is not permanent, and leather straps should still be protected from moisture.'],
                ['q' => 'Who handles delivery and returns?', 'a' => 'IndieKonnect handles the retail transaction. Its order, shipping and return process applies to purchases completed there.'],
                ['q' => 'How do I request warranty support?', 'a' => 'Keep your proof of purchase and warranty documentation, then review the Warranty & Service page for the information needed for an assessment.'],
                ['q' => 'How should I care for my watch?', 'a' => 'Clean it with a soft dry cloth, avoid impact, chemicals and strong magnetic fields, respect its water-resistance rating and store it carefully when not worn.'],
            ],
            'links' => [['label' => 'Watch Care Guide', 'href' => 'watch-care-guide.php'], ['label' => 'Contact FABIUS', 'href' => 'contact.php']],
        ],
    ];
}

function fabius_editorial_page(string $key): ?array
{
    $pages = fabius_editorial_pages();
    return $pages[$key] ?? null;
}
