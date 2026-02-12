@extends('layout/BayanihanPortalLayout')

@section('title', 'Whom We Help')

@section('content')

<!-- children's basic needs'-->
<div class="d-flex justify-content-between align-items-center">
    <h2 class="basic-needs" id="basic-needs">CHILDREN'S BASIC NEEDS</h2>
</div>
<hr />
<div class="text-content whom-we-help-content">
    {!! $contents->where('contentID', 6)->first()->contentBody ?? 'Content not found' !!}

    <h3><strong>Our Beneficiaries</strong></h3>

    <div class="row">
        <div class="col-md-3 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <h4 class="card-title"><strong>Payatas Feeding Program</strong></h4>
                    <p class="card-text">
                        A parish-led feeding program for children in Payatas, providing nutritious meals daily and regular health monitoring for the most vulnerable children in the area.
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <h4 class="card-title"><strong>Educational Assistance for Indigenous Tribes</strong></h4>
                    <p class="card-text">
                        Support for school-age children from Umayamnon and Sulitnon tribes in Bukidnon with food, school supplies, and teachers’ compensation.
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <h4 class="card-title"><strong>Computer Sets for Cainta Elementary School</strong></h4>
                    <p class="card-text">
                        Provided computers and internet access for the SpEd program, helping PWDs prepare academically for regular schooling.
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <h4 class="card-title"><strong>Apu Palamguwan Cultural Education Center</strong></h4>
                    <p class="card-text">
                        Funding basic education for Lumad children and youth, with accommodation, food subsidies, and tuition support.
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <h4 class="card-title"><strong>Feeding Program in Albay</strong></h4>
                    <p class="card-text">
                        Four-month feeding program for malnourished children, benefiting over 370 students in partnership with local communities.
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <h4 class="card-title"><strong>Food Supplements in Naga</strong></h4>
                    <p class="card-text">
                        Provided milk and vitamin supplements for 50 students, improving health and aiding in tuberculosis medication.
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <h4 class="card-title"><strong>Divine Healer Learning Center</strong></h4>
                    <p class="card-text">
                        Supported the construction and furnishing of classrooms, along with feeding programs and school supplies for students.
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <h4 class="card-title"><strong>APTRA in Bulacan</strong></h4>
                    <p class="card-text">
                        Provided specialized SpEd materials for children enrolled in therapy and rehabilitation programs.
                    </p>
                </div>
            </div>
        </div>
    </div>
    <div class="quill-content">
        {!! $contents->where('contentID', 7)->first()->contentBody ?? 'Content not found' !!}
    </div>
</div>


<!-- education -->
<div class="d-flex justify-content-between align-items-center">
    <h2 class="education" id="education-and-formation">EDUCATION AND FORMATION</h2>
</div>
<hr />
<div class="quill-content">
    {!! $contents->where('contentID', 8)->first()->contentBody ?? 'Content not found' !!}
</div>

<div class="text-content">

</div>

<!-- environment -->
<div class="d-flex justify-content-between align-items-center">
    <h2 class="environment" id="environment-and-livelihood">ENVIRONMENT AND LIVELIHOOD</h2>
