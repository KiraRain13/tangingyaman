@extends('layout/BayanihanPortalLayout')

@section('title', 'Who We Are')

@section('content')

<div class="content-container" id="about-us">
    <!-- history -->
    <div class="mb-5" id="our-history">
        <h2 class="section-title">OUR HISTORY AND PURPOSE</h2>
        <hr />

        <div class="text-content">
            <div class="text-and-image">
                <div class="text-content-left">
                    {!! $contents->where('contentID', 2)->first()->contentBody ?? 'Content not found' !!}
                </div>

                <div class="image-container-right">
                    @if ($contents->where('contentID', 2)->first()?->attachment->isNotEmpty())
                    <div class="attachments">
                        @php
                        $attachment = $contents->where('contentID', 2)->first()->attachment->first();
                        @endphp
                        <img src="{{ asset('storage/' . $attachment->attachmentLink) }}" class="img-fluid history-image rounded-2" alt="About-Us-Image">
                    </div>
                    @else
                    <p>No attachments available</p>
                    @endif
                </div>
            </div>

            {!! $contents->where('contentID', 3)->first()->contentBody ?? 'Content not found' !!}
        </div>

        <div class="image-container-bottom">
            @if ($contents->where('contentID', 3)->first()?->attachment->isNotEmpty())
            <div class="attachments">
                @php
                $attachment = $contents->where('contentID', 3)->first()->attachment->first();
                @endphp
                <img src="{{ asset('storage/' . $attachment->attachmentLink) }}" class="img-fluid history-image rounded-2" alt="About-Us-Image">
            </div>
            @else
            <p>No attachments available</p>
            @endif
        </div>

    </div>

    <!-- philosophy -->
    <div class="our-philosophy mb-4" id="our-philosophy">
        <h2>OUR PHILOSOPHY</h2>
        <hr />
        <div class="content-container">
            <div class="content-philosophy ">
                {!! $contents->where('contentID', 4)->first()->contentBody ?? 'Content not found' !!}
            </div>
        </div>
    </div>

    <!-- q&a -->
    <div class="q-and-a" id="qa">
        <h2>FAQS ABOUT TANGING YAMAN</h2>
        <hr />

        <div class="faq-item mt-4">
            <h5 class="faq-question">1. When was Tanging Yaman Foundation, Inc. established?</h5>
            <p class="faq-answer">Tanging Yaman Foundation, Inc. (or simply Tanging Yaman) was registered as a non-profit Philippine organization in 1996.</p>
        </div>

        <div class="faq-item">
            <h5 class="faq-question">2. What prompted the establishment of Tanging Yaman then?</h5>
            <p class="faq-answer">In 1992, Fr. Manoling--or Fr. Mano, as he is fondly called--performed his liturgical compositions with the Philippine Philharmonic Orchestra, various artists, and choirs. Their first beneficiary was the Alagad ni Maria Youth Center, Infanta, Quezon. Since then, Fr. Mano would stage similar yearly concerts and donate the proceeds to a selected beneficiary. To facilitate the work of raising funds through such concerts, Tanging Yaman was established.</p>
        </div>

        <div class="faq-item">
            <h5 class="faq-question">3. Who were some of the beneficiaries then?</h5>
            <div class="faq-answer">
                <p>Major concerts were staged almost yearly until Fr. Mano left for graduate studies in the USA in 2000. Aside from the Alagad ni Maria, some of the beneficiaries were:</p>
                <ul>
                    <li>Sibol Hesus of Mr. Onofre Pagsanghan</li>
                    <li>Ateneo de Manila University Scholarship Fund</li>
                    <li>Holy Spirit Alumnae Association</li>
                    <li>School of Living Tradition, Baguio City</li>
                    <li>St. Joseph’s Mission, Kiangan, Ifugao</li>
                    <li>Christian Life Community</li>
                </ul>
            </div>
        </div>

        <div class="faq-item">
            <h5 class="faq-question">4. What has happened since then?</h5>
            <div class="faq-answer">
                <p>Tanging Yaman was inactive from 2000-05 while Fr. Mano pursued graduate studies in the USA. Upon returning to the Philippines in 2005, he gathered several of his friends to re-launch the Tanging Yaman.</p>
                <p>In December 2004, four consecutive major typhoons hit the Philippines, devastating Quezon Province and the Bikol Region, among others. Fr. Manoling emailed as many of his friends in the USA to send their donations for Bikol and Infanta through him. While he hoped to raise 2000-3000 USD, to his surprise, so many people responded to his email appeal that his volunteers of Filipino graduate students in Boston and he were able to send more than 750K PhP to Bikol and Infanta.</p>
                <p>Most donations were of small denominations--$10, $20, $50. Fr. Mano realized that there is so much goodwill among Pinoys in the US, which has not been tapped yet. So many people in the US want to help Pinoys back home but do not know how to help and how to send their help.</p>
                <p>Fr. Mano organized a group of Filipino consultants across the US to help him jumpstart the new Tanging Yaman. Upon returning to the Philippines in 2005, he gathered several friends to help reactivate Tanging Yaman and pursue its new thrust.</p>
            </div>
        </div>

        <div class="faq-item">
            <h5 class="faq-question">5. What is the new thrust of Tanging Yaman?</h5>
            <div class="faq-answer">
                <p>Tanging Yaman’s new thrust includes the following goals:</p>
                <ul>
                    <li>To help create a culture of giving. One need not be a millionaire to be able to help others. Everyone can do a little to help others in greater need.</li>
                    <li>To bridge those who are willing to give with those in need. Tanging Yaman is a conduit organization that links donors with beneficiaries (NGOs, parishes, schools, etc.).</li>
                    <li>
                        To encourage people:
                        <ul>
                            <li>To give according to their capacity. A family can pledge perhaps P500/mo. or a fresh graduate P200/mo.</li>
                            <li>To choose their beneficiary. Tanging Yaman will link with as many NGOs, parishes, schools as possible, which have worthwhile projects that others might want to support.</li>
                            <li>To choose their mode of payment or support. Tanging Yaman will provide all the mechanisms available so donors can send their donations in whatever mode they are most comfortable with--cash, check, credit card, text, internet, etc.</li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>

        <div class="faq-item">
            <h5 class="faq-question">6. Do Tanging Yaman projects have a more specific coverage?</h5>
            <div class="faq-answer">
                <p>We have five areas of concern:</p>
                <ul>
                    <li>Children’s Basic Needs</li>
                    <li>Education and Formation</li>
                    <li>Environment and Livelihood</li>
                    <li>Relief and Rehabilitation</li>
                    <li>Care for the Elderly and Infirm</li>
                </ul>
            </div>
        </div>

        <div class="faq-item">
            <h5 class="faq-question">7. Who are some of our beneficiaries?</h5>
            <div class="faq-answer">
                <p><strong>a. Children’s Basicmb-5 Needs</strong></p>
                <ul>
                    <li>Children in Payatas Feeding Center</li>
                    <li>Children in SPED-Cainta Elementary School</li>
                    <li>Students in Miarayon Elementary School, Bukidnon (indigenous children)</li>
                    <li>Students in Apu Palamguwan, Bukidnon (indigenous children)</li>
                    <li>Public school children in Camarines Sur</li>
                </ul>
                <p><strong>b. Education and Formation</strong></p>
                <ul>
                    <li>Scholars in almost every region of the country</li>
                </ul>
                <p><strong>c. Environment and Livelihood</strong></p>
                <ul>
                    <li>Mangrove planting in Naga, Camarines Sur</li>
                    <li>Reforestation in Placer, Surigao del Norte</li>
                    <li>Fishing Boats for 40 families in Legazpi, Albay</li>
                    <li>Farming Capital for 40 families in Legazpi, Albay</li>
                </ul>
                <p><strong>d. Relief and Rehabilitation</strong></p>
                <ul>
                    <li>Rehabilitation of 200+ houses in Sabang, Naga and Buhi, Camarines Sur, and in Legazpi and Camalig, Albay</li>
                    <li>Rehabilitation of 5 chapels in Camarines Sur</li>
                    <li>Housing and Chapel Rehabilitation in Iling Island, Occidental Mindoro</li>
                </ul>
                <p><strong>e. Care for the Elderly and Infirm</strong></p>
                <ul>
                    <li>Chindunan and Alulad communities in Culion, Palawan</li>
                </ul>
            </div>
        </div>

        <div class="faq-item">
            <h5 class="faq-question">8. How can people help Tanging Yaman?</h5>
            <div class="faq-answer">
                <p>Our volunteers are called Christotokoi or Christ-bearers. They bring Jesus to others through:</p>
                <ul>
                    <li>Monetary donations (via cash, checks, credit cards, Internet, and cell phones)</li>
                    <li>Volunteer work (accounting, marketing, organizing, etc.)</li>
                    <li>Networking (promoting Tanging Yaman among friends, hosting fund-raising affairs among contacts)</li>
                    <li>Providing their professional services (as doctors, lawyers, etc.)</li>
                </ul>
            </div>
        </div>

        <div class="faq-item">
            <h5 class="faq-question">9. What are the future plans and hopes of Tanging Yaman?</h5>
            <ul class="faq-answer ps-lg-5">
                <li>To expand our network of donors and beneficiaries in the Philippines</li>
                <li>To set up networks of donors among Filipinos in the USA, United Kingdom, Saudi Arabia, Hong Kong, Japan, Italy, etc.</li>
            </ul>
        </div>
    </div>

    <!-- people behind -->
    <div class="people-behind-tanging-yaman mt-4" id="people-behind">
        <h2>PEOPLE BEHIND TANGING YAMAN FOUNDATION INC.</h2>
        <hr />
        <div class="board-of-directors">
            {!! $contents->where('contentID', 5)->first()->contentBody ?? 'Content not found' !!}
        </div>
    </div>
</div>
@endsection