</div>
<hr />
<div class="text-content whom-we-help-content mb-5">
    <div class="text-and-image">
        <div class="text-content-left">
            <div class="quill-content">
                {!! $contents->where('contentID', 9)->first()->contentBody ?? 'Content not found' !!}
            </div>
        </div>
        <div class="image-container-right pt-3 pb-3">
            @if ($contents->where('contentID', 9)->first()?->attachment->isNotEmpty())
            <div class="attachments">
                @php
                $attachment = $contents->where('contentID', 9)->first()->attachment->first();
                @endphp
                <img src="{{ asset('storage/' . $attachment->attachmentLink) }}" class="img-fluid environment-image rounded-2" alt="Environmental Project">
            </div>
            @else
            <p>No attachments available</p>
            @endif
        </div>
    </div>

    <h3><strong>Our Beneficiaries</strong></h3>

    <div class="row">
        <div class="col-md-3 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <h4 class="card-title"><strong>Snorkeling Materials for the Youth of Cantaan, Guinsiliban, Camiguin</strong></h4>
                    <p class="card-text">
                        Aims to help conserve, protect, and preserve giant clams, provide income for 20 out-of-school youth, and help them acquire skills in tour guiding and coastal resource monitoring. Materials include masks, snorkels, fins, goggles, and life vests.
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <h4 class="card-title"><strong>Basic Ecclesial Start-up Project for Families in Albay</strong></h4>
                    <p class="card-text">
                        Supported by donations under the Agap-Bikol program, this project provided startup capital for small-scale businesses for 12 families in Albay. Many beneficiaries repaid their loans, enabling more rounds of micro-credit to assist additional families.
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <h4 class="card-title"><strong>Fruit Tree Planting for Albay Residents</strong></h4>
                    <p class="card-text">
                        This initiative complements reforestation projects and provides a sustainable source of income for families in Albay. Grafted fruit trees were planted in areas deforested by typhoons to help restore greenery and improve livelihoods.
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <h4 class="card-title"><strong>Financial Aid for PWG Meeting</strong></h4>
                    <p class="card-text">
                        Funding assistance was provided for a Philippine Working Group (PWG) meeting on the value of Philippine forests and forest lands in combating climate change.
                    </p>
                </div>
            </div>
        </div>
    </div>

    {!! $contents->where('contentID', 10)->first()->contentBody ?? 'Content not found' !!}
    <div class="image-container-bottom">
        @if ($contents->where('contentID', 10)->first()?->attachment->isNotEmpty())
        <div class="attachments">
            @php
            $attachment = $contents->where('contentID', 10)->first()->attachment->first();
            @endphp
            <img src="{{ asset('storage/' . $attachment->attachmentLink) }}" class="img-fluid environment-image rounded-2" alt="Environmental Project">
        </div>
        @else
        <p>No attachments available</p>
        @endif
    </div>
</div>


<!-- relief -->
<div class="d-flex justify-content-between align-items-center">
    <h2 class="relief-and-rehabilitation" id="relief-and-rehabilitation">RELIEF AND REHABILITATION</h2>
</div>
<hr />
<div class="text-content whom-we-help-content-relief whom-we-help-content mb-5">
    <div class="text-and-image">
        <div class="text-content-left">
            <div class="quill-content">
                {!! $contents->where('contentID', 11)->first()->contentBody ?? 'Content not found' !!}
            </div>
        </div>
        @if ($contents->where('contentID', 11)->first()?->attachment->isNotEmpty())
        <div class="image-container-right pt-3">
            @php
            $attachment = $contents->where('contentID', 11)->first()->attachment->first();
            @endphp
            <img src="{{ asset('storage/' . $attachment->attachmentLink) }}" class="img-fluid environment-image rounded-2" alt="Environmental Project">
        </div>
        @endif
    </div>

    <h3><strong>Our Beneficiaries</strong></h3>

    <div class="row">
        <div class="col-md-3 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <h4 class="card-title"><strong>Mindanao War Victims</strong></h4>
                    <p class="card-text">
                        Tanging Yaman provided PhP 100,000.00 assistance for war victims, helping Mindanao residents living in temporary shelters after a conflict in August.
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <h4 class="card-title"><strong>House Repair for Families in Albay</strong></h4>
                    <p class="card-text">
                        Together with Agap-Bicol, assisted 17 families in Albay with housing rehabilitation, providing PhP 11,000 for construction materials per household.
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <h4 class="card-title"><strong>Rehabilitation of Five Chapels in Camarines Sur</strong></h4>
                    <p class="card-text">
                        Supported the reconstruction of five chapels destroyed by typhoons Reming and Milenyo, working alongside the Parish Pastoral Council and local government units.
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <h4 class="card-title"><strong>Construction of 100 Houses in Legazpi</strong></h4>
                    <p class="card-text">
                        Partnered with SAC and LGUs to rehabilitate 200 houses for typhoon victims in Legazpi, providing materials such as GI sheets and nails.
                    </p>
                </div>
            </div>
        </div>
    </div>
    <div class="quill-content">
        {!! $contents->where('contentID', 12)->first()->contentBody ?? 'Content not found' !!}
    </div>
</div>


<!-- care for elderly-->
<div class="d-flex justify-content-between align-items-center">
    <h2 class="care-for-elderly" id="care-for-elderly">CARE FOR ELDERLY</h2>
</div>
<hr />
<div class="quill-content">
    {!! $contents->where('contentID', 13)->first()->contentBody ?? 'Content not found' !!}
</div>

<div>

</div>
@endsection